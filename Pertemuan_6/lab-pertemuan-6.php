<?php
// LAB 6 - Abstraction & polymorphism
// Spesifikasi:
//  - abstract BangunDatar: abstract luas(): float, abstract keliling(): float
//  - Lingkaran(float $r), Persegi(float $sisi), PersegiPanjang(float $p, float $l)
//  - interface Notifikasi { kirim(string $pesan): string }
//      Email, WhatsApp, SMS implements Notifikasi
//  - function kirimSemua(array $notifikasi, string $pesan): array (hasil tiap kirim)

abstract class BangunDatar
{
    abstract public function luas(): float;
    abstract public function keliling(): float;

    public function info(): string
    {
        $luas = round($this->luas(), 2);
        $keliling = round($this->keliling(), 2);
        return get_class($this) . " -> Luas: {$luas}, Keliling: {$keliling}";
    }
}

class Lingkaran extends BangunDatar
{
    public function __construct(private float $r) {}

    public function luas(): float
    {
        return pi() * $this->r * $this->r;
    }

    public function keliling(): float
    {
        return 2 * pi() * $this->r;
    }
}

class Persegi extends BangunDatar
{
    public function __construct(private float $sisi) {}

    public function luas(): float
    {
        return $this->sisi * $this->sisi;
    }

    public function keliling(): float
    {
        return 4 * $this->sisi;
    }
}

class PersegiPanjang extends BangunDatar
{
    public function __construct(
        private float $p,
        private float $l
    ) {}

    public function luas(): float
    {
        return $this->p * $this->l;
    }

    public function keliling(): float
    {
        return 2 * ($this->p + $this->l);
    }
}

class Segitiga extends BangunDatar
{
    public function __construct(
        private float $alas,
        private float $tinggi,
        private float $sisiA,
        private float $sisiB,
        private float $sisiC
    ) {}

    public function luas(): float
    {
        return 0.5 * $this->alas * $this->tinggi;
    }

    public function keliling(): float
    {
        return $this->sisiA + $this->sisiB + $this->sisiC;
    }
}

interface Notifikasi
{
    public function kirim(string $pesan): string;
}

class Email implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "[Email] Terkirim: {$pesan}";
    }
}

class WhatsApp implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "[WhatsApp] Terkirim: {$pesan}";
    }
}

class SMS implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "[SMS] Terkirim: {$pesan}";
    }
}

function kirimSemua(array $notifikasi, string $pesan): array
{
    $hasil = [];
    foreach ($notifikasi as $kanal) {
        if ($kanal instanceof Notifikasi) {
            $hasil[] = $kanal->kirim($pesan);
        }
    }

    return $hasil;
}

// Uji coba BangunDatar
echo "=== HITUNG BANGUN DATAR ===\n";
$daftarBangun = [
    new Lingkaran(7),
    new Persegi(5),
    new PersegiPanjang(3, 4),
    new Segitiga(6, 4, 6, 5, 5),
];

foreach ($daftarBangun as $bangun) {
    echo $bangun->info() . "\n";
}

// Uji coba Polimorfisme Notifikasi
echo "\n=== KIRIM NOTIFIKASI ===\n";
$kanalNotifikasi = [
    new Email(),
    new WhatsApp(),
    new SMS(),
];

$logKirim = kirimSemua($kanalNotifikasi, 'Jadwal praktikum PBO dimulai pukul 13.00 WIB.');
foreach ($logKirim as $status) {
    echo $status . "\n";
}