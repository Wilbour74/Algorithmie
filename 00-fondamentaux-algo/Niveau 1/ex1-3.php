<?php

function myIndexOf($arr, $element){
    $find = false;
    $key = 0;
    $count = count($arr);
    for($i = 0; $i < $count; $i++){
        if($arr[$i] === $element){
            $key = $i;
            $find = true;
            break;
        }
    }

    if($find === true){
        echo "$key\n";
    }
    else{
        echo "-1\n";
    }
}

myIndexOf([1, 2, 3, 2], 2);
myIndexOf([1, 2, 3], 5);
myIndexOf(['a', 'b', 'c'], 'b');
