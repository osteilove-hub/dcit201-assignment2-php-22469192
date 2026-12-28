<?php
declare(strict_types=1);

/*
 * Name: Steilove Ohene-sabi
 * Student ID: 22469192
 * Question: 3 - Polymorphism
 */

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash Payment";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}