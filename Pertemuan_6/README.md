# Analisis: Kapan Memilih Abstract Class vs Interface

## 1. Kapan Memilih Abstract Class?
`abstract class` dipilih ketika beberapa class memiliki **hubungan kekerabatan yang erat (*is-a*)** dan berbagi kode/state yang sama, tetapi sebagian perilakunya harus diisi sendiri oleh masing-masing class turunan.
* **Contoh pada kasus ini:** `BangunDatar` adalah induk bagi `Lingkaran`, `Persegi`, `PersegiPanjang`, dan `Segitiga`. Semuanya adalah bangun datar yang punya method umum siap pakai (`info()`), namun rumus `luas()` dan `keliling()` berbeda-beda sehingga dijadikan `abstract method`.
* **Ciri utama:** Bisa memiliki properti (state), constructor, dan campuran antara method yang sudah ada isinya maupun yang masih abstrak. Satu class hanya bisa mewarisi **satu** abstract class.

## 2. Kapan Memilih Interface?
`interface` dipilih ketika kita ingin membuat **kontrak perilaku (*can-do*)** yang bisa diterapkan oleh berbagai class yang sebenarnya tidak saling berhubungan secara hierarki.
* **Contoh pada kasus ini:** `Email`, `WhatsApp`, dan `SMS` punya cara kerja internal yang jauh berbeda, namun semuanya sepakat mematuhi kontrak `Notifikasi` dengan wajib menyediakan method `kirim(string $pesan): string`. Berkat kontrak ini, fungsi `kirimSemua()` bisa memproses semuanya secara seragam (polimorfisme).
* **Ciri utama:** Hanya berisi daftar deklarasi method tanpa isi (dan tidak menyimpan properti state biasa). Satu class bisa mengimplementasikan **banyak** interface sekaligus (`implements A, B`).
