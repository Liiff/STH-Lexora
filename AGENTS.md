# AGENTS.md

# Project: STH Lexora

## 1. Project Overview

STH Lexora adalah portal resmi Sekolah Tinggi Hukum yang digunakan untuk menyampaikan informasi akademik, berita, pengumuman, layanan bantuan hukum, dan artikel hukum kepada masyarakat.

Aplikasi memiliki dua bagian utama:
- Public Website: dapat diakses oleh semua pengunjung.
- Admin Dashboard: digunakan untuk mengelola konten website.

Pengembangan aplikasi mengikuti dokumen `docs/PRD.md`.

## 2. Technology Stack

Gunakan teknologi berikut:

- Backend: Laravel 13
- Frontend: Laravel Blade
- CSS Framework: Tailwind CSS
- JavaScript: Alpine.js
- Local Database: MySQL
- Production Database: PostgreSQL (Supabase)
- Image Storage: Supabase Storage
- Deployment: Vercel

Jangan mengganti teknologi utama tanpa persetujuan pengguna.

## 3. Design Guidelines

Gunakan konsep desain **Academic Elegance**.

Identitas visual:
- Deep Navy sebagai warna utama.
- White dan Ivory sebagai warna dasar.
- Gold sebagai warna aksen.
- Serif untuk heading yang memberikan kesan akademis.
- Sans-serif untuk teks isi agar mudah dibaca.

Karakter desain:
- Formal dan profesional.
- Elegan dan berwibawa.
- Modern tetapi tetap memiliki identitas akademis.
- Mengutamakan keterbacaan dan kemudahan navigasi.
- Tidak menggunakan dekorasi berlebihan.

Pastikan desain konsisten antara halaman publik dan dashboard admin.

## 4. Architecture Guidelines

Gunakan struktur MVC Laravel.

- Model: mengelola data dan interaksi database.
- View: menggunakan Blade untuk menampilkan antarmuka.
- Controller: menangani request dan business logic.
- Middleware: mengatur autentikasi dan hak akses.
- Migration: mengelola struktur database.
- Seeder: menyediakan data awal aplikasi.

Hindari menempatkan seluruh business logic di dalam controller.

Gunakan Blade components untuk elemen antarmuka yang digunakan berulang kali.

## 5. Database Guidelines

Gunakan tabel berikut sesuai PRD:

1. users
2. news
3. announcements
4. study_programs
5. facilities
6. legal_services
7. legal_articles
8. settings

Ketentuan:
- Semua slug harus unik.
- Gunakan foreign key untuk relasi antar tabel.
- users memiliki banyak news dan legal_articles.
- Gunakan timestamps jika sesuai kebutuhan.
- Gunakan migration dan seeder.
- Pastikan kompatibel dengan MySQL dan PostgreSQL.
- Hindari query database yang tidak efisien.

## 6. Authentication and Authorization

Terdapat dua role:

### Admin
- Memiliki akses ke seluruh modul.
- Dapat mengelola pengguna.
- Dapat mengelola seluruh konten.
- Dapat mengubah pengaturan website.

### Editor
- Dapat mengelola berita.
- Dapat mengelola pengumuman.
- Dapat mengelola artikel hukum.
- Tidak dapat mengakses manajemen pengguna.
- Tidak dapat mengakses program studi.
- Tidak dapat mengakses fasilitas.
- Tidak dapat mengakses layanan bantuan hukum.
- Tidak dapat mengakses pengaturan situs.

Akses yang tidak diizinkan harus menghasilkan HTTP 403.

Lakukan pemeriksaan otorisasi di server, bukan hanya menyembunyikan tombol di frontend.

Tidak boleh ada registrasi publik.

## 7. Public Website Guidelines

Halaman publik harus mencakup:

- Beranda.
- Berita dan pengumuman.
- Profil dan visi-misi.
- Program studi.
- Fasilitas.
- Layanan bantuan hukum.
- Artikel hukum.

