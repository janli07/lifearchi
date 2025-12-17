<?php
require_once "../config/config.php";
require_once "../includes/auth.php";

$user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);
$msg = flash('msg');
$error = '';

if ($action === 'delete' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $del = $pdo->prepare("DELETE FROM user_habits WHERE id=? AND user_id=?");
    $del->execute([$id, $user_id]);
    $_SESSION['msg'] = "Habit deleted.";
    header("Location: habits_manage.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['create','edit'], true)) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $frequency = $_POST['frequency'] ?? 'weekly';
    $time = (int)($_POST['avg_time_per_occurrence_minutes'] ?? 0);
    $cost = (float)($_POST['avg_cost_per_occurrence'] ?? 0);
    $impact = $_POST['energy_impact'] ?? 'neutral';

    if (!$name) {
        $error = "Name required.";
    } else {
        if ($action === 'create') {
            $stmt = $pdo->prepare("INSERT INTO user_habits (user_id,name,description,frequency,avg_time_per_occurrence_minutes,avg_cost_per_occurrence,energy_impact) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$user_id,$name,$description,$frequency,$time,$cost,$impact]);
            $_SESSION['msg'] = "Habit created.";
        } else {
            $stmt = $pdo->prepare("UPDATE user_habits SET name=?, description=?, frequency=?, avg_time_per_occurrence_minutes=?, avg_cost_per_occurrence=?, energy_impact=? WHERE id=? AND user_id=?");
            $stmt->execute([$name,$description,$frequency,$time,$cost,$impact,$id,$user_id]);
            $_SESSION['msg'] = "Habit updated.";
        }
        header("Location: habits_manage.php");
        exit;
    }
}

$current = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM user_habits WHERE id=? AND user_id=?");
    $stmt->execute([$id, $user_id]);
    $current = $stmt->fetch();
    if (!$current) { $action = 'list'; }
}

$habits = $pdo->prepare("SELECT * FROM user_habits WHERE user_id=? ORDER BY created_at DESC");
$habits->execute([$user_id]);

include "../includes/header.php";
?>
<h1>Habits</h1>
<?php if ($msg): ?><div class="alert success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($action === 'list'): ?>
    <a class="btn" href="?action=create">Create habit</a>
    <table class="table">
        <tr><th>Name</th><th>Frequency</th><th>Time (min)</th><th>Cost</th><th>Energy</th><th>Actions</th></tr>
        <?php foreach ($habits as $h): ?>
            <tr>
                <td><?= htmlspecialchars($h['name']) ?></td>
                <td><?= htmlspecialchars($h['frequency']) ?></td>
                <td><?= htmlspecialchars($h['avg_time_per_occurrence_minutes']) ?></td>
                <td><?= htmlspecialchars($h['avg_cost_per_occurrence']) ?></td>
                <td><?= htmlspecialchars($h['energy_impact']) ?></td>
                <td>
                    <a href="?action=edit&id=<?= $h['id'] ?>">Edit</a>
                    <form method="POST" action="?action=delete&id=<?= $h['id'] ?>" style="display:inline" onsubmit="return confirm('Delete habit?');">
                        <button type="submit" class="linklike">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if ($habits->rowCount() === 0): ?><tr><td colspan="6" style="color:#6b7280;">No habits yet.</td></tr><?php endif; ?>
    </table>
<?php else: ?>
    <h2><?= $action === 'create' ? 'Create' : 'Edit' ?> habit</h2>
    <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" class="form-grid">
        <label>Name</label>
        <input name="name" required value="<?= htmlspecialchars($current['name'] ?? '') ?>">
        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($current['description'] ?? '') ?></textarea>
        <label>Frequency</label>
        <select name="frequency">
            <?php foreach (['daily','weekly','monthly'] as $f): ?>
                <option value="<?= $f ?>" <?= (($current['frequency'] ?? 'weekly') === $f) ? 'selected' : '' ?>><?= ucfirst($f) ?></option>
            <?php endforeach; ?>
        </select>
        <label>Avg time per occurrence (minutes)</label>
        <input type="number" name="avg_time_per_occurrence_minutes" value="<?= htmlspecialchars($current['avg_time_per_occurrence_minutes'] ?? 0) ?>">
        <label>Avg cost per occurrence</label>
        <input type="number" step="0.01" name="avg_cost_per_occurrence" value="<?= htmlspecialchars($current['avg_cost_per_occurrence'] ?? 0) ?>">
        <label>Energy impact</label>
        <select name="energy_impact">
            <?php foreach (['boost','neutral','drain'] as $e): ?>
                <option value="<?= $e ?>" <?= (($current['energy_impact'] ?? 'neutral') === $e) ? 'selected' : '' ?>><?= ucfirst($e) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit"><?= $action === 'create' ? 'Save Habit' : 'Update Habit' ?></button>
        <a class="btn ghost" href="habits_manage.php">Back to list</a>
    </form>
<?php endif; ?>
<?php include "../includes/footer.php"; ?>

