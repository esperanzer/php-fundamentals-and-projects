<?php
// 4️⃣b. Static Variables
// Write a function visitCounter() that uses a static variable to count how many times the function is called. Call it 5 times.
function visitCounter()
{
    static $count = 0; // Static variable retains its value between calls
    $count++; // Increment each time function is called
    echo $count . PHP_EOL; // Print the current count
}
//call multiple times
visitCounter();
visitCounter();
visitCounter();
visitCounter();
visitCounter();
