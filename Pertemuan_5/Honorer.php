<?php

require_once 'Pegawai.php';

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
