<?php
$y = 12;
function registerUser($email){

   echo $email .' User registered'; 
}

//registerUser('joe');
function sum ($n1=12,$n2=12){
    return $n1 + $n2;
}
//$number = sum(11,12);
//echo $number;
$number = sum();
//echo $number;;
///------------anonymous function---------------
// $subtract = function($n1,$n2){
//     return $n1 -$n2;
// };
// echo $subtract(10,5);
///////------------arrow function------------0
// arrow function
// $multiply = fn($n1,$n2)=> $n1 * $n2;
// echo $multiply(9,9);


?>