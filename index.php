<!DOCTYPE html>
<html lang="ru">
<head>
    <?php
    $website_title = 'PHP Блог';
    require 'blocks/head.php'; ?>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php require 'blocks/header.php'; ?>


    <main class="container my-5 flex-grow-1">
        <div class="row">
            <div class="col-md-8">
                Основная часть сайта
                <br><a href="https://github.com/nymphernus/php-blog-train"> GitHub проекта </a>

                <?php
                $user     = 'admin';
                $password = '1234';
                $db       = 'default_train';
                $host     = 'db';
                $port     = '5432';

                $dsn = "pgsql:host=$host;port=$port;dbname=$db";
                $pdo = new PDO($dsn, $user, $password);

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

                ?>




            </div>
            <?php require 'blocks/aside.php'; ?>
        </div>
    </main>

    <?php require 'blocks/footer.php'; ?>


</body>
</html>