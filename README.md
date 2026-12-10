# pbo-php--24.24.032829-
# Perbedaan Gaya Prosedural dan OOP

1. **Cara Menyimpan & Mengatur Data**
   Pada gaya prosedural, data buku hanya disimpan dalam bentuk array biasa dengan key string (`'judul'`, `'penulis'`, `'tahun'`). Kalau salah ketik nama key saat memanggilnya, program baru ketahuan error saat dijalankan. Sedangkan di OOP, strukturnya sudah dikunci lewat properti di dalam `class Buku`, jadi datanya lebih rapi dan terjamin tipe datanya.

2. **Penggabungan Data dan Fungsi**
   Di versi prosedural, data array dan proses menampilkan teks (`echo`) terpisah begitu saja. Di versi OOP, data (properti) dan cara menampilkannya (method `info()`) dibungkus jadi satu kesatuan di dalam class, sehingga kodenya lebih terorganisir.

3. **Kemudahan Saat Program Berkembang**
   Untuk kasus sederhana seperti menampilkan 3 buku, gaya prosedural terasa lebih cepat dan singkat ditulis karena tidak perlu membuat class terlebih dahulu. Namun, kalau ke depannya fitur bertambah (misalnya menambah status peminjaman atau menghitung denda), pendekatan OOP jauh lebih mudah dikelola daripada mengutak-atik array yang bercabang-cabang.
