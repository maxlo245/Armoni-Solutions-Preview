<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
session_start(); // ← CETTE LIGNE
$currentPage = 'service';
$serviceType = 'Service en salle';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    
    <!-- Primary Meta Tags -->
    <title>Demande de Service en salle</title>
    <meta name="description" content="Réservez votre salle">
    <meta name="keywords" content="staff service, location salle événementielle, extra staff événementiel".>
    
    <!-- Canonical URL -->
    <link rel="canonical" href="https://armoni-solutions.fr/Formulaire/Salles/staff-service.php">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://armoni-solutions.fr/Formulaire/Salles/staff-service.php">
    <meta property="og:title" content="Réservation Salles | Armoni Solutions">
    <meta property="og:description" content="Formulaire de réservation .">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Staff service événementiel  Armoni Solutions en action">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:site_name" content="Armoni Solutions">
    
    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@armoni_solutions">
    <meta name="twitter:creator" content="@armoni_solutions">
    <meta name="twitter:title" content="Réservation Salles | Armoni Solutions">
    <meta name="twitter:description" content="Réservez staff service et salles événementielles.">
    <meta name="twitter:image:alt" content="Service  événementiel Armoni Solutions">
    
    <!-- Robots -->
    <meta name="robots" content="index, follow">
    
    <!-- Favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="https://armoni-solutions.fr/images/favicon/apple-touch-icon.png">
    <link rel="mask-icon" href="../../favicon.ico" color="#000000">
    <meta name="msapplication-TileColor" content="#000000">
    <meta name="theme-color" content="#ffffff">
    
    <!-- CSS -->
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/theme.css">

    <!-- Language -->
    <meta http-equiv="content-language" content="fr">
    
    <!-- Author -->
    <meta name="author" content="Armoni Solutions">
    
</head>




<body class="service-page">

<!-- Header -->
<header class="header">
    <div class="container">
        <div class="header-content">
            <a href="../../" class="logo" onclick="scrollToTop()">
                <img src="../../images/svg/logo-armoni.svg" alt="Armoni Logo">
            </a>
            <!-- Navigation Desktop -->
<nav class="nav desktop-nav">
    <a href="../../index.php" class="nav-link">Accueil</a>
    <a href="../../index.php#traiteur" class="nav-link">Traiteur</a>
    <a href="../../index.php#consulting" class="nav-link">Consulting</a>
    
    <!-- Dropdown Menu Multi-level -->
    <div class="nav-dropdown">
    <button class="nav-dropdown-toggle <?php echo ($currentPage == 'service' || $currentPage == 'management') ? 'active' : ''; ?>">
        <span>Extra Staff</span>
        <svg class="dropdown-chevron" width="12" height="12" viewBox="0 0 12 12" fill="none">
            <path d="M3 4.5L6 7.5L9 4.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>
        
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
                            <button class="dropdown-submenu-back">
                              
                               
                            </button>
                            <h5>Salles</h5>
                        </div>
                        <div class="dropdown-submenu-items">
                            <a href="../Salles/staff-management.php" class="dropdown-submenu-item" data-category="management">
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
                            
                            <a href="#" class="dropdown-submenu-item" data-category="service">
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
                            <button class="dropdown-submenu-back">
                            
                            </button>
                            <h5>Cuisine</h5>
                        </div>
                        <div class="dropdown-submenu-items">
                            <a href="../cuisine/staff-Pizzaiolo.php" class="dropdown-submenu-item" data-category="pizzaiolo">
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
                            
                            <a href="../cuisine/staff-Production.php" class="dropdown-submenu-item" data-category="production">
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
    
    <a href="../../Contact/contact.php" class="nav-link contact-link">
        <svg class="contact-icon" width="16" height="16" viewBox="0 0 24 24" fill="none">
            <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 14H4V8l8 5 8-5v10zm-8-7L4 6h16l-8 5z" fill="currentColor"/>
        </svg>
        <span>Contact</span>
    </a>
</nav>







            <!-- Bouton Thème -->
<div class="theme-toggle-container">
    <span class="theme-toggle-label"></span>
  <button class="theme-toggle-slider-labeled" 
        id="themeToggle"
        aria-label="Changer le thème sombre/clair"
        aria-pressed="false"
        data-theme="light">
    <span class="sr-only"></span>
    <svg class="theme-icon-sun" aria-hidden="true" focusable="false">
        <!-- Icône soleil -->
    </svg>
    <svg class="theme-icon-moon" aria-hidden="true" focusable="false">
        <!-- Icône lune -->
    </svg>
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
            <a href="../../index.php" class="active" onclick="scrollToTop()">Accueil</a>
            <a href="../../Contact/contact.php" onclick="scrollToTop()">Contact</a>
            <a href="../../index.php#traiteur">Traiteur </a>
            <a href="../../index.php#consulting">Consulting</a>
        </nav>
        

    </div>
