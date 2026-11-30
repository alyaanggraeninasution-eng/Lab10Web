
<?php
if (isset($_POST['simpan'])) {
    $db = new Database();

    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga_beli = $_POST['harga_beli'];
    $harga_jual = $_POST['harga_jual'];
    $stok = $_POST['stok'];
    $gambar = $_POST['gambar'];

    if ($db->insertBarang($nama, $kategori, $harga_jual, $harga_beli, $stok, $gambar)) {
        header("Location: /lab10_php_oop/barang/index");
        exit;
    } else {
        echo "Data barang gagal disimpan.";
    }
}
?>

<h2>Tambah Barang</h2>

<form method="post" action="">
    <label>Nama Barang</label>
    <input type="text" name="nama" required>

    <br><br>

    <label>Kategori</label>
    <input type="text" name="kategori" required>

    <br><br>

    <label>Harga Beli</label>
    <input type="number" name="harga_beli" required>

    <br><br>

    <label>Harga Jual</label>
    <input type="number" name="harga_jual" required>

    <br><br>

    <label>Stok</label>
    <input type="number" name="stok" required>

    <br><br>

    <label>Gambar</label>
    <input type="text" name="gambar">

    <br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>
