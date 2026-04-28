
<?php
require 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $login = trim($_POST["login"]);
    $password = trim($_POST["password"]);

    if ($login === "" || $password === "") {
        $message = "Заполните все поля";
    } else {
        $stmt = $conn->prepare("SELECT password FROM users WHERE login = ?");
        $stmt->bind_param("s", $login);
        $stmt->execute();
        $stmt->store_result();


        if ($stmt->num_rows === 1) {
            $stmt->bind_result($hash);
            $stmt->fetch();

            if (password_verify($password, $hash)) {
                $message = "✅ Авторизация прошла успешно";
            } else {
                $message = "❌ Неверный пароль";
            }
        } else {
            $message = "❌ Пользователь не найден";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Авторизация</title>
</head>
<body>

<h2>Авторизация</h2>

<form method="post">
    <input type="text" name="login" placeholder="Логин"><br><br>
    <input type="password" name="password" placeholder="Пароль"><br><br>
    <button type="submit">Войти</button>
</form>

<p><?= $message ?></p>

</body>
</html>

