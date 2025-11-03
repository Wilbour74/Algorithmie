<?php

function myFilter($arr, $callback){
    $count = count($arr);
    $newArr = [];
    for($i = 0 ; $i < $count ; $i++){
        if($callback($arr[$i])){
            $newArr[] = $arr[$i];    
        }
    }
    return $newArr;
}


$numbers = [1, 2, 3, 4, 5, 6];
$evens = myFilter($numbers, fn ($n) => $n % 2 === 0);
print_r($evens);

$words = ['hello', 'world', 'hi', 'javascript'];
$long = myFilter($words, fn($w) => strlen($w) > 4);
print_r($long);

