<?php
declare(strict_types=1);

/*
 * Name: Steilove Ohene-sabi
 * Student ID: 22469192
 * Question: 1 - Encapsulation
 */

class StudentRecord
{
    private array $scores = [];

    // Constructor
    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        // Check that student ID contains exactly 8 digits
        if (!preg_match('/^[0-9]{8}$/', $studentId)) {
            throw new InvalidArgumentException(
                "Student ID must contain exactly 8 digits."
            );
        }

        // Validate the student's name
        $this->setName($name);
    }

    // Change the student's name
    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException(
                "Student name cannot be empty."
            );
        }

        $this->name = $name;
    }

    // Get the student's name
    public function getName(): string
    {
        return $this->name;
    }

    // Add a course score
    public function addScore(string $courseCode, float $score): bool
    {
        // Check course code format
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/', $courseCode)) {
            return false;
        }

        // Check score range
        if ($score < 0 || $score > 100) {
            return false;
        }

        // Prevent duplicate courses
        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;

        return true;
    }

    // Get the score for a course
    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    // Count the number of courses
    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    // Calculate the average score
    public function getAverage(): float
    {
        if (count($this->scores) === 0) {
            return 0.0;
        }

        $total = array_sum($this->scores);
        $average = $total / count($this->scores);

        return round($average, 2);
    }

    // Get the grade for a course
    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return "N/A";
        }

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F"
        };
    }
}