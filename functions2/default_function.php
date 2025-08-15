<?php
//  Step 1 — Default Parameter Values
// Sometimes you want a function to have a fallback value if no value is passed.
// usecase:
// Prevents errors when an argument is missing
// Good for defaults like today’s date, default username, etc

function greet($name = "Guest")
{
    echo "Hello, $name!\n";
}

greet("Espe");  // Hello, Espe!
greet();        // Hello, Guest!
