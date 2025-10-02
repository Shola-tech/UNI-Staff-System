<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'config.php';
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;


$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Header row
$headers = [
    'ID', 'Serial No', 'Name', 'Position', 'Qualification', 'File No', 'Sex',
    'Date of Birth', 'Rank', 'Salary Scale', '1st Appointment', 'Date of Confirmation',
    '1st Appt College', 'Present Appointment', 'LGA', 'State', 'Nature of Appt',
    'Year of Exit', 'DOB (Official)', 'Role', 'Department', 'User ID', 'Confirmation Status'
];

$col = 'A';
foreach ($headers as $header) {
    $sheet->setCellValue($col . '1', $header);
    $col++;
}

// Fetch data
$result = $conn->query("SELECT * FROM staff_info");
$rowNum = 2;

while ($row = $result->fetch_assoc()) {
    $col = 'A';
    foreach ($row as $value) {
        $sheet->setCellValue($col . $rowNum, $value);
        $col++;
    }
    $rowNum++;
}

// Output
$filename = 'nominal_roll_export.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=\"$filename\"");
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
