<?php
require 'vendor/autoload.php';
include 'config.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_FILES['excelFile']['tmp_name']) && !empty($_FILES['excelFile']['tmp_name'])) {
    $file = $_FILES['excelFile']['tmp_name'];

    try {
        $spreadsheet = IOFactory::load($file);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        // Skip the header row (row 0)
        for ($i = 1; $i < count($rows); $i++) {
            $row = $rows[$i];

            $serial_no = $row[0];
            $name = $row[1];
            $position = $row[2];
            $qualification = $row[3];
            $file_no = $row[4];
            $sex = $row[5];
            $date_of_birth = $row[6];
            $rank = $row[7];
            $salary_scale = $row[8];
            $date_of_first_appointment = $row[9];
            $date_of_confirmation = $row[10];
            $date_of_first_appointment_college = $row[11];
            $date_of_present_appointment = $row[12];
            $local_govt_area = $row[13];
            $state_of_origin = $row[14];
            $nature_of_appointment = $row[15];
            $year_of_exit = $row[16];
            $dob = $row[17];
            $role = $row[18];
            $department = $row[19];
            $id = $row[20];
            $confirmation_status = $row[21];

            $stmt = $conn->prepare("INSERT INTO staff_info (serial_no, name, position, qualification, file_no, sex, date_of_birth, rank, salary_scale, date_of_first_appointment, date_of_confirmation, date_of_first_appointment_college, date_of_present_appointment, local_govt_area, state_of_origin, nature_of_appointment, year_of_exit, dob, role, department, id, confirmation_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssssssssssssssis", $serial_no, $name, $position, $qualification, $file_no, $sex, $date_of_birth, $rank, $salary_scale, $date_of_first_appointment, $date_of_confirmation, $date_of_first_appointment_college, $date_of_present_appointment, $local_govt_area, $state_of_origin, $nature_of_appointment, $year_of_exit, $dob, $role, $department, $id, $confirmation_status);
            $stmt->execute();
        }

        echo "<script>alert('Nominal Roll data imported successfully!'); window.location='nominal_roll.php';</script>";
    } catch (Exception $e) {
        echo "Error reading Excel file: " . $e->getMessage();
    }
} else {
    echo "No file uploaded.";
}
