<?php
declare(strict_types=1);

// David Ackom Hayford|22483130 | Question 2

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "=== Question 2: Campus Shop Products ===\n\n";

$today = "2026-12-28";

$milk = new FoodItem("Ideal Milk 170g", 18.50, "FD-001", "2026-12-10");
$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-002", "2027-06-15");


$kettle = new ElectronicItem("Binatone Electric Kettle", 250.00, "EL-101", 12);
$phone = new SmartPhone("Samsung Galaxy A55", 4500.00, "SP-201", 24, 256);


echo $milk->getSummary() . "\n";
echo $rice->getSummary() . "\n";
echo $kettle->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";


echo "Is {$milk->getSku()} expired on $today? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n";
echo "Is {$rice->getSku()} expired on $today? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n\n";


$phone->applyDiscount(10); // 10% off
echo "After 10% discount:\n";
echo $phone->getSummary() . "\n\n";


echo "Is \$phone an instance of Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "Direct parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";
