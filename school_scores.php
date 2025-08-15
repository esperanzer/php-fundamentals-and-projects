<?php

$scores = [95, 82, 76, 61, 54, 40]; // multiple scores in an array

foreach ($scores as $score) {
    echo "Score: $score - Grade: ";

    if ($score >= 90) {
        echo "A";
    } elseif ($score >= 80) {
        echo "B";
    } elseif ($score >= 70) {
        echo "C";
    } elseif ($score >= 60) {
        echo "D";
    } elseif ($score >= 50) {
        echo "Pass";
    } else {
        echo "Fail";
    }

    echo "<br>"; 
}
