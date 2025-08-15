<?php
// Example:of global variables -are Variables declared outside functions.Accessible only outside the function by default.To access them inside a function, you must use the global keyword.
$globalVar = "I'm global!";
function myFunction()
{
    global $globalVar;
    echo $globalVar;
}
myFunction();
