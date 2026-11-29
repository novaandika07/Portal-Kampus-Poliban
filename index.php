<?php
// index.php
require_once __DIR__ . '/data/kampus_data.php';

$page_title = "Beranda — Politeknik Negeri Banjarmasin";
$current_page = "beranda";

require_once __DIR__ . '/components/header.php';
require_once __DIR__ . '/components/navbar.php';
?>

<main class="flex-1">
    <!-- 1. Full-Width Hero Section -->
    <section class="relative overflow-hidden bg-deep-navy">
        <!-- Background Hero Image with Dark Gradient Overlay -->
        <img 
            src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1920&q=80" 
            alt="Gedung kampus Politeknik Negeri Banjarmasin" 
            class="absolute inset-0 w-full h-full object-cover object-center opacity-30"
        >
        <div class="absolute inset-0 bg-gradient-to-r from-deep-navy/95 via-deep-navy/80 to-deep-navy/40" aria-hidden="true"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-page-margin pt-20 pb-28 md:pt-24 md:pb-32">
            <div class="max-w-2xl flex flex-col gap-gutter-lg">
                <!-- Status Badge -->
                <span class="inline-flex self-start items-center px-3.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm font-medium">
                    Penerimaan Mahasiswa Baru 2026/2027 Dibuka
                </span>

                <!-- Display Headline -->
                <h1 class="font-display text-3xl sm:text-4xl lg:text-display-lg text-on-deep-navy font-extrabold leading-tight tracking-tight text-balance">
                    Membangun Generasi Inovatif &amp; Berdaya Saing Global
                </h1>

                <!-- Body Text -->
                <p class="font-body text-body-md sm:text-body-lg text-on-deep-navy/90 max-w-prose text-pretty">
                    Pendidikan tinggi vokasi terkemuka di Kalimantan Selatan yang memadukan kurikulum berbasis industri, riset terapan, dan teknologi modern untuk mencetak lulusan siap kerja.
                </p>

                <!-- Dual CTA Buttons -->
                <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
                    <a href="pmb.php" class="inline-flex items-center justify-center gap-gutter-sm px-6 py-3.5 rounded-md bg-warm-gold text-on-warm-gold font-label text-label-lg font-semibold shadow-sm hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm-gold active:scale-95 transition-all duration-state-change ease-state-change">
                        <span>Daftar Sekarang</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>

                    <a href="prodi.php" class="inline-flex items-center justify-center gap-gutter-sm px-6 py-3.5 rounded-md border border-on-deep-navy/40 bg-deep-navy/50 text-on-deep-navy font-label text-label-lg font-semibold hover:bg-deep-navy/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-on-deep-navy transition-all duration-state-change ease-state-change">
                        <span>Lihat Program Studi</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Floating 4-Column Featured Stats Bar -->
    <section aria-label="Statistik Unggulan Kampus" class="relative z-20 -mt-10 sm:-mt-14 max-w-7xl mx-auto px-page-margin">
        <div class="bg-light-surface rounded-md border border-light-outline-variant shadow-xl grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-light-outline-variant">
            <!-- Stat 1 -->
            <div class="p-gutter-lg flex items-center gap-gutter-md">
                <div class="w-12 h-12 rounded-md bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">workspace_premium</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline text-title-lg text-light-on-surface font-bold">Akreditasi Unggul</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Institusi BAN-PT</span>
                </div>
            </div>

            <!-- Stat 2 -->
            <div class="p-gutter-lg flex items-center gap-gutter-md">
                <div class="w-12 h-12 rounded-md bg-light-surface-low text-light-primary flex items-center justify-center shrink-0 border border-light-outline-variant">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">school</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline text-headline-md text-light-on-surface font-bold tabular-nums">24+</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Program Studi</span>
                </div>
            </div>

            <!-- Stat 3 -->
            <div class="p-gutter-lg flex items-center gap-gutter-md">
                <div class="w-12 h-12 rounded-md bg-light-surface-low text-light-primary flex items-center justify-center shrink-0 border border-light-outline-variant">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">work</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline text-headline-md text-light-on-surface font-bold tabular-nums">96%</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Serapan Kerja</span>
                </div>
            </div>

            <!-- Stat 4 -->
            <div class="p-gutter-lg flex items-center gap-gutter-md">
                <div class="w-12 h-12 rounded-md bg-light-surface-low text-light-primary flex items-center justify-center shrink-0 border border-light-outline-variant">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">handshake</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline text-headline-md text-light-on-surface font-bold tabular-nums">120+</span>
                    <span class="font-body text-body-sm text-light-on-surface-variant">Mitra Industri</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Program Studi Unggulan Section -->
    <section class="py-section-lg bg-light-surface">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm max-w-2xl">
                    <h2 class="font-headline text-2xl sm:text-headline-lg text-light-on-surface font-bold">Program Studi Unggulan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                        Pilihan program pendidikan vokasi yang dirancang bersama mitra industri untuk membekali mahasiswa dengan keahlian terapan dan sertifikasi kompetensi.
                    </p>
                </div>
                <a href="prodi.php" class="inline-flex items-center gap-gutter-xs font-label text-label-lg font-semibold text-light-primary hover:text-warm-gold transition-colors duration-state-change ease-state-change shrink-0 group">
                    <span>Jelajahi 24+ Program Studi</span>
                    <span class="material-symbols-outlined text-title-md transition-transform group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <!-- Prodi Grid (Foreach dari data) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                <?php foreach ($program_studi as $prodi): ?>
                    <article class="h-full bg-light-surface rounded-md border border-light-outline-variant p-gutter-lg shadow-sm hover:shadow-md transition-shadow duration-state-change ease-state-change flex flex-col justify-between gap-gutter-md">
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
                        <footer class="pt-gutter-sm border-t border-light-outline-variant flex items-center justify-between">
                            <span class="font-body text-body-sm text-light-outline">Akreditasi <?= htmlspecialchars($prodi['akreditasi']) ?></span>
                            <a href="<?= htmlspecialchars($prodi['link']) ?>" class="inline-flex items-center gap-gutter-xs font-label text-label-lg font-semibold text-light-primary hover:text-warm-gold transition-colors duration-state-change ease-state-change group">
                                <span>Detail Prodi</span>
                                <span class="material-symbols-outlined text-title-md transition-transform group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                            </a>
                        </footer>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 4. Berita & Agenda Kampus Section -->
    <section class="py-section-lg bg-light-surface-low border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-page-margin flex flex-col gap-gutter-xl">
            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                    <h2 class="font-headline text-2xl sm:text-headline-lg text-light-on-surface font-bold">Berita &amp; Agenda Kampus</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant">
                        Informasi terkini seputar prestasi mahasiswa, riset terapan, dan jadwal kegiatan akademik Poliban.
                    </p>
                </div>
                <a href="berita.php" class="inline-flex items-center gap-gutter-xs font-label text-label-lg font-semibold text-light-primary hover:text-warm-gold transition-colors duration-state-change ease-state-change shrink-0 group">
                    <span>Lihat Semua Berita</span>
                    <span class="material-symbols-outlined text-title-md transition-transform group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <!-- Content Grid (7 cols Berita Utama + 5 cols Agenda) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-stretch">
                <!-- Left: Featured News Card (7 cols) -->
                <?php $featured_news = $berita[0]; ?>
                <div class="lg:col-span-7 flex">
                    <article class="w-full bg-light-surface rounded-md border border-light-outline-variant shadow-sm overflow-hidden flex flex-col">
                        <div class="relative h-64 sm:h-72 w-full overflow-hidden bg-light-surface-container">
                            <img 
                                src="<?= htmlspecialchars($featured_news['gambar']) ?>" 
                                alt="<?= htmlspecialchars($featured_news['judul']) ?>" 
                                class="w-full h-full object-cover transition-transform duration-300 hover:scale-105"
                            >
                        </div>
                        <div class="p-gutter-lg flex-1 flex flex-col justify-between gap-gutter-md">
                            <div class="flex flex-col gap-gutter-sm">
                                <div class="flex items-center gap-gutter-md">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full <?= htmlspecialchars($featured_news['kategori_badge']) ?> font-label text-label-sm font-semibold">
                                        <?= htmlspecialchars($featured_news['kategori']) ?>
                                    </span>
                                    <span class="font-body text-body-sm text-light-outline tabular-nums">
                                        <?= htmlspecialchars($featured_news['tanggal']) ?>
                                    </span>
                                </div>
                                <h3 class="font-headline text-xl sm:text-headline-md text-light-on-surface font-bold text-balance leading-snug">
                                    <?= htmlspecialchars($featured_news['judul']) ?>
                                </h3>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                    <?= htmlspecialchars($featured_news['ringkasan']) ?>
                                </p>
                            </div>
                            <div class="pt-gutter-sm">
                                <a href="<?= htmlspecialchars($featured_news['link']) ?>" class="inline-flex items-center gap-gutter-xs font-label text-label-lg font-semibold text-light-primary hover:text-warm-gold transition-colors duration-state-change ease-state-change group">
                                    <span>Baca Selengkapnya</span>
                                    <span class="material-symbols-outlined text-title-md transition-transform group-hover:translate-x-1" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- Right: Agenda Kampus Terdekat (5 cols) -->
                <div class="lg:col-span-5 flex flex-col justify-between gap-gutter-md">
                    <div class="flex flex-col gap-gutter-md">
                        <h3 class="font-title text-title-lg text-light-on-surface font-bold">Agenda Kampus Terdekat</h3>

                        <?php 
                        // Ambil 3 agenda pertama
                        $agenda_list = array_slice($agenda, 0, 3);
                        foreach ($agenda_list as $item): 
                        ?>
                            <a href="<?= htmlspecialchars($item['link']) ?>" class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-md shadow-sm hover:border-warm-gold transition-colors duration-state-change ease-state-change flex items-center gap-gutter-md group">
                                <div class="flex flex-col items-center justify-center w-16 h-16 rounded-md bg-deep-navy shrink-0 group-hover:bg-warm-gold transition-colors">
                                    <span class="font-title text-title-lg text-on-deep-navy font-bold tabular-nums group-hover:text-on-warm-gold">
                                        <?= htmlspecialchars($item['tanggal_hari']) ?>
                                    </span>
                                    <span class="font-label text-label-sm text-warm-gold font-bold group-hover:text-on-warm-gold">
                                        <?= htmlspecialchars($item['tanggal_bulan']) ?>
                                    </span>
                                </div>
                                <div class="flex flex-col gap-gutter-xs">
                                    <h4 class="font-title text-title-md text-light-on-surface font-semibold group-hover:text-warm-gold transition-colors">
                                        <?= htmlspecialchars($item['judul']) ?>
                                    </h4>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">
                                        <?= htmlspecialchars($item['lokasi']) ?>
                                    </p>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <!-- Quick PMB Callout Box -->
                    <div class="bg-deep-navy text-on-deep-navy rounded-md p-gutter-lg flex items-center justify-between gap-gutter-md mt-2">
                        <div class="flex flex-col gap-gutter-xs">
                            <span class="font-title text-title-md text-on-deep-navy font-bold">Pendaftaran PMB 2026/2027</span>
                            <span class="font-body text-body-sm text-on-deep-navy/80">Cek jadwal lengkap dan alur seleksi masuk Poliban.</span>
                        </div>
                        <a href="pmb.php" class="inline-flex items-center justify-center px-4 py-2 rounded-md bg-warm-gold text-on-warm-gold font-label text-label-lg font-semibold shrink-0 hover:opacity-90 transition-colors duration-state-change">
                            <span>Jadwal PMB</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/components/footer.php'; ?>
