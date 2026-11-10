<?php
require_once __DIR__ . '/../includes/bootstrap.php';
session_start();
$currentPage = 'mentions-legales';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mentions Légales</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/theme.css">

    <link rel="icon" href="../favicon.ico" type="image/x-icon">

    <meta name="description" content="Mentions légales du site Armoni Solutions. Informations juridiques, éditeur du site.">

    <script src="../js/script.js?v=<?php echo $version; ?>"></script>

    <style>


        .legal-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .legal-hero {
            background: var(--light);
            padding: 120px 0 60px;
            text-align: center;
            border-bottom: 1px solid var(--border);
        }

        .legal-hero h1 {
            font-size: 3rem;
            font-weight: 300;
            color: var(--primary);
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: -1px;
        }

        .legal-hero p {
            font-size: 1.2rem;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
        }

        .legal-content {
            padding: 60px 0;
        }

        .legal-section {
            margin-bottom: 50px;
            padding: 40px;
            background: var(--light);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border-left: 4px solid var(--primary);
        }

        .legal-section h2 {
            font-size: 1.8rem;
            font-weight: 300;
            color: var(--primary);
            margin-bottom: 25px;
            text-transform: uppercase;
            letter-spacing: -0.5px;
        }

        .legal-section h3 {
            font-size: 1.3rem;
            font-weight: 500;
            color: var(--primary);
            margin: 30px 0 15px;
        }

        .legal-section p {
            color: var(--text-light);
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .legal-section ul {
            color: var(--text-light);
            margin: 15px 0;
            padding-left: 20px;
        }

        .legal-section li {
            margin-bottom: 8px;
            line-height: 1.6;
        }

        .contact-info {
            background: var(--noir-5);
            padding: 25px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .contact-info p {
            margin: 8px 0;
            color: var(--text);
        }

        .hosting-info {
            background: var(--noir-5);
            padding: 25px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .back-to-top {
            text-align: center;
            margin-top: 50px;
        }

        .back-to-top a {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            padding: 12px 24px;
            border: 2px solid var(--primary);
            border-radius: var(--radius);
            transition: var(--transition);
        }

        .back-to-top a:hover {
            background: var(--primary);
            color: var(--light);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .legal-hero {
                padding: 100px 0 40px;
            }

            .legal-hero h1 {
                font-size: 2.2rem;
            }

            .legal-section {
                padding: 30px 20px;
                margin-bottom: 30px;
            }

            .legal-section h2 {
                font-size: 1.5rem;
            }
        }
    </style>


</head>
<body>

<!-- Header -->
<header class="header">
    <div class="container">
        <div class="header-content">
            <a href="../index.php" class="logo" onclick="scrollToTop()">
                <img src="../images/svg/logo-armoni.svg" alt="Armoni Logo">
            </a>





            <!-- Navigation Desktop -->
  <nav class="nav desktop-nav">
    <a href="../index.php" class="nav-link" onclick="scrollToTop()">Accueil</a>
    <a href="../index.php#traiteur" class="nav-link">Traiteur</a>
    <a href="../index.php#consulting" class="nav-link">Consulting</a>
    
    <!-- Dropdown Menu Multi-level -->
    <div class="nav-dropdown">
        <button class="nav-dropdown-toggle">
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
                            <button class="dropdown-submenu-back">
                            
                            </button>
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
    
    <a href="../Contact/contact.php" class="nav-link contact-link">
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
  
    <div class="mobile-nav-content">
        <!-- Header du menu mobile -->
        <div class="mobile-nav-header">
            
        </div>
        
        <nav class="mobile-nav">
            <a href="../index.php" onclick="scrollToTop()">Accueil</a>
            <a href="../Contact/contact.php" onclick="scrollToTop()">Contact</a>
            <a href="../index.php#traiteur">Traiteur</a>
            <a href="../index.php#consulting">Consulting</a>

         
        </nav>
        

    </div>
</div>

         



<br><br><br>
    <!-- Hero Mentions Légales -->
    <section class="legal-hero">
        <div class="container">
            <h1>Mentions Légales</h1>
            <p>Informations légales et conditions d'utilisation du site Armoni Solutions</p>
        </div>
    </section>

    <!-- Contenu des Mentions Légales -->
    <div class="legal-container">
        <div class="legal-content">
            
            <!-- Éditeur du site -->
            <section class="legal-section" id="editeur">
                <h2>Éditeur du site</h2>
                <div class="contact-info">
                    <p><strong>Armoni Solutions</strong></p>
                    <p>Entrepreneur individuel</p>
                          <p>SIRET :  93430719000017</p>
                             <p>RCS : Meaux A934307190</p>
                    <p>Email : armoni.consult@gmail.com</p>
                    <p>Téléphone : 06 25 20 07 63</p>
                </div>
            </section>

            <!-- Hébergeur -->
            <section class="legal-section" id="hebergeur">
                <h2>Hébergement</h2>
                <div class="hosting-info">
                    <p><strong>OVHcloud</strong></p>
                    <p>SAS au capital de 10 174 560 €</p>
                    <p>RCS Lille Métropole 424 761 419 00045</p>
                    <p>Code APE 2620Z</p>
                    <p>N° TVA : FR 22 424 761 419</p>
                    <p>Siège social : 2 rue Kellermann - 59100 Roubaix - France</p>
                    <p>Site web : <a href="https://www.ovhcloud.com/fr/" target="_blank">www.ovhcloud.com</a></p>
                </div>
            </section>

            <!-- Propriété intellectuelle -->
            <section class="legal-section" id="propriete">
                <h2>Propriété intellectuelle</h2>
                <p>L'ensemble de ce site relève de la législation française et internationale sur le droit d'auteur et la propriété intellectuelle.</p>
                
                <h3>Contenu du site</h3>
                <p>Tous les éléments de ce site (textes, graphismes, logos, images, photographies, vidéos, etc.) sont la propriété exclusive d'Armoni Solutions, sauf mention contraire.</p>
                
                <h3>Logo et marque</h3>
                <p>Toute reproduction, distribution, modification, adaptation, retransmission ou publication, même partielle, de ces différents éléments est strictement interdite sans l'accord écrit exprès d'Armoni Solutions.</p>
                
                
            </section>

            <!-- Protection des données -->
            <section class="legal-section" id="donnees">
                <h2>Protection des données personnelles</h2>
                <p>Conformément au Règlement Général sur la Protection des Données (RGPD) et à la loi Informatique et Libertés, vous disposez des droits suivants sur vos données :</p>
                
                <ul>
                    <li>Droit d'accès à vos données personnelles</li>
                    <li>Droit de rectification des données inexactes</li>
                    <li>Droit à l'effacement de vos données</li>
                    <li>Droit à la limitation du traitement</li>
                    <li>Droit à la portabilité de vos données</li>
                    <li>Droit d'opposition au traitement</li>
                </ul>
                
                <p>Pour exercer ces droits, veuillez nous contacter à : armoni.consult@gmail.com</p>
                
                <h3>Données collectées</h3>
                <p>Nous collectons uniquement les données nécessaires à :</p>
                <ul>
                    <li>La gestion des demandes de contact</li>
                    <li>La réponse aux devis et demandes d'information</li>
                    <li>L'amélioration de nos services</li>
                </ul>
                
                <h3>Conservation des données</h3>
                <p>Les données personnelles sont conservées pour une durée maximale de 3 ans après le dernier contact.</p>
            </section>

           

            <!-- Responsabilité -->
            <section class="legal-section" id="responsabilite">
                <h2>Limitation de responsabilité</h2>
                
                <h3>Contenu du site</h3>
                <p>Armoni Solutions s'efforce d'assurer l'exactitude et la mise à jour des informations diffusées sur ce site. Cependant, nous ne pouvons garantir l'exactitude, la précision ou l'exhaustivité des informations.</p>
                
                <h3>Liens externes</h3>
                <p>Le site peut contenir des liens vers d'autres sites. Armoni Solutions n'exerce aucun contrôle sur ces sites et décline toute responsabilité concernant leur contenu.</p>
                
                <h3>Disponibilité du site</h3>
                <p>Armoni Solutions ne peut garantir un accès continu et sans interruption au site. L'accès peut être suspendu pour des raisons de maintenance technique ou de mise à jour.</p>
            </section>

            <!-- Conditions de service -->
            <section class="legal-section" id="conditions">
                <h2>Conditions de service</h2>
                
                <h3>Services proposés</h3>
                <p>Armoni Solutions propose les services suivants :</p>
                <ul>
                    <li>Service de traiteur événementiel</li>
                    <li>Consulting en restauration</li>
                    <li>Service d'extra staff</li>
                    <li>Management d'équipe</li>
                    <li>Organisation de team building</li>
                </ul>
                
                <h3>Devis et réservations</h3>
                <p>Tous les devis sont établis sur demande et personnalisés selon les besoins du client. Les réservations sont confirmées à réception d'un acompte.</p>
                
                <h3>Annulations</h3>
                <p>Les conditions d'annulation sont précisées dans chaque devis et peuvent varier selon le service concerné.</p>
            </section>

            <!-- Droit applicable -->
            <section class="legal-section" id="droit">
                <h2>Droit applicable et litiges</h2>
                <p>Les présentes mentions légales sont régies par le droit français.</p>
                <p>En cas de litige, et à défaut de solution amiable, les tribunaux français seront seuls compétents.</p>
            </section>

            <!-- Crédits -->
            <section class="legal-section" id="credits">
                <h2>Crédits</h2>
                <p><strong>Conception et développement :</strong> Armoni Solutions</p>
                <p><strong>Design :</strong> Équipe Armoni Solutions</p>
                <p><strong>Photographies :</strong> Droits réservés</p>
                <p><strong>Hébergement :</strong> OVHcloud</p>
                <p><strong>Dernière mise à jour :</strong> Novembre 2025</p>
            </section>

            <!-- Bouton retour en haut -->
            <div class="back-to-top">
                <a href="#top">
                    <span>Retour en haut</span>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 15l-6-6-6 6"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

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
                        <li><a href="#" class="active" onclick="return false;">Mentions légales</a></li>
                        <li><a href="../Legales/Confidentialite.php">Confidentialité</a></li>
                        <li><a href="../Legales/Cookies.php">Cookies</a></li>
                        <li><a href="../Legales/Charte-IA.php">Charte IA</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Armoni Solutions. Tous droits réservés.</p>
            </div>
        </div>
    </footer>


    

  </body>
</html>