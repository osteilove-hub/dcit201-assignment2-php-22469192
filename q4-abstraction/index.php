<?php
declare(strict_types=1);

/*
 * Name: Steilove Ohene-sabi
 * Student ID: 22469192
 * Question: 4 - Abstraction
 */

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

// Function to save exported reports
function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $folder = __DIR__ . "/output";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $path = $folder . "/" . $basename . "." . $e->getFileExtension();

    file_put_contents($path, $e->export($rows));

    return "output/" . $basename . "." . $e->getFileExtension();
}

// Student scores
$rows = [
    ["Name" => "Ama Mensah", "Course" => "DCIT 201", "Score" => 85],
    ["Name" => "Kofi Asante", "Course" => "DCIT 201", "Score" => 75],
    ["  Name" => "Abena Owusu", "Course" => "DCIT 201", "Score" => 90],
];
// Create exporters
$csv = new CsvExporter("Student Scores", "2026-12-27");

$markdown = new MarkdownExporter("Student Scores", "2026-12-27");

// Display CSV report
echo "===== CSV EXPORT =====\n";
echo $csv->export($rows) . "\n\n";

// Display Markdown report
echo "===== MARKDOWN EXPORT =====\n";
echo $markdown->export($rows) . "\n\n";

// Save both reports
echo "===== SAVED FILES =====\n";

echo saveReport($csv, $rows, "student_scores") . "\n";

echo saveReport($markdown, $rows, "student_scores") . "\n";

// Test abstract class
echo "\n===== ABSTRACT CLASS TEST =====\n";

try {
    $report = new ReportExporter("Test", "2026-12-27");
} catch (Error $e) {
    echo "Error caught: " . $e->getMessage() . "\n";
}