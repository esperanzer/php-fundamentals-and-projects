<?php
// 5) Short practice (try these — solutions below)
//1. Print numbers 0 to 10.
// 2.Print even numbers from 2 to 20.
//3. Sum numbers 1 to 100 and print the result.
//solution1:
// $number = 0;

// for ($number = 1; $number <= 10; $number++) {
//     echo $number . PHP_EOL;
// }
//solution2:
// $evenNumber = 2;
// for ($eveNumber = 2; $evenNumber <= 20; $evenNumber += 2) {
//     echo $evenNumber . PHP_EOL;
// }
// $evenNumber = 2 → start at 2.
// $evenNumber <= 20 → stop when you pass 20.
// $evenNumber += 2 → increment b

//solution3: Sum numbers 1 to 100 and print the result.
$number = 1;
for ($number = 1; $number <= 100; $number++) {
    echo $number . PHP_EOL;
}
//how to use break
for ($i = 1; $i <= 10; $i++) {
    if ($i == 5) {
        break;  // Stop the loop when $i is 5
    }
    echo $i . PHP_EOL;
}

//to avoid infinit loop decreese the direct asignment it shouldnt be more than the condition
$food = 20;
while ($food >= 10) {
    echo $food . PHP_EOL;
    $food--; // decrease until < 10
}
//test
$kiki = 2;
do {
    echo $kiki . PHP_EOL;
    $kiki++;
} while ($kiki <= 5);
//more testing for BREAK
$kiki = 1;
while (true) { // condition always true
    echo $kiki . PHP_EOL;

    if ($kiki >= 5)
        break;
    $kiki++;
}
