<?php
require '../koneksi.php';

$page_title = 'Inventaris Alat Laboratorium';
include '../includes/header.php';

$result = mysqli_query($dbc, 'SELECT id, kode_alat, nama_alat, merk, tahun_beli, jumlah, kondisi FROM alat ORDER BY id');
if (!$result) {
    die('Gagal memuat data alat: ' . mysqli_error($dbc));
}
?>
<h1>Halo, Selamat Datang </h1>
<h2>Inventaris Alat Laboratorium</h2>
<?php
mysqli_free_result($result);
mysqli_close($dbc);
include '../includes/footer.php';
?>