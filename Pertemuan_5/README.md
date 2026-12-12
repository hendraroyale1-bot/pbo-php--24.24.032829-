## Diagram Hierarki Class

```mermaid
classDiagram
    Sekolah *-- Pegawai : memiliki (Komposisi)
    Pegawai <|-- Guru : extends
    Pegawai <|-- Staf : extends
    Pegawai <|-- Honorer : extends

    class Sekolah {
        -Pegawai[] daftarPegawai
        +tambahPegawai(Pegawai p) void
        +totalGaji() float
    }

    class Pegawai {
        #string nama
        #float gajiPokok
        +hitungGaji() float
        +info() string
    }

    class Guru {
        -int jamMengajar
        +hitungGaji() float
    }

    class Staf {
        -float tunjangan
        +hitungGaji() float
    }

    class Honorer {
        -float gajiPerJam
        -int jamKerja
        +hitungGaji() float
    }
```
