<?php

function myFind($arr, $callback){
    $count = count($arr);
        for($i = 0; $i < $count; $i++){
            if($callback($arr[$i])){
                return $arr[$i];
                break;
            }
        }
}

$numbers = [1, 2, 3, 4, 5];
$found = myFind($numbers, fn($n) => $n > 3);

print_r($found);
echo "\n";
$users = [
    [ 'name' => 'Alice', 'age' => 25 ],
    [ 'name' => 'Bob',   'age' => 30 ],
];

$user = myFind($users, fn($u) => $u['name'] === 'Bob');
print_r($user);