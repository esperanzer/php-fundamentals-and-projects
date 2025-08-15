<?php
// 🔥 Challenge 2: Online Store Promo
// In your store, a user qualifies for a discount if:
// They bought more than 3 items ($itemsBought > 3)
// OR they are a premium member ($isPremium = true)
// BUT only if they have not used a discount already ($usedDiscount = false)

// 👉 Write the condition to echo: "Discount applied" or "No discount"

$itemsBought = 3;
$isPremium = true;
$usedDiscount = false;

if (($itemsBought > 3 || $isPremium) && !$usedDiscount) {
    echo "Discount applied";
} else {
    echo "No discount";
}
