# STH Lexora — Portal Resmi Sekolah Tinggi Hukum

STH Lexora adalah portal resmi Sekolah Tinggi Hukum yang digunakan untuk menyampaikan informasi akademik, berita, pengumuman, layanan bantuan hukum, dan artikel hukum kepada masyarakat. Aplikasi terdiri dari dua bagian:

- **Public Website** — dapat diakses semua pengunjung; hanya menampilkan konten yang sudah diterbitkan/aktif.
- **Admin Dashboard** — panel internal untuk mengelola seluruh konten website berdasarkan role pengguna.

Dokumentasi kebutuhan produk lengkap tersedia di [`docs/PRD.md`](docs/PRD.md).

---

## Daftar Isi

- [Fitur](#fitur)
- [Hak Akses](#hak-akses)
- [Teknologi](#teknologi)
- [Struktur Proyek](#struktur-proyek)
- [Prasyarat](#prasyarat)
- [Instalasi Lokal](#instalasi-lokal)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Akun Seeder](#akun-seeder)
- [Pengujian](#pengujian)
- [Penyimpanan Gambar](#penyimpanan-gambar)
- [Deployment (Supabase & Vercel)](#deployment-supabase--vercel)
- [Panduan Desain](#panduan-desain)
- [Dokumentasi Lain](#dokumentasi-lain)

---

## Fitur

### Halaman Publik

| Halaman | URL | Keterangan |
|---|---|---|
| Beranda | `/` | Hero, sambutan, berita & pengumuman terbaru, layanan hukum, artikel terbaru |
| Profil | `/profil` | Profil, visi-misi, nilai, dan komitmen |
| Berita & Pengumuman | `/berita` | Daftar berpaginasi berita dan pengumuman, detail via `/berita/{slug}` |
| Program Studi | `/program-studi` | Daftar dan detail program studi via `/program-studi/{slug}` |
| Fasilitas | `/fasilitas` | Daftar fasilitas kampus beserta gambar |
| Bantuan Hukum | `/layanan-bantuan-hukum` | Daftar layanan dan detail (deskripsi, syarat, jadwal, kontak) via `/layanan-bantuan-hukum/{slug}` |
| Artikel Hukum | `/artikel-hukum` | Daftar berpaginasi, pencarian judul, filter kategori, detail via `/artikel-hukum/{slug}` |

### Admin Dashboard

- Login dan logout tanpa registrasi publik; tamu yang membuka halaman admin diarahkan ke login.
- Dashboard berisi ringkasan jumlah data tiap modul.
- CRUD Berita, Pengumuman, Program Studi, Fasilitas, Layanan Hukum, Artikel Hukum, dan Pengguna.
- Pengaturan situs: hero beranda, sambutan, profil/visi-misi, dan footer.
- Unggah gambar (JPG, PNG, WEBP; maksimal 2 MB) dengan validasi server-side.
- Validasi form di server, proteksi CSRF, password di-hash, dan konfirmasi sebelum menghapus data.
- Tampilan responsif pada mobile (360 px) dan desktop (1366 px).
- Modul yang tidak diizinkan untuk role tertentu ditolak di server dengan HTTP 403.

### Hak Akses

| Modul | Admin | Editor |
|---|:---:|:---:|
| Berita, Pengumuman, Artikel Hukum | Ya | Ya |
| Program Studi, Fasilitas, Layanan Hukum | Ya | Tidak (403) |
| Pengaturan Situs | Ya | Tidak (403) |
| Manajemen Pengguna | Ya | Tidak (403) |

---

## Teknologi

- **Backend:** Laravel 13 (PHP `^8.3`)
- **Frontend:** Laravel Blade, Tailwind CSS v4, Alpine.js, Vite
- **Database lokal:** MySQL (SQLite in-memory untuk pengujian)
- **Database production:** PostgreSQL (Supabase)
- **Penyimpanan gambar:** filesystem lokal (`public/uploads`) saat lokal, Supabase Storage (S3-compatible) saat production
- **Deployment:** Vercel (container via Dockerfile + FrankenPHP)
- **Pengujian:** PHPUnit 12 (Laravel Feature Tests)

---

## Struktur Proyek

```
app/
  Console/Commands/        # db:transfer-content, media:push-to-supabase
  Http/Controllers/        # PublicPageController + Admin/*
  Http/Middleware/         # EnsureUserRole (otorisasi berbasis role)
  Http/Requests/Admin/     # Validasi form tiap modul
  Models/                  # News, Announcement, StudyProgram, Facility, LegalService, LegalArticle, Setting, User
  Support/                 # ImageStorage, ContentFormatter, PublicShowcaseData, konten showcase
config/                    # Termasuk config/seed.php dan koneksi database "supabase"
database/
  migrations/              # Skema tabel sesuai PRD
  seeders/                 # DatabaseSeeder (akun admin/editor + contoh konten)
docs/                      # PRD, panduan migrasi Supabase, prompt tahapan
resources/views/
  components/              # Komponen Blade publik & admin
  public/                  # Halaman publik
  admin/                   # Halaman dashboard admin
routes/web.php             # Route publik dan admin
tests/Feature/             # Feature test publik, admin, otorisasi, upload, penyimpanan
design/                    # Mockup dan panduan desain (Academic Elegance)
docker/                    # Konfigurasi php.ini untuk runtime container
Dockerfile, Caddyfile      # Runtime production (FrankenPHP) untuk Vercel
vercel.json                # Konfigurasi deploy Vercel
```

---

## Prasyarat

Pastikan sudah terpasang:

- PHP **8.3+** dengan ekstensi `intl`, `zip`, `pdo_mysql`, `pdo_sqlite`, `pdo_pgsql`
- [Composer](https://getcomposer.org/) 2
- Node.js **20+** dan npm
- MySQL (untuk pengembangan lokal)

---

## Instalasi Lokal

1. **Clone repositori dan masuk ke direktori proyek**

   ```bash
   git clone <url-repositori> sth-lexora
   cd sth-lexora
   ```

2. **Pasang dependensi PHP dan JavaScript**

   ```bash
   composer install
   npm install
   ```

3. **Siapkan environment**

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database lokal (MySQL)**

   Sesuaikan bagian berikut di `.env`:

   ```dotenv
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sth_lexora
   DB_USERNAME=root
   DB_PASSWORD=

   IMAGE_DISK=uploads
   ```

   > `.env.example` menggunakan SQLite sebagai bawaan Laravel. Untuk MySQL lokal, ubah `DB_CONNECTION` menjadi `mysql` dan lengkapi kredensialnya.
   > Konfigurasi Supabase PostgreSQL dan Supabase Storage tidak perlu diisi untuk pengembangan lokal.

5. **Migrasi database dan data awal**

   ```bash
   php artisan migrate --seed
   ```

   Perintah ini membuat seluruh tabel dan mengisi data awal (akun admin/editor, pengaturan situs, dan contoh konten tiap modul).

6. **Build aset frontend**

   ```bash
   npm run build
   ```

---

## Menjalankan Aplikasi

Cara termudah (menjalankan server PHP, Vite dev server, queue, dan log sekaligus):

```bash
composer dev
```

Atau jalankan secara terpisah di dua terminal:

```bash
php artisan serve
```

```bash
npm run dev
```

Setelah berjalan, buka:

- Website publik: `http://localhost:8000`
- Admin Dashboard: `http://localhost:8000/admin` (akan diarahkan ke `/admin/login`)

### Akun Seeder

Seeder membuat dua akun berdasarkan variabel `.env`:

| Role | Email (default) | Password |
|---|---|---|
| Admin | `SEED_ADMIN_EMAIL` / `admin@sthlexora.ac.id` | `SEED_ADMIN_PASSWORD` |
| Editor | `SEED_EDITOR_EMAIL` / `editor@sthlexora.ac.id` | `SEED_EDITOR_PASSWORD` |

Jika `SEED_ADMIN_PASSWORD` / `SEED_EDITOR_PASSWORD` dibiarkan kosong, seeder membuat password acak yang kuat dan menampilkannya **satu kali** di konsol saat seeding. Simpan password tersebut di tempat aman.

---

## Pengujian

Jalankan seluruh feature test:

```bash
php artisan test
```

Pengujian menggunakan SQLite in-memory (lihat `phpunit.xml`), sehingga tidak memengaruhi database lokal. Cakupan pengujian meliputi:

- Tamu diarahkan ke halaman login saat membuka admin.
- Editor mendapat HTTP 403 pada modul terlarang (pengguna, program studi, fasilitas, layanan hukum, pengaturan situs).
- Admin dapat mengelola seluruh modul (termasuk menambahkan layanan hukum).
- Artikel/berita/pengumuman draf tidak tampil di halaman publik.
- Judul yang sama menghasilkan slug yang unik.
- Validasi form, unggah gambar, penyimpanan gambar (disk lokal & S3), serta pengaturan situs.

Untuk memeriksa format kode PHP:

```bash
./vendor/bin/pint --test
```

---

## Penyimpanan Gambar

- **Lokal:** `IMAGE_DISK=uploads` — berkas disimpan di `public/uploads`.
- **Production:** `IMAGE_DISK=s3` — berkas disimpan di bucket Supabase Storage (S3-compatible, bucket publik).

Validasi unggah: format JPG/PNG/WEBP, ukuran maksimal 2 MB.

---

## Deployment (Supabase & Vercel)

Aplikasi production berjalan sebagai container di Vercel (`Dockerfile` + `Caddyfile`, PHP 8.4 + FrankenPHP) dan menggunakan Supabase untuk database PostgreSQL serta Storage.

Ringkasan langkah:

1. Siapkan project Supabase (PostgreSQL + bucket Storage publik `sth-lexora-media`).
2. Ikuti panduan lengkap pemindahan data di [`docs/migrasi-supabase.md`](docs/migrasi-supabase.md):
   - Isi variabel `SUPABASE_DB_*` dan `AWS_*` di `.env`.
   - Jalankan `php artisan migrate --database=supabase --force`.
   - Salin data konten dengan `php artisan db:transfer-content` (pratinjau) lalu `--force`.
   - Unggah gambar lokal dengan `php artisan media:push-to-supabase` lalu `--force`.
   - Set `.env` utama ke PostgreSQL (`DB_CONNECTION=pgsql`, `DB_SSLMODE=require`) dan `IMAGE_DISK=s3`.
3. Deploy ke Vercel dan isi environment variable production: `APP_KEY`, `APP_URL`, `DB_*` (Supabase), `AWS_*` (Supabase Storage), serta kredensial seed bila diperlukan.
4. Jangan pernah meng-commit `.env`, password, atau API key ke repositori. Pastikan Data API Supabase nonaktif dan hanya koneksi database langsung/pooler yang digunakan.

File terkait deployment:

- `Dockerfile` — multi-stage build (dependensi PHP, aset Vite, runtime FrankenPHP).
- `Caddyfile` — konfigurasi web server runtime.
- `vercel.json` — konfigurasi service container dan rewrite.
- `docs/migrasi-supabase.md` — panduan operasional migrasi dan rollback.

---

## Panduan Desain

Seluruh antarmuka mengikuti konsep **Academic Elegance** yang konsisten antara halaman publik dan dashboard admin (lihat [`design/sth_lexora_design_system.md`](design/sth_lexora_design_system.md)):

- **Deep Navy** `#14243A` sebagai warna utama, **Ivory** `#F7F5EF` dan **White** sebagai warna dasar, **Gold** `#C5A15B` sebagai aksen.
- Heading serif (**Playfair Display**) untuk kesan akademis, teks isi sans-serif (**Inter**).
- Formal, profesional, elegan, mengutamakan keterbacaan dan kemudahan navigasi tanpa dekorasi berlebihan.

---

## Dokumentasi Lain

- [`docs/PRD.md`](docs/PRD.md) — Product Requirements Document.
- [`docs/migrasi-supabase.md`](docs/migrasi-supabase.md) — Panduan migrasi MySQL lokal ke Supabase PostgreSQL & Storage.
- [`docs/prompt-frontend.md`](docs/prompt-frontend.md), [`docs/prompt-backend.md`](docs/prompt-backend.md), [`docs/prompt-desain.md`](docs/prompt-desain.md) — Catatan tahapan pengembangan.
- [`design/`](design/) — Panduan desain dan mockup desktop (1366 px) / mobile (360 px).
- [`AGENTS.md`](AGENTS.md) — Aturan dan konvensi pengembangan proyek.

---

## Lisensi

Proyek akademik STH Lexora. Kerangka kerja Laravel berlisensi [MIT](https://opensource.org/licenses/MIT).
