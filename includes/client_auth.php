<?php
/**
 * includes/client_auth.php — espace client : comptes, connexion, jetons, demandes.
 *
 * Sécurité : mots de passe hachés (Argon2id/bcrypt), jetons à usage unique
 * stockés en SHA-256, verrouillage après 5 échecs, sessions régénérées,
 * e-mails masqués côté réponse (on ne révèle jamais si un compte existe).
 */
declare(strict_types=1);

/* Acces direct interdit : ce fichier est fait pour etre inclus par une page. */
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../config/database.php';

const CLIENT_SESSION_KEY   = 'client_user';
const CLIENT_LOCK_MINUTES  = 15;
const CLIENT_LOCK_ATTEMPTS = 5;
const CLIENT_TOKEN_VERIFY_HOURS = 24;
const CLIENT_TOKEN_RESET_MINUTES = 60;

/** Connexion MySQL du rôle « client ». */
function client_db(): ?PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = (new Database())->getConnection('client');
    }
    return $pdo;
}

/** L'utilisateur connecté, ou null. */
function client_current(): ?array
{
    secure_session_start();
    $id = $_SESSION[CLIENT_SESSION_KEY]['id'] ?? null;
    if (!is_int($id) && !ctype_digit((string)$id)) { return null; }
    return [
        'id'     => (int)$id,
        'email'  => (string)($_SESSION[CLIENT_SESSION_KEY]['email'] ?? ''),
        'prenom' => (string)($_SESSION[CLIENT_SESSION_KEY]['prenom'] ?? ''),
        'nom'    => (string)($_SESSION[CLIENT_SESSION_KEY]['nom'] ?? ''),
    ];
}

/** Redirige vers la connexion si le visiteur n'est pas authentifié. */
function require_client(): array
{
    $user = client_current();
    if ($user === null) {
        header('Location: connexion.php?next=' . urlencode($_SERVER['REQUEST_URI'] ?? 'index.php'));
        exit;
    }
    return $user;
}

function client_login_session(array $user): void
{
    secure_session_start();
    session_regenerate_id(true);
    $_SESSION[CLIENT_SESSION_KEY] = [
        'id'     => (int)$user['id'],
        'email'  => (string)$user['email'],
        'prenom' => (string)($user['prenom'] ?? ''),
        'nom'    => (string)($user['nom'] ?? ''),
    ];
}

function client_logout(): void
{
    secure_session_start();
    unset($_SESSION[CLIENT_SESSION_KEY]);
    session_regenerate_id(true);
}

/* ------------------------------------------------------------------ */
/* Jetons (vérification d'adresse, réinitialisation de mot de passe)    */
/* ------------------------------------------------------------------ */

function client_token_create(int $userId, string $purpose, int $ttlMinutes): ?string
{
    $pdo = client_db();
    if (!$pdo) { return null; }
    $token = bin2hex(random_bytes(32));
    $hash  = hash('sha256', $token);
    $st = $pdo->prepare(
        'INSERT INTO client_tokens (user_id, purpose, token_hash, expires_at)
         VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL ? MINUTE))'
    );
    $st->execute([$userId, $purpose, $hash, $ttlMinutes]);
    return $token;
}

/** Consomme un jeton : renvoie l'id utilisateur, ou null. */
function client_token_consume(string $token, string $purpose): ?int
{
    if (!preg_match('/^[a-f0-9]{64}$/', $token)) { return null; }
    $pdo = client_db();
    if (!$pdo) { return null; }
    $hash = hash('sha256', $token);
    $st = $pdo->prepare(
        'SELECT id, user_id FROM client_tokens
         WHERE token_hash = ? AND purpose = ? AND used_at IS NULL AND expires_at > NOW()
         LIMIT 1'
    );
    $st->execute([$hash, $purpose]);
    $row = $st->fetch();
    if (!$row) { return null; }
    $pdo->prepare('UPDATE client_tokens SET used_at = NOW() WHERE id = ?')->execute([(int)$row['id']]);
    return (int)$row['user_id'];
}

/* ------------------------------------------------------------------ */
/* E-mails                                                            */
/* ------------------------------------------------------------------ */

function client_mail(string $to, string $subject, string $body): bool
{
    $from = (string)(env('MAIL_FROM') ?: ('no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost')));
    $headers = [
        'From: Armoni Solutions <' . $from . '>',
        'Reply-To: ' . (string)(env('MAIL_TO') ?: $from),
        'Content-Type: text/plain; charset=UTF-8',
        'MIME-Version: 1.0',
    ];
    $ok = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));
    if (!$ok) {
        error_log('client_mail: echec envoi vers ' . $to);
    }
    return $ok;
}

/** URL absolue vers une page de l'espace client. */
function client_url(string $page = ''): string
{
    $https = app_is_https();
    $host  = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $dir   = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/Compte/index.php')), '/');
    return ($https ? 'https' : 'http') . '://' . $host . $dir . '/' . ltrim($page, '/');
}

/* ------------------------------------------------------------------ */
/* Inscription / connexion                                            */
/* ------------------------------------------------------------------ */

/** Crée un compte ; renvoie ['ok'=>bool, 'error'=>string, 'user_id'=>int]. */
function client_register(string $email, string $password, string $prenom, string $nom, string $telephone = ''): array
{
    $pdo = client_db();
    if (!$pdo) { return ['ok' => false, 'error' => 'Service momentanément indisponible.']; }

    $st = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $st->execute([$email]);
    if ($st->fetch()) {
        // On ne révèle pas l'existence du compte : même message qu'un succès.
        return ['ok' => true, 'user_id' => 0, 'silent' => true];
    }
    $algo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
    $st = $pdo->prepare(
        'INSERT INTO users (email, password_hash, prenom, nom, telephone) VALUES (?, ?, ?, ?, ?)'
    );
    $st->execute([$email, password_hash($password, $algo), $prenom, $nom, $telephone]);
    return ['ok' => true, 'user_id' => (int)$pdo->lastInsertId()];
}

