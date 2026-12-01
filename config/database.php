<?php

/* Acces direct interdit : ce fichier est fait pour etre inclus par une page. */
if (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(404);
    exit;
}
/**
 * config/database.php — connexion PDO sans secret dans le code.
 * Les identifiants sont lus dans armoni.env (hors dossier web) ou config/.env.
 *
 * Deux rôles MySQL aux droits minimaux :
 *   getConnection()          -> 'web'   : INSERT uniquement (formulaires publics)
 *   getConnection('admin')   -> 'admin' : lecture / mise à jour / suppression (dashboard)
 */
require_once __DIR__ . '/../includes/bootstrap.php';

class Database
{
    public function getConnection(string $role = 'web'): ?PDO
    {
        // Trois rôles MySQL aux droits distincts :
        //   web    -> INSERT (formulaires publics)
        //   admin  -> lecture/écriture (tableau de bord)
        //   client -> comptes clients et demandes (espace client)
        $prefix = match ($role) {
            'admin'  => 'DB_ADMIN_',
            'client' => 'DB_CLIENT_',
            default  => 'DB_WEB_',
        };
        try {
            $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', env('DB_HOST'), env('DB_NAME'));
            return new PDO($dsn, (string)env($prefix . 'USER'), (string)env($prefix . 'PASS'), [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('Erreur DB (' . $role . '): ' . $e->getMessage()); // jamais affichée
            return null;
        }
    }
}
