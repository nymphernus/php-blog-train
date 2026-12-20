<?php
    $number = 1; // integer целочисленный тип
    echo "Переменная равна = $number <br>";
    $number = 32;
    echo 'Переменная равна = ' . $number;

    $num = 4.6; // float числа с точкой

    $res = $number * $num;

    echo '<br> Переменная равна = ' . $res+1;

    $word = '<br> Переменная равна = ';
    echo $word . $res;

    $bool = false; // Булевое значение true (выводит 1 при печати) или false(выводит пустую строку при печати)

    $number += 5;
    $number++;
    echo $word . $number;

    echo '<br>' . PHP_VERSION . '<br>';

    define("PI", 3.14); // Константа

    echo PI. '<br>';
    echo defined("PI"); // true если константа существует
