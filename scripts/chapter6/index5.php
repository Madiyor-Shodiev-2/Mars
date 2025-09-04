<?php

/**
 * substr
 * substr_replace()
 */

$str = "This is a test.";
$first = $str[0];
var_dump($first);

$third = $str[2];
var_dump($third);

$str = "This is still a test";
$last = $str[strlen($str)-1];
var_dump($last);

$str = "Look at the sea";
$str[strlen($str)-1] = "s";
var_dump($str);