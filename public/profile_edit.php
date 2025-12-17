<?php
require_once "../config/config.php";
require_once "../includes/auth.php";

$user_id = $_SESSION['user_id'];
$msg = '';
$stmt = $pdo->prepare("SELECT * FROM user_profiles WHERE user_id=?");
$stmt->execute([$user_id]);
$profile = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $age = (int)($_POST['age'] ?? 0);
    $occupation = trim($_POST['occupation'] ?? '');
    $hours = (int)($_POST['typical_daily_hours_free'] ?? 0);
    $budget = (float)($_POST['typical_monthly_budget_flex'] ?? 0);
    $focus = $_POST['preferred_energy_focus'] ?? 'balanced';

    if ($profile) {
        $upd = $pdo->prepare("UPDATE user_profiles SET age=?, occupation=?, typical_daily_hours_free=?, typical_monthly_budget_flex=?, preferred_energy_focus=? WHERE user_id=?");
        $upd->execute([$age ?: null, $occupation ?: null, $hours, $budget, $focus, $user_id]);
    } else {
        $ins = $pdo->prepare("INSERT INTO user_profiles (user_id, age, occupation, typical_daily_hours_free, typical_monthly_budget_flex, preferred_energy_focus) VALUES (?,?,?,?,?,?)");
        $ins->execute([$user_id, $age ?: null, $occupation ?: null, $hours, $budget, $focus]);
    }
    $msg = "Profile saved.";
    $stmt->execute([$user_id]);
    $profile = $stmt->fetch();
}

include "../includes/header.php";
?>
<h1>Edit Profile</h1>
<?php if ($msg): ?><div class="alert success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<form method="POST" class="form-grid">
    <label>Age</label>
    <input type="number" name="age" value="<?= htmlspecialchars($profile['age'] ?? '') ?>">
    <label>Occupation</label>
    <input name="occupation" value="<?= htmlspecialchars($profile['occupation'] ?? '') ?>">
    <label>Daily hours free</label>
    <input type="number" name="typical_daily_hours_free" required value="<?= htmlspecialchars($profile['typical_daily_hours_free'] ?? 0) ?>">
    <label>Monthly budget flex</label>
    <input type="number" step="0.01" name="typical_monthly_budget_flex" required value="<?= htmlspecialchars($profile['typical_monthly_budget_flex'] ?? 0) ?>">
    <label>Preferred energy focus</label>
    <select name="preferred_energy_focus">
        <?php foreach (['physical','mental','balanced'] as $opt): ?>
            <option value="<?= $opt ?>" <?= (($profile['preferred_energy_focus'] ?? 'balanced') === $opt) ? 'selected' : '' ?>><?= ucfirst($opt) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Save Profile</button>
</form>
<?php include "../includes/footer.php"; ?>

