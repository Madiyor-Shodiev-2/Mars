<?php

$number  = 010;
$number2 = "010";

var_dump($number);
var_dump($number2);

// Решения
var_dump(octdec((string)$number2));
var_dump(base_convert("010", 8, 16));
var_dump(intval($number2, 8));

echo "<hr>";

var_export((int) "010"); // 10
var_export(intval("010"));    // 10
var_export(intval("010", 8)); // 8
var_export(intval("010", 8));

echo "<hr>";

/**
 * dechex это перевод на 16 система вычесления 
 * intval переводит на десятичную система из опредленного системы счиления
 *      "0010" 2 -> 2; "0010" 8 -> 8
 * base_convert берет стринг берет ее систему вычесления и переводит в x систему вычесления
 *     0010 2 -> 10 = 2 | 0010 8 -> 10 = 8
 * 
 */
var_dump(base_convert("2724838310", 10, 16));
echo(dechex("2724838310"));

echo "<hr>";

echo 5 << 5;
echo intval("10100000", 2);

/** 
 * 0101
 * 1010 <- 1
 * 0001 0100 <- 2
 * 0010 1000 <- 3
 * 0101 0000 <- 4
 * 1010 0000 <- 5
*/

echo "<hr>";

echo base_convert("100", 16, 10);
echo "<br>";
echo pow(16, 5);

