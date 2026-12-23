<?php
declare(strict_types=1);

// Asiamah Joseph Owereko (22479865)  Question 4

final class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $headerRow = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return "## $this->title" . PHP_EOL . PHP_EOL . $headerRow . PHP_EOL . $separator;    }

    protected function formatRow(array $row): string
    {
        $values = array_map(static fn(mixed $v): string => (string) $v, array_values($row));
        return '| ' . implode(' | ', $values) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return PHP_EOL . '*' . parent::formatFooter($count) . '*';
    }
}