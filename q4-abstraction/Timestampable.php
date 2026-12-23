<?php
declare(strict_types=1);

// Asiamah Joseph Owereko (22479865)  Question 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
