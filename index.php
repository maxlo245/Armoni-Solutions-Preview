<?php
require_once __DIR__ . '/includes/bootstrap.php';
$version = '1.1.0';
$pageConfigs = [
    'presentation' => [
        'title' => 'Armoni Solutions',
        'heading' => "L'exigence au service de vos événements",
        'description' => 'Traiteur, consulting et staffing pour vos besoins',
        'canonical' => 'https://www.armoni-solutions.fr/'
    ],
    'traiteur' => [
        'title' => 'Traiteur événementiel — Armoni Solutions',
        'heading' => 'Traiteur événementiel',
        'description' => 'Une cuisine faite maison et sur mesure pour vos événements.',
        'canonical' => 'https://www.armoni-solutions.fr/Traiteur.php'
    ],
    'consulting' => [
        'title' => 'Consulting — Armoni Solutions',
        'heading' => 'Consulting en restauration',
        'description' => 'Conseil, recrutement et accompagnement pour les établissements de restauration.',
        'canonical' => 'https://www.armoni-solutions.fr/Consulting.php'
    ],
    'staff' => [
        'title' => 'Extra Staff — Armoni Solutions',
        'heading' => 'Extra Staff',
        'description' => 'Du personnel qualifié pour renforcer vos équipes en salle et en cuisine.',
        'canonical' => 'https://www.armoni-solutions.fr/Extra-Staff.php'
    ],
    'staff-salle' => [
        'title' => 'Extra Staff en salle — Armoni Solutions',
        'heading' => 'Extra Staff en salle',
        'description' => 'Renforcez votre équipe avec du personnel de salle et des managers expérimentés.',
        'canonical' => 'https://www.armoni-solutions.fr/Extra-Staff-Salle.php'
    ],
    'staff-cuisine' => [
        'title' => 'Extra Staff en cuisine — Armoni Solutions',
        'heading' => 'Extra Staff en cuisine',
        'description' => 'Renforcez votre brigade avec des professionnels de cuisine qualifiés.',
        'canonical' => 'https://www.armoni-solutions.fr/Extra-Staff-Cuisine.php'
    ]
];
$currentPage = $currentPage ?? 'presentation';
if (!isset($pageConfigs[$currentPage])) {
    $currentPage = 'presentation';
}
$pageConfig = $pageConfigs[$currentPage];
$servicePages = [
    'traiteur' => 'Traiteur.php',
    'consulting' => 'Consulting.php',
    'staff' => 'Extra-Staff.php'
];
$services = [
    [
        'id' => 'traiteur',
        'icon' => '',
        'title' => 'Traiteur Événementiel',
        'description' => 'Cuisine fait maison et sur mesure . Armoni crée des expériences culinaires  adaptées a vos événements.',
        'features' => [
            [
                'title' => 'Prestations',
                'type' => 'text',
                'content' => 'Armoni propose une gamme complète de services traiteur ( cocktails, buffets, service a l"assiette, plateaux-repas ...) personnalisable selon vos besoins pour les  professionnels et les particuliers.'
            ],
            [
                'title' => 'Carte',
                'type' => 'pdf',
                'content' => 'Carte Traiteur 2026-2027',
                'file' => 'images/pdf/Carte-Traiteur-2026-2027.pdf'
            ],
[
    'title' => 'Photos',
    'type' => 'gallery',
    'content' => 'Découvrez nos réalisations',
    'images' => [
        'images/Photos/01.jpg',
        'images/Photos/02.JPG',
        'images/Photos/03.JPG',
        'images/Photos/04.JPG',
        'images/Photos/05.JPG',
        'images/Photos/06.jpg',
        'images/Photos/07.jpg',
        'images/Photos/08.jpg',
        'images/Photos/09.jpg',
        'images/Photos/10.jpg',
        'images/Photos/11.jpg',
        'images/Photos/12.jpg',
        'images/Photos/13.jpg',
        'images/Photos/14.jpg',
        'images/Photos/15.jpg',
    ]


            ]
        ],
        'illustration' => ''
    ],
    [
        'id' => 'consulting',
        'icon' => '',
        'title' => 'Consulting',
        'introduction' => 'Armoni propose une gamme de services en soutien et support aux établissements de restauration.',
        'description' => '<strong>Qui renonce à devenir meilleur cesse d\'être bon</strong>',
        'features' => ['Aide au recrutement','Formation','Team Building', 'Stratégie', 'Optimisation', ],
        'illustration' => 'images/Illustrations/4e651b07b1b704b83cd197b898703f24.png',
        'illustration2' => 'images/Illustrations/5103BQ89WBL._AC_UF1000,1000_QL80_.jpg'
    ],
    [
        'id' => 'staff',
        'icon' => '',
        'title' => 'Extra Staff',
        'description' => 'Mise à disposition de personnel qualifié pour renforcer vos équipes.',
        'features' => ['Salle', 'Cuisine'],
        'illustration' => ''
    ]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageConfig['title'], ENT_QUOTES, 'UTF-8'); ?></title>



