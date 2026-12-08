<?php

require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';

$activePage = 'departments';
$pdo = getConnection();

$message = '';
$messageType = '';
$editRow = null;

// ---- Handle Delete ----
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    try {
        $stmt = $pdo->prepare('DELETE FROM department WHERE department_id = ?');
        $stmt->execute([$id]);
        $message = 'Department deleted successfully.';
        $messageType = 'success';
    } catch (PDOException $e) {
        $message = 'Could not delete department (it may still have members assigned to it).';
        $messageType = 'error';
    }
}

// ---- Handle Add / Update ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['department_name'] ?? '');
    $leader = trim($_POST['leader_name'] ?? '');
    $id = $_POST['department_id'] ?? '';

    if ($name === '' || $leader === '') {
        $message = 'Department name and leader name are required.';
        $messageType = 'error';
    } else {
        try {
            if ($id !== '') {
                $stmt = $pdo->prepare('UPDATE department SET department_name = ?, leader_name = ? WHERE department_id = ?');
                $stmt->execute([$name, $leader, (int) $id]);
                $message = 'Department updated successfully.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO department (department_name, leader_name) VALUES (?, ?)');
                $stmt->execute([$name, $leader]);
                $message = 'Department added successfully.';
            }
            $messageType = 'success';
        } catch (PDOException $e) {
            $message = 'Error saving department: department name may already exist.';
            $messageType = 'error';
        }
    }
}

// ---- Handle Edit (load row into form) ----
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM department WHERE department_id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $editRow = $stmt->fetch();
}

// ---- Search ----
$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare(
        'SELECT * FROM department WHERE department_name LIKE ? OR leader_name LIKE ? ORDER BY department_name'
    );
    $like = '%' . $search . '%';
    $stmt->execute([$like, $like]);
} else {
    $stmt = $pdo->query('SELECT * FROM department ORDER BY department_name');
}
$departments = $stmt->fetchAll();

require __DIR__ . '/views/departments_view.php';
