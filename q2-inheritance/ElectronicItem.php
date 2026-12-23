<?php
declare(strict_types=1);
// Asiamah Joseph Owereko, 22479865, Question2

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException('Warranty months cannot be negative.');
        }
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . sprintf(' | Warranty: %d months', $this->warrantyMonths);
    }
}