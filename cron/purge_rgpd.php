<?php
/**
 * cron/purge_rgpd.php — Suppression des données dont la durée de conservation est dépassée.
 * Usage : php cron/purge_rgpd.php            (simulation : compte seulement)
 *         php cron/purge_rgpd.php --apply    (supprime réellement)
 * À planifier une fois par mois (cron OVH / tâche planifiée).
 *
 * Les durées ci-dessous sont des PROPOSITIONS à faire valider par l'entreprise
 * puis à reporter à l'identique dans la politique de confidentialité.
 */
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require_once __DIR__ . '/../config/database.php';

$apply = in_array('--apply', $argv ?? [], true);
$pdo   = (new Database())->getConnection('admin');
if (!$pdo) { fwrite(STDERR, "Connexion impossible\n"); exit(1); }

// table => [colonne de date, durée en mois]
$rules = [
    'contacts'            => ['created_at',      12],  // prospects : 1 an
    'demandes_service'    => ['date_creation',   36],
    'demandes_production' => ['date_soumission', 36],
    'staff_management'    => ['date_soumission', 36],
    'staff_pizzaiolo'     => ['created_at',      36],
    'login_attempts'      => ['attempted_at',     3],  // 90 jours
    'admin_audit'         => ['created_at',      12],  // journaux : 6 à 12 mois recommandés
];

foreach ($rules as $table => [$col, $months]) {
    try {
        $count = $pdo->prepare("SELECT COUNT(*) FROM `$table` WHERE `$col` < (NOW() - INTERVAL $months MONTH)");
        $count->execute();
        $n = (int)$count->fetchColumn();
        if ($apply && $n > 0) {
            $pdo->prepare("DELETE FROM `$table` WHERE `$col` < (NOW() - INTERVAL $months MONTH)")->execute();
        }
        printf("%-22s > %2d mois : %d ligne(s) %s\n", $table, $months, $n, $apply ? 'supprimée(s)' : 'à supprimer (simulation)');
    } catch (Throwable $e) {
        printf("%-22s ignorée (%s)\n", $table, $e->getMessage());
    }
}
