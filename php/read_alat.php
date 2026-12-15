<?php
session_start();
include __DIR__ . '/../koneksi.php';

$jumlah_keranjang = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
$kondisi = $_GET['kondisi'] ?? '';
$cari     = trim($_GET['q'] ?? '');
$sort     = $_GET['sort'] ?? '';

if ($sort === 'semua') {
    $kondisi = '';
    $cari     = '';
}

switch ($sort) {
    case 'Baik':
        $order_by = "ORDER BY kondisi = 'Baik'";
        break;
    case 'Rusak Ringan':
        $order_by = "ORDER BY kondisi = 'Rusak Ringan'";
        break;
    case 'Rusak Berat':
        $order_by = "ORDER BY kondisi = 'Rusak Berat'";
        break;


$tampil_semua = ($sort === 'semua');

include 'koneksi.php';

$kondisi = "";
if (isset($_GET['kondisi'])) {
    $kondisi = $_GET['kondisi'];
}

if ($kondisi != "") {
    $sql = "SELECT * FROM alat WHERE kondisi = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $kondisi);
} else {
    $sql = "SELECT * FROM alat";
    $stmt = mysqli_prepare($conn, $sql);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
}

?>