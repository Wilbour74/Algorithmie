<?php

function myPop(&$arr){
    $count = count($arr);
    $maxValue = $arr[$count-1];
    unset($arr[$count-1]);
    return $maxValue;
}

$arr1 = [1,2,3,4];
$removed = myPop($arr1);
echo "$removed\n";
print_r($arr1);
// echo "$removed\n";
// var_dump($arr1);