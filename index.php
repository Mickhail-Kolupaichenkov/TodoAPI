<?php
require_once 'config.php';

if (!extension_loaded('pdo_mysql')) {
    die(json_encode(['error' => 'PDO MySQL extension is required']));
}

require_once 'TaskController.php';
$controller = new TaskController();
$controller->handleRequest();
?>