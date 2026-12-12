<?php
// LAB 10 – Dari class diagram ke kode (agregasi)
// Diagram: Kelas "1" <>-- "0..*" Siswa
// Spesifikasi:
//  - Siswa(string $nis, string $nama), getNama(): string
//  - Kelas(string $nama): tambahSiswa(Siswa $s): void, jumlahSiswa(): int, daftarNama(): array
// Kirim juga tautan file diagram (.png/.drawio) kelompok di kolom tautan.

class Siswa
{
    public function __construct(
        private string $nis,
        private string $nama
    ) {}

    public function getNis(): string
    {
        return $this->nis;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}

class Kelas
{
    /** @var Siswa[] */
    private array $daftarSiswa = [];

    public function __construct(private string $nama)
    {
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function tambahSiswa(Siswa $s): void
    {
        $this->daftarSiswa[] = $s;
    }

    public function jumlahSiswa(): int
    {
        return count($this->daftarSiswa);
    }

    public function daftarNama(): array
    {
        $namaSiswa = [];
        foreach ($this->daftarSiswa as $siswa) {
            $namaSiswa[] = $siswa->getNama();
        }

        return $namaSiswa;
    }
}

// Uji coba agregasi Kelas dan Siswa
$siswa1 = new Siswa('24001', 'Andi');
$siswa2 = new Siswa('24002', 'Budi');

$kelas = new Kelas('XII IPA 1');
$kelas->tambahSiswa($siswa1);
$kelas->tambahSiswa($siswa2);

echo "Kelas: {$kelas->getNama()}\n";
echo "Jumlah Siswa: " . $kelas->jumlahSiswa() . "\n";
echo "Daftar Nama: " . implode(', ', $kelas->daftarNama()) . "\n";
