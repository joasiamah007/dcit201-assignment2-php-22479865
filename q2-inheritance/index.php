<?php
declare(strict_types=1);
// Asiamah Joseph Owereko, 22479865, Qestion2

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-23';

$expiredFood = new FoodItem('Fresh Milk 1L', 28.00, 'FD-002', '2026-12-01');
$validFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-15');
$laptop = new ElectronicItem('Campus Laptop', 4500.00, 'EL-101', 12);
$phone = new SmartPhone('Pixel 9a', 3800.00, 'EL-205', 24, 256);

echo $expiredFood->getSummary() . PHP_EOL;
echo $validFood->getSummary() . PHP_EOL;
echo $laptop->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

echo 'Expired food isExpired: ' . ($expiredFood->isExpired($today) ? 'yes' : 'no') . PHP_EOL;
echo 'Valid food isExpired: ' . ($validFood->isExpired($today) ? 'yes' : 'no') . PHP_EOL;

$phone->applyDiscount(10);
echo 'After 10% discount: ' . $phone->getSummary() . PHP_EOL;

echo 'SmartPhone instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . PHP_EOL;
echo 'SmartPhone instanceof ElectronicItem: ' . ($phone instanceof ElectronicItem ? 'yes' : 'no') . PHP_EOL;
echo 'get_parent_class(SmartPhone): ' . get_parent_class($phone) . PHP_EOL;
echo 'get_parent_class(ElectronicItem): ' . get_parent_class(ElectronicItem::class) . PHP_EOL;