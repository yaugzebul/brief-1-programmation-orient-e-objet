<?php

session_start();

require __DIR__ . '/../includes/functions.php';

// Chargement des classes
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/Resource.php';
require_once __DIR__ . '/../src/ResourceRepository.php';
require_once __DIR__ . '/../src/Validator.php';

$config = require __DIR__ . '/../config/database.php';
$database = new Database($config);
$repository = new ResourceRepository($database);
$validator = new Validator();

$id = (int) ($_POST['id'] ?? 0);

// Validation
if (!$validator->validateResourceData($_POST)) {
    set_flash('error', implode(' ', $validator->getErrors()));
    redirect('edit.php?id=' . $id);
}

// On récupère d'abord la ressource existante pour vérifier qu'elle existe bien
$existingResource = $repository->findById($id);

if (!$existingResource) {
    set_flash('error', 'Ressource introuvable.');
    redirect('index.php');
}

// Création d'une instance avec les nouvelles données et le bon ID
$resourceToUpdate = Resource::fromArray($_POST);

// Mise à jour via le Repository
$repository->update($resourceToUpdate);

set_flash('success', 'Ressource modifiée avec succès.');
redirect('index.php');
