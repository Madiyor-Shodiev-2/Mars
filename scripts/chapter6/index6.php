<?php

$str = "abc";

$keys = array(
    '1',
    '1.0',
    'x',
    '1x'
);

foreach ($keys as $key) {
    var_dump(isset($str[$key]));

    try{
        var_dump($str[$key]);
    } catch(Exception $e) {
        echo $e->getMessage();
    }

    echo "<br>";
}