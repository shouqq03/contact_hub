<?php

require_once 'db.php';
require_once 'controllers/ContactController.php';

$controller = new ContactController($conn);
$controller->index();