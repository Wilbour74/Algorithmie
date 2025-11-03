<?php

function myMap($arr, $callback){
    $count = count($arr);
    $newArr = [];
    for($i = 0; $i < $count; $i++){
        $newArr[] = $callback($arr[$i]);
    }

    return $newArr;
}

$numbers = [1, 2, 3, 4];
$doubled = myMap($numbers , fn($n) => $n * 2);
print_r($doubled);

$words = ['hello', 'world'];
$upper = myMap($words, fn($w) => strtoupper($w));
print_r($upper);