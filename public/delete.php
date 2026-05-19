<?php

session_start();

require __DIR__ . '/../includes/functions.php';

// Chargement des classes
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Resource.php';
require_once __DIR__ . '/../src/ResourceRepository.php';

$config = require __DIR__ . '/../config/database.php';
$database = new Database($config);
$repository = new ResourceRepository($database);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    set_flash('error', 'Méthode non autorisée.');
    redirect('index.php');
}

$id = (int) ($_POST['id'] ?? 0);

// On vérifie que la ressource existe avant de la supprimer
$resource = $repository->findById($id);

if ($resource) {
    // On supprime depuis le repository
    $repository->delete($id);
    set_flash('success', 'Ressource supprimée avec succès.');
} else {
    set_flash('error', 'Ressource introuvable.');
}

redirect('index.php');
