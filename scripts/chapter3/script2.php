<?php

$integer_max = PHP_INT_MAX; #Десятычная система вычесления 0 1 2 3 4 5 6 7 8 9
$integer_min = PHP_INT_MIN; #Десятычная система вычесления 0 1 2 3 4 5 6 7 8 9

$number1 = 01; #Восмеричная система вычесления 0 1 2 3 4 5 6 7
$number2 = 0b001; #Двухзначная система вычесления 0 1
$number3 = 0x9A; #Шестнадцатьзначное система вычесления 0 1 2 3 4 5 6 7 8 9 A B C D E F

echo "Integer max value is: " . $integer_max . "<br>";
echo "Integer min value is: " . $integer_min . "<br>";
echo "Max size integer is: " . PHP_INT_SIZE;

echo "<hr>";

$number = 123;

echo (int) $number;

echo "<hr>";

$ip_address = explode('.', $_SERVER["REMOTE_ADDR"]);

echo var_dump($ip_address);

$ip = $ip_address[0] * 0X1000000
      + $ip_address[1] * 0X10000
      + $ip_address[2] * 0X100
      + $ip_address[3];

echo var_dump($ip);


$ipVal = $ip;

$ipArr = array(0 =>
            floor($ipVal / 0x1000000));

echo "<br>";


$ipVint   = $ipVal - ($ipArr[0] * 0x1000000); // для наглядности
echo var_dump(4 << 3);

// 

$ipArr[1] = ($ipVint & 0xFF0000) >> 16; #18
$ipArr[2] = ($ipVint & 0xFF00)   >> 8; #0
$ipArr[3] =  $ipVint & 0xFF; #1
$ipDotted = implode('.', $ipArr);

echo "<hr>" . $ipDotted;

/** Parse to int


*/
