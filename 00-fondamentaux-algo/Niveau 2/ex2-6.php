<?php

function myConcat($arr, ...$arrays){
    foreach($arrays as $array){
        if(is_array($array)){
            foreach($array as $a){
                $arr[] = $a;
            }
        } else{
            $arr[] = $array;
        }
    }
    return $arr;
}

$arr1 = [1,2];
$arr2 = [3,4];
$arr3 = [5,6];

print_r(myConcat($arr1, $arr2, $arr3));
print_r(myConcat([1], 2, [3,4]));