<!-- SEO Meta Tags -->
<meta name="description" content="<?php echo htmlspecialchars($pageConfig['description'], ENT_QUOTES, 'UTF-8'); ?>">
<meta name="keywords" content="traiteur, événementiel, consulting, staff, restauration, cuisine, salle, management, pizzaiolo, production, armoni solutions, événement, buffet">

<!-- Canonical URL -->
<link rel="canonical" href="<?php echo htmlspecialchars($pageConfig['canonical'], ENT_QUOTES, 'UTF-8'); ?>">

<!-- Google Site Verification -->
<meta name="google-site-verification" content="XUsnrc7H7UA5NuIoGTb__aPGNMEjXGXd6c3vy6HbKzI" />

<!-- Favicon & Manifest -->
<link rel="icon" href="favicon.ico" sizes="any">
<link rel="icon" href="images/favicon/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="images/favicon/web-app-manifest-192x192.png">
<link rel="manifest" href="site.webmanifest">

<!-- Thème couleur pour les navigateurs mobiles -->
<meta name="theme-color" content="#000000">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="apple-mobile-web-app-title" content="Armoni Solutions">

<meta property="og:title" content="<?php echo htmlspecialchars($pageConfig['title'], ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:description" content="<?php echo htmlspecialchars($pageConfig['description'], ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo htmlspecialchars($pageConfig['canonical'], ENT_QUOTES, 'UTF-8'); ?>">
<meta property="og:site_name" content="Armoni Solutions">
<meta property="og:locale" content="fr_FR">

<!-- Twitter Cards -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Armoni Solutions">
<meta name="twitter:description" content="Services de traiteur événementiel, consulting restauration, staff qualifié pour vos événements.">
<meta name="twitter:site" content="@ArmoniSolutions">
<meta name="twitter:creator" content="@ArmoniSolutions">

<!-- Autres ressources -->
<link rel="stylesheet" href="css/style.css?v=<?php echo $version; ?>">
<link rel="stylesheet" href="css/theme.css?v=<?php echo $version; ?>">
<script src="js/script.js?v=<?php echo $version; ?>"></script>

</head>
<body class="dark-theme">

