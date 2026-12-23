<?php
declare(strict_types=1);

//Asiamah Joseph Owereko (22479865)   Question3
final readonly class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone,
    ) {
        if (preg_match('/^0\d{9}$/', $this->phone) !== 1) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value} - $this->phone)";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}