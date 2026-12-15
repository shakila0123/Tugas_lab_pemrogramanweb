<?php
require '../koneksi.php';

function textLength($value)
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function finishRequest($message, $redirect = '../index.php')
{
    echo '<script>alert(' . json_encode($message, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) . '); window.location=' . json_encode($redirect) . ';</script>';
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_GET['id'])) {
        $result = mysqli_query($dbc, 'SELECT id, kode_alat, nama_alat, merk FROM alat ORDER BY id');
        if (!$result) {
            die('Gagal memuat daftar alat: ' . mysqli_error($dbc));
        }

        $page_title = 'Pilih Alat untuk Diedit';
        include '../includes/header.php';
        ?>
        <h1>Pilih Alat untuk Diedit</h1>
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama alat</th>
                    <th>Merk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($alat = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($alat['kode_alat'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($alat['nama_alat'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($alat['merk'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><a href="edit_alat.php?id=<?php echo (int) $alat['id']; ?>">Edit alat ini</a></td>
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

    $id = is_string($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;
    if ($id === false || $id < 1) {
        finishRequest('ID alat tidak valid.', 'edit_alat.php');
    }

    $select = mysqli_prepare($dbc, 'SELECT id, kode_alat, nama_alat, merk, tahun_beli, jumlah, kondisi FROM alat WHERE id = ?');
    if (!$select) {
        finishRequest('Gagal memuat data alat.');
    }
    mysqli_stmt_bind_param($select, 'i', $id);
    if (!mysqli_stmt_execute($select)) {
        $error = mysqli_stmt_error($select);
        mysqli_stmt_close($select);
        mysqli_close($dbc);
        finishRequest('Gagal memuat data alat: ' . $error);
    }
    mysqli_stmt_bind_result($select, $alat_id, $kode_alat, $nama_alat, $merk, $tahun_beli, $jumlah, $kondisi);
    if (!mysqli_stmt_fetch($select)) {
        mysqli_stmt_close($select);
        mysqli_close($dbc);
        finishRequest('Data alat tidak ditemukan.');
    }
    mysqli_stmt_close($select);
    mysqli_close($dbc);

    $page_title = 'Edit Alat';
    include '../includes/header.php';
    ?>
    <h1>Edit Alat</h1>
    <form action="edit_alat.php" method="post">
        <input type="hidden" name="id" value="<?php echo (int) $alat_id; ?>">
        <p>
            <label for="kode_alat">Kode alat</label><br>
            <input id="kode_alat" name="kode_alat" type="text" maxlength="4" pattern="A[0-9]{3}" value="<?php echo htmlspecialchars($kode_alat, ENT_QUOTES, 'UTF-8'); ?>" required>
        </p>
        <p>
            <label for="nama_alat">Nama alat</label><br>
            <input id="nama_alat" name="nama_alat" type="text" maxlength="100" value="<?php echo htmlspecialchars($nama_alat, ENT_QUOTES, 'UTF-8'); ?>" required>
        </p>
        <p>
            <label for="merk">Merk</label><br>
            <input id="merk" name="merk" type="text" maxlength="50" value="<?php echo htmlspecialchars($merk, ENT_QUOTES, 'UTF-8'); ?>" required>
        </p>
        <p>
            <label for="tahun_beli">Tahun beli</label><br>
            <input id="tahun_beli" name="tahun_beli" type="number" min="2000" max="<?php echo date('Y'); ?>" value="<?php echo (int) $tahun_beli; ?>" required>
        </p>
        <p>
            <label for="jumlah">Jumlah</label><br>
            <input id="jumlah" name="jumlah" type="number" min="1" value="<?php echo (int) $jumlah; ?>" required>
        </p>
        <p>
            <label for="kondisi">Kondisi</label><br>
            <select id="kondisi" name="kondisi" required>
                <option value="Baik"<?php echo $kondisi === 'Baik' ? ' selected' : ''; ?>>Baik</option>
                <option value="Rusak Ringan"<?php echo $kondisi === 'Rusak Ringan' ? ' selected' : ''; ?>>Rusak Ringan</option>
                <option value="Rusak Berat"<?php echo $kondisi === 'Rusak Berat' ? ' selected' : ''; ?>>Rusak Berat</option>
            </select>
        </p>
        <p><button type="submit">Simpan perubahan</button></p>
    </form>
    <p><a href="edit_alat.php">Kembali ke daftar alat untuk diedit</a></p>
    <?php
    include '../includes/footer.php';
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