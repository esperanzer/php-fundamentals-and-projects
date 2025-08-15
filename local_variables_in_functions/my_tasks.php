<?php
// 1.Create a function that tries to echo a global variable without global keyword. What happens?
//global variable example
$types = "dryFoods\n";
function foods()
{
    global $types;
    echo $types;
}
foods();
// var_dump($types);
// dd($types);

//global variable example
// 2.Modify the function to use global keyword and echo the global variable.
$type = "Food\ns";
function food()
{
    global $type;
    echo $type;
}
food();
//local variable example
// 3.Create a local variable inside a function and try to access it outside. What error do you get?
function myFunction()
{
    $category = "oranges\n";
    echo  $category;
}
myFunction();

//with beter explanantions

// // 1. Without global keyword — causes undefined variable notice
// $types = "dryFoods";
// function foods()
// {
//     echo $types; // undefined inside function!
// }
// foods(); // Warning: Undefined variable

// // 2. With global keyword — works fine
// $types = "dryFoods";
// function foodsGlobal()
// {
//     global $types;
//     echo $types;
// }
// foodsGlobal(); // Outputs: dryFoods

// // 3. Local variable example
// function myFunction()
// {
//     $category = "oranges";
//     echo  $category;
// }
// myFunction(); // Outputs: oranges

// // echo $category; // ERROR: Undefined variable
