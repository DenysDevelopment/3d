<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$servername = "aviastaf.mysql.tools";
$username = "aviastaf_stats";
$password = "_i9ykY3A6)";
$dbname = "aviastaf_stats";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Ошибка подключения: " . $conn->connect_error]));
}
?>
