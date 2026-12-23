<?php
declare(strict_types=1);

//Asiamah Joseph Owereko (22479865) Question3
final readonly class CardPayment implements PaymentMethod
{
    private string $lastFour;

    public function __construct(string $cardNumber)
    {
        $digits = preg_replace('/\D+/', '', $cardNumber) ?? '';
        if (strlen($digits) < 4) {
            throw new InvalidArgumentException('Card number must have at least 4 digits.');
        }
        $this->lastFour = substr($digits, -4);
    }

    public function getName(): string
    {
        return "Card ending in $this->lastFour";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}