<?php
// 🔥 Challenge 5: Discount Eligibility
// A customer can get a discount if:
// They are a member ($isMember = true)
// OR they bought more than 3 items ($itemsBought > 3)
// AND they spent at least K150 ($totalSpent >= 150)

// 🧪 Starter Variables:
// $isMember = false;
// $itemsBought = 4;
// $totalSpent = 160;

$isMember = false;
$itemsBought = 4;
$totalSpent = 160;

if (($isMember || $itemsBought > 3) && $totalSpent >= 150) {
    echo "discount applied";
} else {
    echo "no discount";
}
