<?php
require_once __DIR__ . '/../config/database.php';   // charge aussi le socle de sécurité (session durcie, en-têtes, CSRF)
secure_session_start();
$version = '1.1.0';
$currentPage = 'contact';

$errors = [];
$savedInDB = false;
$emailSent = false;
$pdo = (new Database())->getConnection();   // rôle « web » : droit d'INSERT uniquement

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['contact_form_time'] = time();   // piège temporel anti-robot
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = post_str('name', 100);
    $email   = post_str('email', 254);
    $phone   = post_str('phone', 20);
    $message = post_str('message', 3000);
    $consent = (($_POST['consent'] ?? '') === '1');
    $honeypot = post_str('website', 100);   // champ invisible : un humain ne le remplit jamais
    $elapsed  = time() - (int)($_SESSION['contact_form_time'] ?? 0);

    if (!csrf_valid($_POST['csrf_token'] ?? null)) {
        $errors[] = "Votre session a expiré. Rechargez la page et réessayez.";
    } elseif ($honeypot !== '' || $elapsed < 3) {
        // Robot probable : on répond « succès » sans rien enregistrer ni envoyer
        $_SESSION['success_message'] = "Message envoyé !";
        header('Location: contact.php');
        exit;
    } elseif (!throttle('contact', 5, 900)) {
        $errors[] = "Trop d'envois récents. Merci de réessayer dans quelques minutes.";
    } else {
        // Obligation de saisie + format (regex) — la validation serveur fait foi
        if ($name === '' || !valid_name($name))               $errors[] = "Le nom est obligatoire (lettres, espaces, tirets et apostrophes).";
        if (!valid_email($email))                             $errors[] = "Un email valide est obligatoire";
        if ($phone !== '' && !valid_phone($phone))            $errors[] = "Le format du téléphone n'est pas valide (ex. 06 12 34 56 78).";
        if (mb_strlen($message) < 10)                         $errors[] = "Le message est obligatoire (10 caractères minimum).";
        if (!$consent)                                        $errors[] = "Vous devez accepter la politique de confidentialité pour envoyer votre message.";
    }

    if (empty($errors)) {
        $emailSent = sendContactEmail($name, $email, $phone, $message);

        if ($pdo) {
            try { $pdo->beginTransaction(); $stmt = $pdo->prepare("INSERT INTO contacts (name, email, phone, message) VALUES (:name, :email, :phone, :message)");
                $stmt->execute([':name' => $name, ':email' => $email, ':phone' => $phone, ':message' => $message]);
                $recordId = (int)$pdo->lastInsertId();
                // Preuve du consentement (RGPD art. 7.1) : version de la politique + date, sans donnée en plus
                $pdo->prepare("INSERT INTO consent_log (form_name, record_id, policy_version) VALUES ('contact', ?, ?)")
                    ->execute([$recordId, POLICY_VERSION]);
            $pdo->commit();
            $savedInDB = true;
            } catch (PDOException $e) { if ($pdo->inTransaction()) { $pdo->rollBack(); }
                error_log("Erreur BDD contact: " . $e->getMessage());   // sans données personnelles dans les logs
            }
        }

        if ($emailSent && $savedInDB) {
            $_SESSION['success_message'] = "Message envoyé et sauvegardé avec succès !";
        } elseif ($emailSent) {
            $_SESSION['success_message'] = "Message envoyé !";
        } elseif ($savedInDB) {
            $_SESSION['success_message'] = "Message sauvegardé !";
        } else {
            $_SESSION['error_message'] = "⚠️ Échec de l'envoi. Veuillez nous contacter par téléphone au 06 25 20 07 63.";
        }
        header('Location: contact.php');
        exit;
    }
}

