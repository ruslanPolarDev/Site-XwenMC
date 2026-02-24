<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];

    // Пример подключения к базе данных MySQL
    $servername = "localhost";
    $dbUsername = "username";
    $dbPassword = "password";
    $dbname = "database_name";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $dbUsername, $dbPassword);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Проверка наличия пользователя в базе данных
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user) {
            // Обновление прав пользователя (пример, изменение группы)
            $stmt = $conn->prepare("UPDATE users SET rank = 'Booster' WHERE username = :username");
            $stmt->execute([':username' => $username]);
            echo "Поздравляем! Ваш ранг обновлен на Booster.";
        } else {
            echo "Пользователь не найден.";
        }
    } catch(PDOException $e) {
        echo "Ошибка: " . $e->getMessage();
    }
}
?>
