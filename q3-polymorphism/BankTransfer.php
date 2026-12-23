<?php
declare(strict_types=1);

//Asiamah Joseph Owerko (22479865)  Question3
final readonly class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName,
    ) {
        if (trim($this->bankName) === '') {
            throw new InvalidArgumentException('Bank name cannot be empty.');
        }
    }

    public function getName(): string
    {
        return "Bank Transfer ($this->bankName)";
    }

    public function getFee(float $amount): float
    {
        return 3.5;
    }
}