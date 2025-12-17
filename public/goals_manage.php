<?php
require_once "../config/config.php";
require_once "../includes/auth.php";

$user_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);
$msg = flash('msg');
$error = '';

if ($action === 'delete' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $del = $pdo->prepare("DELETE FROM user_goals WHERE id=? AND user_id=?");
    $del->execute([$id, $user_id]);
    $_SESSION['msg'] = "Goal deleted.";
    header("Location: goals_manage.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($action, ['create','edit'], true)) {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $category = $_POST['category'] ?? 'other';
    $target_date = $_POST['target_date'] ?: null;
    $priority = (int)($_POST['priority'] ?? 3);
    $status = $_POST['status'] ?? 'active';

    if (!$title) {
        $error = "Title required.";
    } else {
        if ($action === 'create') {
            $stmt = $pdo->prepare("INSERT INTO user_goals (user_id,title,description,category,target_date,priority,status) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([$user_id,$title,$description,$category,$target_date,$priority,$status]);
            $_SESSION['msg'] = "Goal created.";
        } else {
            $stmt = $pdo->prepare("UPDATE user_goals SET title=?, description=?, category=?, target_date=?, priority=?, status=? WHERE id=? AND user_id=?");
            $stmt->execute([$title,$description,$category,$target_date,$priority,$status,$id,$user_id]);
            $_SESSION['msg'] = "Goal updated.";
        }
        header("Location: goals_manage.php");
        exit;
    }
}

$currentGoal = null;
if ($action === 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM user_goals WHERE id=? AND user_id=?");
    $stmt->execute([$id, $user_id]);
    $currentGoal = $stmt->fetch();
    if (!$currentGoal) { $action = 'list'; }
}

$goals = $pdo->prepare("SELECT * FROM user_goals WHERE user_id=? ORDER BY created_at DESC");
$goals->execute([$user_id]);

include "../includes/header.php";
?>
<h1>Goals</h1>
<?php if ($msg): ?><div class="alert success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<?php if ($action === 'list'): ?>
    <a class="btn" href="?action=create">Create goal</a>
    <table class="table">
        <tr><th>Title</th><th>Category</th><th>Target</th><th>Priority</th><th>Status</th><th>Actions</th></tr>
        <?php foreach ($goals as $g): ?>
            <tr>
                <td><?= htmlspecialchars($g['title']) ?></td>
                <td><?= htmlspecialchars($g['category']) ?></td>
                <td><?= htmlspecialchars($g['target_date']) ?></td>
                <td><?= htmlspecialchars($g['priority']) ?></td>
                <td><?= htmlspecialchars($g['status']) ?></td>
                <td>
                    <a href="?action=edit&id=<?= $g['id'] ?>">Edit</a>
                    <form method="POST" action="?action=delete&id=<?= $g['id'] ?>" style="display:inline" onsubmit="return confirm('Delete goal?');">
                        <button type="submit" class="linklike">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if ($goals->rowCount() === 0): ?><tr><td colspan="6" style="color:#6b7280;">No goals yet.</td></tr><?php endif; ?>
    </table>
<?php else: ?>
    <h2><?= $action === 'create' ? 'Create' : 'Edit' ?> goal</h2>
    <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="POST" class="form-grid">
        <label>Title</label>
        <input name="title" required value="<?= htmlspecialchars($currentGoal['title'] ?? '') ?>">
        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($currentGoal['description'] ?? '') ?></textarea>
        <label>Category</label>
        <select name="category">
            <?php foreach (['career','health','finance','learning','lifestyle','other'] as $c): ?>
                <option value="<?= $c ?>" <?= (($currentGoal['category'] ?? '') === $c) ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
            <?php endforeach; ?>
        </select>
        <label>Target date</label>
        <input type="date" name="target_date" value="<?= htmlspecialchars($currentGoal['target_date'] ?? '') ?>">
        <label>Priority (1-5)</label>
        <input type="number" name="priority" min="1" max="5" value="<?= htmlspecialchars($currentGoal['priority'] ?? 3) ?>">
        <label>Status</label>
        <select name="status">
            <?php foreach (['active','paused','completed'] as $s): ?>
                <option value="<?= $s ?>" <?= (($currentGoal['status'] ?? '') === $s) ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit"><?= $action === 'create' ? 'Save Goal' : 'Update Goal' ?></button>
        <a class="btn ghost" href="goals_manage.php">Back to list</a>
    </form>
<?php endif; ?>
<?php include "../includes/footer.php"; ?>

