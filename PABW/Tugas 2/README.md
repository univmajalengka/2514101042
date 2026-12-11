<<<<<<< HEAD
# ✨ Kalkulator Diskon Pintar (`Smart Discount Calculator`)

> **Hitung diskon otomatis, simpan riwayat ke MySQL, dan pantau transaksi terakhir dalam satu halaman.**  
> Dibuat untuk tugas **Pemrograman Aplikasi Berbasis Web (PABW)** menggunakan **PHP Native**, **MySQL**, dan **Tailwind CSS**.

---

## 🚀 Keunggulan Singkat

- **⚡ Kalkulasi Instan (`hitungDiskon()`)** — Menentukan potongan harga otomatis berdasarkan aturan belanja.
- **🛠️ Auto-Setup Database** — Membuat database `db_diskon` dan tabel `transaksi` secara otomatis saat pertama kali dibuka.
- **🛡️ Query Aman (`Prepared Statement`)** — Menyimpan data transaksi dengan `prepare()` dan `bind_param()`.
- **🕒 Riwayat 10 Transaksi Terakhir** — Menampilkan nominal belanja, diskon (`%` dan `Rp`), total bayar, serta *timestamp*.
- **🎨 Tampilan Dark Mode Modern** — Desain *glassmorphism* responsif dengan *Plus Jakarta Sans* dan Tailwind CSS.

---

## 🎯 Skema Potongan Harga

| Rentang Total Belanja | Diskon | Status Promo |
| :--- | :---: | :--- |
| **`>= Rp. 100.000`** | **10%** | Hemat maksimal |
| **`Rp. 50.000 – Rp. 99.999`** | **5%** | Hemat menengah |
| **`< Rp. 50.000`** | **0%** | Harga normal |

---

## 🗄️ Desain Tabel `transaksi`

Database target: `db_diskon`

| Field | Tipe Data | Fungsi |
| :--- | :--- | :--- |
| `id` | `INT AUTO_INCREMENT PRIMARY KEY` | Identitas unik tiap transaksi |
| `total_belanja` | `DECIMAL(15, 2)` | Nilai belanja awal sebelum potongan |
| `persentase_diskon` | `INT` | Persentase diskon yang berlaku (`0`, `5`, atau `10`) |
| `nominal_diskon` | `DECIMAL(15, 2)` | Besaran potongan dalam Rupiah |
| `total_bayar` | `DECIMAL(15, 2)` | Tagihan akhir setelah dikurangi diskon |
| `waktu_transaksi` | `TIMESTAMP DEFAULT CURRENT_TIMESTAMP` | Waktu transaksi tercatat |

---

## ⚙️ Panduan Menjalankan di Lokal

1. **Nyalakan Server Lokal**  
   Jalankan **Laragon** atau **XAMPP**, lalu aktifkan layanan **Apache** dan **MySQL**.
2. **Tempatkan File Proyek**  
   Simpan skrip PHP ke folder proyek Anda:
   - **Laragon:** `C:\laragon\www\kalkulator-diskon\index.php`
   - **XAMPP:** `C:\xampp\htdocs\kalkulator-diskon\index.php`
3. **Cek Kredensial Database (Jika Perlu)**  
   Sesuaikan variabel koneksi di bagian atas file jika MySQL Anda memakai *password* atau *user* berbeda:
   ```php
   $host     = "localhost";
   $username = "root";
   $password = "";
=======
# ✨ Kalkulator Diskon Pintar (`Smart Discount Calculator`)

> **Hitung diskon otomatis, simpan riwayat ke MySQL, dan pantau transaksi terakhir dalam satu halaman.**  
> Dibuat untuk tugas **Pemrograman Aplikasi Berbasis Web (PABW)** menggunakan **PHP Native**, **MySQL**, dan **Tailwind CSS**.

---

## 🚀 Keunggulan Singkat

- **⚡ Kalkulasi Instan (`hitungDiskon()`)** — Menentukan potongan harga otomatis berdasarkan aturan belanja.
- **🛠️ Auto-Setup Database** — Membuat database `db_diskon` dan tabel `transaksi` secara otomatis saat pertama kali dibuka.
- **🛡️ Query Aman (`Prepared Statement`)** — Menyimpan data transaksi dengan `prepare()` dan `bind_param()`.
- **🕒 Riwayat 10 Transaksi Terakhir** — Menampilkan nominal belanja, diskon (`%` dan `Rp`), total bayar, serta *timestamp*.
- **🎨 Tampilan Dark Mode Modern** — Desain *glassmorphism* responsif dengan *Plus Jakarta Sans* dan Tailwind CSS.

---

## 🎯 Skema Potongan Harga

| Rentang Total Belanja | Diskon | Status Promo |
| :--- | :---: | :--- |
| **`>= Rp. 100.000`** | **10%** | Hemat maksimal |
| **`Rp. 50.000 – Rp. 99.999`** | **5%** | Hemat menengah |
| **`< Rp. 50.000`** | **0%** | Harga normal |

---

## 🗄️ Desain Tabel `transaksi`

Database target: `db_diskon`

| Field | Tipe Data | Fungsi |
| :--- | :--- | :--- |
| `id` | `INT AUTO_INCREMENT PRIMARY KEY` | Identitas unik tiap transaksi |
| `total_belanja` | `DECIMAL(15, 2)` | Nilai belanja awal sebelum potongan |
| `persentase_diskon` | `INT` | Persentase diskon yang berlaku (`0`, `5`, atau `10`) |
| `nominal_diskon` | `DECIMAL(15, 2)` | Besaran potongan dalam Rupiah |
| `total_bayar` | `DECIMAL(15, 2)` | Tagihan akhir setelah dikurangi diskon |
| `waktu_transaksi` | `TIMESTAMP DEFAULT CURRENT_TIMESTAMP` | Waktu transaksi tercatat |

---

## ⚙️ Panduan Menjalankan di Lokal

1. **Nyalakan Server Lokal**  
   Jalankan **Laragon** atau **XAMPP**, lalu aktifkan layanan **Apache** dan **MySQL**.
2. **Tempatkan File Proyek**  
   Simpan skrip PHP ke folder proyek Anda:
   - **Laragon:** `C:\laragon\www\kalkulator-diskon\index.php`
   - **XAMPP:** `C:\xampp\htdocs\kalkulator-diskon\index.php`
3. **Cek Kredensial Database (Jika Perlu)**  
   Sesuaikan variabel koneksi di bagian atas file jika MySQL Anda memakai *password* atau *user* berbeda:
   ```php
   $host     = "localhost";
   $username = "root";
   $password = "";
>>>>>>> origin/main
   $database = "db_diskon";