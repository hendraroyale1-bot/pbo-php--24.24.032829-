<?php

require_once 'RakBuku.php';

$buku1 = new Buku('978-602-03-3295-6', 'Bumi');
$buku2 = new Buku('978-979-3062-79-2', 'Laskar Pelangi');

$rakA = new RakBuku('RAK-01');
$rakA->tambahBuku($buku1);
$rakA->tambahBuku($buku2);

$rakA->tampilkanIsiRak();
