
<?php
// <!-- Task: Inventory tracker
// Loop through it and print:The name of each fruit,Its stock,A message:,"Out of stock" if quantity is0,
// "Low stock" if quantity is less than 5,"In stock" if quantity is 5 or more -->
$inventory = [
    "apple" => 10,
    "banana" => 3,
    "orange" => 0,
    "pear" => 7,
];
// $count;
foreach ($inventory as $fruit => $stock) {

    if ($inventory < 0) {
        echo " $fruit - $stock:Out of stock \n";
    }
    if ($stock < 5) {
        echo " $fruit - $stock:Low stock \n";
    }
    if ($stock >= 5) {
        echo " $fruit - $stock:In stock \n";
    }
}
