<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$activeNav = $activeNav ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Life-Scenario Architect</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/app.js" defer></script>
</head>
<body>
<header class="topbar">
    <div class="logo">Life-Scenario Architect</div>
    <nav>
        <a href="dashboard.php" class="nav-link <?= $activeNav === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
        <a href="profile_edit.php" class="nav-link <?= $activeNav === 'profile' ? 'active' : '' ?>">Profile</a>
        <a href="decisions_list.php" class="nav-link <?= $activeNav === 'decisions' ? 'active' : '' ?>">Decisions</a>
        <a href="goals_manage.php" class="nav-link <?= $activeNav === 'goals' ? 'active' : '' ?>">Goals</a>
        <a href="habits_manage.php" class="nav-link <?= $activeNav === 'habits' ? 'active' : '' ?>">Habits</a>
        <a href="logout.php" class="nav-link">Logout</a>
        <button id="theme-toggle" class="nav-link" title="Toggle theme">🌙</button>
    </nav>
</header>
<main class="container">
