<?php
declare(strict_types=1);

//Asiamah Joseph Owereko (22479865)  Question3

final class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}