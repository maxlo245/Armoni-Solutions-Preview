<?php
// Admins/get_details.php — lecture seule, authentifiée, liste blanche de tables
require_once __DIR__ . '/../config/database.php';
require_admin(true);
header('Content-Type: application/json; charset=utf-8');

try {
    $table = is_string($_GET['table'] ?? null) ? $_GET['table'] : '';
    $id    = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!array_key_exists($table, admin_tables()) || $id === false) {
        http_response_code(400);
        exit(json_encode(['success' => false, 'error' => 'Paramètres invalides']));
    }
    $pdo = (new Database())->getConnection('admin');
    if (!$pdo) { throw new RuntimeException('db'); }

        $stCols = $pdo->prepare("SHOW COLUMNS FROM `$table`");
    $stCols->execute();
    $realCols = array_values(array_diff($stCols->fetchAll(PDO::FETCH_COLUMN),
        ['csrf_token', 'password_hash', 'totp_secret']));   // jamais de secret dans la réponse
    $colList = '`' . implode('`,`', $realCols) . '`';
    $st = $pdo->prepare("SELECT $colList FROM `$table` WHERE id = ?");   // $table : clé de la liste blanche
    $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) {
        http_response_code(404);
        exit(json_encode(['success' => false, 'error' => 'Entrée introuvable']));
    }
    unset($row['csrf_token'], $row['password_hash'], $row['totp_secret']);   // jeton de session stocké à tort en base : inutile et à ne pas exposer
    foreach ($row as $k => $v) {
        // Anciennes lignes enregistrées déjà encodées en HTML : on les décode ; l'échappement se fait à l'affichage (JS esc())
        if (is_string($v)) { $row[$k] = html_entity_decode($v, ENT_QUOTES | ENT_HTML5, 'UTF-8'); }
    }
    audit_log($pdo, 'consultation', $table, $id);
    echo json_encode(['success' => true, 'data' => $row], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log('get_details: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erreur interne']);
}
