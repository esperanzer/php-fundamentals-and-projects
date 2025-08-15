<?php
//"Given an array of numbers [1, 2, 3, 4, 5], write a PHP script that loops through the array and prints
// whether each number is even or odd."

$numbers = ["1", "2", "3", "4", "5"];
foreach($numbers as $number)
{
    if($number %2==0)
    {
        echo "$number is even. \n";
    }
    else{
        echo  "$number is old. \n";
    }
}
