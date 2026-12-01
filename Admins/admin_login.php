<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/totp.php';
secure_session_start();

if (!empty($_SESSION['admin_id']) && !empty($_SESSION['admin_2fa_ok'])) {
    header('Location: dashboard.php'); exit;
}

const MAX_FAILURES   = 5;    // échecs autorisés
const LOCK_MINUTES   = 15;   // fenêtre de blocage

function login_is_locked(PDO $pdo, string $username, string $ip): bool
{
    $st = $pdo->prepare('SELECT COUNT(*) FROM login_attempts
                         WHERE success = 0 AND attempted_at > (NOW() - INTERVAL ' . LOCK_MINUTES . ' MINUTE)
                           AND (username = ? OR ip = ?)');
    $st->execute([$username, $ip]);
    return (int)$st->fetchColumn() >= MAX_FAILURES;
}
function login_record(PDO $pdo, string $username, string $ip, bool $success): void
{
    $pdo->prepare('INSERT INTO login_attempts (username, ip, success) VALUES (?, ?, ?)')
        ->execute([mb_substr($username, 0, 50), $ip, $success ? 1 : 0]);
}

$pdo   = (new Database())->getConnection('admin');
$error = '';
$ip    = client_ip();

// Étape 2 (code 2FA) uniquement si le mot de passe a été validé il y a moins de 5 minutes
$pendingId = (int)($_SESSION['pending_admin_id'] ?? 0);
if ($pendingId && (int)($_SESSION['pending_expires'] ?? 0) < time()) {
    unset($_SESSION['pending_admin_id'], $_SESSION['pending_expires'], $_SESSION['pending_username']);
    $pendingId = 0;
}
$step = $pendingId ? 'totp' : 'password';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        $error = 'Session expirée, rechargez la page.';
    } elseif (!$pdo) {
        $error = 'Service momentanément indisponible.';
    } elseif ($step === 'password') {
        $username = post_str('username', 50);
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : ''; // mot de passe : jamais modifié
        if (login_is_locked($pdo, $username, $ip)) {
            $error = 'Trop de tentatives. Réessayez dans ' . LOCK_MINUTES . ' minutes.';
        } else {
            $st = $pdo->prepare('SELECT id, username, password_hash FROM admin_users WHERE username = ? AND is_active = 1');
            $st->execute([$username]);
            $u = $st->fetch();
            // Hash factice si l'identifiant n'existe pas : même durée de traitement
            $hash = $u['password_hash'] ?? password_hash('factice', PASSWORD_DEFAULT);
            if ($u && password_verify($password, $hash)) {
                session_regenerate_id(true);
                $_SESSION['pending_admin_id']  = (int)$u['id'];
                $_SESSION['pending_username']  = $u['username'];
                $_SESSION['pending_expires']   = time() + 300;
                $step = 'totp';
            } else {
                login_record($pdo, $username, $ip, false);
                $error = 'Identifiant ou mot de passe incorrect.';
            }
        }
    } else { // étape 2 : code TOTP
        $username = (string)($_SESSION['pending_username'] ?? '');
        if (login_is_locked($pdo, $username, $ip)) {
            unset($_SESSION['pending_admin_id'], $_SESSION['pending_expires'], $_SESSION['pending_username']);
            $step  = 'password';
            $error = 'Trop de tentatives. Réessayez dans ' . LOCK_MINUTES . ' minutes.';
        } else {
            $st = $pdo->prepare('SELECT id, username, totp_secret, last_totp_step FROM admin_users WHERE id = ? AND is_active = 1');
            $st->execute([$pendingId]);
            $u = $st->fetch();
            $code = preg_replace('/\s+/', '', post_str('code', 10));
            $matched = $u ? totp_verify($u['totp_secret'], $code, $u['last_totp_step'] !== null ? (int)$u['last_totp_step'] : null) : false;
            if ($u && $matched !== false) {
                $pdo->prepare('UPDATE admin_users SET last_totp_step = ?, last_login = NOW() WHERE id = ?')->execute([$matched, $u['id']]);
                login_record($pdo, $u['username'], $ip, true);
                session_regenerate_id(true);
                unset($_SESSION['pending_admin_id'], $_SESSION['pending_expires'], $_SESSION['pending_username']);
                $_SESSION['admin_id']        = (int)$u['id'];
                $_SESSION['admin_username']  = $u['username'];
                $_SESSION['admin_2fa_ok']    = true;
                $_SESSION['admin_login_at']  = time();
                $_SESSION['admin_last_seen'] = time();
                $_SESSION['admin_fp']        = admin_fingerprint();   // lie la session au navigateur + IP
                $_SESSION['admin_checked_at'] = time();
                audit_log($pdo, 'connexion');
                header('Location: dashboard.php'); exit;
            }
            login_record($pdo, $username, $ip, false);
            $error = 'Code de vérification invalide.';
        }
    }
}
header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Connexion administrateur — Armoni Solutions</title>
    <style>
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;
             background:#0a0a0a;font-family:"Segoe UI",Inter,-apple-system,BlinkMacSystemFont,sans-serif}
        .box{background:#111;border:1px solid rgba(203,154,39,.35);border-radius:18px;padding:40px;width:100%;max-width:400px;
             box-shadow:0 24px 60px rgba(0,0,0,.6)}
        h1{margin:0 0 6px;font-size:24px;color:#f5f5f5;text-align:center;font-weight:600}
        p.sub{margin:0 0 24px;text-align:center;color:#a3a3a3;font-size:14px}
        label{display:block;margin:14px 0 6px;font-size:13px;letter-spacing:.04em;text-transform:uppercase;color:#a3a3a3}
        input{width:100%;box-sizing:border-box;padding:14px 16px;border:1px solid #333;border-radius:10px;font-size:16px;
              background:#0d0d0d;color:#f5f5f5}
        input:focus{outline:none;border-color:#cb9a27;box-shadow:0 0 0 3px rgba(203,154,39,.18)}
        button{width:100%;margin-top:22px;padding:14px;border:1px solid #cb9a27;border-radius:999px;background:#cb9a27;
               color:#0a0a0a;font-size:14px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;cursor:pointer;
               transition:background .2s,transform .2s}
        button:hover{background:#e0af34;transform:translateY(-1px)}
        .err{background:rgba(192,57,43,.14);border:1px solid #c0392b;color:#ffb3a7;padding:10px 14px;border-radius:10px;
             margin-bottom:10px;font-size:14px}
    </style>
</head>
<body>
<div class="box">
    <h1>Espace administrateur</h1>
    <p class="sub"><?= $step === 'password' ? 'Étape 1/2 — Identifiants' : 'Étape 2/2 — Code de votre application d’authentification' ?></p>
    <?php if ($error): ?><div class="err" role="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="admin_login.php" autocomplete="off">
        <?= csrf_field() ?>
        <?php if ($step === 'password'): ?>
            <label for="username">Identifiant</label>
            <input id="username" name="username" type="text" required maxlength="50" autocomplete="username" autofocus>
            <label for="password">Mot de passe</label>
            <input id="password" name="password" type="password" required maxlength="200" autocomplete="current-password">
        <?php else: ?>
            <label for="code">Code à 6 chiffres</label>
            <input id="code" name="code" type="text" required inputmode="numeric" pattern="[0-9 ]{6,7}" maxlength="7" autocomplete="one-time-code" autofocus>
        <?php endif; ?>
        <button type="submit">Continuer</button>
    </form>
</div>
</body>
</html>
