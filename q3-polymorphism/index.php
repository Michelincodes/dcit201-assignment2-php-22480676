<?php
declare(strict_types=1);

// Name: Michelle Mensah
// Student ID: 22480676
// Question 3: Polymorphism

require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Payment Method: " . $method->getName() . "\n"
        . "Amount: GHS " . number_format($amount, 2) . "\n"
        . "Fee: GHS " . number_format($fee, 2) . "\n"
        . "Total: GHS " . number_format($total, 2) . "\n";
}

echo "ONLINE CHECKOUT SYSTEM\n";
echo "======================\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00);
    echo "----------------------\n";

    $totalFees += $payment->getFee(200.00);
}

echo "\nTOTAL FEES: GHS " . number_format($totalFees, 2) . "\n";

// Testing invalid mobile money number

echo "\nINVALID MOBILE MONEY TEST\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}