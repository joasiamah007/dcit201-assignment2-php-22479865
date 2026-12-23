<?php
declare(strict_types=1);

// Asiamah Joseph Owereko (22479865)  Question 4

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';

    if (!is_dir($outputDir) && !mkdir($outputDir, 0777, true) && !is_dir($outputDir)) {
        throw new RuntimeException("Failed to create output directory: $outputDir");
    }

    $extension = ltrim($e->getFileExtension(), '.');
    $filePath = $outputDir . '/' . $basename . '.' . $extension;
    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Failed to write report to: $filePath");
    }

    return "output/$basename.$extension";
}