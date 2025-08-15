<?php
// 🔥 Challenge 4: Nightclub Entry Rules
// A person can enter the club if:
// They are 18 or older ($age >= 18)
// AND they have an invitation ($hasInvite = true)
// OR they are on the VIP list ($isVIP = true)
// Write code that:
// ✅ Echoes "Welcome to the club"
// ❌ Or "Sorry, you can't enter"
// Try writing your solution first. Let me know when you’re ready for me to check it — or if you want a hint or help. 💡

$age = 18;
$hasInvite = true;
$isVIP = true;

if (($age >= 18 && $hasInvite) || $isVIP) {
    echo "Welcome to the club";
} else {
    echo "Sorry, you can't enter";
}
