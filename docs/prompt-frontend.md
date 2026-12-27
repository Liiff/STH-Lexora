# Brief Frontend — STH Lexora

Dokumen ini mencatat salinan instruksi pengembangan frontend yang diberikan untuk Portal STH Lexora. Instruksi awal meminta rencana implementasi ditampilkan terlebih dahulu, kemudian dilanjutkan dengan instruksi lengkap untuk membangun seluruh halaman publik.

## Tujuan

Membangun seluruh frontend halaman publik STH Lexora menggunakan Laravel 13, Blade, Tailwind CSS, dan Alpine.js berdasarkan `docs/PRD.md` serta desain Google Stitch di folder `design/`, dengan tetap mematuhi `AGENTS.md`.

## Langkah Awal Sebelum Perubahan

1. Baca dan pahami seluruh isi `AGENTS.md`.
2. Baca `docs/PRD.md` untuk memahami kebutuhan website.
3. Periksa seluruh file desain di folder `design/`.
4. Identifikasi halaman publik yang harus dibuat dan desain Stitch yang sesuai untuk setiap halaman.
5. Periksa struktur project Laravel 13 dan konfigurasi Tailwind CSS serta Alpine.js yang sudah tersedia.

## Halaman Publik yang Harus Dibuat

1. Homepage (Beranda).
2. Profil kampus (visi dan misi).
3. Daftar berita dan pengumuman.
4. Detail berita.
5. Daftar program studi.
6. Detail program studi.
7. Fasilitas kampus.
8. Daftar layanan bantuan hukum.
9. Detail layanan bantuan hukum.
10. Daftar artikel hukum.
11. Detail artikel hukum.

## Ketentuan Desain

- Jadikan desain Google Stitch sebagai acuan visual utama dan pastikan tampilan konsisten dengan desain tersebut.
- Terapkan identitas visual **Academic Elegance**: Deep Navy, putih, ivory, dan aksen gold.
- Gunakan tipografi serif untuk heading (Playfair Display) dan sans-serif untuk teks utama/body (Inter).
- Buat layout responsif untuk layar 360px (mobile) dan 1366px (desktop).
- Gunakan gambar yang relevan untuk konten.
- Jangan membuat halaman yang tidak tercantum dalam PRD.

## Ketentuan Implementasi

- Gunakan Laravel 13, Blade, Tailwind CSS, dan Alpine.js.
- Gunakan komponen Blade yang reusable: navbar, footer, card, dan komponen umum lainnya.
- Gunakan Blade layout dan partial agar kode tidak berulang.
- Gunakan data sementara atau dummy yang realistis dan berbahasa Indonesia untuk menampilkan konten.
- Pastikan semua tautan navigasi dan tombol berfungsi serta navigasi antarhalaman berjalan.

## Batasan Tahap Frontend

- Jangan membuat backend, autentikasi, migration, atau CRUD pada tahap ini.
- Jangan menghapus atau mengubah file `docs/PRD.md`, `AGENTS.md`, dan desain asli di folder `design/`.

## Alur Kerja

- Instruksi awal menekankan agar tidak langsung mengerjakan semuanya tanpa perencanaan: buat rencana implementasi dan daftar file yang akan dibuat atau diubah, tampilkan rencana tersebut kepada pengguna, lalu tunggu persetujuan sebelum mulai coding.
- Setelah dilanjutkan, kerjakan sampai seluruh frontend selesai; jangan berhenti setelah hanya membuat layout utama.

## Verifikasi Setelah Implementasi

1. Jalankan pemeriksaan dan perbaiki error yang ditemukan.
2. Pastikan semua halaman dapat diakses.
3. Periksa tampilan mobile dan desktop.
4. Jalankan build frontend dan pastikan berhasil.
5. Tampilkan daftar halaman dan file yang dibuat.
6. Laporkan fitur yang belum selesai atau kendala yang ditemukan.

Jangan mengklaim berhasil jika belum diuji.
