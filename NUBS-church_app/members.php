<?php

require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';

$activePage = 'members';
$pdo = getConnection();

$message = '';
$messageType = '';
$editRow = null;

$departments = $pdo->query('SELECT * FROM department ORDER BY department_name')->fetchAll();

// ---- Handle Delete ----
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    try {
        $stmt = $pdo->prepare('DELETE FROM member WHERE member_id = ?');
        $stmt->execute([$id]);
        $message = 'Member deleted successfully.';
        $messageType = 'success';
    } catch (PDOException $e) {
        $message = 'Could not delete member (they may have attendance or contribution records).';
        $messageType = 'error';
    }
}

// ---- Handle Add / Update ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName  = trim($_POST['first_name'] ?? '');
    $lastName   = trim($_POST['last_name'] ?? '');
    $gender     = $_POST['gender'] ?? '';
    $dob        = $_POST['date_of_birth'] ?? '';
    $phone      = trim($_POST['phone_number'] ?? '');
    $address    = trim($_POST['address'] ?? '');
    $joinDate   = $_POST['join_date'] ?? '';
    $deptId     = $_POST['department_id'] !== '' ? (int) $_POST['department_id'] : null;
    $id         = $_POST['member_id'] ?? '';

    if ($firstName === '' || $lastName === '' || $gender === '' || $dob === '' || $joinDate === '') {
        $message = 'First name, last name, gender, date of birth, and join date are required.';
        $messageType = 'error';
    } else {
        try {
            if ($id !== '') {
                $stmt = $pdo->prepare(
                    'UPDATE member SET first_name=?, last_name=?, gender=?, date_of_birth=?, phone_number=?, address=?, join_date=?, department_id=?
                     WHERE member_id=?'
                );
                $stmt->execute([$firstName, $lastName, $gender, $dob, $phone ?: null, $address ?: null, $joinDate, $deptId, (int) $id]);
                $message = 'Member updated successfully.';
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO member (first_name, last_name, gender, date_of_birth, phone_number, address, join_date, department_id)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$firstName, $lastName, $gender, $dob, $phone ?: null, $address ?: null, $joinDate, $deptId]);
                $message = 'Member added successfully.';
            }
            $messageType = 'success';
        } catch (PDOException $e) {
            $message = 'Error saving member: ' . htmlspecialchars($e->getMessage());
            $messageType = 'error';
        }
    }
}

// ---- Handle Edit ----
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM member WHERE member_id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $editRow = $stmt->fetch();
}

// ---- Search / Filter ----
$search = trim($_GET['q'] ?? '');
$deptFilter = $_GET['dept'] ?? '';

$sql = 'SELECT m.*, d.department_name FROM member m LEFT JOIN department d ON m.department_id = d.department_id WHERE 1=1';
$params = [];

if ($search !== '') {
    $sql .= ' AND (m.first_name LIKE ? OR m.last_name LIKE ? OR m.phone_number LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if ($deptFilter !== '') {
    $sql .= ' AND m.department_id = ?';
    $params[] = (int) $deptFilter;
}
$sql .= ' ORDER BY m.last_name, m.first_name';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$members = $stmt->fetchAll();

require __DIR__ . '/views/members_view.php';
