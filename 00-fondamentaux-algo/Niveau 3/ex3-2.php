<?php

function mySubstring($str, $start, $end = null){
    if ($end === null) {
        $end = strlen($str)-1;
    }
    if($end <= $start){
        return "Extraction impossible";
    }
    $str = str_split($str);
    $strC = "";
    for($i = $start ; $i <= $end; $i++){
        $strC .= "$str[$i]";
    }
    $strC = "$strC"."\n";

    return str_replace(" ", "", $strC,);
}

echo mySubstring('hello world', 0, 5);
echo mySubstring('hello world', 6);