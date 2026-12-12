<?php
declare(strict_types=1);

require_once 'Enums.php';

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
