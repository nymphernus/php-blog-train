<?php
// 1. Получение и базовая очистка
$login    = trim($_POST['login'] ?? '');
$pass     = trim($_POST['pass'] ?? '');

$error = '';

if (mb_strlen($login) < 5 || mb_strlen($login) > 25) {
    $error = 'Введите логин';
}
else if (mb_strlen($pass) < 5 || mb_strlen($pass) > 32) {
    $error = 'Введите пароль';
}

if ($error != '') {
    echo $error;
    exit();
}

// 5. Хеширование
$hash = $login;
$pass_hash = md5($pass . $hash);

// 6. Подключение и запись в БД
require_once '../../connect.php';

$sql = 'select id from users where login = :login and pass = :pass';
$query = $pdo->prepare($sql);
$query->execute(['login' => $login, 'pass' => $pass_hash]);

$user = $query->fetch(PDO::FETCH_OBJ);
if($user->id == 0)
    echo 'Такого пользователя не существует';
else {
    setcookie('log', $login, time() + (86400 * 30), "/");
    echo 'Готово';
}