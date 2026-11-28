<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'db.php';
require_once 'controllers/ContactController.php';

$controller = new ContactController($conn);

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'add':
        $controller->showAddForm();
        break;

    default:
        $controller->index();
        break;
}