
<?php
class Mahasiswa {
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi) {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData() {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }

    public function ubahProgramStudi($programStudiBaru) {
        $this->programStudi = $programStudiBaru;
    }
}

$mhs1 = new Mahasiswa("312510447", "Chelsea", "Informatika");
$mhs2 = new Mahasiswa("312510448", "Andi", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510449", "Budi", "Teknik Komputer");

echo "<h2>Data Mahasiswa</h2>";

$mhs1->tampilkanData();
$mhs2->tampilkanData();
$mhs3->tampilkanData();

echo "<h3>Setelah Program Studi Diubah</h3>";

$mhs1->ubahProgramStudi("Sistem Informasi");
$mhs1->tampilkanData();
?>
