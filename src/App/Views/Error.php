<?php

namespace App\Views;

class Error
{
    public function __construct(private string $message, private int $code = 404)
    {
    }

    public function show(): void
    {
        http_response_code($this->code);
        $content = '<section class="error card"><p class="eyebrow">Erreur / ' . $this->code . '</p><h1>Erreur</h1><p>'
            . htmlspecialchars($this->message)
            . '</p><a href="index.php" class="btn">Retour à l\'accueil</a></section>';
        (new Layout('Erreur', $content))->show();
    }
}