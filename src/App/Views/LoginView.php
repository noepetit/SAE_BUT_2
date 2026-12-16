<?php
namespace App\Views;

class LoginView
{
    public function __construct(private array $errors, private array $old, private string $csrfToken){}
    public function show(): void
    {
        ob_start();
        ?>
        <section class="login-section auth">
            <div class="auth-intro">
                <p class="eyebrow">CyberCigales / Accès personnel</p>
                <h1>L’univers vous attend.</h1>
                <p>Franchissez à nouveau le seuil.</p>
            </div>
            <div class="auth-card">
                <p class="eyebrow">Votre accès à l’univers</p>
                <h2>Connexion</h2>
                <p>Heureux de vous retrouver. Entrez dans l’univers CyberCigales.</p>
                <form action="index.php?action=login" method="POST">
                    <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($this->csrfToken)?>">
                    <div class="login-container">
                        <?php if (isset($this->errors['global'])) :?>
                            <p class="err"><?=htmlspecialchars($this->errors['global'])?></p>
                        <?php endif;?>
                        <div class="login-card">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="<?=htmlspecialchars($this->old['email'] ?? '')?>" placeholder="votre@email.com" required>
                        </div>
                        <div class="login-card">
                            <label for="password">Mot de passe</label>
                            <input type="password" id="password" name="password" placeholder="********" required>
                        </div>
                        <button type="submit" class="btn btn-violet">Se connecter</button>
                    </div>
                </form>
                <div class="auth-links">
                    <a href="index.php?action=forgotPassword">Mot de passe oublié ?</a>
                    <p>Pas encore inscrit ?  <a href="index.php?action=register">S'inscrire</a> </p>
                </div>
            </div>
        </section>

        <?php

        (new Layout('Connexion - CyberScape', ob_get_clean()))->show();
    }
}