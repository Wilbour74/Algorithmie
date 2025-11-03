<?php

function mySome($arr, $callback){
   $count = count($arr);
   $some = false;
   for($i = 0; $i < $count; $i++){
        if($callback($arr[$i])){
            $some = true;
            break;
        } else{
            $some = false;
        }
    }

    if($some){
        return true;
    }else{
        return 0;
    }
}

echo mySome([1, 3, 5], fn($n) => $n % 2 === 0);
echo "\n";
echo mySome([1, 3, 4], fn($n) => $n % 2 === 0);
echo "\n";
echo mySome([], fn($n) => $n > 10);