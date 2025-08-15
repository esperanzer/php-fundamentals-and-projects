<?php
//Check if a number is even or odd
function isEven($num)
{
    return $num % 2 === 0;
}

echo isEven(4) ? "Even\n" : "Odd\n";
echo isEven(7) ? "Even\n" : "Odd\n";
