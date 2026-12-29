<?php
declare(strict_types=1);

//David Ackom Hayford| 22483130 | Question 3

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
