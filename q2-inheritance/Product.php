<?php
declare(strict_types=1);
// Asiamah Joseph Owereko, 22479865, Question2

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
        if (trim($name) === '') {
            throw new InvalidArgumentException('Product name cannot be empty.');
        }
        if (trim($sku) === '') {
            throw new InvalidArgumentException('Product SKU cannot be empty.');
        }
        if ($price < 0) {
            throw new InvalidArgumentException('Product price cannot be negative.');
        }
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount percent must be between 0 and 100.');
        }
        $this->price = round($this->price * (1 - $percent / 100), 2);
    }
}