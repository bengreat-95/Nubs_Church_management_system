<?php

require_once __DIR__ . '/phone.php';

/** Anything that can deliver one SMS. Lets us swap the real gateway for a fake one in tests. */
interface SmsGateway
{
    /** @return array{ok: bool, response: string} */
    public function send(string $to, string $message): array;
}

/** Sandbox gateway: does not touch the network. Used for demos, development and tests. */
class SandboxGateway implements SmsGateway
{
    public function send(string $to, string $message): array
    {
        return ['ok' => true, 'response' => 'SANDBOX: not sent'];
    }
}

/** Live gateway: Arkesel SMS API (GET /sms/api?action=send-sms ...). */
class ArkeselGateway implements SmsGateway
{
    private string $apiKey;
    private string $sender;
    private string $url;

    public function __construct(string $apiKey, string $sender, string $url)
    {
        $this->apiKey = $apiKey;
        $this->sender = $sender;
        $this->url    = $url;
    }

    public function send(string $to, string $message): array
    {
        $query = http_build_query([
            'action'  => 'send-sms',
            'api_key' => $this->apiKey,
            'to'      => $to,
            'from'    => $this->sender,
            'sms'     => $message,
        ]);

        $ch = curl_init($this->url . '?' . $query);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_CONNECTTIMEOUT => 8,
        ]);
        $body = curl_exec($ch);
        $err  = curl_error($ch);
        $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($body === false) {
            return ['ok' => false, 'response' => 'Network error: ' . $err];
        }
        $json = json_decode($body, true);
        $ok = $http === 200 && is_array($json) && strtolower((string) ($json['code'] ?? '')) === 'ok';
        return ['ok' => $ok, 'response' => mb_substr($body, 0, 250)];
    }
}

function smsGateway(): SmsGateway
{
    if (SMS_MODE === 'live' && SMS_API_KEY !== '') {
        return new ArkeselGateway(SMS_API_KEY, SMS_SENDER_ID, SMS_API_URL);
    }
    return new SandboxGateway();
}

/* ---------- Message templates (pure functions: easy to unit test) ---------- */

function buildReminderMessage(string $firstName, string $eventName, string $eventDate, string $church): string
{
    $date = date('D, j M Y', strtotime($eventDate));
    return "Hello $firstName, reminder: $eventName holds on $date. God bless you. - $church";
}

function buildAbsenceMessage(string $firstName, string $eventName, string $eventDate, string $church): string
{
    $date = date('j M Y', strtotime($eventDate));
    return "Hello $firstName, we missed you at $eventName on $date. We hope all is well. - $church";
}

function buildReceiptMessage(string $firstName, float $amount, string $type, string $date, string $church): string
{
    return sprintf('Dear %s, we received your %s of GHS %s on %s. Thank you. - %s',
        $firstName, strtolower($type), number_format($amount, 2), date('j M Y', strtotime($date)), $church);
}

/* ---------- Sending + audit log ---------- */

/**
 * Validate the phone number, send through the gateway and record the outcome in sms_log.
 * Returns 'sent', 'failed' or 'invalid_number'.
 */
function sendSmsAndLog(PDO $pdo, SmsGateway $gw, ?int $memberId, ?string $rawPhone, string $message, string $type): string
{
    $to = normalizeGhanaPhone($rawPhone);

    if ($to === null) {
        $status = 'invalid_number';
        $response = 'Phone number missing or not a valid Ghana mobile number';
        $to = (string) $rawPhone;
    } else {
        $res = $gw->send($to, $message);
        $status = $res['ok'] ? 'sent' : 'failed';
        $response = $res['response'];
    }

    $stmt = $pdo->prepare(
        'INSERT INTO sms_log (member_id, phone, message_type, message, status, gateway_response)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$memberId, $to, $type, $message, $status, $response]);

    return $status;
}
