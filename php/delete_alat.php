<?php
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
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
<<<<<<< HEAD
?>
=======
?>
>>>>>>> 2b4adeae64db48af2e1f9acd4df7b93f9898fd4a