/** Nombre d'échecs récents pour cet e-mail ou cette IP. */
function client_is_locked(string $email): bool
{
    $pdo = client_db();
    if (!$pdo) { return false; }
    $st = $pdo->prepare(
        'SELECT COUNT(*) FROM client_attempts
         WHERE success = 0 AND attempted_at > (NOW() - INTERVAL ' . CLIENT_LOCK_MINUTES . ' MINUTE)
           AND (email = ? OR ip = ?)'
    );
    $st->execute([$email, client_ip()]);
    return (int)$st->fetchColumn() >= CLIENT_LOCK_ATTEMPTS;
}

function client_record_attempt(string $email, bool $success): void
{
    $pdo = client_db();
    if (!$pdo) { return; }
    $pdo->prepare('INSERT INTO client_attempts (email, ip, success) VALUES (?, ?, ?)')
        ->execute([$email, client_ip(), $success ? 1 : 0]);
}

/** Authentifie ; renvoie ['ok'=>bool,'error'=>string,'user'=>?array]. */
function client_authenticate(string $email, string $password): array
{
    if (client_is_locked($email)) {
        return ['ok' => false, 'error' => 'Trop de tentatives. Réessayez dans ' . CLIENT_LOCK_MINUTES . ' minutes.'];
    }
    $pdo = client_db();
    if (!$pdo) { return ['ok' => false, 'error' => 'Service momentanément indisponible.']; }

    $st = $pdo->prepare('SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
    $st->execute([$email]);
    $user = $st->fetch();

    // Hachage factice : temps de réponse identique même si le compte n'existe pas
    $hash = $user['password_hash'] ?? password_hash('factice-armoni', PASSWORD_BCRYPT);
    if (!$user || !password_verify($password, $hash)) {
        client_record_attempt($email, false);
        return ['ok' => false, 'error' => 'E-mail ou mot de passe incorrect.'];
    }
    if ((int)$user['email_verified'] !== 1) {
        client_record_attempt($email, false);
        return ['ok' => false, 'error' => 'Confirmez d’abord votre adresse e-mail (lien reçu par e-mail).'];
    }
    client_record_attempt($email, true);
    $pdo->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([(int)$user['id']]);
    client_login_session($user);
    return ['ok' => true, 'user' => $user];
}

/* ------------------------------------------------------------------ */
/* Demandes du client (par e-mail)                                    */
/* ------------------------------------------------------------------ */

/** Toutes les demandes liées à une adresse e-mail, les plus récentes d'abord. */
function client_demandes(string $email): array
{
    $pdo = client_db();
    if (!$pdo) { return []; }

    $sources = [
        ['table' => 'contacts',            'label' => 'Message de contact',            'date' => 'created_at',      'statut' => 'status'],
        ['table' => 'demandes_service',    'label' => 'Extra staff — service',         'date' => 'date_creation',   'statut' => 'statut'],
        ['table' => 'staff_management',    'label' => 'Staff management',              'date' => 'date_soumission', 'statut' => 'statut'],
        ['table' => 'staff_pizzaiolo',     'label' => 'Extra staff — pizzaiolo',       'date' => 'created_at',      'statut' => null],
        ['table' => 'demandes_production', 'label' => 'Production & service cuisine',  'date' => 'date_soumission', 'statut' => 'statut'],
    ];

    $out = [];
    foreach ($sources as $src) {
        $t = $src['table'];
        // Noms de tables/colonnes fixes (aucune donnée utilisateur ici)
        $statutCol = $src['statut'] ? "`{$src['statut']}`" : "NULL";
        $sql = "SELECT id, `{$src['date']}` AS cree_le, {$statutCol} AS statut FROM `{$t}` WHERE email = ? ORDER BY `{$src['date']}` DESC LIMIT 50";
        try {
            $st = $pdo->prepare($sql);
            $st->execute([$email]);
            foreach ($st->fetchAll() as $row) {
                $out[] = [
                    'type'      => $src['label'],
                    'id'        => (int)$row['id'],
                    'date'      => (string)($row['cree_le'] ?? ''),
                    'statut'    => $row['statut'] !== null ? (string)$row['statut'] : '',
                ];
            }
        } catch (Throwable $e) {
            error_log('client_demandes ' . $t . ': ' . $e->getMessage());
        }
    }

    usort($out, static fn($a, $b) => strcmp($b['date'], $a['date']));
    return $out;
}

/** Libellé lisible du statut. */
function client_statut_label(string $statut): string
{
    $s = strtolower(trim($statut));
    if ($s === '') { return 'Enregistrée'; }
    if (in_array($s, ['read', 'traitee', 'traité', 'traite', 'done'], true)) { return 'Traitée'; }
    if (in_array($s, ['not read', 'nouvelle', 'new'], true)) { return 'Nouvelle'; }
    return ucfirst($s);
}

/** Supprime le compte et ses jetons (les demandes sont conservées pour la comptabilité). */
function client_delete_account(int $userId): bool
{
    $pdo = client_db();
    if (!$pdo) { return false; }
    try {
        $pdo->beginTransaction();
        $pdo->prepare('DELETE FROM client_tokens WHERE user_id = ?')->execute([$userId]);
        $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$userId]);
        $pdo->commit();
        return true;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) { $pdo->rollBack(); }
        error_log('client_delete_account: ' . $e->getMessage());
        return false;
    }
}
