<?php
require_once __DIR__ . '/../koneksi.php';

$kondisi_valid = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
$kondisi = isset($_GET['kondisi']) ? trim($_GET['kondisi']) : '';

if (in_array($kondisi, $kondisi_valid, true)) {
    $stmt = mysqli_prepare($dbc, 'SELECT * FROM alat WHERE kondisi = ? ORDER BY id DESC');
    mysqli_stmt_bind_param($stmt, 's', $kondisi);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $kondisi = '';
    $result = mysqli_query($dbc, 'SELECT * FROM alat ORDER BY id DESC');
}
?>