<?php
declare(strict_types=1);

//Asiamah Joseph Owereko (22479865) Question3
require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

/** @var list<PaymentMethod> $methods */
$methods = [
    new MobileMoney(Network::MTN, '0244123456'),
    new CardPayment('4532 0151 1283 8842'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo sprintf('Total fees: GHS %.2f%s', $totalFees, PHP_EOL);

try {
    new MobileMoney(Network::Telecel, '244123456');
} catch (InvalidArgumentException $e) {
    echo 'Invalid mobile money error: ' . $e->getMessage() . PHP_EOL;
}