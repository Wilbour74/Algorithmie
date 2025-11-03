<?php


function myIncludes($arr, $element){
    $find = false;
    foreach($arr as $a){
        if($a === $element){
            $find = true;
            break;
        } 
    }

    if($find === false){
        return 0;
    }else{
        return true;
    }
}


echo myIncludes([1,2,3], 2);
echo myIncludes([1, 2, 3], 5);
echo myIncludes([], 1);
