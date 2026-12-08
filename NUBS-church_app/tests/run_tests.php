<?php
/**
 * Automated tests -- no framework or database server needed.
 * Run:  php tests/run_tests.php      (exit code 0 = all passed)
 * Uses an in-memory SQLite database to exercise the real auth and SMS code.
 */
declare(strict_types=1);

define('SMS_MODE', 'sandbox'); define('SMS_API_KEY', ''); define('SMS_SENDER_ID', 'NUBS');
define('SMS_API_URL', 'http://invalid.local'); define('CHURCH_NAME', 'NUBS Test');

require __DIR__ . '/../includes/auth.php';
require __DIR__ . '/../includes/sms.php';

$passed = 0; $failed = 0;
function check(string $id, string $name, $actual, $expected): void
{
    global $passed, $failed;
    if ($actual === $expected) { $passed++; echo "PASS  $id  $name\n"; }
    else { $failed++; echo "FAIL  $id  $name\n      expected: " . var_export($expected, true) . "\n      actual:   " . var_export($actual, true) . "\n"; }
}

/** Gateway double that records calls and can be told to fail. */
class FakeGateway implements SmsGateway
{
    public array $sent = [];
    public bool $succeed = true;
    public function send(string $to, string $message): array
    {
        $this->sent[] = [$to, $message];
        return ['ok' => $this->succeed, 'response' => $this->succeed ? 'ok' : 'boom'];
    }
}

function freshDb(): PDO
{
    $pdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $pdo->exec('CREATE TABLE app_user (user_id INTEGER PRIMARY KEY, username TEXT UNIQUE, password_hash TEXT)');
    $pdo->exec('CREATE TABLE sms_log (log_id INTEGER PRIMARY KEY, member_id INTEGER, phone TEXT, message_type TEXT,
                message TEXT, status TEXT, gateway_response TEXT, created_at TEXT DEFAULT CURRENT_TIMESTAMP)');
    return $pdo;
}

// ---- TC-01..TC-07: phone normalisation ----
check('TC-01', 'local 0XX format',            normalizeGhanaPhone('0244123456'), '233244123456');
check('TC-02', '+233 with spaces',            normalizeGhanaPhone('+233 24 412 3456'), '233244123456');
check('TC-03', '9-digit without leading 0',   normalizeGhanaPhone('244123456'), '233244123456');
check('TC-04', 'too short rejected',          normalizeGhanaPhone('02441'), null);
check('TC-05', 'landline/invalid prefix',     normalizeGhanaPhone('0344123456'), null);
check('TC-06', 'null / empty rejected',       [normalizeGhanaPhone(null), normalizeGhanaPhone('')], [null, null]);
check('TC-07', '00233 international prefix', normalizeGhanaPhone('00233554987612'), '233554987612');

// ---- TC-08..TC-10: message templates ----
$m = buildReceiptMessage('Efua', 50, 'Tithe', '2026-07-05', 'NUBS');
check('TC-08', 'receipt contains amount, type, name', [str_contains($m, 'GHS 50.00'), str_contains($m, 'tithe'), str_contains($m, 'Efua')], [true, true, true]);
check('TC-09', 'reminder mentions event + date', str_contains(buildReminderMessage('Yaw', 'Youth Crusade', '2026-07-15', 'NUBS'), 'Youth Crusade') && str_contains(buildReminderMessage('Yaw', 'Youth Crusade', '2026-07-15', 'NUBS'), '15 Jul 2026'), true);
check('TC-10', 'absence message is single SMS-sized (<=160)', strlen(buildAbsenceMessage('Kwabena', 'Sunday Worship Service', '2026-07-05', 'NUBS AAMUSTED')) <= 160, true);

// ---- TC-11..TC-15: sendSmsAndLog (real code, fake gateway, SQLite) ----
$pdo = freshDb(); $gw = new FakeGateway();
check('TC-11', 'valid number -> sent', sendSmsAndLog($pdo, $gw, 1, '0244123456', 'hi', 'reminder'), 'sent');
check('TC-12', 'gateway got international number', $gw->sent[0][0], '233244123456');
check('TC-13', 'invalid number -> skipped, gateway NOT called', [sendSmsAndLog($pdo, $gw, 2, 'abc', 'hi', 'reminder'), count($gw->sent)], ['invalid_number', 1]);
$gw->succeed = false;
check('TC-14', 'gateway failure -> failed', sendSmsAndLog($pdo, $gw, 3, '0554987612', 'hi', 'absence'), 'failed');
check('TC-15', 'every attempt written to sms_log', (int) $pdo->query('SELECT COUNT(*) FROM sms_log')->fetchColumn(), 3);
check('TC-16', 'sandbox gateway never reports failure', (new SandboxGateway())->send('233244123456', 'x')['ok'], true);
check('TC-17', 'default gateway in sandbox mode is SandboxGateway', get_class(smsGateway()), 'SandboxGateway');

// ---- TC-18..TC-21: authentication ----
$pdo = freshDb();
$pdo->prepare('INSERT INTO app_user (username, password_hash) VALUES (?, ?)')->execute(['admin', password_hash('Secret#1', PASSWORD_BCRYPT)]);
check('TC-18', 'correct credentials accepted', verifyCredentials($pdo, 'admin', 'Secret#1'), true);
check('TC-19', 'wrong password rejected',      verifyCredentials($pdo, 'admin', 'wrong'), false);
check('TC-20', 'unknown user rejected',        verifyCredentials($pdo, 'nobody', 'Secret#1'), false);
check('TC-21', 'SQL injection string rejected', verifyCredentials($pdo, "' OR '1'='1", "' OR '1'='1"), false);

// ---- TC-22..TC-23: CSRF ----
$_SESSION = []; $_POST = [];
$tok = csrfToken();
$_POST['csrf'] = $tok;
check('TC-22', 'valid CSRF token accepted', csrfValid(), true);
$_POST['csrf'] = 'forged';
check('TC-23', 'forged CSRF token rejected', csrfValid(), false);

echo "\n$passed passed, $failed failed\n";
exit($failed === 0 ? 0 : 1);
