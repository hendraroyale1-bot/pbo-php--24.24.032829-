<?php

require_once 'Guru.php';
require_once 'Staf.php';
require_once 'Honorer.php';
require_once 'Sekolah.php';

$sekolah = new Sekolah();
$sekolah->tambahPegawai(new Guru('Pak Budi', 4000000, 24));
$sekolah->tambahPegawai(new Staf('Bu Sari', 3500000, 500000));
$sekolah->tambahPegawai(new Honorer('Mas Andi', 25000, 80));

echo "=== DAFTAR GAJI PEGAWAI SEKOLAH ===\n";
$sekolah->tampilkanSemua();
echo "Total Pengeluaran Gaji: Rp " . number_format($sekolah->totalGaji(), 0, ',', '.') . "\n";
