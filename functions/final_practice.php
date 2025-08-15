<?php
// Write 3 separate small functions, each taking one argument and returning a simple result.
// Examples of “simple” things they can do:
// Double the number.
// Add 5 to the number.
// Square the number.
// Then write a 4th function that:
// Calls all three of your first functions inside it.

// Combines their results (e.g., adds them together, puts them in an array, etc.).
//1.
// function doubleNumber($num)
// {
//     return $num * 2;
// }
// $result = doubleNumber(6);
// echo $result;

//2.
// function AddToNumber($num)
// {
//     return $num + 5;
// }
// $result = AddToNumber(3);
// echo $result;

//3.
function square($num)
{
    return $num * $num;
}
$result = square(7);
echo $result;
