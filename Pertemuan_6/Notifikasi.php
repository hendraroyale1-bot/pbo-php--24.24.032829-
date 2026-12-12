<?php

interface Notifikasi
{
    public function kirim(string $pesan): string;
}

class Email implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "[Email] Terkirim: {$pesan}";
    }
}

class WhatsApp implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "[WhatsApp] Terkirim: {$pesan}";
    }
}

class SMS implements Notifikasi
{
    public function kirim(string $pesan): string
    {
        return "[SMS] Terkirim: {$pesan}";
    }
}

function kirimSemua(array $notifikasi, string $pesan): array
{
    $hasil = [];
    foreach ($notifikasi as $kanal) {
        if ($kanal instanceof Notifikasi) {
            $hasil[] = $kanal->kirim($pesan);
        }
    }

    return $hasil;
}
