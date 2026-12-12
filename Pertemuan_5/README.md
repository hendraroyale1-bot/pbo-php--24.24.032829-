## Diagram Hierarki Class

```text
+-----------------------------------+
|              Sekolah              |
|-----------------------------------|
| - daftarPegawai: Pegawai[]        |
|-----------------------------------|
| + tambahPegawai(p: Pegawai): void |
| + totalGaji(): float              |
+-----------------------------------+
                  ◆  (Komposisi / has-a)
                  |
                  v
+-----------------------------------+
|              Pegawai              |
|-----------------------------------|
| # nama: string                    |
| # gajiPokok: float                |
|-----------------------------------|
| + hitungGaji(): float             |
| + final info(): string            |
+-----------------------------------+
          △               △               △
          |               |               |  (Inheritance / is-a)
   +------+------+ +------+------+ +------+------+
   |    Guru     | |    Staf     | |   Honorer   |
   |-------------| |-------------| |-------------|
   | - jamMengajar| | - tunjangan | | - gajiPerJam|
   |-------------| |-------------| | - jamKerja  |
   | + hitungGaji| | + hitungGaji| |-------------|
   +-------------+ +-------------+ | + hitungGaji|
                                   +-------------+
```
