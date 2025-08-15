<?php
//real life example-triming form data
//task:on the name remove space, put in capital,echo welcome in caital
if (isset($_POST['name'])) {
    $name = trim($_POST['name']);
    $upper = strtoupper($name);
    echo "WELCOME";
} else {
    echo "name dont exist";
}


// $name = trim($_POST['name']);
// $upper = strtoupper($name);
// echo "WELCOME, $upper!";

// Summary of trim
//trim() works on one string at a time only
//But if you want to trim multiple strings, you must call trim() separately: eg
//$name1 = trim(" hello ");
//$name2 = trim(" lopez ");
//or in one line echo trim(" hello ") . " " . trim(" lopez ");
