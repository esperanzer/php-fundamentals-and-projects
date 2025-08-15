<?php
// Exercises time! 🎉
// Exercise Set 1: Default Parameters
// Write a function greetUser($name = "Guest") that echoes:
// Hello, $name!,Call it twice: Once with a name,Once without any arg ument

function greetUser($name = "Guest")
{
    echo "Hello $name\n";
}
greetUser("margret");
greetUser();

// 2. Create a function calculatePrice($price, $taxRate = 0.15) that returns the price including tax.
// Call it twice:Once with tax rate specified, Once using the default tax rate
// Function with a default tax rate of 0.15
function calculatePrice($price, $taxRate = 0.15)
{
    $taxAmount = $price * $taxRate;    // Calculate tax amount

    $totalPrice = $price + $taxAmount;  // Add tax to the price
    return $totalPrice;                 // Return final price
}
echo "With specified tax rate: " . calculatePrice(100, 0.18) . PHP_EOL; // Call it with a specified tax rate (example: 0.18)
echo "With default tax rate: " . calculatePrice(100) . PHP_EOL; // Call it using the default tax rate (0.15)


//2: Multiple & Optional Parameters
// Write a function introducePerson($name, $age = "unknown", $city = "unknown") that returns:
// My name is $name, I am $age years old, and I live in $city.
// Call it three times: With all parameters,With only name and age,With only name

// Function with multiple and optional parameters
function introducePerson($name, $age = "unknown", $city = "unknown")
{
    return "My name is $name, I am $age years old, and I live in $city.";
}
echo introducePerson("Espe", 25, "Lusaka") . PHP_EOL; //Call with all parameters
echo introducePerson("Espe", 25) . PHP_EOL;    //Call with only name and age
echo introducePerson("Espe") . PHP_EOL;        // Call with only name

// After this, we’ll go to Step 3: Local vs Global variables in functions — that’s a fun one too 😄
