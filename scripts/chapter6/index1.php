<?php

$str = <<<EOD
Пример строки,
которую записали heredoc-синтаксисом
в несколько строк.
EOD;

class Foo
{
    var $foo;
    var $bar;

    function __construct()
    {
        $this->foo = 'PHP';
        $this->bar = array('Bar1', 'Bar2', 'Bar3');
    }
}

$foo = new Foo();
$name = 'Александр';


echo <<<EOT
Mani ismim $name. Man $foo->foo da kod yozaman.
Man endi bu narsani ekranga chiqaraman {$foo->bar[1]}.
Bu narsa A ni korsatadi: \x41
EOT;

