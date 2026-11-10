<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
// Activer l'affichage des erreurs pour le débogage

// Démarrer la session
session_start();

// Ajouter un en-tête pour éviter les problèmes CORS
header('Content-Type: text/plain; charset=utf-8');

// Fonctions de validation
function clean_input($data) {
    if (empty($data)) return '';
    return htmlspecialchars(trim(stripslashes($data)), ENT_QUOTES, 'UTF-8');
}

function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_date($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

// Fonction de validation du budget
function validate_budget($budget) {
    if (empty($budget)) return null;
    
    // Supprimer tous les caractères non numériques
    $budget_clean = preg_replace('/[^0-9]/', '', $budget);
    
    // Convertir en entier
    return (int)$budget_clean > 0 ? (int)$budget_clean : null;
}

// Fonction d'envoi d'email pour le management
function sendManagementEmail($nom, $prenom, $email, $telephone, $entreprise, $type_etablissement, $date_debut, $duree_mission, $taille_equipe, $horaires_travail, $objectifs, $challenges, $budget, $service_type) {
    $to = "armoni.consult@gmail.com";
    
    // Sujet plus simple
    $subject = "Demande Management - " . htmlspecialchars($prenom . " " . $nom . " - " . $entreprise);
    
    // Mapping des valeurs pour l'affichage
    $duree_mission_display = [
        'ponctuel' => 'Ponctuel (1 jour)',
        '1-3mois' => '1 à 3 mois',
        '3-6mois' => '3 à 6 mois',
        '6mois+' => '6 mois ou plus'
    ];
    
    $type_etablissement_display = [
        'restaurant' => 'Restaurant',
        'brasserie' => 'Brasserie',
        'bar' => 'Bar',
        'hotel' => 'Hôtel',
        'traiteur' => 'Traiteur',
        'autre' => 'Autre'
    ];
    
    $taille_equipe_display = [
        '1-5' => '1 à 5 personnes',
        '6-10' => '6 à 10 personnes',
        '11-20' => '11 à 20 personnes',
        '20+' => 'Plus de 20 personnes'
    ];
    
    $horaires_display = [
        'journee' => 'Journée',
        'soiree' => 'Soirée',
        'mixte' => 'Mixte jour/soir',
        'weekend' => 'Week-end'
    ];
    
    // HTML avec votre design original
    $body = '
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Nouvelle demande de Management - Armoni Solutions</title>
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
                <p class="subtitle">NOUVELLE DEMANDE DE MANAGEMENT</p>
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
                    <h3>Détails de la mission</h3>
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
                            <div class="info-label">Taille de l\'équipe</div>
                            <div class="info-value">' . htmlspecialchars($taille_equipe_display[$taille_equipe] ?? $taille_equipe) . '</div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Horaires de travail</div>
                            <div class="info-value">' . htmlspecialchars($horaires_display[$horaires_travail] ?? $horaires_travail) . '</div>
                        </div>';
    
    if (!empty($budget)) {
        $body .= '
                        <div class="info-item">
                            <div class="info-label">Budget estimé</div>
                            <div class="info-value">' . number_format($budget, 0, ',', ' ') . ' €</div>
                        </div>';
    }
    
    $body .= '
                    </div>
                </div>';
    
    // Section objectifs
    $body .= '
                <div class="info-section">
                    <h3>Objectifs et défis</h3>
                    
                    <div class="info-item">
                        <div class="info-label">Objectifs principaux</div>
                        <div class="message-section">
                            <div class="message-content">' . nl2br(htmlspecialchars($objectifs)) . '</div>
                        </div>
                    </div>';
    
    if (!empty($challenges)) {
        $body .= '
                    <div class="info-item">
                        <div class="info-label">Défis actuels</div>
                        <div class="message-section">
                            <div class="message-content">' . nl2br(htmlspecialchars($challenges)) . '</div>
                        </div>
                    </div>';
    }
    
    $body .= '
                </div>
            </div>
            
            <div class="email-footer">
                <p>Demande envoyée depuis le formulaire Management du site Armoni Solutions</p>
                <p>IP : ' . ($_SERVER['REMOTE_ADDR'] ?? 'Inconnue') . ' | ' . date('H:i:s') . '</p>
            </div>
        </div>
    </body>
    </html>';
    
    // HEADERS SIMPLIFIÉS POUR ÉVITER LES SPAMS
    $headers = [
        'From' => 'Armoni Solutions <armoni.consult@gmail.com>',
        'Reply-To' => $email,
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/html; charset=UTF-8',
        'X-Mailer' => 'PHP/' . phpversion(),
        'X-Priority' => '3',
        'Importance' => 'Normal'
    ];
    
    // Convertir le tableau d'en-têtes en chaîne
    $headers_string = '';
    foreach ($headers as $key => $value) {
        $headers_string .= "$key: $value\r\n";
    }
    
    try {
        // Essayer d'envoyer l'email
        $mailResult = mail($to, $subject, $body, $headers_string);
        
        if ($mailResult) {
            error_log(" Email envoyé avec succès à: $to");
            return true;
        } else {
            error_log("❌ Échec d'envoi email");
            return false;
        }
    } catch (Exception $e) {
        error_log("❌ Exception email: " . $e->getMessage());
        return false;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once __DIR__ . '/../../includes/form_guard.php';
    form_guard('staff_management');   // CSRF + anti-robot + consentement + limitation de débit
    // Debug: Afficher ce qui est reçu
    // Nettoyer les données
    $nom = clean_input($_POST['nom'] ?? '');
    $prenom = clean_input($_POST['prenom'] ?? '');
    $email = clean_input($_POST['email'] ?? '');
    $telephone = clean_input($_POST['telephone'] ?? '');
    $entreprise = clean_input($_POST['entreprise'] ?? '');
    $type_etablissement = clean_input($_POST['type_etablissement'] ?? '');
    $date_debut = clean_input($_POST['date_debut'] ?? '');
    $duree_mission = clean_input($_POST['duree_mission'] ?? '');
    $taille_equipe = clean_input($_POST['taille_equipe'] ?? '');
    $horaires_travail = clean_input($_POST['horaires_travail'] ?? '');
    $objectifs = clean_input($_POST['objectifs'] ?? '');
    $challenges = clean_input($_POST['challenges'] ?? '');
    $budget_raw = $_POST['budget'] ?? '';
    $service_type = clean_input($_POST['service_type'] ?? 'management');

    // Valider et nettoyer le budget
    $budget = validate_budget($budget_raw);
    
    // Debug: Afficher les données nettoyées
    error_log("🧹 Données nettoyées:");
    error_log("  - Nom: $nom");
    error_log("  - Prénom: $prenom");
    error_log("  - Email: $email");
    error_log("  - Téléphone: $telephone");
    error_log("  - Entreprise: $entreprise");
    error_log("  - Budget brut: '$budget_raw'");
    error_log("  - Budget nettoyé: " . ($budget !== null ? $budget : 'NULL'));
    
    // Validation
    $errors = [];
    
    if (empty($nom)) $errors[] = "Le nom est requis.";
    if (empty($prenom)) $errors[] = "Le prénom est requis.";
    if (empty($email) || !validate_email($email)) $errors[] = "Email invalide.";
    if (empty($telephone)) $errors[] = "Le téléphone est requis.";
    if (empty($entreprise)) $errors[] = "Le nom de l'établissement est requis.";
    if (empty($type_etablissement)) $errors[] = "Le type d'établissement est requis.";
    if (empty($date_debut) || !validate_date($date_debut)) $errors[] = "Date invalide.";
    if (empty($taille_equipe)) $errors[] = "La taille de l'équipe est requise.";
    if (empty($horaires_travail)) $errors[] = "Les horaires de travail sont requis.";
    if (empty($objectifs)) $errors[] = "Les objectifs sont requis.";

    // Validation spécifique du budget si fourni
    if (!empty($budget_raw)) {
        if ($budget === null) {
            $errors[] = "Le budget doit être un nombre positif.";
        } elseif ($budget <= 0) {
            $errors[] = "Le budget doit être supérieur à 0.";
        }
    }

    if (!empty($errors)) {
        error_log(" Erreurs de validation: " . implode(", ", $errors));
        echo "error:" . implode(" ", $errors);
        exit();
    }

    // Si pas d'erreurs, traitement de la demande
    try {
        // Inclure la configuration de la base de données
        require_once '../../config/database.php';
        
        $database = new Database();
        $db = $database->getConnection();
        
        if (!$db) {
            throw new Exception("Impossible de se connecter à la base de données");
        }

        error_log(" Connexion à la base de données réussie");
        
        // Vérifier si la table existe
        $checkTable = $db->query("SHOW TABLES LIKE 'staff_management'");
        if ($checkTable->rowCount() == 0) {
            error_log("⚠️ La table 'staff_management' n'existe pas");
            // On continue quand même pour l'email
        }

        // Utilise staff_management 
        $query = "INSERT INTO staff_management 
                 (nom, prenom, email, telephone, entreprise, type_etablissement, date_debut, duree_mission, taille_equipe, horaires_travail, objectifs, challenges, budget, service_type, date_soumission) 
                 VALUES 
                 (:nom, :prenom, :email, :telephone, :entreprise, :type_etablissement, :date_debut, :duree_mission, :taille_equipe, :horaires_travail, :objectifs, :challenges, :budget, :service_type, NOW())";

        $stmt = $db->prepare($query);
        
        $stmt->bindParam(":nom", $nom);
        $stmt->bindParam(":prenom", $prenom);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":telephone", $telephone);
        $stmt->bindParam(":entreprise", $entreprise);
        $stmt->bindParam(":type_etablissement", $type_etablissement);
        $stmt->bindParam(":date_debut", $date_debut);
        $stmt->bindParam(":duree_mission", $duree_mission);
        $stmt->bindParam(":taille_equipe", $taille_equipe);
        $stmt->bindParam(":horaires_travail", $horaires_travail);
        $stmt->bindParam(":objectifs", $objectifs);
        $stmt->bindParam(":challenges", $challenges);
        
        // Gérer le budget NULL
        if ($budget === null) {
            $stmt->bindValue(":budget", null, PDO::PARAM_NULL);
        } else {
            $stmt->bindParam(":budget", $budget, PDO::PARAM_INT);
        }
        
        $stmt->bindParam(":service_type", $service_type);

        $savedInDB = $stmt->execute();
        
        if ($savedInDB) {
            $lastId = $db->lastInsertId();
            error_log(" Données enregistrées en base de données (ID: $lastId)");
        } else {
            $errorInfo = $stmt->errorInfo();
            error_log("⚠️ Erreur lors de l'enregistrement en BDD: " . print_r($errorInfo, true));
            $savedInDB = false;
        }
        
        // Envoi de l'email après sauvegarde en BDD
        $emailSent = false;
        if ($savedInDB || true) { // Essayer d'envoyer l'email même si la BDD échoue
            $emailSent = sendManagementEmail($nom, $prenom, $email, $telephone, $entreprise, $type_etablissement, $date_debut, $duree_mission, $taille_equipe, $horaires_travail, $objectifs, $challenges, $budget, $service_type);
        }

        if ($savedInDB && $emailSent) {
            error_log(" Succès complet: BDD + Email");
            echo "success:Votre demande a été envoyée ! Armoni vous contactera dans les plus brefs délais";
        } elseif ($savedInDB) {
            error_log(" Partiel: BDD seulement");
            echo "success:Votre demande a été enregistrée ! Armoni vous contactera dans les plus brefs délais";
        } elseif ($emailSent) {
            error_log(" Partiel: Email seulement");
            echo "success:Votre demande a été envoyée ! Armoni vous contactera dans les plus brefs délais.";
        } else {
            error_log("❌ Échec total");
            echo "error:Erreur lors de l'enregistrement et de l'envoi.";
        }

    } catch(PDOException $e) {
        error_log("❌ Erreur PDO: " . $e->getMessage());
        error_log("❌ Trace: " . $e->getTraceAsString());
        echo "error:Erreur technique lors de la connexion à la base de données.";
    } catch(Exception $e) {
        error_log("❌ Erreur générale: " . $e->getMessage());
        echo "error:Erreur technique.";
    }
} else {
    error_log("❌ Méthode de requête invalide: " . $_SERVER["REQUEST_METHOD"]);
    echo "error:Méthode de requête invalide.";
}
exit();