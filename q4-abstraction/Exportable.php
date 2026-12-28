<?php
declare(strict_types=1);

/*
 * Name: Steilove Ohene-sabi
 * Student ID: 22469192
 * Question: 4 - Abstraction
 */

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}