<?php
// 5️⃣ Float Precision & Rounding
// 1.Add two floats: $x = 0.1 + 0.2
//2.Print $x with var_dump()
//3.Print $x rounded to 2 decimals with round($x, 2)
// answer 1:// 1.Add two floats: $x = 0.1 + 0.2
// function add()
// {
//     return // 1.Add two floats: $x = 0.1 + 0.2

// }

// answer 2: Print $x with var_dump()
$x = 0.123; //is assigned 0.1
// var_dump($x); //prints the value and its type

// answer3: Print $x rounded to 2 decimals with round($x, 2)
$x = 0.123;
$results = round($x, 2);
echo $results . "\n";
$results2 = number_format($x, 2);
echo $results2 . "\n";




// function add(float $x = 0.1, float $y = 0.2): float
// {
//     return $x + $y;
// }

// // Print $x rounded to 2 decimals with round($x, 2)
$x = 0.1;
round($x, 2);
echo $x . "\n";
// var_dump($x);
$y = 0.2;
// ansAdd two floats: $x = 0.1 + 0.2
function add($x = 0.1 + 0.2)
{
    return $x + 0.2;
}
$results = add($x, 0.2);
echo $results;
