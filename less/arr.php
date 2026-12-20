<?php
$arr_1 = array(1, 4.2, 'test', true);
$arr_2 = [5, 7];
$arr_3 = array();
//$arr_3 = [];
$arr_3[0] = 5;
echo $arr_3[0];

echo '<br>';

$arr_4 = array(array(3, 6, 9), array(12, 15, 18));
$arr_4[1][2] = 6;
echo $arr_4[1][2];

echo '<br>';

$arr_5 = array("short" => "Dict", "long" => "Dictiary");
$arr_5["long"] = "Dictionary";
echo $arr_5["long"];

echo '<br>';

foreach ($arr_5 as $key => $value)
    echo 'Ключ: ' . $key . ', значение: ' . $value . '<br>';