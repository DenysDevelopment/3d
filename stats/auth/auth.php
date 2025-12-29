<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

require '../connect.php';

var_dump($_SESSION);
session_destroy();

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        "authenticated" => true,
        "user_id" => $_SESSION['user_id'],
        "name" => $_SESSION['name']
    ]);
} else {
    echo json_encode([
        "authenticated" => false,
        "message" => "Пользователь не авторизован."
    ]);
}
?>
