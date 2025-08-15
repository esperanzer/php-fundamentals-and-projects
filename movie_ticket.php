<?php
// 🔥 Challenge 6: Movie Ticket Pricing
// A cinema offers discounts based on the following rules:
// Children under 12 years old get a discount
// OR seniors 60 years and above get a discount
// But only if it’s not a public holiday ($isHoliday = false)

// $isChild = 12;
// $age = 60;         // person is a senior
// $isHoliday = false; // today is a holiday

// if (($age < 12 || $age >= 60) && $isHoliday) {
//     echo "can enter";
// } else {
//     echo "cant enter";
// }

$isChild = 12;
$isSenior = 60;         // person is a senior
$isHoliday = false; // today is a holiday

if (($isChild < 12 || $isSenior >= 60) && $isHoliday) {
    echo "can enter";
} else {
    echo "cant enter";
}
