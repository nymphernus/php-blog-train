<!DOCTYPE html>
<html lang="ru">
<head>
    <?php
    $website_title = 'Вход в аккаунт';
    require '../../blocks/head.php'; ?>
</head>
<body class="d-flex flex-column min-vh-100">
<?php require '../../blocks/header.php'; ?>

<main class="container my-5 flex-grow-1">
    <div class="row">
        <div class="col-md-8">
            <?php
                if (!isset($_COOKIE['log']) || $_COOKIE['log'] === ''):
            ?>
            <h4>Форма входа</h4>
            <form>
                <label for="login">Логин</label>
                <input type="text" name="login" id="login" class="form-control">

                <label for="pass">Пароль</label>
                <input type="password" name="pass" id="pass" class="form-control">

                <div class="alert alert-danger mt-2" id="errorBlock"></div>

                <button type="button" id="login_user" class="btn btn-success mt-3" name="button">Войти</button>
            </form>
            <?php
                else:
            ?>
                    <h2><?=$_COOKIE['log']?></h2>
                    <button class="btn btn-danger" id="exit_btn">Выйти</button>
            <?php
                endif;
            ?>
        </div>
    </div>
</main>




<?php require '../../blocks/footer.php'; ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
    $('#login_user').click(function() {
        var login = $('#login').val();
        var pass = $('#pass').val();

        $.ajax({
            url: '/auth/login/login_action.php',
            type: 'POST',
            cache: false,
            data: {'login': login, 'pass': pass},
            dataType: 'html',
            success: function(data) {
                if (data == 'Готово') {
                    $('#login_user').text('Вход выполнен');
                    $('#errorBlock').hide();
                    document.location.reload(true);
                } else {
                    $('#errorBlock').show();
                    $('#errorBlock').text(data);
                }
            }
        });
    });


    $('#exit_btn').click(function() {
        $.ajax({
            url: '/auth/login/exit.php',
            type: 'POST',
            cache: false,
            data: {},
            dataType: 'html',
            success: function(data) {
                document.location.reload(true);
            }
        });
    });
</script>

</body>
</html>