<?php
declare(strict_types=1);

// David Ackom Hayford |22483130 | Question 3s

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0; // No fee
    }
}
