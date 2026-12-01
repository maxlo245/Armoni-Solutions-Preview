<?php
/**
 * Compte/index.php — tableau de bord du client : ses demandes et son compte.
 */
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/client_auth.php';
require_once __DIR__ . '/_layout.php';

$user = require_client();
$demandes = client_demandes($user['email']);
$nbNouvelles = 0;
foreach ($demandes as $d) {
    if (client_statut_label($d['statut']) === 'Nouvelle') { $nbNouvelles++; }
}

$flash = $_GET['compte'] ?? '';
compte_header('Mon espace', true);
?>
<h1>Bonjour <?= e($user['prenom'] !== '' ? $user['prenom'] : $user['email']) ?></h1>
<p class="lead">
  <?= count($demandes) ?> demande<?= count($demandes) > 1 ? 's' : '' ?> enregistrée<?= count($demandes) > 1 ? 's' : '' ?>
  <?php if ($nbNouvelles > 0): ?> — <?= $nbNouvelles ?> en attente de traitement<?php endif; ?>.
</p>

<?php if ($flash === 'supprime'): compte_alert('ok', 'Votre compte a été supprimé.'); endif; ?>

<div class="card">
  <h2 style="font-size:17px;margin:0 0 16px;font-weight:600">Suivi de mes demandes</h2>
  <?php if ($demandes === []): ?>
    <p class="empty">Aucune demande pour le moment.<br>
      <a href="../Contact/contact.php">Faire une demande</a></p>
  <?php else: ?>
    <table>
      <thead>
        <tr><th>Type</th><th>Date</th><th>Référence</th><th>Statut</th></tr>
      </thead>
      <tbody>
      <?php foreach ($demandes as $d):
            $label = client_statut_label($d['statut']);
            $cls   = $label === 'Traitée' ? 'badge badge--done' : 'badge';
            $date  = $d['date'] !== '' ? date('d/m/Y', strtotime($d['date'])) : '—';
      ?>
        <tr>
          <td><?= e($d['type']) ?></td>
          <td><?= e($date) ?></td>
          <td>#<?= (int)$d['id'] ?></td>
          <td><span class="<?= e($cls) ?>"><?= e($label) ?></span></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <p class="hint">Le statut est mis à jour dès que notre équipe traite la demande. Pour toute précision, répondez à l'e-mail de confirmation.</p>
  <?php endif; ?>
</div>

<div class="card">
  <h2 style="font-size:17px;margin:0 0 16px;font-weight:600">Mes informations</h2>
  <table>
    <tbody>
      <tr><th style="width:150px">Nom</th><td><?= e(trim($user['prenom'] . ' ' . $user['nom'])) ?></td></tr>
      <tr><th>E-mail</th><td><?= e($user['email']) ?></td></tr>
    </tbody>
  </table>
  <div class="btn-row">
    <a class="btn btn--ghost" href="../Contact/contact.php">Nouvelle demande</a>
    <a class="btn btn--ghost" href="deconnexion.php">Se déconnecter</a>
  </div>
</div>

<div class="card">
  <h2 style="font-size:17px;margin:0 0 12px;font-weight:600">Supprimer mon compte</h2>
  <p class="hint" style="margin-top:0">
    Cette action supprime votre accès et vos identifiants. Vos demandes déjà transmises sont conservées
    pour la gestion commerciale et les obligations comptables (voir la
    <a href="../Legales/Confidentialite.php">politique de confidentialité</a>), puis supprimées au terme
    de la durée de conservation.
  </p>
  <form method="post" action="supprimer.php" onsubmit="return confirm('Supprimer définitivement votre compte ? Cette action est irréversible.');">
    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
    <div class="btn-row" style="margin-top:6px">
      <button class="btn btn--danger" type="submit">Supprimer mon compte</button>
    </div>
  </form>
</div>
<?php compte_footer(); ?>
