<?php
require_once "../config/config.php";
require_once "../includes/auth.php";
require_once "../includes/ai_gemini_client.php";

$user_id = $_SESSION['user_id'];
$id = (int)($_GET['id'] ?? 0);
$error = '';
$editing = false;

function generate_scenario_impacts(PDO $pdo, $user_id, $decision, $scenario_id, $scenario_type) {
    $profileStmt = $pdo->prepare("SELECT typical_daily_hours_free, typical_monthly_budget_flex, preferred_energy_focus FROM user_profiles WHERE user_id=?");
    $profileStmt->execute([$user_id]);
    $profile = $profileStmt->fetch();
    $hoursFree = $profile['typical_daily_hours_free'] ?? 3;
    $budgetFlex = $profile['typical_monthly_budget_flex'] ?? 200;
    $focus = $profile['preferred_energy_focus'] ?? 'balanced';

    $goalsCount = (int)$pdo->query("SELECT COUNT(*) AS c FROM user_goals WHERE user_id=$user_id AND status='active'")->fetch()['c'];
    $habits = $pdo->prepare("SELECT energy_impact, avg_time_per_occurrence_minutes, frequency FROM user_habits WHERE user_id=?");
    $habits->execute([$user_id]);
    $habitLoadMinutes = 0; $energyModifier = 0;
    foreach ($habits as $h) {
        $freq = $h['frequency'];
        $mult = $freq === 'daily' ? 7 : ($freq === 'weekly' ? 1 : (1/4));
        $habitLoadMinutes += $h['avg_time_per_occurrence_minutes'] * $mult;
        if ($h['energy_impact'] === 'boost') $energyModifier += 3;
        if ($h['energy_impact'] === 'drain') $energyModifier -= 3;
    }

    $weeks = max(1, (int)$decision['time_horizon_weeks']);
    $impactInsert = $pdo->prepare("INSERT INTO scenario_impacts (scenario_id, week_number, energy_level, budget_change, time_free_hours, goal_progress_score, summary) VALUES (?,?,?,?,?,?,?)");

    for ($w = 1; $w <= $weeks; $w++) {
        $baseEnergy = 60;
        if ($focus === 'physical') $baseEnergy += 5;
        if ($focus === 'mental') $baseEnergy += 3;
        $baseEnergy += $energyModifier;
        $baseEnergy -= min(10, $goalsCount * 2);

        $decisionLoadHours = 2;
        $budgetDelta = 0;
        if ($decision['decision_type'] === 'education') { $decisionLoadHours = 4; $budgetDelta = -30; $baseEnergy -= 3; }
        if ($decision['decision_type'] === 'health' || $decision['decision_type'] === 'diet') { $baseEnergy += 5; $budgetDelta = -10; }
        if ($decision['decision_type'] === 'finance') { $budgetDelta = 20; }
        if ($scenario_type === 'no') { $budgetDelta = 0; $decisionLoadHours = 0; $baseEnergy += 2; }

        $energy = max(20, min(95, $baseEnergy + rand(-3,3) - ($w > 2 ? 1 : 0)));
        $timeFree = max(0, ($hoursFree * 7) - ($decisionLoadHours + ($habitLoadMinutes/60)));
        $budgetChange = $budgetDelta + rand(-2,2);
        $goalProgress = max(0, min(100, 40 + ($scenario_type === 'yes' ? 5*$w : 1*$w) + rand(-3,3)));

        $summary = "Week $w: Energy at {$energy}%. Free time about {$timeFree}h. Budget change {$budgetChange}. Goals advancing to {$goalProgress}%.";

        $impactInsert->execute([$scenario_id, $w, $energy, $budgetChange, $timeFree, $goalProgress, $summary]);
    }
}

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM decisions WHERE id=? AND user_id=?");
    $stmt->execute([$id, $user_id]);
    $decision = $stmt->fetch();
    if (!$decision) { header('Location: decisions_list.php'); exit; }
    $editing = true;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $type = $_POST['decision_type'] ?? 'other';
    $weeks = (int)($_POST['time_horizon_weeks'] ?? 4);

    // Basic validation
    if (!$title || !$description) {
        $error = "Title and description required.";
    } elseif ($weeks < 1 || $weeks > 52) {
        $error = "Time horizon must be between 1 and 52 weeks.";
    } else {
        if ($editing) {
            $upd = $pdo->prepare("UPDATE decisions SET title=?, description=?, decision_type=?, time_horizon_weeks=? WHERE id=? AND user_id=?");
            $upd->execute([$title,$description,$type,$weeks,$id,$user_id]);
            // Remove old scenarios, impacts, and AI insights
            $pdo->prepare("DELETE si FROM scenario_impacts si JOIN decision_scenarios ds ON si.scenario_id=ds.id WHERE ds.decision_id=?")->execute([$id]);
            $pdo->prepare("DELETE FROM decision_scenarios WHERE decision_id=?")->execute([$id]);
            $pdo->prepare("DELETE FROM decision_ai_insights WHERE decision_id=?")->execute([$id]);
            $decision_id = $id;
        } else {
            $ins = $pdo->prepare("INSERT INTO decisions (user_id,title,description,decision_type,time_horizon_weeks) VALUES (?,?,?,?,?)");
            $ins->execute([$user_id,$title,$description,$type,$weeks]);
            $decision_id = (int)$pdo->lastInsertId();
        }

        // Create YES / NO scenarios
        $scIns = $pdo->prepare("INSERT INTO decision_scenarios (decision_id, scenario_type, label) VALUES (?,?,?)");
        $scIns->execute([$decision_id,'yes','If you proceed with this decision']);
        $yesId = (int)$pdo->lastInsertId();
        $scIns->execute([$decision_id,'no',"If you don't proceed"]);
        $noId = (int)$pdo->lastInsertId();

        // Generate impacts
        $decisionRow = ['id'=>$decision_id,'decision_type'=>$type,'time_horizon_weeks'=>$weeks];
        generate_scenario_impacts($pdo, $user_id, $decisionRow, $yesId, 'yes');
        generate_scenario_impacts($pdo, $user_id, $decisionRow, $noId, 'no');

        // Build payload for Gemini based on the decision summary (you can expand this if needed)
        $aiPayload = [
            'decision' => [
                'id'                 => $decision_id,
                'title'              => $title,
                'type'               => $type,
                'description'        => $description,
                'time_horizon_weeks' => $weeks,
            ],
        ];

        // Call Gemini once and store insights
        [$proceedInsight, $dontProceedInsight] = generate_ai_insights($aiPayload);
        $aiStmt = $pdo->prepare("INSERT INTO decision_ai_insights (decision_id, proceed_insight, dont_proceed_insight) VALUES (?,?,?)");
        $aiStmt->execute([$decision_id, $proceedInsight, $dontProceedInsight]);

        $_SESSION['msg'] = $editing ? "Decision updated with fresh simulation and AI insights." : "Decision created, simulated, and interpreted by AI.";
        header("Location: decision_view.php?id=" . $decision_id);
        exit;
    }
}

$activeNav = 'decisions';
include "../includes/header.php";
?>
<h1><?= $editing ? 'Edit' : 'Create' ?> Decision</h1>
<?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="POST" class="form-grid">
    <label>Title</label>
    <input name="title" required value="<?= htmlspecialchars($decision['title'] ?? '') ?>">
    <label>Description</label>
    <textarea name="description" required><?= htmlspecialchars($decision['description'] ?? '') ?></textarea>
    <label>Decision type</label>
    <select name="decision_type">
        <?php foreach (['education','health','finance','diet','lifestyle','other'] as $t): ?>
            <option value="<?= $t ?>" <?= (($decision['decision_type'] ?? '') === $t) ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
        <?php endforeach; ?>
    </select>
    <label>Time horizon (weeks)</label>
    <input type="number" name="time_horizon_weeks" min="1" max="52" value="<?= htmlspecialchars($decision['time_horizon_weeks'] ?? 4) ?>">
    <button type="submit"><?= $editing ? 'Update' : 'Create' ?> Decision</button>
    <a class="btn ghost" href="decisions_list.php">Back to list</a>
</form>
<?php include "../includes/footer.php"; ?>

