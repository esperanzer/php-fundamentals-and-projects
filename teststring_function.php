<?php

// 🔢 1. strlen() — Get String Length
// Task:
// Write a script that checks if a user's input name is longer than 10 characters. If yes, echo "Too long!", otherwise echo "Accepted"

// $user = "lewis";
// if (strlen($user) > 10) {
//     echo "too long";
// } else {
//     echo "accepted";
// }

// 🧩 2. strpos() — Search Within String
// Task:
// Create a script that checks if the string "Hello world" contains the word "world".
// If found, echo "Word found!", otherwise "Not found".
// solution
// $word = "Hello world";
// echo strpos($word, "world");//suposed to returd

// 🪄 3. str_replace() — Replace Characters
// Task:
// Given this string:
// $bio = "I live in Lusaka. Lusaka is in Zambia.";
// Replace “Lusaka” with “Kitwe”, then echo the new string.
//solution
// $bio = "I live in Lusaka. Lusaka is in Zambia.";
// echo str_replace("Lusaka", "kitwe", $bio);

// ✂️ 4. trim() — Remove Spaces/Characters at Ends
// Task:
// Create a form input simulation with this:
// $userInput = "   admin   ";
//solution
// $userInput = "   admin   ";
// echo trim($userInput);
// 🎩 5. ucwords() — Capitalize First Letter of Each Word
// Task:
// Take the string "my name is espe" and format it to "My Name Is Espe" using ucwords().
//solution
// $names = "my name is espe";
// echo ucwords("my name is espe");

// 🧼 6. Combine: trim() + str_replace()
// Task:
// Given a price input:
// $userInput = "  25,000 ZMW ";
// Clean it up to 25000 only (no spaces, no commas, no currency) using a combination of trim() and str_replace().
//solution: COME BACK HERE TO PRACTICE
// $userInput = "  25,000 ZMW ";
// $cleaned = str_replace([",", " ZMW"], "", trim($userInput));
// echo $cleaned;
