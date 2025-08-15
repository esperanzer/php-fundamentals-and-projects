<?php
//  Mini Exercise-echo vs return
// 2️⃣ return
// Purpose: Sends a value back to the code that called the function.
// Effect: You can store it, manipulate it, or decide whether to print it later.
// Write a function add($a, $b) that returns the sum.
// Write another function saySum($a, $b) that echoes the sum.
// Call both and see the difference.
//1

//returns the sum
function add($a, $b)
{
    return $a + $b;
}
$sum = add(7, 10);   // store value
echo "$sum \n"; // Output: 17

//2
// echoes the sum directly
function saySum($a, $b)
{
    echo $a + $b; //no return here
    echo saySum(5, 65); //output 70

}
