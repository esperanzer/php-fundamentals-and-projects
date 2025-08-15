<?php
// 4️⃣ Global  Variables
// Write a function updateGlobal() that increments a global variable $value by 10 each time it is called. Initialize $value = 0 and call updateGlobal() 3 times. Print $value each time.s
$value = 0;
function updateGlobal()
{
    global  $value;  // Access the global variable inside the function
    $value += 10;    // Increment by 10
    echo $value . "\n";
}
// $value = 0;
updateGlobal(); //10
updateGlobal(); //20
updateGlobal();//30






// 6️⃣ Float Functions Practice

// Use ceil(), floor(), and round() on the numbers: 3.2, 3.7, -2.3, -2.7

// Observe the outputs and explain why each behaves that way.