<?php
// You’re designing a login system. A user can log in if:
// They have a valid username AND a valid password,
// OR
// They are an admin.
$hasValidUsername = true;
$hasValidPassword = true;
$isAdmin = true;

if (($hasValidUsername && $hasValidPassword) || $isAdmin) {
    echo "logged in";
} else {
    echo "inalid username";
}
