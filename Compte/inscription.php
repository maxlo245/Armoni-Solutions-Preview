<?php
/**
 * Compte/inscription.php — création d'un compte client.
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
$done   = false;
$values = ['prenom' => '', 'nom' => '', 'email' => '', 'telephone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Session expirée. Rechargez la page et réessayez.';
    } elseif (!throttle('client_register', 5, 600)) {
        $errors[] = 'Trop de tentatives. Réessayez dans quelques minutes.';
    } else {
        $values['prenom']    = post_str('prenom', 80);
        $values['nom']       = post_str('nom', 80);
        $values['email']     = strtolower(post_str('email', 254));
        $values['telephone'] = post_str('telephone', 20);
        $password            = (string)($_POST['password'] ?? '');
        $password2           = (string)($_POST['password2'] ?? '');
        $consent             = isset($_POST['consent']);

        if (!valid_name($values['prenom']))    { $errors[] = 'Prénom invalide (lettres, espaces, tirets).'; }
        if (!valid_name($values['nom']))       { $errors[] = 'Nom invalide (lettres, espaces, tirets).'; }
        if (!valid_email($values['email']))    { $errors[] = 'Adresse e-mail invalide.'; }
        if ($values['telephone'] !== '' && !valid_phone($values['telephone'])) { $errors[] = 'Numéro de téléphone invalide.'; }
        foreach (password_policy_errors($password, $values['email']) as $msg) { $errors[] = 'Mot de passe : ' . $msg; }
        if ($password !== $password2)          { $errors[] = 'Les deux mots de passe ne correspondent pas.'; }
        if (!$consent)                         { $errors[] = 'Vous devez accepter la politique de confidentialité.'; }

        if ($errors === []) {
            $res = client_register($values['email'], $password, $values['prenom'], $values['nom'], $values['telephone']);
            if (!$res['ok']) {
                $errors[] = $res['error'];
            } else {
                if (!empty($res['user_id'])) {
                    $token = client_token_create((int)$res['user_id'], 'verify', CLIENT_TOKEN_VERIFY_HOURS * 60);
                    if ($token) {
                        $link = client_url('verifier.php') . '?token=' . $token;
                        client_mail(
                            $values['email'],
                            'Confirmez votre compte Armoni Solutions',
                            "Bonjour " . $values['prenom'] . ",\n\n"
                            . "Merci pour votre inscription. Confirmez votre adresse en ouvrant ce lien :\n\n"
                            . $link . "\n\n"
                            . "Ce lien expire dans " . CLIENT_TOKEN_VERIFY_HOURS . " heures.\n"
                            . "Si vous n'êtes pas à l'origine de cette demande, ignorez cet e-mail.\n\n"
                            . "Armoni Solutions"
                        );
                    }
                }
                $done = true;
            }
        }
    }
}

compte_header('Créer un compte');
?>
<h1>Créer un compte</h1>
<p class="lead">Suivez vos demandes (traiteur, staff, production) au même endroit.</p>

<?php if ($done): ?>
  <div class="card">
    <?php compte_alert('ok', 'Compte créé. Consultez votre boîte mail pour confirmer votre adresse, puis connectez-vous.'); ?>
    <p class="hint">Rien reçu ? Vérifiez vos indésirables, puis <a href="connexion.php">connectez-vous</a> une fois le lien ouvert.</p>
    <div class="btn-row">
      <a class="btn" href="connexion.php">Aller à la connexion</a>
      <a class="btn btn--ghost" href="../index.php">Retour au site</a>
    </div>
  </div>
<?php else: ?>
  <div class="card">
    <?php foreach ($errors as $err) { compte_alert('error', $err); } ?>
    <form method="post" action="inscription.php" novalidate>
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label for="prenom">Prénom</label>
      <input type="text" id="prenom" name="prenom" value="<?= e($values['prenom']) ?>" required autocomplete="given-name">
      <label for="nom">Nom</label>
      <input type="text" id="nom" name="nom" value="<?= e($values['nom']) ?>" required autocomplete="family-name">
      <label for="email">E-mail</label>
      <input type="email" id="email" name="email" value="<?= e($values['email']) ?>" required autocomplete="email">
      <label for="telephone">Téléphone <span class="hint">(facultatif)</span></label>
      <input type="tel" id="telephone" name="telephone" value="<?= e($values['telephone']) ?>" autocomplete="tel">
      <label for="password">Mot de passe</label>
      <input type="password" id="password" name="password" required autocomplete="new-password">
      <p class="hint">14 caractères minimum, avec au moins 3 types parmi minuscules, majuscules, chiffres, symboles.</p>
      <label for="password2">Confirmer le mot de passe</label>
      <input type="password" id="password2" name="password2" required autocomplete="new-password">
      <label style="text-transform:none;letter-spacing:0;color:var(--txt);font-size:14px;display:flex;gap:10px;align-items:flex-start;margin-top:20px">
        <input type="checkbox" name="consent" value="1" style="width:auto;margin-top:4px">
        <span>J'accepte que mes données soient utilisées pour gérer mes demandes, conformément à la
        <a href="../Legales/Confidentialite.php">politique de confidentialité</a>.</span>
      </label>
      <div class="btn-row">
        <button class="btn" type="submit">Créer mon compte</button>
        <a class="btn btn--ghost" href="connexion.php">J'ai déjà un compte</a>
      </div>
    </form>
  </div>
<?php endif; ?>
<?php compte_footer(); ?>
