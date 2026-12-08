<?php

require_once __DIR__ . '/includes/auth.php';
requireLogin();
require_once __DIR__ . '/includes/db.php';

$activePage = 'index';
$pdo = getConnection();

$counts = [];
$counts['members']       = (int) $pdo->query('SELECT COUNT(*) FROM member')->fetchColumn();
$counts['departments']   = (int) $pdo->query('SELECT COUNT(*) FROM department')->fetchColumn();
$counts['events']        = (int) $pdo->query('SELECT COUNT(*) FROM event')->fetchColumn();
$counts['contributions'] = (int) $pdo->query('SELECT COALESCE(SUM(amount),0) FROM contribution')->fetchColumn();

$recentEvents = $pdo->query(
    'SELECT event_name, event_date, event_type FROM event ORDER BY event_date DESC LIMIT 5'
)->fetchAll();

require __DIR__ . '/views/dashboard_view.php';
