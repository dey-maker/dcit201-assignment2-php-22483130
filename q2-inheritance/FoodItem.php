<?php
declare(strict_types=1);

// David Ackom Hayford|22483130 | Question 2

require_once 'Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        $todayDate = new DateTimeImmutable($today);
        $expiry = new DateTimeImmutable($this->expiryDate);
        return $todayDate > $expiry;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: " . $this->expiryDate;
    }
    

}
