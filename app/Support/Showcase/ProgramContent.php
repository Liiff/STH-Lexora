<?php

namespace App\Support\Showcase;

/**
 * Konten dummy program studi (tahap frontend).
 */
class ProgramContent
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function programs(): array
    {
        return [
            [
                'slug' => 'ilmu-hukum',
                'eyebrow' => 'Program Sarjana',
                'degree' => 'Sarjana (S.H.)',
                'name' => 'Ilmu Hukum',
                'degree_full' => 'Sarjana Hukum (S.H.)',
                'description' => 'Program pendidikan yang mempelajari berbagai aspek hukum, sistem peradilan, peraturan perundang-undangan, dan penerapan hukum dalam masyarakat.',
                'hero_description' => 'Program Studi Ilmu Hukum membekali mahasiswa dengan pemahaman mendalam mengenai prinsip hukum, sistem peradilan, peraturan perundang-undangan, serta penerapannya dalam kehidupan masyarakat.',
                'image' => 'images/moot-court.png',
                'image_alt' => 'Praktik peradilan semu mahasiswa Program Studi Ilmu Hukum STH Lexora',
                'overview_title' => 'Tentang Program Studi',
                'about' => [
                    'Program Studi Ilmu Hukum di STH Lexora diselenggarakan untuk membentuk sarjana hukum yang memiliki landasan keilmuan yang kokoh, kepekaan terhadap dinamika sosial, dan komitmen kuat terhadap nilai-nilai keadilan. Kurikulum dirancang secara terpadu agar mahasiswa memahami asas hukum fundamental sekaligus mampu mengaitkannya dengan perkembangan hukum nasional maupun global.',
                    'Selama masa studi, mahasiswa memperoleh penguasaan komprehensif atas hukum positif Indonesia, metode penemuan hukum, penyusunan kontrak dan naskah legislasi, serta praktik penyelesaian sengketa melalui peradilan semu dan klinik bantuan hukum. Pendekatan ini memastikan pemahaman teoretis berjalan selaras dengan keterampilan praktis.',
                    'Lebih dari sekadar penguasaan pasal perundang-undangan, STH Lexora menempatkan penalaran hukum (legal reasoning), daya pikir kritis, dan etika profesi sebagai inti pendidikan. Mahasiswa dibimbing untuk menimbang setiap persoalan hukum secara objektif, berargumentasi secara terstruktur, dan menjunjung tinggi integritas moral dalam setiap peran profesionalnya kelak.',
                ],
                'facts' => [
                    ['label' => 'Jenjang', 'value' => 'Sarjana (S1)'],
                    ['label' => 'Masa Studi', 'value' => '8 Semester'],
                    ['label' => 'Gelar', 'value' => 'Sarjana Hukum (S.H.)'],
                    ['label' => 'Akreditasi', 'value' => 'Unggul'],
                ],
                'fields_title' => 'Bidang Pembelajaran',
                'fields_intro' => 'Cakupan keilmuan utama yang dipelajari mahasiswa selama menempuh pendidikan Sarjana Hukum di STH Lexora.',
                'fields' => [
                    ['icon' => 'gavel', 'title' => 'Hukum Pidana', 'description' => 'Mengkaji asas-asas pertanggungjawaban pidana, tindak pidana umum dan khusus, serta sistem peradilan pidana yang berkeadilan.'],
                    ['icon' => 'handshake', 'title' => 'Hukum Perdata', 'description' => 'Mempelajari hukum orang dan keluarga, hukum benda, perikatan, perjanjian, serta mekanisme penyelesaian sengketa keperdataan.'],
                    ['icon' => 'account_balance', 'title' => 'Hukum Tata Negara', 'description' => 'Menelaah konstitusi, pembagian kekuasaan lembaga negara, hak asasi manusia, serta dinamika demokrasi dan peradilan konstitusi.'],
                    ['icon' => 'policy', 'title' => 'Hukum Administrasi Negara', 'description' => 'Membahas kewenangan pemerintahan, tata kelola birokrasi, keputusan tata usaha negara, dan perlindungan hukum bagi warga negara.'],
                    ['icon' => 'public', 'title' => 'Hukum Internasional', 'description' => 'Mengulas perjanjian internasional, hubungan antarnegara, organisasi internasional, serta prinsip hukum humaniter dan sengketa lintas batas.'],
                    ['icon' => 'business_center', 'title' => 'Hukum Bisnis', 'description' => 'Mencakup hukum perseroan, kontrak komersial, kepailitan, pasar modal, serta aspek regulasi perdagangan dan investasi.'],
                ],
                'competencies_title' => 'Kompetensi Lulusan',
                'competencies_intro' => 'Lulusan Program Studi Ilmu Hukum STH Lexora diharapkan mampu mengembangkan kapasitas keilmuan dan etika berikut.',
                'competencies' => [
                    ['title' => 'Kemampuan Analisis dan Penalaran Hukum', 'description' => 'Mampu mengidentifikasi isu hukum secara tepat, menafsirkan norma perundang-undangan, serta menyusun solusi hukum berbasis logika yuridis.'],
                    ['title' => 'Kemampuan Penelitian dan Penulisan Hukum', 'description' => 'Terampil melakukan penelusuran bahan hukum, menyusun opini hukum (legal memorandum), naskah akademik, serta karya ilmiah berstandar tinggi.'],
                    ['title' => 'Keterampilan Komunikasi dan Argumentasi', 'description' => 'Cakap menyampaikan argumentasi hukum secara lisan maupun tertulis dengan bahasa yang jernih, persuasif, dan berlandaskan fakta hukum.'],
                    ['title' => 'Pemahaman Etika dan Tanggung Jawab Profesional', 'description' => 'Menghayati kode etik profesi hukum, menjaga independensi dan kejujuran intelektual, serta berkomitmen pada keadilan sosial.'],
                ],
                'careers_title' => 'Prospek Karier',
                'careers_intro' => 'Bekal keilmuan dan keterampilan dari Program Studi Ilmu Hukum membuka peluang kontribusi di berbagai sektor profesi hukum maupun institusi publik dan swasta, antara lain:',
                'careers' => [
                    ['icon' => 'balance', 'label' => 'Praktisi hukum'],
                    ['icon' => 'corporate_fare', 'label' => 'Staf legal perusahaan'],
                    ['icon' => 'menu_book', 'label' => 'Peneliti atau akademisi hukum'],
                    ['icon' => 'description', 'label' => 'Konsultan kebijakan'],
                    ['icon' => 'account_balance', 'label' => 'Aparatur di lembaga pemerintahan'],
                ],
            ],
            [
                'slug' => 'magister-hukum',
                'eyebrow' => 'Program Magister',
                'degree' => 'Magister (M.H.)',
                'name' => 'Magister Hukum',
                'degree_full' => 'Magister Hukum (M.H.)',
                'description' => 'Program pendidikan lanjutan yang berfokus pada analisis hukum tingkat lanjut, penelitian, kebijakan hukum, dan pengembangan profesional.',
                'hero_description' => 'Program Studi Magister Hukum memperdalam kemampuan analisis, penelitian, dan perumusan kebijakan hukum bagi lulusan sarjana hukum yang ingin berkembang sebagai akademisi, praktisi senior, maupun pemimpin di sektor publik dan swasta.',
                'image' => 'images/simposium-internasional.png',
                'image_alt' => 'Diskusi akademik dan simposium Program Studi Magister Hukum STH Lexora',
                'overview_title' => 'Tentang Program Studi',
                'about' => [
                    'Program Studi Magister Hukum STH Lexora dirancang bagi lulusan sarjana hukum yang hendak mendalami keilmuan hukum pada tingkat lanjut. Kurikulum menekankan penguasaan teori hukum, metodologi penelitian, serta kemampuan merumuskan rekomendasi kebijakan berbasis bukti.',
                    'Mahasiswa menempuh perkuliahan seminar yang berorientasi pada diskusi kritis, penulisan artikel ilmiah yang layak terbit pada jurnal nasional terakreditasi, serta penyusunan tesis yang mengangkat persoalan hukum aktual. Dosen pembimbing berasal dari kalangan akademisi dan praktisi berpengalaman.',
                    'Lulusan dipersiapkan untuk mengambil peran kepemimpinan profesional, memperkuat integritas praktik hukum, dan memberikan kontribusi nyata terhadap pembaruan hukum nasional maupun regional.',
                ],
                'facts' => [
                    ['label' => 'Jenjang', 'value' => 'Magister (S2)'],
                    ['label' => 'Masa Studi', 'value' => '4 Semester'],
                    ['label' => 'Gelar', 'value' => 'Magister Hukum (M.H.)'],
                    ['label' => 'Akreditasi', 'value' => 'Unggul'],
                ],
                'fields_title' => 'Peminatan Studi',
                'fields_intro' => 'Konsentrasi keilmuan yang dapat dipilih mahasiswa Magister Hukum STH Lexora sesuai minat riset dan rencana karier.',
                'fields' => [
                    ['icon' => 'account_balance', 'title' => 'Hukum Tata Negara & Konstitusi', 'description' => 'Mendalami teori konstitusi, peradilan konstitusional, sistem ketatanegaraan, serta dinamika demokrasi dan hak asasi manusia.'],
                    ['icon' => 'gavel', 'title' => 'Hukum Pidana & Kriminologi', 'description' => 'Mengkaji kebijakan kriminal, pembaruan hukum pidana, kejahatan ekonomi, serta sistem peradilan pidana dari perspektif kritis.'],
                    ['icon' => 'business_center', 'title' => 'Hukum Bisnis & Ekonomi', 'description' => 'Menelaah regulasi perseroan, pasar modal, persaingan usaha, kepailitan, dan hukum ekonomi digital dalam konteks global.'],
                    ['icon' => 'public', 'title' => 'Hukum Internasional & HAM', 'description' => 'Memperdalam hukum internasional publik, hukum humaniter, mekanisme perlindungan HAM, serta penyelesaian sengketa lintas batas.'],
                    ['icon' => 'policy', 'title' => 'Hukum Administrasi & Kebijakan Publik', 'description' => 'Menganalisis tata kelola pemerintahan, perizinan, pelayanan publik, dan pengawasan administrasi negara yang berkeadilan.'],
                    ['icon' => 'menu_book', 'title' => 'Metodologi & Kajian Hukum Kritis', 'description' => 'Menguasai metode penelitian normatif dan empiris, serta pendekatan kritis terhadap perkembangan ilmu hukum kontemporer.'],
                ],
                'competencies_title' => 'Kompetensi Lulusan',
                'competencies_intro' => 'Lulusan Program Studi Magister Hukum STH Lexora diharapkan mampu mengembangkan kapasitas keilmuan dan etika berikut.',
                'competencies' => [
                    ['title' => 'Kemampuan Analisis Hukum Tingkat Lanjut', 'description' => 'Mampu menelaah persoalan hukum kompleks secara interdisipliner dan merumuskan argumen hukum yang mendalam serta teruji.'],
                    ['title' => 'Kemampuan Penelitian dan Publikasi Ilmiah', 'description' => 'Mampu merancang dan melaksanakan penelitian hukum, serta mempublikasikan hasilnya pada jurnal nasional terakreditasi.'],
                    ['title' => 'Perumusan Kebijakan Hukum', 'description' => 'Terampil menyusun naskah akademik, rancangan peraturan, dan rekomendasi kebijakan yang solutif dan dapat diterapkan.'],
                    ['title' => 'Kepemimpinan dan Etika Profesi', 'description' => 'Menunjukkan kepemimpinan yang berintegritas serta menghayati tanggung jawab etis profesi hukum di ruang publik.'],
                ],
                'careers_title' => 'Prospek Karier',
                'careers_intro' => 'Bekal keilmuan dan keterampilan dari Program Studi Magister Hukum membuka peluang karier lanjutan di berbagai sektor, antara lain:',
                'careers' => [
                    ['icon' => 'balance', 'label' => 'Advokat dan konsultan hukum senior'],
                    ['icon' => 'account_balance', 'label' => 'Hakim, jaksa, dan pejabat peradilan'],
                    ['icon' => 'menu_book', 'label' => 'Akademisi dan peneliti hukum'],
                    ['icon' => 'description', 'label' => 'Perumus kebijakan dan regulator'],
                    ['icon' => 'corporate_fare', 'label' => 'Pemimpin kepatuhan hukum korporasi'],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function indexCards(): array
    {
        return array_map(fn (array $program): array => [
            'slug' => $program['slug'],
            'degree' => $program['degree'],
            'name' => $program['name'],
            'description' => $program['description'],
            'image' => $program['image'],
            'image_alt' => $program['image_alt'],
        ], self::programs());
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        foreach (self::programs() as $program) {
            if ($program['slug'] === $slug) {
                return $program;
            }
        }

        return null;
    }
}
