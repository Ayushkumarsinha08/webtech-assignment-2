<?php
include 'config.php';

require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

$class = "6AIML";

$sql = "SELECT * FROM Results WHERE Class='$class'";
$result = $conn->query($sql);

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$rowIndex = 1;

while ($row = $result->fetch_assoc()) {
    $sheet->setCellValue('A'.$rowIndex, $row['StudentID']);
    $sheet->setCellValue('B'.$rowIndex, $row['Name']);
    $sheet->setCellValue('C'.$rowIndex, $row['TotalMarks']);
    $sheet->setCellValue('D'.$rowIndex, $row['Percentage']);
    $rowIndex++;
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="results.xlsx"');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');