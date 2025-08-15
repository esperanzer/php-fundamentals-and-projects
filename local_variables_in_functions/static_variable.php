<?php
// Exercise time!
// 1. Write a function visitCounter() that uses a static variable to count how many times the function is called.
// Call it 5 times and print the count each time.

// 2.Write a function updateGlobal() that increments a global variable $value by 10 each time it is called.
// Initialize $value with 0, call updateGlobal() 3 times, and print $value after each call.
//solution 1.
function visitCounter()
{
    static $count = 0;
    $count++;
    echo " count $count\n";
}
visitCounter();
visitCounter();
visitCounter();
visitCounter();
visitCounter();
//solution2
$value = 0;
function updateGlobal()
{
    global  $value; //now we can use this local variable
    $value += 10; //increament by 10
    echo "value is now $value\n";
}
updateGlobal(); // Value is now: 10
updateGlobal(); // Value is now: 20
updateGlobal(); // Value is now: 30
