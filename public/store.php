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

// Utilisation du Validator au lieu de la fonction validate_resource()
if (!$validator->validateResourceData($_POST)) {
    set_flash('error', implode(' ', $validator->getErrors()));
    redirect('create.php');
}

// On crée une instance de Resource depuis $_POST
$resource = Resource::fromArray($_POST);

// On sauvegarde la ressource en utilisant le Repository
$repository->create($resource);

set_flash('success', 'Ressource ajoutée.');
redirect('index.php');
