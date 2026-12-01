<?php
// Admins/dashboard.php — version sécurisée :
//  - accès réservé (mot de passe haché + 2FA, session durcie, expiration) via require_admin()
//  - actions en POST uniquement, jeton CSRF, liste blanche de tables (plus de nom de table venant de l'URL)
//  - plus d'affichage d'erreurs, messages passés par la session (plus par l'URL)
require_once __DIR__ . '/../config/database.php';
$admin = require_admin();

$pdo = (new Database())->getConnection('admin');
if (!$pdo) {
    http_response_code(503);
    exit('Service momentanément indisponible.');
}

function admin_flash(string $m, string $t = 'info'): void
{
    $_SESSION['flash'] = ['m' => $m, 't' => in_array($t, ['success', 'error', 'info'], true) ? $t : 'info'];
}

// ==================== ACTIONS (POST + CSRF + liste blanche) ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ajax = (($_POST['ajax'] ?? '') === '1');
    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit($ajax ? '' : 'Requête refusée : jeton de sécurité invalide. Rechargez la page.');
    }
    $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
    $table  = is_string($_POST['table'] ?? null) ? $_POST['table'] : '';
    $id     = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $allowed = admin_tables();
    if (!isset($allowed[$table])) {
        http_response_code(400);
        exit('Table non autorisée.');
    }
    $cfg = $allowed[$table];
    $col = $cfg['status_col'];   // $table et $col viennent de la liste blanche, jamais de l'utilisateur

    try {
        switch ($action) {
            case 'view':
                if ($col && $id !== false) {
                    $pdo->prepare("UPDATE `$table` SET `$col` = ? WHERE id = ? AND `$col` = ?")
                        ->execute([$cfg['read'], $id, $cfg['unread']]);
                }
                if ($ajax) { http_response_code(204); exit; }
                break;

            case 'delete':
                if ($id === false) { throw new InvalidArgumentException('id invalide'); }
                $pdo->prepare("DELETE FROM `$table` WHERE id = ?")->execute([$id]);
                audit_log($pdo, 'suppression', $table, $id);
                admin_flash('Entrée supprimée avec succès', 'success');
                break;

            case 'view_all':
                if ($col) {
                    $pdo->prepare("UPDATE `$table` SET `$col` = ? WHERE `$col` = ?")->execute([$cfg['read'], $cfg['unread']]);
                    audit_log($pdo, 'tout_marquer_lu', $table);
                    admin_flash('Toutes les entrées ont été marquées comme lues', 'success');
                } else {
                    admin_flash('Cette table n’a pas de statut de lecture.', 'info');
                }
                break;

            case 'delete_all_read':
                if ($col) {
                    $st = $pdo->prepare("DELETE FROM `$table` WHERE `$col` = ?");
                    $st->execute([$cfg['read']]);
                    audit_log($pdo, 'nettoyage_traitees', $table);
                    admin_flash($st->rowCount() . ' entrée(s) traitée(s) supprimée(s)', 'success');
                } else {
                    // Avant : « DELETE FROM table » sans condition (vidait toute la table)
                    admin_flash('Cette table n’a pas de statut « traité » : rien n’a été supprimé.', 'info');
                }
                break;

            default:
                http_response_code(400);
                exit('Action inconnue.');
        }
    } catch (Throwable $e) {
        error_log('dashboard: ' . $e->getMessage());
        admin_flash('Une erreur est survenue.', 'error');
    }
    header('Location: dashboard.php');
    exit;
}

// Message de notification (flash, une seule fois)
$message = '';
$message_type = '';
if (!empty($_SESSION['flash'])) {
    $message      = (string)$_SESSION['flash']['m'];
    $message_type = (string)$_SESSION['flash']['t'];
    unset($_SESSION['flash']);
}

// ==================== RÉCUPÉRATION DES DONNÉES ====================
$stats = [];
$all_data = [];
$table_details = [];