<!-- Header -->
<header class="header">
    <div class="container">
        <div class="header-content">
            <a href="index.php" class="logo">
                <img src="images/svg/logo-armoni-carre.svg" alt="Armoni Solutions">
            </a>

            <!-- Navigation Desktop -->
            <nav class="nav desktop-nav">
                <a href="index.php" class="nav-link<?php echo $currentPage === 'presentation' ? ' active' : ''; ?>"<?php echo $currentPage === 'presentation' ? ' aria-current="page"' : ''; ?>>Accueil</a>
                <a href="Traiteur.php" class="nav-link<?php echo $currentPage === 'traiteur' ? ' active' : ''; ?>"<?php echo $currentPage === 'traiteur' ? ' aria-current="page"' : ''; ?>>Traiteur</a>
                <a href="Consulting.php" class="nav-link<?php echo $currentPage === 'consulting' ? ' active' : ''; ?>"<?php echo $currentPage === 'consulting' ? ' aria-current="page"' : ''; ?>>Consulting</a>
                
                <!-- Dropdown Menu Multi-level -->
                <div class="nav-dropdown">
                    <a href="Extra-Staff.php" class="nav-dropdown-toggle<?php echo in_array($currentPage, ['staff', 'staff-salle', 'staff-cuisine'], true) ? ' active' : ''; ?>"<?php echo in_array($currentPage, ['staff', 'staff-salle', 'staff-cuisine'], true) ? ' aria-current="page"' : ''; ?>>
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
                                        <a href="Formulaire/Salles/staff-management.php" class="dropdown-submenu-item" data-category="management">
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
                                        
                                        <a href="Formulaire/Salles/staff-service.php" class="dropdown-submenu-item" data-category="service">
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
                                        <a href="Formulaire/cuisine/staff-Pizzaiolo.php" class="dropdown-submenu-item" data-category="pizzaiolo">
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
                                        
                                        <a href="Formulaire/cuisine/staff-Production.php" class="dropdown-submenu-item" data-category="production">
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
                
                <a href="Compte/index.php" class="nav-link">Mon compte</a>
                <a href="Contact/contact.php" class="nav-link contact-link">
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
        <div class="mobile-nav-header"></div>
        
        <nav class="mobile-nav">
            <a href="index.php"<?php echo $currentPage === 'presentation' ? ' class="active" aria-current="page"' : ''; ?>>Accueil</a>
            <a href="Contact/contact.php">Contact</a>
            <a href="Traiteur.php"<?php echo $currentPage === 'traiteur' ? ' class="active" aria-current="page"' : ''; ?>>Traiteur</a>
            <a href="Consulting.php"<?php echo $currentPage === 'consulting' ? ' class="active" aria-current="page"' : ''; ?>>Consulting</a>
            <a href="Extra-Staff.php"<?php echo in_array($currentPage, ['staff', 'staff-salle', 'staff-cuisine'], true) ? ' class="active" aria-current="page"' : ''; ?>>Extra Staff</a>
            <a href="Compte/index.php">Mon compte</a>
        </nav>
    </div>
</div>

