<?php
session_start(); // Инициализация сессии
header("Content-Type: application/json");

// Удаление всех данных сессии
session_unset();
session_destroy();

echo json_encode(["message" => "Выход выполнен успешно."]);
?>