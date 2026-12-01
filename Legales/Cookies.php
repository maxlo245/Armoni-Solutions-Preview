<?php
require_once __DIR__ . '/../includes/bootstrap.php';
session_start();
$currentPage = 'cookies';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Politique relative aux cookies — Armoni Solutions</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/theme.css">

    <link rel="icon" href="../favicon.ico" type="image/x-icon">

    <meta name="description" content="Politique cookies du site Armoni Solutions : un seul cookie technique, aucun traceur publicitaire.">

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

        .legal-cookie-table-wrap {
            max-width: 100%;
            overflow-x: auto;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin-top: 1.5rem;
        }

        .legal-cookie-table {
            width: 100%;
            min-width: 720px;
            table-layout: fixed;
            border-collapse: collapse;
            color: var(--text-light);
        }

        .legal-cookie-table th,
        .legal-cookie-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: top;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        .legal-cookie-table th {
            color: var(--text);
            background: rgba(255, 255, 255, 0.04);
            font-weight: 600;
        }

        .legal-cookie-table th:nth-child(1) { width: 15%; }
        .legal-cookie-table th:nth-child(2) { width: 43%; }
        .legal-cookie-table th:nth-child(3) { width: 20%; }
        .legal-cookie-table th:nth-child(4) { width: 22%; }

        .legal-cookie-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .legal-cookie-table-wrap:focus-visible {
            outline: 3px solid var(--primary);
            outline-offset: 3px;
        }

        .cookie-table-hint {
            display: none;
            margin-top: 0.75rem;
            font-size: 0.9rem;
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

            .cookie-table-hint {
                display: block;
            }
        }
    </style>


</head>
<body>

<!-- Header -->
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
            <a href="../index.php">Accueil</a>
            <a href="../Contact/contact.php">Contact</a>
            <a href="../Traiteur.php">Traiteur</a>
            <a href="../Consulting.php">Consulting</a>
            <a href="../Extra-Staff.php">Extra Staff</a>

         
        </nav>
        

    </div>
</div>

         



<br><br><br>
    <section class="legal-hero">
        <div class="container">
            <h1>Politique relative aux cookies</h1>
            <p>Ce que le site dépose sur votre appareil, pourquoi, et comment garder la maîtrise</p>
        </div>
    </section>

    <div class="legal-container">
        <div class="legal-content">

            <section class="legal-section" id="definition">
                <h2>Qu’est-ce qu’un cookie ?</h2>
                <p>Un cookie est un petit fichier texte enregistré sur votre appareil lorsque vous visitez un site. Il permet, selon son type, de faire fonctionner le site, de mémoriser une préférence ou de mesurer l’audience. Les « autres traceurs » (pixels, identifiants techniques, etc.) sont soumis aux mêmes règles.</p>
            </section>

            <section class="legal-section" id="utilises">
                <h2>Cookies utilisés sur ce site</h2>
                <p>Le site Armoni Solutions n’utilise <strong>qu’un seul cookie, strictement nécessaire</strong> à son fonctionnement :</p>
                <div class="legal-cookie-table-wrap" role="region" aria-label="Tableau des cookies utilisés" tabindex="0">
                <table class="legal-cookie-table">
                    <caption class="sr-only">Détail du cookie de session utilisé par Armoni Solutions</caption>
                    <thead><tr><th scope="col">Nom</th><th scope="col">Finalité</th><th scope="col">Durée</th><th scope="col">Consentement</th></tr></thead>
                    <tbody>
                        <tr>
                            <td><code>ARMONISESSID</code></td>
                            <td>Cookie de session. Il relie vos requêtes entre elles et permet de sécuriser les formulaires (jeton de protection contre les envois frauduleux). Il ne contient aucune donnée personnelle, seulement un identifiant aléatoire.</td>
                            <td>Durée de la session (supprimé à la fermeture du navigateur)</td>
                            <td>Non requis : cookie strictement nécessaire au service demandé</td>
                        </tr>
                    </tbody>
                </table>
                </div>
                <p class="cookie-table-hint">Sur mobile, faites défiler le tableau horizontalement pour lire toutes les colonnes.</p>
            </section>

            <section class="legal-section" id="non-utilises">
                <h2>Ce que nous n’utilisons pas</h2>
                <p>Ce site ne dépose <strong>aucun cookie publicitaire</strong>, <strong>aucun cookie de mesure d’audience</strong> et <strong>aucun traceur de réseau social</strong>. Le lien vers notre compte Instagram est un simple lien : aucun cookie Instagram n’est déposé tant que vous ne cliquez pas dessus.</p>
                <p>Comme aucun cookie soumis à consentement n’est utilisé, aucun bandeau de choix n’est affiché. Si nous ajoutions un jour un outil de mesure d’audience ou un contenu tiers déposant des cookies, nous vous demanderions votre accord <em>avant</em> tout dépôt, avec un refus aussi simple que l’acceptation, et nous mettrions cette page à jour.</p>
            </section>

            <section class="legal-section" id="tiers">
                <h2>Ressources chargées depuis un service tiers</h2>
                <p>Les pictogrammes du site (bibliothèque Font Awesome) sont chargés depuis le service <strong>cdnjs, opéré par Cloudflare</strong>. Pour délivrer ces fichiers, ce prestataire reçoit techniquement votre adresse IP et des informations de navigateur, comme pour toute requête web. Aucun cookie n’est déposé à cette occasion.</p>
            </section>

            <section class="legal-section" id="gerer">
                <h2>Gérer ou supprimer les cookies depuis votre navigateur</h2>
                <p>Vous pouvez à tout moment bloquer ou supprimer les cookies dans les réglages de votre navigateur (Chrome, Firefox, Safari, Edge…). Bloquer le cookie de session peut empêcher l’envoi des formulaires du site, car il porte leur protection de sécurité.</p>
            </section>

            <section class="legal-section" id="contact">
                <h2>Questions et droits</h2>
                <p>Pour toute question : <a href="mailto:armoni.consult@gmail.com">armoni.consult@gmail.com</a>. Pour en savoir plus sur les cookies, consultez le site de la CNIL :
                   <a href="https://www.cnil.fr/fr/cookies-et-autres-traceurs" target="_blank" rel="noopener">cnil.fr/fr/cookies-et-autres-traceurs</a>.
                   Les droits sur vos données sont détaillés dans notre <a href="Confidentialite.php">politique de confidentialité</a>.</p>
                <p><strong>Dernière mise à jour :</strong> Novembre 2026</p>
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