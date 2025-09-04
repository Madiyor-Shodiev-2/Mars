<?php

$float = (INT)(0.8 * 10);
$float1 = (INT)((0.1 + 0.7)*10);
$float2 = 1.2e4;
$float3 = 7123E-10;
// 0.000007123
$float4 = 1_234.123;

echo $float. 
    "<br>". 
    $float1. 
    "<br>". 
    $float2.
    "<br>". 
    $float3;

echo "<hr>";

echo PHP_FLOAT_MAX;
echo "<br>";
echo PHP_FLOAT_MIN;

echo "<hr>";

echo (float) FALSE;
echo (float) TRUE * -0.1;
echo (Float) NULL;
echo (float) -INF;
echo (float) array(1);
echo (float) "1.12string";

echo "<hr>";

$a = 1.23456789;
$b = 1.23456780;
$epsilon = 0.00001;

echo $a . "<br>";

echo abs($a - $b);

if (abs($a - $b) < $epsilon) {
    echo "true";
}

echo "<hr>";


/* 
<?php

$a = 1.234;
$b = 1.2e3;
$c = 7E-10;
$d = 1_234.567; // Начиная с PHP 7.4.0

?>

Поддержка подчёркиваний в числах появилась с PHP 7.4.0:

LNUM          [0-9]+(_[0-9]+)*
DNUM          ({LNUM}?"."{LNUM}) | ({LNUM}"."{LNUM}?)
EXPONENT_DNUM (({LNUM} | {DNUM}) [eE][+-]? {LNUM})

Размер числа с плавающей точкой зависит от платформы, хотя максимум обычного значения с плавающей точкой составляет примерно 1.8e308 с точностью около 14 десятичных цифр (64-битный формат стандарта IEEE). 

*/
