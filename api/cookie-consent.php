<?php
/**
 * api/cookie-consent.php — enregistre le choix cookies du visiteur.
 *
 * Sauvegarde double :
 *   1. cookie first-party `armoni_cookie_choice` (1 an) pour ne pas réafficher le bandeau ;
 *   2. ligne dans `cookie_consents` (preuve RGPD : choix, version de politique, date).
 *
 * L'IP n'est jamais stockée en clair : on garde un SHA-256 salé. Le rôle MySQL
 * « web » est en INSERT seul, ce qui suffit ici.
 */
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function reply(int $code, array $payload): void
{
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    reply(405, ['ok' => false, 'error' => 'Méthode non autorisée']);
}

$raw = file_get_contents('php://input') ?: '';
$body = [];
if ($raw !== '') {
    $decoded = json_decode($raw, true);
    if (is_array($decoded)) {
        $body = $decoded;
    }
}
if ($body === [] && !empty($_POST)) {
    $body = $_POST;
}

$choice = is_string($body['choice'] ?? null) ? strtolower($body['choice']) : '';
if (!in_array($choice, ['accept', 'refuse'], true)) {
    reply(422, ['ok' => false, 'error' => 'Choix invalide']);
}

/* --- trace côté serveur ------------------------------------------------- */
$stored = false;
try {
    $pdo = (new Database())->getConnection('web');
    if ($pdo) {
        $salt = (string)(env('CONSENT_SALT') ?: 'armoni-consent');
        $ipHash = hash('sha256', $salt . '|' . client_ip());
        $agent = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 180);

        $st = $pdo->prepare(
            'INSERT INTO cookie_consents (choice, policy_version, ip_hash, user_agent)
             VALUES (?, ?, ?, ?)'
        );
        $st->execute([$choice, POLICY_VERSION, $ipHash, $agent]);
        $stored = true;
    }
} catch (Throwable $e) {
    // Base absente ou rôle non configuré : le choix reste mémorisé côté navigateur.
    error_log('cookie-consent: ' . $e->getMessage());
}

/* --- cookie first-party ------------------------------------------------- */
$oneYear = time() + 365 * 24 * 3600;
setcookie('armoni_cookie_choice', $choice, [
    'expires'  => $oneYear,
    'path'     => '/',
    'secure'   => app_is_https(),
    'httponly' => false,   // le bandeau JS doit pouvoir le relire
    'samesite' => 'Lax',
]);

reply(200, [
    'ok'            => true,
    'choice'        => $choice,
    'stored'        => $stored,
    'policyVersion' => POLICY_VERSION,
]);
