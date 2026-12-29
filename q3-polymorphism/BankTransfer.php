<?php
declare(strict_types=1);

// David Ackom Hayford|22483130 | Question 3

require_once 'PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {
        if (trim($bankName) === '') {
            throw new InvalidArgumentException("Bank name cannot be empty.");
        }
    }

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return 3.50; // Flat fee of GHS 3.50
    }
}
