
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $db = new Database();

    $id = $_POST['id'];

    if ($db->deleteBarang($id)) {
        header("Location: /lab10_php_oop/barang/index");
        exit;
    } else {
        echo "Data barang gagal dihapus.";
    }
} else {
    echo "Permintaan tidak valid.";
}
?>
