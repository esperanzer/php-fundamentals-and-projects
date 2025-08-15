<?php
Practice idea: 1
Change the greeting word ("Hello") to something else each time you call it.
function greet($name)
{
    return "Goodday, $name!\n";
}

echo greet("Espe");
echo greet("Treaser");
Practice idea:2
Try subtraction or multiplication instead of addition
function substract($a, $b)
{
    return $a - $b;
}

echo substract(4, 6) . "\n";
echo substract(100, 200) . "\n";

Practice idea:3
Make a function sayGoodNight() and test it with 3 different names.
function sayGoodNight($name)
{
    echo " Good  night $name!\n";
}

sayGoodNight("Espe");
sayGoodNight("Treaser");
sayGoodNight("margret");
Practice idea:4
Change the default name and try again.
function greetPerson($name = "Crazy")
{
    echo "Hello, $name!\n";
}

greetPerson();         // Will use "Friend"
greetPerson("Espe");   // Will use "Espe"
Practice idea:5
Make a function areaOfCircle($radius) using the formula π × r × r.
function areaOfRectangle($length, $width)
{
    return $length * $width;
}
$result = areaOfRectangle(5, 3);
echo " Area is  $result";
echo "Area: " . areaOfRectangle(5, 3) . "\n";
Practice idea:6
Create squareThenAddTen($num) using two smaller functions.
function doubleIt($num)
{
    return $num * 2;
}

function tripleThenDouble($num)
{
    return doubleIt($num * 3);
}

echo tripleThenDouble(5); // 5 * 3 = 15, then double = 30
