<?php

namespace App\Views;

class Layout
{
private string $content;private string $title;public function __construct(string $title, string $content)
{
    $this->title = $title;
    $this->content = $content;
}

public function show(): void
{
    // Page courante : sert uniquement à souligner le lien actif dans le menu (aria-current)
    $action = filter_input(INPUT_GET, 'action') ?: 'home';
    $current = fn(string $route): string => $action === $route ? ' aria-current="page"' : '';
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Notre site présente une description d'un jeu ludique autour de la cybersécurité">
    <title><?= htmlspecialchars($this->title); ?></title>
    <link rel="preload" href="/Assets/fonts/inter-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="/Assets/css/styles.css">
    <link rel="icon" type="image/png" href="/Assets/Images/favicon.png">
    <script src="/Assets/Scripts/scroll-to-top.js" defer></script>
</head>
<body id="top">
<header>
    <a href="index.php" class="site-title">Cyber<span>Scape</span></a>
    <input type="checkbox" id="menu-toggle" class="menu-toggle">
    <label for="menu-toggle" class="burger-btn">
        <span></span><span></span><span></span>
        <span class="sr-only">Ouvrir le menu</span>
   </label>  <!--   aide IA pour enlever l'erreur dans le WAVE-->
    <div class="nav-menu">
        <a href="index.php"<?= $current('home'); ?>>Accueil</a>
        <a href="index.php?action=miniGames"<?= $current('miniGames'); ?>>Mini-Jeux</a>
        <a href="index.php?action=OurServices"<?= $current('OurServices'); ?>>Nos Services</a>
        <a href="index.php?action=about"<?= $current('about'); ?>>À Propos</a>
    </div>
    <nav class="nav-menu nav-auth">
        <?php if (isset($_SESSION['user_id'])): ?>
            <!-- Page dispo connecté -->
            <a href="index.php?action=profile"<?= $current('profile'); ?>>Profil</a>
            <a href="index.php?action=logout">Se déconnecter</a>
        <?php else: ?>
            <!-- Pages dispo deconnecté -->
            <a href="/index.php?action=login"<?= $current('login'); ?>>Se connecter</a>
            <a href="/index.php?action=register" class="btn"<?= $current('register'); ?>>S'inscrire</a>
        <?php endif; ?>
    </nav>
</header>
<main>
    <?= $this->content; ?>
</main>
<footer>
    <p><a href="index.php?action=sitemap">Plan du site</a></p>
    <p>&copy; <?= date('Y'); ?> - Tous droits réservés.</p>
    <a href="/index.php?action=legalMentions">Mentions légales</a>
    <p>
        <a href="https://jigsaw.w3.org/css-validator/check/referer">
            <img style="border:0;width:88px;height:31px"
                src="https://jigsaw.w3.org/css-validator/images/vcss-blue"
                alt="CSS Valide !" />
        </a>
    </p>

    <a href="#top" id="scrollToTop" class="scrollTop" aria-label="Remonter en haut de la page">
        <span class="arrow" aria-hidden="true"></span>
    </a>
</footer>
<script src="/Assets/Scripts/minify.js"></script>
</body>
</html>
<?php
}
}