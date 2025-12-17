<?php
require_once "../config/config.php";
require_once "../includes/auth.php";

$user_id = $_SESSION['user_id'];
$msg = flash('msg');

$decisions = $pdo->prepare("SELECT * FROM decisions WHERE user_id=? ORDER BY created_at DESC");
$decisions->execute([$user_id]);

if (isset($_GET['delete']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_GET['delete'];
    $del = $pdo->prepare("DELETE FROM decisions WHERE id=? AND user_id=?");
    $del->execute([$id, $user_id]);
    $_SESSION['msg'] = "Decision deleted.";
    header("Location: decisions_list.php");
    exit;
}

include "../includes/header.php";
?>
<h1>Decisions</h1>
<?php if ($msg): ?><div class="alert success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
<a class="btn" href="decision_create.php">Create new decision</a>
<table class="table">
    <tr><th>Title</th><th>Type</th><th>Created</th><th>Actions</th></tr>
    <?php foreach ($decisions as $d): ?>
        <tr>
            <td><?= htmlspecialchars($d['title']) ?></td>
            <td><?= htmlspecialchars($d['decision_type']) ?></td>
            <td><?= htmlspecialchars($d['created_at']) ?></td>
            <td>
                <a href="decision_view.php?id=<?= $d['id'] ?>">View</a> |
                <a href="decision_create.php?id=<?= $d['id'] ?>">Edit</a>
                <form method="POST" action="?delete=<?= $d['id'] ?>" style="display:inline" onsubmit="return confirm('Delete decision?');">
                    <button type="submit" class="linklike">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if ($decisions->rowCount() === 0): ?><tr><td colspan="4" style="color:#6b7280;">No decisions yet.</td></tr><?php endif; ?>
</table>
<?php include "../includes/footer.php"; ?>

