<?php
declare(strict_types=1);

/*
 * Name: Steilove Ohene-sabi
 * Student ID: 22469192
 * Question: 3 - Polymorphism
 */

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        $lastFour = substr($this->cardNumber, -4);

        return "Card Payment (****" . $lastFour . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}