<br><br><br>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <h1><?php echo htmlspecialchars($pageConfig['heading'], ENT_QUOTES, 'UTF-8'); ?></h1>
                <p><?php echo htmlspecialchars($pageConfig['description'], ENT_QUOTES, 'UTF-8'); ?></p>
            </div>
            
            <!-- Instagram -->
            <div class="hero-instagram">
                <a href="https://www.instagram.com/_armoni.s_" target="_blank" class="instagram-link">
                    <span>Instagram</span>
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-10.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" fill="currentColor"/>
                    </svg>
                </a>
            </div>
        </div>
        
        <!-- Logo à droite -->
        <div class="hero-visual">
            <div class="logo-armoni-hero">
                <img src="images/svg/logo-armoni.svg" alt="Armoni Solutions">
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<main class="main-content">
    <div class="container">
        <div class="content-layout">
            <div class="services-content">
                <!-- Présentation -->
                <section id="presentation" class="service-section" <?php echo $currentPage === 'presentation' ? '' : 'hidden'; ?>>
                    <div class="service-header">
                        <div class="service-title-group">
                            <span class="service-icon"></span>
                            <h2>Présentation</h2>
                        </div>
                    </div>
                    
                    <div class="presentation-content">
                        <p class="service-description">
                            Armoni solutions est une entreprise spécialisée dans le conseil, l'analyse et le développement d'activité auprès des professionnels de l'événementiel et de la restauration.
                        </p>
                        
                        <div class="text-block">
                            <p>Véritable soutien aux entreprises naissantes, stagnantes ou tout simplement dans le désir de se développer, Armoni propose des solutions sur mesures grâce à des analyses expertes fondées sur des années de pratique.</p>
                            <p>Recrutement, formation, management, structuration, marketing, direction artistique, communication… Nombreux sont les points pouvant créer des situations bloquantes diminuant la rentabilité d'une affaire.</p>
                            <p>Pouvoir les débloquer efficacement est la mission que nous nous fixons. Identifier les problématiques, est plus utile encore si on a la capacité de les traiter…</p>
                            <p>Pour s'en donner les moyens Armoni solutions s'appuie donc sur un important réseau professionnel dû à de nombreuses années de terrain.</p>
                            <p>Une clientèle à reconquérir ? Une activité à lancer ou relancer ? Une équipe à constituer, à former ? Une ouverture à organiser, un projet à développer ?</p>
                            <p>Notre réseau est constitué de professionnels évalués par nos soins. En plus d'une expertise et d'un accompagnement, vous aurez donc aussi la possibilité d'accéder à du personnel compétent et efficace, selon vos besoins.</p>
                            <p>La formation et le team building sont le prolongement de notre activité. Transmettre des valeurs tout en faisant monter en compétences. Guider vers la pleine maitrise de ses capacités.</p>
                            <p>Trouver et faire éclore les nouveaux talents. Produire du savoir-faire, du savoir-être mais aussi du savoir vendre.</p>
                            <p class="highlight-text">Au plaisir de vous compter parmi nos clients, partenaires ou collaborateurs.</p>
                        </div>
                    </div>
                </section>

                <!-- Section Traiteur améliorée -->
                <section id="traiteur" class="service-section" <?php echo $currentPage === 'traiteur' ? '' : 'hidden'; ?>>
                    <div class="service-header">
                        <div class="service-title-group">
                            <span class="service-icon"></span>
                            <h2><?php echo htmlspecialchars($services[0]['title']); ?></h2>
                        </div>
                    </div>
                    
                    <p class="service-description"><?php echo $services[0]['description']; ?></p>
                    
                    <div class="traiteur-features">
                        <?php foreach ($services[0]['features'] as $feature): ?>
                        <div class="traiteur-feature-item" data-type="<?php echo $feature['type']; ?>">
                            <div class="traiteur-feature-header">
                                <div class="traiteur-feature-title-wrapper">
                                    <span class="traiteur-feature-dot"></span>
                                    <h3 class="traiteur-feature-title"><?php echo htmlspecialchars($feature['title']); ?></h3>
                                </div>
                                <?php if ($feature['type'] === 'pdf' || $feature['type'] === 'gallery'): ?>
                                <span class="traiteur-feature-arrow"></span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="traiteur-feature-content">
                                <?php if ($feature['type'] === 'text'): ?>
                                    <div class="feature-text-content">
                                        <p><?php echo $feature['content']; ?></p>
                                    </div>
                                <?php elseif ($feature['type'] === 'pdf'): ?>
                                    <div class="pdf-card" data-pdf="<?php echo $feature['file']; ?>">
                                        <div class="pdf-card-inner">
                                            <div class="pdf-card-header">
                                                <div class="pdf-card-icon">
                                                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none">
                                                        <path d="M14 2H6C4.9 2 4 2.9 4 4V20C4 21.1 4.9 22 6 22H18C19.1 22 20 21.1 20 20V8L14 2Z" fill="#000"/>
                                                        <path d="M14 2V8H20" fill="#333"/>
                                                    </svg>
                                                </div>
                                                <div class="pdf-card-info">
                                                    <h4 class="pdf-card-title"><?php echo htmlspecialchars($feature['content']); ?></h4>
                                                    <p class="pdf-card-subtitle">PDF • Téléchargeable</p>
                                                </div>
                                            </div>
                                            <div class="pdf-card-preview">
                                                <div class="pdf-preview-sheet">
                                                    <span class="pdf-preview-placeholder" aria-hidden="true">Carte<br>Traiteur</span>
                                                </div>
                                            </div>
                                            <div class="pdf-card-action">
                                                <span class="card-action-btn">Consulter la carte</span>
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                                    <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z" fill="currentColor"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                <?php elseif ($feature['type'] === 'gallery'): ?>
                                    <div class="gallery-card" data-gallery='<?php echo htmlspecialchars(json_encode($feature['images'])); ?>'>
                                        <div class="gallery-card-inner">
                                            <div class="gallery-card-image-container">
                                                <img class="gallery-card-single-image"
                                                     src="<?php echo htmlspecialchars($feature['images'][0], ENT_QUOTES, 'UTF-8'); ?>"
                                                     alt="Réalisation Armoni Solutions — traiteur événementiel"
                                                     loading="lazy">
                                            </div>
                                            <div class="gallery-card-info">
                                                <h4 class="gallery-card-title"><?php echo htmlspecialchars($feature['content']); ?></h4>
                                                <p class="gallery-card-subtitle"><?php echo count($feature['images']); ?> photos</p>
                                            </div>
                                            <div class="gallery-card-action">
                                                <span class="card-action-btn">Consulter les photos</span>
                                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                                    <path d="M8.59 16.59L13.17 12 8.59 7.41 10 6l6 6-6 6-1.41-1.41z" fill="currentColor"/>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- Section Consulting améliorée avec deux images -->
                <section id="consulting" class="service-section consulting-section" <?php echo $currentPage === 'consulting' ? '' : 'hidden'; ?>>
                    <div class="service-header consulting-header">
                        <div class="service-title-group">
                            <span class="service-icon"></span>
                            <h2><?php echo htmlspecialchars($services[1]['title']); ?></h2>
                        </div>
                        
                        </div>

                    <div class="consulting-visuals">
                        <?php if (!empty($services[1]['illustration'])): ?>
                        <figure class="consulting-figure">
                            <img src="<?php echo $services[1]['illustration']; ?>"
                                 alt="Service et réception — consulting Armoni Solutions"
                                 class="consulting-img"
                                 loading="lazy">
                        </figure>
                        <?php endif; ?>

                        <?php if (!empty($services[1]['illustration2'])): ?>
                        <figure class="consulting-figure">
                            <img src="<?php echo $services[1]['illustration2']; ?>"
                                 alt="Standards de service et accueil — consulting Armoni Solutions"
                                 class="consulting-img"
                                 loading="lazy">
                        </figure>
                        <?php endif; ?>
                    </div>

                    <!-- Introduction AVANT la citation -->
                    <div class="consulting-introduction">
                        <p><?php echo htmlspecialchars($services[1]['introduction']); ?></p>
                    </div>
                    
                    <!-- Citation -->
                    <div class="consulting-quote">
                        <p class="service-description consulting-description"><?php echo $services[1]['description']; ?></p>
                    </div>
                    
                    <!-- Services -->
                    <div class="service-features consulting-features">
                        <?php foreach ($services[1]['features'] as $feature): ?>
                        <div class="feature-item">
                            <span class="feature-dot"></span>
                            <span class="feature-text"><?php echo htmlspecialchars($feature); ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </section>
