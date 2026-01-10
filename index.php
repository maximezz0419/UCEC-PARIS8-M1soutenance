<?php
// index.php
require 'config.php'; // config.php contient la connexion PDO ($pdo)

// Requête SQL pour récupérer tous les événements avec leur capacité
$events = $pdo->query("SELECT id_event, titre, capacite FROM evenement ORDER BY date_debut ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCEC-Paris8</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <link id="theme-link" href="css/UCEC-Paris8-clair.css" rel="stylesheet">
</head>

<body>
    <!-- 背景特效层：纯装饰，禁止读屏器识别 -->
    <!-- Couche d'arrière-plan décorative : uniquement esthétique, cachée aux lecteurs d'écran -->
    <div id="underwater-bg" aria-hidden="true"></div>

    <!-- ===================== 🧭 导航栏 ===================== -->
    <!-- ========= 🧭 Barre de navigation principale ======== -->
    <nav id="navbar" role="navigation" aria-label="Menu principal">
        <div class="nav-container">
            <!-- 首页链接（logo） -->
            <!-- Lien vers la page d'accueil (logo) -->
            <a href="#home" class="logo-container" aria-label="Retour à l'accueil">
                <img src="images/LOGO-PARIS8.jpg" alt="Logo de l'UCEC Paris 8" class="logo-img">
                <span class="logo-text" data-key="title">UCEC PARIS 8</span>
            </a>

            <!-- 移动端菜单按钮 -->
            <!-- Bouton menu pour mobile -->
            <button class="mobile-menu-toggle" id="mobile-toggle" aria-label="Ouvrir le menu de navigation" aria-controls="nav-menu" aria-expanded="false">
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
            </button>

            <!-- 导航菜单 -->
            <!-- Menu de navigation principal -->
            <div class="nav-menu" id="nav-menu">
                <ul>
                    <li><a href="#home" data-key="home">Accueil</a></li>
                    <li><a href="#about" data-key="about">À propos</a></li>
                    <li><a href="#research" data-key="activities">Activités</a></li>
                    <li><a href="#equipment" data-key="forums">Forums</a></li>
                    <li><a href="#contact" data-key="contact">Contact</a></li>
                    <li><a href="#" id="openModal" class="register-btn" data-key="inscription">Inscription</a></li>
                    
                    <!-- 🔹 小人辅助功能菜单 -->
                    <!-- 🔹 Menu d'accessibilité pour les fonctionnalités supplémentaires -->
                    <div class="accessibility-floating">
                        <button class="accessibility-main-btn" aria-label="Ouvrir le menu d'accessibilité">
                            <i class="fa-solid fa-universal-access"></i>
                        </button>
                        <div class="accessibility-menu">
                            <a href="#" id="lang-toggle" aria-label="Changer la langue">🇨🇳</a>
                            <button id="theme-toggle" aria-label="Basculer le thème"><i class="fa-solid fa-moon"></i></button>
                            <button id="font-increase" aria-label="Augmenter la taille de la police">A+</button>
                            <button id="font-decrease" aria-label="Diminuer la taille de la police">A-</button>
                            <button id="reduce-motion" aria-label="Réduire les mouvements">✨</button>
                        </div>
                    </div>
                </ul>
            </div>
        </div>
    </nav>

    <div id="message-top" aria-live="polite"></div> <!-- 动态提示区，供辅助阅读器实时更新 -->

<main class="content">
    <!-- ===================== 首页 Page d'accueil ===================== -->
    <section id="home" class="hero" role="banner" aria-label="Page d'accueil de l'UCEC Paris 8">
        <div class="hero-content">
            <h1 class="ink-premium-title" data-key="title">UCEC PARIS 8</h1>
            <p class="subtitle" data-key="subtitle">
                Union des Chercheurs et des Étudiants Chinois à Paris VIII
            </p>
        </div>

        <!-- SVG 滤镜定义（纯装饰性）decoration -->
        <svg width="0" height="0" aria-hidden="true">
            <filter id="ink-blur">
                <feTurbulence type="fractalNoise" baseFrequency="0.015" numOctaves="3" result="noise" />
                <feDisplacementMap in="SourceGraphic" in2="noise" scale="12" />
                <feGaussianBlur stdDeviation="1.2" result="blur" />
                <feBlend in="SourceGraphic" in2="blur" mode="multiply" />
            </filter>
        </svg>

        <!-- 向下滚动按钮 scroll down button -->
        <a href="#about" class="scroll-btn" aria-label="Faire défiler vers la section À propos">
            <div class="scroll-btn-inner" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M7 13l5 5 5-5M7 6l5 5 5-5" />
                </svg>
            </div>
        </a>
    </section>

    <!-- ===================== 关于部分 about_section（a propos）===================== -->
    <section id="about" class="fade-in" role="region" aria-label="Présentation de l'association">
        <h2 class="section-title" data-key="about_section_title">Explorez Notre Univers</h2>
        <div class="about-section">
            <div class="about-hero">
                <h3 data-key="about_slogan">Échanger · Soutenir · Avancer</h3>
                <p class="about-description" style="white-space: pre-line;" data-key="about_description">
                    L’Union des Chercheurs et des Étudiants Chinois de l’Université Paris 8 (UCEC Paris 8) offre un soutien complet aux chercheurs et étudiants chinois de l’université, afin de les aider à réussir leurs études et leur parcours professionnel en France.
L’association s’engage à promouvoir les échanges académiques, intellectuels et amicaux entre les étudiants, et apporte une assistance efficace face aux difficultés rencontrées dans les études, le travail et la vie quotidienne. Elle veille à créer un environnement inclusif et accessible, favorisant l’intégration et l’épanouissement de chaque étudiant.
<br>
Par ailleurs, nous encourageons activement les projets d’échanges culturels sino-français et valorisons la culture traditionnelle chinoise, en créant des opportunités de dialogue et de partage interculturel.
Nous organisons régulièrement des campagnes de prévention contre les arnaques téléphoniques, aidons les étudiants dans leurs démarches administratives et proposons un soutien psychologique.
L’association mène également des activités dans les disciplines variées et caractéristiques de l’Université Paris 8, telles que le cinéma, le théâtre, la photographie, les arts plastiques et les langues, contribuant ainsi au développement des échanges culturels et académiques entre la Chine et la France.
                </p>
            </div>
       
 <!-- ===================== 3个卡片介绍 3 parties pour exprimer ===================== -->  
 <div class="about-grid" role="group" aria-label="Principaux domaines d'action de l'association">
    
    <!-- ===================== 第一部分卡片 partie 1 pour exprimer ===================== --> 
    <div class="about-card" role="article" aria-labelledby="about-card1-title">
        <span class="about-card-icon" aria-hidden="true">🌏</span>
        <h4 id="about-card1-title" data-key="about_card1_title">Échanges Sino-Européens</h4>
        <p data-key="about_card1_text">
            Nous organisons des séminaires et ateliers entre l’Université Paris 8 et ses partenaires, 
            favorisant à la fois les échanges académiques et culturels pour enrichir l’expérience des étudiants.
        </p>
    </div>

    <!-- ===================== 第二部分卡片 partie 2 pour exprimer ===================== -->
    <div class="about-card" role="article" aria-labelledby="about-card2-title">
        <span class="about-card-icon" aria-hidden="true">📚</span>
        <h4 id="about-card2-title" data-key="about_card2_title">Accompagnement Étudiant</h4>
        <p data-key="about_card2_text">
            Nous aidons les étudiants dans leurs démarches administratives, proposons un soutien psychologique 
            et partageons des conseils pratiques pour une vie universitaire réussie.
        </p>
    </div>

    <!-- ===================== 第三部分卡片 partie 3 pour exprimer ===================== -->
    <div class="about-card" role="article" aria-labelledby="about-card3-title">
        <span class="about-card-icon" aria-hidden="true">🤝</span>
        <h4 id="about-card3-title" data-key="about_card3_title">Inclusion et Solidarité</h4>
        <p data-key="about_card3_text">
            Nous œuvrons pour un environnement accessible et inclusif, en soutenant tous les étudiants, 
            y compris ceux avec des besoins spécifiques, pour favoriser leur intégration et épanouissement.
        </p>
    </div>

</div>

<!-- ===================== 成就与统计 Achievements et statistiques ===================== -->
<div class="achievements-grid" role="region" aria-label="Nos réalisations et statistiques">
    
    <div class="achievement-item" role="group" aria-label="Nombre total de membres">
        <div class="achievement-number" role="text">55</div>
        <div class="achievement-label" data-key="achievement_members">Membres Totals</div>
    </div>

    <div class="achievement-item" role="group" aria-label="Nombre d'événements organisés">
        <div class="achievement-number" role="text">27</div>
        <div class="achievement-label" data-key="achievement_events">Événements Organisés</div>
    </div>

    <div class="achievement-item" role="group" aria-label="Nombre d'étudiants accompagnés">
        <div class="achievement-number" role="text">426</div>
        <div class="achievement-label" data-key="achievement_students">Étudiants Accompagnés</div>
    </div>

    <div class="achievement-item" role="group" aria-label="Nombre total de visites et d'ateliers">
        <div class="achievement-number" role="text">16</div>
        <div class="achievement-label" data-key="achievement_workshops">Visites & Ateliers</div>
    </div>

</div>
</div>
</section>


    <section id="research" class="research-section fade-in" role="region" aria-label="Activités et Projets de l'UCEC Paris 8">
    <div class="research-container">

<!-- 活动部分侧边栏 Barre latérale des activités -->
<div class="research-sidebar" role="tablist" aria-label="Sélection des projets">
    <button class="research-tab active" data-tab="ucec-credit" data-key="ucec_credit" role="tab" aria-selected="true" aria-controls="ucec-credit" id="ucec-credit-tab">
        Activités pratiques et crédits officiels <br>Univ-Paris8 2025
    </button>
    <button class="research-tab" data-tab="zhongqiu" data-key="zhongqiu" role="tab" aria-selected="false" aria-controls="zhongqiu" id="zhongqiu-tab">
        Bienvenue d’automne 2025
    </button>
    <button class="research-tab" data-tab="expoeaji" data-key="expoeaji" role="tab" aria-selected="false" aria-controls="expoeaji" id="expoeaji-tab">
        Exposition <br>Échange artistique jeunesse et interculturels 2024
    </button>
    <button class="research-tab" data-tab="food" data-key="food" role="tab" aria-selected="false" aria-controls="food" id="food-tab">
        Concours du Dîner <br>Nouvel An 2024
    </button>
    <button class="research-tab" data-tab="basket" data-key="basket" role="tab" aria-selected="false" aria-controls="basket" id="basket-tab">
        Tournoi de basket<br>1ère édition 2023
    </button>
    <button class="research-tab" data-tab="qiankun" data-key="qiankun" role="tab" aria-selected="false" aria-controls="qiankun" id="qiankun-tab">
        Exposition <br>« QIAN KUN » 2023
    </button>
</div>


        <!-- 活动主体内容  Contenu principal des activités-->
        <div class="research-content-area">

            <!-- 第一个活动内容 Le contenu de la première activité -->
            <div class="research-content active" id="ucec-credit" role="tabpanel" aria-labelledby="ucec-credit-tab">
                <h3 data-key="ucec_credit_title">UCEC-Paris8 lance officiellement le système d’activités pratiques et d’échange de crédits</h3>
                <p data-key="ucec_credit_text">En 2025, l’UCEC-Paris8 et le Service de la vie étudiante ont officiellement lancé un mécanisme d’activités pratiques et d’échange de crédits, afin d’encourager les étudiants chinois de Paris 8 à s’impliquer dans le bénévolat et à faire reconnaître leurs engagements dans leur parcours académique.</p>

                <div class="research-stats" role="group" aria-label="Plus d’informations sur le système de crédits">
                    <div class="stat-item">
                        <span class="label" data-key="ucec_credit_more_info_label">Plus d’informations : </span>
                        <a href="https://mp.weixin.qq.com/s/FoForiKNLNM-XjIe2uY11g" target="_blank" rel="noopener noreferrer" data-key="ucec_credit_more_info_link">Cliquez ici</a>
                    </div>
                </div>
<br>
                <h4 data-key="ucec_credit_event_title">Retour sur l’événement👇</h4>

                <div class="research-details">
                    <div class="detail-card" role="group" aria-label="Soirée des Lanternes">
                        <h4 data-key="ucec_credit_event1_title">Soirée des Lanternes</h4>
                        <img src="images/activite1.jpg" alt="activite1" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                    </div>
                    <div class="detail-card" role="group" aria-label="Activité universitaire">
                        <h4 data-key="ucec_credit_event2_title">Activité universitaire</h4>
                        <img src="images/activite2.jpg" alt="activite2" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                    </div>
                </div>
            </div>

            <!-- 第二个活动内容 Le contenu de la deuxième activité -->
            <div class="research-content" id="zhongqiu" role="tabpanel" aria-labelledby="zhongqiu-tab">
                <h3>Bienvenue d’automne 2025 : succès des UCEC Paris 8 et Paris 10</h3>
                <p>En ce mois d’octobre aux teintes dorées, sous une pleine lune éclatante et dans une atmosphère chaleureuse, l’événement de bienvenue de l’automne 2025, co-organisé par l’Union des Chercheurs et Étudiants Chinois de l’Université Paris 8 (UCEC Paris 8) et celle de l’Université Paris 10 (UCEC Paris 10). Près de soixante étudiants se sont réunis, partageant rires et bonne humeur, pour inaugurer un nouveau chapitre de leur parcours académique en France, marquant ainsi le début d’une année riche en rencontres et en expériences.</p>

                <div class="research-stats" role="group" aria-label="Statistiques pour 中秋">
                    <div class="stat-item">
                        <span class="number">19/10/2025</span>
                        <span class="label">Date</span>
                    </div>
                    <div class="stat-item">
                        <span class="number">60+</span>
                        <span class="label">Participants</span>
                </div>

                <div class="research-details">
                    <div class="detail-card" role="group" aria-label="中秋活动 1">
                        <img src="images/zhongqiu1.jpg" alt="zhongqiu1" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                        <p>L’UCEC Paris 8 a partagé des exemples de fraudes électroniques, renforçant ainsi de manière globale la sécurité de la vie étudiante en France.</p>
                    </div>
                    <div class="detail-card" role="group" aria-label="中秋活动 2">
                        <img src="images/zhongqiu2.jpg" alt="zhongqiu2" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                        <p>Les participants se sont réunis pour discuter et partager leurs expériences de vie en France, dans une ambiance conviviale.</p>
                    </div>
                    <div class="detail-card" role="group" aria-label="中秋活动 3">
                        <img src="images/zhongqiu3.jpg" alt="zhongqiu3" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                        <p>Trois activités ludiques ont été proposées, animant la fête tout en permettant aux participants de mieux connaître et apprécier la culture de la Fête de la Mi-Automne.</p>
                    </div>
                    <div class="detail-card" role="group" aria-label="中秋活动 4">
                        <img src="images/zhongqiu4.jpg" alt="zhongqiu4" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                        <p>À l’issue des jeux, accompagnés par une douce musique au piano et des chants choraux, les étudiants ont transmis chaleur et convivialité à travers leurs voix.</p>
                    </div>
                </div>
            </div>
            </div>

            <!-- 第三个活动内容 Le contenu de la troisième activité -->
            <div class="research-content" id="expoeaji" role="tabpanel" aria-labelledby="expoeaji-tab">
                <h3 data-key="expoeaji_title">Une expo par des jeunes, pour des jeunes et avec des jeunes</h3>
                <p style="white-space: pre-line;" data-key="expoeaji_text">Un espace de jeunesse, <br>un art sans frontières, <br>nous ne parlons que de ce que nous aimons.</p>

                <div class="research-stats" role="group" aria-label="Statistiques de l'exposition EAJI">
                    <div class="stat-item">
                        <span class="number" data-key="expoeaji_date">22/04/2024</span>
                        <span class="label" data-key="expoeaji_date_label">Date</span>
                    </div>
                    <div class="stat-item">
                        <span class="number" data-key="expoeaji_time">12h~20h</span>
                        <span class="label" data-key="expoeaji_time_label">Horaires</span>
                    </div>
                </div>

                <div class="research-details">
                    <div class="detail-card" role="group" aria-label="Photo Janice HE">
                        <img src="images/photo1.png" alt="photo1" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                        <p data-key="expoeaji_photo1_text">La photographie est une compétence importante qui m'aide à garder mes souvenirs clairs et vivants, et plus important encore, qui me permet de partager avec d'autres le bonheur et la beauté que j'ai vécue. Avec mes photos, j'espere pouvoir vous emmener jusqu'à la captivante partie occidentale de la Chine, un endroit qui m'a vraiment fascine en 2023.
                            <br><br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-- JANICE HE</p>
                    </div>
                    <div class="detail-card" role="group" aria-label="Photo Jules HEUZE">
                        <img src="images/photo4.png" alt="photo2" style="max-width:100%; height:auto; display:block; margin:0 auto;"> 
                        <p data-key="expoeaji_photo2_text">Etudiant à Ivry sur Seine, de par mes deux parents architectes, je me suis rapidement tourné vers la photo d'architecture, en particulier la photo des grands ensembles et bâtiments de banlieues, des pépites architecturales quel on oublie souvent que j'ai choisi de mettre en lumière. 
                            <br><br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;--Jules HEUZE</p>
                    </div>
                    <div class="detail-card" role="group" aria-label="Photo MBY">
                        <img src="images/photo3.png" alt="photo3" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                        <p data-key="expoeaji_photo3_text">Mon art n'est pas specialement engagé, j'aime juste partager mes ceuvres avec le public et entendre les differentes interprétations que peuvent avoir les gens sur une meme toile. 
                            <br><br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-- MBY</p>
                    </div>
                    <div class="detail-card" role="group" aria-label="Photo CLARYSSE">
                        <img src="images/photo2.png" alt="photo4" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                        <p data-key="expoeaji_photo4_text">Étant en contact avec la peinture depuis petite, ça a vite été une passion à côté de l'école. Les techniques sont infinies et les corps à peindre sont tous uniques alors rien ne se ressemble.
                            <br><br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-- CLARYSSE</p>
                    </div>
                </div>
            </div>
                

            <!-- 第四个活动内容 Le contenu de la quatrième activité -->
                    <div class="research-content" id="food" role="tabpanel" aria-labelledby="food-tab">
    <h3 data-key="dinner_title">Concours du Dîner 2024</h3>
    <p data-key="dinner_description">Activité de préparation de dîners du Nouvel An créatifs par des étudiants à l'étranger. Chaque plat reflète le goût de la maison et la mémoire culturelle, mettant en valeur le partage des traditions et la créativité culinaire des étudiants.</p>

    <div class="research-stats" role="group" aria-label="Statistiques du concours du dîner">
        <div class="stat-item">
            <span class="number">86</span>
            <span class="label" data-key="dinner_stat_dishes_label">Plats participants</span>
        </div>
        <div class="stat-item">
            <span class="number">11</span>
            <span class="label" data-key="dinner_stat_students_label">Étudiants participants</span>
        </div>
        <div class="stat-item">
            <span class="number">1187</span>
            <span class="label" data-key="dinner_stat_votes_label">Nombre total de votes</span>
        </div>
    </div>

    <div class="research-details">
        <div class="detail-card" role="group" aria-label="Photo Food1">
            <img src="images/Food1.png" alt="Food1" style="max-width:100%; height:auto; display:block; margin:0 auto;">
            <p data-key="dinner_photo1_text">À tous les matins d’efforts de l’an passé et à toutes les nuits de douceur.</p>
        </div>
        <div class="detail-card" role="group" aria-label="Photo Food2">
            <img src="images/Food2.jpg" alt="Food2" style="max-width:100%; height:auto; display:block; margin:0 auto;">
            <p data-key="dinner_photo2_text">Les étudiants partagent un dîner du Nouvel An mêlant saveurs du Nord et du Sud, créant une grande famille de bonheur.</p>
        </div>
        <div class="detail-card" role="group" aria-label="Photo Food3">
            <img src="images/Food3.jpg" alt="Food3" style="max-width:100%; height:auto; display:block; margin:0 auto;">
            <p data-key="dinner_photo3_text">Après six ans loin de chez soi, chaque dîner du Nouvel An devient un moment précieux, éveillant la nostalgie et le désir de se retrouver en famille.</p>
        </div>
        <div class="detail-card" role="group" aria-label="Photo Food4">
            <img src="images/Food4.jpg" alt="Food4" style="max-width:100%; height:auto; display:block; margin:0 auto;">
            <p data-key="dinner_photo4_text">Une grande fusion de cuisines. Champagne et coupes brillantes, la nuit du Nouvel An s’éternise.</p>
        </div>
    </div>
</div>

            <!-- 第五个活动内容 Le contenu de la cinquième activité -->
<div class="research-content" id="basket" role="tabpanel" aria-labelledby="basket-tab">
    <h3 data-key="basket_title">1ère édition du tournoi de basketball<br>Université Paris-Saclay (UPS)</h3>
    <p data-key="basket_description">Sur le terrain, ils se battent avec énergie, chaque mouvement témoignant de leur passion pour le basketball. Qu'il s'agisse de la coordination lors des transitions offense-défense ou du tir décisif dans les dernières secondes, tout reflète la compétence et l'entente de l'équipe.</p>

    <div class="research-stats" role="group" aria-label="Statistiques du tournoi de basketball">
        <div class="stat-item">
            <span class="number">New Storm</span>
            <span class="label" data-key="basket_champion_label">Champion</span>
        </div>
        <div class="stat-item">
            <span class="number">GIF Warriors</span>
            <span class="label" data-key="basket_second_label">Deuxième place</span>
        </div>
        <div class="stat-item">
            <span class="number">Group Chat 10</span>
            <span class="label" data-key="basket_third_label">Troisième place</span>
        </div>
    </div>

    <div class="research-details">
        <div class="detail-card" role="group" aria-label="Photo basket1">
            <img src="images/basket1.jpg" alt="basket1" style="max-width:100%; height:auto; display:block; margin:0 auto;">
            <p data-key="basket_photo1_text">Shot décisif</p>
        </div>
        <div class="detail-card" role="group" aria-label="Photo basket2">
            <img src="images/basket2.jpg" alt="basket2" style="max-width:100%; height:auto; display:block; margin:0 auto;">
            <p data-key="basket_photo2_text">Élaboration de la tactique</p>
        </div>
        <div class="detail-card" role="group" aria-label="Photo basket3">
            <img src="images/basket3.jpg" alt="basket3" style="max-width:100%; height:auto; display:block; margin:0 auto;">
            <p data-key="basket_photo3_text">Combat pour le rebond</p>
        </div>
        <div class="detail-card" role="group" aria-label="Photo basket4">
            <img src="images/basket4.jpg" alt="basket4" style="max-width:100%; height:auto; display:block; margin:0 auto;">
            <p data-key="basket_photo4_text">Motiver l'équipe</p>
        </div>
    </div>
</div>

            <!-- 第六个活动内容 Le contenu de la sixième activité -->
<div class="research-content" id="qiankun" role="tabpanel" aria-labelledby="qiankun-tab">
    <h3 data-key="qk_title">Exposition « QIAN KUN » 2023</h3>
    <p data-key="qk_intro">Dans cette exposition d'art, vous entrerez dans le monde oriental de ces plus de 20 artistes chinois et français. Ils démontrent leur compréhension de la philosophie orientale ancienne sous diverses formes artistiques. À travers leurs œuvres, vous réapprendrez à comprendre la nature, le monde et l'univers.</p>

    <div class="research-stats" role="group" aria-label="Statistiques de l'exposition QIAN KUN">
        <div class="stat-item">
            <span class="number">2</span>
            <span class="label" data-key="qk_stat_duration_label">Durée</span>
        </div>
        <div class="stat-item">
            <span class="number">14</span>
            <span class="label" data-key="qk_stat_program_label">Programme total</span>
        </div>
        <div class="stat-item">
            <span class="number">22</span>
            <span class="label" data-key="qk_stat_artist_label">Artiste</span>
        </div>
    </div>

    <div class="research-details">
        <div class="detail-card" role="group" aria-label="Souffle et Grâce">
            <h4 data-key="qk_section1_title">Souffle et Grâce</h4>
            <img src="images/Modern Self1.png" alt="Modern Self1" style="max-width:100%; height:auto; display:block; margin:0 auto;">
            <p data-key="qk_section1_text">La danse devient souffle et élégance, un dialogue entre vie et fragilité humaine, révélant l’éternel cycle de l’existence.</p>
        </div>
        <div class="detail-card" role="group" aria-label="Rituel et Sérénité 1">
            <h4 data-key="qk_section2_title">Rituel et Sérénité</h4>
            <img src="images/Modern Self2.png" alt="Modern Self2" style="max-width:100%; height:auto; display:block; margin:0 auto;">
            <p data-key="qk_section2_text">Une expérience immersive de la cérémonie du thé, offrant un moment de méditation et symbolisant l’acceptation paisible du cycle de la vie.</p>
        </div>
        <div class="detail-card" role="group" aria-label="Rituel et Sérénité 2">
            <h4 data-key="qk_section3_title">Rituel et Sérénité</h4>
            <img src="images/Modern Self3.png" alt="Modern Self3" style="max-width:100%; height:auto; display:block; margin:0 auto;">
            <p data-key="qk_section3_text">Une expérience immersive de la cérémonie du thé, offrant un moment de méditation et symbolisant l’acceptation paisible du cycle de la vie.</p>
        </div>
        <div class="detail-card" role="group" aria-label="Probiotics Treatment">
            <h4 data-key="qk_section4_title">Probiotics Treatment</h4>
            <img src="images/Modern Self4.png" alt="Modern Self4" style="max-width:100%; height:auto; display:block; margin:0 auto;">
            <p data-key="qk_section4_text">Developing beneficial bacterial treatments to boost coral immune systems and resistance to bleaching.</p>
        </div>
    </div>
</div>
</div>
        </div>
    </section>

    <!-- ===================== 论坛部分 Section Forum ===================== -->

    <section id="equipment" class="fade-in">
        <h2 class="section-title" data-key="inspiration_title">Inspiration Collective</h2>
        <div class="equipment-section">
            <div class="equipment-categories">

                <!--第一个论坛部分 Le premier partie du forum -->
                <div class="equipment-category">
                    <span class="category-icon">🎓</span>
                    <h3>Université Paris 8 – Portraits & Histoires de disciplines</h3>
                    <p>
                        Une série éditoriale dédiée aux parcours, aux disciplines et aux expériences
                        réelles des étudiants et anciens étudiants de l’Université Paris 8.
                    </p>
                    <ul class="equipment-list">
                        <li>
                            <span>Format</span>
                            <span class="equipment-spec">Interviews & témoignages écrits</span>
                        </li>
                        <li>
                            <span>Participants</span>
                            <span class="equipment-spec">Étudiants et alumni de Paris 8</span>
                        </li>
                        <li>
                            <span>Thématiques</span>
                            <span class="equipment-spec">Disciplines, parcours, vie académique</span>
                        </li>
                        <li>
                            <span>Langue</span>
                            <span class="equipment-spec">Français / Chinois</span>
                        </li>
                    </ul>
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="number">∞</span>
                            <span class="label">Histoires à partager</span>
                        </div>
                        <div class="category-stat">
                            <span class="number">100%</span>
                            <span class="label">Voix authentiques</span>
                        </div>
                    </div>
                </div>


                <!--第二个论坛部分 Le deuxième partie du forum -->
                <div class="equipment-category">
                    <span class="category-icon">💼</span>
                    <h3>Plateforme nationale pour l’emploi des talents formés à l’étranger – Session France 2025</h3>
                    <p>
                        Un événement dédié à la mise en relation entre les talents chinois en France
                        et les employeurs en Chine, organisé sur la plateforme nationale de l’emploi
                        des talents formés à l’étranger.
                    </p>
                    <ul class="equipment-list">
                        <li>
                            <span>Organisateurs</span>
                            <span class="equipment-spec">
                                Centre de services des études à l’étranger (CSCSE) & Service éducatif de l’Ambassade de Chine en France
                            </span>
                        </li>
                        <li>
                            <span>Période</span>
                            <span class="equipment-spec">26 octobre – 25 novembre 2025</span>
                        </li>
                        <li>
                            <span>Public ciblé</span>
                            <span class="equipment-spec">Étudiants et talents chinois en France</span>
                        </li>
                        <li>
                            <span>Format</span>
                            <span class="equipment-spec">Plateforme en ligne nationale</span>
                        </li>
                    </ul>
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="number">1</span>
                            <span class="label">Plateforme nationale</span>
                        </div>
                        <div class="category-stat">
                            <span class="number">30+</span>
                            <span class="label">Jours de recrutement</span>
                        </div>
                    </div>
                </div>


                <!--第三个论坛部分 Le troisième partie du forum -->
                <div class="equipment-category">
                    <span class="category-icon">🎨</span>
                    <h3 data-key="artforum_title">Exposition artistique transnationale et interculturelle</h3>
                    <p data-key="artforum_description">Découvrez les projets curatoriaux de jeunes artistes internationaux et échangez avec eux lors de conférences, sessions Q&A et tables rondes interactives.</p>
                    <ul class="equipment-list">
                        <li>
                            <span data-key="artforum_organizers_label">Organisateurs</span>
                            <span class="equipment-spec" data-key="artforum_organizers_value">ART CSSA et UCEC Paris 8</span>
                        </li>
                        <li>
                            <span data-key="artforum_format_label">Format</span>
                            <span class="equipment-spec" data-key="artforum_format_value">Diffusion en direct via Tencent Meeting</span>
                        </li>
                        <li>
                            <span data-key="artforum_date_label">Date</span>
                            <span class="equipment-spec" data-key="artforum_date_value">2 juillet 2023 （16h - 18h）</span>
                        </li>
                        <li>
                            <span data-key="artforum_contact_label">Contact</span>
                            <span class="equipment-spec" data-key="artforum_contact_value">Wechat:ARTCSSA</span>
                        </li>
                    </ul>
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="number">5</span>
                            <span class="label" data-key="artforum_speakers_label">Intervenants</span>
                        </div>
                        <div class="category-stat">
                            <span class="number">47</span>
                            <span class="label" data-key="artforum_associated_label">Organisateurs associés</span>
                        </div>
                    </div>
                </div>

                <!--第四个论坛部分 Le quatrième partie du forum -->
                <div class="equipment-category">
                    <span class="category-icon">☯</span>
                    <h3 data-key="qk2_title">Exposition « QIAN KUN » 2023</h3>
                    <p data-key="qk2_description">Dans cette exposition d'art, vous entrerez dans le monde oriental de ces plus de 20 artistes chinois et français. Ils démontrent leur compréhension de la philosophie orientale ancienne sous diverses formes artistiques. À travers leurs œuvres, vous réapprendrez à comprendre la nature, le monde et l'univers.</p>
                    <ul class="equipment-list">
                        <li>
                            <span data-key="qk2_organizers_label">Organisateurs</span>
                            <span class="equipment-spec" data-key="qk2_organizers_value">Association Esthétique de l’Est et UCEC Paris 8</span>
                        </li>
                        <li>
                            <span data-key="qk2_reservation_label">Réservation</span>
                            <span class="equipment-spec" data-key="qk2_reservation_value">Gratuit - Réservation conseillée</span>
                        </li>
                        <li>
                            <span data-key="qk2_address_label">Adresse</span>
                            <span class="equipment-spec">24 Avenue Porte de Montmartre, 75018 Paris</span>
                        </li>
                        <li>
                            <span data-key="qk2_contact_label">Contact</span>
                            <span class="equipment-spec">esthetique_est@yahoo.com</span>
                        </li>
                    </ul>
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="number" data-key="qk2_dates">25~26/02/2023</span>
                            <span class="label" data-key="qk2_dates_label">Dates</span>
                        </div>
                        <div class="category-stat">
                            <span class="number" data-key="qk2_hours">10h - 18h</span>
                            <span class="label" data-key="qk2_hours_label">Horaires</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===================== 联系我们部分 Section Contact ===================== -->
    <section id="contact" class="fade-in">
        <h2 class="section-title" data-key="contact_title">Un petit message, une grande rencontre</h2>
        <div class="contact-container">
            <div class="contact-info">
                <h3 data-key="contact_team">L’équipe UCEC Paris 8</h3>
                <div class="contact-details">

                    <!-- ===邮箱 Email=== -->
                    <div class="contact-item">
                        <div class="contact-icon">📧</div>
                        <div class="contact-text">
                            <div class="contact-label" data-key="contact_email_label">E-mail</div>
                            <div class="contact-value">paris8.ucec@gmail.com</div>
                        </div>
                    </div>

                    <!-- ===电话 Phone=== -->
                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <div class="contact-text">
                            <div class="contact-label" data-key="contact_phone_label">Téléphone</div>
                            <div class="contact-value">+33 7 84 95 12 72</div>
                        </div>
                    </div>

                    <!-- ===地址 Address=== -->
                    <div class="contact-item">
                        <div class="contact-icon">🏢</div>
                        <div class="contact-text">
                            <div class="contact-label" data-key="contact_address_label">Adresse</div>
                            <div class="contact-value">Université Paris 8 Vincennes - Saint-Denis<br>2 Rue de la
                                Liberté, 93200 Saint-Denis</div>
                        </div>
                    </div>

                    <!-- ===服务时间 Service Hours=== -->
                    <div class="contact-item">
                        <div class="contact-icon">⏰</div>
                        <div class="contact-text">
                            <div class="contact-label" data-key="contact_hours_label">Horaires de service</div>
                            <div class="contact-value" style="white-space: pre-line;" data-key="contact_hours_value">Du lundi au vendredi : 9h00 – 18h00<br>Service en ligne : disponible 7j/7</div>
                        </div>
                    </div>
                </div>

                <!-- ===具体位置 Map=== -->
                <div class="research-station-map">
                    <div class="map-header" data-key="contact_map_header">Localisation de l’Association</div>
                    <div class="map-placeholder" style="overflow: hidden; border-radius: 12px;">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2621.777812229658!2d2.3615396156743243!3d48.945541879295756!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66b707b3f2d3f%3A0x91b5d0b8e5343f8c!2sUniversit%C3%A9%20Paris%208%20Vincennes%20-%20Saint-Denis!5e0!3m2!1sfr!2sfr!4v1700000000000!5m2!1sfr!2sfr"
                            width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>
                    <div class="station-coordinates" style="white-space: pre-line;" data-key="contact_map_coordinates">
                        <strong>Adresse :</strong> 2 Rue de la Liberté, 93526 Saint-Denis, France<br>
                        <strong>Accès :</strong> Métro Ligne 13 – Saint-Denis Université
                    </div>
                </div>
                
                
            </div>


            <!-- ===站内信联系表单 Contact Form=== -->
            <form class="contact-form" action="send-mail.php" method="POST" enctype="multipart/form-data">

                <!-- 联系人姓名 Contact Name -->
                <div class="form-group">
                    <label for="name" data-key="contactform_name_label">Nom</label>
                    <input type="text" id="name" name="name" placeholder="Ex: John Doe" data-key="contactform_name_placeholder" required>
                </div>

                <!-- 联系人邮箱 Contact Email -->
                <div class="form-group">
                    <label for="email" data-key="contactform_email_label">Email</label>
                    <input type="email" id="email" name="email" placeholder="example@example.com" data-key="contactform_email_placeholder" aria-describedby="email" required>
                </div>

                <!-- 联系人电话 Contact Phone -->
                <div class="form-group">
                    <label for="phone" data-key="contactform_phone_label">Téléphone</label>
                    <input type="text" id="phone" name="phone" placeholder="+33 x xx xx xx xx" data-key="contactform_phone_placeholder" required>
                </div>

                <!-- 联系人机构 Contact Organization -->
                <div class="form-group">
                    <label for="organization" data-key="contactform_org_label">Institution / Organisation</label>
                    <input type="text" id="organization" name="organization" placeholder="Institution / Organisation" data-key="contactform_org_placeholder" required>
                </div>

                <!-- 联系人需求类型 Contact Type of Inquiry -->
                <div class="form-group">
                    <label for="type" data-key="contactform_type_label">Type de demande</label>
                    <select id="type" name="type" required>
                    <option value="" data-key="contactform_type_option_default">Sélectionnez un type</option>
                    <option value="Demande de collaboration" data-key="contactform_type_option_collab">Demande de collaboration</option>
                    <option value="Question administrative" data-key="contactform_type_option_admin">Question administrative</option>
                    <option value="Conseil académique" data-key="contactform_type_option_academic">Conseil académique</option>
                    <option value="Autre" data-key="contactform_type_option_other">Autre</option>
                    </select>
                </div>

                <!-- 联系人留言 Contact Message -->
                <div class="form-group">
                    <label for="message" data-key="contactform_message_label">Message</label>
                    <textarea id="message" name="message" rows="6" placeholder="Mettre votre message ici" data-key="contactform_message_placeholder" required></textarea>
                </div>

                <!-- 联系人附件 Contact Attachment -->
                <div class="form-group">
                    <label for="attachment" data-key="contactform_attachment_label">Pièce jointe</label>
                    <input type="file" id="attachment" name="attachment" data-key="contactform_attachment_placeholder">
                </div>

                <button type="submit" class="dive-btn" data-key="contactform_submit">Envoyer le message</button>
            </form>

            
        </div>
    </section>
</main>

    <footer>
        <div class="footer-content">
            <div class="footer-main">
                <div class="logo-footer">
                    <img src="images/LOGO-PARIS8.jpg" alt="UCEC Paris 8 Logo" class="logo-img">
                <span class="logo-text" data-key="title">UCEC PARIS 8</span>
                </div>

                <p class="footer-description" data-key="footerDescription">
                    Union des chercheurs et des étudiants chinois est une association fondée en 2015, réunissant des chercheurs et
étudiants chinois inscrits à l’Université Paris 8.
                </p>

                <!-- show number -->
                <!-- <div class="footer-stats">
                    <div class="footer-stat">
                        <span class="number">127</span>
                        <span class="label">Species Discovered</span>
                    </div>
                    <div class="footer-stat">
                        <span class="number">18</span>
                        <span class="label">Years Research</span>
                    </div>
                    <div class="footer-stat">
                        <span class="number">12</span>
                        <span class="label">Ocean Expeditions</span>
                    </div>
                </div> -->

                <div class="social-links">
                    <!-- Instagram -->
  <a href="https://www.instagram.com/ucec_parisviii?igsh=YTIzbW40cGdlb3hl" target="_blank" aria-label="Instagram">
    <i class="fab fa-instagram" style="font-size:22px;"></i>
  </a>
                    <!-- WeChat -->
  <a href="https://mp.weixin.qq.com/s/prTDg62Rr15yQLfPmsPPuw" target="_blank" aria-label="WeChat">
    <i class="fab fa-weixin" style="font-size:22px;" ></i>
  </a>
                    <!-- Email -->
  <a href="mailto:UCEC-Paris8@outlook.com" target="_blank" aria-label="Email">
    <i class="fas fa-envelope"></i>
  </a>

                </div>
            </div>

            <!-- 页脚赞助部分 Partners Section -->
            <div class="footer-section">
                <h3 data-key="partnershipLinks">Partenaires & Sponsors</h3>
                <ul>
                    <li><a href="https://www.asso-ede.com/" target="_blank" rel="noopener noreferrer">Association Esthétique de l'Est</a></li>
                    <li><a href="https://www.instagram.com/asso.mugua/" target="_blank" rel="noopener noreferrer">Association Mugua</a></li>
                    <li><a href="https://www.instagram.com/artcssa/" target="_blank" rel="noopener noreferrer">ART CSSA</a></li>
                    <li><a href="https://www.facebook.com/UCECParisSud/?locale=zh_CN" target="_blank" rel="noopener noreferrer">UCEC-UPS</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <div class="footer-newsletter">
                    <div class="newsletter-title" data-key="newsletter_title">Informations de l'Ambassade</div>
                    <p class="newsletter-text" data-key="newsletter_text">
                        Restez informé des dernières activités, services et actualités.
                    </p>
                    <button type="button" class="newsletter-btn" data-key="newsletter_btn" onclick="window.open('https://fr.china-embassy.gov.cn/', '_blank')">
                        Visiter l'Ambassade de Chine en France
                    </button>
                    
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p data-key="footer_text">🌊 &copy; Favoriser l’échange culturel et académique entre étudiants chinois et européens 🌊
                Provided by <a href="paris8.ucec@gmail.com" rel="nofollow noopener" data-key="footer_link">© 2025 UCEC Paris 8</a> Tous
                droits réservés</p>
        </div>
    </footer>
    <!-- 报名活动 inscription modal-->
    <div id="modal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h2>Formulaire d'inscription</h2>
            <form id="inscription-form">
                <div class="form-inscription-group">
                <label for="nom" class="sr-only">Nom</label>
                <input type="text" id="nom" name="nom" placeholder="Nom" required>
                </div>

                <div class="form-inscription-group">
                <label for="prenom" class="sr-only">Prénom</label>
                <input type="text" id="prenom" name="prenom" placeholder="Prénom" required>
                </div>

                <div class="form-inscription-group">
                <label for="email" class="sr-only">Email</label>
                <input type="email" id="email" name="email" placeholder="Votre e-mail" aria-describedby="email" required>
                </div>

                <div class="form-inscription-group">
                <label for="telephone" class="sr-only">Téléphone</label>
                <input type="text" id="telephone" name="telephone" placeholder="Téléphone">
                </div>

                <div class="form-inscription-group">
                <label for="id_event" class="sr-only">Événement</label>
                <select id="id_event" name="id_event" required>
                    <option value="">-- Sélectionnez un événement --</option>
                    <?php foreach($events as $ev): 
                        // 查询当前活动报名人数 chercher le nombre d'inscriptions pour l'événement actuel
                        $stmt = $pdo->prepare("SELECT COUNT(*) FROM inscription WHERE id_event = ?");
                        $stmt->execute([$ev['id_event']]);
                        $nombre_inscrits = (int)$stmt->fetchColumn();

                        $full = $ev['capacite'] > 0 && $nombre_inscrits >= $ev['capacite'];
                    ?>
                        <option value="<?= htmlspecialchars($ev['id_event']) ?>" <?= $full ? 'disabled' : '' ?>>
                            <?= htmlspecialchars($ev['titre']) ?> <?= $full ? '(Complet)' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Valider</button>
            </form>
            <div id="message-modal"></div>
        </div>
    </div>



    <script>
    const modal = document.getElementById('modal');
    document.getElementById('openModal').onclick = () => modal.style.display = 'flex';
    document.getElementById('closeModal').onclick = () => modal.style.display = 'none';
    window.onclick = (e) => { if(e.target === modal) modal.style.display = 'none'; };

    document.getElementById('inscription-form').addEventListener('submit', function(e){
        e.preventDefault();
        const formData = new FormData(this);
        
        fetch('inscription.php', { method: 'POST', body: formData })
        .then(res => res.text())
        .then(data => {
            document.getElementById('message-top').innerHTML = data;
            document.getElementById('message-modal').innerHTML = data;
            if (data.includes('réussie')) this.reset();
        })
        .catch(err => {
            document.getElementById('message-top').innerHTML = "<p class='error'>Erreur : "+err+"</p>";
        });
    });
    </script>

    <script>
   document.addEventListener('DOMContentLoaded', function() {
const btnMenu = document.querySelector('.accessibility-main-btn');
const menu = document.querySelector('.accessibility-menu');
const body = document.body;
const textElements = document.querySelectorAll('h4, h5, h6, p, li, button, a, input, select, textarea');


// 缓存初始字体大小，避免每次点击都重新计算 constantes de la taille de police initiale
const initialFontSizes = Array.from(textElements).map(el => parseFloat(getComputedStyle(el).fontSize));

// 字体缩放控制 control de l'agrandissement de la police
let fontLevel = 0;
const maxLevel = 4;
const minLevel = -2;

const btnIncrease = document.getElementById('font-increase');
const btnDecrease = document.getElementById('font-decrease');

function adjustFont() {
    textElements.forEach((el, i) => {
        el.style.fontSize = (initialFontSizes[i] + fontLevel * 2) + 'px';
    });
}

function updateFontButtons() {
    btnIncrease.disabled = fontLevel >= maxLevel;
    btnDecrease.disabled = fontLevel <= minLevel;
    btnIncrease.classList.toggle('disabled', fontLevel >= maxLevel);
    btnDecrease.classList.toggle('disabled', fontLevel <= minLevel);
}

btnIncrease.addEventListener('click', () => {
    if (fontLevel < maxLevel) {
        fontLevel++;
        adjustFont();
        updateFontButtons();
    }
});

btnDecrease.addEventListener('click', () => {
    if (fontLevel > minLevel) {
        fontLevel--;
        adjustFont();
        updateFontButtons();
    }
});

// 初始化按钮状态 initialisation de l'état des boutons
updateFontButtons();

// 小人菜单显示/隐藏逻辑 logique d'affichage/masquage du menu accessibilité
btnMenu.addEventListener('click', e => {
    e.stopPropagation();
    const isHidden = menu.getAttribute('aria-hidden') === 'true';
    menu.setAttribute('aria-hidden', !isHidden);
    menu.style.display = isHidden ? 'block' : 'none';
});

menu.addEventListener('click', e => e.stopPropagation());

document.addEventListener('click', () => {
    menu.setAttribute('aria-hidden', 'true');
    menu.style.display = 'none';
});

// 去动画模式 toggle mode sans animation
const btnReduceMotion = document.getElementById('reduce-motion');
btnReduceMotion.addEventListener('click', () => {
    body.classList.toggle('reduce-motion');
});


});

    </script>



    <script src="UCEC-Paris8.js"></script>
    <script src="theme-toggle.js"></script>



</body>

</html>