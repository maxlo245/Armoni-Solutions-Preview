<?php
/**
 * Compte/connexion.php — connexion à l'espace client.
 */
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/client_auth.php';
require_once __DIR__ . '/_layout.php';

secure_session_start();
if (client_current() !== null) {
    header('Location: index.php');
    exit;
}

$errors = [];
$email  = '';
$next   = $_GET['next'] ?? 'index.php';
// On n'accepte qu'un chemin interne, jamais une URL absolue (anti open-redirect)
if (!is_string($next) || preg_match('#^(?:[a-z]+:)?//#i', $next) || str_contains($next, '..')) {
    $next = 'index.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Session expirée. Rechargez la page et réessayez.';
    } elseif (!throttle('client_login', 8, 300)) {
        $errors[] = 'Trop de tentatives. Patientez quelques minutes.';
    } else {
        $email    = strtolower(post_str('email', 254));
        $password = (string)($_POST['password'] ?? '');
        if (!valid_email($email) || $password === '') {
            $errors[] = 'Renseignez votre e-mail et votre mot de passe.';
        } else {
            $res = client_authenticate($email, $password);
            if ($res['ok']) {
                header('Location: ' . $next);
                exit;
            }
            $errors[] = $res['error'];
        }
    }
}

compte_header('Connexion');
?>
<h1>Connexion</h1>
<p class="lead">Accédez au suivi de vos demandes.</p>

<div class="card">
  <?php foreach ($errors as $err) { compte_alert('error', $err); } ?>
  <?php if (isset($_GET['reset']) && $_GET['reset'] === 'ok') { compte_alert('ok', 'Mot de passe modifié. Connectez-vous.'); } ?>
  <?php if (isset($_GET['verif']) && $_GET['verif'] === 'ok') { compte_alert('ok', 'Adresse confirmée. Vous pouvez vous connecter.'); } ?>

  <form method="post" action="connexion.php?next=<?= e(urlencode($next)) ?>" novalidate>
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" value="<?= e($email) ?>" required autocomplete="email">
    <label for="password">Mot de passe</label>
    <input type="password" id="password" name="password" required autocomplete="current-password">
    <div class="btn-row">
      <button class="btn" type="submit">Se connecter</button>
      <a class="btn btn--ghost" href="inscription.php">Créer un compte</a>
    </div>
  </form>
  <p class="hint"><a href="mot-de-passe.php">Mot de passe oublié ?</a></p>
</div>
<?php compte_footer(); ?>
