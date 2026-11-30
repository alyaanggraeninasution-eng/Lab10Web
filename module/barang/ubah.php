
<?php
$db = new Database();

$id = $_GET['id'] ?? 0;
$data = $db->getBarangById($id);

if (!$data) {
    echo "Data barang tidak ditemukan.";
    return;
}

if (isset($_POST['ubah'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_jual = $_POST['harga_jual'];
    $harga_beli = $_POST['harga_beli'];
    $stok = $_POST['stok'];

    if ($db->updateBarang($nama, $kategori, $harga_jual, $harga_beli, $stok, $id)) {
        header("Location: /lab10_php_oop/barang/index");
        exit;
    } else {
        echo "Data barang gagal diubah.";
    }
}
?>

<h2>Ubah Barang</h2>

<form method="post">
    <label>Nama Barang</label>
    <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']); ?>" required>

    <br><br>

    <label>Kategori</label>
    <input type="text" name="kategori" value="<?= htmlspecialchars($data['kategori']); ?>" required>

    <br><br>

    <label>Harga Beli</label>
    <input type="number" name="harga_beli" value="<?= htmlspecialchars($data['harga_beli']); ?>" required>

    <br><br>

    <label>Harga Jual</label>
    <input type="number" name="harga_jual" value="<?= htmlspecialchars($data['harga_jual']); ?>" required>

    <br><br>

    <label>Stok</label>
    <input type="number" name="stok" value="<?= htmlspecialchars($data['stok']); ?>" required>

    <br><br>

    <button type="submit" name="ubah">Simpan Perubahan</button>
</form>
