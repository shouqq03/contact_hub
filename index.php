<?php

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
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

// Admin authorization
if (in_array($action, ['add', 'edit', 'delete', 'logout'], true)) {
    if (empty($_SESSION['admin'])) {
        header('Location: index.php?action=login');
        exit;
    }
}

// CSRF protection
if ($isPost) {
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Invalid request.');
    }
}

// Validate contact ID
if (in_array($action, ['edit', 'delete'], true)) {
    $id = filter_var(
        $_GET['id'] ?? '',
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($id === false) {
        http_response_code(400);
        exit('Invalid contact ID.');
    }
}

switch ($action) {

    case 'login':
        if ($isPost) {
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
        if ($isPost) {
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

    case 'edit':
        if ($isPost) {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $phone = $_POST['phone'] ?? '';

            if (is_string($name) &&
                is_string($email) &&
                is_string($phone) &&
                $controller->edit($id, $name, $email, $phone)) {

                header('Location: index.php');
                exit;
            }

            echo 'Please enter valid contact details.';
        }

        $controller->showEditForm($id);
        break;

    case 'delete':
        if (!$isPost) {
            http_response_code(405);
            exit('Method not allowed.');
        }

        $controller->delete($id);
        header('Location: index.php');
        exit;

    case 'logout':
        if (!$isPost) {
            http_response_code(405);
            exit('Method not allowed.');
        }

        $adminController->logout();
        break;

    default:
        $controller->index();
        break;
}