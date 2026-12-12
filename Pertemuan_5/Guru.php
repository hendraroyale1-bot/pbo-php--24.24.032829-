<?php

require_once 'Pegawai.php';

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

    // Percobaan override final method info():
    // public function info(): string { return $this->nama; }
    // Hasil error: Fatal error: Cannot override final method Pegawai::info()
}
