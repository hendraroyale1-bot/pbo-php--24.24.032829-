<?php

require_once 'CetakLaporan.php';

class Buku implements CetakLaporan
{
    public function __construct(
        private string $isbn,
        private string $judul
    ) {}

    public function getIsbn(): string
    {
        return $this->isbn;
    }

    public function getJudul(): string
    {
        return $this->judul;
    }

    public function cetak(): string
    {
        return "Buku [{$this->isbn}] - {$this->judul}";
    }
}
