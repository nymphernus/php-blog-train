<?php
require_once '../connect.php';

$query = $pdo->query("SELECT * FROM users ORDER BY id DESC LIMIT 2");

//                while($row = $query->fetch(PDO::FETCH_ASSOC)) {
//                    echo '<h1>' . $row['login'] . '</h1><p><b>Email: </b>' . $row['email'] . '</p><br>';
//                }

while($row = $query->fetch(PDO::FETCH_OBJ)) {
    echo '<h1>' . $row->login . '</h1>'.
        '<p><b>Email: </b>' . $row->email . '</p>'.
        '<p><b>Имя: </b>' . $row->name . '</p>';
}

$name = 'Алексей';
$id = 1;
$sql = 'SELECT name, id, email FROM users WHERE name = :name AND id >= :id';
$query = $pdo->prepare($sql);
$query->execute(['name' => $name, 'id' => $id]);
$users = $query->fetchAll(PDO::FETCH_OBJ);
foreach ($users as $user) {
    echo '<h1>' . $user->name . '</h1>'.
        '<p><b>Email: </b>' . $user->email . '</p>';
}

$id = 3;
$sql = 'SELECT * FROM users WHERE id = :id';
$query = $pdo->prepare($sql);
$query->execute(['id' => $id]);
$user = $query->fetch(PDO::FETCH_OBJ);

echo $user->email;


$login = 'test123';
$email = 'test123@test.ru';
$name = 'Тестовик';
$pass = '1234';

//$sql = 'insert into users (login, email, name, pass) values (:login, :email, :name, :pass)';
//$query = $pdo->prepare($sql);
//$query->execute(['login' => $login, 'email' => $email, 'name' => $name, 'pass' => $pass]);

$pass = md5($pass . $login);
$email = 'upd@mail.ru';
//$sql = 'UPDATE users SET pass = :pass, email = :email WHERE login = :login';
//$query = $pdo->prepare($sql);
//$query->execute(['pass' => $pass, 'email' => $email, 'login' => $login]);

$id = 4;
//$sql = 'delete from users WHERE id = ?';
//$query = $pdo->prepare($sql);
//$query->execute([$id]);
