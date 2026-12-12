# Catatan Refactor Pertemuan 4 (PHP 8)

## Perbandingan Jumlah Baris Kode (Class Mahasiswa & Produk)

| File / Class | Sebelum (Pertemuan 2) | Sesudah (Pertemuan 4) | Selisih |
| :--- | :---: | :---: | :---: |
| `Produk.php` | 21 baris | 15 baris | -6 baris (lebih ringkas 28%) |
| `Mahasiswa.php` (bagian deklarasi & constructor) | 15 baris | 9 baris | -6 baris (lebih ringkas 40%) |

## Ringkasan Perubahan yang Dirasakan
1. **Constructor Promotion:** Tidak perlu lagi mendeklarasikan properti di atas constructor dan menulis ulang `$this->properti = $properti` satu per satu. Kode jauh lebih pendek dan minim pengulangan (*boilerplate*).
2. **Strict Types & Readonly:** Penambahan `declare(strict_types=1)` mencegah kesalahan tipe data otomatis, sementara modifier `readonly` pada `$nim` menjaga identitas mahasiswa agar tidak bisa diubah sembarangan setelah object dibuat.
3. **Enum (`Semester` & `Predikat`):** Menggantikan pengecekan teks string biasa sehingga pilihan nilai semester dan predikat lebih aman dan terstruktur.
