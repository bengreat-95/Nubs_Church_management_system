<?php
/*
 * Application configuration.
 * Any value can be overridden with an environment variable so that secrets
 * (API keys, DB password) never have to be committed to GitHub.
 */
function cfg(string $key, string $default = ''): string
{
    $v = getenv($key);
    return ($v === false || $v === '') ? $default : $v;
}

define('DB_HOST', cfg('NUBS_DB_HOST', 'localhost'));
define('DB_NAME', cfg('NUBS_DB_NAME', 'NUBS_church_db'));
define('DB_USER', cfg('NUBS_DB_USER', 'root'));
define('DB_PASS', cfg('NUBS_DB_PASS', ''));

/*
 * SMS (external service) -- Arkesel SMS API v1.
 *   SMS_MODE = 'sandbox'  -> nothing is sent; messages are only written to sms_log (default, safe for demos/tests)
 *   SMS_MODE = 'live'     -> messages are sent through Arkesel (needs SMS_API_KEY)
 */
define('SMS_MODE',      cfg('NUBS_SMS_MODE', 'sandbox'));
define('SMS_API_KEY',   cfg('NUBS_SMS_API_KEY', ''));
define('SMS_SENDER_ID', cfg('NUBS_SMS_SENDER', 'NUBS'));   // max 11 characters
define('SMS_API_URL',   cfg('NUBS_SMS_API_URL', 'https://sms.arkesel.com/sms/api'));
define('CHURCH_NAME',   cfg('NUBS_CHURCH_NAME', 'NUBS AAMUSTED'));
