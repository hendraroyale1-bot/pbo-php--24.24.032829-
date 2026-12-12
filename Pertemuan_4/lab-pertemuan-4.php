<?php
declare(strict_types=1);
// LAB 4 - Static, const, fitur PHP 8
// Spesifikasi:
//  - Mahasiswa(public readonly string $nim, public string $nama)  (constructor promotion)
//      const BATAS_SKS = 24
//      static getJumlah(): int  -> jumlah object Mahasiswa yang pernah dibuat
//  - enum Semester: string { Ganjil = 'ganjil', Genap = 'genap' }
//  - enum Predikat dengan method label(): string

enum Semester: string
{
    case Ganjil = 'ganjil';
    case Genap = 'genap';
}

enum Predikat
{
    case Cumlaude;
    case SangatMemuaskan;
    case Memuaskan;

    public function label(): string
    {
        return match ($this) {
            self::Cumlaude => 'Cumlaude',
            self::SangatMemuaskan => 'Sangat Memuaskan',
            self::Memuaskan => 'Memuaskan',
        };
    }

    public static function dariIpk(float $ipk): self
    {
        if ($ipk >= 3.51) {
            return self::Cumlaude;
        } elseif ($ipk >= 3.01) {
            return self::SangatMemuaskan;
        }

        return self::Memuaskan;
    }
}

class Mahasiswa
{
    public const BATAS_SKS = 24;
    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama,
        public string $prodi = 'Teknik Informatika',
        public float $ipk = 0.0,
        public Semester $semester = Semester::Ganjil
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function info(): string
    {
        $predikat = Predikat::dariIpk($this->ipk)->label();
        return "{$this->nim} - {$this->nama} ({$this->prodi}) | Semester: {$this->semester->value} | IPK: {$this->ipk} ({$predikat})";
    }
}

class Produk
{
    public function __construct(
        public readonly string $nama,
        public int $harga,
        public int $stok
    ) {}

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }
}

// Uji coba program
$mhs1 = new Mahasiswa('24.24.032829', 'Rizky Pratama', 'Teknik Informatika', 3.80, Semester::from('ganjil'));
$mhs2 = new Mahasiswa('24.24.032830', 'Nadia Putri', 'Sistem Informasi', 3.20, Semester::Genap);

echo $mhs1->info() . "\n";
echo $mhs2->info() . "\n";
echo "Batas Maksimal SKS: " . Mahasiswa::BATAS_SKS . " SKS\n";
echo "Total Object Mahasiswa dibuat: " . Mahasiswa::getJumlah() . "\n\n";

$produk1 = new Produk('Keyboard Mechanical', 450000, 5);
echo "Produk: {$produk1->nama} | Total Nilai: Rp " . $produk1->totalNilai() . "\n";

// Bukti error jika properti readonly diubah (hapus tanda komentar untuk menguji):
// try {
//     $mhs1->nim = '24.24.999999';
// } catch (Error $e) {
//     echo "Error tertangkap: " . $e->getMessage() . "\n";
// }