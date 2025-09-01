<?php

/**
 * is_array
 * get_debug_type
 * function() {};
 */

$a_bool = true;   // bool
$a_str  = "foo";  // string
$a_str2 = 'foo';  // string
$an_int = 12;     // int
$callable = function($a) { return $a; };

echo gettype($a_bool) . "<br>";
echo gettype($a_str)  . "<br>";
echo get_debug_type($a_str2) . "<br>";
echo get_debug_type($an_int) . "<br>";
echo get_debug_type($callable) . "<br>";
echo var_dump(is_float(123.123)) . "<br>";
echo var_dump(is_int(123)) . "<br>";
echo var_dump(is_string("asdasd")) . "<br>";
echo var_dump(is_array([123, 123, 123])) . "<br>";
echo var_dump(is_null(null)) . "<br>";
echo var_dump(is_bool(true)) . "<br>";
echo var_dump(is_integer(123)) . "<br>";
echo var_dump(is_callable($callable)) . "<br>";
// is_scalar()