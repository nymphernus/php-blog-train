<header class="d-flex flex-column flex-md-row align-items-center p-3 px-md-4 mb-3 bg-white border-bottom shadow-sm">
    <h5 class="my-0 me-md-auto fw-normal"><a style="outline-style: none; text-decoration: none; color: black" href="/">PHP Блог</a></h5>
    <?php
        if (!isset($_COOKIE['log']) || $_COOKIE['log'] === ''):
    ?>
    <a class="btn btn-outline-primary me-2" href="/Вход">Войти</a>
    <a class="btn btn-outline-primary" href="/Регистрация">Регистрация</a>
    <?php
        else:
    ?>
    <a class="btn btn-outline-secondary p-2 m-2" href="/Редактирование">Добавить статью</a>
    <a class="btn btn-outline-primary p-2 me-2" href="/Профиль">Профиль</a>
    <?php
        endif;
    ?>
</header>