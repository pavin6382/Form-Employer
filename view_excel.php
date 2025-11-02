<?php
require 'vendor/autoload.php';  // PhpSpreadsheet library load
use PhpOffice\PhpSpreadsheet\Reader\Csv;

$file = 'emp.csv';  // CSV file name

$reader = new Csv();
$spreadsheet = $reader->load($file);
$sheet = $spreadsheet->getActiveSheet();

echo "<h2>Employee Data from CSV</h2>";
echo "<table border='1' cellpadding='5'>";
foreach ($sheet->toArray() as $row) {
    echo "<tr>";
    foreach ($row as $cell) {
        echo "<td>$cell</td>";
    }
    echo "</tr>";
}
echo "</table>";
?>
