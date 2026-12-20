<?php
$title = trim($_POST['title'] ?? '');
$intro    = trim($_POST['intro'] ?? '');
$text    = trim($_POST['text'] ?? '');

$error = '';

if (mb_strlen($title) < 3 || mb_strlen($title) > 255) {
    $error = 'Введите название статьи';
}
else if (mb_strlen($intro) < 3) {
    $error = 'Введите интро для статьи';
}
else if (mb_strlen($text) < 3) {
    $error = 'Введите текст статьи';
}

if ($error != '') {
    echo $error;
    exit();
}


require_once '../connect.php';

$sql = 'INSERT INTO articles (title, intro, text, date, author) VALUES (?, ?, ?, ?, ?)';
$query = $pdo->prepare($sql);
$query->execute([$title, $intro, $text, time(), $_COOKIE['log']]);

echo 'Готово';