<?php
declare(strict_types=1);

// David Ackom Hayford|22483130 | Question 4

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = 'output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $filepath = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($filepath, $e->export($rows));

    return $filepath;
}

echo "=== Question 4: Report Exporters ===\n\n";

$scores = [
    ['Student ID' => '22483130', 'Name' => 'Kwame Mensah', 'Lab 1' => 85, 'Lab 2' => 90],
    ['Student ID' => '22483131', 'Name' => 'Ama Serwaa',   'Lab 1' => 78, 'Lab 2' => 82],
    ['Student ID' => '22483132', 'Name' => 'Kofi Boateng', 'Lab 1' => 91, 'Lab 2' => 88],
];

$csvExporter = new CsvExporter("DCIT 201 Lab Scores", "2026-12-28");
$mdExporter = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-28");

echo "--- CSV Export ---\n";
echo $csvExporter->export($scores) . "\n\n";

echo "--- Markdown Export ---\n";
echo $mdExporter->export($scores) . "\n\n";


$csvPath = saveReport($csvExporter, $scores, "lab_scores");
$mdPath = saveReport($mdExporter, $scores, "lab_scores");

echo "Saved CSV report to: {$csvPath}\n";
echo "Saved Markdown report to: {$mdPath}\n\n";


try {
    $exporter = new ReportExporter("Test Report", "2026-12-28");
} catch (Throwable $e) {
    echo "Abstract class instantiation caught: " . $e->getMessage() . "\n";
}
