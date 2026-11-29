<?php

require_once __DIR__ . '/../models/contact.php';

class ContactController {
    private $contact;

    public function __construct($conn) {
        $this->contact = new Contact($conn);
    }

    public function index() {
        $contacts = $this->contact->getContacts();
        require __DIR__ . '/../views/contacts.php';
    }

    public function showAddForm() {
        require __DIR__ . '/../views/add.php';
    }

    public function showEditForm($id) {
        $contact = $this->contact->getContact($id);

        if (!$contact) {
            http_response_code(404);
            exit('Contact not found.');
        }

        require __DIR__ . '/../views/edit.php';
    }

    public function add($name, $email, $phone) {
        if (!$this->validate($name, $email, $phone)) {
            return false;
        }

        return $this->contact->addContact(
            trim($name), trim($email), trim($phone)
        );
    }

    public function edit($id, $name, $email, $phone) {
        if (!$this->validate($name, $email, $phone)) {
            return false;
        }

        return $this->contact->editContact(
            $id, trim($name), trim($email), trim($phone)
        );
    }

    public function delete($id) {
        return $this->contact->deleteContact($id);
    }

    private function validate($name, $email, $phone) {
        return trim($name) !== ''
            && strlen(trim($name)) <= 80
            && filter_var($email, FILTER_VALIDATE_EMAIL)
            && strlen($email) <= 255
            && preg_match('/^\+?[0-9]{7,15}$/', trim($phone));
    }
}