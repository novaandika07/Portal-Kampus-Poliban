<?php
// berita.php
require_once __DIR__ . '/data/kampus_data.php';

$page_title = "Berita & Agenda Kampus — Politeknik Negeri Banjarmasin";
$current_page = "berita";

require_once __DIR__ . '/components/header.php';
require_once __DIR__ . '/components/navbar.php';
?>

<main class="flex-1">
    <!-- 1. Page Header Banner -->
    <section class="bg-deep-navy text-on-deep-navy py-12 border-b border-on-deep-navy/10">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-md">
            <!-- Breadcrumb Navigation -->
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-xs text-on-deep-navy/75 text-body-sm">
                <a href="index.php" class="hover:text-warm-gold transition-colors duration-state-change">Beranda</a>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
                <span class="font-label text-warm-gold font-medium">Berita &amp; Agenda Kampus</span>
            </nav>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <h1 class="font-headline text-3xl sm:text-headline-lg text-on-deep-navy font-bold text-balance">
                        Berita &amp; Agenda Kampus
                    </h1>
                    <p class="font-body text-body-md text-on-deep-navy/85 text-pretty">
                        Kabar terbaru seputar prestasi mahasiswa, kerja sama industri, kegiatan akademik, serta jadwal agenda resmi Politeknik Negeri Banjarmasin.
                    </p>
                </div>
                <span class="inline-flex self-start md:self-auto items-center px-3.5 py-1.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm font-semibold shrink-0">
                    Pusat Informasi Kampus
                </span>
            </div>
        </div>
    </section>

    <!-- 2. Main Content Grid (8 cols Berita + 4 cols Sidebar Agenda) -->
    <section id="berita-terbaru" class="py-section-md bg-light-surface-low">
        <div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

            <!-- Left Column: Featured News & News Grid (8 cols) -->
            <div class="lg:col-span-8 flex flex-col gap-gutter-xl">

                <!-- Featured News Article -->
                <?php $featured = $berita[0]; ?>
                <article id="detail-berita-utama" class="bg-light-surface rounded-md border border-light-outline-variant shadow-sm overflow-hidden flex flex-col">
                    <div class="relative h-72 sm:h-80 w-full overflow-hidden bg-light-surface-container">
                        <img 
                            src="<?= htmlspecialchars($featured['gambar']) ?>" 
                            alt="<?= htmlspecialchars($featured['judul']) ?>" 
                            class="w-full h-full object-cover transition-transform duration-300 hover:scale-105"
                        >
                    </div>
                    <div class="p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-md">
                        <div class="flex flex-wrap items-center gap-gutter-md">
                            <span class="inline-flex items-center px-3 py-1 rounded-full <?= htmlspecialchars($featured['kategori_badge']) ?> font-label text-label-sm font-semibold">
                                Berita Utama • <?= htmlspecialchars($featured['kategori']) ?>
                            </span>
                            <span class="font-body text-body-sm text-light-outline tabular-nums">
                                <?= htmlspecialchars($featured['tanggal']) ?>
                            </span>
                        </div>
                        <h2 class="font-headline text-2xl sm:text-headline-md text-light-on-surface font-bold text-balance leading-snug">
                            <?= htmlspecialchars($featured['judul']) ?>
                        </h2>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty leading-relaxed">
                            <?= htmlspecialchars($featured['ringkasan']) ?>
                        </p>
                        <div class="pt-gutter-xs">
                            <a href="#detail-berita-utama" class="inline-flex items-center gap-gutter-xs font-label text-label-lg font-semibold text-light-primary hover:text-warm-gold transition-colors duration-state-change group">
                                <span>Baca Artikel Lengkap</span>
                                <span class="material-symbols-outlined text-title-md transition-transform group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </article>

                <!-- Category Filter Bar -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md pb-gutter-sm border-b border-light-outline-variant">
                    <h2 class="font-headline text-2xl sm:text-headline-md text-light-on-surface font-bold">Koleksi Berita Terkini</h2>
                    <div class="flex flex-wrap items-center gap-gutter-xs" role="group" aria-label="Filter Kategori Berita">
                        <button 
                            id="cat-all" 
                            type="button" 
                            onclick="filterBerita('all')" 
                            class="cat-filter-btn px-3.5 py-1.5 rounded-full font-label text-label-sm font-semibold bg-deep-navy text-on-deep-navy transition-colors duration-state-change"
                        >
                            Semua
                        </button>
                        <button 
                            id="cat-prestasi" 
                            type="button" 
                            onclick="filterBerita('prestasi')" 
                            class="cat-filter-btn px-3.5 py-1.5 rounded-full font-label text-label-sm font-semibold bg-light-surface text-light-on-surface border border-light-outline-variant hover:border-warm-gold transition-colors duration-state-change"
                        >
                            Prestasi
                        </button>
                        <button 
                            id="cat-akademik" 
                            type="button" 
                            onclick="filterBerita('akademik')" 
                            class="cat-filter-btn px-3.5 py-1.5 rounded-full font-label text-label-sm font-semibold bg-light-surface text-light-on-surface border border-light-outline-variant hover:border-warm-gold transition-colors duration-state-change"
                        >
                            Akademik
                        </button>
                        <button 
                            id="cat-kemahasiswaan" 
                            type="button" 
                            onclick="filterBerita('kemahasiswaan')" 
                            class="cat-filter-btn px-3.5 py-1.5 rounded-full font-label text-label-sm font-semibold bg-light-surface text-light-on-surface border border-light-outline-variant hover:border-warm-gold transition-colors duration-state-change"
                        >
                            Kemahasiswaan
                        </button>
                    </div>
                </div>

                <!-- News Grid (Foreach) -->
                <div id="berita-grid" class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg items-stretch">
                    <?php 
                    // Tampilkan berita mulai dari indeks ke-1 sampai seterusnya
                    $news_list = array_slice($berita, 1);
                    foreach ($news_list as $item): 
                    ?>
                        <article 
                            data-kategori="<?= htmlspecialchars($item['kategori_slug']) ?>" 
                            class="berita-card h-full bg-light-surface rounded-md border border-light-outline-variant shadow-sm hover:shadow-md transition-all duration-state-change overflow-hidden flex flex-col justify-between"
                        >
                            <div class="h-48 w-full overflow-hidden bg-light-surface-container">
                                <img 
                                    src="<?= htmlspecialchars($item['gambar']) ?>" 
                                    alt="<?= htmlspecialchars($item['judul']) ?>" 
                                    class="w-full h-full object-cover transition-transform duration-300 hover:scale-105"
                                >
                            </div>
                            <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
                                <div class="flex flex-col gap-gutter-sm">
                                    <div class="flex items-center justify-between gap-gutter-sm">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full <?= htmlspecialchars($item['kategori_badge']) ?> font-label text-label-sm font-semibold">
                                            <?= htmlspecialchars($item['kategori']) ?>
                                        </span>
                                        <span class="font-body text-body-sm text-light-outline tabular-nums">
                                            <?= htmlspecialchars($item['tanggal']) ?>
                                        </span>
                                    </div>
                                    <h3 class="font-title text-title-lg text-light-on-surface font-bold text-balance leading-snug">
                                        <?= htmlspecialchars($item['judul']) ?>
                                    </h3>
                                    <p class="font-body text-body-sm text-light-on-surface-variant text-pretty line-clamp-3">
                                        <?= htmlspecialchars($item['ringkasan']) ?>
                                    </p>
                                </div>
                                <div class="pt-gutter-xs">
                                    <a href="#detail-berita-utama" class="inline-flex items-center gap-gutter-xs font-label text-label-lg font-semibold text-light-primary hover:text-warm-gold transition-colors duration-state-change group">
                                        <span>Baca Selengkapnya</span>
                                        <span class="material-symbols-outlined text-title-md transition-transform group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right Column: Sidebar Agenda & Pengumuman (4 cols) -->
            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <!-- Card 1: Agenda Kampus Terdekat -->
                <div class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
                    <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
                        <h2 class="font-title text-title-lg text-light-on-surface font-bold">Agenda Kampus Terdekat</h2>
                        <span class="material-symbols-outlined text-title-lg text-warm-gold" aria-hidden="true">calendar_month</span>
                    </div>

                    <div class="flex flex-col gap-gutter-md">
                        <?php foreach ($agenda as $ev): ?>
                            <div class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-md hover:border-warm-gold transition-colors duration-state-change flex items-center gap-gutter-md group">
                                <div class="flex flex-col items-center justify-center w-14 h-14 rounded-md bg-deep-navy shrink-0 group-hover:bg-warm-gold transition-colors">
                                    <span class="font-title text-title-md text-on-deep-navy font-bold tabular-nums group-hover:text-on-warm-gold">
                                        <?= htmlspecialchars($ev['tanggal_hari']) ?>
                                    </span>
                                    <span class="font-label text-label-sm text-warm-gold font-bold group-hover:text-on-warm-gold">
                                        <?= htmlspecialchars($ev['tanggal_bulan']) ?>
                                    </span>
                                </div>
                                <div class="flex flex-col gap-gutter-xs">
                                    <h3 class="font-title text-title-md text-light-on-surface font-semibold group-hover:text-warm-gold transition-colors leading-snug">
                                        <?= htmlspecialchars($ev['judul']) ?>
                                    </h3>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">
                                        <?= htmlspecialchars($ev['lokasi']) ?>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Card 2: Pengumuman Resmi -->
                <div class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm pb-gutter-sm border-b border-light-outline-variant">
                        <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">campaign</span>
                        <h2 class="font-title text-title-lg text-light-on-surface font-bold">Pengumuman Resmi</h2>
                    </div>
                    <ul class="flex flex-col gap-gutter-sm divide-y divide-light-outline-variant">
                        <li class="pt-gutter-xs flex flex-col gap-gutter-xs">
                            <a href="#" class="font-label text-label-lg font-semibold text-light-on-surface hover:text-warm-gold transition-colors">
                                Kalender Akademik Semester Genap 2026/2027
                            </a>
                            <span class="font-body text-body-sm text-light-outline">Bagian Akademik &amp; Kemahasiswaan Poliban</span>
                        </li>
                        <li class="pt-gutter-sm flex flex-col gap-gutter-xs">
                            <a href="#" class="font-label text-label-lg font-semibold text-light-on-surface hover:text-warm-gold transition-colors">
                                Panduan Pendaftaran Beasiswa KIP-Kuliah 2026
                            </a>
                            <span class="font-body text-body-sm text-light-outline">Unit Layanan Beasiswa &amp; Kesejahteraan Mahasiswa</span>
                        </li>
                    </ul>
                </div>

                <!-- Card 3: Quick PMB CTA Card -->
                <div class="bg-deep-navy text-on-deep-navy rounded-md p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
                    <h2 class="font-title text-title-lg text-on-deep-navy font-bold">Pendaftaran PMB 2026/2027</h2>
                    <p class="font-body text-body-sm text-on-deep-navy/80 text-pretty">
                        Daftarkan diri Anda secara daring dan pilih program studi unggulan Politeknik Negeri Banjarmasin.
                    </p>
                    <a href="pmb.php" class="inline-flex items-center justify-center gap-gutter-sm px-6 py-3 rounded-md bg-warm-gold text-on-warm-gold font-label text-label-lg font-semibold shadow-sm hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-warm-gold transition-all duration-state-change">
                        <span>Daftar Sekarang</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </aside>
        </div>
    </section>
</main>

<!-- Client-side script untuk filter kategori berita -->
<script>
function filterBerita(kategori) {
    const cards = document.querySelectorAll('.berita-card');
    const buttons = document.querySelectorAll('.cat-filter-btn');

    // Update styling tombol filter
    buttons.forEach(btn => {
        btn.classList.remove('bg-deep-navy', 'text-on-deep-navy');
        btn.classList.add('bg-light-surface', 'text-light-on-surface', 'border', 'border-light-outline-variant');
    });

    const activeBtn = document.getElementById('cat-' + kategori);
    if (activeBtn) {
        activeBtn.classList.remove('bg-light-surface', 'text-light-on-surface', 'border', 'border-light-outline-variant');
        activeBtn.classList.add('bg-deep-navy', 'text-on-deep-navy');
    }

    // Filter kartu berita
    cards.forEach(card => {
        const cardKategori = card.getAttribute('data-kategori');
        if (kategori === 'all' || cardKategori === kategori) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

<?php require_once __DIR__ . '/components/footer.php'; ?>
