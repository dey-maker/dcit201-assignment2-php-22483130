<?php
declare(strict_types=1);

// David Ackom Hayford|22483130 | Question 4

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
