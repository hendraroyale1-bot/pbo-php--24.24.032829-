<?php
declare(strict_types=1);

require_once 'Mahasiswa.php';
require_once 'Produk.php';

$mhs1 = new Mahasiswa('24.24.032829', 'Rizky Pratama', 'Teknik Informatika', 3.80, Semester::from('ganjil'));
$mhs2 = new Mahasiswa('24.24.032830', 'Nadia Putri', 'Sistem Informasi', 3.20, Semester::Genap);

echo $mhs1->info() . "\n";
echo $mhs2->info() . "\n";
echo "Batas Maksimal SKS: " . Mahasiswa::BATAS_SKS . " SKS\n";
echo "Total Object Mahasiswa dibuat: " . Mahasiswa::getJumlah() . "\n\n";

$produk1 = new Produk('Keyboard Mechanical', 450000, 5);
echo "Produk: {$produk1->nama} | Total Nilai: Rp " . $produk1->totalNilai() . "\n";

// Bukti error saat properti readonly diubah:
// try {
//     $mhs1->nim = '24.24.999999';
// } catch (Error $e) {
//     echo "Error tertangkap: " . $e->getMessage() . "\n";
// }
