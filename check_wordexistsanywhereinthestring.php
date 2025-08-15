<?php
//this one just checks if the word exists anywhere in this string(because of the !==false operator)
$url = "//@scoth http:// .com";
if (strpos($url, "https://") !== false) {
    echo "it exists";
} else {
    echo "word dont exist";
}
