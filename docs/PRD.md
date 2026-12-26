# PRD: Portal Sekolah Tinggi Hukum

Penyusun: [Nama] | NIM: [NIM] | Absen/Project: 9

## 1. Latar dan tujuan
Portal resmi sebuah sekolah tinggi hukum (nama fiktif: STH Lexora) untuk menyampaikan informasi kampus, layanan bantuan hukum, dan artikel hukum. Konten dikelola lewat panel admin.

Pengguna: calon mahasiswa, mahasiswa, masyarakat pencari bantuan hukum, admin, dan editor.

## 2. Stack
Laravel 13, Blade, Tailwind CSS, Alpine.js. MySQL untuk lokal; PostgreSQL (Supabase), Supabase Storage, dan Vercel untuk online.

## 3. Fitur publik
| Halaman | Isi |
|---|---|
| Beranda | Hero, sambutan, berita dan pengumuman terbaru, layanan hukum, artikel terbaru, footer |
| Berita, Pengumuman | Daftar berpaginasi dan detail (slug) |
| Profil | Visi dan misi |
| Program Studi | Daftar dan detail |
| Fasilitas | Daftar dengan gambar |
| Bantuan Hukum | Daftar layanan dan detail: deskripsi, syarat, jadwal, kontak |
| Artikel Hukum | Daftar berpaginasi, pencarian judul, filter kategori, detail |

Hanya konten berstatus terbit yang tampil.

## 4. Fitur admin
- Login dan logout, tanpa registrasi publik.
- Dashboard berisi jumlah data tiap modul.
- CRUD berita, pengumuman, program studi, fasilitas, layanan hukum, artikel hukum, dan pengguna.
- Pengaturan hero, sambutan, visi-misi, dan footer.
- Unggah gambar (jpg, png, webp, maksimal 2 MB).

## 5. Hak akses
| Modul | Admin | Editor |
|---|---|---|
| Berita, pengumuman, artikel hukum | Ya | Ya |
| Program studi, fasilitas, layanan hukum | Ya | Tidak (403) |
| Pengaturan situs | Ya | Tidak (403) |
| Manajemen pengguna | Ya | Tidak (403) |

## 6. Data
| Tabel | Kolom utama |
|---|---|
| users | name, email, password, role (admin/editor) |
| news | user_id, title, slug, body, image_path, published_at |
| announcements | title, slug, body, published_at |
| study_programs | name, slug, degree, description |
| facilities | name, slug, description, image_path |
| legal_services | name, slug, description, requirements, schedule, contact, is_active |
| legal_articles | user_id, title, slug, category, body, image_path, published_at |
| settings | key, value |

Semua slug unik. `users` memiliki banyak `news` dan `legal_articles`.

## 7. Kebutuhan non-fungsional
- Validasi di server untuk semua form, CSRF, password di-hash.
- Tampilan rapi pada lebar 360 px dan 1366 px.
- `.env` dan key tidak masuk GitHub.
- Data API Supabase nonaktif.

## 8. Kriteria selesai
- [ ] Semua halaman publik dan CRUD admin berfungsi.
- [ ] Editor ditolak (403) pada modul terlarang.
- [ ] Minimal 5 feature test lulus:
  1. Tamu diarahkan ke login saat membuka admin.
  2. Editor mendapat 403 pada manajemen pengguna.
  3. Admin dapat menambah layanan hukum.
  4. Artikel draf tidak tampil di publik.
  5. Judul artikel yang sama menghasilkan slug berbeda.
- [ ] `migrate --seed` berhasil di PostgreSQL.
- [ ] Gambar tersimpan di Supabase Storage.
- [ ] Situs dapat diakses di Vercel.

## 9. Di luar lingkup
Konsultasi daring, chat, pembayaran, dan pendaftaran mahasiswa.
