<?php
// LAB 5 - Inheritance & overriding
// Spesifikasi:
//  - Pegawai(string $nama, float $gajiPokok): hitungGaji(): float, FINAL info(): string
//  - Guru(nama, gajiPokok, int $jamMengajar)       -> gajiPokok + jamMengajar x 50.000
//  - Staf(nama, gajiPokok, float $tunjangan)       -> gajiPokok + tunjangan
//  - Honorer(nama, float $gajiPerJam, int $jamKerja) -> gajiPerJam x jamKerja
//  - Sekolah: tambahPegawai(Pegawai $p), totalGaji(): float  (komposisi)

class Pegawai
{
    public function __construct(
        protected string $nama,
        protected float $gajiPokok
    ) {}

    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }

    final public function info(): string
    {
        $gaji = number_format($this->hitungGaji(), 0, ',', '.');
        return "{$this->nama} - Total Gaji: Rp {$gaji}";
    }
}

class Guru extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        private int $jamMengajar
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + ($this->jamMengajar * 50000);
    }

    // Contoh percobaan override method final info() (Tugas No. 3):
    // public function info(): string
    // {
    //     return "Guru: " . $this->nama;
    // }
    // Error yang muncul: Fatal error: Cannot override final method Pegawai::info()
}

class Staf extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        private float $tunjangan
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + $this->tunjangan;
    }
}

class Honorer extends Pegawai
{
    public function __construct(
        string $nama,
        private float $gajiPerJam,
        private int $jamKerja
    ) {
        parent::__construct($nama, 0);
    }

    public function hitungGaji(): float
    {
        return $this->gajiPerJam * $this->jamKerja;
    }
}

class Sekolah
{
    /** @var Pegawai[] */
    private array $daftarPegawai = [];

    public function tambahPegawai(Pegawai $p): void
    {
        $this->daftarPegawai[] = $p;
    }

    public function totalGaji(): float
    {
        $total = 0;
        foreach ($this->daftarPegawai as $pegawai) {
            $total += $pegawai->hitungGaji();
        }

        return $total;
    }

    public function tampilkanSemua(): void
    {
        foreach ($this->daftarPegawai as $pegawai) {
            echo $pegawai->info() . "\n";
        }
    }
}

// Uji coba program
$sekolah = new Sekolah();
$sekolah->tambahPegawai(new Guru('Pak Budi', 4000000, 24));
$sekolah->tambahPegawai(new Staf('Bu Sari', 3500000, 500000));
$sekolah->tambahPegawai(new Honorer('Mas Andi', 25000, 80));

echo "=== DAFTAR GAJI PEGAWAI SEKOLAH ===\n";
$sekolah->tampilkanSemua();
echo "Total Pengeluaran Gaji: Rp " . number_format($sekolah->totalGaji(), 0, ',', '.') . "\n";