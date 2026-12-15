<?php
session_start();
include '../../koneksi.php';

$jumlah_keranjang = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
$kategori = $_GET['kondisi'] ?? '';
$cari     = trim($_GET['q'] ?? '');
$sort     = $_GET['sort'] ?? '';

if ($sort === 'semua') {
    $kondisi = '';
    $cari     = '';
}

switch ($sort) {
    case 'Baik':
        $order_by = "ORDER BY kondisi";
        break;
    case 'Rusak Ringan':
        $order_by = "ORDER BY kondisi";
        break;
    case 'Rusak Berat':
        $order_by = "ORDER BY kondisi";
        break;    
    default:
        $order_by = "ORDER BY id DESC";
        break;
}

$tampil_semua = ($sort === 'semua');