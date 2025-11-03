<?php

function myCharAt($str, $index){
    $str = str_split($str);
    if(isset($str[$index])){
        return $str[$index]."\n";
    } else{
        return "Pas trouvé\n";
    }
}

echo myCharAt('hello', 1);
echo myCharAt('hello', 10);