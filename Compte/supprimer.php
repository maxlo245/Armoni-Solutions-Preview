<?php
/**
 * Compte/supprimer.php — suppression du compte client (POST + CSRF uniquement).
 */
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/client_auth.php';

secure_session_start();
$user = client_current();
if ($user === null) {
    header('Location: connexion.php');
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Requête refusée.');
}

$ok = client_delete_account((int)$user['id']);
client_logout();

header('Location: ' . ($ok ? '../index.php?compte=supprime' : 'index.php'));
exit;
