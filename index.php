<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

require_once 'db.php';
require_once 'controllers/ContactController.php';
require_once 'controllers/AdminController.php';

$controller = new ContactController($conn);
$adminController = new AdminController($conn);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$action = $_GET['action'] ?? 'index';

switch ($action) {

    case 'login':

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $token = $_POST['csrf_token'] ?? '';

            if (!is_string($token) ||
                !hash_equals($_SESSION['csrf_token'], $token)) {
                http_response_code(403);
                exit('Invalid request');
            }

            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            if ($adminController->login($username, $password)) {
                header('Location: index.php');
                exit;
            }

            echo 'Invalid username or password.';
        }

        $adminController->showLoginForm();
        break;

    case 'add':

        if (empty($_SESSION['admin'])) {
            header('Location: index.php?action=login');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $token = $_POST['csrf_token'] ?? '';

            if (!is_string($token) ||
                !hash_equals($_SESSION['csrf_token'], $token)) {
                http_response_code(403);
                exit('Invalid request');
            }

            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';

            if (is_string($name) &&
                is_string($email) &&
                is_string($phone) &&
                $controller->add($name, $email, $phone)) {

                header('Location: index.php');
                exit;
            }

            echo 'Please enter valid contact details.';
        }

        $controller->showAddForm();
        break;

    default:

        $controller->index();
        break;
}