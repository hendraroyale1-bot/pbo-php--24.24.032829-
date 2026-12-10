<?php
// LAB 2 - Class, object, constructor
// Spesifikasi:
//  - Mahasiswa(string $nim, string $nama, string $prodi, float $ipk)
//      info(): string
//      predikat(): string  -> ipk >= 3.51 'Cumlaude', ipk >= 3.01 'Sangat Memuaskan', selain itu 'Memuaskan'
//  - Produk(string $nama, int $harga, int $stok)
//      totalNilai(): int   -> harga x stok

class Mahasiswa
{
    public string $nim;
    public string $nama;
    public string $prodi;
    public float $ipk;

    public function __construct(string $nim, string $nama, string $prodi, float $ipk)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->prodi = $prodi;
        $this->ipk = $ipk;
    }

    public function info(): string
    {
        return "{$this->nim} - {$this->nama} ({$this->prodi}) | IPK: {$this->ipk}";
    }

    public function predikat(): string
    {
        if ($this->ipk >= 3.51) {
            return 'Cumlaude';
        } elseif ($this->ipk >= 3.01) {
            return 'Sangat Memuaskan';
        }

        return 'Memuaskan';
    }
}

class Produk
{
    public string $nama;
    public int $harga;
    public int $stok;

    public function __construct(string $nama, int $harga, int $stok)
    {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }
}

// Membuat 3 object Mahasiswa
$daftarMahasiswa = [
    new Mahasiswa('24.24.032829', 'Rizky Pratama', 'Teknik Informatika', 3.80),
    new Mahasiswa('24.24.032830', 'Nadia Putri', 'Sistem Informasi', 3.20),
    new Mahasiswa('24.24.032831', 'Dimas Saputra', 'Teknik Komputer', 2.90),
];

echo "=== DATA MAHASISWA ===\n";
foreach ($daftarMahasiswa as $mhs) {
    echo $mhs->info() . " - Predikat: " . $mhs->predikat() . "\n";
}

echo "\n=== DATA PRODUK ===\n";
$produk1 = new Produk('Keyboard Mechanical', 450000, 5);
echo "Produk: {$produk1->nama} | Total Nilai Stok: Rp " . $produk1->totalNilai() . "\n";