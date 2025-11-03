<?php


function myPush($arr,$element){
    $arr[] = $element;
    print_r($arr);
}

$arr1 = [1,2,3];
myPush($arr1, 4);


$arr2 = [];
myPush($arr2, 'hello');