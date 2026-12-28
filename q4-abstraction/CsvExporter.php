<?php
declare(strict_types=1);

/*
 * Name: Steilove Ohene-sabi
 * Student ID: 22469192
 * Question: 4 - Abstraction
 */

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}