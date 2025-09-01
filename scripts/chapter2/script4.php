<?php

$active = true;
$notification = false;
$action = null;
$show_separators = false;

// «==» — оператор, который проверяет
// эквивалентность и возвращает логическое значение
if ($action == "show_version") {
    echo "Версия 1.23";
}

// это необязательно...
if ($show_separators == TRUE) {
    echo "<hr>\n";
}

// ...потому что у следующего тот же смысл:
if ($show_separators) {
    echo "<hr>\n";
}

class Cat
{
    public $name;
}

var_dump((bool) "");        // bool(false)
var_dump((bool) "0");       // bool(false)
var_dump((bool) 1);         // bool(true)
var_dump((bool) -2);        // bool(true)
var_dump((bool) "foo");     // bool(true)
var_dump((bool) 2.3e5);     // bool(true)
var_dump((bool) array(12)); // bool(true)
var_dump((bool) array());   // bool(false)
var_dump((bool) "false");   // bool(true)

function remove_element($element, $array) {
    $index = array_search($element, $array);
    if ($index !== FALSE) {  // только если элемент найден
        unset($array[$index]);
    }
    return $array;
}

$array = ['A', 'B', 'C'];
$array = remove_element('A', $array); // удалит 'A'
$array = remove_element('X', $array); // ❌ тоже удалит 'A', потому что FALSE → 0

var_dump($array);

$ballar = [123, 1412, 12312,123];

echo $ballar[FALSE];

echo "<br>";

$var1 = TRUE;
$var2 = FALSE;

echo $var1; // Отобразит число 1
echo $var2; // Не отобразит ничего

echo (int)$var2; // Отобразит число 0 для false

echo "<br>";

$t = !0; // Это будет === true
$f = !1; // Это будет === false

echo $t . "<br>";
echo (int)$f;
$a = !array();      // Это будет === true (пустой массив считается false)
$a = !array('a');   // Это будет === false (непустой массив считается true)
$s = !"";           // Это будет === true (пустая строка считается false)
$s = !"hello";      // Это будет === false (непустая строка считается true)


/* 
x

*/