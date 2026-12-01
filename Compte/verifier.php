<?php
/**
 * Compte/verifier.php — confirmation de l'adresse e-mail via le lien reçu.
 */
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/client_auth.php';
require_once __DIR__ . '/_layout.php';

$token  = is_string($_GET['token'] ?? null) ? $_GET['token'] : '';
$ok     = false;
$userId = client_token_consume($token, 'verify');

if ($userId !== null) {
    $pdo = client_db();
    if ($pdo) {
        $pdo->prepare('UPDATE users SET email_verified = 1 WHERE id = ?')->execute([$userId]);
        $ok = true;
    }
}

if ($ok) {
    header('Location: connexion.php?verif=ok');
    exit;
}

compte_header('Confirmation');
?>
<h1>Confirmation de l'adresse</h1>
<div class="card">
  <?php compte_alert('error', 'Ce lien est invalide ou a expiré. Demandez un nouvel e-mail de confirmation en vous connectant, ou recréez votre compte.'); ?>
  <div class="btn-row">
    <a class="btn" href="connexion.php">Se connecter</a>
    <a class="btn btn--ghost" href="inscription.php">Créer un compte</a>
  </div>
</div>
<?php compte_footer(); ?>
