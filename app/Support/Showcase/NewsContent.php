<?php

namespace App\Support\Showcase;

/**
 * Konten dummy berita dan pengumuman (tahap frontend).
 */
class NewsContent
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function news(): array
    {
        return [
            [
                'slug' => 'simposium-hukum-konstitusi-asia-tenggara-2026',
                'category' => 'Simposium Internasional',
                'title' => 'STH Lexora Tuan Rumah Simposium Hukum Konstitusi Asia Tenggara 2026',
                'excerpt' => 'Lebih dari empat puluh pakar hukum tata negara dan hakim konstitusi dari sembilan negara berkumpul merumuskan rekomendasi penguatan independensi peradilan.',
                'lead' => 'Lebih dari empat puluh pakar hukum tata negara, akademisi, dan hakim konstitusi dari sembilan negara berkumpul di Kampus Dharmawangsa untuk merumuskan rekomendasi penguatan independensi peradilan di kawasan.',
                'date' => '22 Desember 2026',
                'date_short' => '22 Des 2026',
                'date_iso' => '2026-12-22',
                'author' => 'Tim Humas STH Lexora',
                'image' => 'images/simposium-internasional.png',
                'image_alt' => 'Simposium Internasional Hukum Tata Negara di Auditorium STH Lexora',
                'caption' => 'Sesi pleno Simposium Hukum Konstitusi Asia Tenggara 2026 di Auditorium Utama Kampus Dharmawangsa.',
                'featured' => true,
                'body' => [
                    ['type' => 'paragraph', 'text' => 'Sekolah Tinggi Hukum (STH) Lexora menjadi tuan rumah Simposium Hukum Konstitusi Asia Tenggara 2026 yang berlangsung selama tiga hari, 20–22 Desember 2026, di Auditorium Utama Kampus Dharmawangsa, Jakarta Selatan. Forum ini diikuti oleh perwakilan mahkamah konstitusi, mahkamah agung, asosiasi pengajar hukum tata negara, serta organisasi masyarakat sipil dari sembilan negara di kawasan.'],
                    ['type' => 'paragraph', 'text' => 'Mengusung tema "Independensi Peradilan dan Perlindungan Hak Konstitusional di Era Transformasi Digital", simposium menghasilkan sejumlah rekomendasi yang akan diserahkan kepada pemerintah dan parlemen negara-negara peserta.'],
                    ['type' => 'heading', 'text' => 'Rekomendasi Utama Simposium'],
                    ['type' => 'paragraph', 'text' => 'Rekomendasi pertama menyangkut penguatan mekanisme seleksi dan pengawasan hakim konstitusi yang transparan serta melibatkan partisipasi publik. Peserta menilai bahwa legitimasi lembaga peradilan konstitusi sangat ditentukan oleh integritas proses rekrutmen dan masa jabatan yang terjamin.'],
                    ['type' => 'paragraph', 'text' => 'Rekomendasi kedua adalah pembentukan jaringan riset bersama antarlembaga pendidikan hukum di Asia Tenggara untuk mengkaji dampak kecerdasan buatan terhadap proses pengambilan putusan. Jaringan ini akan menerbitkan laporan tahunan serta membuka akses terhadap arsip putusan yang telah dianonimkan.'],
                    ['type' => 'quote', 'text' => 'Kemandirian peradilan bukan hak istimewa hakim, melainkan jaminan bagi setiap warga negara bahwa keadilan tidak dapat ditawar oleh kekuasaan.', 'attribution' => 'Prof. Dr. Haryanto, S.H., LL.M., Ketua STH Lexora'],
                    ['type' => 'heading', 'text' => 'Kolaborasi Lanjutan'],
                    ['type' => 'paragraph', 'text' => 'Pada sesi penutupan, STH Lexora menandatangani kesepakatan kerja sama dengan tiga institusi mitra untuk program pertukaran dosen tamu, klinik riset konstitusi bersama, serta penyelenggaraan peradilan semu tingkat regional pada tahun 2027. Deklarasi simposium akan dipublikasikan melalui Jurnal Hukum Lexora edisi khusus.'],
                ],
            ],
            [
                'slug' => 'delegasi-peradilan-semu-raih-juara-i-tingkat-nasional',
                'category' => 'Prestasi',
                'title' => 'Delegasi Peradilan Semu STH Lexora Raih Juara I Tingkat Nasional',
                'excerpt' => 'Tim delegasi mahasiswa berhasil unggul pada babak final dan menyabet penghargaan berkas tuntutan terbaik.',
                'lead' => 'Tim mahasiswa menyabet penghargaan berkas tuntutan terbaik pada kompetisi Piala Bergilir Mahkamah Agung.',
                'date' => '18 Desember 2026',
                'date_short' => '18 Des 2026',
                'date_iso' => '2026-12-18',
                'author' => 'Tim Humas STH Lexora',
                'image' => 'images/moot-court.png',
                'image_alt' => 'Mahasiswa berlatih di ruang peradilan semu STH Lexora',
                'caption' => 'Tim delegasi STH Lexora memaparkan argumen hukum pada babak final kompetisi peradilan semu tingkat nasional.',
                'featured' => false,
                'body' => [
                    ['type' => 'paragraph', 'text' => 'Delegasi peradilan semu STH Lexora berhasil meraih Juara I pada kompetisi Piala Bergilir Mahkamah Agung yang berlangsung di Jakarta, 15–18 Desember 2026. Tim yang terdiri atas lima mahasiswa Program Studi Ilmu Hukum ini tampil sebagai pemohon pada babak final dan meyakinkan majelis hakim penilai melalui argumen konstitusional yang terstruktur.'],
                    ['type' => 'paragraph', 'text' => 'Selain gelar juara, tim STH Lexora juga menerima penghargaan khusus untuk Berkas Tuntutan Terbaik (Best Memorial), mengungguli dua puluh empat tim dari berbagai fakultas hukum di Indonesia.'],
                    ['type' => 'heading', 'text' => 'Persiapan Intensif'],
                    ['type' => 'paragraph', 'text' => 'Keberhasilan ini merupakan hasil pembinaan rutin di Ruang Peradilan Semu (Moot Court) STH Lexora. Selama tiga bulan, para mahasiswa berlatih menyusun legal memorandum, melakukan riset yurisprudensi, dan menjalani simulasi persidangan bersama dosen pembimbing serta alumni yang berprofesi sebagai advokat.'],
                    ['type' => 'paragraph', 'text' => 'Ketua tim menyampaikan bahwa pengalaman berkompetisi memperkuat pemahaman mereka tentang pentingnya penyusunan argumen yang berimbang antara ketentuan normatif dan keadilan substantif. STH Lexora akan menjadi tuan rumah babak penyisihan regional kompetisi yang sama pada tahun 2027.'],
                ],
            ],
            [
                'slug' => 'nota-kesepahaman-riset-hukum-maritim-leiden',
                'category' => 'Kerja Sama',
                'title' => 'Nota Kesepahaman Riset Hukum Maritim Bersama Universitas Leiden',
                'excerpt' => 'Kolaborasi mencakup pertukaran dosen, bimbingan tesis bersama, serta akses arsip yurisprudensi internasional.',
                'lead' => 'Penandatanganan Nota Kesepahaman Riset Hukum Maritim Bersama Leiden membuka program pertukaran dosen dan akses arsip yurisprudensi internasional mulai semester genap.',
                'date' => '11 Desember 2026',
                'date_short' => '11 Des 2026',
                'date_iso' => '2026-12-11',
                'author' => 'Kantor Kerja Sama Internasional',
                'image' => 'images/diskusi-senat.png',
                'image_alt' => 'Diskusi senat akademik STH Lexora',
                'caption' => 'Penandatanganan nota kesepahaman antara STH Lexora dan mitra internasional di ruang senat akademik.',
                'featured' => false,
                'body' => [
                    ['type' => 'paragraph', 'text' => 'STH Lexora dan Universitas Leiden menandatangani Nota Kesepahaman (MoU) di bidang riset hukum maritim dan hukum internasional publik pada 11 Desember 2026. Penandatanganan dilakukan di Ruang Senat Akademik Kampus Dharmawangsa dan disaksikan oleh pimpinan kedua institusi.'],
                    ['type' => 'paragraph', 'text' => 'Kerja sama ini mencakup pertukaran dosen dan peneliti, bimbingan tesis bersama bagi mahasiswa Program Magister Hukum, penyelenggaraan kuliah tamu daring, serta akses terhadap arsip yurisprudensi internasional dan pusat dokumentasi hukum laut.'],
                    ['type' => 'heading', 'text' => 'Fokus Riset Bersama'],
                    ['type' => 'paragraph', 'text' => 'Prioritas riset bersama pada tahun pertama adalah penyelesaian sengketa batas maritim, perlindungan hak nelayan tradisional, serta harmonisasi regulasi penangkapan ikan ilegal di kawasan Asia Tenggara. Hasil riset direncanakan diterbitkan dalam jurnal internasional bereputasi dan buku bersama.'],
                    ['type' => 'paragraph', 'text' => 'Program pertukaran mahasiswa akan dibuka mulai semester genap 2026/2027 dengan kuota empat mahasiswa per tahun. Informasi pendaftaran akan diumumkan melalui portal akademik dan papan pengumuman resmi.'],
                ],
            ],
            [
                'slug' => 'pelatihan-praktik-persidangan-pidana-mahasiswa-tingkat-akhir',
                'category' => 'Kegiatan Kampus',
                'title' => 'Pelatihan Praktik Persidangan Pidana bagi Mahasiswa Tingkat Akhir',
                'excerpt' => 'Laboratorium Peradilan Semu menyelenggarakan simulasi pemeriksaan saksi ahli bersama praktisi kejaksaan.',
                'lead' => 'Laboratorium Peradilan Semu menyelenggarakan simulasi pemeriksaan saksi ahli bersama praktisi kejaksaan bagi mahasiswa tingkat akhir.',
                'date' => '04 Desember 2026',
                'date_short' => '04 Des 2026',
                'date_iso' => '2026-12-04',
                'author' => 'Laboratorium Peradilan Semu',
                'image' => 'images/ruang-diskusi.png',
                'image_alt' => 'Mahasiswa mengikuti pelatihan praktik persidangan di ruang diskusi kampus',
                'caption' => 'Mahasiswa tingkat akhir mengikuti simulasi pemeriksaan saksi ahli di Laboratorium Peradilan Semu.',
                'featured' => false,
                'body' => [
                    ['type' => 'paragraph', 'text' => 'Laboratorium Peradilan Semu STH Lexora menyelenggarakan Pelatihan Praktik Persidangan Pidana selama dua hari, 3–4 Desember 2026. Kegiatan ini diikuti oleh enam puluh mahasiswa tingkat akhir yang sedang menempuh mata kuliah praktik hukum.'],
                    ['type' => 'paragraph', 'text' => 'Pelatihan menghadirkan jaksa penuntut umum dari Kejaksaan Tinggi DKI Jakarta serta advokat senior yang berpengalaman mendampingi perkara pidana umum. Peserta menjalani simulasi pemeriksaan saksi ahli, pembacaan tuntutan, dan pembelaan di ruang peradilan semu.'],
                    ['type' => 'heading', 'text' => 'Penilaian Praktik'],
                    ['type' => 'paragraph', 'text' => 'Setiap kelompok peserta memperoleh umpan balik langsung mengenai teknik pemeriksaan, relevansi pertanyaan, serta etika komunikasi di ruang sidang. Penilaian mencakup kualitas argumen hukum, penguasaan fakta perkara, dan kemampuan merespons keberatan lawan.'],
                    ['type' => 'paragraph', 'text' => 'Kegiatan ini merupakan bagian dari mata kuliah Praktik Hukum Acara Pidana dan menjadi salah satu syarat kelulusan berbasis keterampilan sebelum mahasiswa mengikuti program klinik hukum.'],
                ],
            ],
            [
                'slug' => 'kuliah-umum-etika-profesi-hakim',
                'category' => 'Kuliah Umum',
                'title' => 'Kuliah Umum Etika Profesi Hakim Bersama Hakim Agung Republik Indonesia',
                'excerpt' => 'Pembahasan mendalam mengenai integritas putusan dan kemandirian kekuasaan kehakiman di era keterbukaan informasi.',
                'lead' => 'Pembahasan mendalam mengenai integritas putusan dan kemandirian kekuasaan kehakiman di era keterbukaan informasi.',
                'date' => '27 November 2026',
                'date_short' => '27 Nov 2026',
                'date_iso' => '2026-11-27',
                'author' => 'Tim Humas STH Lexora',
                'image' => 'images/kuliah-umum.png',
                'image_alt' => 'Kuliah umum etika profesi hakim',
                'caption' => 'Kuliah umum etika profesi hakim yang dihadiri mahasiswa dan dosen STH Lexora.',
                'featured' => false,
                'body' => [
                    ['type' => 'paragraph', 'text' => 'STH Lexora menggelar kuliah umum bertajuk "Etika Profesi Hakim dan Kemandirian Kekuasaan Kehakiman di Era Keterbukaan Informasi" pada 27 November 2026. Kegiatan ini dihadiri oleh lebih dari dua ratus mahasiswa, dosen, dan praktisi hukum.'],
                    ['type' => 'paragraph', 'text' => 'Dalam pemaparannya, narasumber menekankan bahwa integritas putusan tidak hanya ditentukan oleh ketepatan penerapan norma, tetapi juga oleh pertimbangan etis yang menyertainya. Putusan yang berkualitas harus mampu mempertemukan kepastian hukum, keadilan, dan kemanfaatan secara proporsional.'],
                    ['type' => 'heading', 'text' => 'Menjaga Kepercayaan Publik'],
                    ['type' => 'paragraph', 'text' => 'Narasumber juga menyoroti tantangan keterbukaan informasi di era digital, termasuk tekanan opini publik terhadap perkara yang sedang berjalan. Menurutnya, hakim dituntut untuk tetap independen sekaligus komunikatif dalam menjelaskan pertimbangan hukum kepada masyarakat.'],
                    ['type' => 'paragraph', 'text' => 'Acara ditutup dengan sesi tanya jawab interaktif. STH Lexora berkomitmen menjadikan kuliah umum ini sebagai agenda tahunan yang menghadirkan praktisi terkemuka di bidang peradilan.'],
                ],
            ],
            [
                'slug' => 'wisuda-sarjana-dan-magister-hukum-periode-gasal-2026',
                'category' => 'Akademik',
                'title' => 'Wisuda Sarjana dan Magister Hukum STH Lexora Periode Gasal 2026',
                'excerpt' => 'Sebanyak 184 lulusan dikukuhkan dalam Sidang Terbuka Senat Akademik dengan 38 wisudawan berpredikat pujian.',
                'lead' => 'Sebanyak 184 lulusan dikukuhkan dalam Sidang Terbuka Senat Akademik dalam suasana khidmat yang dihadiri keluarga dan mitra institusi.',
                'date' => '19 November 2026',
                'date_short' => '19 Nov 2026',
                'date_iso' => '2026-11-19',
                'author' => 'Sekretariat Akademik',
                'image' => 'images/wisuda.png',
                'image_alt' => 'Wisuda Sarjana dan Magister Hukum STH Lexora',
                'caption' => 'Prosesi pengukuhan wisudawan STH Lexora periode gasal tahun akademik 2026/2027.',
                'featured' => false,
                'body' => [
                    ['type' => 'paragraph', 'text' => 'STH Lexora menggelar Sidang Terbuka Senat Akademik dalam rangka Wisuda Sarjana dan Magister Hukum Periode Gasal tahun akademik 2026/2027 pada 19 November 2026. Sebanyak 184 lulusan resmi dikukuhkan, terdiri atas 152 sarjana hukum dan 32 magister hukum.'],
                    ['type' => 'paragraph', 'text' => 'Sebanyak 38 wisudawan meraih predikat pujian (cum laude), dengan tiga lulusan terbaik memperoleh penghargaan akademik dari Yayasan Dharma Keadilan.'],
                    ['type' => 'heading', 'text' => 'Pesan untuk Para Lulusan'],
                    ['type' => 'paragraph', 'text' => 'Dalam amanatnya, Ketua STH Lexora mengingatkan bahwa gelar sarjana hukum membawa tanggung jawab moral untuk membela mereka yang lemah dan memastikan hukum bekerja bagi keadilan. Para lulusan diharapkan menjaga nama baik almamater melalui integritas dalam setiap profesi yang dijalani.'],
                    ['type' => 'paragraph', 'text' => 'Sampai dengan periode ini, STH Lexora telah meluluskan lebih dari 3.200 alumni yang berkarier sebagai advokat, hakim, jaksa, notaris, akademisi, serta profesional hukum di berbagai lembaga pemerintah dan swasta.'],
                ],
            ],
            [
                'slug' => 'seminar-nasional-hukum-dan-keadilan-era-digital',
                'category' => 'Kegiatan Kampus',
                'title' => 'STH Lexora Selenggarakan Seminar Nasional Hukum dan Keadilan di Era Digital',
                'excerpt' => 'Forum ilmiah tahunan ini mempertemukan akademisi hukum, hakim agung, dan praktisi teknologi untuk merumuskan kerangka perlindungan hak konstitusional masyarakat.',
                'lead' => 'Forum ilmiah tahunan ini mempertemukan akademisi hukum, hakim agung, dan praktisi teknologi untuk merumuskan kerangka perlindungan hak konstitusional masyarakat di tengah percepatan transformasi digital nasional.',
                'date' => '15 Desember 2026',
                'date_short' => '15 Des 2026',
                'date_iso' => '2026-12-15',
                'author' => 'Tim Humas STH Lexora',
                'image' => 'images/seminar-konsumen.png',
                'image_alt' => 'Para pembicara, dosen, dan mahasiswa hukum menghadiri Seminar Nasional Hukum dan Keadilan di Era Digital di Auditorium STH Lexora',
                'caption' => 'Suasana diskusi panel Seminar Nasional Hukum dan Keadilan di Era Digital yang berlangsung di Auditorium Utama STH Lexora, Jakarta Selatan.',
                'featured' => false,
                'body' => [
                    ['type' => 'paragraph', 'text' => 'Sekolah Tinggi Hukum (STH) Lexora secara resmi menyelenggarakan Seminar Nasional bertajuk "Hukum dan Keadilan di Era Digital: Menjaga Marwah Konstitusi di Tengah Otomatisasi Publik" pada Selasa, 15 Desember 2026. Bertempat di Auditorium Utama Kampus Dharmawangsa, kegiatan ini dihadiri oleh lebih dari tiga ratus peserta yang terdiri atas dosen hukum, mahasiswa program sarjana dan magister, perwakilan lembaga peradilan, serta peneliti kebijakan publik.'],
                    ['type' => 'paragraph', 'text' => 'Dalam sambutan pembukaannya, Ketua STH Lexora, Prof. Dr. Haryanto, S.H., LL.M., menegaskan bahwa perkembangan teknologi informasi dan kecerdasan buatan tidak boleh menggeser prinsip dasar negara hukum. Menurutnya, hukum harus tetap berpihak pada martabat manusia dan menjamin kepastian hukum yang berkeadilan bagi seluruh lapisan warga negara.'],
                    ['type' => 'heading', 'text' => 'Tantangan Regulasi di Tengah Transformasi Digital'],
                    ['type' => 'paragraph', 'text' => 'Sesi pleno pertama menghadirkan Guru Besar Hukum Tata Negara, Prof. Dr. Ratna Sari Dewi, S.H., M.H., bersama Hakim Agung Dr. Bagus Santoso, S.H., M.Hum. Kedua narasumber membedah berbagai persoalan yuridis aktual, mulai dari perlindungan data pribadi warga negara, pembuktian elektronik dalam hukum acara perdata dan pidana, hingga akuntabilitas algoritma dalam pengambilan keputusan administrasi pemerintahan.'],
                    ['type' => 'paragraph', 'text' => 'Para pembicara menyoroti pentingnya pembaruan hukum acara yang responsif terhadap bukti digital tanpa mengorbankan asas praduga tak bersalah. Kesenjangan antara kecepatan inovasi teknologi dan kesiapan perangkat regulasi menuntut keterlibatan aktif perguruan tinggi hukum sebagai pusat kajian kritis dan perumus naskah akademik yang objektif.'],
                    ['type' => 'quote', 'text' => 'Pendidikan hukum tidak sekadar menyiapkan ahli yang fasih membaca teknologi dan pasal, tetapi membentuk penjaga keadilan yang memastikan setiap pembaruan hukum tetap berakar pada nurani dan kemanusiaan.', 'attribution' => 'Prof. Dr. Haryanto, S.H., LL.M., Ketua STH Lexora'],
                    ['type' => 'heading', 'text' => 'Peran Perguruan Tinggi Hukum dalam Menjaga Keadilan Substantif'],
                    ['type' => 'paragraph', 'text' => 'Pada sesi diskusi panel kedua, mahasiswa program magister dan anggota Lembaga Bantuan Hukum (LBH) STH Lexora turut memaparkan temuan lapangan mengenai kerentanan masyarakat berpenghasilan rendah terhadap sengketa transaksi daring dan pinjaman ilegal. Diskusi ini mempertegas bahwa kajian akademik di ruang kuliah harus senantiasa terhubung dengan kebutuhan advokasi publik yang nyata.'],
                    ['type' => 'paragraph', 'text' => 'Sebagai tindak lanjut seminar, Pusat Kajian Hukum dan Teknologi STH Lexora akan menerbitkan bunga rampai makalah terpilih pada Jurnal Hukum Lexora edisi kuartal pertama tahun 2027 serta menyerahkan ringkasan kebijakan resmi kepada komisi terkait di Dewan Perwakilan Rakyat dan Mahkamah Agung Republik Indonesia.'],
                ],
            ],
            [
                'slug' => 'penyuluhan-hukum-perlindungan-pekerja-migran',
                'category' => 'Pengabdian',
                'title' => 'Penyuluhan Hukum Perlindungan Pekerja Migran di Jakarta Utara',
                'excerpt' => 'Lembaga Bantuan Hukum STH Lexora memberikan edukasi kontrak kerja dan hak advokasi kepada ratusan calon pekerja.',
                'lead' => 'Lembaga Bantuan Hukum STH Lexora memberikan edukasi kontrak kerja dan hak advokasi kepada ratusan calon pekerja migran di Jakarta Utara.',
                'date' => '12 November 2026',
                'date_short' => '12 Nov 2026',
                'date_iso' => '2026-11-12',
                'author' => 'Lembaga Bantuan Hukum STH Lexora',
                'image' => 'images/penyuluhan-hukum.png',
                'image_alt' => 'Penyuluhan hukum masyarakat oleh tim LBH STH Lexora',
                'caption' => 'Tim LBH STH Lexora memberikan penyuluhan hukum kepada warga di Jakarta Utara.',
                'featured' => false,
                'body' => [
                    ['type' => 'paragraph', 'text' => 'Lembaga Bantuan Hukum (LBH) STH Lexora melaksanakan penyuluhan hukum bertema "Perlindungan Hak Pekerja Migran Indonesia" di Kecamatan Penjaringan, Jakarta Utara, pada 12 November 2026. Kegiatan ini dihadiri oleh lebih dari seratus calon pekerja migran dan keluarga mereka.'],
                    ['type' => 'paragraph', 'text' => 'Materi penyuluhan mencakup cara membaca kontrak kerja, pengenalan klausul yang berpotensi merugikan, prosedur penempatan resmi, serta saluran pengaduan apabila terjadi pelanggaran hak di negara tujuan.'],
                    ['type' => 'heading', 'text' => 'Pendampingan Lanjutan'],
                    ['type' => 'paragraph', 'text' => 'Selain penyuluhan, tim LBH membuka sesi konsultasi individual bagi warga yang menghadapi permasalahan kontrak kerja. Sejumlah kasus yang memenuhi kriteria akan ditindaklanjuti melalui skema pendampingan hukum pro bono bersama dosen pembimbing dan mahasiswa klinik hukum.'],
                    ['type' => 'paragraph', 'text' => 'Kegiatan ini merupakan bagian dari program pengabdian masyarakat berkelanjutan STH Lexora yang menyasar kelompok rentan di wilayah perkotaan.'],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function announcements(): array
    {
        return [
            [
                'slug' => 'pembukaan-seleksi-jalur-prestasi-akademik-2027-2028',
                'category' => 'Penerimaan Mahasiswa Baru',
                'title' => 'Pembukaan Seleksi Jalur Prestasi Akademik S1 Ilmu Hukum TA 2027/2028',
                'excerpt' => 'Pendaftaran dibuka secara daring hingga 15 Februari 2027 bagi lulusan SMA/MA berprestasi.',
                'day' => '28',
                'month_year' => 'Desember 2026',
                'date' => '28 Desember 2026',
                'date_iso' => '2026-12-28',
                'is_new' => true,
                'image' => 'images/simposium-internasional.png',
                'image_alt' => 'Kegiatan akademik di Auditorium STH Lexora',
                'body' => [
                    ['type' => 'paragraph', 'text' => 'Sekretariat Akademik STH Lexora membuka pendaftaran Seleksi Jalur Prestasi Akademik untuk Program Studi Ilmu Hukum (S1) tahun akademik 2027/2028. Pendaftaran dibuka secara daring mulai 28 Desember 2026 hingga 15 Februari 2027.'],
                    ['type' => 'heading', 'text' => 'Persyaratan Umum'],
                    ['type' => 'paragraph', 'text' => 'Pendaftar merupakan lulusan SMA/MA jurusan IPA atau IPS dengan nilai rata-rata rapor semester 1–5 minimal 85,00. Pelamar wajib mengunggah rapor yang dilegalisir, sertifikat prestasi akademik atau nonakademik tingkat provinsi/nasional, serta surat keterangan sehat.'],
                    ['type' => 'heading', 'text' => 'Tahapan Seleksi'],
                    ['type' => 'paragraph', 'text' => 'Seleksi terdiri atas penilaian prestasi akademik, tes potensi akademik daring, dan wawancara. Pengumuman hasil seleksi dijadwalkan pada 1 Maret 2027 melalui laman resmi STH Lexora.'],
                    ['type' => 'heading', 'text' => 'Informasi Lebih Lanjut'],
                    ['type' => 'paragraph', 'text' => 'Calon pendaftar dapat menghubungi Sekretariat Akademik di (021) 720-4810 atau surel humas@sthlexora.ac.id pada hari kerja pukul 08.00–16.00 WIB.'],
                ],
            ],
            [
                'slug' => 'jadwal-ujian-akhir-semester-ganjil-dan-tata-tertib',
                'category' => 'Akademik',
                'title' => 'Jadwal Ujian Akhir Semester Ganjil dan Tata Tertib Ruang Ujian',
                'excerpt' => 'Seluruh mahasiswa wajib mengunduh kartu peserta ujian melalui portal akademik paling lambat 3 Januari 2027.',
                'day' => '19',
                'month_year' => 'Desember 2026',
                'date' => '19 Desember 2026',
                'date_iso' => '2026-12-19',
                'is_new' => false,
                'image' => 'images/ruang-kuliah.png',
                'image_alt' => 'Ruang kuliah STH Lexora',
                'body' => [
                    ['type' => 'paragraph', 'text' => 'Ujian Akhir Semester (UAS) Ganjil tahun akademik 2026/2027 akan dilaksanakan pada 11–23 Januari 2027. Jadwal lengkap per mata kuliah telah tersedia di portal akademik dan papan pengumuman setiap program studi.'],
                    ['type' => 'heading', 'text' => 'Kartu Peserta Ujian'],
                    ['type' => 'paragraph', 'text' => 'Seluruh mahasiswa wajib mengunduh kartu peserta ujian melalui portal akademik paling lambat 3 Januari 2027. Mahasiswa yang belum melunasi kewajiban administrasi tidak akan memperoleh kartu peserta ujian.'],
                    ['type' => 'heading', 'text' => 'Tata Tertib Ruang Ujian'],
                    ['type' => 'paragraph', 'text' => 'Peserta wajib hadir lima belas menit sebelum ujian dimulai dengan mengenakan pakaian sopan dan almamater. Tas, telepon seluler, dan catatan dalam bentuk apa pun harus dititipkan di luar ruang ujian. Kecurangan akademik dikenai sanksi sesuai Peraturan Akademik STH Lexora.'],
                ],
            ],
            [
                'slug' => 'panggilan-naskah-jurnal-hukum-lexora-volume-14',
                'category' => 'Publikasi Ilmiah',
                'title' => 'Panggilan Naskah Jurnal Hukum Lexora Volume 14 Nomor 1 Tahun 2027',
                'excerpt' => 'Redaksi menerima artikel hasil penelitian hukum tata negara, pidana, dan hukum ekonomi digital.',
                'day' => '14',
                'month_year' => 'Desember 2026',
                'date' => '14 Desember 2026',
                'date_iso' => '2026-12-14',
                'is_new' => false,
                'image' => 'images/perpustakaan-hukum.png',
                'image_alt' => 'Koleksi literatur di Perpustakaan Hukum STH Lexora',
                'body' => [
                    ['type' => 'paragraph', 'text' => 'Redaksi Jurnal Hukum Lexora membuka panggilan naskah (call for papers) untuk Volume 14 Nomor 1 Tahun 2027. Naskah yang diterima merupakan artikel hasil penelitian orisinal atau kajian konseptual di bidang hukum.'],
                    ['type' => 'heading', 'text' => 'Fokus Edisi'],
                    ['type' => 'paragraph', 'text' => 'Edisi ini memprioritaskan tema hukum tata negara, hukum pidana, hukum ekonomi digital, serta perlindungan hak konstitusional di era transformasi teknologi. Topik lain yang relevan tetap dipertimbangkan selama memiliki kontribusi keilmuan yang jelas.'],
                    ['type' => 'heading', 'text' => 'Ketentuan Naskah'],
                    ['type' => 'paragraph', 'text' => 'Naskah ditulis dalam bahasa Indonesia atau Inggris sepanjang 6.000–9.000 kata, disertai abstrak dan kata kunci, serta mengikuti pedoman gaya selingkung jurnal. Batas akhir pengiriman naskah adalah 28 Februari 2027 melalui surel redaksi jurnal@sthlexora.ac.id.'],
                ],
            ],
            [
                'slug' => 'pengumuman-penerima-beasiswa-riset-hukum-yayasan-dharma-keadilan',
                'category' => 'Beasiswa',
                'title' => 'Pengumuman Penerima Beasiswa Riset Hukum Yayasan Dharma Keadilan',
                'excerpt' => 'Daftar 25 mahasiswa program sarjana dan magister penerima hibah penelitian tugas akhir tahun anggaran 2027.',
                'day' => '05',
                'month_year' => 'Desember 2026',
                'date' => '05 Desember 2026',
                'date_iso' => '2026-12-05',
                'is_new' => false,
                'image' => 'images/penelitian-konstitusi.png',
                'image_alt' => 'Mahasiswa melakukan penelitian hukum di perpustakaan',
                'body' => [
                    ['type' => 'paragraph', 'text' => 'Berdasarkan hasil seleksi berkas dan presentasi proposal, Yayasan Dharma Keadilan bersama STH Lexora menetapkan 25 mahasiswa sebagai penerima Beasiswa Riset Hukum tahun anggaran 2027.'],
                    ['type' => 'heading', 'text' => 'Rincian Penerima'],
                    ['type' => 'paragraph', 'text' => 'Penerima terdiri atas 18 mahasiswa Program Studi Ilmu Hukum dan 7 mahasiswa Program Studi Magister Hukum. Daftar nama lengkap dapat diakses melalui portal akademik dan papan pengumuman Sekretariat Akademik.'],
                    ['type' => 'heading', 'text' => 'Kewajiban Penerima'],
                    ['type' => 'paragraph', 'text' => 'Penerima beasiswa wajib mengikuti program bimbingan riset, menyerahkan laporan kemajuan setiap bulan, serta mempublikasikan hasil penelitian pada Jurnal Hukum Lexora atau forum ilmiah yang direkomendasikan pembimbing.'],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findNews(string $slug): ?array
    {
        foreach (self::news() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function findAnnouncement(string $slug): ?array
    {
        foreach (self::announcements() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Berita selain berita utama, untuk daftar berita.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function archive(): array
    {
        return array_values(array_filter(self::news(), fn (array $item): bool => empty($item['featured'])));
    }

    /**
     * @return array<string, mixed>
     */
    public static function featured(): array
    {
        foreach (self::news() as $item) {
            if (! empty($item['featured'])) {
                return $item;
            }
        }

        return self::news()[0];
    }

    /**
     * Berita terbaru untuk sidebar dan berita terkait.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function latest(int $limit = 4, ?string $exceptSlug = null): array
    {
        $items = array_values(array_filter(
            self::news(),
            fn (array $item): bool => $exceptSlug === null || $item['slug'] !== $exceptSlug
        ));

        return array_slice($items, 0, $limit);
    }
}
