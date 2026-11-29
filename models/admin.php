<?php

class Admin {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function login($username, $password) {
        $query = "SELECT * FROM admins WHERE username = ?";
        $statement = $this->conn->prepare($query);
        $statement->execute([$username]);

        $admin = $statement->fetch();

        if ($admin && password_verify($password, $admin['password'])) {
            return true;
        }

        return false;
    }
}