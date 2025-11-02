<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connect
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "employeedb";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: ".$conn->connect_error); }

require 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\Reader\Csv;

// Date Conversion Function
function convertDate($dateStr) {
    if (!$dateStr) return null;
    $dateStr = trim($dateStr); // Remove spaces
    
    // Try dd-mm-yyyy
    $dateObj = DateTime::createFromFormat('d-m-Y', $dateStr);
    if ($dateObj) return $dateObj->format('Y-m-d');

    // Try dd/mm/yyyy
    $dateObj = DateTime::createFromFormat('d/m/Y', $dateStr);
    if ($dateObj) return $dateObj->format('Y-m-d');

    return null;
}


// CSV file path
$file = 'emp.csv';

$reader = new Csv();
$spreadsheet = $reader->load($file);
$sheet = $spreadsheet->getActiveSheet();

// Convert to array
$rows = $sheet->toArray();

// Remove first row (headers)
array_shift($rows);

foreach ($rows as $row) {
    $name = $row[0];
    $designation = $row[1];
    $address = $row[2];
    $dob = convertDate($row[3]);
    $from_date = convertDate($row[4]);
    $to_date = convertDate($row[5]);
    $email = $row[6];
    $number = $row[7];
    $image = null;

    $stmt = $conn->prepare("INSERT INTO employees 
    (name, designation, address, dob, from_date, to_date, email, number, image) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssssssss", 
        $name, 
        $designation, 
        $address, 
        $dob, 
        $from_date, 
        $to_date, 
        $email, 
        $number, 
        $image
    );

    $stmt->execute();
    $stmt->close();
}

echo "<p style='color:green; font-size:18px;'>✅ CSV Data Imported Successfully!</p>";
?>
