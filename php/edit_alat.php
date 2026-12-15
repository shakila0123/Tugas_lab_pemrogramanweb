<?php
require __DIR__ . '/../koneksi.php';

function textLength($value)
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function finishRequest($message, $redirect = '../index.php')
{
    echo '<script>alert(' . json_encode($message, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . '); window.location=' . json_encode($redirect) . ';</script>';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    finishRequest('Permintaan tidak valid.');
}

$id = isset($_POST['id']) ? filter_var($_POST['id'], FILTER_VALIDATE_INT) : false;
if ($id === false || $id < 1) {
    finishRequest('ID alat tidak valid.');
}

$fields = ['kode_alat', 'nama_alat', 'merk', 'tahun_beli', 'jumlah', 'kondisi'];
$values = [];
foreach ($fields as $field) {
    $values[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? trim($_POST[$field]) : '';
    if ($values[$field] === '') {
        finishRequest('Semua data alat wajib diisi.');
    }
}

// Validasi sesuai ketentuan soal
if (!preg_match('/^A[0-9]{3}$/', $values['kode_alat'])) {
    finishRequest('Kode alat harus diawali huruf A diikuti 3 angka (contoh: A001).');
}

if (textLength($values['nama_alat']) < 4 || textLength($values['nama_alat']) > 100) {
    finishRequest('Nama alat minimal 4 karakter dan maksimal 100 karakter.');
}

if (textLength($values['merk']) > 50) {
    finishRequest('Merk maksimal 50 karakter.');
}

$kondisi_valid = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
if (!in_array($values['kondisi'], $kondisi_valid, true)) {
    finishRequest('Pilihan kondisi tidak valid.');
}

$tahun_sekarang = (int) date('Y');
$tahun_beli = filter_var($values['tahun_beli'], FILTER_VALIDATE_INT);
$jumlah = filter_var($values['jumlah'], FILTER_VALIDATE_INT);

if ($tahun_beli === false || $tahun_beli < 2000 || $tahun_beli > $tahun_sekarang) {
    finishRequest("Tahun beli harus 4 digit antara 2000 sampai {$tahun_sekarang}.");
}

if ($jumlah === false || $jumlah <= 0) {
    finishRequest('Jumlah harus lebih dari 0.');
}

$query = 'UPDATE alat SET kode_alat = ?, nama_alat = ?, merk = ?, tahun_beli = ?, jumlah = ?, kondisi = ? WHERE id = ?';
$statement = mysqli_prepare($dbc, $query);
if (!$statement) {
    finishRequest('Gagal menyiapkan perubahan data alat.');
}

mysqli_stmt_bind_param(
    $statement,
    'sssiisi',
    $values['kode_alat'],
    $values['nama_alat'],
    $values['merk'],
    $tahun_beli,
    $jumlah,
    $values['kondisi'],
    $id
);

if (mysqli_stmt_execute($statement)) {
    mysqli_stmt_close($statement);
    mysqli_close($dbc);
    finishRequest('Data alat berhasil diperbarui.');
}

$error = mysqli_stmt_error($statement);
mysqli_stmt_close($statement);
mysqli_close($dbc);
finishRequest('Gagal memperbarui data alat: ' . $error);
?>