</div>

<script>
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
    return false;
}
</script>



<br><br>




<!-- Hero Formulaire -->
<section class="contact-hero">
    <div class="container">
        <h1>Demande de Service en Salle</h1>
        <p>Personnel qualifié pour votre service - 30€/h</p>
    </div>
</section>

<!-- Messages d'alerte -->
<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success">
        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['errors'])): ?>
    <div class="alert alert-error">
        <h3>Erreur :</h3>
        <ul>
            <?php foreach ($_SESSION['errors'] as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
            <?php unset($_SESSION['errors']); ?>
        </ul>
    </div>
<?php endif; ?>


<!-- Section du formulaire -->
<section class="contact-content">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2>Service en Salle</h2>
                <p>Notre personnel de service est formé pour assurer un service professionnel et efficace dans votre établissement.</p>
                

            </div>

            <div class="contact-form">
                <h2>Formulaire de demande</h2>
                

                
                <form action="traitement_staff-service.php" method="POST" id="serviceForm">
                <?= csrf_field() ?>
                <div style="position:absolute;left:-9999px;" aria-hidden="true">
                    <label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nom">Nom </label>
                            <input type="text" id="nom" name="nom" required 
                                   value="<?php echo isset($_SESSION['form_data']['nom']) ? htmlspecialchars($_SESSION['form_data']['nom']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="prenom">Prénom </label>
                            <input type="text" id="prenom" name="prenom" required
                                   value="<?php echo isset($_SESSION['form_data']['prenom']) ? htmlspecialchars($_SESSION['form_data']['prenom']) : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Adresse mail </label>
                            <input type="email" id="email" name="email" required
                                   value="<?php echo isset($_SESSION['form_data']['email']) ? htmlspecialchars($_SESSION['form_data']['email']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="telephone">Téléphone </label>
                            <input type="tel" id="telephone" name="telephone" required
                                   value="<?php echo isset($_SESSION['form_data']['telephone']) ? htmlspecialchars($_SESSION['form_data']['telephone']) : ''; ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="date_debut">Date de début souhaitée </label>
                            <input type="date" id="date_debut" name="date_debut" required
                                   value="<?php echo isset($_SESSION['form_data']['date_debut']) ? htmlspecialchars($_SESSION['form_data']['date_debut']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="duree">Durée estimée</label>
                            <select id="duree" name="duree">
                                <option value="">Sélectionnez</option>
                                <option value="ponctuel" <?php echo (isset($_SESSION['form_data']['duree']) && $_SESSION['form_data']['duree'] == 'ponctuel') ? 'selected' : ''; ?>>Ponctuel (1 jour)</option>
                                <option value="semaine" <?php echo (isset($_SESSION['form_data']['duree']) && $_SESSION['form_data']['duree'] == 'semaine') ? 'selected' : ''; ?>>Une semaine</option>
                                <option value="mois" <?php echo (isset($_SESSION['form_data']['duree']) && $_SESSION['form_data']['duree'] == 'mois') ? 'selected' : ''; ?>>Un mois</option>
                                <option value="long" <?php echo (isset($_SESSION['form_data']['duree']) && $_SESSION['form_data']['duree'] == 'long') ? 'selected' : ''; ?>>Long terme</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="nombre_personnes">Nombre de personnes nécessaires </label>
                        <select id="nombre_personnes" name="nombre_personnes" required>
                            <option value="">Sélectionnez</option>
                            <option value="1" <?php echo (isset($_SESSION['form_data']['nombre_personnes']) && $_SESSION['form_data']['nombre_personnes'] == '1') ? 'selected' : ''; ?>>1 personne</option>
                            <option value="2" <?php echo (isset($_SESSION['form_data']['nombre_personnes']) && $_SESSION['form_data']['nombre_personnes'] == '2') ? 'selected' : ''; ?>>2 personnes</option>
                            <option value="3" <?php echo (isset($_SESSION['form_data']['nombre_personnes']) && $_SESSION['form_data']['nombre_personnes'] == '3') ? 'selected' : ''; ?>>3 personnes</option>
                            <option value="4" <?php echo (isset($_SESSION['form_data']['nombre_personnes']) && $_SESSION['form_data']['nombre_personnes'] == '4') ? 'selected' : ''; ?>>4 personnes</option>
                            <option value="5+" <?php echo (isset($_SESSION['form_data']['nombre_personnes']) && $_SESSION['form_data']['nombre_personnes'] == '5+') ? 'selected' : ''; ?>>5 personnes ou plus</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="horaires">Horaires prévus </label>
                        <input type="text" id="horaires" name="horaires" placeholder="Ex: 18h-00h, week-end..." required
                               value="<?php echo isset($_SESSION['form_data']['horaires']) ? htmlspecialchars($_SESSION['form_data']['horaires']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="type_service">Type de service </label>
                        <select id="type_service" name="type_service" required>
                            <option value="">Sélectionnez</option>
                            <option value="restaurant" <?php echo (isset($_SESSION['form_data']['type_service']) && $_SESSION['form_data']['type_service'] == 'restaurant') ? 'selected' : ''; ?>>Service restaurant</option>
                            <option value="bar" <?php echo (isset($_SESSION['form_data']['type_service']) && $_SESSION['form_data']['type_service'] == 'bar') ? 'selected' : ''; ?>>Service bar</option>
                            <option value="evenement" <?php echo (isset($_SESSION['form_data']['type_service']) && $_SESSION['form_data']['type_service'] == 'evenement') ? 'selected' : ''; ?>>Service événementiel</option>
                            <option value="reception" <?php echo (isset($_SESSION['form_data']['type_service']) && $_SESSION['form_data']['type_service'] == 'reception') ? 'selected' : ''; ?>>Service réception</option>
                            <option value="buffet" <?php echo (isset($_SESSION['form_data']['type_service']) && $_SESSION['form_data']['type_service'] == 'buffet') ? 'selected' : ''; ?>>Buffet</option>
                            <option value="autre" <?php echo (isset($_SESSION['form_data']['type_service']) && $_SESSION['form_data']['type_service'] == 'autre') ? 'selected' : ''; ?>>Autre</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">Détails supplémentaires</label>
                        <textarea id="message" name="message" rows="4" placeholder="Type d'établissement, spécificités, uniforme requis..."><?php echo isset($_SESSION['form_data']['message']) ? htmlspecialchars($_SESSION['form_data']['message']) : ''; ?></textarea>
                    </div>

                    <div class="price-summary">
                        <div class="price-item">
                            <span>Service en salle</span>
                            <span>30€/h</span>
                        </div>
                        <div class="price-total">
                            <span>Tarif horaire</span>
                            <span>A partir de 30€/h</span>
                        </div>
                    </div>

                    <input type="hidden" name="service_type" value="service_salle">



                    <div class="form-group">
                        <label for="consent" style="display:flex;gap:10px;align-items:flex-start;font-weight:400;">
                            <input type="checkbox" id="consent" name="consent" value="1" required style="width:auto;margin-top:4px;flex:none;">
                            <span>J’ai lu la <a href="../../Legales/Confidentialite.php" target="_blank" rel="noopener">politique de confidentialité</a>
                            et j’accepte qu’Armoni Solutions utilise ces informations pour traiter ma demande. *</span>
                        </label>
                        <small style="display:block;margin-top:6px;opacity:.8;">
                            Responsable du traitement : Armoni Solutions. Données conservées 3 ans maximum.
                            Droits d’accès, de rectification et d’effacement : armoni.consult@gmail.com
                        </small>
                    </div>

                    <button type="submit" class="btn-primary">
    <span class="btn-text">Envoyer la demande</span>
    <span class="btn-loading" style="display: none;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" opacity="0.3"/>
            <path d="M12 2a10 10 0 0 1 10 10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
        Envoi en cours...
    </span>
</button>
                </form>
                
                <?php
                // Nettoyer les données de session après affichage
                if (isset($_SESSION['form_data'])) {
                    unset($_SESSION['form_data']);
                }
                ?>
            </div>
        </div>
    </div>
</section>



 <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <h3>Armoni Solutions</h3>
             <p>Votre partenaire pour des événements et prestations culinaires depuis 2010.</p>
                </div>
                <div class="footer-section">
                    <h4>Services</h4>
                    <ul class="footer-links">
                        <li><a href="../../index.php#traiteur">Traiteur</a></li>
                        <li><a href="../../index.php#consulting">Consulting</a></li>
                        <li><a href="../../index.php#staff">Extra Staff</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <ul class="footer-links">
                        <li><a href="tel:+0625200763">06 25 20 07 63</a></li>
                        <li><a href="mailto:armoni.consult@gmail.com">armoni.consult@gmail.com</a></li>
                        <li><a href="https://www.instagram.com/_armoni.s_" target="_blank">Instagram</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Legal</h4>
                    <ul class="footer-links">
                        <li><a href="../../Legales/mentions-legales.php">Mentions légales</a></li>
                        <li><a href="../../Legales/Confidentialite.php">Confidentialité</a></li>
                        <li><a href="../../Legales/Cookies.php">Cookies</a></li>
                        <li><a href="../../Legales/Charte-IA.php">Charte IA</a></li>
                        <li><a href="../../Legales/confidentialite.php">Confidentialité</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Armoni Solutions. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

<script src="../../js/script.js"></script>
<script src="../../js/staff-service.js"></script>


  </body>
</html>