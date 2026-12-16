# Saweria

## Deskripsi Proyek

**SapaKreator** adalah aplikasi web berbasis PHP dan MySQL yang menjadi wadah bagi para kreator konten untuk menerima dukungan finansial (donasi) serta pesan apresiasi dari para penggemarnya. Aplikasi ini telah terintegrasi dengan *payment gateway* **Midtrans Sandbox** untuk memproses berbagai metode pembayaran digital secara otomatis.

---

## Fitur Utama

- **Halaman Publik & Pendukung**
  - Mengakses halaman profil dan dukungan spesifik milik kreator (contoh: `dukung.php?u=afriansyauqi`).
  - Mengirimkan nominal dukungan beserta pesan langsung kepada kreator.
  - Pembayaran otomatis dan aman melalui integrasi Midtrans (QRIS, Virtual Account, E-Wallet, dll.).
- **Dashboard Kreator**
  - Registrasi dan autentikasi akun kreator.
  - Mengelola profil dan tautan halaman dukungan publik.
  - Memantau riwayat dukungan masuk dan total saldo pendapatan.
- **Dashboard Administrator**
  - Mengelola data pengguna dan akun kreator yang terdaftar.
  - Memantau seluruh transaksi dukungan yang masuk di dalam sistem.

---

## Cara Menjalankan Website (Setup)

1. **Clone repository**

   Simpan proyek ke dalam direktori `htdocs` pada XAMPP:

   ```bash
   cd C:\xampp\htdocs
   git clone [repository-url] UAS
   cd UAS
   ```

2. **Install dependencies**

   Unduh pustaka Midtrans PHP menggunakan Composer:

   ```bash
   composer install
   ```

3. **Setup environment & konfigurasi**

   - Sesuaikan konfigurasi database pada `includes/db.php` bila diperlukan (*default* XAMPP: `DB_HOST = '127.0.0.1'`, `DB_PORT = '3306'`, `DB_NAME = 'sapakreator_db'`, `DB_USER = 'root'`, `DB_PASS = ''`).
   - Buat folder `config` (jika belum ada) beserta file `config/midtrans.php`, lalu isi kredensial Midtrans Sandbox Anda:

     ```php
     <?php
     return [
         'merchant_id'   => 'G123456789',
         'client_key'    => 'SB-Mid-client-xxxxxxxxxxxxxxxx',
         'server_key'    => 'SB-Mid-server-xxxxxxxxxxxxxxxx',
         'is_production' => false,
     ];
     ```

4. **Migrasi database (dan seeder)**

   Nyalakan modul **MySQL** pada XAMPP Control Panel, lalu *import* file `database/sapakreator_db.sql` (sudah mencakup pembuatan database `sapakreator_db`, seluruh tabel, dan data awal/*seeder*) melalui menu **Import** di `http://localhost/phpmyadmin`, atau lewat terminal:

   ```bash
   C:\xampp\mysql\bin\mysql -u root < database/sapakreator_db.sql
   ```

5. **Jalankan aplikasi**

   - **Menggunakan XAMPP (Apache):**
     Pastikan modul **Apache** dan **MySQL** berstatus *Running* di XAMPP Control Panel. Aplikasi dapat diakses di `http://localhost/UAS/`.

### Akun Uji Coba (Seeder)

Setelah mengimpor `database/sapakreator_db.sql`, Anda dapat langsung masuk menggunakan akun bawaan berikut:

| Peran | Email | Kata Sandi | Halaman Publik |
| :--- | :--- | :--- | :--- |
| **Kreator** | `afriansyauqi@gmail.com` | `kreator123` | `dukung.php?u=afriansyauqi` |
| **Administrator** | `admin@sapakreator.id` | `admin12345` | - |

## Screenshot Tampilan Website

###1.halaman login
[halaman utama](screenshots/login.png)

###2.dashboard
[halaman kreator](screenshots/dashboard.png)

###3.dukungan masuk
[donate](screenshots/dukunganmasuk.png)

###4.dashboard admin
[halaman admin](screenshots/admin.png)

