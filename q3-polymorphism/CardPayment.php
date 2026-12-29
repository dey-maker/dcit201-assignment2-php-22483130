<?php
declare(strict_types=1);

// David Ackom Hayford|22483130 | Question 3

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $lastFour;

    public function __construct(string $cardNumber)
    {
       
        $digitsOnly = preg_replace('/[\s-]+/', '', $cardNumber);
        if (!preg_match('/^\d{13,19}$/', $digitsOnly)) {
            throw new InvalidArgumentException("Invalid card number.");
        }

        $this->lastFour = substr($digitsOnly, -4);
    }

    public function getName(): string
    {
        return "Card (**** {$this->lastFour})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2); // 2.5% fee
    }
}
