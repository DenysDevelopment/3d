<?php
// Проверка инициализации сессии
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$_SESSION['wdw'] = 'maksym valerij';

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");

// Включение файла с подключением к базе данных
require '../connect.php';

// Получение данных из тела запроса
$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['email'], $data['password'])) {
    $email = $data['email'];
    $password = $data['password'];

    // Проверка данных пользователя
    $sql = "SELECT id, username, password FROM users WHERE email=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Установка данных сессии
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['name'] = $row['username'];
            session_write_close(); // Закрытие сессии для записи

            echo json_encode(["success" => true, "message" => "Вход успешно выполнен!"]);
        } else {
            echo json_encode(["success" => false, "message" => "Неверный пароль."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Пользователь с таким email не найден."]);
    }

    $stmt->close();
} else {
    echo json_encode(["success" => false, "message" => "Некорректные данные."]);
}

$conn->close();
?>
