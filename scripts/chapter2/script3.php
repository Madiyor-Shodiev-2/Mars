<?php

$var = 12;
$helper = null;
$tereri = NuLl;
$youtube = NUll;

unset($var);

echo is_null($tereri);
echo get_debug_type($helper);
echo get_debug_type($tereri);
echo get_debug_type($youtube);

$a = array();

if($a == null){
    echo "That variable is null ==";
} else if($a === null) {
    echo "That variable is null ===";
} else if(is_null($a)) {
    echo "That variable is null is_null";
}