$tables = [
    'contacts' => [
        'name' => 'Contacts',
        'icon' => 'users',
        'color' => '#3b82f6',
        'fields' => ['id', 'name', 'email', 'phone', 'message', 'status', 'created_at'],
        'date_field' => 'created_at',
        'status_field' => 'status'
    ],
    'demandes_production' => [
        'name' => 'Demandes Production',
        'icon' => 'industry',
        'color' => '#10b981',
        'fields' => ['id', 'nom', 'prenom', 'email', 'telephone', 'type_etablissement', 'date_debut', 'statut'],
        'date_field' => 'date_debut',
        'status_field' => 'statut'
    ],
    'demandes_service' => [
        'name' => 'Demandes Service',
        'icon' => 'utensils',
        'color' => '#f59e0b',
        'fields' => ['id', 'nom', 'prenom', 'email', 'telephone', 'type_service', 'date_creation', 'statut'],
        'date_field' => 'date_creation',
        'status_field' => 'statut'
    ],
    'staff_management' => [
        'name' => 'Staff Management',
        'icon' => 'user-tie',
        'color' => '#8b5cf6',
        'fields' => ['id', 'nom', 'prenom', 'email', 'entreprise', 'type_etablissement', 'date_debut', 'statut'],
        'date_field' => 'date_debut',
        'status_field' => 'statut'
    ],
    'staff_pizzaiolo' => [
        'name' => 'Staff Pizzaiolo',
        'icon' => 'pizza-slice',
        'color' => '#ef4444',
        'fields' => ['id', 'nom', 'prenom', 'email', 'entreprise', 'type_etablissement', 'date_debut'],
        'date_field' => 'date_debut',
        'status_field' => null
    ],
    'users' => [
        'name' => 'Comptes clients',
        'icon' => 'users',
        'color' => '#0ea5e9',
        'fields' => ['id', 'email', 'prenom', 'nom', 'telephone', 'email_verified', 'is_active', 'created_at', 'last_login'],
        'display' => ['email', 'prenom', 'nom', 'telephone', 'email_verified', 'is_active', 'created_at', 'last_login'],
        'date_field' => 'created_at',
        'status_field' => null
    ]
];

