
<h2>Daftar Barang</h2>

<?php
$db = new Database();
$barang = $db->getAllBarang();
?>

<a href="/lab10_php_oop/barang/tambah">Tambah Barang</a>

<table border="1" cellpadding="8">
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>
    <?php foreach ($barang as $row): ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= htmlspecialchars($row['nama']); ?></td>
        <td><?= htmlspecialchars($row['kategori']); ?></td>
        <td><?= htmlspecialchars($row['harga_beli']); ?></td>
        <td><?= htmlspecialchars($row['harga_jual']); ?></td>
        <td><?= htmlspecialchars($row['stok']); ?></td>
    <td>
             <a href="/lab10_php_oop/barang/ubah?id=<?= $row['id_barang']; ?>">Ubah</a>

            <form method="post" action="/lab10_php_oop/barang/hapus">
            <input type="hidden" name="id" value="<?= $row['id_barang']; ?>">
             <button type="submit">Hapus</button>
            </form>
    </td>
    </tr>
    <?php endforeach; ?>
</table>
