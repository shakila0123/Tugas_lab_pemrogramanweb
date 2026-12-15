<?php
include '../koneksi.php';

if (!isset($_GET['id'])) {
   
}

$id = (int) $_GET['id'];
$sql = "DELETE FROM alat WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: ../php/index.php");
    exit;
} else {
    echo "Gagal hapus data: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
