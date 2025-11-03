<?php

function myRepeat($str, $count){
    $result = "";
    for($i = 0; $i < $count; $i++){
        $result .= $str;
    }
    return $result;
}

echo myRepeat("abc", 3);
echo "\n";
echo myRepeat("x", 5);
echo "\n";
echo myRepeat("hello", 0);
echo "\n";
