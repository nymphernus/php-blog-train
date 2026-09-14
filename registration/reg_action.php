<?php
// 1. Получение и базовая очистка
$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$login    = trim($_POST['login'] ?? '');
$pass     = trim($_POST['pass'] ?? '');

$error = '';

$email = filter_var($email, FILTER_SANITIZE_EMAIL);

// 2. Валидация заполненности
if (empty($username) || empty($email) || empty($login) || empty($pass)) {
    $error = 'Заполните все поля!';
}
else if (mb_strlen($username) < 3 || mb_strlen($username) > 50) {
    $error = 'Имя должно быть от 3 символов!';
}
else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = 'Некорректный формат email!';
}
else if (mb_strlen($login) < 3 || mb_strlen($login) > 25) {
    $error = 'Логин должен быть от 3 до 25 символов!';
}
else if (mb_strlen($pass) < 3 || mb_strlen($pass) > 32) {
    $error = 'Пароль должен быть от 3 до 32 символов!';
}

if ($error != '') {
    echo $error;
    exit();
}

// 5. Хеширование
$hash = "andr0meda_ss0";
$pass_hash = md5($pass . $hash);

// 6. Подключение и запись в БД
$user     = 'admin';
$password = '1234';
$db       = 'default_db';
$host     = 'db';
$port     = '5432';

$dsn = "pgsql:host=$host;port=$port;dbname=$db";

$pdo = new PDO($dsn, $user, $password);

$sql = 'INSERT INTO users (name, email, login, pass) VALUES (?, ?, ?, ?)';
$query = $pdo->prepare($sql);
$query->execute([$username, $email, $login, $pass_hash]);

echo 'Готово';