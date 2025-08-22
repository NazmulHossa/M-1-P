<?php 

$number=-4;
if($number>0){
    $result = "Positive Number";
}elseif($number<0){
    $result = "Negative Number";
}else{
    $result = "Zero";
}

if($number%2==0){
    $check = "<br>Even Number";
}else{
    $check = "<br>Odd Number";
}
if ($number == 0) {
    echo "The number $number is Zero (neither positive nor negative, but Even)";
} else {
    echo "The number $number is $result and $check";
}
?>