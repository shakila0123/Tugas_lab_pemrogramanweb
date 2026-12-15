<?php
<<<<<<< HEAD
require '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = mysqli_query($dbc, 'SELECT id, kode_alat, nama_alat, merk, jumlah FROM alat ORDER BY id');
    if (!$result) {
        die('Gagal memuat daftar alat: ' . mysqli_error($dbc));
    }

    $page_title = 'Hapus Alat';
    include '../includes/header.php';
    ?>
    <h1>Pilih Alat untuk Dihapus</h1>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama alat</th>
                <th>Merk</th>
                <th>Jumlah</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($alat = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($alat['kode_alat'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($alat['nama_alat'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($alat['merk'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo (int) $alat['jumlah']; ?></td>
                    <td>
                        <form action="delete_alat.php" method="post" onsubmit="return confirm('Yakin ingin menghapus alat ini?');">
                            <input type="hidden" name="id" value="<?php echo (int) $alat['id']; ?>">
                            <button type="submit">Hapus alat ini</button>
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
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id']) || !is_string($_POST['id'])) {
    header('Location: delete_alat.php');
    exit();
=======
<<<<<<< HEAD
include 'koneksi.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan. Contoh: delete_alat.php?id=1");
=======
include '../koneksi.php';

if (!isset($_GET['id'])) {
   
>>>>>>> 2b4adeae64db48af2e1f9acd4df7b93f9898fd4a
}

$id = (int) $_GET['id'];
$sql = "DELETE FROM alat WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
<<<<<<< HEAD
    header("Location: header.php");
=======
    header("Location: ../php/index.php");
>>>>>>> 2b4adeae64db48af2e1f9acd4df7b93f9898fd4a
    exit;
} else {
    echo "Gagal hapus data: " . mysqli_error($conn);
>>>>>>> 9f18090068b9880e8f09b6e99c2a71c9bb11514c
}

$id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    header('Location: delete_alat.php');
    exit();
}

if (!$stmt = mysqli_prepare($dbc, 'DELETE FROM alat WHERE id = ?')) {
    die('Gagal menyiapkan penghapusan data alat: ' . mysqli_error($dbc));
}
mysqli_stmt_bind_param($stmt, 'i', $id);

if (!mysqli_stmt_execute($stmt)) {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($dbc);
    die('Gagal menghapus data alat: ' . $error);
}
mysqli_stmt_close($stmt);
<<<<<<< HEAD
mysqli_close($dbc);
header('Location: delete_alat.php');
exit();
=======
mysqli_close($conn);
<<<<<<< HEAD
?>
=======
?>
>>>>>>> 2b4adeae64db48af2e1f9acd4df7b93f9898fd4a
>>>>>>> 9f18090068b9880e8f09b6e99c2a71c9bb11514c
