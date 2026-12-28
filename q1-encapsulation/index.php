<?php
declare(strict_types=1);

/*
 * Name: Steilove Ohene-sabi
 * Student ID: 22469192
 * Question: 1 - Encapsulation
 */

require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD TEST =====\n\n";

// Create student record
$student = new StudentRecord("22469192", "Steilove Ohene-sabi");

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

// Test valid scores
echo "1. Adding Valid Scores:\n";

echo "DCIT 201: "
    . ($student->addScore("DCIT 201", 85.0) ? "Added" : "Rejected") . "\n";

echo "DCIT 202: "
    . ($student->addScore("DCIT 202", 76.0) ? "Added" : "Rejected") . "\n";

echo "DCIT 203: "
    . ($student->addScore("DCIT 203", 68.0) ? "Added" : "Rejected") . "\n\n";

// Test invalid score
echo "2. Score Above 100:\n";
echo $student->addScore("DCIT 204", 120.0)
    ? "Accepted\n\n"
    : "Rejected\n\n";

// Test duplicate course
echo "3. Duplicate Course:\n";
echo $student->addScore("DCIT 201", 90.0)
    ? "Accepted\n\n"
    : "Rejected\n\n";

// Test invalid course code
echo "4. Invalid Course Code:\n";
echo $student->addScore("dcit201", 75.0)
    ? "Accepted\n\n"
    : "Rejected\n\n";

// Display average
echo "5. Average Score:\n";
echo "Average: " . $student->getAverage() . "\n\n";

// Display grades
echo "6. Course Grades:\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 202: " . $student->getGrade("DCIT 202") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "DCIT 999: " . $student->getGrade("DCIT 999") . "\n\n";

// Test empty name
echo "7. Empty Name Test:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught error: " . $e->getMessage() . "\n\n";
}

// Test private scores
// Test private scores
echo "8. Private Scores Test:\n";

try {
    $scores = $student->scores;
} catch (Error $e) {
    echo "Caught error: " . $e->getMessage() . "\n\n";
}
// Test readonly student ID
echo "9. Readonly Student ID Test:\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Caught error: " . $e->getMessage() . "\n\n";
}

// Final details
echo "===== FINAL RECORD DETAILS =====\n";

echo "Name: " . $student->getName() . "\n";
echo "Student ID: " . $student->studentId . "\n";
echo "Number of Courses: " . $student->getCourseCount() . "\n";
echo "Average Score: " . $student->getAverage() . "\n";