<?php

// for ($kiki = 6; $kiki <= 5; $kiki++) {
//     echo $kiki . PHP_EOL; // prints 1 2 3 4 5 each on new line
// }

// // or 
for ($food = 3; $food <= 2; $food++) {
    echo $food . PHP_EOL;
}
// 2.while — condition first
$kiki = 1;
while ($kiki <= 5) {
    echo $kiki . PHP_EOL;
    $kiki++; // make sure to increment inside or you'll loop forever
}
// for testing play
$food = 20;
while ($food >= 10) {
    echo "$food PHP_EOL";
    $food++;
}
//3.do { } while — runs body at least once-DONT UNDERSTAND THIS ONE-COME BACK LATER
$kiki = 10;
do {
    echo $kiki . PHP_EOL;
    $kiki++;
} while ($kiki <= 5); // body ran once even though condition false
//4.foreach — for arrays
$people = ['Kiki', 'Espe', 'Joy'];
foreach ($people as $index => $name) {
    echo "$index: $name" . PHP_EOL; // index starts 0
}
