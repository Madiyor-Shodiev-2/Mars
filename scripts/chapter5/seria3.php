<?php

$name = "123";
    
echo <<<"FOOBAR"
Привет, мир! $name
FOOBAR;

echo "<hr>";

$juice = "яблочного";

echo "Он выпил немного $juice сока." . PHP_EOL;

const foo = 'bar';
$foo = 'foo';
$bar = 'bar';

var_dump("$foo");
var_dump("$(foo)");

echo "<hr>";

echo "Строка не содержит переменных $ для интерполяции<br>";
echo "Строка не содержит переменных $\n для интерполяции<br>";
echo "Строка не содержит переменных $2 для интерполяции<br>";
echo "Строка не содержит переменных get для интерполяции<br>";

echo "<hr>";

$juices = array('яблочного', 'апельсинового', 'string_key' => 'фиолетового');

echo "Он выпил немного $juices[0] сока.";
echo PHP_EOL;
echo "Он выпил немного $juices[1] сока.";
echo PHP_EOL;
echo "Он выпил немного $juices[string_key] сока.";
echo PHP_EOL;

class A
{
    public $s = "string";
}

$o = new A();

echo "Значение свойства объекта: $o->s.";

echo "<hr>";

