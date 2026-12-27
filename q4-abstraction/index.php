<?php
declare(strict_types=1);

// Name: Michelle Mensah
// Student ID: 22480676
// Question 4: Abstraction

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $outputFolder = __DIR__ . '/output';

    if (!is_dir($outputFolder)) {
        mkdir($outputFolder, 0777, true);
    }

    $filePath = $outputFolder . '/'
        . $basename . '.' . $e->getFileExtension();

    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}

$rows = [
    ['Name' => 'Ama', 'Student ID' => '22480676', 'Score' => 85],
    ['Name' => 'Kojo', 'Student ID' => '22480677', 'Score' => 72],
    ['Name' => 'Abena', 'Student ID' => '22480678', 'Score' => 90]
];

$date = date('Y-m-d H:i:s');

$csv = new CsvExporter('Student Lab Scores', $date);
$markdown = new MarkdownExporter('Student Lab Scores', $date);

echo "CSV REPORT\n";
echo "==========\n";
echo $csv->export($rows);

echo "\n\nMARKDOWN REPORT\n";
echo "===============\n";
echo $markdown->export($rows);

echo "\n\nSAVING REPORTS\n";

echo "CSV saved to: "
    . saveReport($csv, $rows, 'student-scores') . "\n";

echo "Markdown saved to: "
    . saveReport($markdown, $rows, 'student-scores') . "\n";

// Testing abstract class

echo "\nABSTRACT CLASS TEST\n";

try {
    $test = new ReportExporter('Test', $date);
} catch (Error $e) {
    echo "Error: ReportExporter cannot be instantiated.\n";
}