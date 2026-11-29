<?php
// data/kampus_data.php

// 1. Program Studi (6 Program Studi Unggulan)
$program_studi = [
    [
        'id' => 'trk',
        'jenjang' => 'D4',
        'jenjang_badge' => 'D4 • Sarjana Terapan',
        'badge_class' => 'bg-light-secondary-container text-light-on-secondary-container',
        'nama' => 'Teknologi Rekayasa Komputer',
        'deskripsi' => 'Mempelajari arsitektur jaringan cerdas, sistem tertanam, keamanan siber, dan pengembangan perangkat lunak skala industri.',
        'akreditasi' => 'Unggul',
        'link' => 'prodi.php'
    ],
    [
        'id' => 'aks',
        'jenjang' => 'D4',
        'jenjang_badge' => 'D4 • Sarjana Terapan',
        'badge_class' => 'bg-light-secondary-container text-light-on-secondary-container',
        'nama' => 'Akuntansi Keuangan Syariah',
        'deskripsi' => 'Menyiapkan analis keuangan dan auditor syariah yang menguasai sistem pelaporan keuangan digital modern.',
        'akreditasi' => 'Baik Sekali',
        'link' => 'prodi.php'
    ],
    [
        'id' => 'sipil',
        'jenjang' => 'D3',
        'jenjang_badge' => 'D3 • Diploma Tiga',
        'badge_class' => 'bg-light-primary text-light-on-primary',
        'nama' => 'Teknik Sipil',
        'deskripsi' => 'Berfokus pada perencanaan struktur bangunan gedung, manajemen konstruksi lahan basah, serta rekayasa material.',
        'akreditasi' => 'Unggul',
        'link' => 'prodi.php'
    ],
    [
        'id' => 'bisdig',
        'jenjang' => 'D4',
        'jenjang_badge' => 'S1 Terapan / D4',
        'badge_class' => 'bg-light-secondary-container text-light-on-secondary-container',
        'nama' => 'Bisnis Digital',
        'deskripsi' => 'Mengintegrasikan strategi pemasaran digital, analitika data niaga, dan manajemen usaha rintisan berbasis teknologi.',
        'akreditasi' => 'Baik Sekali',
        'link' => 'prodi.php'
    ],
    [
        'id' => 'mesin',
        'jenjang' => 'D4',
        'jenjang_badge' => 'D4 • Sarjana Terapan',
        'badge_class' => 'bg-light-secondary-container text-light-on-secondary-container',
        'nama' => 'Teknik Mesin Produksi',
        'deskripsi' => 'Mengembangkan keahlian perancangan manufaktur presisi, pemodelan CAD/CAM, dan pemeliharaan mesin industri modern.',
        'akreditasi' => 'Unggul',
        'link' => 'prodi.php'
    ],
    [
        'id' => 'elektronika',
        'jenjang' => 'D3',
        'jenjang_badge' => 'D3 • Diploma Tiga',
        'badge_class' => 'bg-light-primary text-light-on-primary',
        'nama' => 'Teknik Elektronika',
        'deskripsi' => 'Mendalami otomasi industri, sistem kendali PLC, robotika terapan, serta pemeliharaan instrumentasi pabrik modern.',
        'akreditasi' => 'Unggul',
        'link' => 'prodi.php'
    ]
];

// 2. Berita Kampus (4 Berita Terkini)
$berita = [
    [
        'id' => 1,
        'kategori' => 'Prestasi & Inovasi',
        'kategori_slug' => 'prestasi',
        'kategori_badge' => 'bg-light-secondary-container text-light-on-secondary-container',
        'tanggal' => '24 November 2026',
        'judul' => 'Tim Robotik Poliban Raih Medali Emas pada Kompetisi Inovasi Vokasi Nasional 2026',
        'ringkasan' => 'Prototipe sistem otomasi pertanian lahan basah karya mahasiswa Jurusan Teknik Elektro dan Teknik Informatika berhasil mengungguli 48 tim perguruan tinggi vokasi dari seluruh Indonesia.',
        'gambar' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=1200&q=80',
        'link' => 'berita.php',
        'featured' => true
    ],
    [
        'id' => 2,
        'kategori' => 'Akademik',
        'kategori_slug' => 'akademik',
        'kategori_badge' => 'bg-light-primary text-light-on-primary',
        'tanggal' => '20 November 2026',
        'judul' => 'Poliban Jalin Kemitraan dengan 15 Perusahaan Energi dan Pertambangan',
        'ringkasan' => 'Kolaborasi ini membuka program magang industri bersertifikat dan penyelarasan kurikulum vokasi bagi mahasiswa tingkat akhir.',
        'gambar' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=800&q=80',
        'link' => 'berita.php',
        'featured' => false
    ],
    [
        'id' => 3,
        'kategori' => 'Kemahasiswaan',
        'kategori_slug' => 'kemahasiswaan',
        'kategori_badge' => 'bg-light-secondary-container text-light-on-secondary-container',
        'tanggal' => '16 November 2026',
        'judul' => 'Pekan Inovasi Mahasiswa Hadirkan 32 Karya Teknologi Tepat Guna',
        'ringkasan' => 'Badan Eksekutif Mahasiswa bersama inkubator bisnis kampus memamerkan produk inovasi teknologi kepada investor dan mitra industri lokal.',
        'gambar' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=800&q=80',
        'link' => 'berita.php',
        'featured' => false
    ],
    [
        'id' => 4,
        'kategori' => 'Prestasi',
        'kategori_slug' => 'prestasi',
        'kategori_badge' => 'bg-light-primary text-light-on-primary',
        'tanggal' => '11 November 2026',
        'judul' => 'Mahasiswa Teknik Sipil Juara 1 Desain Struktur Jembatan Lahan Basah',
        'ringkasan' => 'Tim Jurusan Teknik Sipil Poliban meraih peringkat pertama dalam kompetisi desain rancang bangun tahan korosi skala regional.',
        'gambar' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=800&q=80',
        'link' => 'berita.php',
        'featured' => false
    ]
];

// 3. Agenda Kampus (4 Agenda Mendatang)
$agenda = [
    [
        'id' => 1,
        'tanggal_hari' => '04',
        'tanggal_bulan' => 'DES',
        'judul' => 'Sosialisasi Jalur SNBP & SNBT Vokasi 2027',
        'lokasi' => 'Auditorium Gedung Utama • 09.00 WITA',
        'link' => 'berita.php'
    ],
    [
        'id' => 2,
        'tanggal_hari' => '12',
        'tanggal_bulan' => 'DES',
        'judul' => 'Poliban Career & Industry Expo 2026',
        'lokasi' => 'Gedung Serbaguna Poliban • 08.30 WITA',
        'link' => 'berita.php'
    ],
    [
        'id' => 3,
        'tanggal_hari' => '19',
        'tanggal_bulan' => 'DES',
        'judul' => 'Seminar Nasional Riset Terapan Kalimantan',
        'lokasi' => 'Aula Terpadu Lantai 3 • 10.00 WITA',
        'link' => 'berita.php'
    ],
    [
        'id' => 4,
        'tanggal_hari' => '12',
        'tanggal_bulan' => 'JAN',
        'judul' => 'Pembukaan Pendaftaran PMB Gelombang I',
        'lokasi' => 'Portal PMB Daring • 08.00 WITA',
        'link' => 'pmb.php'
    ]
];