<!-- Section Extra Staff -->
<section id="staff" class="service-section"
    <?php echo in_array($currentPage, ['staff', 'staff-salle', 'staff-cuisine'], true) ? '' : 'hidden'; ?>>

    <div class="service-header">
        <div class="service-title-group">

            <!-- Titre -->
            <div class="title-text">
                <span class="service-icon">
                    <?php echo $services[2]['icon']; ?>
                </span>
                <h2><?php echo htmlspecialchars($services[2]['title']); ?></h2>
            </div>

            <!-- Illustrations Extra Staff -->
            <div class="staff-illustrations">

                <!-- Équipe - Thème clair -->
                <img
                    src="images/Illustrations/64-646995_winners-chapel-hospitality-unit-hd-png-download.png"
                    alt="Équipe Armoni Solutions"
                    class="staff-image staff-team staff-light"
                >

                <!-- Équipe - Thème sombre -->
                <img
                    src="images/Illustrations/white_winners.png"
                    alt="Équipe Armoni Solutions"
                    class="staff-image staff-team staff-dark"
                >

                <!-- Engrenages - Thème clair -->
                <img
                    src="images/Illustrations/transparent-business-process-computer-icons-consultant-industry-black.png"
                    alt="Organisation Extra Staff"
                    class="staff-image staff-gears staff-light"
                >

                <!-- Engrenages - Thème sombre -->
                <img
                    src="images/Illustrations/png-transparent-business-process-computer-icons-consultant-industry-business-service-people-black-thumbnail.png"
                    alt="Organisation Extra Staff"
                    class="staff-image staff-gears staff-dark"
                >

            </div>

        </div>
    </div>

    <!-- Description -->
    <p class="service-description">
        <?php echo $services[2]['description']; ?>
    </p>


    <div class="service-features">
        <?php foreach ($services[2]['features'] as $feature): ?>
            <div class="feature-item">
                <span class="feature-dot"></span>

                <?php if ($feature === 'Salle'): ?>
                    <a href="Extra-Staff-Salle.php" class="feature-link"><?php echo htmlspecialchars($feature); ?></a>
                <?php elseif ($feature === 'Cuisine'): ?>
                    <a href="Extra-Staff-Cuisine.php" class="feature-link"><?php echo htmlspecialchars($feature); ?></a>
                <?php else: ?>
                    <span class="feature-text"><?php echo htmlspecialchars($feature); ?></span>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>


                <!-- Section SALLE avec image de fond -->
                <div id="staff-salle" class="tarif-section salle-section" <?php echo $currentPage === 'staff-salle' ? '' : 'hidden'; ?>>
                    <div class="section-bg-image salle-bg-image"></div>
                    
                    <div class="tarif-section-content">
                        <div class="tarif-section-header">
                            <h3 class="tarif-section-title">Salle Extra Staff</h3>
                        </div>
                        <div class="tarif-items">
                            <button class="tarif-item-btn" onclick="window.location.href='Formulaire/Salles/staff-service.php'">
                                <div class="tarif-service-info">
                                    <span class="tarif-service">Service</span>
                                    <span class="tarif-desc">Personnel en salle</span>
                                </div>
                                <div class="tarif-price-btn">
                                    <span class="tarif-prix">à partir de 25€/h</span>
                                    <span class="btn-arrow">→</span>
                                </div>
                            </button>

                            <button class="tarif-item-btn" onclick="window.location.href='Formulaire/Salles/staff-management.php'">
                                <div class="tarif-service-info">
                                    <span class="tarif-service">Management</span>
                                    <span class="tarif-desc">Encadrement d'équipe</span>
                                </div>
                                <div class="tarif-price-btn">
                                    <span class="tarif-prix">à partir de 35€/h</span>
                                    <span class="btn-arrow">→</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Section CUISINE avec image de fond intégrée -->
                <div id="staff-cuisine" class="tarif-section cuisine-section" <?php echo $currentPage === 'staff-cuisine' ? '' : 'hidden'; ?>>
                    <div class="section-bg-image"></div>
                    
                    <div class="tarif-section-content">
                        <div class="tarif-section-header">
                            <h3 class="tarif-section-title">Cuisine</h3>
                        </div>
                        <div class="tarif-items">
                            <button class="tarif-item-btn" onclick="window.location.href='Formulaire/cuisine/staff-Pizzaiolo.php'">
                                <div class="tarif-service-info">
                                    <span class="tarif-service">Pizzaiolo</span>
                                    <span class="tarif-desc">Spécialiste pizza</span>
                                </div>
                                <div class="tarif-price-btn">
                                    <span class="tarif-prix">à partir de 30€/h</span>
                                    <span class="btn-arrow">→</span>
                                </div>
                            </button>

                            <button class="tarif-item-btn" onclick="window.location.href='Formulaire/cuisine/staff-Production.php'">
                                <div class="tarif-service-info">
                                    <span class="tarif-service">Production & Service cuisine</span>
                                    <span class="tarif-desc">Cuisine générale</span>
                                </div>
                                <div class="tarif-price-btn">
                                    <span class="tarif-prix">à partir de 25€/h</span>
                                    <span class="btn-arrow">→</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<!-- Modal PDF (non plein écran) -->
