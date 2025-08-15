<?php
function counter()
{
    static $count = 0;  // This line runs only ONCE, and $count keeps its value between calls
    $count++;           // Increase $count by 1
    echo "Count: $count\n";  // Print current count
}
counter();
counter();
counter();
counter();
