<?php
require_once "../config/config.php";
require_once "../includes/auth.php";

$user_id = $_SESSION['user_id'];
$activeGoals = $pdo->query("SELECT COUNT(*) AS c FROM user_goals WHERE user_id=$user_id AND status='active'")->fetch()['c'] ?? 0;
$habits = $pdo->query("SELECT COUNT(*) AS c FROM user_habits WHERE user_id=$user_id")->fetch()['c'] ?? 0;
$decisions = $pdo->query("SELECT COUNT(*) AS c FROM decisions WHERE user_id=$user_id")->fetch()['c'] ?? 0;

$recentDecisions = $pdo->prepare("SELECT id, title, created_at FROM decisions WHERE user_id=? ORDER BY created_at DESC LIMIT 5");
$recentDecisions->execute([$user_id]);

$nextGoal = $pdo->prepare("SELECT title, target_date FROM user_goals WHERE user_id=? AND status='active' AND target_date IS NOT NULL ORDER BY target_date ASC LIMIT 1");
$nextGoal->execute([$user_id]);
$nextGoal = $nextGoal->fetch();

include "../includes/header.php";
?>
<h1>Hi, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>
<div class="grid">
    <div class="card stat">Active goals: <strong><?= $activeGoals ?></strong></div>
    <div class="card stat">Habits: <strong><?= $habits ?></strong></div>
    <div class="card stat">Decisions: <strong><?= $decisions ?></strong></div>
</div>
<section class="card">
    <h2>Recent decisions</h2>
    <ul>
        <?php foreach ($recentDecisions as $d): ?>
            <li><a href="decision_view.php?id=<?= $d['id'] ?>"><?= htmlspecialchars($d['title']) ?></a> <small>(<?= $d['created_at'] ?>)</small></li>
        <?php endforeach; ?>
        <?php if ($recentDecisions->rowCount() === 0): ?><li style="color:#6b7280;">No decisions yet.</li><?php endif; ?>
    </ul>
    <a class="btn" href="decision_create.php">Create decision</a>
</section>
<section class="card">
    <h2>Today's focus</h2>
    <?php if ($nextGoal): ?>
        <p>Upcoming goal: <strong><?= htmlspecialchars($nextGoal['title']) ?></strong> by <?= htmlspecialchars($nextGoal['target_date']) ?></p>
    <?php else: ?>
        <p>No upcoming goal dates set.</p>
    <?php endif; ?>
    <p>You might want to revisit your learning goals this week.</p>
</section>
<?php include "../includes/footer.php"; ?>

