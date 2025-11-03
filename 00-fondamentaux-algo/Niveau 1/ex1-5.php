<?php

function myReverse($arr){
    $count = count($arr) -1;
    $newArr = [];
    for($i = $count; $i >= 0; $i--){
        $newArr[] = $arr[$i];
    }
    return $newArr;
}

$arr1 = [1, 2, 3, 4, 5];
$arr1 = myReverse($arr1);
print_r($arr1);

$arr2 = ['a', 'b', 'c'];
$arr2 = myReverse($arr2);
print_r($arr2);
