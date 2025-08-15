<?php

// 3️⃣ Multiple & Optional Parameters
// Write a function introducePerson($name, $age = "unknown", $city = "unknown") that returns:
// "My name is $name, I am $age years old, and I live in $city"
// Call it three times:
// With all parameters
// With only name and age
// With only name

function introducePerson($name, $age = "unknown", $city = "unknown")
{
    return "My name is $name, I am $age years old, and I live in $city";
}

$result = introducePerson("marvel", 30, "romania");
echo $result . "\n";

//2 // With only name and age

$age = 47;
$result2 = introducePerson("jesus", $age);
echo $result2 . "\n";
//3 // With only name

$name = "blabla";
$result3 = introducePerson($name);
echo $result3 . "\n";

// 4️⃣ Global & Static Variables
// Write a function updateGlobal() that increments a global variable $value by 10 each time it is called. Initialize $value = 0 and call updateGlobal() 3 times. Print $value each time.
// Write a function visitCounter() that uses a static variable to count how many times the function is called. Call it 5 times.

// 4️⃣ Global & Static Variables
// Write a function updateGlobal() that increments a global variable $value by 10 each time it is called. Initialize $value = 0 and call updateGlobal() 3 times. Print $value each time.s
$value = 0;
function updateGlobal()
{
    global  $value;  // Access the global variable inside the function
    $value += 10;    // Increment by 10
    echo $value . "\n";
}
$value = 10;
updateGlobal();
updateGlobal();
updateGlobal();








// 5️⃣ Float Precision & Rounding

// Add two floats: $x = 0.1 + 0.2

// Print $x with var_dump()

// Print $x rounded to 2 decimals with round($x, 2)

// 6️⃣ Float Functions Practice

// Use ceil(), floor(), and round() on the numbers: 3.2, 3.7, -2.3, -2.7

// Observe the outputs and explain why each behaves that way.