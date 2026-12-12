<?php

require_once 'Buku.php';

class RakBuku
{
    /** @var Buku[] */
    private array $daftarBuku = [];

    public function __construct(private string $kodeRak)
    {
    }

    public function tambahBuku(Buku $b): void
    {
        $this->daftarBuku[] = $b;
    }

    public function tampilkanIsiRak(): void
    {
        echo "=== Rak Buku: {$this->kodeRak} ===\n";
        foreach ($this->daftarBuku as $buku) {
            echo "- " . $buku->cetak() . "\n";
        }
    }
}
