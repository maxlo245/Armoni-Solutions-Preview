<?php
declare(strict_types=1);

/* Acces direct interdit : ce fichier est fait pour etre inclus par une page. */
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit;
}

/**
 * includes/totp.php — Double authentification TOTP (RFC 6238), sans dépendance.
 * Compatible Google Authenticator, Microsoft Authenticator, Authy, FreeOTP, 2FAS, etc.
 */
const TOTP_B32 = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

function totp_generate_secret(int $bytes = 20): string
{
    $bits = '';
    foreach (str_split(random_bytes($bytes)) as $c) {
        $bits .= str_pad(decbin(ord($c)), 8, '0', STR_PAD_LEFT);
    }
    $out = '';
    foreach (str_split($bits, 5) as $chunk) {
        $out .= TOTP_B32[bindec(str_pad($chunk, 5, '0', STR_PAD_RIGHT))];
    }
    return $out;
}

function totp_base32_decode(string $b32): string
{
    $b32  = strtoupper(preg_replace('/[^A-Z2-7]/i', '', $b32) ?? '');
    $bits = '';
    foreach (str_split($b32) as $c) {
        $bits .= str_pad(decbin((int)strpos(TOTP_B32, $c)), 5, '0', STR_PAD_LEFT);
    }
    $out = '';
    foreach (str_split($bits, 8) as $byte) {
        if (strlen($byte) === 8) { $out .= chr(bindec($byte)); }
    }
    return $out;
}

function totp_code(string $secretB32, int $timeStep): string
{
    $key     = totp_base32_decode($secretB32);
    $counter = pack('N2', ($timeStep >> 32) & 0xFFFFFFFF, $timeStep & 0xFFFFFFFF);
    $hash    = hash_hmac('sha1', $counter, $key, true);
    $offset  = ord($hash[19]) & 0x0F;
    $value   = ((ord($hash[$offset]) & 0x7F) << 24)
             | ((ord($hash[$offset + 1]) & 0xFF) << 16)
             | ((ord($hash[$offset + 2]) & 0xFF) << 8)
             |  (ord($hash[$offset + 3]) & 0xFF);
    return str_pad((string)($value % 1000000), 6, '0', STR_PAD_LEFT);
}

/**
 * Vérifie un code à 6 chiffres (fenêtre ±1 pas de 30 s).
 * Retourne le pas de temps validé (à mémoriser pour interdire le rejeu) ou false.
 */
function totp_verify(string $secretB32, string $code, ?int $lastUsedStep = null, int $window = 1)
{
    if (!preg_match('/^\d{6}$/', $code)) { return false; }
    $current = intdiv(time(), 30);
    for ($i = -$window; $i <= $window; $i++) {
        $step = $current + $i;
        if ($lastUsedStep !== null && $step <= $lastUsedStep) { continue; } // anti-rejeu
        if (hash_equals(totp_code($secretB32, $step), $code)) { return $step; }
    }
    return false;
}

function totp_uri(string $secretB32, string $account, string $issuer = 'Armoni Solutions'): string
{
    return 'otpauth://totp/' . rawurlencode($issuer . ':' . $account)
         . '?secret=' . $secretB32 . '&issuer=' . rawurlencode($issuer) . '&algorithm=SHA1&digits=6&period=30';
}
