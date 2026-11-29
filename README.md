# Contact Hub

## Project Description
Contact Hub is a secure contact management system developed using PHP and MySQL. The project follows the MVC architecture without using any frameworks.

## Features
- View the contact list.
- Add, edit, and delete contacts.
- Admin login and logout.
- Input validation.
- Hand-drawn user interface.

## Technologies Used
- PHP
- MySQL
- HTML
- CSS
- PDO
- XAMPP
- Git and GitHub

## Project Structure
- models: Handles database operations.
- views: Contains the user interface pages.
- controllers: Handles application logic.
- assets: Contains the CSS stylesheet.
- index.php: Handles routing.
- db.php: Manages the database connection.
- database.sql: Contains the database structure.
- create_admin.php: Creates the admin account.

## Setup Instructions

1. Install XAMPP.
2. Copy the contact_hub folder into C:\xampp\htdocs.
3. Start Apache and MySQL.
4. Open phpMyAdmin at http://localhost/phpmyadmin/.
5. Import database.sql into the local server.
6. Check the database connection settings in db.php.
7. Open the terminal inside the project folder and run:

   C:\xampp\php\php.exe create_admin.php

8. Enter an admin password of at least 12 characters.
9. Open http://localhost/contact_hub/ in the browser.
10. Log in using the username admin and the password created in step 8.

## Security Measures

- PDO Prepared Statements: Used to prevent SQL injection.
- htmlspecialchars(): Used to escape displayed data and prevent XSS.
- Password Hashing: Uses password_hash() to securely store the admin password.
- Password Verification: Uses password_verify() to verify login credentials.
- Server-side Validation: Checks contact details before saving them.
- Session Management: Controls admin authentication.
- Access Control: Only authenticated admins can add, edit, or delete contacts.
- CSRF Protection: Uses security tokens to protect POST requests.
- POST Requests: Prevents deletion and logout through direct GET requests.

## Academic Integrity and AI Disclosure

ChatGPT was used as an assistant during project development, including coding, debugging, security, UI design, and documentation. I reviewed and tested the project locally.

Other sources or tools used: [None]

Student Name: [***REMOVED***]

Student ID: [***REMOVED***]

Signature: [***REMOVED***]