# KARTABUS — Backoffice Admin

**Aplikasi administrasi operasional bus antarkota**

**Ruang lingkup:** Tugas MK 3 — Backoffice Admin KARTABUS
**Repository:** [safaanyli/backoffice-KartaBus](https://github.com/safaanyli/backoffice-KartaBus)

## 1. Deskripsi

KARTABUS adalah aplikasi backoffice untuk membantu administrator mengelola data armada dan operasional layanan bus. Aplikasi menyediakan panel admin berbasis web untuk mengelola bus, kursi, kota, rute, jadwal, pengguna, serta memantau data pemesanan dan laporan.

Proyek ini berfokus pada kebutuhan **Backoffice Admin**. Keberadaan tabel pemesanan dan pembayaran tidak berarti aplikasi sudah menyediakan seluruh alur pemesanan mandiri oleh penumpang.

## 2. Latar Belakang dan Tujuan

Pengelolaan data armada, kursi, kota tujuan, rute, dan jadwal membutuhkan pencatatan yang teratur agar informasi operasional lebih mudah dipelihara dan ditinjau. KARTABUS dikembangkan sebagai proyek pembelajaran untuk menerapkan pengelolaan data melalui aplikasi web dan panel administrasi.

Tujuan pengembangan:

- Menyediakan satu panel admin untuk mengelola data operasional KARTABUS.
- Menjaga keterkaitan data bus, kursi, rute, jadwal, pengguna, dan pemesanan melalui basis data.
- Menyediakan ringkasan operasional dan laporan yang dapat ditinjau administrator.

## 3. Ruang Lingkup Aplikasi

Ruang lingkup saat ini adalah Backoffice Admin KARTABUS sesuai tugas MK 3. Panel admin berada di alamat `/admin` dan dilindungi autentikasi serta pemeriksaan peran dan status akun.

Fitur pemesanan dan pembayaran yang ada pada proyek ditujukan untuk administrasi dan pemantauan data yang tersimpan. Aplikasi ini **belum boleh dianggap sebagai sistem transaksi penumpang lengkap** dengan seluruh proses pemesanan mandiri dan pemrosesan pembayaran.

## 4. Teknologi

- **PHP:** proyek menetapkan PHP `^8.3` di `composer.json`; untuk memenuhi spesifikasi tugas, gunakan PHP **8.4.1 atau lebih baru**.
- **Laravel:** 13 (`^13.17` pada `composer.json`).
- **Filament:** 5 (`~5.0` pada `composer.json`).
- **Basis data:** SQLite.
- **Dependency PHP:** Composer.
- **Aset antarmuka:** Node.js, NPM, dan Vite.
- **Pengujian:** Pest melalui Laravel Test Runner.

## 5. Fitur yang Tersedia

Fitur berikut ditemukan pada resource, halaman, widget, dan layanan di source code:

- Dashboard dengan ringkasan bus, kursi, kota, rute, jadwal, pemesanan, pembayaran, aktivitas admin, dan jadwal keberangkatan.
- Pengelolaan data bus.
- Pengelolaan kursi per bus serta tampilan ketersediaan kursi untuk jadwal yang dipilih.
- Peninjauan dan pengelolaan data kota; penambahan kota sedang dinonaktifkan sementara.
- Pengelolaan rute dan jadwal keberangkatan.
- Administrasi pengguna dan peran.
- Peninjauan data pemesanan, detail kursi, dan pembayaran yang tercatat.
- Halaman laporan dengan filter tanggal, status pemesanan, dan rute, serta ekspor CSV.
- Pencatatan dan peninjauan aktivitas admin.
- Filter dan pencarian pada tabel admin yang mendukungnya.

## 6. CRUD Bus dan Kursi Bus

### Data Bus

Resource **Data Bus** menyediakan fungsi tambah, lihat, ubah, dan hapus. Formulirnya memuat nama bus, nomor polisi, kapasitas, tipe bus, status, dan fasilitas tambahan. Nomor polisi harus unik.

Bus yang masih memiliki data kursi atau jadwal tidak dapat dihapus melalui tindakan hapus. Bus tersebut dapat dinonaktifkan sebagai gantinya.

### Data Kursi

Resource **Data Kursi** menyediakan fungsi tambah, lihat, ubah, dan hapus. Setiap kursi terhubung ke satu bus dan memiliki nomor kursi, tipe, serta status aktif/nonaktif. Nomor kursi harus unik dalam bus yang sama, tetapi nomor yang sama dapat digunakan pada bus berbeda.

Halaman kursi memungkinkan admin memilih bus dan jadwal untuk meninjau ketersediaan kursi. Kursi yang memiliki riwayat pemesanan tidak dapat dihapus.

## 7. Relasi Antartabel

Relasi berikut tercermin pada foreign key di migration dan relasi model:

- **roles — users:** satu peran dapat digunakan oleh banyak pengguna; setiap pengguna merujuk ke peran.
- **buses — bus_seats:** satu bus memiliki banyak kursi.
- **buses — schedules:** satu bus dapat digunakan pada banyak jadwal.
- **cities — routes:** setiap rute merujuk ke kota asal dan kota tujuan melalui kolom yang berbeda.
- **routes — schedules:** satu rute dapat memiliki banyak jadwal.
- **users — bookings:** satu pengguna dapat memiliki banyak pemesanan.
- **schedules — bookings:** satu jadwal dapat dirujuk oleh banyak pemesanan.
- **bookings — booking_details:** satu pemesanan dapat memiliki beberapa detail kursi.
- **bus_seats — booking_details:** setiap detail pemesanan merujuk ke kursi bus.
- **bookings — payments:** satu pemesanan dapat memiliki catatan pembayaran.
- **booking_seat_reservations:** menghubungkan jadwal, kursi, dan pemesanan; pasangan jadwal-kursi menjadi kunci utama untuk mencegah duplikasi reservasi pada jadwal yang sama.
- **users — admin_activities:** aktivitas dapat merujuk ke pengguna admin yang melakukan tindakan; referensi pengguna boleh kosong jika akun terkait sudah dihapus.

Penghapusan bus, kursi, rute, jadwal, atau data lain yang masih direferensikan dibatasi oleh aturan relasi dan/atau perlindungan tindakan pada panel.

## 8. Struktur Database Utama

Rangkuman berikut mengikuti migration proyek, termasuk migration `align_users_table_with_erd.php` yang menyelaraskan struktur pengguna:

| Tabel | Kolom dan kegunaan utama |
|---|---|
| `roles` | `id_role`, `nama_role`; data peran seperti Admin dan Penumpang. |
| `users` | `id_user`, `nama`, `email`, `password_hash`, `id_role`, `no_hp`, `status_aktif`, dan kolom autentikasi/waktu; akun pengguna. |
| `buses` | `id_bus`, `nama_bus`, `nomor_polisi`, `kelas_bus`, `kapasitas`, `fasilitas`, `status_bus`; data armada. |
| `bus_seats` | `id_seat`, `id_bus`, `nomor_kursi`, `tipe_kursi`, `status_aktif`; kursi milik bus. Kombinasi `id_bus` dan `nomor_kursi` unik. |
| `cities` | `id_city`, `nama_kota`, `jenis_wilayah`, `provinsi`; kota yang menjadi asal atau tujuan rute. |
| `routes` | `id_route`, `id_kota_asal`, `id_kota_tujuan`, `nama_rute`, `status_rute`; hubungan kota asal dan tujuan. |
| `schedules` | `id_schedule`, `id_bus`, `id_route`, tanggal/jam keberangkatan, estimasi tiba, harga, dan status jadwal. |
| `bookings` | `id_booking`, `id_user`, `id_schedule`, `kode_booking`, waktu pemesanan, total harga, status, dan timestamps. |
| `booking_details` | `id_detail`, `id_booking`, `id_seat`, `harga_satuan`; rincian kursi pada pemesanan. |
| `payments` | `id_payment`, `id_booking`, metode, jumlah, status, waktu bayar, dan timestamps. |
| `booking_seat_reservations` | `id_schedule`, `id_seat`, `id_booking`; pencatatan reservasi kursi pada jadwal. |
| `admin_activities` | Pengguna pelaku, tindakan, jenis/ID/label objek, perubahan, dan waktu; jejak aktivitas admin. |

Migration Laravel juga membuat tabel pendukung framework, seperti sesi, cache, antrean pekerjaan, dan token pemulihan kata sandi.

Tidak ditemukan berkas ERD terpisah di repository saat dokumentasi ini diperiksa. Karena itu, rangkuman struktur dan relasi di atas merujuk langsung pada migration yang tersedia; cocokkan kembali dengan ERD kelompok apabila ERD disimpan di luar repository.

## 9. Anggota Kelompok

Identitas anggota, NIM, kelas, dan nama ketua tidak ditemukan pada file proyek yang diperiksa. Lengkapi bagian ini berdasarkan data kelompok yang benar:

| Anggota | Nama | NIM | Kelas |
|---|---|---|---|
| Anggota 1 | TODO | TODO | TODO |
| Anggota 2 | TODO | TODO | TODO |
| Anggota 3 | TODO | TODO | TODO |
| Anggota lain (jika ada) | TODO | TODO | TODO |

**Ketua kelompok:** TODO — tentukan dari anggota yang sebenarnya.

## 10. Pembagian Tugas dan Tanggung Jawab

Pembagian tugas per anggota belum tercatat pada file proyek. Isi berdasarkan kontribusi nyata, bukan perkiraan:

| Anggota | Tugas dan tanggung jawab |
|---|---|
| Anggota 1 — TODO | TODO — lengkapi sesuai pekerjaan yang benar-benar dilakukan. |
| Anggota 2 — TODO | TODO — lengkapi sesuai pekerjaan yang benar-benar dilakukan. |
| Anggota 3 — TODO | TODO — lengkapi sesuai pekerjaan yang benar-benar dilakukan. |
| Anggota lain (jika ada) — TODO | TODO — lengkapi sesuai pekerjaan yang benar-benar dilakukan. |

**Tanggung jawab ketua kelompok:** TODO — cantumkan nama anggota dan tanggung jawab yang disepakati.

## 11. Persyaratan Sistem

- PHP **8.4.1 atau lebih baru**; `composer.json` saat ini mendeklarasikan `^8.3`.
- Ekstensi PHP yang dibutuhkan Laravel, termasuk PDO dan driver PDO SQLite.
- Composer.
- Node.js yang sesuai dengan dependency frontend; gunakan Node.js **22.13 atau lebih baru** untuk memenuhi batas engine dependency pada lock file.
- NPM.
- Git.
- Terminal PowerShell untuk perintah instalasi di bawah.

## 12. Instalasi

Perintah berikut ditulis untuk PowerShell pada Windows. Repository GitHub proyek adalah [safaanyli/backoffice-KartaBus](https://github.com/safaanyli/backoffice-KartaBus).

1. Clone repository dan masuk ke direktori proyek:

   ```powershell
   git clone https://github.com/safaanyli/backoffice-KartaBus.git
   Set-Location backoffice-KartaBus
   ```

2. Pasang dependency PHP:

   ```powershell
   composer install
   ```

3. Siapkan file lingkungan lokal jika belum ada:

   ```powershell
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   ```

   `.env` adalah file konfigurasi lokal dan tidak boleh dimasukkan ke repository. Jangan membagikan isinya.

4. Siapkan file database SQLite lokal apabila belum ada:

   ```powershell
   if (-not (Test-Path 'database\database.sqlite')) {
       New-Item -ItemType File -Path 'database\database.sqlite' | Out-Null
   }
   ```

   Konfigurasi `config/database.php` menggunakan koneksi SQLite dan secara default menunjuk ke `database/database.sqlite`. Pastikan koneksi SQLite aktif di konfigurasi lokal. File database berada di luar source code dan dicakup oleh `database/.gitignore`; jangan tambahkan atau commit file tersebut.

5. Buat kunci aplikasi secara lokal:

   ```powershell
   php artisan key:generate
   ```

   Perintah ini menulis kunci ke konfigurasi lokal. Jangan menyalin atau membagikan nilainya.

6. Pasang dependency frontend dan buat aset produksi:

   ```powershell
   npm ci
   npm run build
   ```

7. Jalankan migration untuk membuat skema:

   ```powershell
   php artisan migrate
   ```

## 13. Menjalankan Aplikasi

Jalankan server pengembangan Laravel:

```powershell
php artisan serve
```

Buka `http://127.0.0.1:8000` untuk server lokal dan `http://127.0.0.1:8000/admin` untuk panel admin.

Panel hanya dapat diakses akun yang aktif dengan peran **Admin**. Seeder proyek tidak menyediakan akun Admin demo maupun kredensial login siap pakai. `DatabaseSeeder` membuat peran dan satu pengguna uji dari factory yang berperan sebagai Penumpang, bukan Admin. Siapkan akun Admin melalui mekanisme administrasi proyek yang sah sebelum mencoba login.

## 14. Pengujian Otomatis

Jalankan seluruh pengujian dengan skrip Composer yang tersedia:

```powershell
composer test
```

Skrip `test` membersihkan konfigurasi cache lalu menjalankan `php artisan test`. Konfigurasi pengujian di `phpunit.xml` menggunakan SQLite in-memory (`:memory:`), sehingga pengujian tidak memerlukan database SQLite lokal untuk pengembangan.

## 15. Seeder Data Bus dan Kursi

Seeder berikut tersedia di `database/seeders`:

- `RoleSeeder` menambahkan atau memperbarui peran Admin dan Penumpang.
- `BusSeeder` mengisi katalog bus hingga minimal 10 bus bila jumlah data bus masih kurang; data dengan nomor polisi yang sudah ada tidak ditimpa.
- `BusSeatSeeder` melengkapi kursi setiap bus hingga kapasitasnya. Seeder ini memerlukan setidaknya satu bus dan akan menghentikan proses jika jumlah kursi yang sudah ada melebihi kapasitas bus.
- `DatabaseSeeder` menjalankan `RoleSeeder`, kemudian membuat satu pengguna uji. Seeder ini **tidak** menjalankan `BusSeeder` atau `BusSeatSeeder`.

Untuk menambahkan data bus dan kursi secara berurutan setelah migration:

```powershell
php artisan db:seed --class="Database\Seeders\RoleSeeder"
php artisan db:seed --class="Database\Seeders\BusSeeder"
php artisan db:seed --class="Database\Seeders\BusSeatSeeder"
```

Jika hanya ingin menyiapkan katalog bus dan kursi, dua perintah terakhir adalah yang diperlukan. Seeder dapat dijalankan kembali untuk melengkapi data tanpa mengganti data bus atau kursi yang sudah ada. Perintah ini merupakan petunjuk; seeder tidak dijalankan sebagai bagian dari penyusunan dokumentasi ini.

## 16. Repository GitHub

Repository proyek: [https://github.com/safaanyli/backoffice-KartaBus](https://github.com/safaanyli/backoffice-KartaBus). URL tersebut sesuai dengan remote `origin` yang dikonfigurasi pada repository lokal saat README ini diperiksa.

## 17. Catatan Pengembangan dan Keterbatasan

- Seluruh perjalanan KARTABUS dirancang berangkat dari **Purwokerto**. Formulir rute menetapkan Purwokerto sebagai kota asal; dashboard dan ringkasan keberangkatan juga memfilter perjalanan dari kota tersebut.
- Fitur **Jenis Wilayah** sementara dinonaktifkan dari UI karena keputusan klasifikasi belum disepakati. Kolom `jenis_wilayah` tetap dipertahankan pada tabel `cities`; jangan menganggap kolom tersebut telah dihapus dari database.
- Penambahan kota dinonaktifkan sementara sampai kebijakan Jenis Wilayah disepakati.
- Data pemesanan, detail kursi, dan pembayaran tersedia untuk keperluan administrasi dan pelaporan. Proyek ini belum menyediakan keseluruhan aplikasi penumpang atau menjamin proses transaksi/pembayaran end-to-end.
- Seeder `DatabaseSeeder` bukan seeder akun Admin dan tidak membuat kredensial Admin demo.
- Identitas anggota, pembagian tugas, dan berkas ERD kelompok perlu dilengkapi atau dirujuk oleh kelompok sebelum penilaian.
- Database SQLite lokal, `.env`, `vendor`, dan `node_modules` merupakan data/artefak lokal; jangan masukkan ke commit repository.
