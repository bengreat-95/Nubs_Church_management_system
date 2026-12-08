<?php

require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/sms.php';

$activePage = 'contributions';
$pdo = getConnection();

$message = '';
$messageType = '';
$editRow = null;

$members = $pdo->query('SELECT member_id, first_name, last_name FROM member ORDER BY last_name, first_name')->fetchAll();
$contribTypes = ['Tithe', 'Offering', 'Pledge'];

// ---- Handle Delete ----
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare('DELETE FROM contribution WHERE contribution_id = ?');
    $stmt->execute([$id]);
    $message = 'Contribution record deleted successfully.';
    $messageType = 'success';
}

// ---- Handle Add / Update ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $memberId = $_POST['member_id'] ?? '';
    $amount   = $_POST['amount'] ?? '';
    $date     = $_POST['contribution_date'] ?? '';
    $type     = $_POST['contribution_type'] ?? '';
    $id       = $_POST['contribution_id'] ?? '';

    if ($memberId === '' || $amount === '' || $date === '' || $type === '') {
        $message = 'Member, amount, date, and type are all required.';
        $messageType = 'error';
    } elseif (!is_numeric($amount) || (float) $amount <= 0) {
        $message = 'Amount must be a positive number.';
        $messageType = 'error';
    } else {
        try {
            if ($id !== '') {
                $stmt = $pdo->prepare(
                    'UPDATE contribution SET member_id=?, amount=?, contribution_date=?, contribution_type=? WHERE contribution_id=?'
                );
                $stmt->execute([(int) $memberId, (float) $amount, $date, $type, (int) $id]);
                $message = 'Contribution updated successfully.';
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO contribution (member_id, amount, contribution_date, contribution_type) VALUES (?, ?, ?, ?)'
                );
                $stmt->execute([(int) $memberId, (float) $amount, $date, $type]);
                $message = 'Contribution recorded successfully.';
                if (!empty($_POST['send_receipt'])) {
                    $q = $pdo->prepare('SELECT first_name, phone_number FROM member WHERE member_id = ?');
                    $q->execute([(int) $memberId]);
                    $mem = $q->fetch();
                    if ($mem) {
                        $res = sendSmsAndLog($pdo, smsGateway(), (int) $memberId, $mem['phone_number'],
                            buildReceiptMessage($mem['first_name'], (float) $amount, $type, $date, CHURCH_NAME), 'receipt');
                        $message .= $res === 'sent' ? ' SMS receipt sent.' : " SMS receipt not sent ($res).";
                    }
                }
            }
            $messageType = 'success';
        } catch (PDOException $e) {
            $message = 'Error saving contribution: ' . htmlspecialchars($e->getMessage());
            $messageType = 'error';
        }
    }
}

// ---- Handle Edit ----
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM contribution WHERE contribution_id = ?');
    $stmt->execute([(int) $_GET['edit']]);
    $editRow = $stmt->fetch();
}

// ---- Search / Filter ----
$search = trim($_GET['q'] ?? '');
$typeFilter = $_GET['type'] ?? '';

$sql = 'SELECT c.*, m.first_name, m.last_name
        FROM contribution c
        JOIN member m ON c.member_id = m.member_id
        WHERE 1=1';
$params = [];
if ($search !== '') {
    $sql .= ' AND (m.first_name LIKE ? OR m.last_name LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
}
if ($typeFilter !== '') {
    $sql .= ' AND c.contribution_type = ?';
    $params[] = $typeFilter;
}
$sql .= ' ORDER BY c.contribution_date DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$contributions = $stmt->fetchAll();

$totalShown = array_sum(array_column($contributions, 'amount'));

require __DIR__ . '/views/contributions_view.php';
