<?php
declare(strict_types=1);
// Asiamah Joseph Owereko, 22479865, Question2

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $expiryDate);
        if ($parsed === false || $parsed->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException('Expiry date must be in Y-m-d format.');
        }

        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        $todayDate = DateTimeImmutable::createFromFormat('!Y-m-d', $today);
        $expiry = DateTimeImmutable::createFromFormat('!Y-m-d', $this->expiryDate);

        if ($todayDate === false || $expiry === false) {
            throw new InvalidArgumentException('Dates must be in Y-m-d format.');
        }

        return $todayDate > $expiry;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . sprintf(' | Expires: %s', $this->expiryDate);
    }
}