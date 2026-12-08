<?php

require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';

$activePage = 'attendance';
$pdo = getConnection();

$message = '';
$messageType = '';
$editRow = null;

$members = $pdo->query('SELECT member_id, first_name, last_name FROM member ORDER BY last_name, first_name')->fetchAll();
$events = $pdo->query('SELECT event_id, event_name, event_date FROM event ORDER BY event_date DESC')->fetchAll();

// ---- Handle Delete ----
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM attendance WHERE attendance_id = ?');
    $stmt->execute([$id]);
    $message = 'Attendance record deleted successfully.';
    $messageType = 'success';
}

// ---- Handle Add / Update ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $memberId = $_POST['member_id'] ?? '';
    $eventId  = $_POST['event_id'] ?? '';
    $status   = $_POST['status'] ?? '';
    $id       = $_POST['attendance_id'] ?? '';

    if ($memberId === '' || $eventId === '' || $status === '') {
        $message = 'Member, event, and status are all required.';
        $messageType = 'error';
    } else {
        try {
            if ($id !== '') {
                $stmt = $pdo->prepare('UPDATE attendance SET member_id=?, event_id=?, status=? WHERE attendance_id=?');
                $stmt->execute([(int) $memberId, (int) $eventId, $status, (int) $id]);
                $message = 'Attendance record updated successfully.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO attendance (member_id, event_id, status) VALUES (?, ?, ?)');
                $stmt->execute([(int) $memberId, (int) $eventId, $status]);
                $message = 'Attendance recorded successfully.';
            }
            $messageType = 'success';
        } catch (PDOException $e) {
            // Catches the unique (member_id, event_id) constraint violation
            $message = 'This member has already been marked for that event.';
            $messageType = 'error';
        }
    }
}

// ---- Handle Edit ----
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM attendance WHERE attendance_id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $editRow = $stmt->fetch();
}

// ---- Filter by event ----
$eventFilter = $_GET['event'] ?? '';
$sql = 'SELECT a.*, m.first_name, m.last_name, e.event_name, e.event_date
        FROM attendance a
        JOIN member m ON a.member_id = m.member_id
        JOIN event e ON a.event_id = e.event_id
        WHERE 1=1';
$params = [];
if ($eventFilter !== '') {
    $sql .= ' AND a.event_id = ?';
    $params[] = (int) $eventFilter;
}
$sql .= ' ORDER BY e.event_date DESC, m.last_name';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$attendanceRows = $stmt->fetchAll();

require __DIR__ . '/views/attendance_view.php';
