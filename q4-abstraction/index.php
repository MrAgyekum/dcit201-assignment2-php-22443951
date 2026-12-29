<?php
// Name: Agyekum Ohene Daniel | Student ID: 22443951 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/reports.php';

$rows = [
    ['ID' => '22000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '22000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '22000003', 'Name' => 'Efua Arthur', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-28'),
    new MarkdownExporter('Lab Scores', '2026-12-28'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . "\n";
}
