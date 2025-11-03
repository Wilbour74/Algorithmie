<?php

function mySplit($str, $separator){
    if(empty($separator)){
        $str = str_split($str);
    } else{
        $str = explode($separator, $str);
    }
    return $str;
}

print_r(mySplit("hello world", " "));
print_r(mySplit('a,b,c', ','));
print_r(mySplit('hello', ''));