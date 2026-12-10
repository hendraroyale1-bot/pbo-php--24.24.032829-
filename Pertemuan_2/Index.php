<?php

require_once 'Mahasiswa.php';
require_once 'Produk.php';

$daftarMahasiswa = [
    new Mahasiswa('24.24.032829', 'Rizky Pratama', 'Teknik Informatika', 3.80),
    new Mahasiswa('24.24.032830', 'Nadia Putri', 'Sistem Informasi', 3.20),
    new Mahasiswa('24.24.032831', 'Dimas Saputra', 'Teknik Komputer', 2.90),
];

echo "=== DATA MAHASISWA ===\n";
foreach ($daftarMahasiswa as $mhs) {
    echo $mhs->info() . " - Predikat: " . $mhs->predikat() . "\n";
}

echo "\n=== DATA PRODUK ===\n";
$produk1 = new Produk('Keyboard Mechanical', 450000, 5);
echo "Produk: {$produk1->nama} | Total Nilai Stok: Rp " . $produk1->totalNilai() . "\n";
