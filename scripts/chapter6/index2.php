<?php

function foo()
{
    static $foo = <<<FOO
    Man statik o'zgaruvchiman. Shunga man <"Shu narsada heredox da bemalol foydalaboliman">
    FOO;
}

class Foo
{
    const BAR = <<<FOOBAR
    MANI OZGARTIRIBI BOMIDI!
    FOOBAR;
    public $baz = <<<FOOBAR
    MAN FOO degan classni oddiy bir qismiman
    FOOBAR;
}

