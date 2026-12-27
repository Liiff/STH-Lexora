# Panduan Migrasi Supabase — STH Lexora (Tahap 11)

Dokumen operasional untuk memindahkan database MySQL lokal ke Supabase PostgreSQL
dan penyimpanan gambar unggahan ke Supabase Storage. Jangan pernah menuliskan
password, API key, atau secret lain ke dokumen ini maupun ke repositori.

## 1. Variabel `.env` yang perlu diisi

Isi langsung di file `.env` lokal (file ini diabaikan Git). Contoh nama variabel
tersedia di `.env.example`.

### Supabase PostgreSQL (khusus proses migrasi)

Digunakan oleh `php artisan migrate --database=supabase` dan
`php artisan db:transfer-content` selama `.env` utama masih mengarah ke MySQL.

| Variabel | Keterangan |
| --- | --- |
| `SUPABASE_DB_HOST` | Host database dari Supabase Dashboard → Project Settings → Database |
| `SUPABASE_DB_PORT` | `5432` untuk direct connection atau session pooler |
| `SUPABASE_DB_DATABASE` | Umumnya `postgres` |
| `SUPABASE_DB_USERNAME` | `postgres` (direct) atau `postgres.<project-ref>` (pooler) |
| `SUPABASE_DB_PASSWORD` | Password database dari Supabase Dashboard |
| `SUPABASE_DB_SSLMODE` | `require` |

Gunakan direct connection atau **session pooler** (port `5432`) untuk migrasi,
bukan transaction pooler (port `6543`).

### Supabase Storage (S3-compatible)

Diambil dari Supabase Dashboard → Project Settings → Storage → S3 access keys /
S3 configuration. Aktifkan koneksi S3 bila belum tersedia, lalu buat access key.

| Variabel | Contoh format |
| --- | --- |
| `AWS_ACCESS_KEY_ID` | Access key ID dari Supabase Storage |
| `AWS_SECRET_ACCESS_KEY` | Secret access key dari Supabase Storage |
| `AWS_DEFAULT_REGION` | Region project, mis. `ap-southeast-1` |
| `AWS_BUCKET` | `sth-lexora-media` |
| `AWS_ENDPOINT` | `https://<project-ref>.storage.supabase.co/storage/v1/s3` |
| `AWS_URL` | `https://<project-ref>.supabase.co/storage/v1/object/public/sth-lexora-media` |
| `AWS_USE_PATH_STYLE_ENDPOINT` | `true` |

Bucket `sth-lexora-media` harus dibuat sebagai bucket **public**.

### Setelah cutover (`.env` utama)

Ganti konfigurasi database utama ke Supabase PostgreSQL dan aktifkan disk S3:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=<SUPABASE_DB_HOST>
DB_PORT=<SUPABASE_DB_PORT>
DB_DATABASE=<SUPABASE_DB_DATABASE>
DB_USERNAME=<SUPABASE_DB_USERNAME>
DB_PASSWORD=<SUPABASE_DB_PASSWORD>
DB_SSLMODE=require
IMAGE_DISK=s3
```

## 2. Urutan migrasi

1. Backup MySQL lokal (sudah tersedia di `storage/app/backups/<timestamp>/`,
   berisi dump SQL dan salinan `public/uploads`; folder ini diabaikan Git).
2. Periksa koneksi target:
   `php artisan db:show --database=supabase`
3. Buat skema di Supabase:
   `php artisan migrate --database=supabase --force`
4. Pratinjau lalu salin data konten:
   - `php artisan db:transfer-content`
   - `php artisan db:transfer-content --force`
   Perintah ini menolak berjalan bila tabel tujuan sudah berisi data, tidak
   menghapus data apa pun, berjalan dalam satu transaksi, dan menyesuaikan
   sequence ID PostgreSQL setelah transfer.
5. Verifikasi jumlah baris dan kecocokan data antara MySQL dan PostgreSQL.
6. Ubah `.env` utama ke PostgreSQL Supabase (lihat bagian di atas), lalu:
   `php artisan config:clear`
7. Pratinjau lalu unggah gambar unggahan lokal ke bucket:
   - `php artisan media:push-to-supabase`
   - `php artisan media:push-to-supabase --force`
8. Set `IMAGE_DISK=s3` di `.env`, lalu `php artisan config:clear`.
9. Verifikasi halaman publik, unggah gambar baru lewat admin, dan jalankan
   `php artisan test`.

## 3. Catatan rollback

- Konfigurasi MySQL sebelumnya tersimpan di `.env.backup`.
- Database MySQL lokal tidak dihapus dan backup SQL tersedia di
  `storage/app/backups/`.
- Gambar unggahan lokal tetap ada di `public/uploads` sampai migrasi storage
  terverifikasi.
- Untuk kembali ke lokal: pulihkan `.env.backup`, jalankan `php artisan config:clear`.
