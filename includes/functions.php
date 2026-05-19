<?php

function h(?string $value): string // Pour échapper les données avec htmlspecialchars
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): never // Pour gérer la redirection
{
    header('Location: ' . $path);
    exit;
}

function set_flash(string $type, string $message): void // Pour la gestion des toasts
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array // Pour la gestion des toasts
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);

    return $flash;
}

// J'ai supprimé la fonction valide_resources car elle est remplacée par Validator.php désormais
