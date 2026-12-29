<?php
declare(strict_types=1);

// David Ackom Hayford| 22483130 | Question 3

require_once 'Network.php';
require_once 'PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException("Phone number must be 10 digits starting with 0.");
        }
    }

    public function getName(): string
    {
        return "{$this->network->value} Mobile Money ({$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2); // 1% fee
    }
}
