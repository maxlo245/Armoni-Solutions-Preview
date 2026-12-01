<?php
require_once __DIR__ . '/../../includes/bootstrap.php';

secure_session_start();

// Vérifier si c'est une requête AJAX
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

$savedInDB = false;
$emailSent = false;
$emailStatus = ""; // Nouvelle variable pour le statut de l'email
$pdo = null;

// Tentative de connexion BDD
try {
    require_once '../../config/database.php';
    $database = new Database();
    $pdo = $database->getConnection();
    
    if ($pdo) {
        $pdo->query('SELECT 1');
        error_log("✅ Connexion BDD réussie");
    } else {
        error_log("⚠️ Connexion BDD échouée");
    }
} catch (Exception $e) {
    error_log("❌ Erreur connexion BDD: " . $e->getMessage());
    $pdo = null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../includes/form_guard.php';
    form_guard('staff_service');   // CSRF + anti-robot + consentement + limitation de débit
    // Récupérer et nettoyer les données
    $nom            = post_str('nom', 80);
$prenom         = post_str('prenom', 80);
$email          = post_str('email', 254);
$telephone      = post_str('telephone', 20);
$date_debut     = post_str('date_debut', 10);
$duree          = post_str('duree', 20);
$nombre_personnes = post_str('nombre_personnes', 10);
$horaires       = post_str('horaires', 200);
$type_service   = post_str('type_service', 30);
$message        = post_str('message', 3000);
$service_type   = post_str('service_type', 30);

$errors = [];
if (!valid_name($nom))                                $errors[] = "Nom invalide";
if (!valid_name($prenom))                             $errors[] = "Prenom invalide";
if (!valid_email($email))                             $errors[] = "Email invalide";
if (!valid_phone($telephone))                         $errors[] = "Telephone invalide";
if (!valid_date($date_debut))                         $errors[] = "Date invalide";
if (!in_array($duree, ['ponctuel','semaine','mois','long',''], true)) $errors[] = "Duree invalide";
if (!in_array($nombre_personnes, ['1','2','3','4','5+',''], true)) $errors[] = "Nombre invalide";
if ($horaires === '')                               $errors[] = "Horaires obligatoires";
if (!in_array($type_service, ['restaurant','bar','evenement','reception','buffet','autre',''], true)) $errors[] = "Type service invalide";
if (!in_array($service_type, ['service_salle','pizzaiolo','staff-production'], true)) $service_type = 'service_salle';

    if (!empty($errors)) {
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode([
                'success' => false,
                'message' => 'Veuillez corriger les erreurs dans le formulaire',
                'errors' => $errors
            ]);
            exit;
        } else {
            // Pour les requêtes non-AJAX (fallback)
            $_SESSION['form_data'] = [
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'telephone' => $telephone,
                'date_debut' => $date_debut,
                'duree' => $duree,
                'nombre_personnes' => $nombre_personnes,
                'horaires' => $horaires,
                'type_service' => $type_service,
                'message' => $message
            ];
            $_SESSION['errors'] = $errors;
            header('Location: staff-service.php');
            exit;
        }
    }

    if (empty($errors)) {
        // Sauvegarde dans la base de données
        if ($pdo) {
            try {
                $sql = "INSERT INTO demandes_service 
                        (nom, prenom, email, telephone, date_debut, duree, nombre_personnes, horaires, type_service, message, service_type, date_creation) 
                        VALUES 
                        (:nom, :prenom, :email, :telephone, :date_debut, :duree, :nombre_personnes, :horaires, :type_service, :message, :service_type, NOW())";
                
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':nom' => $nom,
                    ':prenom' => $prenom,
                    ':email' => $email,
                    ':telephone' => $telephone,
                    ':date_debut' => $date_debut,
                    ':duree' => $duree,
                    ':nombre_personnes' => $nombre_personnes,
                    ':horaires' => $horaires,
                    ':type_service' => $type_service,
                    ':message' => $message,
                    ':service_type' => $service_type
                ]);
                
                $savedInDB = true;
                error_log("Demande sauvegardee, id=" . ($pdo->lastInsertId() ?: "?"));
            } catch (PDOException $e) {
                error_log("❌ Erreur BDD: " . $e->getMessage());
            }
        } else {
            error_log(" Pas de connexion BDD pour sauvegarde");
        }

        // Envoi de l'email
        $emailResult = sendServiceEmail($nom, $prenom, $email, $telephone, $date_debut, $duree, $nombre_personnes, $horaires, $type_service, $message);
        $emailSent = $emailResult['sent'];
        $emailStatus = $emailResult['status']; // Récupère le message de statut
        
        // Préparer la réponse
        if ($isAjax) {
            // Pour les requêtes AJAX - retourner JSON
            header('Content-Type: application/json');
            
            if ($emailSent && $savedInDB) {
                echo json_encode([
                    'success' => true,
                    'message' => ' Votre demande a été envoyée et enregistrée avec succès ! Nous vous recontacterons dans les plus brefs délais.',
                    'email_status' => $emailStatus, // Ajout du statut de l'email
                    'type' => 'success'
                ]);
            } elseif ($emailSent) {
                echo json_encode([
                    'success' => true,
                    'message' => ' Votre demande a été envoyée ! Nous vous recontacterons dans les plus brefs délais.',
                    'email_status' => $emailStatus, // Ajout du statut de l'email
                    'type' => 'success'
                ]);
            } elseif ($savedInDB) {
                echo json_encode([
                    'success' => true,
                    'message' => ' Votre demande a été enregistrée ! Nous vous recontacterons dans les plus brefs délais.',
                    'email_status' => $emailStatus, // Ajout du statut de l'email
                    'type' => 'warning'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => ' Échec de l\'envoi. ',
                    'email_status' => $emailStatus, // Ajout du statut de l'email
                    'type' => 'error'
                ]);
            }
            exit;
        } else {
            // Pour les requêtes non-AJAX (fallback) - utiliser les sessions
            if ($emailSent && $savedInDB) {
                $_SESSION['success'] = "Votre demande a été envoyée et enregistrée avec succès ! Nous vous recontacterons dans les plus brefs délais.";
                $_SESSION['email_status'] = $emailStatus; // Stocke le statut de l'email
                unset($_SESSION['form_data']);
            } elseif ($emailSent) {
                $_SESSION['success'] = " Votre demande a été envoyée ! Nous vous recontacterons dans les plus brefs délais.";
                $_SESSION['email_status'] = $emailStatus; // Stocke le statut de l'email
                unset($_SESSION['form_data']);
            } elseif ($savedInDB) {
                $_SESSION['success'] = "Votre demande a été enregistrée ! Nous vous recontacterons dans les plus brefs délais.";
                $_SESSION['email_status'] = $emailStatus; // Stocke le statut de l'email
                unset($_SESSION['form_data']);
            } else {
                $_SESSION['errors'] = [" Échec de l'envoi. "];
                $_SESSION['email_status'] = $emailStatus; // Stocke le statut de l'email
            }

            // Redirection vers le formulaire
            header('Location: staff-service.php');
            exit;
        }
    }
} else {
    // Si la méthode n'est pas POST
    if ($isAjax) {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'Méthode non autorisée'
        ]);
    } else {
        header('Location: staff-service.php');
    }
    exit;
}

