<?php
// Asiamah Joseph Owereko, 22479865, Question1


declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('22479865', '  Asiamah Joseph Owereko  ');

echo 'Name: ' . $student->getName() . PHP_EOL;
echo 'ID: ' . $student->studentId . PHP_EOL;
echo 'Average before scores: ' . $student->getAverage() . PHP_EOL;

echo 'Add DCIT 201 (85): ' . ($student->addScore('DCIT 201', 85) ? 'yes' : 'no') . PHP_EOL;
echo 'Add DCIT 203 (72.5): ' . ($student->addScore('DCIT 203', 72.5) ? 'yes' : 'no') . PHP_EOL;
echo 'Add DCIT 205 (105): ' . ($student->addScore('DCIT 205', 105) ? 'yes' : 'no') . PHP_EOL;
echo 'Add DCIT 201 duplicate: ' . ($student->addScore('DCIT 201', 90) ? 'yes' : 'no') . PHP_EOL;
echo 'Add DCIT201 bad format: ' . ($student->addScore('DCIT201', 80) ? 'yes' : 'no') . PHP_EOL;

echo 'Courses: ' . $student->getCourseCount() . PHP_EOL;
echo 'Average: ' . $student->getAverage() . PHP_EOL;
echo 'DCIT 201 grade: ' . $student->getGrade('DCIT 201') . PHP_EOL;
echo 'DCIT 203 grade: ' . $student->getGrade('DCIT 203') . PHP_EOL;
echo 'STAT 201 grade: ' . $student->getGrade('STAT 201') . PHP_EOL;

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name error: ' . $e->getMessage() . PHP_EOL;
}

try {
    echo $student->scores['DCIT 201'];
} catch (Error $e) {
    echo 'Private property error: ' . $e->getMessage() . PHP_EOL;
}

try {
    $student->studentId = '99999999';
} catch (Error $e) {
    echo 'Readonly property error: ' . $e->getMessage() . PHP_EOL;
}