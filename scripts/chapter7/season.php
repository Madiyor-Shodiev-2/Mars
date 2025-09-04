<?php

define("TEST", "TEST STRING");

const TESTING = "That develop is testing!"; 

$const = get_defined_constants();

echo <<<END
{$const['TESTING']}
END;

/**
 * Bu narsa tog'ri ishlavoti heredioc ga const value tashomiman
 * Chunki constda dollar belgisi yo'q
 */