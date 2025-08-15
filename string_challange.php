<?php
//task :1 .Write a PHP script that:Takes the string: " hello world " 2. Trims it
//3. Makes the first letter of each word uppercase, 4. Replaces "World" with your name.
$text = " hello world "; //1. takes string 
echo trim($text) . "\n"; //2. Trims it
echo ucwords(trim($text)) . "\n"; // 3. uppercase ucwords
echo trim(str_replace("world", "esperanza", $text));//replaced word with my name

//summary about string functions
//1. TRIM :  removes spaces in a string
// it avoid braking php rule/db integrity
//trim() works on one string at a time only
//But if you want to trim multiple strings, you must call trim() separately: eg
//$name1 = trim(" hello ");
//$name2 = trim(" lopez ");
//or in one line echo trim(" hello ") . " " . trim(" lopez ");
// trim dont accet arrays
// examples
// $dirty = " margarita  ";
// echo trim($dirty) . "\n"; // "Espe"
// echo ltrim($dirty) . "\n"; //"Espe   "
// echo rtrim($dirty); //// " Espe"

// 2.STR_REPLACE -is used to find and replace  parts of a string with something else eg word/characters("" or , eg remove comas en znw in curency to be 100)in a string
// eg user is suposed to be free entering any data eg  enter 10,000 zmw but system only accepts 10000, so it replaces removing unwanted carraters between words
// str_replace() only expect 3 arguments?  most commonly: eg
// str_replace($search, $replace, $subject);
// examples
// str_replace("world", "esperanza", $text);
// NB:str_replace() can accept arrays too!
// str_replace(["world", "hello"], ["esperanza", "hi"], $text);

// 3.LENGTH OF A STRING-checks/counts length of string
// -its vital wen seting validations on password/name etc eg password<8
// -Helps enforce secure password lengths or limit input fields like names, usernames, etc.
//-Limit Text Display (UI Trimming) like Shorten long content (like articles or tweets) to fit nicely.
//if (strlen($text) > 30) article should be less than 30 characters 
//used to check empty strings eg-if
//(strlen(trim($comment)) === 0) {
//echo "Comment cannot be blank!"
// example:
// $name = "Esperanza";
// echo strlen($name); results 9

// 4.CHANGE CASE:  changes  word/sentence to capital to lower and vice verse 
// examples
//  '$name = "esperanza";
// echo ucfirst($name);    // Esperanza (first letter capital)
// echo ucwords($name);    // Esperanza (also works with multiple words)
// echo strtoupper($name); // ESPERANZA
// echo strtolower("HELLO"); // hello':

// 5.SEARCH WITHIN A STRING: returns the index of the word.letter you have told it to search for
//uses: 
//check if user is using rude words eg garbbage on fb or twitter etc and prevent text from submited
//-detect a Word in a Blog Post, Comment, eg a word laravel in a post it helps to show laravel page to that user eg:If someone writes "I love Laravel", you might want to feature their post if it contains “Laravel”.
// $bio = "I am passionate about Laravel development.";
// if (str_contains($bio, "Laravel")) {
//     echo "Show this on Laravel fan page!";
// }

//-check for email validity format-You might want to verify if an @ symbol exists before using a full validator eg
//$email = "esperanzaexample.com";
//if (!str_contains($email, "@")) {
   // echo "Invalid email address.";
//}
// example:
// $sentence = "I love PHP";
// echo strpos($sentence, "PHP"); // 7 (position of the word)
// If strpos() returns false, the string wasn’t found.

// 6.EXTRACT PART OF THE STRING: using substr to cut part of string using index and position
//-use:email validation, eg write code to chen if @exist the its valid email else returns invalid email
//- another example
// $text = "Hello Espe";
// echo substr($text, 6);       // Espe
// echo substr($text, 0, 5);    // Hello

// 7.REPLACE WORDS - replacing words in a string
// example
// $bio = "My name is Espe";
// echo str_replace("Espe", "Queen", $bio);  // My name is Queen

// 8.CONCATENATION-joining strings
// example
// $first = "Hello";
// $second = "World";
// echo $first . " " . $second;  // Hello World

// 9.Real-Life Example (Mini App)
// Let’s say you’re building a form handler:
// $name = trim($_POST['name']);
// $upper = strtoupper($name);
// echo "WELCOME, $upper!";
// This:

// Gets the name someone types in

// Cleans up the spaces

// Makes it all uppercase