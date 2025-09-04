<?php

$string = "a";

var_dump($string[2]);
var_dump($string[7]);

var_dump($string[7] === '');
var_dump(isset($string[7]));
var_dump($string[7] === null);

// saeed.abror

echo "<hr>";

$number = "0.299";

//DNUM             ([0-9]*[\.]{LNUM}) | ({LNUM}[\.][0-9]*)

echo "(2345.424516253)";