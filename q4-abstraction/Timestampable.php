<?php
declare(strict_types=1);

/*
 * Name: Steilove Ohene-sabi
 * Student ID: 22469192
 * Question: 4 - Abstraction
 */

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}