<?php
include("../config/db.php");
include("../config/cookies.php");

// 🔐 Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$id = $_SESSION['user_id'];

// 🔎 Récupération utilisateur
$stmt_user = $conn->prepare("SELECT nom, prenom, solde FROM utilisateurs WHERE id = ?");
$stmt_user->bind_param("i", $id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user = $result_user->fetch_assoc();

$nom = $user['nom'] ?? '';
$prenom = $user['prenom'] ?? '';
$solde = $user['solde'] ?? 0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Politique des Cookies - BIAT Net</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* === VARIABLES BIAT === */
        :root {
            --biat-blue: #003366;         /* Bleu foncé BIAT */
            --biat-light-blue: #0055A4;    /* Bleu clair BIAT */
            --biat-orange: #FF6600;        /* Orange BIAT */
            --biat-dark-orange: #CC5200;   /* Orange foncé */
            --biat-gray: #F5F7FA;          /* Gris clair */
            --biat-dark-gray: #333333;     /* Texte principal */
            --biat-medium-gray: #666666;   /* Texte secondaire */
            --biat-green: #28A745;         /* Vert pour succès */
            --biat-red: #DC3545;           /* Rouge pour alertes */
            --border-radius: 6px;
            --box-shadow: 0 3px 10px rgba(0, 51, 102, 0.1);
            --transition: all 0.3s ease;
        }

        /* === RESET & BASE === */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', 'Roboto', Arial, sans-serif;
        }

        body {
            background-color: var(--biat-gray);
            color: var(--biat-dark-gray);
            line-height: 1.6;
            font-size: 16px;
            min-height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* === HEADER BIAT === */
        .biat-header {
            background-color: white;
            box-shadow: 0 2px 15px rgba(0, 51, 102, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-top {
            background-color: var(--biat-blue);
            color: white;
            padding: 8px 0;
            font-size: 14px;
        }

        .header-top .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-top-links a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-weight: 500;
        }

        .header-top-links a:hover {
            color: var(--biat-orange);
        }

        .header-main {
            padding: 15px 0;
        }

        .header-main .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .biat-logo {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            transition: var(--transition);
        }

        .biat-logo:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }

        .logo-image {
            height: 50px;
            width: auto;
            object-fit: contain;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
        }

        .logo-main {
            font-size: 24px;
            font-weight: 700;
            color: var(--biat-blue);
            line-height: 1;
        }

        .logo-sub {
            font-size: 12px;
            color: var(--biat-medium-gray);
            font-weight: 500;
            letter-spacing: 1px;
        }

        .biat-nav {
            display: flex;
            gap: 30px;
        }

        .biat-nav a {
            text-decoration: none;
            color: var(--biat-blue);
            font-weight: 600;
            font-size: 16px;
            padding: 8px 0;
            position: relative;
            transition: var(--transition);
        }

        .biat-nav a:hover {
            color: var(--biat-orange);
        }

        .biat-nav a.active {
            color: var(--biat-orange);
        }

        .biat-nav a.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background-color: var(--biat-orange);
        }

        .header-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        /* === SECTION HERO COOKIES === */
        .cookies-hero {
            background: linear-gradient(rgba(0, 51, 102, 0.85), rgba(0, 85, 164, 0.85)), 
                        url('../assets/bank_banner.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
            position: relative;
        }

        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 40px;
        }

        .page-title h1 {
            font-size: 36px;
            margin-bottom: 15px;
            line-height: 1.2;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .page-title p {
            font-size: 18px;
            opacity: 0.9;
            max-width: 600px;
        }

        .balance-display {
            background-color: rgba(255, 255, 255, 0.15);
            padding: 25px;
            border-radius: var(--border-radius);
            border: 2px solid rgba(255, 255, 255, 0.3);
            min-width: 300px;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        .balance-label {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 10px;
            display: block;
            font-weight: 500;
        }

        .balance-amount {
            font-size: 42px;
            font-weight: 800;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        /* === CONTENU POLITIQUE COOKIES === */
        .cookies-content {
            max-width: 900px;
            margin: 0 auto 60px;
        }

        .policy-section {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
        }

        .policy-section h2 {
            font-size: 24px;
            color: var(--biat-blue);
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--biat-gray);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .policy-section h2 i {
            color: var(--biat-orange);
        }

        .policy-section p {
            color: var(--biat-medium-gray);
            margin-bottom: 20px;
            line-height: 1.8;
        }

        .policy-section .text-muted {
            color: var(--biat-medium-gray);
            font-style: italic;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--biat-gray);
        }

        /* === CATEGORIES COOKIES === */
        .cookie-category {
            margin: 25px 0;
            padding: 25px;
            border-left: 4px solid var(--biat-blue);
            background: var(--biat-gray);
            border-radius: var(--border-radius);
        }

        .cookie-category h3 {
            font-size: 20px;
            color: var(--biat-blue);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .cookie-category h3 i {
            color: var(--biat-orange);
        }

        .cookie-category p {
            color: var(--biat-medium-gray);
            margin-bottom: 15px;
        }

        /* === TABLEAU COOKIES === */
        .cookie-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .cookie-table th, .cookie-table td {
            padding: 15px;
            border: 1px solid #e0e0e0;
            text-align: left;
        }

        .cookie-table th {
            background-color: var(--biat-blue);
            color: white;
            font-weight: 600;
        }

        .cookie-table tbody tr {
            transition: var(--transition);
        }

        .cookie-table tbody tr:hover {
            background-color: rgba(0, 51, 102, 0.02);
        }

        .cookie-table td {
            color: var(--biat-dark-gray);
        }

        /* === ACTIONS COOKIES === */
        .cookie-actions-section {
            background-color: white;
            border-radius: var(--border-radius);
            padding: 30px;
            box-shadow: var(--box-shadow);
            margin-top: 30px;
            border-left: 4px solid var(--biat-orange);
        }

        .cookie-actions-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            color: var(--biat-blue);
            font-size: 20px;
            font-weight: 600;
        }

        .cookie-actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .cookie-action-card {
            background-color: var(--biat-gray);
            border-radius: var(--border-radius);
            padding: 25px;
            text-align: center;
            border-top: 4px solid var(--biat-blue);
            transition: var(--transition);
        }

        .cookie-action-card:hover {
            transform: translateY(-5px);
            border-top-color: var(--biat-orange);
            box-shadow: 0 10px 25px rgba(0, 51, 102, 0.1);
        }

        .cookie-action-icon {
            width: 60px;
            height: 60px;
            background-color: rgba(0, 51, 102, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }

        .cookie-action-icon i {
            font-size: 24px;
            color: var(--biat-blue);
        }

        .cookie-action-card h4 {
            font-size: 18px;
            color: var(--biat-blue);
            margin-bottom: 10px;
        }

        .cookie-action-card p {
            color: var(--biat-medium-gray);
            margin-bottom: 20px;
            font-size: 14px;
            line-height: 1.6;
        }

        /* === BOUTONS BIAT === */
        .biat-btn {
            padding: 10px 22px;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .biat-btn-primary {
            background-color: var(--biat-orange);
            color: white;
        }

        .biat-btn-primary:hover {
            background-color: var(--biat-dark-orange);
            transform: translateY(-2px);
            box-shadow: var(--box-shadow);
        }

        .biat-btn-secondary {
            background-color: var(--biat-blue);
            color: white;
        }

        .biat-btn-secondary:hover {
            background-color: var(--biat-light-blue);
            transform: translateY(-2px);
        }

        .biat-btn-outline {
            background-color: transparent;
            color: var(--biat-blue);
            border: 2px solid var(--biat-blue);
        }

        .biat-btn-outline:hover {
            background-color: rgba(0, 51, 102, 0.05);
        }

        .biat-btn-danger {
            background-color: var(--biat-red);
            color: white;
            border: 2px solid var(--biat-red);
        }

        .biat-btn-danger:hover {
            background-color: #c82333;
            transform: translateY(-2px);
        }

        .biat-btn-success {
            background-color: var(--biat-green);
            color: white;
            border: 2px solid var(--biat-green);
        }

        .biat-btn-success:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }

        .biat-btn-warning {
            background-color: #ffc107;
            color: #212529;
            border: 2px solid #ffc107;
        }

        .biat-btn-warning:hover {
            background-color: #e0a800;
            transform: translateY(-2px);
        }

        /* === SECURITE BIAT === */
        .security-section {
            background-color: var(--biat-blue);
            color: white;
            padding: 60px 0;
            margin-bottom: 60px;
        }

        .security-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .security-item {
            text-align: center;
            padding: 30px 20px;
        }

        .security-icon {
            font-size: 40px;
            color: var(--biat-orange);
            margin-bottom: 20px;
        }

        .security-item h3 {
            margin-bottom: 15px;
            font-size: 20px;
        }

        /* === FOOTER BIAT === */
        .biat-footer {
            background-color: var(--biat-dark-gray);
            color: white;
            padding: 60px 0 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-size: 18px;
            margin-bottom: 20px;
            color: white;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background-color: var(--biat-orange);
        }

        .footer-column ul {
            list-style: none;
        }

        .footer-column ul li {
            margin-bottom: 12px;
        }

        .footer-column ul li a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-column ul li a:hover {
            color: var(--biat-orange);
            padding-left: 5px;
        }

        .footer-contact {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255, 255, 255, 0.8);
        }

        .contact-item i {
            color: var(--biat-orange);
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 30px;
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
        }

        /* === RESPONSIVE === */
        @media (max-width: 992px) {
            .biat-nav {
                gap: 20px;
            }
            
            .page-title h1 {
                font-size: 28px;
            }
            
            .cookie-actions-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .header-main .container {
                flex-direction: column;
                gap: 20px;
            }
            
            .biat-nav {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero-content {
                flex-direction: column;
                text-align: center;
            }
            
            .balance-display {
                min-width: 100%;
            }
            
            .cookie-actions-grid {
                grid-template-columns: 1fr;
            }
            
            .cookie-table {
                display: block;
                overflow-x: auto;
            }
            
            .cookie-table th,
            .cookie-table td {
                padding: 12px 15px;
                font-size: 14px;
            }
            
            .security-grid {
                grid-template-columns: 1fr;
            }
        }

        /* === ANIMATIONS === */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade {
            animation: fadeInUp 0.6s ease-out forwards;
        }
    </style>
</head>
<body>
    <!-- EN-TETE BIAT -->
    <header class="biat-header">
        <div class="header-top">
            <div class="container">
                <div class="header-top-links">
                    <a href="#"><i class="fas fa-globe"></i> Version Arabe</a>
                </div>
                <div class="header-top-links">
                    <a href="#"><i class="fas fa-phone"></i> 71 100 100</a>
                    <a href="#"><i class="fas fa-map-marker-alt"></i> Agences</a>
                    <a href="#"><i class="fas fa-envelope"></i> Contact</a>
                </div>
            </div>
        </div>
        
        <div class="header-main">
            <div class="container">
                <!-- LOGO BIAT -->
                <a href="dashboard.php" class="biat-logo">
                    <?php if (file_exists('../assets/logobiat.jpg')): ?>
                        <img src="../assets/logobiat.jpg" alt="BIAT Logo" class="logo-image">
                    <?php elseif (file_exists('../assets/logo.png')): ?>
                        <img src="../assets/logo.png" alt="BIAT Logo" class="logo-image">
                    <?php else: ?>
                        <div style="background-color: var(--biat-blue); color: white; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; font-weight: bold; border-radius: 5px;">
                            BIAT
                        </div>
                    <?php endif; ?>
                    <div class="logo-text">
                        <div class="logo-main">BIAT</div>
                        <div class="logo-sub">BANQUE INTERNATIONALE ARABE DE TUNISIE</div>
                    </div>
                </a>
                
                <nav class="biat-nav">
                    <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Tableau de Bord</a>
                    <a href="virement.php"><i class="fas fa-exchange-alt"></i> Virements</a>
                    <a href="historique.php"><i class="fas fa-history"></i> Historique</a>
                    <a href="cookies_policy.php" class="active"><i class="fas fa-cookie-bite"></i> Cookies</a>
                </nav>
                
                <div class="header-actions">
                    <a href="profil.php" class="biat-btn biat-btn-outline">
                        <i class="fas fa-user-circle"></i> <?= htmlspecialchars($prenom) ?>
                    </a>
                    <a href="../auth/logout.php" class="biat-btn biat-btn-danger">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- SECTION HERO COOKIES -->
    <section class="cookies-hero">
        <div class="container">
            <div class="hero-content animate-fade">
                <div class="page-title">
                    <h1>Politique des Cookies - BIAT Net</h1>
                    <p>Gérez vos préférences de confidentialité et comprenez comment nous utilisons les cookies</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTENU PRINCIPAL -->
    <div class="container">
        <div class="cookies-content">
            <!-- SECTION INTRODUCTION -->
            <div class="policy-section animate-fade">
                <h2><i class="fas fa-cookie-bite"></i> Qu'est-ce qu'un cookie ?</h2>
                <p class="text-muted">Dernière mise à jour : <?= date('d/m/Y') ?></p>
                <p>Un cookie est un petit fichier texte stocké sur votre appareil lorsque vous visitez notre site web. 
                Il permet à BIAT Net de mémoriser vos préférences et d'améliorer votre expérience utilisateur.</p>
                <p>Les cookies sont essentiels au bon fonctionnement de certains services et permettent une navigation 
                plus fluide et personnalisée sur notre plateforme bancaire en ligne.</p>
            </div>

            <!-- SECTION COOKIES NECESSAIRES -->
            <div class="policy-section animate-fade">
                <h2><i class="fas fa-shield-alt"></i> Cookies Strictement Nécessaires</h2>
                <p>Ces cookies sont indispensables au fonctionnement de notre site. Ils vous permettent de naviguer 
                sur les pages et d'utiliser les fonctionnalités essentielles.</p>
                
                <div class="cookie-category">
                    <h3><i class="fas fa-lock"></i> Sécurité & Authentification</h3>
                    <p>Ces cookies assurent votre sécurité lors de votre session sur BIAT Net.</p>
                    
                    <table class="cookie-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Durée</th>
                                <th>Utilisation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>PHPSESSID</strong></td>
                                <td>Session</td>
                                <td>Maintien de votre connexion sécurisée et identification unique</td>
                            </tr>
                            <tr>
                                <td><strong>session_token</strong></td>
                                <td>Session</td>
                                <td>Protection contre les attaques CSRF (Cross-Site Request Forgery)</td>
                            </tr>
                            <tr>
                                <td><strong>security_check</strong></td>
                                <td>Session</td>
                                <td>Vérification de la sécurité de votre session en cours</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- SECTION COOKIES PREFERENCE -->
            <div class="policy-section animate-fade">
                <h2><i class="fas fa-cogs"></i> Cookies de Préférence</h2>
                <p>Ces cookies mémorisent vos choix et préférences pour personnaliser votre expérience sur BIAT Net.</p>
                
                <div class="cookie-category">
                    <h3><i class="fas fa-user-cog"></i> Personnalisation Utilisateur</h3>
                    <p>Ces cookies stockent vos préférences d'affichage et de langue.</p>
                    
                    <table class="cookie-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Durée</th>
                                <th>Utilisation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>biat_lang</strong></td>
                                <td>30 jours</td>
                                <td>Mémorise votre langue préférée (Français ou Arabe)</td>
                            </tr>
                            <tr>
                                <td><strong>biat_theme</strong></td>
                                <td>30 jours</td>
                                <td>Enregistre votre thème d'affichage (Clair ou Sombre)</td>
                            </tr>
                            <tr>
                                <td><strong>display_prefs</strong></td>
                                <td>30 jours</td>
                                <td>Mémorise vos préférences d'affichage du tableau de bord</td>
                            </tr>
                            <tr>
                                <td><strong>last_login</strong></td>
                                <td>365 jours</td>
                                <td>Enregistre votre dernière connexion pour des statistiques internes</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- SECTION COOKIES FONCTIONNALITE -->
            <div class="policy-section animate-fade">
                <h2><i class="fas fa-chart-line"></i> Cookies de Fonctionnalité</h2>
                <p>Ces cookies améliorent votre expérience utilisateur en mémorisant certains choix et paramètres.</p>
                
                <div class="cookie-category">
                    <h3><i class="fas fa-sliders-h"></i> Gestion des Préférences</h3>
                    <p>Ces cookies gèrent vos choix concernant l'utilisation des cookies et autres préférences.</p>
                    
                    <table class="cookie-table">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Durée</th>
                                <th>Utilisation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>cookie_consent</strong></td>
                                <td>1 an</td>
                                <td>Mémorise vos préférences globales de cookies (Accepté/Refusé)</td>
                            </tr>
                            <tr>
                                <td><strong>preference_cookies</strong></td>
                                <td>1 an</td>
                                <td>Indique si vous avez accepté les cookies de préférence</td>
                            </tr>
                            <tr>
                                <td><strong>analytics_cookies</strong></td>
                                <td>1 an</td>
                                <td>Indique si vous avez accepté les cookies analytiques</td>
                            </tr>
                            <tr>
                                <td><strong>notification_prefs</strong></td>
                                <td>90 jours</td>
                                <td>Mémorise vos préférences concernant les notifications</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- SECTION ACTIONS COOKIES -->
            <div class="cookie-actions-section animate-fade">
                <div class="cookie-actions-header">
                    <i class="fas fa-sliders-h"></i>
                    <span>Gérer vos Préférences de Cookies</span>
                </div>
                
                <div class="cookie-actions-grid">
                    <div class="cookie-action-card">
                        <div class="cookie-action-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h4>Accepter tous les cookies</h4>
                        <p>Autorisez tous les cookies pour une expérience complète et personnalisée sur BIAT Net.</p>
                        <a href="dashboard.php?cookies=accept_all" class="biat-btn biat-btn-success">
                            <i class="fas fa-check"></i> Tout accepter
                        </a>
                    </div>
                    
                    <div class="cookie-action-card">
                        <div class="cookie-action-icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <h4>Refuser les cookies optionnels</h4>
                        <p>Acceptez uniquement les cookies essentiels et refusez les cookies de préférence et analytiques.</p>
                        <a href="dashboard.php?cookies=reject" class="biat-btn biat-btn-outline">
                            <i class="fas fa-ban"></i> Refuser optionnels
                        </a>
                    </div>
                    
                    <div class="cookie-action-card">
                        <div class="cookie-action-icon">
                            <i class="fas fa-trash-alt"></i>
                        </div>
                        <h4>Nettoyer les cookies</h4>
                        <p>Supprimez tous les cookies non essentiels déjà stockés sur votre appareil.</p>
                        <a href="#" onclick="deleteNonEssentialCookies()" class="biat-btn biat-btn-warning">
                            <i class="fas fa-broom"></i> Nettoyer
                        </a>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="dashboard.php" class="biat-btn biat-btn-primary">
                        <i class="fas fa-arrow-left"></i> Retour au tableau de bord
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION SECURITE -->
    

    <!-- FOOTER BIAT -->
    <footer class="biat-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-column">
                    <h3>À propos de BIAT</h3>
                    <p style="color: rgba(255,255,255,0.8); margin-bottom: 20px; line-height: 1.7;">
                        La Banque Internationale Arabe de Tunisie, première banque tunisienne, au service de ses clients depuis 1976.
                    </p>
                    <div class="footer-contact">
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <span>71 100 100</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <span>contact@biat.com.tn</span>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>70-72 Avenue Habib Bourguiba, Tunis</span>
                        </div>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3>Services Clients</h3>
                    <ul>
                        <li><a href="dashboard.php"><i class="fas fa-chevron-right"></i> Tableau de bord</a></li>
                        <li><a href="virement.php"><i class="fas fa-chevron-right"></i> Effectuer un virement</a></li>
                        <li><a href="historique.php"><i class="fas fa-chevron-right"></i> Consulter l'historique</a></li>
                        <li><a href="profil.php"><i class="fas fa-chevron-right"></i> Modifier mon profil</a></li>
                        <li><a href="cookies_policy.php"><i class="fas fa-chevron-right"></i> Politique des cookies</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Légal & Sécurité</h3>
                    <ul>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Mentions légales</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Politique de confidentialité</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Conditions d'utilisation</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Sécurité des données</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Centre d'aide RGPD</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Suivez-nous</h3>
                    <ul>
                        <li><a href="#"><i class="fab fa-facebook"></i> Facebook</a></li>
                        <li><a href="#"><i class="fab fa-linkedin"></i> LinkedIn</a></li>
                        <li><a href="#"><i class="fab fa-twitter"></i> Twitter</a></li>
                        <li><a href="#"><i class="fab fa-youtube"></i> YouTube</a></li>
                        <li><a href="#"><i class="fab fa-instagram"></i> Instagram</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2026 BIAT - Banque Internationale Arabe de Tunisie. Tous droits réservés. | 
                <a href="#" style="color: rgba(255,255,255,0.7);">Mentions légales</a> | 
                <a href="#" style="color: rgba(255,255,255,0.7);">Politique de confidentialité</a> | 
                <a href="cookies_policy.php" style="color: rgba(255,255,255,0.7);">Cookies</a></p>
                <p style="margin-top: 10px; font-size: 12px;">Agrément de la Banque Centrale de Tunisie N° XXXXXX</p>
            </div>
        </div>
    </footer>

    <script>
        // Animation au défilement
        document.addEventListener('DOMContentLoaded', function() {
            const animateElements = document.querySelectorAll('.animate-fade');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = 1;
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            });
            
            animateElements.forEach(el => {
                el.style.opacity = 0;
                el.style.transform = 'translateY(30px)';
                el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(el);
            });
        });

        // Fonction pour supprimer les cookies non essentiels
        function deleteNonEssentialCookies() {
            if (confirm('Êtes-vous sûr de vouloir supprimer tous les cookies non essentiels ?')) {
                // Supprimer les cookies non essentiels
                const cookiesToDelete = [
                    'biat_lang',
                    'biat_theme',
                    'last_login',
                    'preference_cookies',
                    'analytics_cookies',
                    'display_prefs',
                    'notification_prefs'
                ];
                
                cookiesToDelete.forEach(cookieName => {
                    document.cookie = `${cookieName}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
                });
                
                alert('Cookies non essentiels supprimés avec succès ! Votre page va être rechargée.');
                window.location.reload();
            }
        }
    </script>
</body>
</html>