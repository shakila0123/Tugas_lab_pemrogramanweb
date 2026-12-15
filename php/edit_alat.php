<?php
require __DIR__ . '/../koneksi.php';

function textLength($value)
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function finishRequest($message)
{
    echo '<script>alert(' . json_encode($message, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . '); window.location="../includes/header.php";</script>';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    finishRequest('Permintaan tidak valid.');
}

$id = isset($_POST['id']) ? filter_var($_POST['id'], FILTER_VALIDATE_INT) : false;
if ($id === false || $id < 1) {
    finishRequest('ID alat tidak valid.');
}

$fields = array('kode_alat', 'nama_alat', 'merk', 'tahun_beli', 'jumlah', 'kondisi');
$values = array();
foreach ($fields as $field) {
    $values[$field] = isset($_POST[$field]) && is_string($_POST[$field]) ? trim($_POST[$field]) : '';
    if ($values[$field] === '') {
        finishRequest('Semua data alat wajib diisi.');
    }
}

if (textLength($values['kode_alat']) > 8 ||
    textLength($values['nama_alat']) > 100 ||
    textLength($values['merk']) > 50 ||
    textLength($values['kondisi']) > 20) {
    finishRequest('Kode, nama, merk, atau kondisi melebihi batas kolom database.');
}

$tahun_beli = filter_var($values['tahun_beli'], FILTER_VALIDATE_INT);
$jumlah = filter_var($values['jumlah'], FILTER_VALIDATE_INT);
if ($tahun_beli === false || $tahun_beli < 1 || $tahun_beli > 9999 ||
    $jumlah === false || $jumlah < 0 || $jumlah > 2147483647) {
    finishRequest('Tahun beli atau jumlah tidak valid.');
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
