<?php
// Asiamah Joseph Owereko, 22479865, Question1

declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name,
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException('Student ID must be 8 digits.');
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $cleanName = trim($name);

        if ($cleanName === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }

        $this->name = $cleanName;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) {
            return false;
        }

        if ($score < 0 || $score > 100) {
            return false;
        }

        if (isset($this->scores[$courseCode])) {
            return false;
        }

        $this->scores[$courseCode] = $score;

        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        if (!isset($this->scores[$courseCode])) {
            return null;
        }

        return $this->scores[$courseCode];
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        $count = count($this->scores);

        if ($count === 0) {
            return 0.0;
        }

        $total = array_sum($this->scores);

        return round($total / $count, 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!isset($this->scores[$courseCode])) {
            return 'N/A';
        }

        $score = $this->scores[$courseCode];

        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}