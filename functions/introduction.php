<?php
// Question 5: introduction Function
// ✍️ Write a function called introduction that:
// Takes two parameters: $name and $city
// Returns a sentence like:
// "My name is Espe and I live in Lusaka."

function introduction($name, $city)
{
    return " My name is $name and l live in $city\n";
}
$message = introduction("Espe", "Lusaka");

echo $message;
