<?php
declare(strict_types=1);

/* Acces direct interdit : ce fichier est fait pour etre inclus par une page. */
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit;
}

/**
 * includes/form_guard.php — Contrôles communs aux formulaires de demande staff :
 * jeton CSRF, champ piège anti-robot, consentement obligatoire (avec preuve), limitation de débit.
 * Appelé au début de chaque traitement_*.php, dans le bloc « if POST ».
 */
require_once __DIR__ . '/../config/database.php';

function form_guard(string $formName, ?int $recordId = null): void
{
    secure_session_start();
    $reply = function (int $code, bool $ok, string $msg): void {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => $ok, 'status' => $ok ? 'success' : 'error', 'message' => $msg], JSON_UNESCAPED_UNICODE);
        exit;
    };

    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        $reply(403, false, 'Votre session a expiré. Rechargez la page et réessayez.');
    }
    if (trim((string)($_POST['website'] ?? '')) !== '') {          // champ piège rempli = robot
        $reply(200, true, 'Demande enregistrée.');                  // on simule le succès, rien n'est enregistré
    }
    if (($_POST['consent'] ?? '') !== '1') {
        $reply(400, false, 'Vous devez accepter la politique de confidentialité pour envoyer votre demande.');
    }
    if (!throttle($formName, 5, 900)) {
        $reply(429, false, "Trop d'envois récents. Merci de réessayer dans quelques minutes.");
    }

    // Preuve du consentement (RGPD art. 7.1) : formulaire + version de la politique + horodatage
    try {
        $pdo = (new Database())->getConnection();
        if ($pdo) {
            $pdo->prepare('INSERT INTO consent_log (form_name, record_id, policy_version) VALUES (?, ?, ?)')
                ->execute([$formName, $recordId, POLICY_VERSION]);
        }
    } catch (Throwable $e) {
        error_log('consent_log: ' . $e->getMessage());
    }
}
