<?php
define('DB_HOST', 'localhost');
define('DB_PORT', 8889);
define('DB_NAME', 'todo_db');
define('DB_USER', 'root');
define('DB_PASS', 'root');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}
