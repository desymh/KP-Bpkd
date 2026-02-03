<?php
session_start();
include "../config/koneksi.php";

if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit;
}

require '../vendor/autoload.php'; // PhpSpreadsheet

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Ambil bulan dan tahun dari form GET
$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

// Query data sesuai bulan
$data = mysqli_query($conn, "
    SELECT * FROM booking 
    WHERE MONTH(created_at) = '$bulan' AND YEAR(created_at) = '$tahun'
    ORDER BY id ASC
");

// Buat spreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle("Booking-$bulan-$tahun");

// Header
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Kode Booking');
$sheet->setCellValue('C1', 'No Pelanggan');
$sheet->setCellValue('D1', 'Harga 1');
$sheet->setCellValue('E1', 'Harga 2');
$sheet->setCellValue('F1', 'Harga 3');
$sheet->setCellValue('G1', 'Keterangan');

// Isi data
$rowNum = 2;
$no = 1;
while ($d = mysqli_fetch_array($data)) {
    $sheet->setCellValue("A$rowNum", $no++);
    $sheet->setCellValue("B$rowNum", $d['kode_booking']);
    $sheet->setCellValue("C$rowNum", $d['no_pelanggan']);
    $sheet->setCellValue("D$rowNum", $d['harga1']);
    $sheet->setCellValue("E$rowNum", $d['harga2']);
    $sheet->setCellValue("F$rowNum", $d['harga3']);
    $sheet->setCellValue("G$rowNum", $d['keterangan']);
    $rowNum++;
}

// Set header download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header("Content-Disposition: attachment; filename=Booking_$bulan-$tahun.xlsx");
header('Cache-Control: max-age=0');

// Write file
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
