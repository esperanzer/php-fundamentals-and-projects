<?php
//Write a PHP script that loops through a list of fruits and prints each fruit on a new line.”

$numbers = ["1", "2","3","4","5"];
foreach($numbers as $number)
{
    if($number % 2 ==0)
    {
        echo $number."\n";
    }
} 


   