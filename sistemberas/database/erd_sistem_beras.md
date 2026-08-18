# Entity Relationship Diagram (ERD) - Sistem Monitoring Beras

![Visualisasi ERD Diagram](C:\Users\ASUS\.gemini\antigravity\brain\ef68793f-9550-440c-b061-0f4e819e127f\artifacts\erd_database_schema.png)

Dokumen ini menjelaskan struktur relasi basis data (ERD) untuk **Sistem Monitoring & Forecasting Pasokan Beras Kota Tomohon**.

---

## 1. Skema Relasi Basis Data Saat Ini (Logical/Stand-alone)

Pada sistem saat ini, tabel-tabel berdiri sendiri (stand-alone) tanpa *Foreign Key* fisik di database. Hubungan antar data dihubungkan langsung melalui logika pemrosesan di aplikasi (PHP).

```mermaid
erDiagram
    users {
        int id PK
        varchar username UK
        varchar password
        enum role "admin, user"
        tinyint flag_active
        timestamp created_at
    }

    pasokan {
        int id PK
        varchar nama_kios
        enum harian_mingguan "Harian, Mingguan"
        decimal jumlah
        timestamp tgl_input
        tinyint flag_active
    }

    permintaan {
        int id PK
        varchar nama_kios
        enum harian_mingguan "Harian, Mingguan"
        decimal jumlah
        timestamp tgl_input
        tinyint flag_active
    }
```

### Penjelasan Entitas & Atribut:
1. **users**: Menyimpan data akun pengguna sistem (Admin & User).
   - `id` (Primary Key): ID unik untuk setiap pengguna.
   - `username` (Unique Key): Nama pengguna untuk login.
   - `password` (Plaintext): Kata sandi login.
   - `role`: Peran/hak akses (`admin` atau `user`).
   - `flag_active`: Status keaktifan (1 = Aktif, 0 = Dinonaktifkan).
2. **pasokan**: Menyimpan data riwayat pasokan beras dari distributor/kios.
   - `id` (Primary Key): ID unik transaksi pasokan.
   - `nama_kios`: Nama kios atau sumber pasokan.
   - `harian_mingguan`: Kategori pengiriman.
   - `jumlah`: Volume pasokan (dalam satuan Ton).
   - `flag_active`: Status soft delete (1 = Aktif, 0 = Non-aktif).
3. **permintaan**: Menyimpan data kebutuhan beras per wilayah atau kios.
   - `id` (Primary Key): ID unik transaksi permintaan.
   - `nama_kios`: Wilayah atau nama kios peminta.
   - `harian_mingguan`: Kategori kebutuhan.
   - `jumlah`: Volume kebutuhan (dalam satuan Ton).
   - `flag_active`: Status soft delete (1 = Aktif, 0 = Non-aktif).

---

## 2. Skema Relasi Rekomendasi (Relational dengan Audit Trail)

Untuk meningkatkan integritas data dan melacak siapa yang menginput data pasokan atau permintaan, disarankan untuk menambahkan relasi *One-to-Many* dari tabel `users` ke tabel `pasokan` dan `permintaan`.

```mermaid
erDiagram
    users ||--o{ pasokan : "menginput / mengelola"
    users ||--o{ permintaan : "menginput / mengelola"

    users {
        int id PK
        varchar username UK
        varchar password
        enum role
        tinyint flag_active
        timestamp created_at
    }

    pasokan {
        int id PK
        int user_id FK "Relasi ke users.id"
        varchar nama_kios
        enum harian_mingguan
        decimal jumlah
        timestamp tgl_input
        tinyint flag_active
    }

    permintaan {
        int id PK
        int user_id FK "Relasi ke users.id"
        varchar nama_kios
        enum harian_mingguan
        decimal jumlah
        timestamp tgl_input
        tinyint flag_active
    }
```

### Keuntungan Relasi Rekomendasi:
* **Audit Trail**: Kita dapat mengetahui pengguna (`users`) mana yang menginput data transaksi pasokan atau permintaan tertentu.
* **Integrity Constraints**: Mencegah penghapusan akun pengguna yang telah memiliki riwayat data transaksi (menggunakan aturan `ON DELETE RESTRICT` atau `SET NULL`).
