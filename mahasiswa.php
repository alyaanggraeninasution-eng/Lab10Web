
<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . $this->nim . "<br>";
        echo "Nama: " . $this->nama . "<br>";
        echo "Program Studi: " . $this->programStudi . "<br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mahasiswa1 = new Mahasiswa("001", "Andi", "Informatika");
$mahasiswa2 = new Mahasiswa("002", "Budi", "Sistem Informasi");
$mahasiswa3 = new Mahasiswa("003", "Citra", "Teknik Komputer");

echo "<h3>Mahasiswa 1</h3>";
$mahasiswa1->tampilkanData();

echo "<h3>Mahasiswa 2</h3>";
$mahasiswa2->tampilkanData();

echo "<h3>Mahasiswa 3</h3>";
$mahasiswa3->tampilkanData();

$mahasiswa1->ubahProgramStudi("Sistem Informasi");

echo "<h3>Mahasiswa 1 Setelah Perubahan</h3>";
$mahasiswa1->tampilkanData();

echo "<h3>Mahasiswa 2 Setelah Perubahan</h3>";
$mahasiswa2->tampilkanData();
?>
