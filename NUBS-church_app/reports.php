<?php

require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';

$activePage = 'reports';
$pdo = getConnection();

// ---------- 1. Weekly Attendance Report ----------
$weekStart = $_GET['week_start'] ?? date('Y-m-d', strtotime('monday this week'));
$weekEnd = date('Y-m-d', strtotime($weekStart . ' +6 days'));

$stmt = $pdo->prepare(
    'SELECT e.event_name, e.event_date, m.first_name, m.last_name, a.status
     FROM attendance a
     JOIN member m ON a.member_id = m.member_id
     JOIN event e ON a.event_id = e.event_id
     WHERE e.event_date BETWEEN ? AND ?
     ORDER BY e.event_date, m.last_name'
);
$stmt->execute([$weekStart, $weekEnd]);
$weeklyAttendance = $stmt->fetchAll();

// ---------- 2. Monthly Contribution Report ----------
$month = $_GET['month'] ?? date('Y-m');
[$year, $mon] = explode('-', $month);

$stmt = $pdo->prepare(
    'SELECT contribution_type, SUM(amount) AS total, COUNT(*) AS count
     FROM contribution
     WHERE YEAR(contribution_date) = ? AND MONTH(contribution_date) = ?
     GROUP BY contribution_type
     ORDER BY contribution_type'
);
$stmt->execute([$year, $mon]);
$monthlyContrib = $stmt->fetchAll();
$monthlyTotal = array_sum(array_column($monthlyContrib, 'total'));

// ---------- 3. Department Membership Report ----------
$deptMembers = $pdo->query(
    'SELECT d.department_name, m.first_name, m.last_name
     FROM department d
     LEFT JOIN member m ON d.department_id = m.department_id
     ORDER BY d.department_name, m.last_name'
)->fetchAll();

$deptGrouped = [];
foreach ($deptMembers as $row) {
    $deptGrouped[$row['department_name']][] = $row;
}

require __DIR__ . '/views/reports_view.php';
