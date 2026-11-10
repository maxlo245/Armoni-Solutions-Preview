<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
session_start();

// Page variables
$currentPage = 'Pizzaiolo';
$serviceType = 'Pizzaiolo';

// Nettoyer les sessions d'erreurs si elles existent
if (isset($_SESSION['errors'])) {
    unset($_SESSION['errors']);
}
if (isset($_SESSION['form_data'])) {
    unset($_SESSION['form_data']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande de Pizzaiolo - Armoni Solutions</title>
    <link rel="stylesheet" href="../../css/style.css">
    <link rel="stylesheet" href="../../css/theme.css">
</head>


<body class="Pizzaiolo">

<!-- Header -->
<header class="header">
    <div class="container">
        <div class="header-content">
            <a href="../../index.php" class="logo" onclick="scrollToTop()">
                <img src="../../images/svg/logo-armoni.svg" alt="Armoni Logo">
            </a>

            <!-- Navigation Desktop -->
<nav class="nav desktop-nav">
    <a href="../../index.php" class="nav-link">Accueil</a>
    <a href="../../index.php#traiteur" class="nav-link">Traiteur</a>
    <a href="../../index.php#consulting" class="nav-link">Consulting</a>
    
    <!-- Dropdown Menu Multi-level -->
    <div class="nav-dropdown">
<!-- LIGNE 24 : Modifiez cette ligne -->
<button class="nav-dropdown-toggle <?php echo ($currentPage == 'service' || $currentPage == 'Pizzaiolo' || $currentPage == 'management') ? 'active' : ''; ?>">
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
                            
                            <a href="../cuisine/staff-Production" class="dropdown-submenu-item" data-category="production">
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

    <!-- Hero Formulaire -->
    <section class="contact-hero">
        <div class="container">
            <h1>Demande de Pizzaiolo</h1>
            <p>Spécialiste pizza – à partir de 30€/h</p>
        </div>
    </section>



<!-- Section du formulaire -->
<section class="contact-content">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2>Service Pizzaiolo</h2>
                <p>Notre pizzaiolo professionnel est formé pour assurer une production de qualité dans votre établissement.</p>
            </div>

            <div class="contact-form">
                <h2>Formulaire de demande</h2>
                <form action="traitement_staff_pizzaiolo.php" method="POST" id="pizzaioloForm">
                <?= csrf_field() ?>
                <div style="position:absolute;left:-9999px;" aria-hidden="true">
                    <label>Ne pas remplir <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nom">Nom *</label>
                            <input type="text" id="nom" name="nom" required 
                                   value="<?php echo isset($_SESSION['form_data']['nom']) ? htmlspecialchars($_SESSION['form_data']['nom']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="prenom">Prénom *</label>
                            <input type="text" id="prenom" name="prenom" required
                                   value="<?php echo isset($_SESSION['form_data']['prenom']) ? htmlspecialchars($_SESSION['form_data']['prenom']) : ''; ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Adresse mail *</label>
                            <input type="email" id="email" name="email" required
                                   value="<?php echo isset($_SESSION['form_data']['email']) ? htmlspecialchars($_SESSION['form_data']['email']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="telephone">Téléphone *</label>
                            <input type="tel" id="telephone" name="telephone" required
                                   value="<?php echo isset($_SESSION['form_data']['telephone']) ? htmlspecialchars($_SESSION['form_data']['telephone']) : ''; ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="entreprise">Société *</label>
                        <input type="text" id="entreprise" name="entreprise" required 
                               value="<?php echo isset($_SESSION['form_data']['entreprise']) ? htmlspecialchars($_SESSION['form_data']['entreprise']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="type_etablissement">Type d'établissement *</label>
                        <select id="type_etablissement" name="type_etablissement" required>
                            <option value="">Sélectionnez</option>
                            <option value="pizzeria" <?php echo (isset($_SESSION['form_data']['type_etablissement']) && $_SESSION['form_data']['type_etablissement'] == 'pizzeria') ? 'selected' : ''; ?>>Pizzeria</option>
                            <option value="restaurant" <?php echo (isset($_SESSION['form_data']['type_etablissement']) && $_SESSION['form_data']['type_etablissement'] == 'restaurant') ? 'selected' : ''; ?>>Restaurant</option>
                            <option value="traiteur" <?php echo (isset($_SESSION['form_data']['type_etablissement']) && $_SESSION['form_data']['type_etablissement'] == 'traiteur') ? 'selected' : ''; ?>>Traiteur</option>
                            <option value="food_truck" <?php echo (isset($_SESSION['form_data']['type_etablissement']) && $_SESSION['form_data']['type_etablissement'] == 'food_truck') ? 'selected' : ''; ?>>Food Truck</option>
                            <option value="hotel" <?php echo (isset($_SESSION['form_data']['type_etablissement']) && $_SESSION['form_data']['type_etablissement'] == 'hotel') ? 'selected' : ''; ?>>Hôtel</option>
                            <option value="autre" <?php echo (isset($_SESSION['form_data']['type_etablissement']) && $_SESSION['form_data']['type_etablissement'] == 'autre') ? 'selected' : ''; ?>>Autre</option>
                        </select>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="date_debut">Date de début souhaitée *</label>
                            <input type="date" id="date_debut" name="date_debut" required
                                   value="<?php echo isset($_SESSION['form_data']['date_debut']) ? htmlspecialchars($_SESSION['form_data']['date_debut']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="duree_mission">Durée de la mission</label>
                            <select id="duree_mission" name="duree_mission">
                                <option value="">Sélectionnez</option>
                                <option value="ponctuel" <?php echo (isset($_SESSION['form_data']['duree_mission']) && $_SESSION['form_data']['duree_mission'] == 'ponctuel') ? 'selected' : ''; ?>>Ponctuel</option>
                                <option value="1-3mois" <?php echo (isset($_SESSION['form_data']['duree_mission']) && $_SESSION['form_data']['duree_mission'] == '1-3mois') ? 'selected' : ''; ?>>1 à 3 mois</option>
                                <option value="3-6mois" <?php echo (isset($_SESSION['form_data']['duree_mission']) && $_SESSION['form_data']['duree_mission'] == '3-6mois') ? 'selected' : ''; ?>>3 à 6 mois</option>
                                <option value="6mois+" <?php echo (isset($_SESSION['form_data']['duree_mission']) && $_SESSION['form_data']['duree_mission'] == '6mois+') ? 'selected' : ''; ?>>6 mois ou plus</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="horaires_travail">Horaires de début de prestation *</label>
                        <select id="horaires_travail" name="horaires_travail" required>
                            <option value="">Sélectionnez</option>
                            <option value="journee" <?php echo (isset($_SESSION['form_data']['horaires_travail']) && $_SESSION['form_data']['horaires_travail'] == 'journee') ? 'selected' : ''; ?>>Journée</option>
                            <option value="soiree" <?php echo (isset($_SESSION['form_data']['horaires_travail']) && $_SESSION['form_data']['horaires_travail'] == 'soiree') ? 'selected' : ''; ?>>Soirée</option>
                            <option value="mixte" <?php echo (isset($_SESSION['form_data']['horaires_travail']) && $_SESSION['form_data']['horaires_travail'] == 'mixte') ? 'selected' : ''; ?>>Mixte jour/soir</option>
                            <option value="weekend" <?php echo (isset($_SESSION['form_data']['horaires_travail']) && $_SESSION['form_data']['horaires_travail'] == 'weekend') ? 'selected' : ''; ?>>Week-end</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="commentaires">Commentaires supplémentaires</label>
                        <textarea id="commentaires" name="commentaires" rows="3" placeholder="Spécificités, attentes particulières ..."><?php echo isset($_SESSION['form_data']['commentaires']) ? htmlspecialchars($_SESSION['form_data']['commentaires']) : ''; ?></textarea>
                    </div>

                    <div class="price-summary">
                        <div class="price-item">
                            <span>Service pizzaiolo</span>
                            <span>30€/h</span>
                        </div>
                        <div class="price-total">
                            <span>Tarif horaire</span>
                            <span>A partir de 30€/h</span>
                        </div>
                    </div>

                    <input type="hidden" name="service_type" value="pizzaiolo">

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
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Armoni Solutions. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

<script src="../../js/script.js"></script>
<script src="../../js/staff-pizzaiolo.js"></script>

</body>
</html>