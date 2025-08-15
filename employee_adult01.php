<?php

$employees = [
    ["name" => "Espe", "age" => 25],
    ["name" => "John", "age" => 16],
    ["name" => "Sarah", "age" => 32],
    ["name" => "Lily", "age" => 15],
    ["name" => "James", "age" => 21]
];

foreach($employees as $employee) {
    $name = $employee['name'];
    $age = $employee['age'];

    if ($age >= 18) {
        if ($age % 2 == 0) {
            echo "$name is an adult and age is even.\n";
        } else {
            echo "$name is an adult and age is odd.\n";
        }
    }
}
