<?php
//check if https://  link or word is found at  the start(index 0)
//its vital to ensure a secure link and avoid fraud/fake links.


$url = "https://margie@gmail.com";
if (strpos($url, "https://") === 0) {
    echo "secured link";
}
