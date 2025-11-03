<?php

function myEvery($arr, $callback){
    $count = count($arr);
    $every = false;
    for($i = 0; $i < $count; $i++){
        if($callback($arr[$i])){
            $every = true;
        } else{
            $every = false;
            break;
        }
    }

    if($every || empty($arr)){
        return true;
    }else{
        return 0;
    }
}

echo myEvery([2, 4, 6], fn($n) => $n % 2 === 0);
echo "\n";
echo myEvery([2, 3, 6], fn($n) => $n % 2 === 0);
echo "\n";
echo myEvery([], fn($n) => $n > 10);
echo "\n";