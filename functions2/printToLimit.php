<?php
//print a number to a limit
function printNumbersUpTo($limit)
{
    for ($i = 1; $i <= $limit; $i++) {
        echo "Number: $i\n";
    }
}

printNumbersUpTo(5);  // Prints 1–5
printNumbersUpTo(10); // Prints 1–10
printNumbersUpTo(3); // Prints 1–10
