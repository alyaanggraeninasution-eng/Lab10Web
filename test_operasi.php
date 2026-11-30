
<?php
require_once __DIR__ . '/class/Database.php';

$db = new Database();

if ($db->insertUser("Andi", "andi@example.com")) {
    echo "Data berhasil disimpan.<br>";
} else {
    echo "Data gagal disimpan.<br>";
}

$users = $db->getAllUsers();

foreach ($users as $user) {
    echo "ID: " . htmlspecialchars((string)$user["id"]) . "<br>";
    echo "Nama: " . htmlspecialchars($user["nama"]) . "<br>";
    echo "Email: " . htmlspecialchars($user["email"]) . "<br><br>";
}

$db->close();
?>
