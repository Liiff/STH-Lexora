# Brief Backend — STH Lexora

Dokumen ini mencatat instruksi pengembangan backend yang diberikan untuk Portal STH Lexora.

## Tujuan

Melengkapi backend aplikasi STH Lexora (database, autentikasi, otorisasi role, dashboard admin, CRUD seluruh modul, integrasi data publik, dan pengujian) sesuai `docs/PRD.md` serta menjaga tampilan frontend Blade yang sudah selesai.

## Ruang Lingkup Backend

1. **Database**
   - Migrations, model, relasi, dan seeder untuk tabel: `users`, `news`, `announcements`, `study_programs`, `facilities`, `legal_services`, `legal_articles`, `settings`.
   - Kolom utama sesuai PRD:
     - `users`: name, email, password, role (`admin`/`editor`).
     - `news`: user_id, title, slug, body, image_path, published_at.
     - `announcements`: title, slug, body, published_at.
     - `study_programs`: name, slug, degree, description.
     - `facilities`: name, slug, description, image_path.
     - `legal_services`: name, slug, description, requirements, schedule, contact, is_active.
     - `legal_articles`: user_id, title, slug, category, body, image_path, published_at.
     - `settings`: key, value.
   - Semua slug unik. `users` memiliki banyak `news` dan `legal_articles` melalui foreign key.
   - Aturan hapus aman (restrict/no action untuk relasi konten pengguna).
   - Seeder membuat akun admin dan editor serta data contoh setiap modul. Password selalu di-hash; tidak memakai password default yang lemah untuk deployment.
   - Kompatibel MySQL lokal dan PostgreSQL (Supabase).

2. **Autentikasi**
   - Login, logout, session, tanpa registrasi publik.
   - Tamu yang membuka route admin diarahkan ke halaman login.
   - Setelah login berhasil diarahkan ke dashboard.
   - Kompatibel Laravel 13; periksa dependensi sebelum menambah package.

3. **Otorisasi Role**
   - Middleware/policy di server (bukan hanya menyembunyikan menu).
   - Admin: akses seluruh modul termasuk manajemen pengguna dan pengaturan situs.
   - Editor: hanya berita, pengumuman, artikel hukum; mendapat HTTP 403 pada pengguna, program studi, fasilitas, layanan bantuan hukum, dan pengaturan situs.

4. **Dashboard Admin**
   - Mengikuti desain Stitch (Academic Elegance): ringkasan jumlah data 6 modul, aksi cepat, konten terbaru, navigasi berbasis role.

5. **CRUD Admin**
   - Berita, pengumuman, program studi, fasilitas, layanan bantuan hukum, artikel hukum, pengguna, pengaturan situs.
   - Validasi server-side, notifikasi sukses/gagal, konfirmasi hapus, paginasi, pencarian/filter relevan.
   - Slug unik dibuat otomatis.
   - Unggah gambar JPG/PNG/WEBP maksimal 2 MB divalidasi di server; production memakai Supabase Storage.
   - Layanan bantuan hukum hanya yang `is_active` tampil publik; CRUD khusus admin.
   - Artikel hukum memiliki penulis, `published_at`, status draf/terbit; publik hanya menampilkan yang terbit, pencarian judul dan filter kategori.

6. **Halaman Publik Terhubung Database**
   - Beranda, berita & pengumuman, profil, program studi, fasilitas, layanan bantuan hukum, artikel hukum, dan halaman detail slug.
   - Hanya konten terbit/aktif yang tampil; draf/nonaktif tersembunyi dan detail mengembalikan 404.
   - Desain frontend yang sudah ada tidak boleh rusak.

7. **Pengujian dan Verifikasi**
   - Minimal lima feature test wajib:
     1. Tamu diarahkan ke login saat membuka admin.
     2. Editor mendapat 403 pada manajemen pengguna.
     3. Admin dapat menambah layanan hukum.
     4. Artikel draf tidak muncul di halaman publik.
     5. Artikel dengan judul sama menghasilkan slug berbeda.
   - Tambahkan pengujian pembatasan akses editor, CRUD, validasi, dan upload gambar.
   - Jalankan `php artisan migrate:fresh --seed` pada database dev yang aman, `php artisan test`, pemeriksaan route, dan log error.
   - Jangan mengklaim hasil tanpa menjalankan pengujian.

## Laporan Akhir yang Diminta

Laporan akhir harus memuat daftar migration dan model, route publik dan admin, implementasi admin/editor, daftar CRUD yang berfungsi, keluaran `migrate:fresh --seed`, keluaran pengujian, penjelasan akun seeder admin/editor tanpa password deployment lemah, dan fitur yang belum selesai (misalnya konfigurasi Supabase Storage/Vercel bila belum dapat diverifikasi di lingkungan lokal).
