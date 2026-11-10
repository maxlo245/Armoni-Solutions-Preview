<?php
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
        $prefix = ($role === 'admin') ? 'DB_ADMIN_' : 'DB_WEB_';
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
