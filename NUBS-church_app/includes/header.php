<?php

if (!isset($activePage)) {
    $activePage = '';
}

function navClass(string $page, string $activePage): string
{
    return $page === $activePage ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NUBS(USTED-K)Church Management System</title>
    <link rel="stylesheet" href="<?= isset($basePath) ? $basePath : '' ?>css/style.css">
</head>
<body>
<header class="topbar">
    <div class="brand">⛪ NUBS Church Management System</div>
    <nav>
        <a href="index.php" class="<?= navClass('index', $activePage) ?>">Dashboard</a>
        <a href="gallery.php" class="<?= navClass('gallery', $activePage) ?>">Gallery</a>
        <a href="members.php" class="<?= navClass('members', $activePage) ?>">Members</a>
        <a href="departments.php" class="<?= navClass('departments', $activePage) ?>">Departments</a>
        <a href="events.php" class="<?= navClass('events', $activePage) ?>">Events</a>
        <a href="attendance.php" class="<?= navClass('attendance', $activePage) ?>">Attendance</a>
        <a href="contributions.php" class="<?= navClass('contributions', $activePage) ?>">Contributions</a>
        <a href="notifications.php" class="<?= navClass('notifications', $activePage) ?>">SMS</a>
        <a href="reports.php" class="<?= navClass('reports', $activePage) ?>">Reports</a>
        <span class="nav-user">👤 <?= htmlspecialchars(currentUsername()) ?></span>
        <a href="logout.php" class="nav-logout">Logout</a>
    </nav>
</header>
<main class="content<?= !empty($fullBleed) ? ' content-full-bleed' : '' ?>">
