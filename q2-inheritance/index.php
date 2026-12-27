<?php
declare(strict_types=1);

// Name: Michelle Mensah
// Student ID: 22480676
// Question 2: Inheritance

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "CAMPUS SHOP PRODUCTS\n";
echo "====================\n\n";

// Creating food items

$rice = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2020-01-01"
);

$milk = new FoodItem(
    "Peak Milk",
    45.00,
    "FD-002",
    "2099-12-31"
);

// Creating electronic item

$mouse = new ElectronicItem(
    "Wireless Mouse",
    85.00,
    "EL-001",
    12
);

// Creating smartphone

$phone = new SmartPhone(
    "Samsung Galaxy A55",
    2500.00,
    "EL-002",
    24,
    256
);

// Displaying summaries

echo "PRODUCT SUMMARIES\n";

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $mouse->getSummary() . "\n";
echo $phone->getSummary() . "\n";

// Checking expiry dates

echo "\nEXPIRY CHECKS\n";

$today = date('Y-m-d');

echo "Rice expired: ";
var_dump($rice->isExpired($today));

echo "Milk expired: ";
var_dump($milk->isExpired($today));

// Applying discount

echo "\nSMARTPHONE DISCOUNT\n";

echo "Before discount: ";
echo $phone->getSummary() . "\n";

$phone->applyDiscount(10);

echo "After 10% discount: ";
echo $phone->getSummary() . "\n";

// Demonstrating inheritance

echo "\nINHERITANCE TESTS\n";

echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "Is SmartPhone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "SmartPhone's direct parent: ";
echo get_parent_class($phone) . "\n";

echo "ElectronicItem's parent: ";
echo get_parent_class(ElectronicItem::class) . "\n";