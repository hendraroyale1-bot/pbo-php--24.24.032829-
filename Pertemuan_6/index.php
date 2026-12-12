<?php

require_once 'BangunDatar.php';
require_once 'Notifikasi.php';

echo "=== HITUNG BANGUN DATAR ===\n";
$daftarBangun = [
    new Lingkaran(7),
    new Persegi(5),
    new PersegiPanjang(3, 4),
    new Segitiga(6, 4, 6, 5, 5),
];

foreach ($daftarBangun as $bangun) {
    echo $bangun->info() . "\n";
}

echo "\n=== KIRIM NOTIFIKASI ===\n";
$kanalNotifikasi = [
    new Email(),
    new WhatsApp(),
    new SMS(),
];

$logKirim = kirimSemua($kanalNotifikasi, 'Jadwal praktikum PBO dimulai pukul 13.00 WIB.');
foreach ($logKirim as $status) {
    echo $status . "\n";
}
