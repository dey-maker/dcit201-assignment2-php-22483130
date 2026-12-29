<?php
declare(strict_types=1);

// David Ackom Hayford|22483130 | Question 4

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $titleLine = "# " . $this->title . "\n\n";
        $headerRow = "| " . implode(" | ", $columns) . " |";
        $separatorRow = "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";

        return $titleLine . $headerRow . "\n" . $separatorRow;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", array_values($row)) . " |";
    }

    protected function formatFooter(int $count): string
    {
        return "\n*" . parent::formatFooter($count) . "*";
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
