<?php
class Produk
{
    private $kode, $nama, $harga, $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = max(0, $harga);
        $this->stok = max(0, $stok);
    }

    public function ubahHarga($harga) { if ($harga >= 0) $this->harga = $harga; }
    public function tambahStok($jumlah) { if ($jumlah > 0) $this->stok += $jumlah; }

    public function tampilkanInfo()
    {
        echo "<p>" . htmlspecialchars("$this->kode - $this->nama") . "<br>Harga: Rp "
            . number_format($this->harga, 0, ',', '.') . "<br>Stok: $this->stok</p>";
    }
}

$p = new Produk("P01", "Keyboard", 150000, 10);
$p->tampilkanInfo();
$p->ubahHarga(175000);
$p->tambahStok(5);
$p->tampilkanInfo();
