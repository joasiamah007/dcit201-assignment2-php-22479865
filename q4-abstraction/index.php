<?php
declare(strict_types=1);
// Asiamah Joseph Owereko (22479865)  Question 4


require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$scores = [
    ['Student' => 'Ama Mensah', 'Score' => 88, 'Grade' => 'A'],
    ['Student' => 'Kwesi Boateng', 'Score' => 76, 'Grade' => 'B+'],
    ['Student' => 'Efua Owusu', 'Score' => 92, 'Grade' => 'A'],
];

$csvExporter = new CsvExporter('DCIT 201 Lab Scores', '2026-12-23');
$mdExporter = new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-23');

echo "=== CSV Export ===" . PHP_EOL;
echo $csvExporter->export($scores);
$csvPath = saveReport($csvExporter, $scores, 'lab-scores');
echo "Saved to: $csvPath" . PHP_EOL . PHP_EOL;

echo "=== Markdown Export ===" . PHP_EOL;
echo $mdExporter->export($scores);
$mdPath = saveReport($mdExporter, $scores, 'lab-scores');
echo "Saved to: $mdPath" . PHP_EOL . PHP_EOL;

try {
    $ref = new ReflectionClass(ReportExporter::class);
    if ($ref->isAbstract()) {
        throw new Error('Cannot instantiate abstract class ReportExporter');
    }
} catch (Throwable $e) {
    echo 'Instantiation check: ' . $e->getMessage() . PHP_EOL;
}