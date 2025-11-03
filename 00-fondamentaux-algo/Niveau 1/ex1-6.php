<?php

function myJoin($arr, $separator = ","){
    $count = count($arr);
    if($count !== 0){
        $str = "$arr[0]"."$separator";
        
        for($i = 1 ; $i < $count-1 ; $i++){
            $str .= "$arr[$i]"."$separator";
        }
        $last = $count-1;
        $str .= "$arr[$last]";
        return $str;
    }
    else{
        return "";
    }
}

echo myJoin([1, 2, 3], '_');
echo "\n";
echo myJoin(['a', 'b', 'c'], ' ');
echo "\n";
echo myJoin([1,2,3]);
echo "\n";
echo myJoin([], '-');

