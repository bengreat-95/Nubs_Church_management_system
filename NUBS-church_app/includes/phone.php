<?php

/**
 * Convert a Ghanaian phone number to international format (233XXXXXXXXX),
 * which is what SMS gateways expect. Returns null if the number is not valid.
 *
 *   0244123456      -> 233244123456
 *   +233 24 412 3456 -> 233244123456
 *   244123456       -> 233244123456
 */
function normalizeGhanaPhone(?string $raw): ?string
{
    if ($raw === null) {
        return null;
    }
    $digits = preg_replace('/\D+/', '', $raw);

    if (strpos($digits, '00233') === 0) {
        $digits = substr($digits, 2);
    }
    if (strpos($digits, '233') === 0 && strlen($digits) === 12) {
        $national = substr($digits, 3);
    } elseif (strlen($digits) === 10 && $digits[0] === '0') {
        $national = substr($digits, 1);
    } elseif (strlen($digits) === 9) {
        $national = $digits;
    } else {
        return null;
    }

    // Ghana mobile numbers start with 2 or 5 (e.g. 24, 20, 55, 27, 50, 26, 54, 59)
    if (!preg_match('/^[25]\d{8}$/', $national)) {
        return null;
    }
    return '233' . $national;
}
