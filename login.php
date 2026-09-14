<!DOCTYPE html>
<html lang="ru">
<head>
    <?php
    $website_title = 'Вход в аккаунт';
    require 'blocks/head.php'; ?>
</head>
<body class="d-flex flex-column min-vh-100">
<?php require 'blocks/header.php'; ?>

<main class="container my-5 flex-grow-1">
    <div class="row">
        <div class="col-md-8">
            <h4>Форма входа</h4>
            <form action="registration/reg_action.php" method="post">
                <label for="username">Ваше имя</label>
                <input type="text" name="username" id="username" class="form-control" required>
            </form>
        </div>
        <?php require 'blocks/aside.php'; ?>
    </div>
</main>




<?php require 'blocks/footer.php'; ?>
</body>
</html>