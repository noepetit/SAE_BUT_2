<?php
namespace App\Views;

class ProfileView
{
    // On injecte l'objet $user dans le constructeur
    public function __construct(private object $user, private ?string $error = null, private ?string $success = null) {}

    public function show(): void
    {
        ob_start();
        ?>
        <section class="profile">
            <p class="eyebrow">Votre espace</p>
            <h1>Mon Profil</h1>
            <?php if ($this->error != null) : ?>
                <p class="err"><?= htmlspecialchars($this->error)?></p>
            <?php endif; ?>
            <?php if ($this->success != null) : ?>
                <p class="suc"><?= htmlspecialchars($this->success)?></p>
            <?php endif; ?>
            <div class="profile-card">
                <p><strong>Prénom :</strong><a> <?= htmlspecialchars($this->user->first_name) ?></a></p>
                <p><strong>Nom :</strong><a> <?= htmlspecialchars($this->user->last_name) ?></a></p>
                <p><strong>Email :</strong><a> <?= htmlspecialchars($this->user->email) ?></a></p>
                <p><strong>Pseudo :</strong><a> <?= htmlspecialchars($this->user->username) ?></a></p>
            </div>
            <h2>Modification Profile :</h2>
            <div class="profile-update">
                <form method="post" action="index.php?action=profile">
                    <label for="username"><strong>Pseudo :</strong></label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($this->user->username) ?>" required>
                    <button type="submit" name="update_username" class="btn">Enregistrer</button>
                </form>
            </div>

        </section>
        <form method="post" action="index.php?action=profile" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer votre compte ? Cette action est irréversible')">
            <button type="submit" name="delete_user" class="btn-danger">Supprimer mon compte.</button>
        </form>
        <?php
        (new Layout('Mon Profil - CyberScape', ob_get_clean()))->show();
    }
}