<div id="pdfModal" class="modal">
    <div class="modal-overlay" onclick="closeModal('pdfModal')"></div>
    <div class="modal-content pdf-modal">
        <div class="modal-header">
            <div class="modal-header-content">
                <h3 id="pdfTitle">Carte Traiteur 2026-2027</h3>
                <div class="modal-actions">
                    <button class="modal-btn download-btn" onclick="downloadPdf()">
                        Télécharger
                    </button>
                    <button class="modal-btn close-btn" onclick="closeModal('pdfModal')">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M19 6.41L17.59 5L12 10.59L6.41 5L5 6.41L10.59 12L5 17.59L6.41 19L12 13.41L17.59 19L19 17.59L13.41 12L19 6.41z" fill="currentColor"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="modal-body">
            <div class="pdf-viewer-container">
                <div class="pdf-viewer-wrapper">
                    <iframe id="pdfViewer" class="pdf-viewer"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Gallery amélioré -->
<div id="galleryModal" class="modal">
    <div class="modal-overlay"></div>
    <div class="modal-content gallery-modal">
        <div class="modal-header">
            <div class="modal-header-content">
                <h3>Galerie Photos</h3>
                <div class="modal-header-info">
                    <div class="gallery-counter">
                        <span id="currentSlide">1</span> / <span id="totalSlides">0</span>
                    </div>
                    <button class="modal-btn close-btn" onclick="closeModal('galleryModal')">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M19 6.41L17.59 5L12 10.59L6.41 5L5 6.41L10.59 12L5 17.59L6.41 19L12 13.41L17.59 19L19 17.59L13.41 12L19 6.41z" fill="currentColor"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="modal-body">
            <div class="gallery-main">
                <button class="gallery-nav prev">
                    <svg width="6" height="6" viewBox="0 0 6 6" class="gallery-arrow">
                        <path d="M3.5 1.2L2 3l1.5 1.8"
                              fill="none"
                              stroke="currentColor"
                              stroke-width="0.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </button>

                <div class="gallery-viewer">
                    <img id="galleryImage" src="" alt="" loading="lazy">
                </div>
                
                <button class="gallery-nav next">
                    <svg width="6" height="6" viewBox="0 0 6 6">
                        <path d="M2.5 1.2L4 3l-1.5 1.8"
                              fill="none"
                              stroke="currentColor"
                              stroke-width="0.8"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>
                    </svg>
                </button>
            </div>
            <div class="gallery-thumbnails" id="galleryThumbnails">
                <!-- Généré par JS -->
            </div>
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
                    <li><a href="Traiteur.php">Traiteur</a></li>
                    <li><a href="Consulting.php">Consulting</a></li>
                    <li><a href="Extra-Staff.php">Extra Staff</a></li>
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
                    <li><a href="Legales/mentions-legales.php">Mentions légales</a></li>
                    <li><a href="Legales/Confidentialite.php">Confidentialité</a></li>
                    <li><a href="Legales/Cookies.php">Cookies</a></li>
                    <li><a href="Legales/Charte-IA.php">Charte IA</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Armoni Solutions. Tous droits réservés.</p>
        </div>
    </div>
