<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

require '../connect.php';

// Получение данных из тела запроса
$data = json_decode(file_get_contents("php://input"), true);
$user = $data['name'];
$email = $data['email'];
$pass = $data['password'];


$sql = "SELECT id FROM users WHERE username='$user' OR email='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo json_encode(["message" => "Вже є така людина."]);
} else {
    $hashed_password = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, email, password) VALUES ('$user', '$email', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["message" => "Реєстрація пройшла успішно!"]);
    } else {
        echo json_encode(["message" => "Ошибка: " . $sql . "<br>" . $conn->error]);
    }
}

$conn->close();
?>