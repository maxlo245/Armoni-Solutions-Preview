<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
// DÉSACTIVER LES ERREURS POUR ÉVITER LA POLLUTION HTML

// Démarrer la session
session_start();

// Définir le header JSON IMMÉDIATEMENT
header('Content-Type: application/json; charset=UTF-8');

// Fonctions de validation
function clean_input($data) {
    if ($data === null || $data === '' || empty($data)) {
        return '';
    }
    return htmlspecialchars(trim(stripslashes($data)), ENT_QUOTES, 'UTF-8');
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_date($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

// Fonction d'envoi d'email pour staff production
function sendProductionEmail($nom, $prenom, $email, $telephone, $entreprise, $type_etablissement, $date_debut, $duree_mission, $service_type) {
    $to = "armoni.consult@gmail.com";
    $subject = "Nouvelle demande Staff Production - " . htmlspecialchars($prenom . " " . $nom . " - " . $entreprise);
    
    // Mapping des valeurs
    $duree_mission_display = [
        'ponctuel' => 'Ponctuel',
        '1-3mois' => '1 à 3 mois',
        '3-6mois' => '3 à 6 mois',
        '6mois+' => '6 mois ou plus'
    ];
    
    $type_etablissement_display = [
        'restaurant' => 'Restaurant',
        'traiteur' => 'Traiteur',
        'hotel' => 'Hôtel',
        'evenementiel' => 'Événementiel',
        'autre' => 'Autre'
    ];
    
    $body = '
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Nouvelle demande Staff Production - Armoni Solutions</title>
        <style>
            body {
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
                line-height: 1.6;
                color: #000000;
                background-color: #ffffff;
                margin: 0;
                padding: 0;
            }
            
            .email-container {
                max-width: 700px;
                margin: 0 auto;
                background: #ffffff;
                border: 1px solid #e0e0e0;
                border-radius: 8px;
                overflow: hidden;
            }
            
            .email-header {
                background: #000000;
                color: #ffffff;
                padding: 30px;
                text-align: center;
                border-bottom: 4px solid #ffffff;
            }
            
            .email-header h1 {
                margin: 0;
                font-size: 24px;
                font-weight: 600;
                letter-spacing: 1px;
            }
            
            .email-header .subtitle {
                margin: 10px 0 0;
                opacity: 0.8;
                font-size: 14px;
                font-weight: 300;
            }
            
            .email-content {
                padding: 40px 30px;
            }
            
            .info-section {
                margin-bottom: 30px;
            }
            
            .info-section h3 {
                color: #000000;
                font-size: 18px;
                margin-bottom: 20px;
                padding-bottom: 10px;
                border-bottom: 2px solid #f0f0f0;
            }
            
            .info-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
            
            .info-item {
                margin-bottom: 20px;
                padding-bottom: 20px;
                border-bottom: 1px solid #f0f0f0;
            }
            
            .info-item:last-child {
                border-bottom: none;
                margin-bottom: 0;
                padding-bottom: 0;
            }
            
            .info-label {
                font-weight: 600;
                color: #000000;
                font-size: 12px;
                text-transform: uppercase;
                letter-spacing: 1px;
                margin-bottom: 8px;
            }
            
            .info-value {
                color: #333333;
                font-size: 16px;
                word-break: break-word;
            }
            
            .email-footer {
                background: #f8f8f8;
                padding: 25px 30px;
                border-top: 1px solid #e0e0e0;
                font-size: 12px;
                color: #666666;
                text-align: center;
            }
            
            .contact-link {
                color: #000000;
                text-decoration: none;
                font-weight: 500;
            }
            
            .contact-link:hover {
                text-decoration: underline;
            }
            
            .tarif-note {
                background: #fff8e1;
                padding: 15px;
                border-radius: 4px;
                margin-top: 20px;
                font-size: 14px;
                border-left: 3px solid #ffc107;
            }
            
            @media (max-width: 600px) {
                .info-grid {
                    grid-template-columns: 1fr;
                }
            }
        </style>
    </head>
    <body>
        <div class="email-container">
            <div class="email-header">
                <h1>ARMONI SOLUTIONS</h1>
                <p class="subtitle">NOUVELLE DEMANDE STAFF PRODUCTION</p>
            </div>
            
            <div class="email-content">
                <div class="info-section">
                    <h3>Informations du client</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Date et heure</div>
                            <div class="info-value">' . date('d/m/Y à H:i') . '</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Nom complet</div>
                            <div class="info-value">' . htmlspecialchars($prenom . ' ' . $nom) . '</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Entreprise/Établissement</div>
                            <div class="info-value">' . htmlspecialchars($entreprise) . '</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Type d\'établissement</div>
                            <div class="info-value">' . htmlspecialchars($type_etablissement_display[$type_etablissement] ?? $type_etablissement) . '</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Adresse email</div>
                            <div class="info-value">
                                <a href="mailto:' . htmlspecialchars($email) . '" class="contact-link">' . htmlspecialchars($email) . '</a>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Téléphone</div>
                            <div class="info-value">
                                <a href="tel:' . htmlspecialchars(str_replace(' ', '', $telephone)) . '" class="contact-link">' . htmlspecialchars($telephone) . '</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="info-section">
                    <h3>Détails de la prestation</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Date de début souhaitée</div>
                            <div class="info-value">' . htmlspecialchars(date('d/m/Y', strtotime($date_debut))) . '</div>
                        </div>';
    
    if (!empty($duree_mission)) {
        $body .= '
                        <div class="info-item">
                            <div class="info-label">Durée de mission</div>
                            <div class="info-value">' . htmlspecialchars($duree_mission_display[$duree_mission] ?? $duree_mission) . '</div>
                        </div>';
    }
    
    $body .= '
                        <div class="info-item">
                            <div class="info-label">Type de service</div>
                            <div class="info-value">Staff Production & Service cuisine</div>
                        </div>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="tarif-note">
                        <strong>Tarif indiqué au client :</strong> Personnel de production et de cuisine – à partir de 25€/h
                    </div>
                </div>
            </div>
            
            <div class="email-footer">
                <p>Demande envoyée depuis le formulaire Staff Production du site Armoni Solutions</p>
                <p>IP : ' . ($_SERVER['REMOTE_ADDR'] ?? 'Inconnue') . ' | ' . date('H:i:s') . '</p>
            </div>
        </div>
    </body>
    </html>';
    
    $headers = "From: \"Armoni Solutions\" <Armoni>\r\n";
    $headers .= "Return-Path: armoni.consult@gmail.com\r\n";
    $headers .= "Sender: armoni.consult@gmail.com\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    $headers .= "X-Priority: 1\r\n";
    $headers .= "Importance: High";
    
    try {
        $mailResult = mail($to, $subject, $body, $headers);
        if ($mailResult) {
            error_log(" Email de staff production envoyé à: $to");
            return true;
        } else {
            error_log(" Échec d'envoi email staff production");
            return false;
        }
    } catch (Exception $e) {
        error_log(" Exception email staff production: " . $e->getMessage());
        return false;
    }
}

// traitement_staff_production.php
require_once '../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/form_guard.php';
    form_guard('staff_production');   // CSRF + anti-robot + consentement + limitation de débit
    try {
        // Nettoyer les données
        $nom = clean_input($_POST['nom'] ?? '');
        $prenom = clean_input($_POST['prenom'] ?? '');
        $email = clean_input($_POST['email'] ?? '');
        $telephone = clean_input($_POST['telephone'] ?? '');
        $entreprise = clean_input($_POST['entreprise'] ?? ''); // AJOUTÉE
        $type_etablissement = clean_input($_POST['type_etablissement'] ?? '');
        $date_debut = clean_input($_POST['date_debut'] ?? '');
        $duree_mission = clean_input($_POST['duree_mission'] ?? '');
        $service_type = clean_input($_POST['service_type'] ?? 'staff-production');
        $csrf_token = clean_input($_POST['csrf_token'] ?? '');

        // Validation du token CSRF
        if (!isset($csrf_token) || $csrf_token !== $_SESSION['csrf_token']) {
            throw new Exception('Token de sécurité invalide');
        }

        // Validation des champs requis
        $errors = [];
        if (empty($nom)) $errors[] = "Le nom est requis.";
        if (empty($prenom)) $errors[] = "Le prénom est requis.";
        if (empty($email) || !validate_email($email)) $errors[] = "Email invalide.";
        if (empty($telephone)) $errors[] = "Le téléphone est requis.";
        if (empty($type_etablissement)) $errors[] = "Le type d'établissement est requis.";
        if (empty($date_debut) || !validate_date($date_debut)) $errors[] = "Date invalide.";

        // Validation de la date (doit être aujourd'hui ou dans le futur)
        $dateDebut = DateTime::createFromFormat('Y-m-d', $date_debut);
        $today = new DateTime('today');
        if ($dateDebut < $today) {
            $errors[] = 'La date de début doit être ultérieure ou égale à aujourd\'hui';
        }

        if (!empty($errors)) {
            error_log("❌ Erreurs de validation (staff production): " . implode(", ", $errors));
            throw new Exception(implode(" ", $errors));
        }

        // Initialiser la connexion à la base de données
        $database = new Database();
        $pdo = $database->getConnection();
        
        if (!$pdo) {
            throw new Exception("Erreur de connexion à la base de données");
        }

        // Vérifier si la table existe
        $checkTable = $pdo->query("SHOW TABLES LIKE 'demandes_production'");
        if ($checkTable->rowCount() == 0) {
            error_log("⚠️ La table 'demandes_production' n'existe pas");
            // On continue quand même pour l'email
        }

        // Requête SQL avec entreprise (si disponible)
        if (empty($entreprise)) {
            $sql = "INSERT INTO demandes_production (
                type_etablissement, nom, prenom, email, telephone, 
                date_debut, duree_mission, service_type, csrf_token, date_soumission
            ) VALUES (
                :type_etablissement, :nom, :prenom, :email, :telephone,
                :date_debut, :duree_mission, :service_type, :csrf_token, NOW()
            )";
            
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute([
                ':type_etablissement' => $type_etablissement,
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':telephone' => $telephone,
                ':date_debut' => $date_debut,
                ':duree_mission' => $duree_mission,
                ':service_type' => $service_type,
                ':csrf_token' => $csrf_token
            ]);
        } else {
            // Avec entreprise
            $sql = "INSERT INTO demandes_production (
                type_etablissement, nom, prenom, email, telephone, entreprise,
                date_debut, duree_mission, service_type, csrf_token, date_soumission
            ) VALUES (
                :type_etablissement, :nom, :prenom, :email, :telephone, :entreprise,
                :date_debut, :duree_mission, :service_type, :csrf_token, NOW()
            )";
            
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute([
                ':type_etablissement' => $type_etablissement,
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':email' => $email,
                ':telephone' => $telephone,
                ':entreprise' => $entreprise,
                ':date_debut' => $date_debut,
                ':duree_mission' => $duree_mission,
                ':service_type' => $service_type,
                ':csrf_token' => $csrf_token
            ]);
        }

        $savedInDB = ($stmt->rowCount() > 0);
        
        if ($savedInDB) {
            error_log(" Données enregistrées en base de données (staff production)");
        } else {
            $errorInfo = $stmt->errorInfo();
            error_log("⚠️ Erreur lors de l'enregistrement en BDD (staff production): " . print_r($errorInfo, true));
            $savedInDB = false;
        }
        
        // Envoi de l'email
        $emailSent = sendProductionEmail($nom, $prenom, $email, $telephone, $entreprise, $type_etablissement, $date_debut, $duree_mission, $service_type);

        // Réinitialiser le token CSRF après utilisation
        unset($_SESSION['csrf_token']);

        if ($savedInDB && $emailSent) {
            error_log(" Succès complet: BDD + Email (staff production)");
            echo json_encode([
                'success' => true,
                'message' => 'Votre demande de staff production a été envoyée et enregistrée avec succès ! Nous vous recontacterons dans les plus brefs délais.'
            ]);
        } elseif ($savedInDB) {
            error_log(" Partiel: BDD seulement (staff production)");
            echo json_encode([
                'success' => true,
                'message' => 'Votre demande a été enregistrée ! Nous vous recontacterons dans les plus brefs délais.'
            ]);
        } elseif ($emailSent) {
            error_log(" Partiel: Email seulement (staff production)");
            echo json_encode([
                'success' => true,
                'message' => 'Votre demande a été envoyée ! Nous vous recontacterons dans les plus brefs délais.'
            ]);
        } else {
            error_log(" Échec total (staff production)");
            echo json_encode([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement et de l\'envoi. Veuillez nous contacter directement par téléphone au 06 25 20 07 63.'
            ]);
        }

    } catch (PDOException $e) {
        error_log(" Erreur PDO (staff production): " . $e->getMessage());
        
        // Essayer d'envoyer l'email même si la BDD échoue
        if (isset($nom) && isset($email)) {
            $emailSent = sendProductionEmail($nom, $prenom, $email, $telephone, $entreprise, $type_etablissement, $date_debut, $duree_mission, $service_type);
            
            if ($emailSent) {
                error_log(" Email envoyé après erreur BDD (staff production)");
                echo json_encode([
                    'success' => true,
                    'message' => 'Votre demande a été envoyée ! Nous vous recontacterons dans les plus brefs délais.'
                ]);
                return;
            }
        }
        
        echo json_encode([
            'success' => false,
            'message' => 'Erreur technique lors de la connexion à la base de données. Veuillez nous contacter directement par téléphone au 06 25 20 07 63.'
        ]);
    } catch (Exception $e) {
        error_log("❌ Erreur générale (staff production): " . $e->getMessage());
        
        // Essayer d'envoyer l'email même si une exception se produit
        if (isset($nom) && isset($email)) {
            $emailSent = sendProductionEmail($nom, $prenom, $email, $telephone, $entreprise, $type_etablissement, $date_debut, $duree_mission, $service_type);
            
            if ($emailSent) {
                error_log(" Email envoyé après erreur générale (staff production)");
                echo json_encode([
                    'success' => true,
                    'message' => 'Votre demande a été envoyée ! Nous vous recontacterons dans les plus brefs délais.'
                ]);
                return;
            }
        }
        
        echo json_encode([
            'success' => false,
            'message' => ($e instanceof PDOException) ? 'Erreur technique, veuillez réessayer plus tard.' : $e->getMessage()
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Méthode non autorisée'
    ]);
}
exit();
?>