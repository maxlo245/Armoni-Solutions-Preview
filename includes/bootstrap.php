<?php
declare(strict_types=1);

/* Acces direct interdit : ce fichier est fait pour etre inclus par une page. */
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit;
}

/**
 * includes/bootstrap.php — Socle de sécurité Armoni Solutions
 * À inclure en PREMIÈRE ligne de chaque page PHP :
 *     require_once __DIR__ . '/../includes/bootstrap.php';
 *
 * Fournit : erreurs masquées, variables d'environnement, session durcie,
 * en-têtes HTTP de sécurité, CSRF, validation/filtrage, authentification admin.
 */
if (defined('ARMONI_BOOTSTRAP')) { return; }
define('ARMONI_BOOTSTRAP', true);
define('APP_ROOT', dirname(__DIR__));

/* Durées de session admin (secondes) */
const ADMIN_IDLE_TIMEOUT     = 1800;   // 30 min d'inactivité
const ADMIN_ABSOLUTE_TIMEOUT = 28800;  // 8 h maximum
/* Version de la politique de confidentialité (preuve du consentement) */
const POLICY_VERSION = '2026-01';

/* ------------------------------------------------------------------ */
/* 1. Erreurs : journalisées, jamais affichées au visiteur             */
/* ------------------------------------------------------------------ */
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

/* ------------------------------------------------------------------ */
/* 2. Variables d'environnement (secrets hors du code source)          */
/* ------------------------------------------------------------------ */
function env(string $key, ?string $default = null): ?string
{
    static $vars = null;
    if ($vars === null) {
        $vars = [];
        // 1) idéalement HORS du dossier web ; 2) à défaut config/.env protégé par .htaccess
        $candidates = [dirname(APP_ROOT) . '/armoni.env', APP_ROOT . '/config/.env'];
        foreach ($candidates as $file) {
            if (is_readable($file)) {
                foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
                    $line = trim($line);
                    if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) { continue; }
                    [$k, $v] = explode('=', $line, 2);
                    $vars[trim($k)] = trim($v, " \t\"'");
                }
                break;
            }
        }
    }
    if (isset($vars[$key])) { return $vars[$key]; }
    $fromOs = getenv($key);
    return $fromOs !== false ? $fromOs : $default;
}

