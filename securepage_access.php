<?php
// 🔥 Challenge 3: Secure Page Access
// A user is allowed to view a secure page if:
// They are logged in ($isLoggedIn = true)
// AND their account is active ($isActive = true)
// AND they did not fail login too many times ($failedLogins < 3)
// 👉 Write a condition that echoes: "Access granted" or "Access denied"

$isLoggedIn = true;
$isActive = true;
$failedLogins = 3; // this means the user has failed login 3 times.,$failedLogins should be less than 3 to be allowed.

if ($isLoggedIn && $isActive && $failedLogins < 3) {
    echo "Acces granted";
} else {
    echo "Acces denied";
}
