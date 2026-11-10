<?php
require_once __DIR__ . '/../includes/bootstrap.php';
session_start();
$currentPage = 'confidentialite';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Politique de Confidentialité </title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/theme.css">
    <link rel="icon" href="../favicon.ico" type="image/x-icon">

    <script src="../js/script.js?v=<?php echo $version; ?>"></script>

    <style>
        .confidentialite-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .confidentialite-hero {
            background: var(--light);
            padding: 120px 0 60px;
            text-align: center;
            border-bottom: 1px solid var(--border);
        }

        .confidentialite-hero h1 {
            font-size: 3rem;
            font-weight: 300;
            color: var(--primary);
            margin-bottom: 1rem;
            text-transform: uppercase;
            letter-spacing: -1px;
        }

        .confidentialite-hero p {
            font-size: 1.2rem;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
        }

        .confidentialite-content {
            padding: 60px 0;
        }

        .confidentialite-section {
            margin-bottom: 50px;
            padding: 40px;
            background: var(--light);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border-left: 4px solid var(--primary);
        }

        .confidentialite-section h2 {
            font-size: 1.8rem;
            font-weight: 300;
            color: var(--primary);
            margin-bottom: 25px;
            text-transform: uppercase;
            letter-spacing: -0.5px;
        }

        .confidentialite-section h3 {
            font-size: 1.3rem;
            font-weight: 500;
            color: var(--primary);
            margin: 30px 0 15px;
        }

        .confidentialite-section p {
            color: var(--text-light);
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .confidentialite-section ul {
            color: var(--text-light);
            margin: 15px 0;
            padding-left: 20px;
        }

        .confidentialite-section li {
            margin-bottom: 8px;
            line-height: 1.6;
        }

        .data-info-box {
            background: var(--noir-5);
            padding: 25px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .data-info-box p {
            margin: 8px 0;
            color: var(--text);
        }

        .rights-box {
            background: var(--noir-5);
            padding: 25px;
            border-radius: 8px;
            margin: 20px 0;
            border-left: 4px solid var(--secondary);
        }

        .contact-dpo {
            background: var(--noir-40);
            padding: 30px;
            border-radius: 8px;
            margin: 30px 0;
            text-align: center;
        }

        .contact-dpo h3 {
            color: var(--light);
            margin-bottom: 15px;
        }

        .contact-dpo p {
            color: var(--light);
            font-size: 1.1rem;
        }

        .table-container {
            overflow-x: auto;
            margin: 20px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        th {
            background: var(--noir-5);
            color: var(--primary);
            font-weight: 500;
        }

        tr:hover {
            background: var(--noir-5);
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

        .update-date {
            text-align: center;
            color: var(--text-light);
            font-style: italic;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--border);
        }

        @media (max-width: 768px) {
            .confidentialite-hero {
                padding: 100px 0 40px;
            }

            .confidentialite-hero h1 {
                font-size: 2.2rem;
            }

            .confidentialite-section {
                padding: 30px 20px;
                margin-bottom: 30px;
            }

            .confidentialite-section h2 {
                font-size: 1.5rem;
            }

            th, td {
                padding: 8px 10px;
                font-size: 0.9rem;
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




    <!-- Hero Politique de Confidentialité -->
    <section class="confidentialite-hero">
        <div class="container">
            <h1>Politique de Confidentialité</h1>
            <p>Protection de vos données personnelles et respect de votre vie privée</p>
        </div>
    </section>

    <!-- Contenu de la Politique de Confidentialité -->
    <div class="confidentialite-container">
        <div class="confidentialite-content">
            
            <!-- Introduction -->
            <section class="confidentialite-section" id="introduction">
                <h2>Introduction</h2>
                <p>Armoni Solutions (ci-après dénommé "nous", "notre", "nos") s'engage à protéger et à respecter votre vie privée. Cette politique de confidentialité explique comment nous collectons, utilisons, partageons et protégeons vos informations personnelles lorsque vous visitez notre site web ou utilisez nos services.</p>
                <p>En utilisant notre site web, vous acceptez les pratiques décrites dans cette politique de confidentialité.</p>
            </section>

            <!-- Données collectées -->
            <section class="confidentialite-section" id="donnees-collectees">
                <h2>Données personnelles que nous collectons</h2>
                
                <div class="data-info-box">
                    <h3>Informations que vous nous fournissez directement :</h3>
                    <ul>
                        <li><strong>Identité :</strong> Nom, prénom,</li>
                        <li><strong>Coordonnées :</strong> Adresse email, numéro de téléphone, adresse postale</li>
                        <li><strong>Informations professionnelles :</strong> Nom de l'entreprise, fonction</li>
                        <li><strong>Contenu des communications :</strong> Messages échangés via le formulaire de contact</li>
                        <li><strong>Informations relatives aux événements :</strong> Dates, nombre de participants, type d'événement, préférences alimentaires</li>
                    </ul>
                </div>

                <div class="data-info-box">
                    <h3>Informations collectées automatiquement :</h3>
                    <ul>
                        <li><strong>Données techniques :</strong>type de navigateur, système d'exploitation</li>
                        <li><strong>Données de navigation :</strong> Pages visitées, durée de visite, liens cliqués</li>
                    </ul>
                </div>

                <h3>Tableau récapitulatif des données collectées</h3>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Catégorie de données</th>
                                <th>Finalité du traitement</th>
                                <th>Base légale</th>
                                <th>Durée de conservation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Coordonnées clients</td>
                                <td>Gestion des devis et réservations</td>
                                <td>Exécution du contrat</td>
                                <td>3 ans après dernier contact</td>
                            </tr>
                            <tr>
                                <td>Données événementielles</td>
                                <td>Préparation et organisation des services</td>
                                <td>Exécution du contrat</td>
                                <td>3 ans après l'événement</td>
                            </tr>
                            <tr>
                                <td>Données de contact</td>
                                <td>Réponse aux demandes d'information</td>
                                <td>Intérêt légitime</td>
                                <td>1 an après dernier contact</td>
                            </tr>
                            <tr>
                                <td>Données de navigation</td>
                                <td>Amélioration du site web</td>
                                <td>Consentement</td>
                                <td>13 mois maximum</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- Utilisation des données -->
            <section class="confidentialite-section" id="utilisation">
                <h2>Utilisation de vos données personnelles</h2>
                
                <p>Nous utilisons vos données personnelles pour les finalités suivantes :</p>
                
                <div class="data-info-box">
                    <h3>Finalités principales :</h3>
                    <ul>
                        <li><strong>Gestion des services :</strong> Traitement des demandes de devis, réservations, organisation des événements</li>
                        <li><strong>Communication :</strong> Réponse à vos demandes d'information, envoi de confirmations</li>
                        <li><strong>Facturation :</strong> Établissement des factures, gestion des paiements</li>
                        <li><strong>Service client :</strong> Support, gestion des réclamations</li>
                    </ul>
                </div>

                <div class="data-info-box">
                    <h3>Finalités secondaires :</h3>
                    <ul>
                        <li><strong>Amélioration du site :</strong> Analyse statistique, optimisation de l'expérience utilisateur</li>
                        <li><strong>Sécurité :</strong> Prévention de la fraude, protection de nos systèmes</li>
                        <li><strong>Marketing :</strong> Envoi d'informations sur nos services (avec votre consentement)</li>
                    </ul>
                </div>

                <h3>Base légale du traitement</h3>
                <p>Le traitement de vos données repose sur :</p>
                <ul>
                    <li><strong>L'exécution d'un contrat :</strong> Pour la fourniture de nos services</li>
                    <li><strong>Votre consentement :</strong> Pour les communications marketing et les cookies</li>
                    <li><strong>L'intérêt légitime :</strong> Pour la sécurité du site et l'amélioration de nos services</li>
                    <li><strong>L'obligation légale :</strong> Pour la conservation des données comptables</li>
                </ul>
            </section>

            <!-- Partage des données -->
            <section class="confidentialite-section" id="partage">
                <h2>Partage de vos données personnelles</h2>
                
                <p>Nous ne vendons, n'échangeons ni ne louons vos données personnelles à des tiers. Cependant, nous pouvons les partager avec :</p>
                
                <div class="data-info-box">
                    <h3>Prestataires de services :</h3>
                    <ul>
                        <li><strong>Hébergeur web :</strong> OVHcloud pour l'hébergement du site</li>
                        <li><strong>Fournisseurs techniques :</strong> Pour la maintenance et le support technique</li>
                        <li><strong>Prestataires événementiels :</strong> Sous-traitants pour l'organisation des événements</li>
                        <li><strong>Service de paiement :</strong> Pour le traitement des transactions</li>
                    </ul>
                </div>

                <div class="data-info-box">
                    <h3>Autorités légales :</h3>
                    <p>Nous pouvons être amenés à divulguer vos informations si la loi l'exige ou en réponse à des demandes légales des autorités compétentes.</p>
                </div>

                <h3>Transferts internationaux</h3>
                <p>Vos données sont hébergées en France et ne font pas l'objet de transferts internationaux en dehors de l'Union Européenne.</p>
            </section>

          

            <!-- Sécurité -->
            <section class="confidentialite-section" id="securite">
                <h2>Sécurité des données</h2>
                
                <p>Nous mettons en œuvre des mesures techniques et organisationnelles appropriées pour protéger vos données personnelles contre tout accès non autorisé, modification, divulgation ou destruction.</p>
                
                <div class="data-info-box">
                    <h3>Mesures de sécurité mises en place :</h3>
                    <ul>
                        <li><strong>Chiffrement :</strong> Utilisation du protocole HTTPS pour toutes les transmissions</li>
                        <li><strong>Authentification :</strong> Accès sécurisé aux systèmes de gestion</li>
                        <li><strong>Sauvegardes :</strong> Sauvegardes régulières des données</li>
                        <li><strong>Formation :</strong> Sensibilisation du personnel à la protection des données</li>
                        <li><strong>Audits :</strong> Vérifications régulières de sécurité</li>
                    </ul>
                </div>

                <h3>Durée de conservation</h3>
                <p>Nous conservons vos données personnelles uniquement aussi longtemps que nécessaire pour les finalités pour lesquelles elles ont été collectées :</p>
                <ul>
                    <li>Données clients : 3 ans après le dernier contact</li>
                    <li>Données comptables : 10 ans (obligation légale)</li>
                    <li>Données de contact prospects : 1 an après la collecte</li>
                    <li>Cookies : Maximum 13 mois</li>
                </ul>
            </section>

            <!-- Vos droits -->
            <section class="confidentialite-section" id="droits">
                <h2>Vos droits concernant vos données</h2>
                
                <div class="rights-box">
                    <h3>En vertu du RGPD, vous disposez des droits suivants :</h3>
                    <ul>
                        <li><strong>Droit d'accès :</strong> Obtenir la confirmation que vos données sont traitées et accéder à ces données</li>
                        <li><strong>Droit de rectification :</strong> Faire corriger des données inexactes ou incomplètes</li>
                        <li><strong>Droit à l'effacement :</strong> Faire supprimer vos données ("droit à l'oubli")</li>
                        <li><strong>Droit à la limitation :</strong> Limiter le traitement de vos données dans certains cas</li>
                        <li><strong>Droit à la portabilité :</strong> Recevoir vos données dans un format structuré et les transmettre à un autre responsable</li>
                        <li><strong>Droit d'opposition :</strong> Vous opposer au traitement de vos données pour des motifs légitimes</li>
                        <li><strong>Droit de retirer votre consentement :</strong> À tout moment pour les traitements basés sur le consentement</li>
                    </ul>
                </div>

                <div class="contact-dpo">
                    <h3>Exercer vos droits</h3>
                    <p>Pour exercer vos droits, contactez-nous à : <strong>armoni.consult@gmail.com</strong></p>
                    <p>Nous nous engageons à répondre dans un délai maximum de 30 jours.</p>
                </div>

                <h3>Droit de plainte</h3>
                <p>Si vous estimez que vos droits ne sont pas respectés, vous avez le droit de déposer une plainte auprès de la <strong>CNIL (Commission Nationale de l'Informatique et des Libertés)</strong> :</p>
                <div class="data-info-box">
                    <p><strong>CNIL</strong><br>
                    3 Place de Fontenoy<br>
                    TSA 80715 - 75334 PARIS CEDEX 07<br>
                    Tél : 01 53 73 22 22<br>
                    Site web : <a href="https://www.cnil.fr" target="_blank">www.cnil.fr</a></p>
                </div>
            </section>

            <!-- Modifications -->
            <section class="confidentialite-section" id="modifications">
                <h2>Modifications de la politique de confidentialité</h2>
                <p>Nous nous réservons le droit de modifier cette politique de confidentialité à tout moment. Les modifications entreront en vigueur dès leur publication sur notre site web.</p>
                <p>Nous vous encourageons à consulter régulièrement cette page pour prendre connaissance des éventuelles mises à jour.</p>
                
                <div class="update-date">
                    <p><strong>Dernière mise à jour :</strong> Décembre 2025</p>
                </div>
            </section>

            <!-- Contact -->
            <section class="confidentialite-section" id="contact">
                <h2>Nous contacter</h2>
                <p>Pour toute question concernant cette politique de confidentialité ou la protection de vos données personnelles, vous pouvez nous contacter :</p>
                
                <div class="data-info-box">
                    <h3>Armoni Solutions</h3>
                    <p><strong>Email :</strong> armoni.consult@gmail.com</p>
                    <p><strong>Téléphone :</strong> 06 25 20 07 63</p>
                    <p><strong>Adresse :</strong> AutoEntrepreneur</p>
                </div>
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
                        <li><a href="../index.php#traiteur">Traiteur</a></li>
                        <li><a href="../index.php#consulting">Consulting</a></li>
                        <li><a href="../index.php#staff">Extra Staff</a></li>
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
                        <li><a href="mentions-legales.php">Mentions légales</a></li>
                        <li><a href="../Legales/Confidentialite.php">Confidentialité</a></li>
                        <li><a href="../Legales/Cookies.php">Cookies</a></li>
                        <li><a href="../Legales/Charte-IA.php">Charte IA</a></li>
                        <li><a href="#" class="active" onclick="return false;">Confidentialité</a></li>
            
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Armoni Solutions. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    
    <script>
        // Script pour le retour en haut
        document.addEventListener('DOMContentLoaded', function() {
            const backToTopLink = document.querySelector('.back-to-top a');
            
            backToTopLink.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Afficher/masquer le bouton en fonction du scroll
            window.addEventListener('scroll', function() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                const backToTop = document.querySelector('.back-to-top');
                
                if (scrollTop > 300) {
                    backToTop.style.opacity = '1';
                    backToTop.style.visibility = 'visible';
                } else {
                    backToTop.style.opacity = '0';
                    backToTop.style.visibility = 'hidden';
                }
            });

            // Initialiser l'état du bouton
            const backToTop = document.querySelector('.back-to-top');
            backToTop.style.opacity = '0';
            backToTop.style.visibility = 'hidden';
            backToTop.style.transition = 'opacity 0.3s ease, visibility 0.3s ease';
        });
    </script>




</body>
</html>