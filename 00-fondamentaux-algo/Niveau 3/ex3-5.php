<?php 

function myTrim($str){
    $newStr = str_replace(" ", "", $str);
    return $newStr;
}

echo myTrim('  hello  ');
echo "\n";
echo myTrim('  world');
echo "\n";
echo myTrim('test  ');
echo "\n";