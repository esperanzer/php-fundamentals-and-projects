<?php
// 2️⃣ Default Parameters
// Write a function calculatePrice(float $price, float $taxRate = 0.15): float that calculates price including tax.
// Call it twice:
// With a tax rate specified (e.g., 0.2)
// Using the default tax rate
function calculatePrice(float $price, float $taxRate = 0.15): float
{
    return $price + ($price * $taxRate);
    // return  200 + (200 * 0.15);
}

// With a tax rate specified (e.g., 0.2)
$taxRate = 0.2;
$price = 200;
$total = calculatePrice($price, $taxRate);
echo $total . "\n";

// 2. Using the default tax rate
$price = 200;
$total = calculatePrice(price: $price);
// return  200 + (200 * 0.15); //230
echo $total;



















// 3️⃣ Multiple & Optional Parameters

// Write a function introducePerson($name, $age = "unknown", $city = "unknown") that returns:
// "My name is $name, I am $age years old, and I live in $city"

// Call it three times:

// With all parameters

// With only name and age

// With only name

// 4️⃣ Global & Static Variables

// Write a function updateGlobal() that increments a global variable $value by 10 each time it is called. Initialize $value = 0 and call updateGlobal() 3 times. Print $value each time.

// Write a function visitCounter() that uses a static variable to count how many times the function is called. Call it 5 times.

// 5️⃣ Float Precision & Rounding

// Add two floats: $x = 0.1 + 0.2

// Print $x with var_dump()

// Print $x rounded to 2 decimals with round($x, 2)

// 6️⃣ Float Functions Practice

// Use ceil(), floor(), and round() on the numbers: 3.2, 3.7, -2.3, -2.7

// Observe the outputs and explain why each behaves that way.