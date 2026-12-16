<?php

namespace App\Views;

class HomeView
{
    public function show(): void
    {
        $isLogged = isset($_SESSION['user_id']);
        ob_start();
        ?>
    <!-- Hero : affaire n°001 (maquette) -->
    <section class="hero">
        <div class="hero-text">
            <p class="stamp">Affaire n°001 · Urgent</p>
            <h1>Son compte a été <mark>volé.</mark> Vous avez <span class="highlight">40 minutes</span> pour le sauver.</h1>
            <p class="hero-lead">GHOST-404 a pris le contrôle du compte TikTok d’Helena. Rassemblez les indices et récupérez son compte avant qu’il ne publie tout.</p>
            <div class="home-btn">
                <a href="index.php?action=escapeGame" class="btn btn-violet">Lancer l’escape game</a>
                <a href="index.php?action=miniGames" class="btn btn-secondary">Essayer les mini-jeux</a>
            </div>
            <ul class="tags">
                <li class="badge badge-outline">40-60 min</li>
                <li class="badge badge-outline">En équipe</li>
                <li class="badge badge-outline">Sans prérequis</li>
            </ul>
        </div>

        <div class="dossier">
            <p class="dossier-label">Dossier · Victime : Helena, 16 ans</p>
            <div class="console">
                <p class="console-label">GHOST-404 / Message intercepté</p>
                <p class="console-text">« Ton compte m’appartient désormais. Dans 40 minutes, je publierai tout. »</p>
            </div>
            <p class="chrono"><span class="chrono-time">39:58</span> <span class="chrono-label">Avant publication</span></p>
            <p class="dossier-pieces">Pièces : téléphone · mot de passe chiffré · machine du hacker</p>
        </div>
    </section>

    <!-- Bandeau de mots-clés (maquette) -->
    <div class="ticker">
        <p>
            <span aria-hidden="true">★</span> Phishing
            <span aria-hidden="true">★</span> Vigenère
            <span aria-hidden="true">★</span> César
            <span aria-hidden="true">★</span> Linux
            <span aria-hidden="true">★</span> GHOST-404
            <span aria-hidden="true">★</span>
        </p>
    </div>

    <section class="home-intro">
        <h2>CyberScape</h2>
        <h3>Découvrez des jeux ludiques sur la cybersécurité</h3>
        <p>Découvrez l'univers de CyberScape à travers nos jeux ludiques.<br>
            L'expérience que nous proposons est une initiation à la cybersécurité à travers des jeux ludiques.<br>
            Le jeu est un escape game sous forme de CTF (Capture The Flag) : le premier à trouver et prendre le drapeau de l'adversaire gagne.<br>
            Pour cela vous devez réaliser une série d'épreuves qui vous mèneront au drapeau de l'adversaire.
        </p>
        <div class="home-btn">
            <?php if (!$isLogged): ?>
                <a href="index.php?action=register" class="btn">S'inscrire</a>
            <?php endif; ?>
            <a href="index.php?action=miniGames" class="btn btn-secondary">Découvrir les Minis-Jeux</a>
        </div>
    </section>

    <section class="miniGames-section">
        <p class="eyebrow">01 / Le terrain de jeu</p>
        <h2>Nos Minis-Jeux</h2>
        <div class="miniGames-container">
            <div class="miniGames-btn">
                <h3>01</h3>
                <a>Cybersécurité</a>
                <p>Phrase d'accorche à completer</p>
                    <a href="index.php?action=miniGames1" class="btn btn-secondary">Mini-Jeu 1</a>
            </div>

            <div class="miniGames-btn">
                <h3>02</h3>
                <a>Cryptographie</a>
                <p>Phrase d'accorche à completer</p>
                    <a href="index.php?action=miniGames2" class="btn btn-secondary">Mini-Jeu 2</a>
            </div>

            <div class="miniGames-btn">
                <h3>03</h3>
                <a>GameShell</a>
                <p>Phrase d'accorche à completer</p>
                    <a href="index.php?action=miniGames3" class="btn btn-secondary">Mini-Jeu 3</a>
            </div>
        </div>
    </section>

    <!-- Escape game : connexion requise (maquette) -->
    <section class="escape card card-red">
        <div class="escape-text">
            <p class="badge badge-red">Escape game</p>
            <h2>Identité volée</h2>
            <p>Suivez les traces de GHOST-404 et reprenez le contrôle du compte d’Helena avant la publication.</p>
            <ul class="tags">
                <li class="badge badge-outline">40-60 min</li>
                <li class="badge badge-outline">En équipe</li>
                <li class="badge badge-outline">Compte requis</li>
            </ul>
        </div>
        <div class="escape-action">
            <?php if ($isLogged): ?>
                <a href="index.php?action=escapeGame" class="btn btn-lime">Lancer l’escape game</a>
            <?php else: ?>
                <a href="index.php?action=login" class="btn btn-lime">Se connecter pour jouer</a>
                <a href="index.php?action=register">Pas de compte ? S’inscrire</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Comment ça marche (maquette) -->
    <section class="steps-section">
        <p class="eyebrow">02 / Protocole de mission</p>
        <h2>Comment ça marche ?</h2>
        <ol class="steps">
            <li>
                <span class="step-number" aria-hidden="true">1</span>
                <h3>Enquêter</h3>
                <p>Repérez les indices.</p>
            </li>
            <li>
                <span class="step-number" aria-hidden="true">2</span>
                <h3>Décoder</h3>
                <p>Lisez les messages chiffrés.</p>
            </li>
            <li>
                <span class="step-number" aria-hidden="true">3</span>
                <h3>Infiltrer</h3>
                <p>Progressez dans le jeu.</p>
            </li>
            <li>
                <span class="step-number" aria-hidden="true">4</span>
                <h3>Sauver</h3>
                <p>Récupérez le compte.</p>
            </li>
        </ol>
    </section>

    <section class="services-section">
        <p class="eyebrow">03 / Au-delà du jeu</p>
        <h2>Nos Services</h2>
        <div class="services-grid">
            <div class="service-card">
                <!-- Icônes : Lucide (licence ISC) -->
                <svg class="service-icon" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                <h3>Initiation à la Cybersécurité</h3>
                <p>Apprenez les bases de la cybersécurité à travers nos jeux ludiques.</p>
            </div>
            <div class="service-card">
                <svg class="service-icon" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><line x1="6" x2="10" y1="11" y2="11"/><line x1="8" x2="8" y1="9" y2="13"/><line x1="15" x2="15.01" y1="12" y2="12"/><line x1="18" x2="18.01" y1="10" y2="10"/><path d="M17.32 5H6.68a4 4 0 0 0-3.978 3.59c-.006.052-.01.101-.017.152C2.604 9.416 2 14.456 2 16a3 3 0 0 0 3 3c1 0 1.5-.5 2-1l1.414-1.414A2 2 0 0 1 9.828 16h4.344a2 2 0 0 1 1.414.586L17 18c.5.5 1 1 2 1a3 3 0 0 0 3-3c0-1.545-.604-6.584-.685-7.258-.007-.05-.011-.1-.017-.151A4 4 0 0 0 17.32 5z"/></svg>
                <h3>Jeux de Cybersécurité</h3>
                <p>Participez à nos jeux de cybersécurité pour mettre vos compétences à l'épreuve.</p>
            </div>
            <div class="service-card">
                <svg class="service-icon" viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <h3>Cohésion d'Équipe</h3>
                <p>Renforcez la collaboration et la communication au sein de votre équipe à travers nos activités de cybersécurité.</p>
            </div>
        </div>
    </section>


    <section class="about-section">
        <div class="about-content">
            <p class="eyebrow">04 / Derrière l’univers</p>
            <h2>À Propos de CyberScape</h2>
            <p>CyberScape est une plateforme dédiée à l'apprentissage de la cybersécurité à travers des jeux ludiques. Notre objectif est de rendre l'apprentissage de la cybersécurité accessible pour tous. Site conçu dans le cadre du projet développement web et de la SAE 2ème année.</p>
        </div>
        <div class="about-media">
            <p class="about-label">Dossier / Marque</p>
            <div class="about-logo" role="img" aria-label="Logo CyberScape">Cyber<span>Scape</span></div>
            <p class="about-tagline">La cybersécurité entre en jeu</p>
        </div>
    </section>

    <!-- Appel final (maquette) -->
    <section class="final-call card card-pink">
        <p class="eyebrow">Dernier appel / Affaire n°001</p>
        <h2>Helena compte sur vous.</h2>
        <p>Chaque minute compte.</p>
        <a href="index.php?action=escapeGame" class="btn">Commencer la mission</a>
    </section>
        <?php
        (new Layout('Accueil - CyberScape', ob_get_clean()))->show();
    }
}
