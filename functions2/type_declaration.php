<?php
//  Example: Parameter Type Declarations
//  The : int after the parentheses means the function will return an integer.

// function add(int $a, int $b): int
// {
//     return $a + $b;
// }

// echo add(5, 10);  // Outputs: 15
// Here, $a and $b must be integers.
//2.️⃣ Example with strict types:

// declare(strict_types=1);

// function multiply(float $a, float $b): float
// {
//     return $a * $b;

// echo multiply(2.5, 4);  // Outputs: 10
// echo multiply("2.5", 4); // TypeError: Argument 1 must be of type float, string given
// function multiply(float $x, float $y)
// {
//     return $x * $y;
// }

// echo multiply(2, (float) "3 dogs"); // Without strict typing → 6 (string coerced to 3)
// Exercise 1: Convert and Identify
// Write a PHP script that:
// Creates three variables:
// Uses is_int() and is_float() to check each variable’s type.
// $a = 5
// $b = 5.0
// $c = 0.75
function add(int $a = 5, float $b = 5.0, float $c = 0.75)
{
    return  $a + $b + $c;
}
$a = 5;
$b = 5.0;
$c = 0.75;
// Output the results
echo "a ($a) is integer? " . (is_int($a) ? "yes" : "no") . PHP_EOL;
echo "b ($b) is integer? " . (is_int($b) ? "yes" : "no") . PHP_EOL;
echo "c ($c) is integer? " . (is_int($c) ? "yes" : "no") . PHP_EOL;

// Show the sum
echo "Sum = " . add($a, $b, $c) . PHP_EOL;
