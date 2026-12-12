<?php
// LAB 3 - Enkapsulasi
// Spesifikasi:
//  - Rekening(string $nomor, string $pemilik), properti PRIVATE $saldo = 0
//      setor(float $jumlah): bool   -> false jika jumlah <= 0
//      tarik(float $jumlah): bool   -> false jika jumlah > saldo
//      transfer(Rekening $tujuan, float $jumlah): bool
//      getSaldo(): float, getRiwayat(): array
//  - Siswa() dengan setNilai(int) (hanya 0-100) dan getNilai(): int

class Rekening
{
    private string $nomor;
    private string $pemilik;
    private float $saldo = 0;
    private array $riwayat = [];

    public function __construct(string $nomor, string $pemilik)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
    }

    public function getNomor(): string
    {
        return $this->nomor;
    }

    public function getPemilik(): string
    {
        return $this->pemilik;
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }

        $this->saldo += $jumlah;
        $this->riwayat[] = "Setor: +{$jumlah}";
        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayat[] = "Tarik: -{$jumlah}";
        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($this->tarik($jumlah)) {
            $tujuan->setor($jumlah);
            $this->riwayat[] = "Transfer keluar ke {$tujuan->getNomor()}: -{$jumlah}";
            return true;
        }

        return false;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getRiwayat(): array
    {
        return $this->riwayat;
    }
}

class Siswa
{
    private string $nama = '';
    private int $nilai = 0;

    public function setNama(string $nama): void
    {
        if (trim($nama) !== '') {
            $this->nama = trim($nama);
        }
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNilai(int $nilai): void
    {
        if ($nilai >= 0 && $nilai <= 100) {
            $this->nilai = $nilai;
        }
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}

// Uji coba program
$rek1 = new Rekening('11001', 'Rizky Pratama');
$rek2 = new Rekening('11002', 'Nadia Putri');

$rek1->setor(500000);
$rek1->tarik(150000);
$rek1->transfer($rek2, 100000);

echo "Saldo {$rek1->getPemilik()}: " . $rek1->getSaldo() . "\n";
echo "Saldo {$rek2->getPemilik()}: " . $rek2->getSaldo() . "\n";
echo "Riwayat {$rek1->getPemilik()}:\n";
foreach ($rek1->getRiwayat() as $catatan) {
    echo "- {$catatan}\n";
}

echo "\n";

$siswa = new Siswa();
$siswa->setNama('Dimas Saputra');
$siswa->setNilai(88);
$siswa->setNilai(120); // diabaikan karena di luar rentang 0-100
echo "Siswa: {$siswa->getNama()} | Nilai: {$siswa->getNilai()}\n";

// Contoh akses ilegal yang akan ditolak PHP (Fatal Error: Cannot access private property):
// 1. $rek1->saldo = 99999999;
// 2. echo $siswa->nilai;