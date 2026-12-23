<?php
declare(strict_types=1);

//Asiamah Joseph Owereko (22479865)   Question3
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}