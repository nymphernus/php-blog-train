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
else if (mb_strlen($login) < 5 || mb_strlen($login) > 25) {
    $error = 'Логин должен быть от 5 до 25 символов!';
}
else if (mb_strlen($pass) < 5 || mb_strlen($pass) > 32) {
    $error = 'Пароль должен быть от 5 до 32 символов!';
}

if ($error != '') {
    echo $error;
    exit();
}

// 5. Хеширование
$pass = md5($pass . $login);

// 6. Подключение и запись в БД
require_once '../../connect.php';

$sql = 'INSERT INTO users (name, email, login, pass) VALUES (?, ?, ?, ?)';
$query = $pdo->prepare($sql);
$query->execute([$username, $email, $login, $pass]);

echo 'Готово';