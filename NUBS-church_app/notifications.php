<?php

require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/sms.php';

$activePage = 'notifications';
$pdo = getConnection();

$message = '';
$messageType = '';

$events = $pdo->query('SELECT event_id, event_name, event_date FROM event ORDER BY event_date DESC')->fetchAll();
$departments = $pdo->query('SELECT department_id, department_name FROM department ORDER BY department_name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action  = $_POST['action'] ?? '';
    $eventId = (int) ($_POST['event_id'] ?? 0);

    if (!csrfValid()) {
        $message = 'Session expired. Please reload the page and try again.';
        $messageType = 'error';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM event WHERE event_id = ?');
        $stmt->execute([$eventId]);
        $event = $stmt->fetch();

        if (!$event) {
            $message = 'Please choose an event.';
            $messageType = 'error';
        } else {
            $recipients = [];
            $builder = null;

            if ($action === 'reminder') {
                $deptId = $_POST['department_id'] ?? '';
                $sql = 'SELECT member_id, first_name, phone_number FROM member';
                $params = [];
                if ($deptId !== '') {
                    $sql .= ' WHERE department_id = ?';
                    $params[] = (int) $deptId;
                }
                $q = $pdo->prepare($sql);
                $q->execute($params);
                $recipients = $q->fetchAll();
                $type = 'reminder';
                $builder = fn($m) => buildReminderMessage($m['first_name'], $event['event_name'], $event['event_date'], CHURCH_NAME);
            } elseif ($action === 'absentees') {
                $q = $pdo->prepare(
                    "SELECT m.member_id, m.first_name, m.phone_number
                     FROM attendance a JOIN member m ON m.member_id = a.member_id
                     WHERE a.event_id = ? AND a.status = 'Absent'"
                );
                $q->execute([$eventId]);
                $recipients = $q->fetchAll();
                $type = 'absence';
                $builder = fn($m) => buildAbsenceMessage($m['first_name'], $event['event_name'], $event['event_date'], CHURCH_NAME);
            }

            if ($builder === null) {
                $message = 'Unknown action.';
                $messageType = 'error';
            } elseif (empty($recipients)) {
                $message = 'No matching members to notify.';
                $messageType = 'error';
            } else {
                $gw = smsGateway();
                $counts = ['sent' => 0, 'failed' => 0, 'invalid_number' => 0];
                foreach ($recipients as $m) {
                    $counts[sendSmsAndLog($pdo, $gw, (int) $m['member_id'], $m['phone_number'], $builder($m), $type)]++;
                }
                $mode = SMS_MODE === 'live' ? '' : ' (sandbox mode: nothing was actually sent)';
                $message = "Done: {$counts['sent']} sent, {$counts['failed']} failed, {$counts['invalid_number']} skipped (bad number)$mode.";
                $messageType = $counts['failed'] > 0 ? 'error' : 'success';
            }
        }
    }
}

$logs = $pdo->query(
    'SELECT l.*, m.first_name, m.last_name
     FROM sms_log l LEFT JOIN member m ON m.member_id = l.member_id
     ORDER BY l.log_id DESC LIMIT 50'
)->fetchAll();

require __DIR__ . '/views/notifications_view.php';
