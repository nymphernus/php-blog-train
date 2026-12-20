<?php
    $user     = 'admin';
    $password = '1234';
    $db       = 'default_train';
    $host     = 'db';
    $port     = '5432';

    $dsn = "pgsql:host=$host;port=$port;dbname=$db";
    $pdo = new PDO($dsn, $user, $password);