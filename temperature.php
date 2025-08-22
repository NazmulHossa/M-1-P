<?php 
$temperature=99;
$scale="F";

if($scale=="C"){
    $converted=($temperature*9/5)+32;
    echo "$temperature °C is equal to $converted °F";
}else{
    $converted=($temperature-32)*5/9;
    echo "$temperature °F is equal to $converted °C";
}
