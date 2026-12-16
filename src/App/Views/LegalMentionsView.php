<?php

namespace App\Views;

class LegalMentionsView
{
    public function show(): void
    {
        ob_start();
        ?>
        <div class="page-head">
            <p class="eyebrow">Informations / Cadre du site</p>
            <h1>Mentions légales</h1>
            <p class="subtitle">Dernière mise à jour : 07/10/2026</p>
        </div>

        <div class="legal-layout">
            <nav class="legal-toc" aria-label="Sommaire des mentions légales">
                <p class="eyebrow">Dans ce document</p>
                <ol>
                    <li><a href="#editeur-du-site">Éditeur du site</a></li>
                    <li><a href="#statut-du-site">Statut du site</a></li>
                    <li><a href="#conception-et-realisation">Conception et réalisation</a></li>
                    <li><a href="#hebergement">Hébergement</a></li>
                    <li><a href="#contenu-et-responsabilite">Contenu et responsabilité</a></li>
                    <li><a href="#propriete-intellectuelle">Propriété intellectuelle</a></li>
                    <li><a href="#donnees-personnelles">Données personnelles</a></li>
                    <li><a href="#signaler-un-contenu">Signaler un contenu</a></li>
                    <li><a href="#modification-des-mentions-legales">Modification des mentions légales</a></li>
                </ol>
            </nav>

            <section class="legal">

            <article class="legal-card" id="editeur-du-site">
                <h2>Éditeur du site</h2>
                <p>
                    Ce site est réalisé dans le cadre d'un projet pédagogique de deuxième année
                    de BUT Informatique à l'IUT Aix Marseille.<br>
                    Responsables de la publication : Keokham Rayan, Petit Noé, Reguig Abdelrahmane, Serra Thomas, Tastet Timéo.<br>
                    Contact : <a href="mailto:cyberscape@gmail.com">cyberscape@gmail.com</a>
                </p>
            </article>

            <article class="legal-card" id="statut-du-site">
                <h2>Statut du site</h2>
                <p>
                    Ce site est un projet étudiant à but non commercial. Il est réalisé
                    sous la supervision de Martin Nevot Mickael et n'a pas de vocation
                    économique.
                </p>
            </article>

            <article class="legal-card" id="conception-et-realisation">
                <h2>Conception et réalisation</h2>
                <p>
                    Site conçu et développé par Keokham Rayan, Petit Noé, Reguig Abdelrahmane, Serra Thomas, Tastet Timéo en PHP, HTML, CSS
                    et SQL, selon une architecture MVC (Modèle – Vue – Contrôleur).
                </p>
            </article>

            <article class="legal-card" id="hebergement">
                <h2>Hébergement</h2>
                <p>
                    AlwaysData<br>
                    91 rue du Faubourg Saint-Honoré, 75008 Paris<br>
                    Site web : https://www.alwaysdata.com
                </p>
            </article>

            <article class="legal-card" id="contenu-et-responsabilite">
                <h2>Contenu et responsabilité</h2>
                <p>
                    Les informations proposées sur ce site sont données à titre indicatif.
                    Elles peuvent contenir des erreurs ou des omissions et être modifiées
                    sans préavis. Les éditeurs ne peuvent être tenus responsables de
                    l'usage qui en est fait.
                </p>
                <p>
                    Le site peut contenir des liens vers d'autres sites. Les éditeurs
                    n'exercent aucun contrôle sur leur contenu et déclinent toute
                    responsabilité à leur sujet.
                </p>
            </article>

            <article class="legal-card" id="propriete-intellectuelle">
                <h2>Propriété intellectuelle</h2>
                <p>
                    Les textes, images, logos et le code source de ce site sont protégés par
                    le droit d'auteur. Toute reproduction ou diffusion, totale ou partielle,
                    sans autorisation préalable des éditeurs est interdite, sauf mention
                    contraire.
                    Seules les personnes disposant du titre de membre d'un des groupes de tenrac dérogent à la règle précédente.
                </p>
                <p>
                    Les ressources de tiers (images, polices, bibliothèques) restent la
                    propriété de leurs auteurs et sont utilisées selon leurs licences.
                </p>
            </article>

            <article class="legal-card" id="donnees-personnelles">
                <h2>Données personnelles</h2>
                <p>
                    Ce site collecte uniquement les données nécessaires à son fonctionnement :
                    (adresse email, nom, prénom, ...). Les mots de passe sont stockés sous
                    forme <strong>hachée</strong> et ne sont jamais lisibles.
                </p>
                <p>
                    Lors d'une demande de réinitialisation de mot de passe, un jeton temporaire
                    est généré, puis supprimé après usage.
                </p>
                <p>
                    Les données ne sont ni vendues ni transmises à des tiers. Conformément
                    au Règlement général sur la protection des données (RGPD) et à la loi
                    « Informatique et Libertés » du 6 janvier 1978, vous disposez d'un droit
                    d'accès, de rectification, d'effacement et d'opposition concernant vos
                    données. Pour l'exercer, contactez-nous à
                    <a href="mailto:cyberscape@gmail.com">cyberscape@gmail.com</a>.
                    En cas de désaccord, vous pouvez saisir la
                    <a href="https://www.cnil.fr" target="_blank" rel="noopener">CNIL</a>.
                </p>
            </article>

            <article class="legal-card" id="signaler-un-contenu">
                <h2>Signaler un contenu</h2>
                <p>
                    Si vous constatez une erreur ou un contenu illicite, merci de nous le
                    signaler à l'adresse de contact ci-dessus afin que nous puissions y remédier.
                </p>
            </article>

            <article class="legal-card" id="modification-des-mentions-legales">
                <h2>Modification des mentions légales</h2>
                <p>
                    Les éditeurs peuvent modifier ces mentions à tout moment. Nous vous
                    invitons à les consulter régulièrement.
                </p>
            </article>

            </section>
        </div>

        <p class="back"><a href="index.php" class="btn btn-secondary">Retour à l'accueil</a></p>

        <?php
        (new Layout('Mentions légales - CyberScape', ob_get_clean()))->show();

    }
}