foreach ($tables as $table => $info) {
    try {
        // Compter les entrées
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        $stats[$table]['count'] = $result['count'] ?? 0;
        
        // Compter les nouvelles/non lues
        if ($info['status_field']) {
            if ($table === 'contacts') {
                $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table WHERE {$info['status_field']} = 'NOT READ'");
            } else {
                $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table WHERE {$info['status_field']} = 'nouvelle'");
            }
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats[$table]['new'] = $result['count'] ?? 0;
        }
        
        // Récupérer les dernières entrées
        $order_by = $info['date_field'] ? $info['date_field'] : 'id';
        $stmt = $pdo->query("SELECT * FROM $table ORDER BY $order_by DESC LIMIT 15");
        $all_data[$table] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Détails de la table
        
    } catch (Exception $e) {
        $stats[$table]['error'] = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Armoni Solutions</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2563eb;
            --primary-light: #60a5fa;
            --primary-dark: #1d4ed8;
            --dark: #0f172a;
            --dark-light: #1e293b;
            --light: #f8fafc;
            --gray: #64748b;
            --gray-light: #e2e8f0;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --purple: #8b5cf6;
            --border-radius: 16px;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 20px 60px rgba(0, 0, 0, 0.2);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, var(--dark) 0%, var(--dark-light) 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            color: var(--light);
            min-height: 100vh;
            line-height: 1.6;
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 16px 24px;
            border-radius: var(--border-radius);
            background: var(--success);
            color: white;
            box-shadow: var(--shadow-lg);
            z-index: 10000;
            display: flex;
            align-items: center;
            gap: 12px;
            transform: translateX(120%);
            transition: transform 0.3s ease;
            max-width: 400px;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.error {
            background: var(--danger);
        }

        .notification.warning {
            background: var(--warning);
        }

        .notification i {
            font-size: 20px;
        }

        /* Header */
        .header {
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(10px);
            padding: 18px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-left h1 {
            font-size: 22px;
            font-weight: 700;
            background: linear-gradient(90deg, var(--primary-light), var(--primary));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            margin-bottom: 4px;
        }

        .header-left p {
            color: var(--gray);
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .refresh-btn {
            background: rgba(37, 99, 235, 0.1);
            color: var(--primary-light);
            border: 1px solid rgba(37, 99, 235, 0.3);
            padding: 10px 15px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .refresh-btn:hover {
            background: rgba(37, 99, 235, 0.2);
            transform: translateY(-2px);
        }

        .logout-btn {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.3);
            padding: 10px 15px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.2);
            transform: translateY(-2px);
        }

        /* Container */
        .container {
            max-width: 1600px;
            margin: 0 auto;
            padding: 25px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 20px;
            margin-bottom: 35px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: var(--border-radius);
            padding: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
            cursor: pointer;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--primary-light));
        }

        .stat-card:hover {
            transform: translateY(-8px);
            background: rgba(255, 255, 255, 0.1);
            box-shadow: var(--shadow-lg);
        }

        .stat-header {
            display: flex;
            align-items: center;
            margin-bottom: 18px;
            gap: 15px;
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            background: rgba(255, 255, 255, 0.1);
        }

        .stat-title h3 {
            font-size: 17px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .stat-title p {
            color: var(--gray);
            font-size: 13px;
        }

        .stat-number {
            font-size: 38px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 8px;
            background: linear-gradient(90deg, #fff, var(--gray-light));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .stat-sub {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-danger {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .badge-success {
            background: rgba(16, 185, 129, 0.2);
            color: #6ee7b7;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .badge-warning {
            background: rgba(245, 158, 11, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        /* Sections */
        .section {
            background: rgba(255, 255, 255, 0.05);
            border-radius: var(--border-radius);
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .section-title i {
            font-size: 22px;
        }

        .section-title h2 {
            font-size: 20px;
            font-weight: 700;
        }

        .section-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .action-btn {
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .action-btn.primary {
            background: var(--primary);
            color: white;
        }

        .action-btn.primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .action-btn.danger {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .action-btn.danger:hover {
            background: rgba(239, 68, 68, 0.3);
            transform: translateY(-2px);
        }

        .count-badge {
            background: var(--primary);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Tableaux */
        .table-responsive {
            overflow-x: auto;
            border-radius: 12px;
            background: rgba(15, 23, 42, 0.5);
            margin-top: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }

        thead {
            background: rgba(255, 255, 255, 0.05);
        }

        th {
            padding: 16px 18px;
            text-align: left;
            font-weight: 600;
            color: var(--gray);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
        }

        td {
            padding: 16px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        tbody tr {
            transition: all 0.3s;
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, 0.03);
        }

        .table-actions {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            color: white;
            font-size: 14px;
        }

        .btn-view {
            background: rgba(37, 99, 235, 0.2);
            color: #60a5fa;
        }

        .btn-view:hover {
            background: rgba(37, 99, 235, 0.3);
            transform: translateY(-2px);
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }

        .btn-delete:hover {
            background: rgba(239, 68, 68, 0.3);
            transform: translateY(-2px);
        }

        .text-truncate {
            max-width: 250px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .status-badge {
            padding: 6px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .status-new { background: rgba(37, 99, 235, 0.2); color: #60a5fa; }
        .status-read { background: rgba(16, 185, 129, 0.2); color: #34d399; }
        .status-pending { background: rgba(245, 158, 11, 0.2); color: #fbbf24; }

        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            padding: 20px;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal {
            background: var(--dark);
            border-radius: var(--border-radius);
            padding: 30px;
            max-width: 800px;
            width: 100%;
            max-height: 80vh;
            overflow-y: auto;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transform: translateY(20px);
            transition: transform 0.3s;
        }

        .modal-overlay.active .modal {
            transform: translateY(0);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .modal-header h2 {
            font-size: 22px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .close-modal {
            background: none;
            border: none;
            color: var(--gray);
            font-size: 24px;
            cursor: pointer;
            transition: color 0.3s;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }

        .close-modal:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        .modal-content {
            margin-bottom: 25px;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 150px 1fr;
            gap: 20px;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 600;
            color: var(--gray);
        }

        .detail-value {
            color: var(--light);
            word-break: break-word;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 25px;
            color: var(--gray);
            font-size: 13px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 30px;
        }

        .footer-info {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .container {
                padding: 20px;
            }
            
            .stats-grid {
                grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
                gap: 18px;
            }
        }

        @media (max-width: 992px) {
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
                padding: 15px;
            }
            
            .header-right {
                width: 100%;
                justify-content: center;
            }
            
            .detail-row {
                grid-template-columns: 1fr;
                gap: 8px;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .section {
                padding: 20px;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .section-actions {
                width: 100%;
                justify-content: flex-start;
            }
            
            th, td {
                padding: 12px 15px;
            }
            
            .modal {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .header-right {
                flex-direction: column;
                width: 100%;
            }
            
            .refresh-btn, .logout-btn {
                width: 100%;
                justify-content: center;
            }
            
            .stat-card {
                padding: 20px;
            }
            
            .stat-number {
                font-size: 32px;
            }
            
            .table-actions {
                flex-direction: column;
            }
            
            .btn-icon {
                width: 100%;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* Animation de chargement */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: var(--primary);
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <?php if ($message): ?>
    <div class="notification <?php echo $message_type; ?> show" id="notification">
        <i class="fas fa-<?php echo $message_type === 'success' ? 'check-circle' : ($message_type === 'error' ? 'exclamation-circle' : 'info-circle'); ?>"></i>
        <span><?php echo htmlspecialchars($message); ?></span>
    </div>
    <?php endif; ?>

    <!-- Header -->
    <header class="header">
        <div class="header-left">
            <h1>Dashboard Admin</h1>
            <p>
                <i class="fas fa-database"></i>
                Armoni Solutions - Base de données armonits
                <span style="color: var(--primary-light); margin-left: 10px;">
                    <i class="fas fa-sync-alt"></i> Dernière actualisation: <span id="last-update"><?php echo date('H:i:s'); ?></span>
                </span>
            </p>
        </div>
        <div class="header-right">
            <a href="dashboard.php" class="refresh-btn">
                <i class="fas fa-sync-alt"></i> Actualiser
            </a>
            <a href="admin_logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="container">
        <!-- Statistiques -->
        <div class="stats-grid" id="stats-container">
            <?php foreach ($tables as $table => $info): ?>
            <div class="stat-card" data-table="<?php echo $table; ?>" style="border-top-color: <?php echo $info['color']; ?>;">
                <div class="stat-header">
                    <div class="stat-icon" style="color: <?php echo $info['color']; ?>;">
                        <i class="fas fa-<?php echo $info['icon']; ?>"></i>
                    </div>
                    <div class="stat-title">
                        <h3><?php echo $info['name']; ?></h3>
                        <p>Base de données</p>
                    </div>
                </div>
                
                <div class="stat-number"><?php echo $stats[$table]['count'] ?? 0; ?></div>
                
                <div class="stat-sub">
                    <?php if (isset($stats[$table]['new']) && $stats[$table]['new'] > 0): ?>
                    <span class="badge badge-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $stats[$table]['new']; ?> nouveau(x)
                    </span>
                    <?php endif; ?>
                    
                    <?php if (isset($stats[$table]['error'])): ?>
                    <span class="badge badge-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        Erreur
                    </span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- Données détaillées par table -->
        <?php foreach ($tables as $table => $info): ?>
        <div class="section" id="section-<?php echo $table; ?>">
            <div class="section-header">
                <div class="section-title">
                    <i class="fas fa-<?php echo $info['icon']; ?>" style="color: <?php echo $info['color']; ?>;"></i>
                    <h2><?php echo $info['name']; ?></h2>
                    <div class="count-badge">
                        <i class="fas fa-database"></i>
                        <?php echo count($all_data[$table] ?? []); ?> éléments
                        <?php if (isset($stats[$table]['new']) && $stats[$table]['new'] > 0): ?>
                        <span class="badge badge-danger" style="margin-left: 8px;">
                            <?php echo $stats[$table]['new']; ?> nouveau(x)
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="section-actions">
                    <?php if (isset($stats[$table]['new']) && $stats[$table]['new'] > 0): ?>
                    <form method="post" action="dashboard.php" style="display:inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="view_all">
                        <input type="hidden" name="table" value="<?= e($table) ?>">
                        <button type="submit" class="action-btn primary" style="border:0;cursor:pointer;font:inherit">
                            <i class="fas fa-eye"></i> Tout marquer comme lu
                        </button>
                    </form>
                    <?php endif; ?>
                    
                    <form method="post" action="dashboard.php" style="display:inline"
                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer toutes les entrées traitées ?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete_all_read">
                        <input type="hidden" name="table" value="<?= e($table) ?>">
                        <button type="submit" class="action-btn danger" style="border:0;cursor:pointer;font:inherit">
                            <i class="fas fa-trash"></i> Nettoyer
                        </button>
                    </form>
                </div>
            </div>

            <?php if (!empty($all_data[$table])): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <?php foreach ($info['fields'] as $field): ?>
                                <?php if ($field === 'id') continue; ?>
                                <?php 
                                $display_fields = ['name', 'nom', 'email', 'type_service', 'type_etablissement', 
                                                 'status', 'statut', 'created_at', 'date_debut', 'date_creation'];
                                $cols = $info['display'] ?? $display_fields;
                                if (in_array($field, $cols)): ?>
                                <th><?php echo ucfirst(str_replace('_', ' ', $field)); ?></th>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($all_data[$table] as $row): ?>
                        <tr data-id="<?php echo $row['id']; ?>" data-table="<?php echo $table; ?>"
                            <?php 
                            $status_field = $info['status_field'] ?? null;
                            if ($status_field && isset($row[$status_field])):
                                $status = $row[$status_field];
                                if ($status === 'NOT READ' || $status === 'nouvelle'):
                                    echo ' class="new-row" style="background: rgba(37, 99, 235, 0.05);"';
                                endif;
                            endif;
                            ?>>
                            
                            <?php foreach ($info['fields'] as $field): ?>
                                <?php if ($field === 'id') continue; ?>
                                <?php if (in_array($field, $cols)): ?>
                                <td>
                                    <?php 
                                    $value = $row[$field] ?? '';
                                    
                                    if (($field === 'status' || $field === 'statut') && $value) {
                                        $status_class = 'status-new';
                                        if ($value === 'READ' || $value === 'traitee') $status_class = 'status-read';
                                        if ($value === 'NOT READ' || $value === 'nouvelle') $status_class = 'status-pending';
                                        echo '<span class="status-badge ' . $status_class . '">' . htmlspecialchars($value) . '</span>';
                                    } 
                                    elseif (strpos($field, 'date') !== false && !empty($value)) {
                                        echo date('d/m/Y H:i', strtotime($value));
                                    }
                                    elseif ($field === 'email' && $value) {
                                        echo '<a href="mailto:' . htmlspecialchars($value) . '" style="color: var(--primary-light);">' . htmlspecialchars($value) . '</a>';
                                    }
                                    else {
                                        echo '<div class="text-truncate" title="' . htmlspecialchars($value) . '">';
                                        echo htmlspecialchars($value);
                                        echo '</div>';
                                    }
                                    ?>
                                </td>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            
                            <td>
                                <div class="table-actions">
                                    <button class="btn-icon btn-view" onclick="viewDetails('<?php echo $table; ?>', <?php echo $row['id']; ?>)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn-icon btn-delete" 
                                            onclick="deleteEntry('<?php echo $table; ?>', <?php echo $row['id']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; color: var(--gray);">
                    <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 20px; opacity: 0.5;"></i>
                    <p>Aucune donnée disponible dans cette table</p>
                </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <p>Dashboard Armoni Solutions &copy; <?php echo date('Y'); ?></p>
        <div class="footer-info">
            <span><i class="fas fa-server"></i> Base de données: armonits</span>
            <span><i class="fas fa-clock"></i> Dernière actualisation: <span id="update-time"><?php echo date('H:i:s'); ?></span></span>
            <span><i class="fas fa-hdd"></i> Total des entrées: <strong><?php echo array_sum(array_column($stats, 'count')); ?></strong></span>
        </div>
    </footer>

    <!-- Modal de détails -->
    <div class="modal-overlay" id="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h2 id="modal-title"></h2>
                <button class="close-modal" onclick="closeModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-content" id="modal-content">
                <!-- Contenu chargé dynamiquement -->
            </div>
            <div class="modal-footer">
                <button class="action-btn danger" onclick="deleteCurrentEntry()">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
                <button class="action-btn primary" onclick="closeModal()">
                    <i class="fas fa-times"></i> Fermer
                </button>
            </div>
        </div>
    </div>

    <script>
        // Variables globales pour le modal
        let currentTable = '';
        let currentId = 0;

        // Afficher/masquer la notification
        const notification = document.getElementById('notification');
        if (notification) {
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 300);
            }, 5000);
        }

        // Mettre à jour l'heure d'actualisation
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('fr-FR');
            document.getElementById('last-update').textContent = timeString;
            document.getElementById('update-time').textContent = timeString;
        }

        // Actualiser la page toutes les 5 minutes
        setInterval(() => {
            updateTime();
        }, 60000);

        // Scroll vers la section quand on clique sur une carte stat
        document.querySelectorAll('.stat-card').forEach(card => {
            card.addEventListener('click', function() {
                const table = this.dataset.table;
                const section = document.getElementById(`section-${table}`);
                if (section) {
                    section.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

        // --- Sécurité : jeton CSRF, échappement HTML, actions en POST ---
        const CSRF_TOKEN = <?= json_encode(csrf_token()) ?>;
        function esc(s) {
            return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        }
        function adminPost(action, table, id, ajax = false) {
            const fd = new FormData();
            fd.append('csrf_token', CSRF_TOKEN);
            fd.append('action', action);
            fd.append('table', table);
            fd.append('id', id);
            if (ajax) {
                fd.append('ajax', '1');
                return fetch('dashboard.php', { method: 'POST', body: fd, credentials: 'same-origin' });
            }
            const f = document.createElement('form');
            f.method = 'post';
            f.action = 'dashboard.php';
            for (const [k, v] of fd.entries()) {
                const i = document.createElement('input');
                i.type = 'hidden'; i.name = k; i.value = v;
                f.appendChild(i);
            }
            document.body.appendChild(f);
            f.submit();
        }

        // Fonction pour voir les détails
        function viewDetails(table, id) {
            currentTable = table;
            currentId = id;
            
            // Marquer comme lu en arrière-plan
            adminPost('view', table, id, true);
            
            // Mettre à jour l'affichage de la ligne
            const row = document.querySelector(`tr[data-table="${table}"][data-id="${id}"]`);
            if (row) {
                const statusBadge = row.querySelector('.status-badge');
                if (statusBadge) {
                    statusBadge.textContent = table === 'contacts' ? 'READ' : 'traitee';
                    statusBadge.className = 'status-badge status-read';
                }
                row.style.background = '';
            }
            
            // Charger les détails via AJAX
            fetch(`get_details.php?table=${table}&id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('modal-title').innerHTML = `
                            <i class="fas fa-${getTableIcon(table)}" style="color: ${getTableColor(table)};"></i>
                            Détails - ${getTableName(table)}
                        `;
                        
                        let content = '';
                        Object.entries(data.data).forEach(([key, value]) => {
                            if (key !== 'id' && value !== null && value !== '') {
                                content += `
                                    <div class="detail-row">
                                        <div class="detail-label">${formatFieldName(key)}</div>
                                        <div class="detail-value">${formatFieldValue(key, value)}</div>
                                    </div>
                                `;
                            }
                        });
                        
                        document.getElementById('modal-content').innerHTML = content;
                        document.getElementById('modal-overlay').classList.add('active');
                        document.body.style.overflow = 'hidden';
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    document.getElementById('modal-content').innerHTML = `
                        <div style="text-align: center; padding: 40px; color: var(--gray);">
                            <i class="fas fa-exclamation-triangle" style="font-size: 48px; margin-bottom: 20px;"></i>
                            <p>Erreur lors du chargement des détails</p>
                        </div>
                    `;
                    document.getElementById('modal-overlay').classList.add('active');
                });
        }

        // Fonction pour supprimer une entrée
        function deleteEntry(table, id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette entrée ?')) {
                adminPost('delete', table, id);
            }
        }

        // Fonction pour supprimer l'entrée actuelle depuis le modal
        function deleteCurrentEntry() {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette entrée ?')) {
                adminPost('delete', currentTable, currentId);
            }
        }

        // Fermer le modal
        function closeModal() {
            document.getElementById('modal-overlay').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Fermer le modal avec la touche Échap
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Fermer le modal en cliquant en dehors
        document.getElementById('modal-overlay').addEventListener('click', (e) => {
            if (e.target.id === 'modal-overlay') {
                closeModal();
            }
        });

        // Fonctions utilitaires
        function getTableIcon(table) {
            const icons = {
                'contacts': 'users',
                'demandes_production': 'industry',
                'demandes_service': 'utensils',
                'staff_management': 'user-tie',
                'staff_pizzaiolo': 'pizza-slice',
                'users': 'users'
            };
            return icons[table] || 'database';
        }

        function getTableColor(table) {
            const colors = {
                'contacts': '#3b82f6',
                'demandes_production': '#10b981',
                'demandes_service': '#f59e0b',
                'staff_management': '#8b5cf6',
                'staff_pizzaiolo': '#ef4444'
            };
            return colors[table] || '#64748b';
        }

        function getTableName(table) {
            const names = {
                'contacts': 'Contact',
                'demandes_production': 'Demande Production',
                'demandes_service': 'Demande Service',
                'staff_management': 'Staff Management',
                'staff_pizzaiolo': 'Staff Pizzaiolo'
            };
            return names[table] || table;
        }

        function formatFieldName(field) {
            return field.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        }

        function formatFieldValue(key, value) {
            const v = esc(value);   // TOUTE valeur issue de la base est échappée avant d'entrer dans innerHTML
            if (key.includes('date') || key.includes('created_at')) {
                const date = new Date(value);
                return isNaN(date) ? v : esc(date.toLocaleString('fr-FR'));
            }
            if (key.includes('email') && String(value).includes('@')) {
                return `<a href="mailto:${v}" style="color: var(--primary-light);">${v}</a>`;
            }
            if (key.includes('phone') || key.includes('telephone')) {
                return `<a href="tel:${v}" style="color: var(--primary-light);">${v}</a>`;
            }
            if ((key === 'status' || key === 'statut') && value) {
                const statusClass = (value === 'READ' || value === 'traitee') ? 'status-read' :
                                  (value === 'NOT READ' || value === 'nouvelle') ? 'status-pending' : 'status-new';
                return `<span class="status-badge ${statusClass}">${v}</span>`;
            }
            if (key === 'message') {
                return `<div style="white-space: pre-wrap; background: rgba(255,255,255,0.05); padding: 15px; border-radius: 8px; margin-top: 5px;">${v}</div>`;
            }
            return v;
        }

        // Auto-refresh toutes les 30 secondes
        let autoRefresh = true;
        let refreshInterval = setInterval(() => {
            if (autoRefresh && !document.getElementById('modal-overlay').classList.contains('active')) {
                const refreshBtn = document.querySelector('.refresh-btn');
                if (refreshBtn) {
                    refreshBtn.innerHTML = '<i class="fas fa-sync-alt fa-spin"></i> Actualisation...';
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                }
            }
        }, 30000);

        // Désactiver l'auto-refresh quand le modal est ouvert
        document.getElementById('modal-overlay').addEventListener('mouseenter', () => {
            autoRefresh = false;
        });

        document.getElementById('modal-overlay').addEventListener('mouseleave', () => {
            autoRefresh = true;
        });
    </script>

</body>
</html>