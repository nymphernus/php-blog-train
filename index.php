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
                <br><a href="https://github.com/nymphernus/php-blog-train"> GitHub проекта </a><br>
                <a href="/Инъекции">Инъекции</a><br>
                <a href="/Переменные">Переменные</a><br>
                <a href="/Операторы">Условные операторы</a><br>
                <a href="/Массивы">Массивы</a>



            </div>
            <?php require 'blocks/aside.php'; ?>
        </div>
    </main>

    <?php require 'blocks/footer.php'; ?>


</body>
</html>