function sendContactEmail($name, $email, $phone, $message) {
    $to = env('MAIL_TO') ?: 'armoni.consult@gmail.com';
    $subject = mb_encode_mimeheader("Nouveau message de contact - " . $name, 'UTF-8');
    
    $body = '
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Nouveau message de contact - Armoni Solutions</title>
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
                max-width: 600px;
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
        </style>
    </head>
    <body>
        <div class="email-container">
            <div class="email-header">
                <h1>ARMONI SOLUTIONS</h1>
                <p class="subtitle">NOUVEAU MESSAGE DE CONTACT</p>
            </div>
            
            <div class="email-content">
                <div class="info-item">
                    <div class="info-label">Date et heure</div>
                    <div class="info-value">' . date('d/m/Y à H:i') . '</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Nom complet</div>
                    <div class="info-value">' . htmlspecialchars($name) . '</div>
                </div>
                
                <div class="info-item">
                    <div class="info-label">Adresse email</div>
                    <div class="info-value">
                        <a href="mailto:' . htmlspecialchars($email) . '" class="contact-link">' . htmlspecialchars($email) . '</a>
                    </div>
                </div>';
                
    if (!empty($phone)) {
        $body .= '
                <div class="info-item">
                    <div class="info-label">Téléphone</div>
                    <div class="info-value">
                        <a href="tel:' . htmlspecialchars(str_replace(' ', '', $phone)) . '" class="contact-link">' . htmlspecialchars($phone) . '</a>
                    </div>
                </div>';
    }
    
    $body .= '
                <div class="info-item">
                    <div class="info-label">Message</div>
                    <div class="message-section">
                        <div class="message-content">' . nl2br(htmlspecialchars($message)) . '</div>
                    </div>
                </div>
            </div>
            
            <div class="email-footer">
                <p>Message envoyé depuis le formulaire de contact du site Armoni Solutions</p>
                <p>IP : ' . (htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? 'Inconnue', ENT_QUOTES, 'UTF-8')) . ' | ' . date('H:i:s') . '</p>
            </div>
        </div>
    </body>
    </html>';
    
    $headers = "From: Armoni Solutions <" . (env('MAIL_FROM') ?: 'no-reply@armoni-solutions.fr') . ">\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "X-Priority: 1\r\n";
    $headers .= "Importance: High\r\n";
    
    try {
        $mailResult = mail($to, $subject, $body, $headers);
        if ($mailResult) {
            error_log(" Email envoyé avec CSS à: $to");
            return true;
        } else {
            error_log("❌ Échec d'envoi email");
            
            $simpleHeaders = "From: " . (env('MAIL_FROM') ?: $to) . "\r\n";
            $simpleHeaders .= "Reply-To: $email\r\n";
            $simpleHeaders .= "Content-Type: text/html; charset=UTF-8\r\n";
            
            $simpleResult = mail($to, $subject, $body, $simpleHeaders);
            if ($simpleResult) {
                error_log(" Email envoyé avec headers simples");
                return true;
            }
            return false;
        }
    } catch (Exception $e) {
        error_log("❌ Exception email: " . $e->getMessage());
        return false;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact - Armoni Solutions</title>



<!-- SEO Meta Tags -->
<meta name="description" content="Contactez Armoni Solutions pour vos besoins en traiteur, consulting et extra staff. .">
<meta name="keywords" content="contact, traiteur, événementiel, consulting, staff, restauration, armoni solutions, formulaire contact">

<!-- Canonical URL -->
<link rel="canonical" href="https://www.armoni-solutions.fr/Contact/contact.php">

<!-- Favicon & Manifest -->
<link rel="icon" href="../favicon.ico" sizes="any">
<link rel="icon" href="../images/favicon/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="../images/favicon/web-app-manifest-192x192.png">
<link rel="manifest" href="../site.webmanifest">

<!-- Thème couleur -->
<meta name="theme-color" content="#000000">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Armoni Solutions">

<meta property="og:title" content="Contact - Armoni Solutions">
<meta property="og:description" content="Contactez Armoni Solutions pour vos besoins traiteur, consulting et extra staff.">
<meta property="og:type" content="website">
<meta property="og:url" content="https://www.armoni-solutions.fr/Contact/contact.php">
<meta property="og:site_name" content="Armoni Solutions">
<meta property="og:locale" content="fr_FR">

<!-- Twitter Cards -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Contact - Armoni Solutions">
<meta name="twitter:description" content="Contactez Armoni Solutions pour vos besoins.">
<meta name="twitter:site" content="@ArmoniSolutions">
<meta name="twitter:creator" content="@ArmoniSolutions">

<!-- CSS -->
<link rel="stylesheet" href="../css/style.css?v=<?php echo $version; ?>">
<link rel="stylesheet" href="../css/theme.css?v=<?php echo $version; ?>">
<script src="../js/script.js?v=<?php echo $version; ?>"></script>



<style>


/* Agrandir le conteneur principal */
.contact-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px; /* Espacement augmenté */
    align-items: start;
    max-width: 1400px; /* Largeur maximale augmentée */
    margin: 0 auto;
}

/* Agrandir les sections */
.contact-info {
    padding-right: 60px;
    flex: 1;
}

.contact-form-container {
    padding: 50px;
    border-radius: 20px;
    flex: 1;
}


/* ==========================================================================
   RESPONSIVE DESIGN - MOBILE
   ========================================================================== */

/* Tablettes */
@media screen and (max-width: 1024px) {
    .contact-grid {
        gap: 50px;
        max-width: 95%;
        padding: 0 30px;
    }
    
    .contact-form-container {
        padding: 35px;
    }
}

/* Tablettes portables */
@media screen and (max-width: 768px) {
    .contact-grid {
        grid-template-columns: 1fr;
        gap: 40px;
        padding: 0 25px;
        max-width: 95%;
        margin: 0 auto;
    }
    
    .contact-info {
        padding-right: 0;
        text-align: center;
    }
    
    .contact-form-container {
        padding: 25px;
        border-radius: 12px;
        max-width: 100%;
        margin: 0 auto;
    }
    
    .hero-content h1 {
        font-size: 1.8rem;
    }
}

/* Mobiles */
@media screen and (max-width: 480px) {
    .contact-hero {
        padding: 30px 20px 20px;
    }
    
    .hero-content h1 {
        font-size: 1.5rem;
        line-height: 1.3;
        margin-bottom: 10px;
    }
    
    .hero-content p {
        font-size: 0.95rem;
        line-height: 1.4;
    }
    
    .contact-grid {
        gap: 30px;
        padding: 0 15px;
        max-width: 100%;
    }
    
    .contact-info h2,
    .contact-form-container h2 {
        font-size: 1.3rem;
        margin-bottom: 15px;
    }
    
    .contact-description {
        font-size: 0.95rem;
        margin-bottom: 20px;
        line-height: 1.4;
    }
    
    .contact-form-container {
        padding: 20px 18px;
        border-radius: 8px;
        margin: 0;
        width: 100%;
        box-sizing: border-box;
    }
    
    .form-group {
        margin-bottom: 16px;
    }
    
    .form-group label {
        font-size: 0.9rem;
        margin-bottom: 6px;
        display: block;
    }
    
    .form-group input,
    .form-group textarea {
        padding: 12px 14px;
        font-size: 0.95rem;
        border: 1px solid #ddd;
        border-radius: 6px;
        width: 100%;
        box-sizing: border-box;
    }
    
    .form-group textarea {
        min-height: 100px;
        resize: vertical;
    }
    
    .contact-details {
        max-width: 100%;
        margin: 0 auto;
    }
    
    .contact-item {
        justify-content: center;
        padding: 12px;
        margin-bottom: 12px;
        border-radius: 8px;
        background: #f9f9f9;
    }
    
    .contact-text h3 {
        font-size: 0.85rem;
        margin-bottom: 3px;
    }
    
    .contact-text a,
    .contact-text p {
        font-size: 0.95rem;
    }
    
    .btn-primary {
        padding: 14px 24px;
        font-size: 0.95rem;
        width: 100%;
        border-radius: 6px;
        margin-top: 8px;
    }
}

/* Petits mobiles */
@media screen and (max-width: 360px) {
    .contact-hero {
        padding: 25px 15px 15px;
    }
    
    .hero-content h1 {
        font-size: 1.4rem;
    }
    
    .contact-form-container {
        padding: 18px 15px;
    }
    
    .form-group input,
    .form-group textarea {
        padding: 10px 12px;
        font-size: 0.9rem;
    }
    
    .btn-primary {
        padding: 12px 20px;
        font-size: 0.9rem;
    }
}

/* Dark mode */
@media screen and (max-width: 768px) {
    body.dark-mode .contact-form-container {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    body.dark-mode .contact-item {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
}

/* Mode paysage */
@media screen and (max-height: 600px) and (orientation: landscape) {
    .contact-grid {
        grid-template-columns: 1fr;
        gap: 25px;
        padding: 0 20px;
    }
    
    .contact-form-container {
        padding: 18px;
    }
    
    .form-group {
        margin-bottom: 12px;
    }
    
    .form-group textarea {
        min-height: 80px;
    }
}







</style>

</head>
<body>

<!-- Header - EXACTEMENT comme index.php -->
<header class="header">
    <div class="container">
        <div class="header-content">
            <a href="../index.php" class="logo">
                <img src="../images/svg/logo-armoni.svg" alt="Armoni Logo">
            </a>

            <!-- Navigation Desktop -->
            <nav class="nav desktop-nav">
                <a href="../index.php" class="nav-link">Accueil</a>
                <a href="../Traiteur.php" class="nav-link">Traiteur</a>
                <a href="../Consulting.php" class="nav-link">Consulting</a>
                
                <!-- Dropdown Menu Multi-level -->
                <div class="nav-dropdown">
                    <a href="../Extra-Staff.php" class="nav-dropdown-toggle">
                        <span>Extra Staff</span>
                        <svg class="dropdown-chevron" width="12" height="12" viewBox="0 0 12 12" fill="none">
                            <path d="M3 4.5L6 7.5L9 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                    
                    <div class="nav-dropdown-menu">
                        <div class="dropdown-header">
                            <h4>Services Staff</h4>
                            <p>Sélectionnez une catégorie</p>
                        </div>
                        
                        <div class="dropdown-items">
                            <!-- Catégorie SALLES -->
                            <div class="dropdown-item has-submenu">
                                <div class="dropdown-item-main">
                                    <div class="dropdown-item-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                            <path d="M3 5H21V19H3V5ZM19 7H5V17H19V7ZM9 9H15V11H9V9ZM9 13H15V15H9V13Z" 
                                                  fill="currentColor"/>
                                        </svg>
                                    </div>
                                    <div class="dropdown-item-content">
                                        <span class="dropdown-item-title">Salles</span>
                                        <span class="dropdown-item-desc">Personnel en salle</span>
                                    </div>
                                    <svg class="dropdown-submenu-arrow" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                        <path d="M4.5 3L7.5 6L4.5 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                
                                <!-- Sous-menu SALLES -->
                                <div class="dropdown-submenu">
                                    <div class="dropdown-submenu-header">
                                        <button class="dropdown-submenu-back"></button>
                                        <h5>Salles</h5>
                                    </div>
                                    <div class="dropdown-submenu-items">
                                        <a href="../Formulaire/Salles/staff-management.php" class="dropdown-submenu-item" data-category="management">
                                            <div class="dropdown-submenu-icon">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                                    <path d="M12 15l3-3m0 0l-3-3m3 3H3m18 0h-3m3 3a9 9 0 11-18 0 9 9 0 0118 0z" 
                                                          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                            <div class="dropdown-submenu-content">
                                                <span class="dropdown-submenu-title">Management</span>
                                                <span class="dropdown-submenu-desc">Encadrement d'équipe</span>
                                            </div>
                                            <svg class="dropdown-item-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none">
                                                <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </a>
                                        
                                        <a href="../Formulaire/Salles/staff-service.php" class="dropdown-submenu-item" data-category="service">
                                            <div class="dropdown-submenu-icon">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                                    <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M23 21v-2a4 4 0 00-3-3.87" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                    <path d="M16 3.13a4 4 0 010 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </div>
                                            <div class="dropdown-submenu-content">
                                                <span class="dropdown-submenu-title">Service</span>
                                                <span class="dropdown-submenu-desc">Personnel pour votre service</span>
                                            </div>
                                            <svg class="dropdown-item-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none">
                                                <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Catégorie CUISINE -->
                            <div class="dropdown-item has-submenu">
                                <div class="dropdown-item-main">
                                    <div class="dropdown-item-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                            <path d="M8 1V4M12 1V4M16 1V4M3 10H21M5 10V20C5 21.1046 5.89543 22 7 22H17C18.1046 22 19 21.1046 19 20V10H5Z" 
                                                  stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                    <div class="dropdown-item-content">
                                        <span class="dropdown-item-title">Cuisine</span>
                                        <span class="dropdown-item-desc">Personnel de cuisine</span>
                                    </div>
                                    <svg class="dropdown-submenu-arrow" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                        <path d="M4.5 3L7.5 6L4.5 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                
                                <!-- Sous-menu CUISINE -->
                                <div class="dropdown-submenu">
                                    <div class="dropdown-submenu-header">
                                        <button class="dropdown-submenu-back"></button>
                                        <h5>Cuisine</h5>
                                    </div>
                                    <div class="dropdown-submenu-items">
                                        <a href="../Formulaire/cuisine/staff-Pizzaiolo.php" class="dropdown-submenu-item" data-category="pizzaiolo">
                                            <div class="dropdown-submenu-icon">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                                                    <path d="M8 12h8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                    <path d="M12 8v8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                                </svg>
                                            </div>
                                            <div class="dropdown-submenu-content">
                                                <span class="dropdown-submenu-title">Pizzaiolo</span>
                                                <span class="dropdown-submenu-desc">Spécialiste pizza</span>
                                            </div>
                                            <svg class="dropdown-item-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none">
                                                <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </a>
                                        
                                        <a href="../Formulaire/cuisine/staff-Production.php" class="dropdown-submenu-item" data-category="production">
                                            <div class="dropdown-submenu-icon">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
                                                    <path d="M20 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z" stroke="currentColor" stroke-width="2"/>
                                                    <path d="M8 21V7" stroke="currentColor" stroke-width="2"/>
                                                    <path d="M16 21V7" stroke="currentColor" stroke-width="2"/>
                                                </svg>
                                            </div>
                                            <div class="dropdown-submenu-content">
                                                <span class="dropdown-submenu-title">Production Cuisine</span>
                                                <span class="dropdown-submenu-desc">Cuisine générale</span>
                                            </div>
                                            <svg class="dropdown-item-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none">
                                                <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <a href="../Compte/index.php">Mon compte</a>
                    <svg class="contact-icon" width="16" height="16" viewBox="0 0 24 24" fill="none">
                        <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 14H4V8l8 5 8-5v10zm-8-7L4 6h16l-8 5z" fill="currentColor"/>
                    </svg>
                    <span>Contact</span>
                </a>
            </nav>

            <!-- Bouton Thème -->
            <div class="theme-toggle-container">
                <button class="theme-toggle-slider-labeled" 
                        id="themeToggle"
                        aria-label="Changer le thème sombre/clair"
                        aria-pressed="false"
                        data-theme="light">
                    <span class="sr-only"></span>
                </button>
            </div>

            <!-- Menu Burger pour Mobile -->
            <button class="mobile-menu-btn" 
                    aria-label="Ouvrir le menu de navigation"
                    aria-expanded="false"
                    aria-controls="mobileNav">
                <span class="hamburger-line" aria-hidden="true"></span>
                <span class="hamburger-line" aria-hidden="true"></span>
                <span class="hamburger-line" aria-hidden="true"></span>
            </button>
        </div>
    </div>
</header>

<!-- Overlay Menu Mobile -->
<div class="mobile-nav-overlay">
    <button class="mobile-nav-close"></button>
    <div class="mobile-nav-content">
        <!-- Header du menu mobile -->
        <div class="mobile-nav-header">
            
        </div>
        
        <nav class="mobile-nav">
            <a href="../index.php">Accueil</a>
            <a href="contact.php" class="active" aria-current="page">Contact</a>
            <a href="../Traiteur.php">Traiteur</a>
            <a href="../Consulting.php">Consulting</a>
            <a href="../Extra-Staff.php">Extra Staff</a>
        </nav>
        

    </div>
</div>




<br><br>

        

    </div>
</div>

<section class="contact-hero">
    <div class="container">
        <div class="hero-content">
            <h1>Contactez-nous</h1>
           <p>Besoin d’informations ?  Armoni Solutions vous répond.</p>
        </div>
    </div>
</section>

<?php if (isset($_SESSION['success_message'])): ?>
    <div id="php-success-message" data-message="<?= htmlspecialchars($_SESSION['success_message']) ?>"></div>
    <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error_message'])): ?>
    <div id="php-error-message" data-message="<?= htmlspecialchars($_SESSION['error_message']) ?>"></div>
    <?php unset($_SESSION['error_message']); ?>
<?php endif; ?>

<?php if (!empty($errors)): ?>
    <div id="php-validation-errors" data-errors="<?= htmlspecialchars(json_encode($errors)) ?>"></div>
<?php endif; ?>

<section class="contact-content">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2>Nos coordonnées</h2>
                <p class="contact-description">
                    Armoni Solutions est à votre écoute pour répondre à toutes vos questions.
                </p>
                <br>
                <div class="contact-details">
                    <div class="contact-item">
                        <div class="contact-text">
                            <h3>Suivez-nous</h3>
                            <a href="https://www.instagram.com/_armoni.s_" target="_blank" rel="noopener noreferrer" class="instagram-link instagram-link--compact">
                                <span>Instagram</span>
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-10.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" fill="currentColor"/></svg>
                            </a>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-text">
                            <h3>Email</h3>
                            <a href="mailto:armoni.consult@gmail.com">armoni.consult@gmail.com</a>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-text">
                            <h3>Téléphone</h3>
                            <a href="tel:+0625200763">06 25 20 07 63</a>
                        </div>
                    </div>
                    

                </div>
            </div>

            <div class="contact-form-container">
                <h2>Envoyez-nous un message</h2>
                <form action="contact.php" method="POST" class="contact-form" id="contactForm" novalidate>
                    <?= csrf_field() ?>
                    <div style="position:absolute;left:-9999px;" aria-hidden="true">
                        <label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                    </div>
                    <div class="form-group">
                        <label for="name">Nom complet *</label>
                        <input type="text" id="name" name="name" required maxlength="100" autocomplete="name" 
                               placeholder="Votre nom complet"
                               value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required maxlength="254" autocomplete="email" 
                               placeholder="votre@email.com"
                               value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Téléphone</label>
                        <input type="tel" id="phone" name="phone" maxlength="20" autocomplete="tel" 
                               placeholder="06 12 34 56 78"
                               value="<?= isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="5" required minlength="10" maxlength="3000" 
                                  placeholder="Décrivez votre projet..."><?= isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '' ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="consent" style="display:flex;gap:10px;align-items:flex-start;font-weight:400;">
                            <input type="checkbox" id="consent" name="consent" value="1" required style="width:auto;margin-top:4px;flex:none;"
                                   <?= !empty($_POST['consent']) ? 'checked' : '' ?>>
                            <span>J’ai lu la <a href="../Legales/Confidentialite.php" target="_blank" rel="noopener">politique de confidentialité</a>
                            et j’accepte qu’Armoni Solutions utilise ces informations pour répondre à ma demande. *</span>
                        </label>
                        <small style="display:block;margin-top:6px;opacity:.8;">
                            Responsable du traitement : Armoni Solutions. Données conservées 12 mois maximum.
                            Droits d’accès, de rectification et d’effacement : armoni.consult@gmail.com
                        </small>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <span class="btn-text">Envoyer le message</span>
                        <span class="btn-loading" style="display: none;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-loader-2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                            Envoi en cours...
                        </span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <h3>Armoni Solutions</h3>
                <p>Votre partenaire pour des événements culinaires réussis.</p>
            </div>
            
            <div class="footer-section">
                <h4>Services</h4>
                <ul class="footer-links">
                    <li><a href="../Traiteur.php">Traiteur</a></li>
                    <li><a href="../Consulting.php">Consulting</a></li>
                    <li><a href="../Extra-Staff.php">Extra Staff</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Contact</h4>
                <ul class="footer-links">
                    <li><a href="tel:+0625200763">06 25 20 07 63</a></li>
                    <li><a href="mailto:armoni.consult@gmail.com">armoni.consult@gmail.com</a></li>
                    <li><a href="https://www.instagram.com/_armoni.s_" target="_blank" rel="noopener noreferrer">Instagram</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Légal</h4>
                <ul class="footer-links">
                    <li><a href="../Legales/mentions-legales.php">Mentions légales</a></li>
                    <li><a href="../Legales/Confidentialite.php">Confidentialité</a></li>
                    <li><a href="../Legales/Cookies.php">Cookies</a></li>
                    <li><a href="../Legales/Charte-IA.php">Charte IA</a></li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Armoni Solutions. Tous droits réservés.</p>
        </div>
    </div>
</footer>











   <script src="../js/contact.js"></script>
 </body>
</html>