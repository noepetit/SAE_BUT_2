<?php
namespace App\Views;

class ForgotPasswordView
{
    public function __construct(
        private array $errors,
        private string $email,
        private string $message,
        private string $csrfToken
    ) {}

    public function show(): void
    {
        ob_start();
        ?>
        <section class="auth-single auth-card">
            <p class="eyebrow">Votre accès à l’univers</p>
            <h1>Mot de passe oublié</h1>
            <p>Entrez l'adresse email de votre compte pour recevoir un lien.</p>

            <?php if (isset($this->errors['global'])) : ?>
                <p class="err" role="alert"><?= htmlspecialchars($this->errors['global']) ?></p>
            <?php endif; ?>
            <?php if ($this->message !== '') : ?>
                <p class="suc" role="status"><?= htmlspecialchars($this->message) ?></p>
            <?php endif; ?>

            <form action="index.php?action=forgotPassword" method="POST">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($this->csrfToken) ?>">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" maxlength="255" autocomplete="email"
                       value="<?= htmlspecialchars($this->email) ?>" required>
                <button type="submit" class="btn btn-violet">Recevoir le lien</button>
            </form>
            <p class="auth-links"><a href="index.php?action=login">Retour à la connexion</a></p>
        </section>
        <?php
        (new Layout('Mot de passe oublié - CyberScape', ob_get_clean()))->show();
    }
}
