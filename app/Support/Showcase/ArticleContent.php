<?php

namespace App\Support\Showcase;

/**
 * Konten dummy artikel hukum (tahap frontend).
 *
 * Setiap artikel memiliki bagian (sections) berisi paragraf, subjudul,
 * dan kutipan opsional yang dirender oleh halaman detail artikel.
 */
class ArticleContent
{
    /**
     * @return array<int, string>
     */
    public static function categories(): array
    {
        return [
            'Semua Kategori',
            'Hukum Pidana',
            'Hukum Perdata',
            'Hukum Tata Negara',
            'Hukum Bisnis',
            'Hukum Internasional',
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function articles(): array
    {
        return [
            [
                'slug' => 'memahami-prinsip-negara-hukum-dalam-sistem-ketatanegaraan-indonesia',
                'category' => 'Hukum Tata Negara',
                'title' => 'Memahami Prinsip Negara Hukum dalam Sistem Ketatanegaraan Indonesia',
                'excerpt' => 'Telaah mendalam mengenai supremasi konstitusi, pembagian kekuasaan, serta mekanisme pengawasan yudisial sebagai pilar utama negara hukum demokratis di Indonesia.',
                'lead' => 'Prinsip negara hukum menjadi landasan fundamental dalam penyelenggaraan pemerintahan Indonesia agar setiap kekuasaan negara berjalan berdasarkan konstitusi dan menjamin keadilan bagi seluruh warga negara.',
                'date' => '20 Desember 2026',
                'date_iso' => '2026-12-20',
                'author' => 'Dr. Ahmad Pratama, S.H., M.H.',
                'author_role' => 'Dosen Hukum Tata Negara STH Lexora',
                'author_initials' => 'AP',
                'reading_time' => '8 menit membaca',
                'image' => 'images/penelitian-konstitusi.png',
                'image_alt' => 'Ilustrasi kajian ilmiah dan forum akademik mengenai sistem ketatanegaraan Indonesia di lingkungan STH Lexora',
                'featured' => true,
                'sections' => [
                    [
                        'heading' => 'Pendahuluan',
                        'paragraphs' => [
                            'Dalam kehidupan berbangsa dan bernegara, hukum memiliki peran sentral sebagai pedoman yang mengatur hubungan antara negara dan warga negara serta antarindividu di dalam masyarakat. Tanpa landasan hukum yang jelas dan mengikat, penyelenggaraan kekuasaan berpotensi berjalan secara sewenang-wenang dan mengabaikan hak-hak dasar rakyat.',
                            'Indonesia menegaskan jati dirinya sebagai negara hukum melalui ketentuan konstitusi, tepatnya dalam Pasal 1 ayat (3) Undang-Undang Dasar Negara Republik Indonesia Tahun 1945. Penegasan tersebut mengandung makna bahwa seluruh penyelenggaraan negara harus tunduk pada hukum yang berlaku, bukan pada kehendak penguasa semata.',
                        ],
                    ],
                    [
                        'heading' => 'Pengertian Negara Hukum',
                        'paragraphs' => [
                            'Secara konseptual, negara hukum merujuk pada suatu sistem kenegaraan di mana hukum menempati kedudukan tertinggi dalam mengatur tata kelola pemerintahan dan kehidupan bermasyarakat. Baik tradisi rechtsstaat di Eropa Kontinental maupun rule of law dalam tradisi Anglo-Saxon sama-sama menekankan pembatasan kekuasaan melalui norma hukum yang adil dan dapat dipertanggungjawabkan.',
                            'Dalam konteks Indonesia, konsep negara hukum tidak hanya bersifat formal-prosedural, melainkan juga berorientasi pada keadilan substantif yang bersumber pada nilai-nilai Pancasila. Artinya, peraturan perundang-undangan yang dibentuk harus mencerminkan kemanusiaan, persatuan, permusyawaratan, dan keadilan sosial bagi seluruh rakyat.',
                        ],
                    ],
                    [
                        'heading' => 'Prinsip-Prinsip Negara Hukum',
                        'paragraphs' => [
                            'Untuk mewujudkan negara hukum yang efektif, terdapat beberapa prinsip pokok yang saling menopang. Prinsip pertama adalah supremasi hukum, yaitu pengakuan bahwa hukum berada di atas segala kepentingan politik maupun kekuasaan administratif. Prinsip kedua adalah persamaan kedudukan di hadapan hukum, yang menjamin setiap warga negara memperoleh perlakuan yang setara tanpa diskriminasi.',
                            'Selain itu, negara hukum menuntut adanya asas legalitas dalam setiap tindakan pemerintahan, perlindungan terhadap hak asasi manusia, pembagian kekuasaan yang seimbang, serta peradilan yang bebas dan tidak memihak. Keberadaan peradilan yang independen menjadi penjamin utama bahwa setiap sengketa atau pelanggaran hak dapat diperiksa secara objektif.',
                        ],
                        'quote' => [
                            'text' => 'Hukum bukan sekadar seperangkat aturan, melainkan fondasi untuk menjamin keadilan dan melindungi hak setiap warga negara.',
                            'attribution' => 'Dr. Ahmad Pratama, S.H., M.H.',
                        ],
                    ],
                    [
                        'heading' => 'Penerapan dalam Sistem Ketatanegaraan Indonesia',
                        'paragraphs' => [
                            'Penerapan prinsip negara hukum dalam sistem ketatanegaraan Indonesia tercermin melalui mekanisme checks and balances antarlembaga negara, seperti kekuasaan eksekutif, legislatif, dan yudikatif. Perubahan UUD 1945 memperkuat struktur kelembagaan tersebut dengan menghadirkan lembaga peradilan konstitusi yang berwenang menguji undang-undang terhadap konstitusi.',
                            'Di tingkat pemerintahan, prinsip negara hukum juga diwujudkan melalui asas-asas umum pemerintahan yang baik, keterbukaan informasi publik, serta tersedianya mekanisme peradilan tata usaha negara bagi warga yang merasa dirugikan oleh keputusan pejabat administrasi.',
                        ],
                    ],
                    [
                        'heading' => 'Tantangan dan Perkembangan',
                        'paragraphs' => [
                            'Meskipun kerangka konstitusional telah tertata dengan jelas, implementasi prinsip negara hukum di Indonesia masih menghadapi berbagai tantangan. Disharmoni peraturan perundang-undangan, akses keadilan yang belum merata di seluruh wilayah, serta pesatnya perkembangan teknologi digital menuntut pembaruan regulasi dan penguatan integritas aparatur penegak hukum.',
                            'Di sisi lain, meningkatnya kesadaran hukum masyarakat serta keterlibatan perguruan tinggi dalam edukasi dan penelitian hukum menjadi modal penting untuk terus memperbaiki kualitas penegakan hukum yang transparan dan akuntabel.',
                        ],
                    ],
                    [
                        'heading' => 'Kesimpulan',
                        'paragraphs' => [
                            'Prinsip negara hukum merupakan pilar utama yang menjaga keseimbangan antara kewenangan negara dan kebebasan warga negara dalam sistem ketatanegaraan Indonesia. Pemahaman yang mendalam mengenai konsep, prinsip, serta penerapannya diharapkan dapat menumbuhkan budaya sadar hukum di tengah masyarakat dan memperkuat komitmen bersama terhadap keadilan.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'perlindungan-hukum-bagi-konsumen-di-era-digital',
                'category' => 'Hukum Perdata',
                'title' => 'Perlindungan Hukum bagi Konsumen di Era Digital',
                'excerpt' => 'Analisis hak dan kewajiban konsumen dalam transaksi niaga elektronik serta mekanisme tanggung gugat penyelenggara sistem elektronik.',
                'lead' => 'Pesatnya transaksi niaga elektronik membawa konsekuensi hukum yang kompleks. Artikel ini mengulas hak dan kewajiban konsumen serta mekanisme tanggung gugat penyelenggara sistem elektronik dalam kerangka hukum perlindungan konsumen Indonesia.',
                'date' => '16 Desember 2026',
                'date_iso' => '2026-12-16',
                'author' => 'Dr. Ratna Wijaya, S.H., M.H.',
                'author_role' => 'Dosen Hukum Perdata STH Lexora',
                'author_initials' => 'RW',
                'reading_time' => '6 menit membaca',
                'image' => 'images/seminar-konsumen.png',
                'image_alt' => 'Seminar perlindungan konsumen di era transaksi digital',
                'featured' => false,
                'sections' => [
                    [
                        'heading' => 'Pendahuluan',
                        'paragraphs' => [
                            'Perdagangan elektronik telah mengubah cara masyarakat memperoleh barang dan jasa. Kemudahan bertransaksi melalui aplikasi dan laman niaga elektronik membawa manfaat ekonomi yang besar, namun sekaligus melahirkan persoalan hukum baru, seperti ketidaksesuaian barang, penipuan daring, dan penyalahgunaan data pribadi konsumen.',
                            'Undang-Undang Nomor 8 Tahun 1999 tentang Perlindungan Konsumen menegaskan bahwa konsumen berhak memperoleh informasi yang benar, jelas, dan jujur mengenai kondisi barang dan jasa. Prinsip ini menjadi titik tolak penting dalam memahami tanggung jawab pelaku usaha di ranah digital.',
                        ],
                    ],
                    [
                        'heading' => 'Hak dan Kewajiban Konsumen dalam Transaksi Elektronik',
                        'paragraphs' => [
                            'Setiap transaksi elektronik pada dasarnya merupakan perikatan yang lahir dari kesepakatan para pihak. Konsumen berhak mendapatkan informasi mengenai identitas pelaku usaha, spesifikasi produk, harga, serta mekanisme pengembalian barang apabila produk tidak sesuai dengan perjanjian.',
                            'Di sisi lain, konsumen juga dibebani kewajiban untuk beritikad baik dan mencermati syarat dan ketentuan sebelum melakukan pembelian. Keberadaan klausula baku yang mengalihkan seluruh tanggung jawab pelaku usaha patut dicermati karena dapat dinyatakan batal demi hukum sesuai ketentuan peraturan perundang-undangan.',
                        ],
                    ],
                    [
                        'heading' => 'Tanggung Gugat Penyelenggara Sistem Elektronik',
                        'paragraphs' => [
                            'Penyelenggara sistem elektronik memiliki kewajiban untuk menyediakan sistem yang andal, aman, dan bertanggung jawab. Ketentuan mengenai transaksi elektronik menempatkan penyelenggara sebagai pihak yang turut bertanggung jawab apabila terjadi kerugian konsumen akibat kelalaian sistem atau pelanggaran pengelolaan data pribadi.',
                            'Dengan berlakunya Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi, pengendali data dituntut untuk memperoleh dasar pemrosesan yang sah, membatasi tujuan penggunaan data, serta memberitahukan kebocoran data kepada subjek data dan otoritas dalam tenggat waktu yang ditentukan.',
                        ],
                    ],
                    [
                        'heading' => 'Kesimpulan',
                        'paragraphs' => [
                            'Perlindungan konsumen di era digital menuntut sinergi antara penegakan regulasi, kehati-hatian pelaku usaha, dan literasi konsumen. Edukasi hukum yang berkelanjutan menjadi kunci agar masyarakat mampu mengenali haknya sekaligus menggunakan saluran pengaduan yang tersedia secara tepat.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'asas-praduga-tidak-bersalah-dalam-proses-peradilan-pidana',
                'category' => 'Hukum Pidana',
                'title' => 'Asas Praduga Tidak Bersalah dalam Proses Peradilan Pidana',
                'excerpt' => 'Meninjau penerapan asas praduga tidak bersalah sejak tahap penyidikan hingga putusan berkekuatan hukum tetap demi menjamin peradilan yang adil.',
                'lead' => 'Asas praduga tidak bersalah merupakan salah satu pilar peradilan pidana yang adil. Artikel ini meninjau penerapannya sejak tahap penyidikan hingga putusan berkekuatan hukum tetap, termasuk berbagai tantangan yang muncul dalam praktik.',
                'date' => '12 Desember 2026',
                'date_iso' => '2026-12-12',
                'author' => 'Dr. Hendra Kusuma, S.H., M.Hum.',
                'author_role' => 'Dosen Hukum Pidana STH Lexora',
                'author_initials' => 'HK',
                'reading_time' => '7 menit membaca',
                'image' => 'images/moot-court.png',
                'image_alt' => 'Ruang praktik peradilan pidana STH Lexora',
                'featured' => false,
                'sections' => [
                    [
                        'heading' => 'Pendahuluan',
                        'paragraphs' => [
                            'Asas praduga tidak bersalah (presumption of innocence) menegaskan bahwa setiap orang yang disangka, ditangkap, ditahan, dituntut, atau dihadapkan di muka sidang pengadilan wajib dianggap tidak bersalah sampai adanya putusan pengadilan yang menyatakan kesalahannya dan memperoleh kekuatan hukum tetap.',
                            'Asas ini tidak hanya bersifat retoris, melainkan memiliki konsekuensi hukum yang konkret, terutama dalam pembatasan penggunaan upaya paksa dan pembebanan beban pembuktian kepada penuntut umum.',
                        ],
                    ],
                    [
                        'heading' => 'Penerapan pada Tahap Penyidikan dan Penuntutan',
                        'paragraphs' => [
                            'Pada tahap penyidikan, asas praduga tidak bersalah menuntut penyidik untuk bertindak objektif serta menghormati hak tersangka, seperti hak untuk didampingi penasihat hukum dan hak untuk diberitahukan tentang sangkaan. Penahanan hanya dapat dilakukan apabila memenuhi syarat formil dan materiil yang ditentukan undang-undang.',
                            'Dalam proses penuntutan dan persidangan, beban pembuktian berada sepenuhnya pada penuntut umum. Terdakwa tidak wajib membuktikan ketidakbersalahannya, dan keraguan yang berkaitan dengan unsur delik harus dipahami sebagai keadaan yang menguntungkan terdakwa.',
                        ],
                    ],
                    [
                        'heading' => 'Tantangan dalam Praktik',
                        'paragraphs' => [
                            'Meskipun telah diatur secara tegas, penerapan asas ini masih menghadapi tantangan, antara lain tekanan opini publik melalui pemberitaan yang menghakimi sebelum putusan pengadilan, serta praktik penahanan yang tidak proporsional terhadap ancaman pidana.',
                            'Oleh karena itu, penguatan integritas aparat penegak hukum, pengawasan berjenjang, serta edukasi publik mengenai proses peradilan menjadi kebutuhan yang tidak terpisahkan dari upaya menjaga asas praduga tidak bersalah.',
                        ],
                    ],
                    [
                        'heading' => 'Kesimpulan',
                        'paragraphs' => [
                            'Asas praduga tidak bersalah adalah jaminan bahwa negara tidak dapat menjatuhkan hukuman tanpa pembuktian yang sah menurut hukum. Penghormatan terhadap asas ini merupakan ukuran utama kualitas peradilan pidana yang berkeadilan dan beradab.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'peran-konstitusi-dalam-menjamin-hak-warga-negara',
                'category' => 'Hukum Tata Negara',
                'title' => 'Peran Konstitusi dalam Menjamin Hak Warga Negara',
                'excerpt' => 'Pembahasan mengenai jaminan hak konstitusional dalam Undang-Undang Dasar serta instrumen perlindungan warga negara dari penyalahgunaan wewenang.',
                'lead' => 'Konstitusi berfungsi sebagai pelindung utama hak warga negara dari penyalahgunaan wewenang. Melalui jaminan hak asasi manusia dan mekanisme peradilan konstitusi, UUD NRI 1945 menempatkan martabat manusia sebagai pusat penyelenggaraan negara.',
                'date' => '08 Desember 2026',
                'date_iso' => '2026-12-08',
                'author' => 'Siti Rahmawati, S.H., LL.M.',
                'author_role' => 'Dosen Hukum Tata Negara STH Lexora',
                'author_initials' => 'SR',
                'reading_time' => '6 menit membaca',
                'image' => 'images/perpustakaan-hukum.png',
                'image_alt' => 'Koleksi buku hukum konstitusi di Perpustakaan STH Lexora',
                'featured' => false,
                'sections' => [
                    [
                        'heading' => 'Pendahuluan',
                        'paragraphs' => [
                            'Konstitusi merupakan hukum dasar yang menjadi sumber legitimasi seluruh penyelenggaraan kekuasaan negara. Lebih dari itu, konstitusi juga berperan sebagai instrumen perlindungan hak warga negara dari tindakan negara yang melampaui batas kewenangannya.',
                            'Perubahan kedua UUD NRI 1945 menempatkan Bab XA tentang Hak Asasi Manusia secara tegas dalam konstitusi. Ketentuan Pasal 28A hingga Pasal 28J menjamin hak hidup, hak mengembangkan diri, hak atas keadilan, serta hak atas perlindungan dari perlakuan diskriminatif.',
                        ],
                    ],
                    [
                        'heading' => 'Mekanisme Perlindungan Hak Konstitusional',
                        'paragraphs' => [
                            'Perlindungan hak konstitusional dijalankan melalui beberapa mekanisme kelembagaan. Mahkamah Konstitusi berwenang menguji undang-undang terhadap UUD dan menerima permohonan pengujian atas pengabaian hak konstitusional oleh undang-undang, sedangkan Mahkamah Agung memeriksa peraturan di bawah undang-undang.',
                            'Selain jalur peradilan, lembaga negara lainnya seperti Dewan Perwakilan Rakyat dan Komisi Nasional Hak Asasi Manusia turut memainkan peran dalam advokasi, legislasi, dan pengawasan kebijakan agar selaras dengan jaminan konstitusional.',
                        ],
                    ],
                    [
                        'heading' => 'Tantangan Penegakan Hak Konstitusional',
                        'paragraphs' => [
                            'Persoalan akses keadilan masih menjadi tantangan, terutama bagi warga di daerah terpencil dan kelompok rentan. Keterbatasan pemahaman hukum dan biaya berperkara membuat sebagian warga tidak mampu menjangkau mekanisme perlindungan yang tersedia.',
                            'Oleh sebab itu, penguatan bantuan hukum, penyuluhan konstitusi, serta pemanfaatan teknologi untuk layanan peradilan menjadi agenda yang perlu terus didorong oleh institusi pendidikan hukum dan organisasi masyarakat sipil.',
                        ],
                    ],
                    [
                        'heading' => 'Kesimpulan',
                        'paragraphs' => [
                            'Konstitusi yang menjamin hak warga negara hanya bermakna apabila jaminan tersebut dapat ditegakkan melalui mekanisme yang mudah diakses dan berintegritas. Penghormatan terhadap hak konstitusional merupakan tolok ukur keberhasilan negara hukum.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'pentingnya-kepastian-hukum-dalam-kegiatan-bisnis',
                'category' => 'Hukum Bisnis',
                'title' => 'Pentingnya Kepastian Hukum dalam Kegiatan Bisnis',
                'excerpt' => 'Mengulas bagaimana kejelasan regulasi, tata kelola perusahaan, dan penegakan kontrak menciptakan iklim usaha yang sehat serta berkeadilan.',
                'lead' => 'Kegiatan usaha tidak dapat tumbuh sehat tanpa kepastian hukum. Regulasi yang jelas, penegakan kontrak yang konsisten, dan tata kelola perusahaan yang baik menjadi fondasi iklim berusaha yang adil bagi seluruh pelaku usaha.',
                'date' => '03 Desember 2026',
                'date_iso' => '2026-12-03',
                'author' => 'Budi Santoso, S.H., M.Kn.',
                'author_role' => 'Dosen Hukum Bisnis STH Lexora',
                'author_initials' => 'BS',
                'reading_time' => '5 menit membaca',
                'image' => 'images/kuliah-umum.png',
                'image_alt' => 'Kuliah umum mengenai kepastian hukum dalam kegiatan bisnis',
                'featured' => false,
                'sections' => [
                    [
                        'heading' => 'Pendahuluan',
                        'paragraphs' => [
                            'Kepastian hukum merupakan salah satu kebutuhan dasar pelaku usaha. Ketika aturan berubah secara tidak terduga atau ditafsirkan secara berbeda-beda, risiko usaha meningkat dan iklim investasi menjadi kurang menarik. Sebaliknya, regulasi yang jelas dan penegakan yang konsisten memberikan ruang bagi pelaku usaha untuk merencanakan kegiatan secara bertanggung jawab.',
                            'Dalam kerangka hukum bisnis Indonesia, kepastian hukum tercermin melalui pengaturan perseroan terbatas, perizinan berusaha, kepailitan, serta penegakan kontrak yang berkeadilan.',
                        ],
                    ],
                    [
                        'heading' => 'Pilar Kepastian Hukum dalam Iklim Usaha',
                        'paragraphs' => [
                            'Pilar pertama adalah kejelasan peraturan dan proses perizinan yang transparan. Harmonisasi peraturan pusat dan daerah sangat penting untuk mencegah tumpang tindih kewenangan yang membebani pelaku usaha, terutama usaha mikro, kecil, dan menengah.',
                            'Pilar kedua adalah penegakan kontrak. Kebebasan berkontrak yang dijamin Kitab Undang-Undang Hukum Perdata harus disertai itikad baik dan mekanisme penyelesaian sengketa yang efisien, baik melalui pengadilan niaga maupun arbitrase.',
                        ],
                    ],
                    [
                        'heading' => 'Tata Kelola Perusahaan yang Baik',
                        'paragraphs' => [
                            'Tata kelola perusahaan yang baik (good corporate governance) menuntut transparansi, akuntabilitas, tanggung jawab, independensi, dan kewajaran. Penerapan prinsip-prinsip ini melindungi kepentingan pemegang saham minoritas, kreditor, pekerja, serta masyarakat luas.',
                            'Perusahaan yang menjunjung tinggi kepatuhan hukum akan lebih dipercaya oleh mitra usaha dan investor. Budaya kepatuhan ini perlu dibangun sejak dini, termasuk melalui pemahaman atas risiko hukum dalam setiap keputusan bisnis.',
                        ],
                    ],
                    [
                        'heading' => 'Kesimpulan',
                        'paragraphs' => [
                            'Kepastian hukum bukan penghambat kegiatan usaha, melainkan prasyarat bagi pertumbuhan yang sehat dan berkelanjutan. Sinergi antara regulator, pelaku usaha, dan penegak hukum diperlukan untuk memastikan hukum bekerja sebagai pelindung sekaligus pemandu dunia usaha.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'perkembangan-hukum-internasional-dalam-kerja-sama-antarnegara',
                'category' => 'Hukum Internasional',
                'title' => 'Perkembangan Hukum Internasional dalam Kerja Sama Antarnegara',
                'excerpt' => 'Kajian mengenai peran perjanjian internasional, prinsip kedaulatan, dan harmonisasi norma hukum lintas batas di kawasan regional.',
                'lead' => 'Hukum internasional menjadi bahasa bersama dalam kerja sama antarnegara. Artikel ini mengkaji peran perjanjian internasional, prinsip kedaulatan, serta harmonisasi norma lintas batas di kawasan regional.',
                'date' => '28 November 2026',
                'date_iso' => '2026-11-28',
                'author' => 'Dr. Aditya Pratama, S.H., LL.M.',
                'author_role' => 'Dosen Hukum Internasional STH Lexora',
                'author_initials' => 'AP',
                'reading_time' => '6 menit membaca',
                'image' => 'images/simposium-internasional.png',
                'image_alt' => 'Simposium internasional hukum kerja sama antarnegara',
                'featured' => false,
                'sections' => [
                    [
                        'heading' => 'Pendahuluan',
                        'paragraphs' => [
                            'Hubungan antarnegara pada era globalisasi mencakup bidang yang semakin luas, mulai dari perdagangan, investasi, lingkungan hidup, hingga keamanan siber. Dalam setiap bidang tersebut, hukum internasional berfungsi sebagai kerangka yang mengatur hak dan kewajiban negara serta memberikan kepastian dalam berinteraksi.',
                            'Asas pacta sunt servanda menegaskan bahwa setiap perjanjian yang telah dibuat mengikat para pihak dan harus dilaksanakan dengan itikad baik. Asas ini menjadi sendi utama stabilitas hubungan internasional.',
                        ],
                    ],
                    [
                        'heading' => 'Perjanjian Internasional sebagai Sumber Utama',
                        'paragraphs' => [
                            'Konvensi Wina tentang Hukum Perjanjian Internasional Tahun 1969 mengatur tata cara pembentukan, keberlakuan, penafsiran, dan pengakhiran perjanjian internasional. Melalui mekanisme ratifikasi, norma yang terkandung dalam perjanjian internasional diinternalisasi ke dalam hukum nasional.',
                            'Di Indonesia, pembentukan dan pengesahan perjanjian internasional diatur dalam undang-undang tersendiri. Proses ini melibatkan persetujuan Dewan Perwakilan Rakyat untuk jenis perjanjian tertentu, sehingga mencerminkan prinsip demokrasi dan kontrol publik terhadap politik luar negeri.',
                        ],
                    ],
                    [
                        'heading' => 'Harmonisasi Norma di Kawasan Regional',
                        'paragraphs' => [
                            'Di kawasan Asia Tenggara, harmonisasi hukum berlangsung melalui berbagai instrumen ASEAN, termasuk perjanjian saling bantu dalam perkara pidana, pengakuan putusan arbitrase, serta kerja sama perlindungan pekerja migran. Harmonisasi ini tidak menghapus kedaulatan negara, melainkan menyelaraskan prosedur agar kerja sama lintas batas berjalan efektif.',
                            'Tantangan utama terletak pada perbedaan sistem hukum dan tingkat kesiapan kelembagaan masing-masing negara. Oleh karena itu, pendekatan bertahap dan berbasis kapasitas menjadi pilihan yang lebih realistis dibandingkan harmonisasi penuh dalam waktu singkat.',
                        ],
                    ],
                    [
                        'heading' => 'Kesimpulan',
                        'paragraphs' => [
                            'Hukum internasional memberikan kerangka yang memungkinkan negara-negara bekerja sama tanpa mengorbankan kedaulatan. Peran perguruan tinggi hukum sangat dibutuhkan untuk menghasilkan kajian yang memperkuat posisi nasional sekaligus mendorong kerja sama yang berkeadilan.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'penyelesaian-sengketa-perdata-melalui-mediasi',
                'category' => 'Hukum Perdata',
                'title' => 'Penyelesaian Sengketa Perdata melalui Mediasi',
                'excerpt' => 'Mengenal efektivitas mediasi sebagai alternatif penyelesaian sengketa perdata yang mengedepankan musyawarah, efisiensi waktu, dan kepuasan para pihak.',
                'lead' => 'Mediasi menawarkan jalan damai dalam menyelesaikan sengketa perdata. Melalui proses yang terstruktur dan beritikad baik, para pihak dapat mencapai kesepakatan yang menguntungkan sekaligus menjaga hubungan ke depan.',
                'date' => '21 November 2026',
                'date_iso' => '2026-11-21',
                'author' => 'Nadia Permata, S.H., M.H.',
                'author_role' => 'Dosen Hukum Acara Perdata STH Lexora',
                'author_initials' => 'NP',
                'reading_time' => '5 menit membaca',
                'image' => 'images/mediasi-perdata.png',
                'image_alt' => 'Proses mediasi dan penyelesaian sengketa perdata',
                'featured' => false,
                'sections' => [
                    [
                        'heading' => 'Pendahuluan',
                        'paragraphs' => [
                            'Sengketa perdata dapat diselesaikan melalui jalur litigasi di pengadilan maupun jalur non-litigasi di luar pengadilan. Salah satu mekanisme non-litigasi yang paling berkembang adalah mediasi, yaitu proses perundingan untuk memperoleh kesepakatan yang menguntungkan kedua belah pihak dengan bantuan mediator yang netral.',
                            'Undang-Undang Nomor 30 Tahun 1999 tentang Arbitrase dan Alternatif Penyelesaian Sengketa serta Peraturan Mahkamah Agung mengenai prosedur mediasi di pengadilan memberikan dasar hukum yang kuat bagi pengembangan mediasi di Indonesia.',
                        ],
                    ],
                    [
                        'heading' => 'Tahapan Proses Mediasi',
                        'paragraphs' => [
                            'Proses mediasi umumnya dimulai dengan pemilihan mediator yang disepakati para pihak atau ditunjuk oleh pengadilan. Setelah mediator menerima penugasan, para pihak menyampaikan gambaran sengketa dan kepentingan masing-masing dalam pertemuan bersama maupun pertemuan terpisah (caucus).',
                            'Apabila tercapai kesepakatan, para pihak menuangkannya dalam perjanjian perdamaian yang ditandatangani bersama. Kesepakatan tersebut dapat dimintakan pengukuhan melalui penetapan pengadilan agar memiliki kekuatan eksekutorial.',
                        ],
                    ],
                    [
                        'heading' => 'Keunggulan dan Tantangan',
                        'paragraphs' => [
                            'Mediasi menawarkan biaya yang lebih ringan, waktu yang lebih singkat, serta kerahasiaan yang terjaga. Penyelesaian yang bersifat win-win solution juga lebih berpeluang menjaga hubungan bisnis atau hubungan keluarga para pihak dibandingkan putusan pengadilan yang memenangkan satu pihak dan mengalahkan pihak lain.',
                            'Meskipun demikian, keberhasilan mediasi sangat bergantung pada itikad baik para pihak dan keterampilan mediator. Sengketa yang melibatkan ketimpangan kekuasaan yang ekstrem atau kekerasan tidak selalu cocok diselesaikan melalui mediasi tanpa pengawalan hukum yang memadai.',
                        ],
                    ],
                    [
                        'heading' => 'Kesimpulan',
                        'paragraphs' => [
                            'Mediasi merupakan pilar penting sistem penyelesaian sengketa yang berkeadilan. Penguatan kapasitas mediator dan budaya bernegosiasi yang beritikad baik akan meningkatkan akses masyarakat terhadap penyelesaian sengketa yang cepat dan bermartabat.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'pertanggungjawaban-pidana-korporasi-dalam-tindak-pidana-lingkungan',
                'category' => 'Hukum Pidana',
                'title' => 'Pertanggungjawaban Pidana Korporasi dalam Tindak Pidana Lingkungan',
                'excerpt' => 'Menelaah perkembangan doktrin pertanggungjawaban pidana korporasi dan penerapan asas tanggung jawab mutlak dalam perkara pencemaran lingkungan.',
                'lead' => 'Kerusakan lingkungan kerap melibatkan korporasi sebagai pelaku. Artikel ini menelaah perkembangan doktrin pertanggungjawaban pidana korporasi serta penerapan asas tanggung jawab mutlak dalam penegakan hukum lingkungan.',
                'date' => '14 November 2026',
                'date_iso' => '2026-11-14',
                'author' => 'Dr. Hendra Kusuma, S.H., M.Hum.',
                'author_role' => 'Dosen Hukum Pidana STH Lexora',
                'author_initials' => 'HK',
                'reading_time' => '6 menit membaca',
                'image' => 'images/moot-court.png',
                'image_alt' => 'Ruang praktik peradilan pidana STH Lexora',
                'featured' => false,
                'sections' => [
                    [
                        'heading' => 'Pendahuluan',
                        'paragraphs' => [
                            'Tindak pidana lingkungan sering kali tidak berdiri sendiri, melainkan berkaitan erat dengan kegiatan usaha yang terorganisasi. Korporasi memiliki kapasitas ekonomi dan teknologi yang besar, sehingga pendekatan penegakan hukum yang hanya menyasar pengurus dinilai belum cukup memberikan efek jera.',
                            'Undang-Undang Nomor 32 Tahun 2009 tentang Perlindungan dan Pengelolaan Lingkungan Hidup membuka ruang pertanggungjawaban pidana bagi korporasi, termasuk kemungkinan menjatuhkan pidana denda dengan pemberatan serta pidana tambahan seperti pencabutan izin usaha.',
                        ],
                    ],
                    [
                        'heading' => 'Doktrin Pertanggungjawaban Korporasi',
                        'paragraphs' => [
                            'Dalam hukum pidana Indonesia, korporasi dapat dipertanggungjawabkan apabila tindak pidana dilakukan oleh orang yang bertindak untuk dan atas nama korporasi atau demi kepentingan korporasi, berdasarkan hubungan kerja atau hubungan lain dalam lingkup usaha korporasi.',
                            'Pendekatan identifikasi dan delegasi kewenangan menjadi dasar untuk menilai apakah kesalahan korporasi dapat dibuktikan. Korporasi tidak dapat berlindung di balik tanggung jawab individu apabila kebijakan, budaya, atau kelalaian pengawasan pada tingkat organisasi turut menyebabkan terjadinya pelanggaran.',
                        ],
                    ],
                    [
                        'heading' => 'Asas Tanggung Jawab Mutlak dan Penegakannya',
                        'paragraphs' => [
                            'Asas tanggung jawab mutlak (strict liability) diterapkan pada tindak pidana lingkungan tertentu tanpa memerlukan pembuktian unsur kesalahan. Pembebanan tanggung jawab ini disertai mekanisme pembalikan beban pembuktian yang memberi kesempatan kepada terdakwa untuk membuktikan bahwa ia tidak bersalah.',
                            'Implementasi di lapangan menuntut koordinasi antara penyidik pegawai negeri sipil, kejaksaan, dan lembaga pengawas lingkungan. Penguatan kapasitas laboratorium forensik lingkungan serta transparansi data pemantauan menjadi faktor penting keberhasilan penegakan hukum.',
                        ],
                    ],
                    [
                        'heading' => 'Kesimpulan',
                        'paragraphs' => [
                            'Pertanggungjawaban pidana korporasi merupakan instrumen penting untuk memastikan perlindungan lingkungan hidup berjalan efektif. Penegakan yang konsisten dan berorientasi pada pemulihan kerusakan akan mendorong dunia usaha menginternalisasi prinsip keberlanjutan dalam setiap keputusan.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'mahkamah-konstitusi-dan-pengujian-undang-undang',
                'category' => 'Hukum Tata Negara',
                'title' => 'Mahkamah Konstitusi dan Pengujian Undang-Undang terhadap UUD 1945',
                'excerpt' => 'Membahas kewenangan Mahkamah Konstitusi dalam menguji undang-undang serta implikasi putusannya bagi pembentuk undang-undang dan perlindungan hak warga negara.',
                'lead' => 'Mahkamah Konstitusi memegang peran kunci sebagai penjaga konstitusi. Kewenangannya menguji undang-undang terhadap UUD 1945 memastikan norma yang berlaku tidak bertentangan dengan hak konstitusional warga negara.',
                'date' => '07 November 2026',
                'date_iso' => '2026-11-07',
                'author' => 'Siti Rahmawati, S.H., LL.M.',
                'author_role' => 'Dosen Hukum Tata Negara STH Lexora',
                'author_initials' => 'SR',
                'reading_time' => '7 menit membaca',
                'image' => 'images/diskusi-senat.png',
                'image_alt' => 'Diskusi akademik mengenai putusan Mahkamah Konstitusi di STH Lexora',
                'featured' => false,
                'sections' => [
                    [
                        'heading' => 'Pendahuluan',
                        'paragraphs' => [
                            'Gagasan judicial review lahir dari keyakinan bahwa konstitusi harus memiliki kedudukan tertinggi dalam hierarki norma. Di Indonesia, kewenangan menguji undang-undang terhadap UUD 1945 dijalankan oleh Mahkamah Konstitusi sebagaimana diatur dalam Pasal 24C UUD NRI 1945.',
                            'Melalui kewenangan tersebut, Mahkamah Konstitusi berperan sebagai penafsir akhir konstitusi sekaligus pelindung hak-hak konstitusional warga negara dari norma undang-undang yang bertentangan dengan UUD.',
                        ],
                    ],
                    [
                        'heading' => 'Kewenangan dan Jenis Putusan',
                        'paragraphs' => [
                            'Mahkamah Konstitusi dapat menyatakan permohonan tidak dapat diterima, menolak permohonan, mengabulkan permohonan, atau menyatakan permohonan tidak beralasan menurut hukum. Dalam putusan yang mengabulkan, Mahkamah dapat menyatakan materi muatan ayat, pasal, dan bagian undang-undang bertentangan dengan UUD dan tidak memiliki kekuatan hukum mengikat.',
                            'Putusan Mahkamah Konstitusi bersifat final, mengikat sejak diucapkan, dan berlaku erga omnes. Konsekuensinya, pembentuk undang-undang wajib menindaklanjuti putusan, termasuk melakukan perbaikan norma agar tidak terjadi kekosongan hukum.',
                        ],
                    ],
                    [
                        'heading' => 'Implikasi bagi Pembentuk Undang-Undang',
                        'paragraphs' => [
                            'Putusan pengujian undang-undang memberikan umpan balik konstitusional bagi Dewan Perwakilan Rakyat dan Presiden dalam membentuk regulasi. Pembentuk undang-undang dituntut untuk lebih cermat menakar konstitusionalitas norma sebelum sebuah rancangan disahkan.',
                            'Selain itu, keterbukaan proses legislasi dan pelibatan partisipasi publik yang bermakna menjadi kunci untuk mengurangi risiko lahirnya norma yang bertentangan dengan konstitusi. Tradisi penilaian konstitusionalitas sejak tahap perumusan perlu terus dikembangkan.',
                        ],
                    ],
                    [
                        'heading' => 'Kesimpulan',
                        'paragraphs' => [
                            'Mahkamah Konstitusi memainkan peran strategis dalam menjaga keseimbangan antara kewenangan pembentuk undang-undang dan jaminan hak konstitusional warga. Penghormatan terhadap putusan konstitusional merupakan wujud komitmen bersama terhadap supremasi konstitusi.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'perlindungan-data-pribadi-dalam-transaksi-elektronik',
                'category' => 'Hukum Bisnis',
                'title' => 'Perlindungan Data Pribadi dalam Transaksi Elektronik',
                'excerpt' => 'Mengulas kewajiban pengendali data, hak subjek data, serta mekanisme penegakan hukum dalam penyelenggaraan sistem elektronik.',
                'lead' => 'Data pribadi telah menjadi aset bernilai ekonomi sekaligus hak yang harus dilindungi. Pelaku usaha penyelenggara sistem elektronik wajib memahami kewajiban hukum dalam mengumpulkan, memproses, dan melindungi data pengguna.',
                'date' => '31 Oktober 2026',
                'date_iso' => '2026-10-31',
                'author' => 'Budi Santoso, S.H., M.Kn.',
                'author_role' => 'Dosen Hukum Bisnis STH Lexora',
                'author_initials' => 'BS',
                'reading_time' => '5 menit membaca',
                'image' => 'images/lab-komputer.png',
                'image_alt' => 'Mahasiswa menelaah perlindungan data pribadi di laboratorium komputer STH Lexora',
                'featured' => false,
                'sections' => [
                    [
                        'heading' => 'Pendahuluan',
                        'paragraphs' => [
                            'Aktivitas ekonomi digital bertumpu pada pertukaran dan pengolahan data. Mulai dari pendaftaran akun, verifikasi identitas, hingga personalisasi layanan, pelaku usaha mengumpulkan data pribadi pengguna dalam skala yang sangat besar. Tanpa tata kelola yang memadai, pengumpulan data tersebut berpotensi melanggar hak privasi.',
                            'Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi hadir sebagai kerangka hukum komprehensif yang mengatur hak subjek data, kewajiban pengendali dan prosesor data, serta mekanisme penegakan dan sanksi.',
                        ],
                    ],
                    [
                        'heading' => 'Kewajiban Pengendali Data',
                        'paragraphs' => [
                            'Pengendali data wajib memiliki dasar pemrosesan yang sah, seperti persetujuan yang eksplisit, pemenuhan kewajiban perjanjian, atau kewajiban hukum. Persetujuan harus diberikan secara sadar, spesifik, dan dapat ditarik kembali sewaktu-waktu oleh subjek data.',
                            'Selain itu, pengendali data harus membatasi pengumpulan data sesuai tujuan, menjaga keamanan data, memusnahkan data setelah masa retensi berakhir, dan memberitahukan kebocoran data pribadi kepada subjek data serta lembaga pengawas paling lambat tiga kali dua puluh empat jam sejak diketahui.',
                        ],
                    ],
                    [
                        'heading' => 'Hak Subjek Data dan Penegakan Hukum',
                        'paragraphs' => [
                            'Subjek data memiliki hak untuk mendapatkan informasi tentang identitas dan dasar kepentingan pemrosesan, mengakses dan memperbaiki data, meminta penghapusan data, serta mengajukan keberatan atas pemrosesan yang bersifat otomatis. Hak-hak tersebut memberikan kendali kepada individu atas data miliknya.',
                            'Pelanggaran kewajiban perlindungan data pribadi dapat dikenai sanksi administratif, denda, hingga sanksi pidana. Bagi pelaku usaha, kepatuhan terhadap perlindungan data pribadi bukan sekadar kewajiban hukum, melainkan juga faktor penting untuk membangun kepercayaan pengguna.',
                        ],
                    ],
                    [
                        'heading' => 'Kesimpulan',
                        'paragraphs' => [
                            'Perlindungan data pribadi menuntut pendekatan yang menyeluruh, mulai dari perancangan sistem, penyusunan kebijakan privasi, hingga pengelolaan insiden. Kepatuhan yang berkelanjutan akan menciptakan ekosistem ekonomi digital yang aman dan bertanggung jawab.',
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'penyelesaian-sengketa-laut-di-bawah-unclos-1982',
                'category' => 'Hukum Internasional',
                'title' => 'Penyelesaian Sengketa Laut di Bawah UNCLOS 1982',
                'excerpt' => 'Menelaah mekanisme penyelesaian sengketa laut dalam Konvensi Hukum Laut Perserikatan Bangsa-Bangsa serta praktiknya di kawasan.',
                'lead' => 'Konvensi Hukum Laut 1982 menyediakan mekanisme lengkap untuk menyelesaikan sengketa maritim secara damai. Artikel ini menelaah pilihan forum penyelesaian sengketa dan praktiknya bagi negara kepulauan seperti Indonesia.',
                'date' => '24 Oktober 2026',
                'date_iso' => '2026-10-24',
                'author' => 'Dr. Aditya Pratama, S.H., LL.M.',
                'author_role' => 'Dosen Hukum Internasional STH Lexora',
                'author_initials' => 'AP',
                'reading_time' => '6 menit membaca',
                'image' => 'images/simposium-internasional.png',
                'image_alt' => 'Simposium internasional hukum laut dan kerja sama antarnegara',
                'featured' => false,
                'sections' => [
                    [
                        'heading' => 'Pendahuluan',
                        'paragraphs' => [
                            'Konvensi Perserikatan Bangsa-Bangsa tentang Hukum Laut Tahun 1982 (UNCLOS 1982) dijuluki sebagai konstitusi laut karena mengatur hampir seluruh aspek pemanfaatan dan perlindungan laut. Indonesia sebagai negara kepulauan memiliki kepentingan strategis terhadap keberlakuan konvensi ini.',
                            'Bagian XV UNCLOS 1982 mewajibkan para pihak menyelesaikan sengketa mengenai penafsiran atau penerapan konvensi secara damai, dengan tetap menghormati kebebasan memilih forum sesuai deklarasi yang dibuat masing-masing negara.',
                        ],
                    ],
                    [
                        'heading' => 'Mekanisme Penyelesaian Sengketa',
                        'paragraphs' => [
                            'Para pihak dapat memilih Mahkamah Internasional, Tribunal Internasional untuk Hukum Laut (ITLOS), arbitrase umum, atau arbitrase khusus untuk sengketa tertentu seperti penangkapan ikan, perlindungan lingkungan laut, dan navigasi. Apabila para pihak tidak membuat deklarasi pilihan forum, arbitrase menjadi mekanisme bawaan.',
                            'Putusan yang dihasilkan bersifat final dan mengikat para pihak. Namun demikian, mekanisme ini tidak menghalangi negara untuk terlebih dahulu menempuh konsultasi, negosiasi, atau mediasi guna mencapai penyelesaian yang bersahabat.',
                        ],
                    ],
                    [
                        'heading' => 'Praktik dan Tantangan di Kawasan',
                        'paragraphs' => [
                            'Di kawasan Asia Tenggara, penyelesaian sengketa laut melalui jalur hukum internasional masih diwarnai dinamika politik dan perbedaan penafsiran atas hak historis serta status fitur maritim. Pendekatan diplomatis melalui konsultasi tetap dominan, sementara mekanisme UNCLOS berfungsi sebagai rujukan normatif.',
                            'Bagi Indonesia, penguatan kapasitas diplomasi hukum, riset batas maritim, dan pemahaman teknis mengenai delimitasi menjadi bekal penting dalam menghadapi sengketa yang melibatkan wilayah laut luas.',
                        ],
                    ],
                    [
                        'heading' => 'Kesimpulan',
                        'paragraphs' => [
                            'UNCLOS 1982 menyediakan kerangka yang seimbang antara kedaulatan negara dan kebutuhan penyelesaian sengketa secara damai. Pemanfaatan mekanisme yang tersedia secara cermat akan memperkuat posisi Indonesia sebagai negara maritim yang menjunjung tinggi hukum internasional.',
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        foreach (self::articles() as $article) {
            if ($article['slug'] === $slug) {
                return $article;
            }
        }

        return null;
    }

    /**
     * Artikel pilihan untuk bagian unggulan halaman daftar artikel.
     *
     * @return array<string, mixed>
     */
    public static function featured(): array
    {
        foreach (self::articles() as $article) {
            if (! empty($article['featured'])) {
                return $article;
            }
        }

        return self::articles()[0];
    }

    /**
     * Artikel untuk daftar berpaginasi dan pencarian (tanpa artikel pilihan).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function directory(): array
    {
        return array_values(array_filter(
            self::articles(),
            fn (array $article): bool => empty($article['featured'])
        ));
    }

    /**
     * Artikel terkait berdasarkan kategori yang sama, dilengkapi artikel terbaru lain.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function related(string $slug, string $category, int $limit = 3): array
    {
        $others = array_values(array_filter(
            self::articles(),
            fn (array $article): bool => $article['slug'] !== $slug
        ));

        usort($others, function (array $a, array $b) use ($category): int {
            $aSame = $a['category'] === $category ? 1 : 0;
            $bSame = $b['category'] === $category ? 1 : 0;

            if ($aSame !== $bSame) {
                return $bSame <=> $aSame;
            }

            return strcmp($b['date_iso'], $a['date_iso']);
        });

        return array_slice($others, 0, $limit);
    }
}
