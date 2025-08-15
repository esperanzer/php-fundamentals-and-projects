<?php
//A person can enter if they are under 30 or if they are VIP.

$age = 30;
$isVip = true;

if ($age <= 30 || $isVip) {
    echo "You can enter";
} else {
    echo "over age";
}
