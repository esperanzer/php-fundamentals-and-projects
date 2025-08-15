<?php
// example with type declaration
// declare(strict_types=1);

// function calculateArea(float $width, float $height): float
// {
//     return $width * $height;
// }

// echo calculateArea(3.0, 10.7); // 50

//2. Mini Exercise: Price Calculator
// Create a function calculateTotalPrice that:
// Accepts:
// -float $price
// -float $taxRate = 0.15
// -int $quantity = 1

// Returns the total price as float
// Formula: total = ($price + $price * $taxRate) * $quantity
// Call it with:
// $price = 99.99, $taxRate = 0.2, $quantity = 3
// $price = 49.5 (use default tax rate), $quantity = 2
// Print the results using number_format() to 2 decimals
// solution 1.    // $price = 99.99, $taxRate = 0.2, $quantity = 3

function calculateTotalPrice(float $price, float $taxRate = 0.15, int $quantity = 1): float
{
    return ($price + $price * $taxRate) * $quantity;
    return $total;
}

// $price = 99.99;
// // $taxRate = 0.2;
// $quantity = 2;

// $total = calculateTotalPrice($price, $taxRate, $quantity);
// echo "$total \n";
// echo number_format($total, 2) . "\n"; // 359.97

// solution 2.
// $price = 49.5 (use default tax rate), $quantity = 2
$price = 49.5;
$quantity = 2;
$total = calculateTotalPrice($price, quantity: $quantity);
echo $total; // 113.85