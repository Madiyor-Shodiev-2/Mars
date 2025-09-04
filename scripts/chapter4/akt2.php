<?php

/**
 * floor hamma kasr soni otvoradi
 * round bunda siz sozlasez boladi yahlitlashni
 * abs bu soni modulini qaytaradi
 */

$x = round(8 - 6.4, 2); // 1.5999999....
$y = 1.6;

echo abs(100.1 - 100) . "<br";

if (abs($x - $y) == 0) {
    echo "Числа равны";
}

echo "<hr>";

echo floor(69.1) . "<br>";

echo (69.1 - floor(69.1));

echo "<hr>";

