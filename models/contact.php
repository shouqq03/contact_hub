<?php

class Contact {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }
    
    public function getContact($id) {
    $query = "SELECT * FROM contacts WHERE id = ?";
    $statement = $this->conn->prepare($query);
    $statement->execute([$id]);
    return $statement->fetch();
}

    public function getContacts() {
    $query = "SELECT * FROM contacts";
    $statement = $this->conn->prepare($query);
    $statement->execute();
    return $statement->fetchAll();
}

    public function addContact($name, $email, $phone) {
        $query = "INSERT INTO contacts (name, email, phone)
                  VALUES (?, ?, ?)";

        $statement = $this->conn->prepare($query);
        return $statement->execute([$name, $email, $phone]);
    }

    public function editContact($id, $name, $email, $phone) {
        $query = "UPDATE contacts SET name = ?, email = ?,
                  phone = ? WHERE id = ?";

        $statement = $this->conn->prepare($query);
        return $statement->execute([$name, $email, $phone, $id]);
    }

    public function deleteContact($id) {
        $query = "DELETE FROM contacts WHERE id = ?";
        $statement = $this->conn->prepare($query);
        return $statement->execute([$id]);
    }
}