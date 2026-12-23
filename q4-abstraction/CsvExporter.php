<?php
declare(strict_types=1);

// Asiamah Joseph Owereko (22479865)  Question 4


final class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->toCsvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->toCsvLine(array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        return '# ' . parent::formatFooter($count);
    }

    private function toCsvLine(array $values): string
    {
        $escaped = array_map(
            static function (mixed $value): string {
                $str = (string) $value;
                $str = str_replace('"', '""', $str);
                return '"' . $str . '"';
            },
            $values,
        );

        return implode(',', $escaped);
    }
}