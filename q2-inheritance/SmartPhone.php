<?php
declare(strict_types=1);
// Asiamah Joseph Owereko, 22479865, Question2

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        if ($storageGb <= 0) {
            throw new InvalidArgumentException('Storage size must be greater than 0 GB.');
        }
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . sprintf(' | Storage: %dGB', $this->storageGb);
    }
}