<!DOCTYPE html>
<html lang="ru">
<head>
    <?php
    $website_title = 'Регистрация на сайте';
    require 'blocks/head.php'; ?>
</head>
<body class="d-flex flex-column min-vh-100">
    <?php require 'blocks/header.php'; ?>

    <main class="container my-5 flex-grow-1">
        <div class="row">
            <div class="col-md-8">
                <h4>Форма регистрации</h4>
                <form>
                    <label for="username">Ваше имя</label>
                    <input type="text" name="username" id="username" class="form-control">

                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control">

                    <label for="login">Логин</label>
                    <input type="text" name="login" id="login" class="form-control">

                    <label for="pass">Пароль</label>
                    <input type="password" name="pass" id="pass" class="form-control">

                    <div class="alert alert-danger mt-2" id="errorBlock"></div>

                    <button type="button" id="reg_user" class="btn btn-success mt-3" name="button">Зарегистрироваться</button>
                </form>
            </div>
            <?php require 'blocks/aside.php'; ?>
        </div>
    </main>




    <?php require 'blocks/footer.php'; ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <script>
        $('#reg_user').click(function() {
           var name = $('#username').val();
           var email = $('#email').val();
           var login = $('#login').val();
           var pass = $('#pass').val();

           $.ajax({
               url: '/registration/reg_action.php',
               type: 'POST',
               cache: false,
               data: {'username': name, 'email': email, 'login': login, 'pass': pass},
               dataType: 'html',
               success: function(data) {
                   if (data == 'Готово') {
                       $('#reg_user').text('Регистрация выполнена');
                       $('#errorBlock').hide();
                   } else {
                       $('#errorBlock').show();
                       $('#errorBlock').text(data);
                   }
               }
           });
        });
    </script>
</body>
</html>