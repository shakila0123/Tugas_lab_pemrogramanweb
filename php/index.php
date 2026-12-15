<?php
require '../koneksi.php';

$page_title = 'Inventaris Alat Laboratorium';
include '../includes/header.php';

$result = mysqli_query($dbc, 'SELECT id, kode_alat, nama_alat, merk, tahun_beli, jumlah, kondisi FROM alat ORDER BY id');
if (!$result) {
    die('Gagal memuat data alat: ' . mysqli_error($dbc));
}
?>
<h1 id="data-alat">Daftar Alat Laboratorium</h1>
<p><a href="tambah_alat.php">Tambah alat</a></p>
<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama alat</th>
            <th>Merk</th>
            <th>Tahun beli</th>
            <th>Jumlah</th>
            <th>Kondisi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($alat = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo htmlspecialchars($alat['kode_alat'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($alat['nama_alat'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo htmlspecialchars($alat['merk'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td><?php echo (int) $alat['tahun_beli']; ?></td>
                <td><?php echo (int) $alat['jumlah']; ?></td>
                <td><?php echo htmlspecialchars($alat['kondisi'], ENT_QUOTES, 'UTF-8'); ?></td>
                <td>
                    <a href="edit_alat.php?id=<?php echo (int) $alat['id']; ?>">Edit</a>
                    <form action="delete_alat.php" method="post" onsubmit="return confirm('Yakin ingin menghapus alat ini?');">
                        <input type="hidden" name="id" value="<?php echo (int) $alat['id']; ?>">
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>
<?php
mysqli_free_result($result);
mysqli_close($dbc);
include '../includes/footer.php';
?>