<?php

require_once __DIR__ . '/../models/Admin.php';

class AdminController {
    private $admin;

    public function __construct($conn) {
        $this->admin = new Admin($conn);
    }

    public function showLoginForm() {
        require __DIR__ . '/../views/login.php';
    }

    public function login($username, $password) {
        if (!is_string($username) || !is_string($password)) {
            return false;
        }

        $username = trim($username);

        if ($username === '' || $password === '') {
            return false;
        }

        if ($this->admin->login($username, $password)) {
            session_regenerate_id(true);
            $_SESSION['admin'] = true;
            return true;
        }

        return false;
    }

    public function logout() {
        $_SESSION = [];
        session_destroy();

        header('Location: index.php');
        exit;
    }
}