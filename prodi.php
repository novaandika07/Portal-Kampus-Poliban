<?php
// prodi.php
require_once __DIR__ . '/data/kampus_data.php';

$page_title = "Daftar & Detail Program Studi — Politeknik Negeri Banjarmasin";
$current_page = "prodi";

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
                <span class="text-on-deep-navy/90">Akademik</span>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
                <span class="font-label text-warm-gold font-medium">Program Studi</span>
            </nav>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <h1 class="font-headline text-3xl sm:text-headline-lg text-on-deep-navy font-bold text-balance">
                        Daftar &amp; Detail Program Studi
                    </h1>
                    <p class="font-body text-body-md text-on-deep-navy/85 text-pretty">
                        Jelajahi pilihan program pendidikan vokasi jenjang Diploma Tiga (D3) dan Sarjana Terapan (D4) yang dirancang bersama mitra industri untuk lulusan siap kerja.
                    </p>
                </div>
                <span class="inline-flex self-start md:self-auto items-center px-3.5 py-1.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm font-semibold shrink-0">
                    24+ Program Studi Terakreditasi
                </span>
            </div>
        </div>
    </section>

    <!-- 2. Katalog Program Studi & Filter Jenjang -->
    <section id="katalog-prodi" class="py-section-md bg-light-surface-low">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
            <!-- Filter Bar -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-gutter-md pb-gutter-md border-b border-light-outline-variant">
                <div class="flex flex-col gap-gutter-xs">
                    <h2 class="font-headline text-2xl sm:text-headline-md text-light-on-surface font-bold">Katalog Program Studi</h2>
                    <p class="font-body text-body-sm text-light-on-surface-variant">Pilih jenjang pendidikan untuk menyaring program studi yang sesuai dengan minat Anda.</p>
                </div>

                <!-- Interactive Filter Buttons -->
                <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter Jenjang Program Studi">
                    <button 
                        id="filter-all" 
                        type="button" 
                        onclick="filterProdi('all')" 
                        class="filter-btn active-filter px-4 py-2 rounded-full font-label text-label-lg font-semibold bg-deep-navy text-on-deep-navy transition-colors duration-state-change"
                    >
                        Semua
                    </button>
                    <button 
                        id="filter-d3" 
                        type="button" 
                        onclick="filterProdi('d3')" 
                        class="filter-btn px-4 py-2 rounded-full font-label text-label-lg font-semibold bg-light-surface text-light-on-surface border border-light-outline-variant hover:border-warm-gold transition-colors duration-state-change"
                    >
                        D3
                    </button>
                    <button 
                        id="filter-d4" 
                        type="button" 
                        onclick="filterProdi('d4')" 
                        class="filter-btn px-4 py-2 rounded-full font-label text-label-lg font-semibold bg-light-surface text-light-on-surface border border-light-outline-variant hover:border-warm-gold transition-colors duration-state-change"
                    >
                        D4 / Sarjana Terapan
                    </button>
                </div>
            </div>

            <!-- Grid Katalog Program Studi -->
            <div id="prodi-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                <?php foreach ($program_studi as $prodi): ?>
                    <article 
                        data-jenjang="<?= strtolower($prodi['jenjang']) ?>" 
                        class="prodi-card h-full bg-light-surface rounded-md border border-light-outline-variant p-gutter-lg shadow-sm hover:shadow-md transition-all duration-state-change flex flex-col justify-between gap-gutter-md"
                    >
                        <div class="flex flex-col gap-gutter-sm">
                            <header class="flex flex-col gap-gutter-sm">
                                <span class="inline-flex self-start items-center px-3 py-1 rounded-full <?= htmlspecialchars($prodi['badge_class']) ?> font-label text-label-sm font-semibold">
                                    <?= htmlspecialchars($prodi['jenjang_badge']) ?>
                                </span>
                                <h3 class="font-title text-title-lg text-light-on-surface font-bold">
                                    <?= htmlspecialchars($prodi['nama']) ?>
                                </h3>
                            </header>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                <?= htmlspecialchars($prodi['deskripsi']) ?>
                            </p>
                        </div>
                        <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between gap-gutter-sm">
                            <span class="font-body text-body-sm text-light-outline font-medium">Akreditasi <?= htmlspecialchars($prodi['akreditasi']) ?></span>
                            <a href="#sorotan-prodi" class="inline-flex items-center gap-gutter-xs font-label text-label-lg font-semibold text-light-primary hover:text-warm-gold transition-colors duration-state-change group">
                                <span>Detail Prodi</span>
                                <span class="material-symbols-outlined text-title-md transition-transform group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                            </a>
                        </footer>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 3. Sorotan Detail Prodi Unggulan -->
    <section id="sorotan-prodi" class="py-section-lg bg-light-surface border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-light-on-secondary-container bg-light-secondary-container font-semibold self-start px-3 py-1 rounded-full">
                    Sorotan Program Studi Unggulan
                </span>
                <h2 class="font-headline text-2xl sm:text-headline-lg text-light-on-surface font-bold">
                    D4 • Teknologi Rekayasa Komputer
                </h2>
            </div>

            <div class="bg-light-surface-low rounded-md border border-light-outline-variant p-gutter-lg sm:p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
                <!-- Left: Deskripsi & Profil Lulusan (7 cols) -->
                <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                    <div class="flex flex-col gap-gutter-sm">
                        <h3 class="font-title text-title-lg text-light-on-surface font-bold">Deskripsi Program Studi</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty leading-relaxed">
                            Program Studi Sarjana Terapan Teknologi Rekayasa Komputer dirancang dengan komposisi 60% praktik laboratorium dan proyek industri serta 40% teori terapan. Mahasiswa dibekali kompetensi merancang infrastruktur jaringan komputer, sistem Internet of Things (IoT), keamanan siber, dan komputasi awan skala industri.
                        </p>
                    </div>

                    <!-- Quick Facts Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-gutter-md bg-light-surface rounded-md border border-light-outline-variant p-gutter-md shadow-sm">
                        <div class="flex flex-col">
                            <span class="font-label text-label-sm text-light-outline">Masa Studi</span>
                            <span class="font-title text-title-md text-light-on-surface font-bold tabular-nums">4 Tahun (8 Semester)</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-label text-label-sm text-light-outline">Gelar Lulusan</span>
                            <span class="font-title text-title-md text-light-on-surface font-bold">S.Tr.Kom.</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-label text-label-sm text-light-outline">Akreditasi</span>
                            <span class="font-title text-title-md text-light-on-surface font-bold">Unggul (BAN-PT)</span>
                        </div>
                    </div>

                    <!-- Profil Lulusan -->
                    <div class="flex flex-col gap-gutter-sm">
                        <h3 class="font-title text-title-lg text-light-on-surface font-bold">Profil &amp; Keunggulan Lulusan</h3>
                        <ul class="flex flex-col gap-gutter-sm">
                            <li class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-title-md text-warm-gold shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">Mampu merancang, mengimplementasikan, dan mengamankan arsitektur jaringan komputer skala enterprise.</span>
                            </li>
                            <li class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-title-md text-warm-gold shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">Terampil mengembangkan perangkat keras tertanam dan solusi otomasi berbasis Internet of Things (IoT).</span>
                            </li>
                            <li class="flex items-start gap-gutter-sm">
                                <span class="material-symbols-outlined text-title-md text-warm-gold shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">Memiliki sertifikasi kompetensi BNSP serta sertifikasi industri global (Cisco CCNA, MikroTik, AWS Cloud).</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Right: Prospek Karir & CTA Box (5 cols) -->
                <div class="lg:col-span-5 flex flex-col justify-between gap-gutter-lg bg-light-surface rounded-md border border-light-outline-variant p-gutter-lg shadow-sm">
                    <div class="flex flex-col gap-gutter-md">
                        <h3 class="font-title text-title-lg text-light-on-surface font-bold">Prospek Karir</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant">
                            Lulusan program studi ini terserap luas di sektor perbankan, telekomunikasi, BUMN, dan perusahaan teknologi nasional maupun multinasional:
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
                            <div class="p-gutter-sm rounded-md bg-light-surface-low border border-light-outline-variant flex items-center gap-gutter-xs">
                                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">hub</span>
                                <span class="font-label text-label-sm text-light-on-surface font-medium">Network Engineer</span>
                            </div>
                            <div class="p-gutter-sm rounded-md bg-light-surface-low border border-light-outline-variant flex items-center gap-gutter-xs">
                                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">security</span>
                                <span class="font-label text-label-sm text-light-on-surface font-medium">Cybersecurity Analyst</span>
                            </div>
                            <div class="p-gutter-sm rounded-md bg-light-surface-low border border-light-outline-variant flex items-center gap-gutter-xs">
                                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">memory</span>
                                <span class="font-label text-label-sm text-light-on-surface font-medium">IoT Systems Engineer</span>
                            </div>
                            <div class="p-gutter-sm rounded-md bg-light-surface-low border border-light-outline-variant flex items-center gap-gutter-xs">
                                <span class="material-symbols-outlined text-title-md text-light-primary" aria-hidden="true">cloud</span>
                                <span class="font-label text-label-sm text-light-on-surface font-medium">Cloud Architect</span>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Box -->
                    <div class="bg-deep-navy text-on-deep-navy rounded-md p-gutter-lg flex flex-col gap-gutter-md">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-title text-title-md text-on-deep-navy font-bold">Tertarik dengan Program Studi Ini?</span>
                            <span class="font-body text-body-sm text-on-deep-navy/80">
                                Daftarkan diri Anda sekarang melalui jalur Penerimaan Mahasiswa Baru (PMB) 2026/2027.
                            </span>
                        </div>
                        <a href="pmb.php" class="inline-flex items-center justify-center gap-gutter-sm px-6 py-3 rounded-md bg-warm-gold text-on-warm-gold font-label text-label-lg font-semibold shadow-sm hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-warm-gold transition-all duration-state-change">
                            <span>Daftar Sekarang</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Client-side script untuk filter jenjang prodi -->
<script>
function filterProdi(jenjang) {
    const cards = document.querySelectorAll('.prodi-card');
    const buttons = document.querySelectorAll('.filter-btn');

    // Update styling tombol filter
    buttons.forEach(btn => {
        btn.classList.remove('bg-deep-navy', 'text-on-deep-navy');
        btn.classList.add('bg-light-surface', 'text-light-on-surface', 'border', 'border-light-outline-variant');
    });

    const activeBtn = document.getElementById('filter-' + jenjang);
    if (activeBtn) {
        activeBtn.classList.remove('bg-light-surface', 'text-light-on-surface', 'border', 'border-light-outline-variant');
        activeBtn.classList.add('bg-deep-navy', 'text-on-deep-navy');
    }

    // Filter kartu prodi
    cards.forEach(card => {
        const cardJenjang = card.getAttribute('data-jenjang');
        if (jenjang === 'all' || cardJenjang === jenjang) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

<?php require_once __DIR__ . '/components/footer.php'; ?>
