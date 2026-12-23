<?php
declare(strict_types=1);

// Asiamah Joseph Owereko (22479865)  Question 4

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected readonly string $title,
        protected readonly string $date,
    ) {}

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        $stamp = $this->stamp($this->date);
        return "Records: $count | $stamp";
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatFooter(0) . PHP_EOL;
        }

        $columns = array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}