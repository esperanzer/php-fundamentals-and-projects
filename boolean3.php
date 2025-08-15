<?php

// The user must have a ticket ($hasTicket)
// OR be on the VIP guest list ($isVip)
// BUT they must NOT be banned ($isBanned)

$hasTicket = true;
$isVip = true;
$isBanned = false;

if (($hasTicket || $isVip) && !$isBanned) {
    echo " can enter";
} else {
    echo "invalid";
}
