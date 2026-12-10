<?php

require_once 'Rekening.php';
require_once 'Siswa.php';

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
$siswa->setNilai(120); // diabaikan karena di luar 0-100
echo "Siswa: {$siswa->getNama()} | Nilai: {$siswa->getNilai()}\n";

// Contoh akses ilegal yang ditolak PHP (Fatal Error: Cannot access private property):
// 1. $rek1->saldo = 99999999;
// 2. echo $siswa->nilai;
