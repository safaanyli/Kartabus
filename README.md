# KartaBus — Sistem Informasi dan Pemesanan Tiket Bus

**KartaBus** adalah sistem informasi dan pemesanan tiket untuk satu perusahaan otobus (PO), yaitu PO KartaBus. Sistem dirancang untuk layanan perjalanan antarkota/kabupaten di Provinsi Jawa Tengah dengan titik keberangkatan dari Purwokerto.

> **Ruang lingkup pengembangan saat ini:** kelompok sedang mengembangkan bagian **Backoffice Admin** sebagai salah satu bagian dari website KartaBus. Dashboard Admin bukan keseluruhan produk KartaBus.

**Repository:** [safaanyli/backoffice-KartaBus](https://github.com/safaanyli/backoffice-KartaBus)

## 1. Identitas Proyek

| Keterangan | Informasi |
|---|---|
| Nama sistem | KartaBus |
| Jenis sistem | Sistem informasi dan pemesanan tiket bus antarkota/kabupaten |
| Perusahaan otobus | Satu PO, yaitu PO KartaBus |
| Cakupan layanan rancangan awal | Perjalanan dari Purwokerto ke kota/kabupaten di Provinsi Jawa Tengah |
| Satuan pendidikan | SMK Telkom Purwokerto |
| Kejuruan | PPLG |
| Kelas | XI |
| Mata pelajaran pada dokumen kebutuhan | Basis Data |
| Teknologi backend | Laravel 13 dan PHP |
| Panel administrasi | Filament 5 |
| Database | SQLite |

## 2. Latar Belakang

Pemesanan tiket bus antarkota/kabupaten dapat dilakukan melalui loket, agen, atau komunikasi langsung dengan perusahaan otobus. Calon penumpang dapat mengalami kesulitan ketika harus mencari informasi jadwal, tarif, kelas bus, fasilitas, dan ketersediaan kursi melalui saluran yang berbeda. Di sisi perusahaan, pengelolaan armada, jadwal, dan transaksi secara manual dapat meningkatkan risiko kesalahan pencatatan serta menyulitkan penyusunan laporan.

KartaBus dirancang sebagai sistem digital untuk satu PO. Sistem direncanakan menyediakan informasi perjalanan, pemilihan kursi, pemesanan, pencatatan pembayaran, dan tiket elektronik. Admin mengelola data operasional agar informasi yang nantinya digunakan penumpang tersimpan secara terpusat.

## 3. Tujuan Sistem

- Menyediakan sistem digital untuk pengelolaan operasional dan pemesanan tiket pada PO KartaBus.
- Memudahkan penumpang memperoleh informasi rute, jadwal, tarif, kelas bus, fasilitas, dan kursi.
- Mendukung registrasi, login, pencarian perjalanan, pemilihan kursi, pemesanan, dan akses tiket elektronik sesuai tahap implementasi sistem.
- Memudahkan Admin mengelola data bus, kursi, rute, jadwal, tarif, akun, dan pemesanan.
- Menyimpan data armada dan transaksi secara terstruktur agar dapat ditelusuri dan dilaporkan.

## 4. Aktor dan Bagian Website

Sistem KartaBus dirancang untuk dua aktor utama:

### 4.1 Admin

Admin mengelola operasional PO KartaBus, termasuk data bus, kursi, kota, rute, jadwal, tarif, akun penumpang, pemesanan, pembayaran, dan laporan. Admin mengakses fungsi administrasi melalui Dashboard Admin yang merupakan bagian dari website KartaBus.

### 4.2 Penumpang

Penumpang merupakan calon pelanggan layanan bus KartaBus. Dalam rancangan sistem, penumpang dapat mendaftar dan login, mencari perjalanan, melihat detail perjalanan, memilih kursi, membuat pemesanan, menyelesaikan proses pembayaran yang disediakan, serta melihat e-ticket dan riwayat pemesanan.

### 4.3 Status implementasi

Repository pada tahap pengembangan ini terutama berisi implementasi **Backoffice Admin**. Fitur sisi Penumpang yang tercantum dalam dokumen kebutuhan merupakan ruang lingkup rancangan sistem dan tidak boleh dianggap sudah tersedia seluruhnya hanya karena tabel atau model terkait sudah ada di database.

## 5. Aturan Bisnis Utama

1. KartaBus hanya merepresentasikan satu perusahaan otobus; sistem tidak menyediakan pilihan atau pengelolaan PO lain.
2. Rute layanan versi awal berangkat dari Purwokerto menuju kota/kabupaten di Provinsi Jawa Tengah.
3. Kota Asal pada data rute ditetapkan sebagai Purwokerto dan bukan pilihan yang dapat diubah Admin. Kota Tujuan tetap dipilih sesuai data kota yang tersedia.
4. Data bus, kursi, rute, jadwal, tarif, dan status perjalanan dikelola oleh Admin yang telah terautentikasi dan berwenang.
5. Penumpang hanya boleh mengakses profil dan riwayat pemesanannya sendiri sesuai hak akses yang diterapkan.
6. Satu pemesanan terhubung ke satu jadwal dan dapat berisi satu atau lebih kursi.
7. Kursi yang sama tidak boleh memiliki dua pemesanan aktif pada jadwal yang sama.
8. Penghapusan data yang masih memiliki riwayat atau relasi penting harus dibatasi agar integritas data tetap terjaga.

## 6. Fitur Website dan Status Pengembangan

Daftar berikut membedakan fungsi website yang dirancang dalam dokumen kebutuhan dengan bagian Backoffice Admin yang telah tersedia pada repository. Status perlu ditinjau kembali ketika fitur baru digabungkan ke branch `main`.

| Bagian/Fitur | Keterangan |
|---|---|
| Dashboard Admin | Ringkasan informasi dan statistik operasional untuk Admin. |
| Data Bus | Pengelolaan data armada, termasuk nama bus, nomor polisi, kelas, kapasitas, fasilitas, dan status. |
| Data Kursi Bus | Pengelolaan nomor, tipe, dan status aktif kursi yang terhubung dengan bus. |
| Denah Kursi | Tampilan kursi berdasarkan bus dan jadwal yang dipilih; ketersediaan dihitung sesuai data pemesanan/reservasi. |
| Data Kota | Daftar kota yang digunakan sebagai asal/tujuan rute. Penambahan kota sementara dinonaktifkan; data yang tersedia masih dapat dilihat dan diedit sesuai aturan aplikasi. |
| Data Rute | Pengelolaan rute dari Purwokerto menuju kota tujuan yang tersedia. |
| Data Jadwal | Pengelolaan jadwal bus untuk rute tertentu, termasuk tanggal, waktu, estimasi tiba, tarif, dan status. |
| Data Pengguna | Peninjauan akun, peran, dan status aktif sesuai kewenangan Admin. |
| Pemesanan | Administrasi dan pemantauan data pemesanan sesuai fungsi yang tersedia pada Backoffice. |
| Laporan | Ringkasan data operasional dan ekspor laporan yang disediakan aplikasi. |
| Audit Trail | Pencatatan dan peninjauan aktivitas administrator. |
| Sisi Penumpang | Dirancang dalam SRS; kelengkapan implementasi antarmuka dan alur penumpang harus dinilai terpisah dari Backoffice Admin. |
| Pembayaran dan E-ticket | Termasuk dalam rancangan sistem; tidak berarti integrasi payment gateway atau seluruh alur transaksi riil sudah tersedia. |

## 7. CRUD Bus dan Kursi Bus

### 7.1 Data Bus

Backoffice menyediakan pengelolaan data bus melalui operasi Create, Read, Update, dan Delete (CRUD). Data bus mencakup nama bus, nomor polisi, kelas bus, kapasitas, fasilitas, dan status bus. Nomor polisi harus unik. Penghapusan bus dibatasi apabila bus masih memiliki data yang bergantung padanya.

### 7.2 Data Kursi Bus

Data kursi dikelola berdasarkan bus yang dipilih. Setiap kursi memiliki relasi ke satu bus melalui foreign key `id_bus`. Kombinasi `id_bus` dan `nomor_kursi` dibuat unik sehingga nomor kursi dapat sama pada bus berbeda, tetapi tidak boleh ganda pada bus yang sama.

Halaman Denah Kursi menampilkan susunan kursi untuk bus dan jadwal yang dipilih. Status operasional kursi (aktif/nonaktif) dibedakan dari ketersediaan kursi pada suatu jadwal (tersedia/dipesan).

## 8. Teknologi yang Digunakan

| Teknologi | Penggunaan |
|---|---|
| PHP | Bahasa pemrograman backend. Gunakan versi minimal yang dibutuhkan dependency terpasang; environment pengembangan kelompok menggunakan PHP Herd 8.5.13. |
| Laravel 13 | Framework aplikasi web. Versi pada lock file: 13.43.0. |
| Filament 5 | Framework panel administrasi. Versi pada lock file: 5.12.0. |
| SQLite | Database yang digunakan oleh konfigurasi proyek. |
| Composer | Manajemen dependency PHP. |
| Node.js dan NPM | Manajemen dependency dan proses build aset frontend. Lock file frontend memuat dependency yang memerlukan Node.js 22.13.0 atau lebih baru. |
| Vite | Build tool untuk aset frontend. |
| Pest / Laravel Test Runner | Menjalankan pengujian otomatis. |
| Git dan GitHub | Version control dan kolaborasi kelompok. |

**Catatan versi PHP:** `composer.json` mendeklarasikan constraint PHP `^8.3`, sedangkan pemeriksaan platform pada dependency yang saat ini terpasang meminta PHP minimal `8.4.1`. Untuk menyamakan environment kelompok, gunakan PHP Herd 8.5.13.

## 9. Struktur Database dan Relasi

Database menggunakan primary key dan foreign key untuk menjaga keterkaitan data. Tabel inti pada rancangan KartaBus meliputi:

| Tabel | Fungsi |
|---|---|
| `roles` | Menyimpan jenis peran pengguna, seperti Admin dan Penumpang. |
| `users` | Menyimpan akun pengguna dan informasi autentikasi. |
| `buses` | Menyimpan data armada PO KartaBus. |
| `bus_seats` | Menyimpan konfigurasi kursi untuk setiap bus. |
| `cities` | Menyimpan data kota/kabupaten yang digunakan pada rute. |
| `routes` | Menyimpan hubungan kota asal dan kota tujuan. |
| `schedules` | Menyimpan jadwal bus pada suatu rute beserta tarif. |
| `bookings` | Menyimpan header transaksi pemesanan. |
| `booking_details` | Menyimpan rincian kursi dalam pemesanan. |
| `payments` | Menyimpan catatan pembayaran atau simulasi pembayaran. |

Relasi utama:

- `roles` 1:N `users`.
- `buses` 1:N `bus_seats`.
- `cities` 1:N `routes` sebagai kota asal.
- `cities` 1:N `routes` sebagai kota tujuan.
- `routes` 1:N `schedules`.
- `buses` 1:N `schedules`.
- `users` 1:N `bookings`.
- `schedules` 1:N `bookings`.
- `bookings` 1:N `booking_details`.
- `bus_seats` 1:N `booking_details`.
- `bookings` 1:N `payments`.

### Tabel pendukung implementasi

Repository juga memiliki tabel pendukung implementasi, antara lain:

- `booking_seat_reservations` untuk mendukung pencatatan reservasi kursi berdasarkan jadwal dan mencegah reservasi ganda.
- `admin_activities` untuk mencatat aktivitas administrator.
- Tabel bawaan Laravel untuk kebutuhan migration, cache, dan antrean pekerjaan.

Tabel pendukung tersebut perlu dibaca bersama migration aktual ketika memeriksa struktur database. Diagram ERD kelompok tetap menjadi acuan rancangan entitas inti.

## 10. Identitas dan Pembagian Tugas Kelompok

| No. | Nama Anggota | Tanggung Jawab |
|---|---|---|
| 1 | Fiona Embun Pertiwi | Frontend |
| 2 | Khairani Nirmala Putri | Project Manager (PM) |
| 3 | Nayla Azkia Rahmatika | UI/UX Designer |
| 4 | Safa Anindya Lituhayu | Backend |

Pembagian tanggung jawab di atas merupakan jobdesk kelompok. Kontribusi pada dokumentasi, pengujian, atau penyempurnaan fitur dapat dilakukan bersama sesuai pembagian pekerjaan tahap pengembangan.

## 11. Persyaratan Sistem

Persiapkan perangkat dan perangkat lunak berikut:

- Windows 10/11 atau sistem operasi yang mendukung kebutuhan Laravel.
- PHP yang memenuhi kebutuhan dependency proyek; disarankan PHP Herd 8.5.13.
- Ekstensi PHP yang diperlukan Laravel dan SQLite/PDO SQLite.
- Composer.
- Node.js 22.13.0 atau lebih baru beserta NPM.
- Git.
- Visual Studio Code atau editor kode sejenis.

## 12. Instalasi dan Konfigurasi

Perintah berikut menggunakan Windows PowerShell. Sesuaikan konfigurasi lokal apabila menggunakan sistem operasi lain.

### 12.1 Clone repository

```powershell
git clone https://github.com/safaanyli/backoffice-KartaBus.git
cd backoffice-KartaBus
```

### 12.2 Instal dependency PHP

```powershell
composer install
```

### 12.3 Siapkan file environment

```powershell
Copy-Item .env.example .env
```

Atur koneksi database pada `.env` agar menggunakan SQLite sesuai konfigurasi proyek. Jangan membagikan file `.env` karena dapat berisi konfigurasi rahasia.

### 12.4 Siapkan file SQLite

Jika file database belum ada, buat file SQLite lokal:

```powershell
if (!(Test-Path database/database.sqlite)) {
    New-Item -ItemType File -Path database/database.sqlite | Out-Null
}
```

Pastikan konfigurasi `DB_CONNECTION` menggunakan `sqlite`. Periksa `config/database.php` dan `.env.example` apabila lokasi database perlu ditentukan secara eksplisit.

### 12.5 Buat application key

```powershell
php artisan key:generate
```

### 12.6 Instal dependency frontend dan build aset

```powershell
npm ci
npm run build
```

### 12.7 Jalankan migration

```powershell
php artisan migrate
```

Perintah ini membuat struktur database sesuai migration yang tersedia pada repository. Pastikan database yang digunakan adalah database lokal baru atau database pengembangan yang telah dicadangkan.

## 13. Menyiapkan Data Awal

Seeder yang tersedia memiliki fungsi berbeda:

| Seeder | Fungsi |
|---|---|
| `RoleSeeder` | Memastikan data peran tersedia. |
| `DatabaseSeeder` | Memanggil `RoleSeeder` dan membuat pengguna melalui `UserFactory` sesuai implementasi saat ini. |
| `BusSeeder` | Melengkapi katalog hingga minimal 10 bus tanpa menimpa bus yang sudah ada. |
| `BusSeatSeeder` | Melengkapi kursi setiap bus sesuai kapasitas dan menghindari nomor kursi ganda pada bus yang sama. |

`DatabaseSeeder` tidak otomatis memanggil `BusSeeder` maupun `BusSeatSeeder`. Pada database pengembangan baru, jalankan seeder dengan urutan berikut:

```powershell
php artisan db:seed
php artisan db:seed --class="Database\Seeders\BusSeeder"
php artisan db:seed --class="Database\Seeders\BusSeatSeeder"
```

Jalankan seeder pada database lokal yang telah disiapkan. Cadangkan database terlebih dahulu apabila sudah berisi data penting. Seeder Bus dan Kursi dirancang untuk melengkapi data; hasil aktual bergantung pada data yang sudah ada dan kapasitas masing-masing bus.

**Akun Admin:** seeder bawaan yang diperiksa tidak menyediakan kredensial Admin demo siap pakai. Akun Admin perlu disiapkan oleh pengelola proyek melalui mekanisme yang sah. Jangan mengasumsikan akun atau password tertentu.

## 14. Menjalankan Aplikasi

Untuk menjalankan lingkungan pengembangan Laravel dan aset frontend:

```powershell
composer run dev
```

Biarkan proses tersebut tetap berjalan selama aplikasi digunakan. Buka alamat panel administrasi:

```text
http://127.0.0.1:8000/admin/login
```

Panel Admin memerlukan autentikasi dan pemeriksaan hak akses sesuai peran serta status akun.

## 15. Menjalankan Pengujian

Jalankan seluruh pengujian otomatis dengan:

```powershell
php artisan test
```

Untuk keluaran yang lebih ringkas:

```powershell
php artisan test --compact
```

Pengujian proyek menggunakan Laravel Test Runner dan Pest. Konfigurasi pengujian pada `phpunit.xml` menggunakan database pengujian SQLite in-memory agar pengujian tidak menggunakan database pengembangan utama.

Hasil pengujian dapat berubah mengikuti perubahan source code. Jumlah test yang lulus harus diambil dari hasil eksekusi terbaru, bukan dianggap tetap berdasarkan dokumentasi ini.

## 16. Aturan Pengembangan dan Kolaborasi GitHub

Repository resmi kelompok:

[https://github.com/safaanyli/backoffice-KartaBus](https://github.com/safaanyli/backoffice-KartaBus)

Alur kolaborasi yang digunakan:

1. Anggota melakukan clone repository.
2. Anggota membuat branch pekerjaan masing-masing.
3. Perubahan kode dikerjakan pada branch tersebut.
4. Anggota memeriksa perubahan dan menjalankan pengujian yang relevan.
5. Anggota membuat commit dengan pesan yang menjelaskan perubahan.
6. Anggota melakukan push branch ke GitHub.
7. Anggota membuat Pull Request ke `main`.
8. Pemilik repository meninjau dan menggabungkan Pull Request setelah perubahan dinilai sesuai.

Jangan memasukkan `.env`, database SQLite lokal, `vendor`, atau `node_modules` ke repository.

## 17. Catatan Pengembangan dan Batasan

1. KartaBus dirancang untuk satu PO, yaitu PO KartaBus.
2. Rute versi awal berangkat dari Purwokerto menuju kota/kabupaten di Jawa Tengah.
3. Fitur `jenis_wilayah` sementara disembunyikan dari antarmuka Admin karena klasifikasinya belum disepakati kelompok. Kolom database tetap dipertahankan dan nilai data lama tidak diubah.
4. Penambahan kota sementara dinonaktifkan pada antarmuka Admin. Kota yang sudah tersedia masih dapat digunakan pada data rute dan dikelola sesuai fungsi yang diizinkan.
5. Repository pada tahap ini berfokus pada Backoffice Admin. Keberadaan tabel atau model Penumpang, Pemesanan, dan Pembayaran tidak dengan sendirinya membuktikan seluruh antarmuka dan alur Penumpang telah selesai.
6. Integrasi payment gateway eksternal, pelacakan GPS real-time, dan fitur lain yang dinyatakan di luar ruang lingkup SRS tidak boleh dianggap tersedia apabila belum diimplementasikan.
7. Database lokal dan file `.env` tidak disertakan dalam repository.

---

**KartaBus — Sistem Informasi dan Pemesanan Tiket Bus**
Dokumentasi proyek pengembangan — SMK Telkom Purwokerto, Kejuruan PPLG.
