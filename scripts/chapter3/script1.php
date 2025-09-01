<?php

/**
 * round
 * intval
 * (int) (integer)
 * sqrt
 */

function printAandBr($a)
{
    echo "{$a} <br>";
}

$float = 127.73;

$qoutient = 25 / 7;

echo $qoutient . "<br>";
echo ((int) $qoutient) . "<br>";
echo round($qoutient) ."<br>";

echo (integer) $float ."<br>";
echo (int) $float ."<br>";
echo round($float) ."<br>";
echo intval($float) . "<br>";

echo intval(FALSE) . "<br>";
echo intval(TRUE) . "<br>";

echo "<hr>";



// Огромное число с плавающей точкой (больше 64-битного int)
$float = 9.22337203685473412563712831238975123808e18; // чуть больше 2^63

// Приводим к int
$int = (int)$float;

echo "Float:  $float\n";
echo "Int:    $int\n";

echo (int) -INF;
echo (int) ((0.7 + 0.1) * 10); // выводит 7!

echo "<hr>";
$x = 07;
echo $x ."<br>";

/*



*/
