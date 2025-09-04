<?php

const DATA_KEY = 'const-key';
$great = 'здорово';

$arr = [
    '1',
    '2',
    '3',
    [41, 42, 43],
    'key' => 'Индексное значение',
    'const-key' => 'Ключ со знакамом минуса',
    'foo' => ['foo1', 'foo2', 'foo3']
];

echo "Это { $great}";
echo "Это {$great}";

echo "<hr>";

class Square
{
    public $width;
    public function __construct(int $width)
    {
        $this->width = $width;
    }
}

$square = new Square(5);

echo "Ширина квадрата составляет {$square->width}00 сантиметров";

echo "Это работает: {$arr['key']}";

echo "Работает: {$arr[DATA_KEY]}";

echo "Это работает: {$arr['foo'][2]}";


echo "C:\directory\{$great}.txt";

echo "C:\\directory\\{$great}.txt";

// Не работает, выводит: C:\directory\{fantastic}.txt
// echo "C:\directory\{$great}.txt";

// Работает, выводит: C:\directory\fantastic.txt
// echo "C:\\directory\\{$great}.txt" 