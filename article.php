<?php
    if (!isset($_COOKIE['log']) || $_COOKIE['log'] === '') {
        header('Location: /Регистрация');
        exit();
    }
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <?php
    $website_title = 'Добавление статьи';
    require 'blocks/head.php'; ?>
</head>
<body class="d-flex flex-column min-vh-100">
<?php require 'blocks/header.php'; ?>

<main class="container my-5 flex-grow-1">
    <div class="row">
        <div class="col-md-8">
            <h4>Добавление статьи</h4>
            <form>
                <label for="title">Заголовок статьи</label>
                <input type="text" name="title" id="title" class="form-control">

                <label for="intro">Интро статьи</label>
                <textarea name="intro" id="intro" class="form-control"></textarea>

                <label for="text">Текст статьи</label>
                <textarea name="text" id="text" class="form-control"></textarea>


                <div class="alert alert-danger mt-2" id="errorBlock"></div>

                <button type="button" id="acticle_send" class="btn btn-success mt-3" name="button">Добавить</button>
            </form>
        </div>
    </div>
</main>




<?php require 'blocks/footer.php'; ?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
    $('#acticle_send').click(function() {
        var title = $('#title').val();
        var intro = $('#intro').val();
        var text = $('#text').val();

        $.ajax({
            url: '/ajax/add_acticle.php',
            type: 'POST',
            cache: false,
            data: {'title': title, 'intro': intro, 'text': text},
            dataType: 'html',
            success: function(data) {
                if (data == 'Готово') {
                    $('#acticle_send').text('Статья добавлена');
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