Ketentuan:
- Hanya konten yang sudah diterbitkan yang ditampilkan.
- Gunakan slug untuk URL detail konten.
- Sediakan paginasi pada halaman daftar.
- Artikel hukum memiliki pencarian judul dan filter kategori.

## 8. Admin Dashboard Guidelines

Dashboard harus menyediakan:

- Ringkasan jumlah data.
- Navigasi berdasarkan modul.
- CRUD sesuai hak akses.
- Form dengan validasi.
- Notifikasi keberhasilan dan kegagalan.
- Konfirmasi sebelum menghapus data.
- Tampilan responsif.

Gunakan layout dashboard yang konsisten.

## 9. Security Guidelines

- Gunakan validasi server-side.
- Gunakan CSRF protection.
- Password harus di-hash.
- Lindungi seluruh route admin dengan autentikasi.
- Terapkan authorization untuk setiap modul.
- Validasi tipe dan ukuran gambar.
- Jangan menyimpan password atau API key dalam source code.
- Jangan mengunggah file `.env` ke GitHub.
- Pastikan Supabase Data API nonaktif sesuai ketentuan UAS.

## 10. Image Upload Guidelines

Format gambar yang diizinkan:
- JPG
- PNG
- WEBP

Ukuran maksimal: 2 MB.

Simpan gambar menggunakan Supabase Storage pada lingkungan production.

Jangan menyimpan gambar production hanya di filesystem lokal aplikasi.

## 11. Testing Guidelines

Gunakan Laravel Feature Tests.

Minimal lima pengujian wajib:

1. Tamu diarahkan ke halaman login saat membuka admin.
2. Editor mendapatkan 403 ketika membuka manajemen pengguna.
3. Admin dapat menambahkan layanan hukum.
4. Artikel draft tidak muncul di halaman publik.
5. Artikel dengan judul sama menghasilkan slug berbeda.

Tambahkan pengujian untuk seluruh pembatasan akses editor dan validasi form.

Jalankan `php artisan test` setelah perubahan yang relevan.

## 12. Responsive Design

Pastikan website dapat digunakan pada:

- Mobile: 360px.
- Desktop: 1366px.

Pastikan navigasi, tabel, formulir, gambar, dan komponen lainnya menyesuaikan ukuran layar.

## 13. Development Rules

- Pelajari struktur proyek sebelum mengubah file.
- Periksa `docs/PRD.md` sebelum mengimplementasikan fitur.
- Jangan membuat fitur di luar PRD tanpa persetujuan.
- Jangan menghapus kode yang masih digunakan tanpa alasan.
- Hindari duplikasi kode.
- Gunakan penamaan variabel, class, dan method yang jelas.
- Jangan membuat implementasi yang hanya terlihat berfungsi tetapi tidak memiliki backend sebenarnya.
- Jangan menggunakan data dummy sebagai pengganti fitur database yang seharusnya berfungsi.
- Jangan menganggap pekerjaan selesai sebelum fitur diuji.

## 14. AI Agent Working Principles

- Pahami kebutuhan sebelum menulis kode.
- Kerjakan secara bertahap.
- Jelaskan perubahan penting yang dilakukan.
- Jangan mengarang hasil pengujian.
- Jika menemukan kesalahan, jelaskan penyebab dan perbaikannya.
- Jangan mengganti arsitektur atau teknologi tanpa persetujuan.
- Utamakan implementasi yang sederhana, aman, dan mudah dipahami.

## 15. Project Completion

Aplikasi dianggap selesai apabila:

- Semua halaman publik berfungsi.
- Semua CRUD sesuai role berfungsi.
- Validasi dan keamanan berjalan.
- Minimal lima feature tests lulus.
- Database PostgreSQL berhasil digunakan.
- Gambar tersimpan di Supabase Storage.
- Website berhasil di-deploy ke Vercel.
- Fitur publik dan admin dapat diuji secara online.

Referensi utama: `docs/PRD.md`.