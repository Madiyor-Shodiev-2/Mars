<?php

//  settype(mixed &$var, string $type): bool

/**
 * 
 *   "boolean" или "bool"
 *   "integer" или "int"
 *   "float" или "double"
 *   "string"
 *   "array"
 *   "object"
 *    "null"
 */

$foo = "5bar";
$bar = true;

settype($bar, "string");
settype($foo, "int");

var_dump($foo, $bar);