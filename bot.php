<?php
// Данные для подключения к базе данных
$servername = "bots0.mysql.tools";
$username = "bots0_avistaff";
$password = "Kx5j@E2#p5";
$dbname = "bots0_avistaff";

// Создание подключения
$conn = new mysqli($servername, $username, $password, $dbname);

// Проверка подключения
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL-запрос для получения данных из таблицы
$sql = "SELECT * FROM users";
$result = $conn->query($sql);


function secToArray($secs)
{
	$res = array();

	$res['days'] = floor($secs / 86400);
	$secs = $secs % 86400;

	$res['hours'] = floor($secs / 3600);
	$secs = $secs % 3600;

	$res['minutes'] = floor($secs / 60);
	$res['secs'] = $secs % 60;

	return $res;
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<title>Bot</title>

	<style>
	table {
		text-align: center;
	}

	td {
		padding: 10px;
	}
	</style>
</head>

<body>
	<?php
// Предположим, что $result - это результат выполнения запроса к базе данных

// Проверка наличия результатов
if ($result->num_rows > 1){
    // Вывод данных для каждой строки
    echo "<table border='1'><tr><th>ID</th><th>Імя</th><th>Годинини</th></tr>";
    while($row = $result->fetch_assoc()) {
        // Преобразование времени из секунд в часы, минуты и секунды
        $total_seconds = $row['time'];
        $hours = floor($total_seconds / 3600);
        $minutes = floor(($total_seconds % 3600) / 60);
        $seconds = $total_seconds % 60;

        // Форматирование времени в строки вида "X годин Y хвилин Z секунд"
        $formatted_time = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);

        echo "<tr><td>" . $row["id"]. "</td><td>" . $row["name"]. "</td><td>" . $formatted_time. "</td></tr>";
    }
    echo "</table>";
} else {
    echo "0 results";
}
?>

</body>

</html>

<?php
// Закрытие соединения
$conn->close();
?>