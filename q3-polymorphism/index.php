<?php
declare(strict_types=1);

//David Ackom Hayford |22483130 | Question 3

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $name = $method->getName();
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Method: %-35s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $name,
        $amount,
        $fee,
        $total
    );
}

echo "=== Question 3: Checkout Payment Methods ===\n\n";

$methods = [
    new MobileMoney(Network::MTN, "0244123456"),
    new CardPayment("4532015112830366"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo "\nTotal of all fees across all methods: GHS " . number_format($totalFees, 2) . "\n\n";


try {
    $invalidMomo = new MobileMoney(Network::Telecel, "201234567"); // Missing leading 0 (9 digits)
} catch (InvalidArgumentException $e) {
    echo "Invalid MobileMoney caught: " . $e->getMessage() . "\n";
}
