<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProgresController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/daftar-spesies', function () {
    return view('pages.daftar-spesies');
});

// Rute Halaman Detail Deskripsi Lengkap Spesies (Gaya E-Book)
Route::get('/spesies/{slug}', function ($slug) {
    $spesiesList = [
        'harimau-sumatera' => [
            'nama' => 'Harimau Sumatera',
            'ilmiah' => 'Panthera tigris sumatrae',
            'pulau' => 'Sumatera',
            'kategori' => 'FAUNA',
            'status' => 'Kritis / Sangat Terancam Punah (Critically Endangered - IUCN Red List)',
            'gambar' => 'images/HarimauSumateraBG1.jpg',
            'taksonomi' => [
                'Kingdom' => 'Animalia',
                'Filum' => 'Chordata',
                'Kelas' => 'Mammalia',
                'Ordo' => 'Carnivora',
                'Famili' => 'Felidae',
                'Genus' => 'Panthera',
                'Spesies' => 'Panthera tigris sumatrae'
            ],
            'bab' => [
                [
                    'judul' => 'Bab I. Gambaran Umum & Sejarah Evolusi',
                    'isi' => [
                        'Harimau Sumatera (Panthera tigris sumatrae) merupakan satu-satunya subspesies harimau yang masih bertahan hidup di kepulauan Indonesia setelah punahnya Harimau Bali (Panthera tigris balica) pada dekade 1940-an dan Harimau Jawa (Panthera tigris sondaica) pada dekade 1980-an. Secara genetik dan morfologis, satwa ini terisolasi dari populasi harimau daratan Asia sejak naiknya permukaan air laut pada akhir zaman es sekitar 6.000 hingga 12.000 tahun lalu.',
                        'Sebagai predator puncak (apex predator) dalam ekosistem hutan hujan tropis Sumatera, harimau ini memegang peranan ekologis yang tidak tergantikan. Keberadaannya mengendalikan populasi satwa herbivora besar seperti rusa sambar, babi hutan, dan kijang, sehingga regenerasi vegetasi hutan tetap terjaga secara alami.'
                    ]
                ],
                [
                    'judul' => 'Bab II. Morfologi & Ciri-Ciri Fisik Khas',
                    'isi' => [
                        'Dibandingkan seluruh subspesies harimau yang masih hidup di dunia (seperti Harimau Benggala dan Harimau Siberia), Harimau Sumatera memiliki ukuran tubuh paling kecil. Pejantan dewasa umumnya memiliki panjang tubuh sekitar 220 hingga 255 cm dari kepala hingga ujung ekor dengan bobot berkisar antara 100 hingga 140 kg, sedangkan betina dewasa memiliki panjang sekitar 215 hingga 230 cm dengan bobot 75 hingga 110 kg.',
                        'Warna dasar bulunya cenderung lebih gelap—berkisar dari kuning kemerahan hingga jingga tua—dengan pola garis loreng hitam yang lebih rapat, tipis, dan sering kali terpecah menjadi bintik-bintik di bagian ujungnya. Warna gelap ini berfungsi sebagai kamuflase sempurna di balik bayangan lebatnya kanopi hutan Sumatera. Selain itu, pejantan dewasa memiliki rambut jambang atau surai tebal di sekitar pipi dan tengkuk, serta selaput di antara jari-jari kakinya yang membuatnya menjadi perenang ulung.'
                    ]
                ],
                [
                    'judul' => 'Bab III. Ekologi, Habitat & Perilaku Berburu',
                    'isi' => [
                        'Harimau Sumatera mendiami berbagai tipe habitat di Pulau Sumatera, mulai dari hutan hujan dataran rendah, hutan rawa gambut, hutan mangrove, hingga hutan pegunungan pada ketinggian mencapai 3.000 meter di atas permukaan laut. Kantong populasi utamanya tersebar di kawasan konservasi seperti Taman Nasional Gunung Leuser, Taman Nasional Kerinci Seblat, dan Taman Nasional Bukit Barisan Selatan.',
                        'Satwa ini bersifat teritorial dan soliter (hidup menyendiri), kecuali pada musim kawin atau saat induk betina mengasuh anak-anaknya. Harimau Sumatera aktif berburu terutama pada waktu senja hingga malam hari (nokturnal/krepuskular) dengan mengandalkan penglihatan malam yang tajam serta penciuman sensitif untuk mengendap-endap sebelum menyergap mangsa secara cepat.'
                    ]
                ],
                [
                    'judul' => 'Bab IV. Ancaman & Status Konservasi',
                    'isi' => [
                        'Populasi Harimau Sumatera di alam liar diperkirakan tersisa kurang dari 400 hingga 600 individu dewasa yang terfragmentasi di kantong-kantong hutan terpisah. Ancaman utama yang dihadapi meliputi penyempitan dan fragmentasi habitat akibat pembukaan lahan perkebunan, pembalakan liar, konflik antara manusia dan satwa liar di perbatasan hutan, serta perburuan ilegal untuk perdagangan bagian tubuhnya.',
                        'Di Indonesia, Harimau Sumatera dilindungi secara hukum berdasarkan Undang-Undang Nomor 5 Tahun 1990 tentang Konservasi Sumber Daya Alam Hayati dan Ekosistemnya serta Peraturan Menteri Lingkungan Hidup dan Kehutanan (KLHK). Pada tingkat internasional, satwa ini masuk dalam kategori Critically Endangered (Kritis) pada Daftar Merah IUCN dan terdaftar dalam Appendix I CITES.'
                    ]
                ]
            ]
        ],
        'padma-raksasa' => [
            'nama' => 'Padma Raksasa',
            'ilmiah' => 'Rafflesia arnoldii',
            'pulau' => 'Sumatera',
            'kategori' => 'FLORA',
            'status' => 'Terancam Punah / Dilindungi Undang-Undang (Puspa Langka Nasional)',
            'gambar' => 'images/RaflessiaBG1.jpg',
            'taksonomi' => [
                'Kingdom' => 'Plantae',
                'Divisi' => 'Tracheophyta',
                'Kelas' => 'Magnoliopsida',
                'Ordo' => 'Malpighiales',
                'Famili' => 'Rafflesiaceae',
                'Genus' => 'Rafflesia',
                'Spesies' => 'Rafflesia arnoldii'
            ],
            'bab' => [
                [
                    'judul' => 'Bab I. Sejarah Penemuan & Kedudukan Botani',
                    'isi' => [
                        'Padma Raksasa (Rafflesia arnoldii) merupakan tumbuhan parasit obligat yang terkenal di seluruh dunia karena menghasilkan bunga tunggal terbesar di bumi. Tumbuhan ini pertama kali didokumentasikan secara ilmiah pada tahun 1818 di hutan hujan tropis Bengkulu, Sumatera, oleh ekspedisi yang dipimpin oleh Dr. Joseph Arnold dan Sir Thomas Stamford Raffles, setelah sebelumnya ditunjukkan oleh pemandu lokal setempat.',
                        'Bersama melati putih (Jasminum sambac) dan anggrek bulan (Phalaenopsis amabilis), Padma Raksasa ditetapkan sebagai salah satu dari tiga bunga nasional Indonesia dengan gelar "Puspa Langka" melalui Keputusan Presiden Nomor 4 Tahun 1993.'
                    ]
                ],
                [
                    'judul' => 'Bab II. Anatomi & Keunikan Morfologi',
                    'isi' => [
                        'Rafflesia arnoldii memiliki struktur tubuh yang sangat ekstrem akibat adaptasi parasitisme penuh: tumbuhan ini tidak memiliki akar, batang, daun sejati, maupun klorofil sehingga sama sekali tidak melakukan fotosintesis. Seluruh jaringan vegetatifnya tumbuh tersembunyi di dalam jaringan akar atau batang tumbuhan inang berupa liana merambat dari genus Tetrastigma.',
                        'Bagian tumbuhan yang tampak di permukaan hutan hanyalah kuncup (knop) yang menyerupai bonggol kubis berwarna cokelat kehitaman hingga saat bunga mekar sempurna. Ketika mekar, diameter bunganya dapat mencapai 70 hingga 110 cm dengan berat mencapai 10 kg. Bunganya memiliki lima kelopak tebal berwarna merah bata yang dihiasi bintik-bintik putih pucat (wart) serta lubang tengah (diafragma) yang menaungi organ reproduksi.'
                    ]
                ],
                [
                    'judul' => 'Bab III. Siklus Hidup & Mekanisme Penyerbukan',
                    'isi' => [
                        'Pertumbuhan kuncup Rafflesia dari ukuran sebesar kelereng hingga siap mekar memakan waktu sangat lama, yakni sekitar 9 hingga 15 bulan, dengan tingkat kematian kuncup yang tinggi akibat perubahan kelembapan maupun gangguan satwa hutan. Ketika akhirnya mekar sempurna, keindahan bunga ini hanya bertahan sangat singkat selama 5 hingga 7 hari sebelum berubah menjadi hitam dan membusuk.',
                        'Selama masa mekar yang singkat tersebut, bunga mengeluarkan aroma busuk menyerupai daging membusuk—sehingga kerap dijuluki masyarakat sebagai bunga bangkai (meski berbeda genus dengan Amorphophallus titanum). Aroma tersebut berfungsi menarik lalat bangkai (seperti Chrysomya dan Lucilia) agar masuk ke dalam ruang bunga dan membantu proses penyerbukan silang.'
                    ]
                ],
                [
                    'judul' => 'Bab IV. Persebaran & Upaya Pelestarian',
                    'isi' => [
                        'Persebaran alami Rafflesia arnoldii terbatas pada lantai hutan hujan tropis dataran rendah yang lembap dan teduh di Pulau Sumatera, terutama di Provinsi Bengkulu, Sumatera Barat, Jambi, Sumatera Selatan, dan Aceh. Tumbuhan ini sangat bergantung pada keutuhan ekosistem hutan primer karena membutuhkan tumbuhan inang Tetrastigma yang sehat serta naungan kanopi yang stabil.',
                        'Karena tingkat kelangkaan dan kepekaannya terhadap kerusakan hutan, Padma Raksasa dilindungi penuh oleh pemerintah Indonesia. Upaya pelestarian dilakukan melalui perlindungan kawasan cagar alam dan taman nasional, pemantauan populasi in-situ oleh kelompok peduli puspa langka, serta penelitian perbanyakan kultur jaringan.'
                    ]
                ]
            ]
        ],
        'badak-jawa' => [
            'nama' => 'Badak Jawa',
            'ilmiah' => 'Rhinoceros sondaicus',
            'pulau' => 'Jawa',
            'kategori' => 'FAUNA',
            'status' => 'Kritis / Sangat Terancam Punah (Critically Endangered - IUCN Red List)',
            'gambar' => 'images/BadakJawaBG1.jpg',
            'taksonomi' => [
                'Kingdom' => 'Animalia',
                'Filum' => 'Chordata',
                'Kelas' => 'Mammalia',
                'Ordo' => 'Perissodactyla',
                'Famili' => 'Rhinocerotidae',
                'Genus' => 'Rhinoceros',
                'Spesies' => 'Rhinoceros sondaicus'
            ],
            'bab' => [
                [
                    'judul' => 'Bab I. Pengantar & Persebaran Historis',
                    'isi' => [
                        'Badak Jawa (Rhinoceros sondaicus), yang juga dikenal sebagai badak bercula satu kecil, merupakan salah satu mamalia besar paling langka dan terancam punah di dunia. Pada masa lampau, spesies ini memiliki wilayah jelajah luas yang membentang dari Pulau Jawa dan Sumatera hingga daratan Asia Tenggara, India bagian timur, dan Tiongkok selatan.',
                        'Akibat perburuan besar-besaran pada abad ke-19 hingga ke-20 serta konversi hutan dataran rendah secara masif, populasi Badak Jawa menyusut drastis. Setelah individu terakhir subspesies Vietnam dinyatakan punah pada tahun 2010, satu-satunya populasi alami Badak Jawa yang tersisa di muka bumi kini hanya bertahan di Taman Nasional Ujung Kulon, ujung barat Pulau Jawa.'
                    ]
                ],
                [
                    'judul' => 'Bab II. Ciri Fisik & Anatomi',
                    'isi' => [
                        'Badak Jawa memiliki ukuran tubuh yang lebih ramping dibandingkan kerabat dekatnya, Badak India (Rhinoceros unicornis). Panjang tubuhnya berkisar antara 3,1 hingga 3,2 meter dengan tinggi bahu sekitar 1,4 hingga 1,7 meter dan bobot tubuh mencapai 900 hingga 2.300 kg.',
                        'Kulitnya berwarna abu-abu kecokelatan tanpa rambut dan memiliki lipatan-lipatan kulit tebal di bagian leher, bahu, serta panggul yang tampak menyerupai lempengan baju zirah. Pejantan dewasa memiliki satu cula tunggal berbahan keratin dengan panjang rata-rata 20 hingga 25 cm, sedangkan betina umumnya tidak bercula atau hanya memiliki tonjolan kecil. Bibir atasnya berbentuk lancip dan lentur (prehensile) yang sangat berguna untuk meraih pucuk ranting dan dedaunan.'
                    ]
                ],
                [
                    'judul' => 'Bab III. Habitat, Pola Makan & Perilaku',
                    'isi' => [
                        'Habitat ideal Badak Jawa adalah hutan hujan dataran rendah yang lebat, padang rumput terbuka dengan tunas muda, serta daerah aliran sungai yang memiliki banyak kubangan lumpur. Berkubang di lumpur merupakan aktivitas vital bagi badak untuk menurunkan suhu tubuh, melindungi kulit dari sengatan matahari, serta menyingkirkan parasit kulit.',
                        'Sebagai satwa herbivora murni (browser), Badak Jawa memakan ratusan jenis pucuk daun, ranting muda, buah-buahan hutan yang jatuh, dan kulit kayu. Satwa ini sangat pemalu, menghindari kontak dengan manusia, dan hidup menyendiri dengan daerah jelajah yang ditandai melalui kotoran serta cairan urine.'
                    ]
                ],
                [
                    'judul' => 'Bab IV. Status Konservasi & Tantangan Perlindungan',
                    'isi' => [
                        'Populasi Badak Jawa di Taman Nasional Ujung Kulon saat ini berjumlah sekitar 70 hingga 80 individu. Karena seluruh populasi dunia terkonsentrasi pada satu lokasi tunggal, satwa ini menghadapi risiko kerentanan genetik, ancaman penyebaran penyakit menular dari ternak sekitar, invasi tumbuhan langkap (Arenga obtusifolia) yang menekan tumbuhan pakan badak, serta ancaman bencana alam seperti tsunami dan aktivitas vulkanik Gunung Anak Krakatau.',
                        'Badak Jawa dilindungi secara ketat oleh undang-undang Indonesia dan berstatus Critically Endangered menurut IUCN. Program konservasi mencakup patroli pengamanan intensif (Rhino Protection Unit), pemantauan menggunakan kamera jebak (camera trap), pengendalian tumbuhan invasif, serta studi penyediaan habitat kedua (second habitat).'
                    ]
                ]
            ]
        ],
        'edelweis-jawa' => [
            'nama' => 'Edelweis Jawa',
            'ilmiah' => 'Anaphalis javanica',
            'pulau' => 'Jawa',
            'kategori' => 'FLORA',
            'status' => 'Dilindungi Undang-Undang (Flora Endemik Pegunungan Indonesia)',
            'gambar' => 'images/EdelweissBG1.jpg',
            'taksonomi' => [
                'Kingdom' => 'Plantae',
                'Divisi' => 'Tracheophyta',
                'Kelas' => 'Magnoliopsida',
                'Ordo' => 'Asterales',
                'Famili' => 'Asteraceae',
                'Genus' => 'Anaphalis',
                'Spesies' => 'Anaphalis javanica'
            ],
            'bab' => [
                [
                    'judul' => 'Bab I. Gambaran Umum & Julukan Bunga Abadi',
                    'isi' => [
                        'Edelweis Jawa (Anaphalis javanica) adalah tumbuhan endemik zona alpina dan sub-alpina yang tumbuh di berbagai pegunungan tinggi di Indonesia, khususnya di Pulau Jawa. Meski sering disandingkan dengan edelweis Eropa (Leontopodium nivale), kedua tumbuhan ini berasal dari genus yang berbeda dalam famili Asteraceae.',
                        'Masyarakat dan para pendaki gunung menjulukinya sebagai "Bunga Abadi" karena kelopak bunganya mengandung hormon etilen alami yang mampu mencegah kerontokan, sehingga bunga tetap tampak utuh dan tidak mudah layu dalam waktu yang sangat lama meski telah dipetik maupun dikeringkan.'
                    ]
                ],
                [
                    'judul' => 'Bab II. Morfologi & Adaptasi Lingkungan Ekstrem',
                    'isi' => [
                        'Anaphalis javanica berbentuk tumbuhan perdu atau semak berkayu dengan percabangan banyak dan tinggi rata-rata 1 hingga 4 meter, bahkan pada kondisi optimal dapat mencapai 8 meter dengan diameter batang setebal lengan orang dewasa. Seluruh bagian batang dan daunnya yang sempit memanjang diselimuti bulu-bulu halus berwarna putih keperakan (tomentose).',
                        'Lapisan bulu halus pada daun dan batang tersebut merupakan bentuk adaptasi penting untuk mengurangi penguapan air akibat tiupan angin kencang pegunungan, melindungi jaringan dari suhu dingin ekstrem di malam hari, serta memantulkan radiasi sinar ultraviolet yang tinggi di ketinggian gunung.'
                    ]
                ],
                [
                    'judul' => 'Bab III. Ekologi & Peran sebagai Tumbuhan Pionir',
                    'isi' => [
                        'Edelweis Jawa umumnya tumbuh pada ketinggian antara 2.000 hingga 3.000 meter di atas permukaan laut, seperti di kawasan Gunung Gede Pangrango (Alun-Alun Suryakencana), Gunung Papandayan (Tegal Alun), Gunung Sindoro, Gunung Merbabu, Gunung Semeru, hingga Taman Nasional Bromo Tengger Semeru.',
                        'Secara ekologis, tumbuhan ini merupakan spesies pionir yang mampu tumbuh di atas tanah vulkanik muda yang miskin unsur hara karena bersimbiosis dengan jamur mikoriza pada akarnya untuk memperluas penyerapan nutrisi. Bunga Edelweis yang mekar antara bulan April hingga Agustus juga menjadi sumber nektar dan tempat berlindung bagi lebih dari 300 jenis serangga pegunungan, termasuk kupu-kupu, lebah, dan kumbang.'
                    ]
                ],
                [
                    'judul' => 'Bab IV. Perlindungan Hukum & Etika Konservasi',
                    'isi' => [
                        'Populasi alami Edelweis Jawa sempat mengalami penurunan drastis akibat aksi pemetikan liar oleh pengunjung gunung untuk dijadikan cenderamata. Padahal, pengambilan bunga dari alam memutus siklus penyebaran biji dan merusak keseimbangan ekosistem pegunungan.',
                        'Pemerintah Indonesia melindungi Anaphalis javanica melalui Undang-Undang Nomor 5 Tahun 1990 serta Peraturan Menteri LHK Nomor P.106 Tahun 2018. Pemetikan Edelweis dari kawasan taman nasional dapat dikenai sanksi pidana maupun daftar hitam (blacklist) pendakian. Untuk memenuhi kebutuhan wisata secara berkelanjutan, budidaya Edelweis kini dikembangkan di luar kawasan konservasi seperti di Desa Wonokitri, Bromo.'
                    ]
                ]
            ]
        ],
        'pesut-mahakam' => [
            'nama' => 'Pesut Mahakam',
            'ilmiah' => 'Orcaella brevirostris',
            'pulau' => 'Kalimantan',
            'kategori' => 'FAUNA',
            'status' => 'Kritis / Sangat Terancam Punah (Critically Endangered - Subpopulasi Mahakam)',
            'gambar' => 'images/PesutBG1.jpg',
            'taksonomi' => [
                'Kingdom' => 'Animalia',
                'Filum' => 'Chordata',
                'Kelas' => 'Mammalia',
                'Ordo' => 'Artiodactyla (Cetacea)',
                'Famili' => 'Delphinidae',
                'Genus' => 'Orcaella',
                'Spesies' => 'Orcaella brevirostris'
            ],
            'bab' => [
                [
                    'judul' => 'Bab I. Mengenal Mamalia Air Tawar Kalimantan',
                    'isi' => [
                        'Pesut Mahakam adalah subpopulasi air tawar dari lumba-lumba Irrawaddy (Orcaella brevirostris) yang menetap secara permanen di sistem perairan Sungai Mahakam, Provinsi Kalimantan Timur. Satwa ini merupakan satu-satunya mamalia air tawar dari bangsa Cetacea yang hidup di Indonesia dan menjadi maskot kebanggaan fauna Kalimantan Timur.',
                        'Berbeda dengan lumba-lumba laut yang hidup di perairan asin terbuka, subpopulasi Pesut Mahakam telah beradaptasi sepenuhnya dengan lingkungan sungai air tawar yang berlumpur dan terisolasi secara reproduktif dari populasi pesisir.'
                    ]
                ],
                [
                    'judul' => 'Bab II. Ciri Morfologi & Kemampuan Ekolokasi',
                    'isi' => [
                        'Pesut Mahakam dewasa memiliki panjang tubuh sekitar 2 hingga 2,75 meter dengan berat badan mencapai 90 hingga 150 kg. Ciri fisiknya sangat mudah dikenali karena kepalanya berbentuk bulat tumpul (melon) tanpa moncong panjang, memiliki leher yang fleksibel sehingga membentuk lipatan kulit di belakang kepala, serta sirip punggung kecil berbentuk segitiga tumpul di bagian belakang tengah punggung.',
                        'Tubuhnya berwarna abu-abu kebiruan hingga abu-abu tua pada bagian punggung dan memudar menjadi abu-abu pucat keputihan di bagian perut. Karena air Sungai Mahakam sangat keruh dengan jarak pandang terbatas, Pesut Mahakam memiliki mata yang relatif kecil dan sangat mengandalkan gelombang sonar (ekolokasi) berfrekuensi tinggi untuk bernavigasi, berkomunikasi, dan mendeteksi kawanan ikan.'
                    ]
                ],
                [
                    'judul' => 'Bab III. Habitat & Perilaku Sosial',
                    'isi' => [
                        'Wilayah jelajah utama Pesut Mahakam terpusat di bagian tengah Sungai Mahakam (kabupaten Kutai Kartanegara dan Kutai Barat), terutama di area pertemuan anak sungai (muara) seperti Sungai Kedang Rantau, Sungai Kedang Kepala, dan Sungai Belayan, serta kawasan perairan Danau Semayang dan Danau Melintang.',
                        'Pesut hidup dalam kelompok sosial kecil yang biasanya beranggotakan 3 hingga 6 individu dan bergerak mengikuti fluktuasi pasang surut air sungai. Makanan utamanya berupa ikan-ikan sungai berukuran kecil hingga sedang, udang air tawar, serta sefalopoda.'
                    ]
                ],
                [
                    'judul' => 'Bab IV. Ancaman Populasi & Konservasi',
                    'isi' => [
                        'Berdasarkan pemantauan konservasi terkini, populasi Pesut Mahakam diperkirakan hanya tersisa sekitar 60 hingga 80 individu dewasa, menjadikannya salah satu mamalia air paling terancam punah di dunia. Tingkat reproduksinya pun lambat karena betina hanya melahirkan satu ekor anak setiap 2 hingga 3 tahun.',
                        'Ancaman terbesar bagi kelangsungan hidup pesut meliputi kematian akibat terjerat alat tangkap ikan jaring insang (rengge), kebisingan dan tabrakan lalu lintas kapal tongkang batu bara, penurunan kualitas air akibat sedimentasi dan limbah, serta berkurangnya populasi ikan mangsa. Pemerintah telah menetapkan kawasan konservasi perairan di Mahakam Tengah serta menerapkan teknologi pinger akustik pada jaring nelayan untuk mencegah pesut mendekati jaring.'
                    ]
                ]
            ]
        ],
        'anggrek-hitam-kalimantan' => [
            'nama' => 'Anggrek Hitam Kalimantan',
            'ilmiah' => 'Coelogyne pandurata',
            'pulau' => 'Kalimantan',
            'kategori' => 'FLORA',
            'status' => 'Dilindungi Undang-Undang (Maskot Flora Provinsi Kalimantan Timur)',
            'gambar' => 'images/AnggrekHitamBG1.jpg',
            'taksonomi' => [
                'Kingdom' => 'Plantae',
                'Divisi' => 'Tracheophyta',
                'Kelas' => 'Liliopsida',
                'Ordo' => 'Asparagales',
                'Famili' => 'Orchidaceae',
                'Genus' => 'Coelogyne',
                'Spesies' => 'Coelogyne pandurata'
            ],
            'bab' => [
                [
                    'judul' => 'Bab I. Pesona Maskot Flora Kalimantan Timur',
                    'isi' => [
                        'Anggrek Hitam Kalimantan (Coelogyne pandurata) merupakan salah satu spesies anggrek alam paling langka dan ikonik di Indonesia. Tumbuhan ini ditetapkan sebagai maskot flora identitas Provinsi Kalimantan Timur karena keunikan corak bunganya yang kontras dan nilai keanekaragaman hayatinya yang tinggi.',
                        'Nama ilmiah spesies "pandurata" berasal dari kata Latin yang berarti "berbentuk seperti biola", merujuk pada bentuk bibir bunga (labellum) anggrek ini yang menyerupai badan alat musik biola.'
                    ]
                ],
                [
                    'judul' => 'Bab II. Ciri Morfologi & Karakteristik Bunga',
                    'isi' => [
                        'Anggrek Hitam tumbuh membentuk rumpun dengan umbi semu (pseudobulb) berbentuk bulat telur pipih berwarna hijau mengilap yang tersusun berjarak pada rimpang yang kokoh. Dari setiap ujung umbi semu tumbuh dua helai daun tebal berbentuk lanset memanjang dengan tulang daun yang tampak jelas.',
                        'Meskipun dinamai anggrek hitam, tidak seluruh bagian bunganya berwarna hitam. Kelopak (sepal) dan mahkota (petal) bunganya justru berwarna hijau muda cerah yang segar dengan diameter mencapai 10 cm. Keistimewaan utamanya terletak pada bagian bibir bunga (labellum) yang berwarna hitam pekat beludru dengan garis-garis berwarna hijau dan bintil-bintil halus. Tangkai bunganya menjuntai panjang hingga 40–50 cm, membawa 5 hingga 14 kuntum bunga yang mengeluarkan aroma harum semerbak saat mekar.'
                    ]
                ],
                [
                    'judul' => 'Bab III. Habitat Alami & Ekologi',
                    'isi' => [
                        'Di alam liar Pulau Kalimantan, Coelogyne pandurata hidup sebagai tumbuhan epifit (menempel pada batang atau dahan pohon-pohon besar tanpa merugikan inangnya) maupun sesekali terestrial di lantai hutan yang kaya humus. Tumbuhan ini menyukai lingkungan hutan hujan tropis dataran rendah yang teduh, lembap, dan berdekatan dengan aliran sungai atau rawa.',
                        'Salah satu habitat alami anggrek hitam yang paling terkenal berada di kawasan Cagar Alam Kersik Luway, Kabupaten Kutai Barat, Kalimantan Timur, yang memiliki ekosistem hutan kerangas berpasir putih.'
                    ]
                ],
                [
                    'judul' => 'Bab IV. Ancaman Kepunahan & Perlindungan',
                    'isi' => [
                        'Populasi Anggrek Hitam Kalimantan di alam liar mengalami penurunan tajam akibat deforestasi, kebakaran hutan dan lahan di Kalimantan, serta pengambilan langsung dari hutan secara ilegal oleh pemburu tanaman hias karena nilai ekonominya yang tinggi.',
                        'Pemerintah Indonesia menetapkan Coelogyne pandurata sebagai jenis tumbuhan yang dilindungi melalui Peraturan Pemerintah Nomor 7 Tahun 1999 dan Peraturan Menteri LHK Nomor P.106 Tahun 2018. Pelestarian spesies ini dilakukan melalui perlindungan ketat kawasan Cagar Alam Kersik Luway, kebun raya daerah, serta perbanyakan secara in-vitro (kultur jaringan) agar kebutuhan koleksi masyarakat dapat dipenuhi tanpa mengambil indukan dari alam.'
                    ]
                ]
            ]
        ],
        'anoa' => [
            'nama' => 'Anoa',
            'ilmiah' => 'Bubalus depressicornis & Bubalus quarlesi',
            'pulau' => 'Sulawesi',
            'kategori' => 'FAUNA',
            'status' => 'Terancam Punah (Endangered - IUCN Red List & Dilindungi UU)',
            'gambar' => 'images/AnoaBG1.jpg',
            'taksonomi' => [
                'Kingdom' => 'Animalia',
                'Filum' => 'Chordata',
                'Kelas' => 'Mammalia',
                'Ordo' => 'Artiodactyla',
                'Famili' => 'Bovidae',
                'Genus' => 'Bubalus',
                'Spesies' => 'Bubalus depressicornis & B. quarlesi'
            ],
            'bab' => [
                [
                    'judul' => 'Bab I. Satwa Endemik Kawasan Wallacea',
                    'isi' => [
                        'Anoa merupakan satwa mamalia endemik Pulau Sulawesi dan Pulau Buton yang menjadi ikon fauna Provinsi Sulawesi Tenggara. Karena garis evolusinya terisolasi di kawasan biogeografi Wallacea, Anoa memiliki ciri fisik unik yang tidak ditemukan di belahan dunia mana pun sehingga kerap dijuluki sebagai "kerbau kerdil" atau "sapi hutan".',
                        'Secara taksonomi, Anoa terbagi menjadi dua spesies berbeda, yakni Anoa Dataran Rendah (Bubalus depressicornis) dan Anoa Pegunungan (Bubalus quarlesi). Keduanya dilindungi sepenuhnya oleh hukum di Indonesia.'
                    ]
                ],
                [
                    'judul' => 'Bab II. Perbedaan Morfologi & Ciri Fisik',
                    'isi' => [
                        'Bentuk tubuh Anoa menyerupai kerbau domestik namun dalam ukuran mini. Anoa Dataran Rendah memiliki tinggi bahu sekitar 80 hingga 100 cm dengan bobot tubuh mencapai 150 hingga 300 kg, kulit berwarna cokelat tua hingga hitam dengan bercak putih pada kaki bagian bawah dan tenggorokan, serta tanduk pipih berpenampang segitiga yang tumbuh lurus meruncing ke belakang sepanjang 25 hingga 37 cm.',
                        'Sementara itu, Anoa Pegunungan berukuran lebih mungil dengan tinggi bahu sekitar 60 hingga 75 cm, bobot sekitar 150 kg, bulu yang lebih tebal dan lebat menyerupai wol untuk menahan suhu dingin pegunungan, serta tanduk pendek berpenampang bulat (kerucut) sepanjang 15 hingga 20 cm.'
                    ]
                ],
                [
                    'judul' => 'Bab III. Habitat, Pola Makan & Perilaku',
                    'isi' => [
                        'Anoa menghuni pedalaman hutan hujan tropis yang lebat, hutan rawa, hingga hutan pegunungan tinggi yang jarang dijamah manusia di berbagai wilayah Sulawesi, seperti Taman Nasional Lore Lindu, Taman Nasional Bogani Nani Wartabone, dan Suaka Margasatwa Tanjung Peropa.',
                        'Satwa herbivora ini memakan beragam tumbuhan air, pakis-pakisan, rumput, tunas daun, dan buah-buahan hutan yang jatuh, serta rutin mendatangi sumber mata air asin (salt lick) untuk memenuhi kebutuhan mineral tubuhnya. Anoa bersifat sangat pemalu dan umumnya hidup soliter (menyendiri), namun dapat bertindak agresif menggunakan tanduknya yang tajam apabila merasa terpojok atau terancam.'
                    ]
                ],
                [
                    'judul' => 'Bab IV. Ancaman & Program Konservasi',
                    'isi' => [
                        'Populasi total kedua spesies Anoa di alam liar diperkirakan kurang dari 2.500 individu dewasa dan terus menunjukkan tren penurunan. Ancaman utama yang dihadapi berasal dari perburuan liar untuk diambil daging dan tanduknya, pemasangan jerat babi hutan yang turut melukai anoa, serta menyempitnya hutan primer akibat pembukaan lahan pertanian dan pertambangan.',
                        'Selain dilindungi dalam kawasan taman nasional dan suaka margasatwa, upaya konservasi eks-situ juga dijalankan melalui pusat penangkaran khusus seperti Anoa Breeding Centre (ABC) di Manado, Sulawesi Utara, guna menjaga keberlangsungan genetik dan menambah populasi satwa endemik Sulawesi ini.'
                    ]
                ]
            ]
        ],
        'eboni-sulawesi' => [
            'nama' => 'Eboni Sulawesi',
            'ilmiah' => 'Diospyros celebica',
            'pulau' => 'Sulawesi',
            'kategori' => 'FLORA',
            'status' => 'Rentan / Dilindungi (Vulnerable - IUCN Red List)',
            'gambar' => 'images/PohonEboniSulawesiBG1.jpg',
            'taksonomi' => [
                'Kingdom' => 'Plantae',
                'Divisi' => 'Tracheophyta',
                'Kelas' => 'Magnoliopsida',
                'Ordo' => 'Ericales',
                'Famili' => 'Ebenaceae',
                'Genus' => 'Diospyros',
                'Spesies' => 'Diospyros celebica'
            ],
            'bab' => [
                [
                    'judul' => 'Bab I. Gambaran Umum Kayu Hitam Legendaris',
                    'isi' => [
                        'Eboni Sulawesi (Diospyros celebica), yang dikenal luas di perdagangan internasional sebagai Makassar Ebony, merupakan pohon penghasil kayu mewah endemik Pulau Sulawesi. Tumbuhan ini ditetapkan sebagai flora identitas resmi Provinsi Sulawesi Tengah karena nilai ekologis, sejarah, dan keindahannya yang khas.',
                        'Sejak berabad-abad lalu, kayu eboni telah diperdagangkan hingga ke Eropa dan Jepang karena keunikan warna hitam legamnya serta ketahanannya yang luar biasa terhadap pelapukan dan serangan serangga.'
                    ]
                ],
                [
                    'judul' => 'Bab II. Ciri Botani & Karakteristik Kayu',
                    'isi' => [
                        'Pohon Eboni Sulawesi dapat tumbuh menjulang tinggi mencapai 30 hingga 40 meter dengan batang lurus silindris berdiameter hingga 1 meter dan memiliki banir (akar papan) yang kokoh di bagian pangkal batang. Kulit batangnya beralur dangkal berwarna cokelat kehitaman yang mengelupas kecil-kecil, sementara daunnya tunggal berseling berbentuk lonjong memanjang dengan permukaan atas hijau tua mengilap.',
                        'Keistimewaan utama pohon ini terletak pada bagian kayu teras (heartwood) di tengah batang yang berwarna hitam pekat dihiasi corak garis-garis cokelat kemerahan yang kontras. Kayunya memiliki berat jenis sangat tinggi (lebih berat daripada air sehingga tenggelam jika direndam), bertekstur sangat halus, dan dapat dipoles hingga mengilap seperti kaca.'
                    ]
                ],
                [
                    'judul' => 'Bab III. Persebaran & Ekologi Pertumbuhan',
                    'isi' => [
                        'Persebaran alami Diospyros celebica terbatas pada hutan hujan primer dataran rendah hingga perbukitan pada ketinggian di bawah 600 meter di atas permukaan laut, terutama di wilayah Sulawesi Tengah (seperti Poso, Donggala, dan Parigi Moutong), Sulawesi Selatan, dan Sulawesi Barat.',
                        'Salah satu karakteristik biologis paling kritis dari Eboni Sulawesi adalah laju pertumbuhannya yang sangat lambat. Untuk membentuk kayu teras hitam berdiameter besar yang bernilai tinggi, sebatang pohon eboni membutuhkan waktu puluhan hingga lebih dari seratus tahun.'
                    ]
                ],
                [
                    'judul' => 'Bab IV. Kelangkaan & Upaya Pelestarian',
                    'isi' => [
                        'Eksploitasi penebangan besar-besaran pada masa lampau tanpa diimbangi regenerasi alami yang sepadan menyebabkan populasi pohon eboni dewasa di hutan alam berkurang drastis. Oleh karena itu, IUCN memasukkan Diospyros celebica ke dalam kategori Vulnerable (Rentan) dan pemerintah Indonesia mengatur ketat perlindungan serta peredarannya.',
                        'Upaya pelestarian dilakukan melalui perlindungan tegakan eboni di kawasan hutan lindung dan cagar alam (seperti Cagar Alam Pangi Binangga), pembangunan kebun benih, serta program penanaman kembali (rehabilitasi hutan) menggunakan bibit eboni unggul.'
                    ]
                ]
            ]
        ],
        'burung-cenderawasih' => [
            'nama' => 'Burung Cenderawasih',
            'ilmiah' => 'Paradisaeidae (Paradisaea apoda & Paradisaea rubra)',
            'pulau' => 'Papua',
            'kategori' => 'FAUNA',
            'status' => 'Dilindungi Undang-Undang (Ikon Fauna Endemik Papua)',
            'gambar' => 'images/CendrawasihBG1.jpg',
            'taksonomi' => [
                'Kingdom' => 'Animalia',
                'Filum' => 'Chordata',
                'Kelas' => 'Aves',
                'Ordo' => 'Passeriformes',
                'Famili' => 'Paradisaeidae',
                'Genus' => 'Paradisaea',
                'Spesies' => 'Paradisaea apoda, P. rubra, dll.'
            ],
            'bab' => [
                [
                    'judul' => 'Bab I. Legenda "Bird of Paradise" dari Tanah Papua',
                    'isi' => [
                        'Burung Cenderawasih merupakan kelompok burung pengicau dari famili Paradisaeidae yang sebagian besar spesiesnya hidup endemik di Pulau Papua, kepulauan sekitarnya (seperti Raja Ampat dan Kepulauan Aru), serta sebagian kecil Australia timur. Keindahan bulunya yang luar biasa membuat bangsa Eropa pada abad ke-16 menjulukinya sebagai "Bird of Paradise" atau Burung Surga.',
                        'Dalam budaya masyarakat adat Papua, Cenderawasih memiliki nilai sakral sebagai simbol keagungan, keindahan alam, dan identitas budaya yang dihormati secara turun-temurun.'
                    ]
                ],
                [
                    'judul' => 'Bab II. Dimorfisme Seksual & Keindahan Morfologi',
                    'isi' => [
                        'Cenderawasih menunjukkan fenomena dimorfisme seksual yang sangat mencolok antara individu jantan dan betina. Burung jantan dewasa memiliki kombinasi warna bulu yang sangat cerah dan kontras—seperti kuning keemasan, merah menyala, hijau zamrud metalik, cokelat kastanye, dan biru—dilengkapi bulu-bulu hias panjang menyerupai pita atau kawat yang menjuntai dari sayap, dada, maupun ekornya.',
                        'Sebaliknya, Cenderawasih betina memiliki warna bulu yang jauh lebih sederhana dan kusam (umumnya cokelat polos tanpa bulu hias panjang). Perbedaan ini merupakan bentuk adaptasi evolusioner agar burung betina dapat berkamuflase dengan aman saat mengerami telur dan merawat anak di sarang.'
                    ]
                ],
                [
                    'judul' => 'Bab III. Ritual Tarian Kawin & Peran Ekologis',
                    'isi' => [
                        'Cenderawasih dikenal luas karena ritual pertunjukan kawin (courtship display) yang sangat kompleks dan memukau. Pada pagi hari, burung jantan berkumpul di dahan pohon tertentu (arena lek), mengeluarkan suara panggilan nyaring, lalu mengembangkan bulu-bulu hiasnya sembari menari dengan gerakan akrobatik untuk menarik perhatian betina.',
                        'Di ekosistem hutan hujan tropis Papua, burung ini berperan penting sebagai agen pemencar biji (seed disperser) karena makanan utamanya berupa buah-buahan hutan yang berdaging, selain juga memangsa serangga, laba-laba, dan nektar bunga.'
                    ]
                ],
                [
                    'judul' => 'Bab IV. Perlindungan Hukum & Pelestarian',
                    'isi' => [
                        'Pada masa lalu, perdagangan bulu Cenderawasih untuk hiasan topi dan cenderamata sempat mengancam kelestarian populasi burung ini di alam liar. Selain perburuan, pembukaan hutan dataran rendah tempat pohon-pohon arena tari mereka berada juga menjadi ancaman serius.',
                        'Seluruh spesies burung dari famili Paradisaeidae di Indonesia kini dilindungi sepenuhnya berdasarkan Undang-Undang Nomor 5 Tahun 1990 dan Peraturan Menteri LHK Nomor P.106 Tahun 2018. Pelestarian berbasis masyarakat adat di Papua juga terus diperkuat melalui pengembangan ekowisata pengamatan burung (birdwatching) yang menjaga hutan tetap lestari sekaligus memberi manfaat ekonomi bagi warga lokal.'
                    ]
                ]
            ]
        ],
        'buah-merah' => [
            'nama' => 'Buah Merah',
            'ilmiah' => 'Pandanus conoideus',
            'pulau' => 'Papua',
            'kategori' => 'FLORA',
            'status' => 'Flora Endemik Nusantara (Plasma Nutfah Khas Papua)',
            'gambar' => 'images/BuahMerahBG1.jpg',
            'taksonomi' => [
                'Kingdom' => 'Plantae',
                'Divisi' => 'Tracheophyta',
                'Kelas' => 'Liliopsida',
                'Ordo' => 'Pandanales',
                'Famili' => 'Pandanaceae',
                'Genus' => 'Pandanus',
                'Spesies' => 'Pandanus conoideus'
            ],
            'bab' => [
                [
                    'judul' => 'Bab I. Mengenal Tumbuhan Khas Pegunungan Papua',
                    'isi' => [
                        'Buah Merah (Pandanus conoideus) adalah tumbuhan endemik dari keluarga pandan-pandanan (Pandanaceae) yang tumbuh subur di tanah Papua dan Papua Nugini. Masyarakat asli Papua di kawasan Lembah Baliem, Wamena, menyebut tumbuhan ini dengan nama lokal "Kuansu".',
                        'Sejak ratusan tahun lalu, Buah Merah telah menjadi bagian tak terpisahkan dari tradisi pangan, upacara adat bakar batu, serta pengobatan tradisional masyarakat pegunungan tengah Papua.'
                    ]
                ],
                [
                    'judul' => 'Bab II. Ciri Morfologi Pohon & Buah',
                    'isi' => [
                        'Secara fisik, pohon Buah Merah menyerupai tanaman pandan raksasa dengan tinggi batang mencapai 10 hingga 16 meter yang ditopang oleh sistem akar tunjang (prop roots) yang kokoh di bagian bawah untuk menopang berat tajuknya. Daunnya berbentuk pita panjang meruncing dengan deretan duri-duri kecil tajam di sepanjang tepi dan ibu tulang daun bagian bawah.',
                        'Buahnya berbentuk silindris lonjong memanjang dengan ujung tumpul, berukuran panjang antara 55 hingga 100 cm dengan diameter 10 hingga 15 cm dan berat mencapai 2 hingga 3 kg per buah. Saat matang, kulit buahnya berwarna merah marun terang mengilap (meski terdapat pula varietas lokal yang berwarna kuning atau cokelat kemerahan).'
                    ]
                ],
                [
                    'judul' => 'Bab III. Habitat & Persebaran Ekologis',
                    'isi' => [
                        'Pandanus conoideus tumbuh alami maupun dibudidayakan secara tradisional pada berbagai ketinggian, mulai dari dataran rendah lembap hingga kawasan lembah dan lereng pegunungan pada ketinggian 2.300 meter di atas permukaan laut, seperti di Jayawijaya, Tolikara, Yahukimo, Manokwari, hingga Nabire.',
                        'Tumbuhan ini menyukai tanah yang gembur, lembap, kaya bahan organik, dan memiliki curah hujan yang merata sepanjang tahun.'
                    ]
                ],
                [
                    'judul' => 'Bab IV. Kandungan Nutrisi & Nilai Konservasi',
                    'isi' => [
                        'Penelitian fitokimia modern mengungkap bahwa ekstrak minyak Buah Merah mengandung senyawa antioksidan alami dalam kadar yang sangat tinggi, di antaranya beta-karoten (provitamin A), tokoferol (vitamin E), asam oleat, asam linoleat, serta flavonoid. Kandungan ini berperan membantu menangkal radikal bebas dan menjaga daya tahan tubuh.',
                        'Sebagai plasma nutfah endemik Indonesia, pelestarian keanekaragaman varietas Buah Merah di Papua menjadi sangat penting untuk menjaga ketahanan pangan lokal, kearifan tradisional masyarakat adat, serta potensi pengembangan fitofarmaka nasional di masa depan.'
                    ]
                ]
            ]
        ],
    ];

    abort_if(!isset($spesiesList[$slug]), 404);

    return view('pages.detail-spesies', [
        'spesies' => $spesiesList[$slug],
        'slug' => $slug
    ]);
});

Route::get('/tutorial-aplikasi', function () {
    return view('pages.tutorial-aplikasi');
});

Route::view('/contact', 'pages.contact');

// Routing Autentikasi Web (Login, Register & Logout)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman Progres Story & Kuis (Wajib Login)
Route::get('/data-flora-fauna', [ProgresController::class, 'index'])
    ->name('data.flora-fauna')
    ->middleware('auth');