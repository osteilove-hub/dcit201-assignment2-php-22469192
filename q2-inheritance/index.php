<?php
declare(strict_types=1);

/*
 * Name: Steilove Ohene-sabi
 * Student ID: 22469192
 * Question: 2 - Inheritance
 */

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "===== CAMPUS SHOP PRODUCTS =====\n\n";

$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.0,
    "FD-001",
    "2027-05-10"
);

$milk = new FoodItem(
    "Fresh Milk",
    25.0,
    "FD-002",
    "2026-12-20"
);

$laptop = new ElectronicItem(
    "HP Laptop",
    4500.0,
    "EL-001",
    12
);

$phone = new SmartPhone(
    "Samsung Galaxy A15",
    2500.0,
    "SP-001",
    12,
    128
);

// Print product details
echo "1. Product Details:\n";

$products = [$rice, $milk, $laptop, $phone];

foreach ($products as $product) {
    echo $product->getSummary() . "\n";
}

// Check expiry dates
echo "\n2. Expiry Date Tests:\n";

$today = "2026-12-27";

echo "Rice expired? "
    . ($rice->isExpired($today) ? "Yes" : "No") . "\n";

echo "Milk expired? "
    . ($milk->isExpired($today) ? "Yes" : "No") . "\n";

// Apply discount
echo "\n3. Smartphone Discount:\n";

echo "Before discount: " . $phone->getSummary() . "\n";

$phone->applyDiscount(10.0);

echo "After 10% discount: " . $phone->getSummary() . "\n";

// Test inheritance
echo "\n4. Inheritance Tests:\n";

echo "Is SmartPhone a Product? "
    . ($phone instanceof Product ? "Yes" : "No") . "\n";

echo "SmartPhone's direct parent: "
    . get_parent_class($phone) . "\n";