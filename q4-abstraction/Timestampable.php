<?php
declare(strict_types=1);

// David Ackom Hayford |22483130 | Question 4

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