</footer>

<script>
// Forcer le thème noir au chargement
document.addEventListener('DOMContentLoaded', function() {
    document.body.classList.add('dark-theme');
    const themeToggle = document.getElementById('themeToggle');
    if (themeToggle) {
        themeToggle.classList.add('active');
        themeToggle.setAttribute('data-theme', 'dark');
    }
    localStorage.setItem('theme', 'dark');
});
</script>

<script>
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
    return false;
}
</script>





<script>
// ===== GESTION SIMPLIFIÉE DU MENU MOBILE =====

document.addEventListener('DOMContentLoaded', function() {
    // Éléments du menu
    const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
    const mobileMenu = document.querySelector('.mobile-nav-overlay');
    const mobileCloseBtn = document.querySelector('.mobile-nav-close');
    const menuLinks = document.querySelectorAll('.mobile-nav a');
    
    // Vérifier que les éléments existent
    if (!mobileMenuBtn || !mobileMenu || !mobileCloseBtn) {
        console.log('Éléments du menu non trouvés');
        return;
    }
    
    let menuOpen = false;
    
    // Fonction pour ouvrir le menu
    function openMenu() {
        if (menuOpen) return;
        
        menuOpen = true;
        mobileMenu.classList.add('active');
        mobileMenuBtn.classList.add('active');
        mobileMenuBtn.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden'; // Bloquer le scroll
    }
    
    // Fonction pour fermer le menu
    function closeMenu() {
        if (!menuOpen) return;
        
        // Ajouter l'animation de fermeture
        mobileMenu.classList.add('closing');
        
        setTimeout(() => {
            mobileMenu.classList.remove('active', 'closing');
            mobileMenuBtn.classList.remove('active');
            mobileMenuBtn.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = ''; // Réactiver le scroll
            menuOpen = false;
        }, 300); // Correspond à la durée de l'animation CSS
    }
    
    // Événements d'ouverture
    mobileMenuBtn.addEventListener('click', openMenu);
    
    // Événements de fermeture
    mobileCloseBtn.addEventListener('click', closeMenu);
    
    // Fermer en cliquant sur un lien
    menuLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            // Si c'est un lien interne (commence par #)
            if (href && href.startsWith('#')) {
                e.preventDefault();
                
                // Fermer le menu
                closeMenu();
                
                // Attendre la fermeture du menu avant de scroller
                setTimeout(() => {
                    const targetElement = document.querySelector(href);
                    if (targetElement) {
                        const headerHeight = document.querySelector('.header').offsetHeight;
                        const targetPosition = targetElement.offsetTop - headerHeight - 20;
                        
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                }, 350); // Un peu plus long que l'animation de fermeture
            }
            // Si c'est un lien vers contact.php
            else if (href && href.includes('contact.php')) {
                // Fermer le menu après un court délai
                setTimeout(closeMenu, 100);
            }
        });
    });
    
    // Fermer avec la touche Échap
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && menuOpen) {
            closeMenu();
        }
    });
    
    // Fermer en cliquant en dehors du menu
    mobileMenu.addEventListener('click', function(e) {
        if (e.target === mobileMenu) {
            closeMenu();
        }
    });
    
    // Fermer le menu quand on redimensionne vers desktop
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (window.innerWidth > 768 && menuOpen) {
                closeMenu();
            }
        }, 250);
    });
    
    // Fonction accessible globalement pour fermer le menu
    window.closeMobileMenu = closeMenu;
    
    // Fonction pour scroll vers une section (accessible depuis le HTML)
    window.scrollToSection = function(sectionId) {
        closeMenu();
        
        setTimeout(() => {
            const section = document.querySelector(sectionId);
            if (section) {
                const headerHeight = document.querySelector('.header').offsetHeight;
                const sectionTop = section.offsetTop - headerHeight - 20;
                
                window.scrollTo({
                    top: sectionTop,
                    behavior: 'smooth'
                });
            }
        }, 350);
    };
});

// Fonction scrollToTop existante
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
    return false;
}
</script>

</body>
</html>
