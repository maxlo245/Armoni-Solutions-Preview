<?php
/**
 * Compte/deconnexion.php — ferme la session client.
 */
declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/client_auth.php';

client_logout();
header('Location: connexion.php');
exit;
