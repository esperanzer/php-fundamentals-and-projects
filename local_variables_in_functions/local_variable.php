<?php
//local variables in function- are variables declared inside a function.Only exist within that function,Not accessible outside the function.

function myFunction()
{
    $localVar = "I'm local!";
    echo $localVar;
}
myFunction();      // Prints: I'm local!
// echo $localVar;  // ERROR: Undefined variable outside function
