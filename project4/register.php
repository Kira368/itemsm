<?php
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = trim($_POST["login"]);
    $password = trim($_POST["password"]);

    if ($login === "" || $password === "") {
        $message = "Заполните все поля";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE login = ?");
        $check->bind_param("s", $login);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Логин уже занят";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO users (login, password) VALUES (?, ?)");
            $stmt->bind_param("ss", $login, $hash);

            if ($stmt->execute()) {
                $message = "Регистрация успешна!";
            } else {
                $message = "Ошибка регистрации";
            }
        }
    }
}
?>



<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
</head>
<body>

<h2>Регистрация</h2>

<form method="post">
    <input type="text" name="login" placeholder="Логин"><br><br>
    <input type="password" name="password" placeholder="Пароль"><br><br>
    <button type="submit">Зарегистрироваться</button>
</form>

<p><?= $message ?></p>

</body>
</html>


</body>
</html>