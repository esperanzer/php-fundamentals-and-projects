<?php
//  6️⃣ Level 1 Practice Tasks
// Try these without looking at the answers:
// Write a function sayWelcome() that prints “Welcome to PHP!” three times.
// Write a function multiply($x, $y) that returns the product of two numbers.
// Write a function describePet($animal, $name) that prints "My pet is a [animal] and its name is [name]."
// Write a function tripleNumber($num) that returns three times the number given.

//task1:
function sayWelcome()
{
    echo "Welcome to PHP!\n";
}
sayWelcome("Welcome to PHP");
sayWelcome("Welcome to PHP");
sayWelcome("Welcome to PHP");
//task2:
function multiply($x, $y)
{
    return $x * $y;
}
$result = multiply(10, 7);
echo $result;
//task3:
function describePet($animal, $name)
{
    echo "My pet is $animal and its name is $name \n";
}
describePet("dog", "spot");
//task4:
function tripleNumber($num)
{
    return $num * 3;
}
$result = tripleNumber(2.2);
echo $result; //6.6 