/* ------------------------------------------------------------------ */
/* 3. HTTPS, session durcie, en-têtes de sécurité                      */
/* ------------------------------------------------------------------ */
function app_is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function client_ip(): string
{
    // REMOTE_ADDR uniquement : X-Forwarded-For est falsifiable par le client
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

// Réglages appliqués à tout session_start() ultérieur, y compris dans les anciens fichiers
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_trans_sid', '0');
    ini_set('session.cookie_httponly', '1');
    session_name('ARMONISESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => app_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

function secure_session_start(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
}

function send_security_headers(): void
{
    if (headers_sent()) { return; }
    header_remove('X-Powered-By');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
    header('Cross-Origin-Opener-Policy: same-origin');
    if (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/Admins/') !== false) {
        header('X-Robots-Tag: noindex, nofollow');
    }
    if (app_is_https()) {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
    // 'unsafe-inline' est nécessaire tant que les pages contiennent du JS/CSS en ligne.
    // Étape suivante : déplacer ces scripts dans /js et retirer 'unsafe-inline'.
    header("Content-Security-Policy: default-src 'self'; "
        . "script-src 'self' 'unsafe-inline'; "
        . "style-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com; "
        . "font-src 'self' https://cdnjs.cloudflare.com data:; "
        . "img-src 'self' data:; connect-src 'self'; "
        . "frame-ancestors 'none'; base-uri 'self'; form-action 'self'; object-src 'none'");
}
send_security_headers();

/* ------------------------------------------------------------------ */
/* 4. Sortie HTML sûre, CSRF                                           */
/* ------------------------------------------------------------------ */
function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    secure_session_start();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_valid($token): bool
{
    secure_session_start();
    return is_string($token) && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/* ------------------------------------------------------------------ */
/* 5. Validation et filtrage des saisies (côté serveur = source de vérité) */
/* ------------------------------------------------------------------ */
const RX_NAME     = '/^[\p{L}\p{M}][\p{L}\p{M}\' .\-]{0,79}$/u';
const RX_PHONE_FR = '/^(?:(?:\+|00)33|0)\s?[1-9](?:[\s.\-]?\d{2}){4}$/';
const RX_DATE     = '/^\d{4}-\d{2}-\d{2}$/';

/** Lit un champ POST texte : supprime les caractères de contrôle, tronque, trim. */
function post_str(string $key, int $max = 255): string
{
    $v = $_POST[$key] ?? '';
    if (!is_string($v)) { return ''; }
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '';
    $trimmed = trim($v);
    return function_exists('mb_substr') ? mb_substr($trimmed, 0, $max, 'UTF-8') : substr($trimmed, 0, $max);
}

function valid_email(string $v): bool
{
    return strlen($v) <= 254 && !preg_match('/[\r\n]/', $v) && filter_var($v, FILTER_VALIDATE_EMAIL) !== false;
}
function valid_name(string $v): bool   { return (bool)preg_match(RX_NAME, $v); }
function valid_phone(string $v): bool  { return (bool)preg_match(RX_PHONE_FR, $v); }
function valid_date(string $v): bool
{
    if (!preg_match(RX_DATE, $v)) { return false; }
    $d = DateTime::createFromFormat('Y-m-d', $v);
    return $d !== false && $d->format('Y-m-d') === $v;
}

/** Limite le nombre de soumissions par session (complément, pas un remède anti-bot complet). */
function throttle(string $bucket, int $max, int $windowSeconds): bool
{
    secure_session_start();
    $now  = time();
    $hits = array_filter($_SESSION['throttle'][$bucket] ?? [], fn($t) => $t > $now - $windowSeconds);
    if (count($hits) >= $max) { $_SESSION['throttle'][$bucket] = $hits; return false; }
    $hits[] = $now;
    $_SESSION['throttle'][$bucket] = array_values($hits);
    return true;
}

/** Politique de mots de passe : renvoie la liste des règles non respectées. */
function password_policy_errors(string $pwd, string $username = ''): array
{
    $errors = [];
    $pwdLen = function_exists('mb_strlen') ? mb_strlen($pwd, 'UTF-8') : strlen($pwd);
    if ($pwdLen < 14) { $errors[] = '14 caractères minimum'; }
    $classes = (preg_match('/[a-z]/', $pwd) ? 1 : 0) + (preg_match('/[A-Z]/', $pwd) ? 1 : 0)
             + (preg_match('/\d/', $pwd) ? 1 : 0) + (preg_match('/[^a-zA-Z\d]/', $pwd) ? 1 : 0);
    if ($classes < 3) { $errors[] = 'au moins 3 types parmi minuscules, majuscules, chiffres, symboles'; }
    $lower = function_exists('mb_strtolower') ? mb_strtolower($pwd, 'UTF-8') : strtolower($pwd);
    $userLower = function_exists('mb_strtolower') ? mb_strtolower($username, 'UTF-8') : strtolower($username);
    if ($username !== '' && str_contains($lower, $userLower)) { $errors[] = "ne doit pas contenir l'identifiant"; }
    foreach (['password', 'motdepasse', 'azerty', 'qwerty', 'admin', 'armoni', '123456'] as $weak) {
        if (str_contains($lower, $weak)) { $errors[] = "ne doit pas contenir un mot courant ($weak)"; break; }
    }
    return $errors;
}

/* ------------------------------------------------------------------ */
/* 6. Authentification administrateur (mot de passe + 2FA)             */
/* ------------------------------------------------------------------ */
function admin_session_destroy(): void
{
    secure_session_start();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'] ?? '', (bool)$p['secure'], (bool)$p['httponly']);
    }
    session_destroy();
}

/** Bloque l'accès si l'admin n'est pas pleinement authentifié (mot de passe ET 2FA). */
/**
 * Empreinte de session admin : lie la session au navigateur et à l'adresse IP.
 * Un cookie volé et rejoué ailleurs ne passe pas.
 */
function admin_fingerprint(): string
{
    $salt = (string)(env('SESSION_SALT') ?: 'armoni-session');
    return hash('sha256', $salt . '|' . ($_SERVER['HTTP_USER_AGENT'] ?? '') . '|' . client_ip());
}

/** Vérifie en base (au plus une fois par minute) que le compte admin est toujours actif. */
function admin_still_active(int $adminId): bool
{
    try {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', env('DB_HOST'), env('DB_NAME'));
        $pdo = new PDO($dsn, (string)env('DB_ADMIN_USER'), (string)env('DB_ADMIN_PASS'), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 3,
        ]);
        $st = $pdo->prepare('SELECT is_active FROM admin_users WHERE id = ? LIMIT 1');
        $st->execute([$adminId]);
        $val = $st->fetchColumn();
        return $val !== false && (int)$val === 1;
    } catch (Throwable $e) {
        error_log('admin_still_active: ' . $e->getMessage());
        return true;   // base indisponible : on ne coupe pas la session, l'accès aux données échouera de toute façon
    }
}

function require_admin(bool $json = false): array
{
    secure_session_start();
    $now = time();
    $ok  = !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_2fa_ok']);

    // 1) la session doit venir du même navigateur / de la même IP
    if ($ok && !hash_equals((string)($_SESSION['admin_fp'] ?? ''), admin_fingerprint())) {
        admin_session_destroy();
        $ok = false;
    }

    // 2) le compte doit toujours exister et être actif (vérifié au plus une fois par minute)
    if ($ok && $now - (int)($_SESSION['admin_checked_at'] ?? 0) > 60) {
        if (!admin_still_active((int)$_SESSION['admin_id'])) {
            admin_session_destroy();
            $ok = false;
        } else {
            $_SESSION['admin_checked_at'] = $now;
        }
    }

    if ($ok && ($now - (int)($_SESSION['admin_last_seen'] ?? 0) > ADMIN_IDLE_TIMEOUT
             || $now - (int)($_SESSION['admin_login_at'] ?? 0) > ADMIN_ABSOLUTE_TIMEOUT)) {
        admin_session_destroy();
        $ok = false;
    }
    if (!$ok) {
        if ($json) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            exit(json_encode(['success' => false, 'error' => 'Non autorisé']));
        }
        header('Location: admin_login.php');
        exit;
    }
    $_SESSION['admin_last_seen'] = $now;
    header('Cache-Control: no-store');
    return ['id' => (int)$_SESSION['admin_id'], 'username' => (string)($_SESSION['admin_username'] ?? '')];
}

/** Tables administrables : liste blanche UNIQUE (jamais de nom de table venant de l'URL). */
function admin_tables(): array
{
    return [
        'contacts'            => ['status_col' => 'status', 'read' => 'READ',    'unread' => 'NOT READ'],
        'demandes_production' => ['status_col' => 'statut', 'read' => 'traitee', 'unread' => 'nouvelle'],
        'demandes_service'    => ['status_col' => 'statut', 'read' => 'traitee', 'unread' => 'nouvelle'],
        'staff_management'    => ['status_col' => 'statut', 'read' => 'traitee', 'unread' => 'nouvelle'],
        'staff_pizzaiolo'     => ['status_col' => null,     'read' => null,      'unread' => null],
        'users'               => ['status_col' => null,     'read' => null,      'unread' => null],
    ];
}

/** Journal d'audit en base (remplace admin_access.log, qui était public dans le dépôt). */
function audit_log(PDO $pdo, string $action, ?string $table = null, ?int $recordId = null): void
{
    try {
        $st = $pdo->prepare('INSERT INTO admin_audit (admin_id, action, table_name, record_id, ip) VALUES (?, ?, ?, ?, ?)');
        $st->execute([(int)($_SESSION['admin_id'] ?? 0), $action, $table, $recordId, client_ip()]);
    } catch (Throwable $e) {
        error_log('audit_log: ' . $e->getMessage());
    }
}

/* ------------------------------------------------------------------ */
/* 9. Bandeau de consentement cookies (pages HTML uniquement)          */
/* ------------------------------------------------------------------ */
require_once __DIR__ . '/cookie_consent.php';
if (PHP_SAPI !== 'cli' && !headers_sent()) {
    // Injecte le bandeau avant </body> sans modifier les pages ni les réponses JSON.
    ob_start('cookie_consent_inject');
}
