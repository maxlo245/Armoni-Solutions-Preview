<?php
/**
 * Compte/mot-de-passe.php — demande de réinitialisation puis nouveau mot de passe.
 *
 * Sans jeton  : formulaire « saisissez votre e-mail » (réponse toujours neutre).
 * Avec jeton  : formulaire « nouveau mot de passe ».
 */
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/client_auth.php';
require_once __DIR__ . '/_layout.php';

secure_session_start();

$token    = is_string($_GET['token'] ?? $_POST['token'] ?? null) ? (string)($_GET['token'] ?? $_POST['token']) : '';
$mode     = ($token !== '') ? 'reset' : 'request';
$errors   = [];
$notice   = '';
$email    = '';
$userId   = null;

/* Vérifie le jeton avant tout affichage du formulaire de réinitialisation. */
if ($mode === 'reset') {
    $pdo = client_db();
    if ($pdo && preg_match('/^[a-f0-9]{64}$/', $token)) {
        $st = $pdo->prepare('SELECT user_id FROM client_tokens WHERE token_hash = ? AND purpose = ? AND used_at IS NULL AND expires_at > NOW() LIMIT 1');
        $st->execute([hash('sha256', $token), 'reset']);
        $row = $st->fetch();
        if ($row) { $userId = (int)$row['user_id']; }
    }
    if ($userId === null) {
        $errors[] = 'Lien invalide ou expiré. Demandez un nouveau lien.';
        $mode = 'request';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Session expirée. Rechargez la page et réessayez.';
    } elseif (!throttle('client_reset', 5, 900)) {
        $errors[] = 'Trop de tentatives. Réessayez dans quelques minutes.';
    } elseif ($mode === 'request') {
        $email = strtolower(post_str('email', 254));
        if (!valid_email($email)) {
            $errors[] = 'Adresse e-mail invalide.';
        } else {
            $pdo = client_db();
            if ($pdo) {
                $st = $pdo->prepare('SELECT id FROM users WHERE email = ? AND is_active = 1 LIMIT 1');
                $st->execute([$email]);
                $row = $st->fetch();
                if ($row) {
                    $newToken = client_token_create((int)$row['id'], 'reset', CLIENT_TOKEN_RESET_MINUTES);
                    if ($newToken) {
                        $link = client_url('mot-de-passe.php') . '?token=' . $newToken;
                        client_mail(
                            $email,
                            'Réinitialisation de votre mot de passe',
                            "Bonjour,\n\nPour choisir un nouveau mot de passe, ouvrez ce lien :\n\n"
                            . $link . "\n\nCe lien expire dans " . CLIENT_TOKEN_RESET_MINUTES . " minutes.\n"
                            . "Si vous n'êtes pas à l'origine de cette demande, ignorez cet e-mail.\n\nArmoni Solutions"
                        );
                    }
                }
            }
            // Réponse identique que le compte existe ou non
            $notice = 'Si cette adresse correspond à un compte, un e-mail de réinitialisation vient d’être envoyé.';
        }
    } elseif ($userId !== null) {
        $pwd  = (string)($_POST['password'] ?? '');
        $pwd2 = (string)($_POST['password2'] ?? '');
        $policyErrors = password_policy_errors($pwd);
        foreach ($policyErrors as $msg) { $errors[] = 'Mot de passe : ' . $msg; }
        if ($pwd !== $pwd2) { $errors[] = 'Les deux mots de passe ne correspondent pas.'; }

        if ($errors === []) {
            $pdo = client_db();
            if ($pdo) {
                $algo = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_BCRYPT;
                $pdo->beginTransaction();
                $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
                    ->execute([password_hash($pwd, $algo), $userId]);
                $pdo->prepare('UPDATE client_tokens SET used_at = NOW() WHERE user_id = ? AND purpose = ?')
                    ->execute([$userId, 'reset']);
                $pdo->commit();
                header('Location: connexion.php?reset=ok');
                exit;
            }
            $errors[] = 'Service momentanément indisponible.';
        }
    }
}

compte_header($mode === 'reset' ? 'Nouveau mot de passe' : 'Mot de passe oublié');
?>
<h1><?= $mode === 'reset' ? 'Nouveau mot de passe' : 'Mot de passe oublié' ?></h1>
<p class="lead"><?= $mode === 'reset'
    ? 'Choisissez un nouveau mot de passe pour votre compte.'
    : 'Indiquez votre adresse : si un compte existe, un lien de réinitialisation vous sera envoyé.' ?></p>

<div class="card">
  <?php foreach ($errors as $err) { compte_alert('error', $err); } ?>
  <?php if ($notice !== '') { compte_alert('ok', $notice); } ?>

  <?php if ($mode === 'request'): ?>
    <form method="post" action="mot-de-passe.php" novalidate>
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label for="email">E-mail</label>
      <input type="email" id="email" name="email" value="<?= e($email) ?>" required autocomplete="email">
      <div class="btn-row">
        <button class="btn" type="submit">Recevoir le lien</button>
        <a class="btn btn--ghost" href="connexion.php">Retour à la connexion</a>
      </div>
    </form>
  <?php elseif ($userId !== null): ?>
    <form method="post" action="mot-de-passe.php" novalidate>
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="token" value="<?= e($token) ?>">
      <label for="password">Nouveau mot de passe</label>
      <input type="password" id="password" name="password" required autocomplete="new-password">
      <p class="hint">14 caractères minimum, avec au moins 3 types de caractères.</p>
      <label for="password2">Confirmer</label>
      <input type="password" id="password2" name="password2" required autocomplete="new-password">
      <div class="btn-row">
        <button class="btn" type="submit">Enregistrer</button>
        <a class="btn btn--ghost" href="connexion.php">Annuler</a>
      </div>
    </form>
  <?php else: ?>
    <div class="btn-row">
      <a class="btn" href="mot-de-passe.php">Demander un nouveau lien</a>
      <a class="btn btn--ghost" href="connexion.php">Retour à la connexion</a>
    </div>
  <?php endif; ?>
</div>
<?php compte_footer(); ?>
