<?php
$x = 8;
$y = 12;
$bool = false;
if ($x != $y && $bool == false)
    echo 'Переменные не равны';
echo '<br>';
if ($x > $y || !$bool)
    echo 'Переменная x больше';

echo '<br>';

if ($x == 12) {
    echo 'Первая проверка';
} elseif ($x == 8) {
    echo 'Полу проверка';
} else {
    echo 'Вторая проверка';
}
echo '<br>';

echo $x == 59 ? 'True' : 'False';

echo '<br>';

echo '' == false ? 'True' : 'False';
echo '' === false ? 'True' : 'False'; //Проверка ещё и типа данных, тут они разные

echo '<br>';

$num = 4;
switch ($num) {
    case "56":
        echo '$num = "56"';
        break;
    case "4":
        echo '$num = "4"';
    case "3":
        echo '$num = "3"';
        break;
    default:
        echo 'error';
}