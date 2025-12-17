<?php
require_once "../config/config.php";
require_once "../includes/auth.php";

$user_id = $_SESSION['user_id'];
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM decisions WHERE id=? AND user_id=?");
$stmt->execute([$id, $user_id]);
$decision = $stmt->fetch();
if (!$decision) { header('Location: decisions_list.php'); exit; }

$scenarios = $pdo->prepare("SELECT * FROM decision_scenarios WHERE decision_id=?");
$scenarios->execute([$id]);
$scenarios = $scenarios->fetchAll();

$impacts = [];
foreach ($scenarios as $sc) {
    $impStmt = $pdo->prepare("SELECT * FROM scenario_impacts WHERE scenario_id=? ORDER BY week_number ASC");
    $impStmt->execute([$sc['id']]);
    $impacts[$sc['id']] = $impStmt->fetchAll();
}

// Load AI insights (if available); if table is missing, fail gracefully.
$ai = null;
try {
    $aiStmt = $pdo->prepare("SELECT proceed_insight, dont_proceed_insight FROM decision_ai_insights WHERE decision_id=?");
    $aiStmt->execute([$id]);
    $ai = $aiStmt->fetch();
} catch (PDOException $e) {
    $ai = null;
}

function scenario_stats($rows) {
    $count = count($rows);
    if (!$count) return ['energy'=>0,'budget'=>0,'time'=>0,'goal'=>0];
    $energy = array_sum(array_column($rows,'energy_level')) / $count;
    $budget = array_sum(array_column($rows,'budget_change'));
    $time = array_sum(array_column($rows,'time_free_hours')) / $count;
    $goal = end($rows)['goal_progress_score'] ?? 0;
    return ['energy'=>$energy,'budget'=>$budget,'time'=>$time,'goal'=>$goal];
}

$activeNav = 'decisions';
include "../includes/header.php";
?>
<h1><?= htmlspecialchars($decision['title']) ?></h1>
<p><?= nl2br(htmlspecialchars($decision['description'])) ?></p>
<p><strong>Type:</strong> <?= htmlspecialchars($decision['decision_type']) ?> | <strong>Created:</strong> <?= htmlspecialchars($decision['created_at']) ?></p>

<?php foreach ($scenarios as $sc): 
    $rows = $impacts[$sc['id']] ?? [];
    $stats = scenario_stats($rows);
?>
<section class="card">
    <h2><?= htmlspecialchars($sc['label']) ?></h2>
    <div class="timeline">
        <?php foreach ($rows as $r): 
            $energyColor = $r['energy_level'] >= 70 ? 'good' : ($r['energy_level'] >= 50 ? 'mid' : 'bad');
            $budgetClass = $r['budget_change'] >= 0 ? 'pos' : 'neg';
        ?>
        <div class="week">
            <div class="badge <?= $energyColor ?>">Energy <?= $r['energy_level'] ?>%</div>
            <div class="badge <?= $budgetClass ?>">Budget <?= $r['budget_change'] ?></div>
            <div class="small">Free time: <?= $r['time_free_hours'] ?>h</div>
            <div class="small">Goal: <?= $r['goal_progress_score'] ?>%</div>
            <div class="summary" title="<?= htmlspecialchars($r['summary']) ?>">Week <?= $r['week_number'] ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="report">
        <p>Avg energy: <?= round($stats['energy'],1) ?>%</p>
        <p>Total budget change: <?= round($stats['budget'],2) ?></p>
        <p>Avg weekly free time: <?= round($stats['time'],1) ?>h</p>
        <p>Goal progress (final): <?= round($stats['goal'],1) ?>%</p>

        <?php if (!$ai): ?>
        <p class="conclusion">
            Based on your profile, <?= htmlspecialchars($sc['scenario_type'] === 'yes' ? 'pursuing' : 'not pursuing') ?> this decision
            <?php if ($stats['budget'] < 0): ?> may strain budget slightly<?php else: ?> is budget friendly<?php endif; ?> and
            <?php if ($stats['time'] < 10): ?> reduces free time<?php else: ?> keeps reasonable free time<?php endif; ?>.
        </p>
        <?php endif; ?>
    </div>

    <?php if ($ai): ?>
        <div class="ai-panel">
            <div class="ai-panel-header">
                <span class="ai-chip">AI guidance</span>
            </div>
            <div class="ai-panel-body">
                <?php
                $text = $sc['scenario_type'] === 'yes'
                    ? ($ai['proceed_insight'] ?? '')
                    : ($ai['dont_proceed_insight'] ?? '');
                if ($text) {
                    echo nl2br(htmlspecialchars($text));
                } else {
                    ?>
                    <p class="conclusion">
                        Based on your profile, <?= htmlspecialchars($sc['scenario_type'] === 'yes' ? 'pursuing' : 'not pursuing') ?> this decision
                        <?php if ($stats['budget'] < 0): ?> may strain budget slightly<?php else: ?> is budget friendly<?php endif; ?> and
                        <?php if ($stats['time'] < 10): ?> reduces free time<?php else: ?> keeps reasonable free time<?php endif; ?>.
                    </p>
                    <?php
                }
                ?>
            </div>
        </div>
    <?php endif; ?>
</section>
<?php endforeach; ?>

<a class="btn ghost" href="decisions_list.php">Back to decisions</a>
<?php include "../includes/footer.php"; ?>

