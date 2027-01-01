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

    public function ubahProgramStudi($prodiBaru) { $this->programStudi = $prodiBaru; }

    public function tampilkanData()
    {
        echo "<p>NIM: " . htmlspecialchars($this->nim) . "<br>Nama: " . htmlspecialchars($this->nama)
            . "<br>Program Studi: " . htmlspecialchars($this->programStudi) . "</p>";
    }
}

$daftar = [
    new Mahasiswa("23001", "Andi", "Teknik Informatika"),
    new Mahasiswa("23002", "Budi", "Sistem Informasi"),
    new Mahasiswa("23003", "Citra", "Teknik Industri"),
];
echo "<h3>Data awal</h3>";
foreach ($daftar as $m) $m->tampilkanData();

// hanya object pertama yang diubah, untuk membuktikan object independen
$daftar[0]->ubahProgramStudi("Sistem Informasi");
echo "<h3>Setelah prodi mahasiswa pertama diubah</h3>";
foreach ($daftar as $m) $m->tampilkanData();
