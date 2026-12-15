<?php
require '../koneksi.php';

$kondisi_valid = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
$kondisi = isset($_GET['kondisi']) && is_string($_GET['kondisi']) && in_array($_GET['kondisi'], $kondisi_valid, true)
    ? $_GET['kondisi']
    : '';
$cari = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$pola_cari = '%' . $cari . '%';

$statement = mysqli_prepare(
    $dbc,
    'SELECT kode_alat, nama_alat, merk, tahun_beli, jumlah, kondisi
     FROM alat
     WHERE (? = "" OR kondisi = ?)
       AND (? = "" OR kode_alat LIKE ? OR nama_alat LIKE ? OR merk LIKE ?)
     ORDER BY id'
);
if (!$statement) {
    die('Gagal menyiapkan daftar alat: ' . mysqli_error($dbc));
}
mysqli_stmt_bind_param($statement, 'ssssss', $kondisi, $kondisi, $cari, $pola_cari, $pola_cari, $pola_cari);
if (!mysqli_stmt_execute($statement)) {
    $error = mysqli_stmt_error($statement);
    mysqli_stmt_close($statement);
    mysqli_close($dbc);
    die('Gagal memuat daftar alat: ' . $error);
}
$result = mysqli_stmt_get_result($statement);

$page_title = 'Daftar Alat';
include '../includes/header.php';
?>
<h1>Daftar Alat Laboratorium</h1>
<form action="read_alat.php" method="get">
    <p>
        <label for="q">Cari alat</label><br>
        <input id="q" name="q" type="search" value="<?php echo htmlspecialchars($cari, ENT_QUOTES, 'UTF-8'); ?>">
    </p>
    <p>
        <label for="kondisi">Filter kondisi</label><br>
        <select id="kondisi" name="kondisi">
            <option value="">Semua kondisi</option>
            <?php foreach ($kondisi_valid as $pilihan) { ?>
                <option value="<?php echo htmlspecialchars($pilihan, ENT_QUOTES, 'UTF-8'); ?>"<?php echo $kondisi === $pilihan ? ' selected' : ''; ?>>
                    <?php echo htmlspecialchars($pilihan, ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php } ?>
        </select>
    </p>
    <p><button type="submit">Cari</button> <a href="read_alat.php">Tampilkan semua</a></p>
</form>
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama alat</th>
            <th>Merk</th>
            <th>Tahun beli</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (mysqli_num_rows($result) === 0) { ?>
            <tr><td colspan="6">Data alat tidak ditemukan.</td></tr>
        <?php } ?>
        <?php while ($alat = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($alat['kode_alat'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($alat['nama_alat'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($alat['merk'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo (int) $alat['tahun_beli']; ?></td>
                <td><?php echo (int) $alat['jumlah']; ?></td>
                <td><?php echo htmlspecialchars($alat['kondisi'], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
        <?php } ?>
    </tbody>
</table>
<?php
mysqli_free_result($result);
mysqli_stmt_close($statement);
mysqli_close($dbc);
include '../includes/footer.php';
?>
