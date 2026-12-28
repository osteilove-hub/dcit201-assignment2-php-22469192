<?php
declare(strict_types=1);

/*
 * Name: Steilove Ohene-sabi
 * Student ID: 22469192
 * Question: 3 - Polymorphism
 */

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

// Checkout function
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return "Amount: GHS " . number_format($amount, 2)
        . " | Method: " . $method->getName()
        . " | Fee: GHS " . number_format($fee, 2)
        . " | Total: GHS " . number_format($total, 2);
}

echo "===== CHECKOUT PAYMENT SYSTEM =====\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";

    $totalFees += $payment->getFee($amount);
}

echo "\nTotal Fees: GHS " . number_format($totalFees, 2) . "\n";

// Invalid phone number test
echo "\n===== INVALID PHONE NUMBER TEST =====\n";

try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Error caught: " . $e->getMessage() . "\n";
}