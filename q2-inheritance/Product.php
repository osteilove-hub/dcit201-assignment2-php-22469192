<?php
declare(strict_types=1);

/*
 * Name: Steilove Ohene-sabi
 * Student ID: 22469192
 * Question: 2 - Inheritance
 */

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    public final function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return $this->name . " (" . $this->sku . ") - GHS "
            . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void
    {
        $this->price -= $this->price * ($percent / 100);
    }
}