// Fonction d'envoi d'email MODIFIÉE pour retourner un tableau
function sendServiceEmail($nom, $prenom, $email, $telephone, $date_debut, $duree, $nombre_personnes, $horaires, $type_service, $message) {
    $to = "armoni.consult@gmail.com";
    $subject = "Nouvelle demande de Service en Salle - " . htmlspecialchars($prenom . " " . $nom);
    
    // Mapping des valeurs pour l'affichage
    $duree_display = [
        'ponctuel' => 'Ponctuel (1 jour)',
        'semaine' => 'Une semaine',
        'mois' => 'Un mois',
        'long' => 'Long terme'
    ];
    
    $type_service_display = [
        'restaurant' => 'Service restaurant',
        'bar' => 'Service bar',
        'evenement' => 'Service événementiel',
        'reception' => 'Service réception',
        'buffet' => 'Buffet',
        'autre' => 'Autre'
    ];
    
    $nombre_personnes_display = [
        '1' => '1 personne',
        '2' => '2 personnes',
        '3' => '3 personnes',
        '4' => '4 personnes',
        '5+' => '5 personnes ou plus'
    ];
    
    $body = '
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Nouvelle demande de Service en Salle - Armoni Solutions</title>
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
            
            .message-section {
                background: #f8f8f8;
                padding: 25px;
                margin-top: 30px;
                border-left: 3px solid #000000;
                border-radius: 4px;
            }
            
            .message-content {
                white-space: pre-wrap;
                line-height: 1.8;
                color: #000000;
                font-size: 15px;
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
                <p class="subtitle">NOUVELLE DEMANDE DE SERVICE EN SALLE</p>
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
                    <h3>Détails de la demande</h3>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Date de début souhaitée</div>
                            <div class="info-value">' . htmlspecialchars(date('d/m/Y', strtotime($date_debut))) . '</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Durée estimée</div>
                            <div class="info-value">' . htmlspecialchars($duree_display[$duree] ?? $duree) . '</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Nombre de personnes</div>
                            <div class="info-value">' . htmlspecialchars($nombre_personnes_display[$nombre_personnes] ?? $nombre_personnes) . '</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Horaires prévus</div>
                            <div class="info-value">' . htmlspecialchars($horaires) . '</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Type de service</div>
                            <div class="info-value">' . htmlspecialchars($type_service_display[$type_service] ?? $type_service) . '</div>
                        </div>
                    </div>
                </div>';
                
    if (!empty($message)) {
        $body .= '
                <div class="info-item">
                    <div class="info-label">Détails supplémentaires</div>
                    <div class="message-section">
                        <div class="message-content">' . nl2br(htmlspecialchars($message)) . '</div>
                    </div>
                </div>';
    }
    
    $body .= '
                <div class="tarif-note">
                    <strong>Tarif indiqué au client :</strong> Service en salle - 30€/h
                </div>
            </div>
            
            <div class="email-footer">
                <p>Demande envoyée depuis le formulaire Service en Salle du site Armoni Solutions</p>
                <p>IP : ' . ($_SERVER['REMOTE_ADDR'] ?? 'Inconnue') . ' | ' . date('H:i:s') . '</p>
            </div>
        </div>
    </body>
    </html>';
    
  // Correction de l'expéditeur
$headers = "From: Armoni Solutions <" . (env('MAIL_FROM') ?: 'contact@armoni-solutions.fr') . ">\r\n";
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
            error_log("  $to");
            
            // RETOURNER un tableau avec le statut et le message
            return ['sent' => true, 'status' => 'Email envoye avec succes.'];
        } else {
            error_log(" Échec d'envoi email - première tentative");
            
            // Essai avec headers plus simples
            $simpleHeaders = "From: armoni.consult@gmail.com\r\n";
            $simpleHeaders .= "Reply-To: $email\r\n";
            $simpleHeaders .= "Content-Type: text/html; charset=UTF-8\r\n";
            
            $simpleResult = mail($to, $subject, $body, $simpleHeaders);
            if ($simpleResult) {
                error_log(" Email envoyé avec headers simples");
                
                return [
                    'sent' => true,
                    'status' => ' Email envoyé avec succès à l\'équipe !'
                ];
            }
            
            error_log(" Échec complet d'envoi email");
            return [
                'sent' => false,
                'status' => ' Email non envoyé - vérifiez votre configuration mail'
            ];
        }
    } catch (Exception $e) {
        error_log(" Exception email: " . $e->getMessage());
        return [
            'sent' => false,
            'status' => ' Erreur lors de l\'envoi de l\'email.'
        ];
    }
}
?>