<?php

require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';

$activePage = 'events';
$pdo = getConnection();

$message = '';
$messageType = '';
$editRow = null;

$eventTypes = ['Service', 'Bible Study', 'Crusade', 'Rehearsal', 'Meeting', 'Other'];

// ---- Handle Delete ----
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    try {
        $stmt = $pdo->prepare('DELETE FROM event WHERE event_id = ?');
        $stmt->execute([$id]);
        $message = 'Event deleted successfully.';
        $messageType = 'success';
    } catch (PDOException $e) {
        $message = 'Could not delete event (it may still have attendance records).';
        $messageType = 'error';
    }
}

// ---- Handle Add / Update ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['event_name'] ?? '');
    $date = $_POST['event_date'] ?? '';
    $type = trim($_POST['event_type'] ?? '');
    $id = $_POST['event_id'] ?? '';

    if ($name === '' || $date === '' || $type === '') {
        $message = 'Event name, date, and type are required.';
        $messageType = 'error';
    } else {
        try {
            if ($id !== '') {
                $stmt = $pdo->prepare('UPDATE event SET event_name=?, event_date=?, event_type=? WHERE event_id=?');
                $stmt->execute([$name, $date, $type, (int) $id]);
                $message = 'Event updated successfully.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO event (event_name, event_date, event_type) VALUES (?, ?, ?)');
                $stmt->execute([$name, $date, $type]);
                $message = 'Event added successfully.';
            }
            $messageType = 'success';
        } catch (PDOException $e) {
            $message = 'Error saving event: ' . htmlspecialchars($e->getMessage());
            $messageType = 'error';
        }
    }
}

// ---- Handle Edit ----
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM event WHERE event_id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $editRow = $stmt->fetch();
}

// ---- Search ----
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare('SELECT * FROM event WHERE event_name LIKE ? OR event_type LIKE ? ORDER BY event_date DESC');
    $like = '%' . $search . '%';
    $stmt->execute([$like, $like]);
} else {
    $stmt = $pdo->query('SELECT * FROM event ORDER BY event_date DESC');
}
$events = $stmt->fetchAll();

require __DIR__ . '/views/events_view.php';
