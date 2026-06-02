<?php
require 'config.php'; // 保留数据库连接

// 查询所有活动
$events = $pdo->query("SELECT * FROM evenement")->fetchAll(PDO::FETCH_ASSOC);

//动态获取当前执行的 PHP 文件名（例如 'about.php', 'index.php'）
$current_page = basename($_SERVER['SCRIPT_NAME']);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <!--响应式设计的基础，让网页在手机和电脑上都能正常显示-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UCEC-Paris8</title>
    <!--Importer图标库以及谷歌字体，方便从图标库和字体库中调用图标和字体样式 icon例如fa fa-之类的-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700;800&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/common.css">
    <link id="theme-link" href="css/UCEC-Paris8-clair.css" rel="stylesheet">
</head>

<body>
    <a id="top"></a>
    <!-- 背景特效层：纯装饰，禁止读屏器识别 -->
    <!-- Couche d'arrière-plan décorative : uniquement esthétique, cachée aux lecteurs d'écran -->
    <div id="underwater-bg" aria-hidden="true"></div>

    <!-- ===================== 🧭 导航栏 ===================== -->
    <!-- ========= 🧭 Barre de navigation principale ======== -->
    <nav id="navbar" aria-label="Menu principal">
        <div class="nav-container">
            <!-- 首页链接（logo） -->
            <!-- Lien vers la page d'accueil (logo) -->
            <a class="logo-container">
                <img src="images/LOGO-PARIS8.jpg" alt="Logo de l'UCEC Paris 8" class="imglogo">
                <span class="textlogo" data-key="title">UCEC PARIS 8</span>
            </a>

            <!-- 移动端菜单按钮 -->
            <!-- Bouton menu pour mobile -->
            <button class="mobileswitchmenu" id="mobileswitch" aria-label="Ouvrir le menu de navigation" aria-controls="navigationmenu" aria-expanded="false">
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
            </button>

            <!-- 导航菜单 -->
            <!-- Menu de navigation principal -->
            <div class="navigationmenu" id="navigationmenu">
                <ul>
                    <li>
                        <a href="index.php" data-key="acceuil" 
                           class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>"
                           <?php echo ($current_page == 'index.php') ? 'aria-current="page"' : ''; ?>>
                           Accueil
                        </a>
                    </li>
                    <li>
                        <a href="about.php" data-key="about" 
                           class="<?php echo ($current_page == 'about.php') ? 'active' : ''; ?>"
                           <?php echo ($current_page == 'about.php') ? 'aria-current="page"' : ''; ?>>
                           À propos
                        </a>
                    </li>
                    <li>
                        <a href="activites.php" data-key="activities" 
                           class="<?php echo ($current_page == 'activites.php') ? 'active' : ''; ?>"
                           <?php echo ($current_page == 'activites.php') ? 'aria-current="page"' : ''; ?>>
                           Activités
                        </a>
                    </li>
                    <li>
                        <a href="contact.php" data-key="contact" 
                           class="<?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>"
                           <?php echo ($current_page == 'contact.php') ? 'aria-current="page"' : ''; ?>>
                           Contact
                        </a>
                    </li>
                    <li>
                        <a href="#" id="openModal" class="inscrirebutton" data-key="inscription">
                           Evenement
                        </a>
                    </li>
                    <!-- 🔹 小人辅助功能菜单 -->
                    <!-- 🔹 Menu d'accessibilité pour les fonctionnalités supplémentaires -->
                    <li class="accessibility-item">
                        <div class="accessibility-floating">
                            <button class="accessibility-main-button" aria-label="Ouvrir le menu d'accessibilité">
                                <i class="fa-solid fa-universal-access"></i>
                            </button>
                            <div class="accessibility-menu">
                                <a href="#" id="language" aria-label="Changer la langue">🇨🇳</a>
                                <button id="theme-toggle" aria-label="Basculer le thème"><i class="fa-solid fa-moon"></i></button>
                                <button id="font-increase" aria-label="Augmenter la taille de la police">A+</button>
                                <button id="font-decrease" aria-label="Diminuer la taille de la police">A-</button>
                                <button id="reduce-motion" aria-label="Réduire les mouvements">✨</button>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div id="message-top" aria-live="polite"></div> <!-- 动态提示区，供辅助阅读器实时更新 -->

    <main class="content">
        <!-- 返回顶部按钮 -->
    <a href="#top" id="backtotop" aria-label="Retour en haut"><i class="fa-solid fa-arrow-up"></i></a>