# Inventra — Sistem Informasi Inventaris Barang Unit Kerja Berbasis QR Code

**Inventra** adalah aplikasi web manajemen inventaris barang unit kerja berbasis QR Code untuk membantu **Admin**, **Staf**, dan **Pengguna Publik (Guest)** dalam mengelola aset kantor, memindai identitas barang melalui QR Code, serta melaporkan dan menindaklanjuti penemuan maupun kerusakan barang secara terstruktur.

---

## Fitur Utama

### Autentikasi & Otorisasi
- Registrasi (otomatis sebagai peran `staf`), login, logout, dan edit profil (termasuk unggah foto profil).
- Pembatasan hak akses berbasis middleware peran (`role:admin`, `role:staf`) dan validasi kepemilikan PIC/Unit Kerja di sisi backend.

### Peran Admin
- **Dashboard Inventaris:** Ringkasan jumlah aset (total, individu, bersama), kategori, unit kerja, distribusi aset per unit kerja, aset terbaru, serta laporan kerusakan terbaru dari data aktual database.
- **CRUD Katalog Barang:** Tambah, lihat, ubah, hapus (dengan konfirmasi), unggah foto barang (serta dukungan URL gambar eksternal), pencarian, filter, pagination, dan unduh QR Code (SVG).
- **CRUD Kategori Barang:** Kelola kategori dengan pencarian, pagination, proteksi penghapusan bila masih dipakai barang, dan konfirmasi hapus.
- **CRUD Unit Kerja:** Kelola unit kerja dengan pencarian, pagination, proteksi penghapusan bila masih dipakai staf/barang, dan konfirmasi hapus.
- **CRUD Kelola Staf:** Kelola akun staf beserta unit kerja, pencarian, filter, pagination, dan konfirmasi hapus.
- **Manajemen Laporan Penemuan:** Daftar, pencarian, filter status & unit kerja, detail, riwayat status, serta alur status (`Menunggu Verifikasi` → `Ditindaklanjuti` → `Selesai`, atau `Tolak Laporan` dengan alasan wajib).
- **Manajemen Laporan Kerusakan:** Daftar, pencarian, filter status/sumber/unit kerja, detail, riwayat status, serta alur status (`Baru` → `Ditinjau` → `Dalam Perbaikan` → `Selesai`, atau `Tolak Laporan` dengan alasan wajib).
- **Notifikasi Dalam Aplikasi:** Daftar dan dropdown notifikasi database untuk laporan penemuan & kerusakan baru.

### Peran Staf
- **Dashboard Staf:** Ringkasan barang individu, barang bersama unit kerja, laporan penemuan, dan jumlah notifikasi belum dibaca.
- **Scan QR Code:** Pindai kamera atau cari kode inventaris secara internal.
- **Barang Saya & Daftar Inventaris:** Lihat aset tanggung jawab pribadi & unit kerja, unduh/cetak QR, serta lihat daftar seluruh inventaris (read-only).
- **Riwayat & Tindak Lanjut Laporan:** Lihat dan tangani laporan penemuan & laporan kerusakan terbatas pada barang individu miliknya dan barang bersama unit kerjanya.
- **Notifikasi:** Terima notifikasi database otomatis dan tandai telah dibaca.

### Akses Publik (Guest tanpa Login)
- **Pindai / Cari Barang (`/scan` & `/qr/{qr_token}`):** Melihat informasi identitas aset tanpa membocorkan kontak privat (email/WhatsApp) PIC.
- **Pelaporan Publik:** Kirim laporan penemuan atau laporan kerusakan melalui QR Code (dengan rate limiting `throttle:5,1`), serta halaman konfirmasi sukses yang dilindungi **Signed URL**.

---

## Teknologi & Paket yang Digunakan

- **Backend:** PHP `^8.4`, Laravel `^12.0`, Eloquent ORM, Blade
- **Frontend:** Tailwind CSS, Vite `^6.4`, Alpine/Vanilla JS
- **Database:** MySQL 8 (production) / SQLite (pengembangan & pengujian lokal)
- **QR Code:** `endroid/qr-code` (`^6.0`)
- **Pengujian:** PHPUnit `^11.5`

---

## Cara Instalasi (Dari Clone Baru)

```bash
git clone https://github.com/uccuuu/pweb-2026-kelompok-6b.git
cd pweb-2026-kelompok-6b

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Secara default `.env.example` menggunakan SQLite. Buat file database SQLite (atau ubah konfigurasi `DB_*` di `.env` jika memakai MySQL), lalu jalankan migrasi, seeder, dan storage link:

```bash
touch database/database.sqlite
php artisan storage:link
php artisan migrate --seed
```

Jalankan server pengembangan (2 terminal):

```bash
npm run dev        # terminal 1
php artisan serve  # terminal 2
```

Atau build aset produksi:

```bash
npm run build
```

Untuk menjalankan pengujian otomatis:

```bash
php artisan test
```

---

## Akun Uji (Hasil `php artisan migrate --seed`)

| Peran | Nama | Unit Kerja | Email | Password |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Admin Inventra | — | `admin@inventra.test` | `password` |
| **Staf** | Budi Santoso | Unit Administrasi | `budi@inventra.test` | `password` |
| **Staf** | Sari Wulandari | Unit Teknologi Informasi | `sari@inventra.test` | `password` |

*(Untuk lingkungan staging/production, tersedia pula `DemoDataSeeder` yang membaca kredensial dari environment variables `DEMO_ADMIN_EMAIL`, `DEMO_ADMIN_PASSWORD`, dan `DEMO_STAF_PASSWORD` tanpa menimpa data yang sudah ada.)*

---

## Anggota Tim (Kelompok 6B)

*(Lengkapi nama lengkap, NIM, dan peran resmi masing-masing anggota sebelum pengumpulan final.)*

| No | Nama | NIM | Peran |
| :--- | :--- | :--- | :--- |
| 1 | *(Isi Nama Anggota 1)* | *(Isi NIM)* | Project Manager |
| 2 | *(Isi Nama Anggota 2)* | *(Isi NIM)* | Backend Developer |
| 3 | *(Isi Nama Anggota 3)* | *(Isi NIM)* | Backend Developer |
| 4 | *(Isi Nama Anggota 4)* | *(Isi NIM)* | Frontend / UI Developer |
| 5 | *(Isi Nama Anggota 5)* | *(Isi NIM)* | Frontend / UI Developer |
| 6 | *(Isi Nama Anggota 6)* | *(Isi NIM)* | Database & QA Engineer |
| 7 | *(Isi Nama Anggota 7 / opsional jika 6 orang)* | *(Isi NIM)* | Dokumentasi & DevOps |

---

## Tautan

- **Repositori GitHub:** `https://github.com/uccuuu/pweb-2026-kelompok-6b`
- **Deploy Online (Railway):** `https://inventraaa.up.railway.app`
- **Video Demo:** *(Tambahkan tautan video demo 3–5 menit sebelum pengumpulan)*
