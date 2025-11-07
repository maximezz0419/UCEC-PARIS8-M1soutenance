<?php
// index.php
require 'config.php'; // 这里假设你有 config.php 配置数据库连接

// 查询所有活动，并包含容量
$events = $pdo->query("SELECT id_event, titre, capacite FROM evenement ORDER BY date_debut ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCEC-Paris8</title>
    <!-- <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="UCEC-Paris8.css" rel="stylesheet">
</head>

<body>
    <div id="underwater-bg"></div>

    <nav id="navbar">
        <div class="nav-container">
            <a href="#home" class="logo-container">
                <img src="images/LOGO-PARIS8.jpg" alt="UCEC Paris 8 Logo" class="logo-img">
                <span class="logo-text" data-key="title">UCEC PARIS 8</span>
            </a>


            <div class="mobile-menu-toggle" id="mobile-toggle">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="nav-menu" id="nav-menu">
                <ul>
                    <li><a href="#home" data-key="home">ACCUEIL</a></li>
                    <li><a href="#about" data-key="about">À PROPOS</a></li>
                    <li><a href="#research" data-key="activities">ACTIVITÉS</a></li>
                    <li><a href="#equipment" data-key="forums">FORUMS</a></li>
                    <li><a href="#contact" data-key="contact">CONTACT</a></li>
                    <li><a href="#" id="openModal" class="register-btn">Inscription</a></li>
                    <li><a href="#" id="lang-toggle">🇨🇳</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div id="message-top"></div>

    <section id="home" class="hero">
    <div class="hero-content">
    <h1 class="ink-premium-title" data-key="title">UCEC PARIS 8</h1>
        <p class="subtitle" data-key="subtitle">
            Union des Chercheurs et des Étudiants Chinois à Paris VIII
        </p>
    </div>

    <!-- SVG 滤镜定义：水墨晕染效果 -->
    <svg width="0" height="0">
        <filter id="ink-blur">
            <!-- 模糊墨迹 -->
            <feTurbulence type="fractalNoise" baseFrequency="0.015" numOctaves="3" result="noise"/>
            <feDisplacementMap in="SourceGraphic" in2="noise" scale="12" />
            <feGaussianBlur stdDeviation="1.2" result="blur"/>
            <feBlend in="SourceGraphic" in2="blur" mode="multiply" />
        </filter>
    </svg>

        <a href="#about" class="scroll-btn">
            <div class="scroll-btn-inner">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M7 13l5 5 5-5M7 6l5 5 5-5" />
                </svg>
            </div>
        </a>
    </section>

    <section id="about" class="fade-in">
        <h2 class="section-title" data-key="about_section_title">Explorez Notre Univers</h2>
        <div class="about-section">
            <div class="about-hero">
                <h3 data-key="about_slogan">Échanger · Soutenir · Avancer</h3>
                <p class="about-description" data-key="about_description">
                    L’Union des Chercheurs et des Étudiants Chinois à Paris VIII (UCEC Paris 8) est une association
                    dynamique qui s’engage à bâtir un pont entre les échanges académiques et culturels sino-européens.
                    Notre association organise des conférences, ateliers et activités culturelles pour
                    enrichir la vie universitaire. Nous proposons aussi des sessions de sensibilisation à la prévention
                    des fraudes téléphoniques, accompagnons les étudiants dans leurs démarches administratives et
                    offrons un soutien psychologique. Nous veillons enfin à créer un environnement inclusif et
                    accessible, favorisant l’intégration et l’épanouissement de chaque étudiant.
                </p>
            </div>
    
            <div class="about-grid">
    
                <div class="about-card">
                    <span class="about-card-icon">🌏</span>
                    <h4 data-key="about_card1_title">Échanges Sino-Européens</h4>
                    <p data-key="about_card1_text">
                        Nous organisons des séminaires et ateliers entre l’Université Paris 8 et ses partenaires, 
                        favorisant à la fois les échanges académiques et culturels pour enrichir l’expérience des étudiants.
                    </p>
                </div>
            
                <div class="about-card">
                    <span class="about-card-icon">📚</span>
                    <h4 data-key="about_card2_title">Accompagnement Étudiant</h4>
                    <p data-key="about_card2_text">
                        Nous aidons les étudiants dans leurs démarches administratives, proposons un soutien psychologique 
                        et partageons des conseils pratiques pour une vie universitaire réussie.
                    </p>
                </div>
            
                <div class="about-card">
                    <span class="about-card-icon">🤝</span>
                    <h4 data-key="about_card3_title">Inclusion et Solidarité</h4>
                    <p data-key="about_card3_text">
                        Nous œuvrons pour un environnement accessible et inclusif, en soutenant tous les étudiants, 
                        y compris ceux avec des besoins spécifiques, pour favoriser leur intégration et épanouissement.
                    </p>
                </div>
            
            </div>
            
    
            <div class="achievements-grid">
    
                <div class="achievement-item">
                    <div class="achievement-number">55</div>
                    <div class="achievement-label" data-key="achievement_members">Membres Totals</div>
                </div>
            
                <div class="achievement-item">
                    <div class="achievement-number">27</div>
                    <div class="achievement-label" data-key="achievement_events">Événements Organisés</div>
                </div>
            
                <div class="achievement-item">
                    <div class="achievement-number">426</div>
                    <div class="achievement-label" data-key="achievement_students">Étudiants Accompagnés</div>
                </div>
            
                <div class="achievement-item">
                    <div class="achievement-number">16</div>
                    <div class="achievement-label" data-key="achievement_workshops">Visites & Ateliers</div>
                </div>
            
            </div>
            
        </div>
    </section>
    

    <section id="research" class="research-section fade-in">
        <div class="research-container">
            <div class="research-sidebar">
                <button class="research-tab active" data-tab="ucec-credit">Activités pratiques et crédits officiels <br>Univ-Paris8 2025</button>
                <button class="research-tab" data-tab="zhongqiu">zhongqiu daitianxie</button>
                <button class="research-tab" data-tab="expoeaji">Exposition <br>Échange artistique jeunesse et interculturels 2024</button>
                <button class="research-tab" data-tab="food">Concours du Dîner <br>Nouvel An 2024</button>
                <button class="research-tab" data-tab="basket">Tournoi de basket<br>1ère édition 2023</button>
                <button class="research-tab" data-tab="qiankun">Exposition <br>« QIAN KUN » 2023</button>
            </div>

            <div class="research-content-area">
                <div class="research-content active" id="ucec-credit">
                    <h3>UCEC-Paris8 lance officiellement le système d’activités pratiques et d’échange de crédits</h3>
                    <p>En 2025, l’UCEC-Paris8 et le Service de la vie étudiante ont officiellement lancé un mécanisme d’activités pratiques et d’échange de crédits, afin d’encourager les étudiants chinois de Paris 8 à s’impliquer dans le bénévolat et à faire reconnaître leurs engagements dans leur parcours académique.</p>

                    <div class="research-stats">
                        <div class="stat-item">
                            <span class="label">Plus d’informations : </span>
                                <a href="https://mp.weixin.qq.com/s/FoForiKNLNM-XjIe2uY11g" target="_blank" rel="noopener noreferrer">Cliquez ici</a>
                        </div>
                    </div>
<br>
                    <h4>Retour sur l’événement👇</h4>

                    <div class="research-details">
                        <div class="detail-card">
                            <h4>Soirée des Lanternes</h4>
                            <img src="images/activite1.jpg" alt="activite1" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                        </div>
                        <div class="detail-card">
                            <h4>Activité universitaire</h4>
                            <img src="images/activite2.jpg" alt="activite2" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                        </div>
                    </div>
                </div>

                <div class="research-content" id="zhongqiu">
                    <h3>中秋<br>待填写</h3>
                    <p>文字介绍 待填写</p>

                    <div class="research-stats">
                        <div class="stat-item">
                            <span class="number">xx</span>
                            <span class="label">xx</span>
                        </div>
                        <div class="stat-item">
                            <span class="number">xx</span>
                            <span class="label">xx</span>
                        </div>
                        <div class="stat-item">
                            <span class="number">xx</span>
                            <span class="label">xx</span>
                        </div>
                    </div>

                    <div class="research-details">
                        <div class="detail-card">
                            <img src="images/zhongqiu1.jpg" alt="zhongqiu1" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                            <p>xx</p>
                        </div>
                        <div class="detail-card">
                            <img src="images/zhongqiu2.jpg" alt="zhongqiu2" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                            <p>xx</p>
                        </div>
                        <div class="detail-card">
                            <img src="images/zhongqiu3.jpg" alt="zhongqiu3" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                            <p>xx</p>
                        </div>
                        <div class="detail-card">
                            <img src="images/zhongqiu4.jpg" alt="zhongqiu4" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                            <p>xx</p>
                        </div>
                    </div>
                </div>

                <div class="research-content" id="expoeaji">
                        <h3>Une expo par des jeunes, pour des jeunes et avec des jeunes</h3>
                        <p>Un espace de jeunesse, <br>un art sans frontières, <br>nous ne parlons que de ce que nous aimons.</p>
                    
                        <div class="research-stats">
                            <div class="stat-item">
                                <span class="number">22/04/2024</span>
                                <span class="label">Date</span>
                            </div>
                            <div class="stat-item">
                                <span class="number">12h~20h</span>
                                <span class="label">Horaires</span>
                            </div>
                        </div>
                    
                        <div class="research-details">
                            <div class="detail-card">
                                <img src="images/photo1.png" alt="photo1" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                                <p>La photographie est une compétence importante qui m'aide à garder mes souvenirs clairs et vivants, et plus important encore, qui me permet de partager avec d'autres le bonheur et la beauté que j'ai vécue. Avec mes photos, j'espere pouvoir vous emmener jusqu'à la captivante partie occidentale de la Chine, un endroit qui m'a vraiment fascine en 2023.
                                    <br><br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-- JANICE HE</p>
                            </div>
                            <div class="detail-card">
                                <img src="images/photo4.png" alt="photo2" style="max-width:100%; height:auto; display:block; margin:0 auto;"> 
                                <p>Etudiant à Ivry sur Seine, de par mes deux parents architectes, je me suis rapidement tourné vers la photo d'architecture, en particulier la photo des grands ensembles et bâtiments de banlieues, des pépites architecturales quel on oublie souvent que j'ai choisi de mettre en lumière. 
                                    <br><br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;--Jules HEUZE</p>
                            </div>
                            <div class="detail-card">
                                <img src="images/photo3.png" alt="photo3" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                                <p>Mon art n'est pas specialement engagé, j'aime juste partager mes ceuvres avec le public et entendre les differentes interprétations que peuvent avoir les gens sur une meme toile. 
                                    <br><br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-- MBY</p>
                            </div>
                            <div class="detail-card">
                                <img src="images/photo2.png" alt="photo4" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                                <p>Étant en contact avec la peinture depuis petite, ça a vite été une passion à côté de l'école. Les techniques sont infinies et les corps à peindre sont tous uniques alors rien ne se ressemble.
                                    <br><br> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-- CLARYSSE</p>
                            </div>
                        </div>
                    </div>
                

                    <div class="research-content" id="food">
                        <h3>Concours du Dîner 2024</h3>
                        <p>Activité de préparation de dîners du Nouvel An créatifs par des étudiants à l'étranger. Chaque plat reflète le goût de la maison et la mémoire culturelle, mettant en valeur le partage des traditions et la créativité culinaire des étudiants.</p>
                    
                        <div class="research-stats">
                            <div class="stat-item">
                                <span class="number">86</span>
                                <span class="label">Plats participants</span>
                            </div>
                            <div class="stat-item">
                                <span class="number">11</span>
                                <span class="label">Étudiants participants</span>
                            </div>
                            <div class="stat-item">
                                <span class="number">1187</span>
                                <span class="label">Nombre total de votes</span>
                            </div>
                        </div>
                    
                        <div class="research-details">
                            <div class="detail-card">
                                <img src="images/Food1.png" alt="Food1" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                                <p>À tous les matins d’efforts de l’an passé et à toutes les nuits de douceur.</p>
                            </div>
                            <div class="detail-card">
                                <img src="images/Food2.jpg" alt="Food2" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                                <p>Les étudiants partagent un dîner du Nouvel An mêlant saveurs du Nord et du Sud, créant une grande famille de bonheur.</p>
                            </div>
                            <div class="detail-card">
                                <img src="images/Food3.jpg" alt="Food3" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                                <p>Après six ans loin de chez soi, chaque dîner du Nouvel An devient un moment précieux, éveillant la nostalgie et le désir de se retrouver en famille.                                </p>
                            </div>
                            <div class="detail-card">
                                <img src="images/Food4.jpg" alt="Food4" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                                <p>Une grande fusion de cuisines. Champagne et coupes brillantes, la nuit du Nouvel An s’éternise.</p>
                            </div>
                        </div>
                    </div>
                

                <div class="research-content" id="basket">
                    <h3>1ère édition du tournoi de basketball<br>Université Paris-Saclay (UPS)</h3>
                    <p>Sur le terrain, ils se battent avec énergie, chaque mouvement témoignant de leur passion pour le basketball. Qu'il s'agisse de la coordination lors des transitions offense-défense ou du tir décisif dans les dernières secondes, tout reflète la compétence et l'entente de l'équipe. </p>

                    <div class="research-stats">
                        <div class="stat-item">
                            <span class="number">New Storm</span>
                            <span class="label">Champion</span>
                        </div>
                        <div class="stat-item">
                            <span class="number">GIF Warriors</span>
                            <span class="label">Deuxième place</span>
                        </div>
                        <div class="stat-item">
                            <span class="number">Group Chat 10</span>
                            <span class="label">Troisième place</span>
                        </div>
                    </div>

                    <div class="research-details">
                        <div class="detail-card">
                            <img src="images/basket1.jpg" alt="basket1" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                            <p>Shot décisif</p>
                        </div>
                        <div class="detail-card">
                            <img src="images/basket2.jpg" alt="basket2" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                            <p>Élaboration de la tactique</p>
                        </div>
                        <div class="detail-card">
                            <img src="images/basket3.jpg" alt="basket3" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                            <p>Combat pour le rebond</p>
                        </div>
                        <div class="detail-card">
                            <img src="images/basket4.jpg" alt="basket4" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                            <p>Motiver l'équipe</p>
                        </div>
                    </div>
                </div>

                <div class="research-content" id="qiankun">
                    <h3>Exposition « QIAN KUN » 2023</h3>
                    <p>Dans cette exposition d'art, vous entrerez dans le monde oriental de ces plus de 20 artistes chinois et français. Ils démontrent leur compréhension de la philosophie orientale ancienne sous diverses formes artistiques. À travers leurs œuvres, vous réapprendrez à comprendre la nature, le monde et l'univers.</p>

                    <div class="research-stats">
                        <div class="stat-item">
                            <span class="number">2</span>
                            <span class="label">Durée</span>
                        </div>
                        <div class="stat-item">
                            <span class="number">14</span>
                            <span class="label">Programme total</span>
                        </div>
                        <div class="stat-item">
                            <span class="number">22</span>
                            <span class="label">Artiste</span>
                        </div>
                    </div>

                    <div class="research-details">
                        <div class="detail-card">
                            <h4>Souffle et Grâce</h4>
                            <img src="images/Modern Self1.png" alt="Modern Self1" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                            <p>La danse devient souffle et élégance, un dialogue entre vie et fragilité humaine, révélant l’éternel cycle de l’existence.</p>
                        </div>
                        <div class="detail-card">
                            <h4>Rituel et Sérénité</h4>
                            <img src="images/Modern Self2.png" alt="Modern Self2" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                            <p>Une expérience immersive de la cérémonie du thé, offrant un moment de méditation et symbolisant l’acceptation paisible du cycle de la vie.</p>
                        </div>
                        <div class="detail-card">
                            <h4>Rituel et Sérénité</h4>
                            <img src="images/Modern Self3.png" alt="Modern Self3" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                            <p>Une expérience immersive de la cérémonie du thé, offrant un moment de méditation et symbolisant l’acceptation paisible du cycle de la vie.</p>
                        </div>
                        <div class="detail-card">
                            <h4>Probiotics Treatment</h4>
                            <img src="images/Modern Self4.png" alt="Modern Self4" style="max-width:100%; height:auto; display:block; margin:0 auto;">
                            <p>Developing beneficial bacterial treatments to boost coral immune systems and resistance
                                to bleaching.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="equipment" class="fade-in">
        <h2 class="section-title">Inspiration Collective</h2>
        <div class="equipment-section">
            <div class="equipment-categories">
                <div class="equipment-category">
                    <span class="category-icon">📷</span>
                    <h3>xxxxxxx</h3>
                    <p>xxxxxxxxxxxxxxxxxxxxxxxxxxxx</p>
                    <ul class="equipment-list">
                        <li>
                            <span>xxxxxxx</span>
                            <span class="equipment-spec">xxxxxxx</span>
                        </li>
                        <li>
                            <span>xxxxxxx</span>
                            <span class="equipment-spec">xxxxxxx</span>
                        </li>
                        <li>
                            <span>xxxxxxx</span>
                            <span class="equipment-spec">xxxxxxx</span>
                        </li>
                        <li>
                            <span>xxxxxxx</span>
                            <span class="equipment-spec">xxxxxxx</span>
                        </li>
                    </ul>
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="number">xxxxxxx</span>
                            <span class="label">xxxxxxx</span>
                        </div>
                        <div class="category-stat">
                            <span class="number">xxxxxxx</span>
                            <span class="label">xxxxxxx</span>
                        </div>
                    </div>
                </div>

                <div class="equipment-category">
                    <span class="category-icon">📷</span>
                    <h3>xxxxxxx</h3>
                    <p>xxxxxxxxxxxxxxxxxxxxxxxxxxxx</p>
                    <ul class="equipment-list">
                        <li>
                            <span>xxxxxxx</span>
                            <span class="equipment-spec">xxxxxxx</span>
                        </li>
                        <li>
                            <span>xxxxxxx</span>
                            <span class="equipment-spec">xxxxxxx</span>
                        </li>
                        <li>
                            <span>xxxxxxx</span>
                            <span class="equipment-spec">xxxxxxx</span>
                        </li>
                        <li>
                            <span>xxxxxxx</span>
                            <span class="equipment-spec">xxxxxxx</span>
                        </li>
                    </ul>
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="number">xxxxxxx</span>
                            <span class="label">xxxxxxx</span>
                        </div>
                        <div class="category-stat">
                            <span class="number">xxxxxxx</span>
                            <span class="label">xxxxxxx</span>
                        </div>
                    </div>
                </div>

                <div class="equipment-category">
                    <span class="category-icon">🎨</span>
                    <h3>Exposition artistique transnationale et interculturelle</h3>
                    <p>Découvrez les projets curatoriaux de jeunes artistes internationaux et échangez avec eux lors de conférences, sessions Q&A et tables rondes interactives.</p>
                    <ul class="equipment-list">
                        <li>
                            <span>Organisateurs</span>
                            <span class="equipment-spec">ART CSSA et UCEC Paris 8</span>
                        </li>
                        <li>
                            <span>Format</span>
                            <span class="equipment-spec">Diffusion en direct via Tencent Meeting</span>
                        </li>
                        <li>
                            <span>Date</span>
                            <span class="equipment-spec">2 juillet 2023 （16h - 18h）</span>
                        </li>
                        <li>
                            <span>Contact</span>
                            <span class="equipment-spec">Wechat:ARTCSSA</span>
                        </li>
                    </ul>
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="number">5</span>
                            <span class="label">Intervenants</span>
                        </div>
                        <div class="category-stat">
                            <span class="number">47</span>
                            <span class="label">Organisateurs associés</span>
                        </div>
                    </div>
                </div>

                <div class="equipment-category">
                    <span class="category-icon">☯</span>
                    <h3>Exposition « QIAN KUN » 2023</h3>
                    <p>Dans cette exposition d'art, vous entrerez dans le monde oriental de ces plus de 20 artistes chinois et français. Ils démontrent leur compréhension de la philosophie orientale ancienne sous diverses formes artistiques. À travers leurs œuvres, vous réapprendrez à comprendre la nature, le monde et l'univers.</p>
                    <ul class="equipment-list">
                        <li>
                            <span>Organisateurs</span>
                            <span class="equipment-spec">Association Esthétique de l’Est et UCEC Paris 8</span>
                        </li>
                        <li>
                            <span>Réservation</span>
                            <span class="equipment-spec">Gratuit - Réservation conseillée</span>
                        </li>
                        <li>
                            <span>Adresse</span>
                            <span class="equipment-spec">24 Avenue Porte de Montmartre, 75018 Paris</span>
                        </li>
                        <li>
                            <span>Contact</span>
                            <span class="equipment-spec">esthetique_est@yahoo.com</span>
                        </li>
                    </ul>
                    <div class="category-stats">
                        <div class="category-stat">
                            <span class="number">25~26/02/2023</span>
                            <span class="label">Dates</span>
                        </div>
                        <div class="category-stat">
                            <span class="number">10h - 18h</span>
                            <span class="label">Horaires</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="fade-in">
        <h2 class="section-title">Un petit message, une grande rencontre</h2>
        <div class="contact-container">
            <div class="contact-info">
                <h3>L’équipe UCEC Paris 8</h3>
                <div class="contact-details">
                    <div class="contact-item">
                        <div class="contact-icon">📧</div>
                        <div class="contact-text">
                            <div class="contact-label">E-mail</div>
                            <div class="contact-value">UCEC-Paris8@outlook.com</div>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <div class="contact-text">
                            <div class="contact-label">Téléphone</div>
                            <div class="contact-value">+33 6 99 76 16 49</div>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">🏢</div>
                        <div class="contact-text">
                            <div class="contact-label">Adresse</div>
                            <div class="contact-value">Université Paris 8 Vincennes - Saint-Denis<br>2 Rue de la
                                Liberté, 93200 Saint-Denis</div>
                        </div>
                    </div>

                    <div class="contact-item">
                        <div class="contact-icon">⏰</div>
                        <div class="contact-text">
                            <div class="contact-label">Horaires de service</div>
                            <div class="contact-value">Du lundi au vendredi : 9h00 – 18h00<br>Service en ligne : disponible 7j/7</div>
                        </div>
                    </div>
                </div>

                <div class="research-station-map">
                    <div class="map-header">Localisation de l’Association</div>
                    <div class="map-placeholder" style="overflow: hidden; border-radius: 12px;">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2621.777812229658!2d2.3615396156743243!3d48.945541879295756!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66b707b3f2d3f%3A0x91b5d0b8e5343f8c!2sUniversit%C3%A9%20Paris%208%20Vincennes%20-%20Saint-Denis!5e0!3m2!1sfr!2sfr!4v1700000000000!5m2!1sfr!2sfr"
                            width="100%" height="200" style="border:0;" allowfullscreen="" loading="lazy">
                        </iframe>
                    </div>
                    <div class="station-coordinates">
                        <strong>Adresse :</strong> 2 Rue de la Liberté, 93526 Saint-Denis, France<br>
                        <strong>Accès :</strong> Métro Ligne 13 – Saint-Denis Université
                    </div>
                </div>
                
                
            </div>

            <form class="contact-form" action="send-mail.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Nom" required>
                </div>
                <div class="form-group">
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <input type="text" name="phone" placeholder="Téléphone" required>
                </div>
                <div class="form-group">
                    <input type="text" name="organization" placeholder="Institution / Organisation" required>
                </div>
                <div class="form-group">
                    <select name="type" required>
                        <option value="">Type de demande</option>
                        <option value="Demande de collaboration">Demande de collaboration</option>
                        <option value="Question administrative">Question administrative</option>
                        <option value="Conseil académique">Conseil académique</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>
                <div class="form-group">
                    <textarea name="message" rows="6" placeholder="Message" required></textarea>
                </div>
                <div class="form-group">
                    <input type="file" name="attachment">
                </div>
                <button type="submit" class="dive-btn">Envoyer le message</button>
            </form>
            
        </div>
    </section>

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
                    <!-- WeChat (只放占位符，需要自己换成二维码链接或者公众号链接) -->
  <a href="https://mp.weixin.qq.com/s/prTDg62Rr15yQLfPmsPPuw" target="_blank" aria-label="WeChat">
    <i class="fab fa-weixin" style="font-size:22px;" ></i>
  </a>
                    <!-- Email -->
  <a href="mailto:UCEC-Paris8@outlook.com" target="_blank" aria-label="Email">
    <i class="fas fa-envelope"></i>
  </a>

                </div>
            </div>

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
                    <div class="newsletter-title">Informations de l'Ambassade</div>
                    <p class="newsletter-text">
                        Restez informé des dernières activités, services et actualités.
                    </p>
                    <button type="button" class="newsletter-btn" onclick="window.open('https://fr.china-embassy.gov.cn/', '_blank')">
                        Visiter l'Ambassade de Chine en France
                    </button>
                    
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>🌊 &copy; Favoriser l’échange culturel et académique entre étudiants chinois et européens 🌊
                Provided by <a href="paris8.ucec@gmail.com" rel="nofollow noopener">© 2025 UCEC Paris 8</a> Tous
                droits réservés</p>
        </div>
    </footer>
    <!-- modal 部分 -->
    <div id="modal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h2>Formulaire d'inscription</h2>
            <form id="inscription-form">
                <input type="text" name="nom" placeholder="Nom" required>
                <input type="text" name="prenom" placeholder="Prénom" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="telephone" placeholder="Téléphone">
                <select name="id_event" required>
                    <option value="">-- Sélectionnez un événement --</option>
                    <?php foreach($events as $ev): 
                        // 查询当前活动报名人数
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


    <script src="UCEC-Paris8.js"></script>
    


</body>

</html>