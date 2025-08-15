<?php
// <!-- Exercise Set: Type Declarations & Functions
// 1️⃣ Basic Type Declarations
// Write a function add(int $a, float $b): float that returns the sum of $a and $b.
// Call it with:
// add(5, 2.5)
// add(4, 3)
// Observe what happens with strict typing (declare(strict_types=1);) and without it. -->

declare(strict_types=1);
function add(int $a, float $b): float
{
    return $a + $b;
}
$sum = add(5, 2.5);
echo $sum . "\n";

//2
$a = 4;
$b = 2.5;
$sum2 = add(4, 3);
// echo number_format($sum2, 1);//use this way if you want a 0 to show on output
echo $sum2;
