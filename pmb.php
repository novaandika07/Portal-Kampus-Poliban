<?php
// pmb.php
require_once __DIR__ . '/data/kampus_data.php';

$page_title = "Formulir Pendaftaran PMB — Politeknik Negeri Banjarmasin";
$current_page = "pmb";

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
                <span class="text-on-deep-navy/90">PMB 2026/2027</span>
                <span class="material-symbols-outlined text-body-md" aria-hidden="true">chevron_right</span>
                <span class="font-label text-warm-gold font-medium">Formulir Pendaftaran</span>
            </nav>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs max-w-2xl">
                    <h1 class="font-headline text-3xl sm:text-headline-lg text-on-deep-navy font-bold text-balance">
                        Formulir Pendaftaran Mahasiswa Baru
                    </h1>
                    <p class="font-body text-body-md text-on-deep-navy/85 text-pretty">
                        Lengkapi data diri, pilih jalur seleksi serta program studi tujuan, dan unggah dokumen persyaratan untuk mendaftar di Politeknik Negeri Banjarmasin.
                    </p>
                </div>
                <span class="inline-flex self-start md:self-auto items-center px-3.5 py-1.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm font-semibold shrink-0">
                    Tahun Akademik 2026/2027
                </span>
            </div>
        </div>
    </section>

    <!-- 2. Main Form & Sidebar Section -->
    <section id="formulir-pmb" class="py-section-md bg-light-surface-low">
        <div class="max-w-7xl mx-auto px-page-margin grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

            <!-- Left Column: Registration Form (8 cols) -->
            <div class="lg:col-span-8 flex flex-col gap-gutter-lg">

                <!-- Success Banner (Hidden by default, shown upon submit) -->
                <div id="submit-success" class="hidden bg-light-surface rounded-md border-2 border-warm-gold p-gutter-lg shadow-md flex items-start gap-gutter-md transition-all" role="status">
                    <div class="w-12 h-12 rounded-full bg-warm-gold text-on-warm-gold flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-2xl" aria-hidden="true">check_circle</span>
                    </div>
                    <div class="flex flex-col gap-gutter-xs">
                        <h2 class="font-title text-title-lg text-light-on-surface font-bold">Pendaftaran Berhasil Dikirim!</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">
                            Nomor Registrasi Anda: <strong class="font-bold text-light-primary tabular-nums">PMB-2026-08412</strong>. Bukti pendaftaran dan panduan tahapan seleksi berikutnya telah dikirimkan ke email Anda.
                        </p>
                    </div>
                </div>

                <!-- Form Card -->
                <form id="pmb-form" onsubmit="handlePmbSubmit(event)" class="bg-light-surface rounded-md border border-light-outline-variant shadow-sm p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-xl">

                    <!-- Step Progress Strip -->
                    <div class="grid grid-cols-3 gap-gutter-md pb-gutter-lg border-b border-light-outline-variant">
                        <div class="flex items-center gap-gutter-sm">
                            <span class="w-7 h-7 rounded-full bg-deep-navy text-on-deep-navy font-label text-label-sm font-bold flex items-center justify-center shrink-0 tabular-nums">1</span>
                            <span class="font-label text-label-md sm:text-label-lg text-light-on-surface font-semibold">Data Diri</span>
                        </div>
                        <div class="flex items-center gap-gutter-sm">
                            <span class="w-7 h-7 rounded-full bg-deep-navy text-on-deep-navy font-label text-label-sm font-bold flex items-center justify-center shrink-0 tabular-nums">2</span>
                            <span class="font-label text-label-md sm:text-label-lg text-light-on-surface font-semibold">Program Studi</span>
                        </div>
                        <div class="flex items-center gap-gutter-sm">
                            <span class="w-7 h-7 rounded-full bg-deep-navy text-on-deep-navy font-label text-label-sm font-bold flex items-center justify-center shrink-0 tabular-nums">3</span>
                            <span class="font-label text-label-md sm:text-label-lg text-light-on-surface font-semibold">Unggah Berkas</span>
                        </div>
                    </div>

                    <!-- Step 1: Data Pribadi & Asal Sekolah -->
                    <fieldset class="flex flex-col gap-gutter-lg">
                        <legend class="font-headline text-xl sm:text-headline-md text-light-on-surface font-bold mb-2">
                            1. Data Pribadi &amp; Asal Sekolah
                        </legend>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                            <div class="md:col-span-2 flex flex-col gap-gutter-xs">
                                <label for="nama-lengkap" class="font-label text-label-lg text-light-on-surface font-semibold">
                                    Nama Lengkap (Sesuai KTP / Ijazah) <span class="text-light-error">*</span>
                                </label>
                                <input id="nama-lengkap" name="namaLengkap" type="text" required placeholder="Contoh: Muhammad Rizky Pratama" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-light-primary transition-colors">
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="nik" class="font-label text-label-lg text-light-on-surface font-semibold">
                                    Nomor Induk Kependudukan (NIK) <span class="text-light-error">*</span>
                                </label>
                                <input id="nik" name="nik" type="text" inputmode="numeric" maxlength="16" required placeholder="16 digit NIK" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md text-light-on-surface tabular-nums placeholder:text-light-outline focus:border-light-primary focus:ring-light-primary transition-colors">
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="nisn" class="font-label text-label-lg text-light-on-surface font-semibold">
                                    NISN <span class="text-light-error">*</span>
                                </label>
                                <input id="nisn" name="nisn" type="text" inputmode="numeric" maxlength="10" required placeholder="10 digit NISN" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md text-light-on-surface tabular-nums placeholder:text-light-outline focus:border-light-primary focus:ring-light-primary transition-colors">
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="tempat-lahir" class="font-label text-label-lg text-light-on-surface font-semibold">
                                    Tempat Lahir <span class="text-light-error">*</span>
                                </label>
                                <input id="tempat-lahir" name="tempatLahir" type="text" required placeholder="Contoh: Banjarmasin" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-light-primary transition-colors">
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="tanggal-lahir" class="font-label text-label-lg text-light-on-surface font-semibold">
                                    Tanggal Lahir <span class="text-light-error">*</span>
                                </label>
                                <input id="tanggal-lahir" name="tanggalLahir" type="date" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md text-light-on-surface tabular-nums focus:border-light-primary focus:ring-light-primary transition-colors">
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="email" class="font-label text-label-lg text-light-on-surface font-semibold">
                                    Email Aktif <span class="text-light-error">*</span>
                                </label>
                                <input id="email" name="email" type="email" required placeholder="nama@email.com" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-light-primary transition-colors">
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="no-wa" class="font-label text-label-lg text-light-on-surface font-semibold">
                                    Nomor WhatsApp Aktif <span class="text-light-error">*</span>
                                </label>
                                <input id="no-wa" name="noWa" type="tel" required placeholder="08xxxxxxxxxx" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md text-light-on-surface tabular-nums placeholder:text-light-outline focus:border-light-primary focus:ring-light-primary transition-colors">
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="asal-sekolah" class="font-label text-label-lg text-light-on-surface font-semibold">
                                    Asal Sekolah (SMA / SMK / MA) <span class="text-light-error">*</span>
                                </label>
                                <input id="asal-sekolah" name="asalSekolah" type="text" required placeholder="Contoh: SMKN 1 Banjarmasin" class="w-full rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-outline focus:border-light-primary focus:ring-light-primary transition-colors">
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="tahun-lulus" class="font-label text-label-lg text-light-on-surface font-semibold">
                                    Tahun Lulus <span class="text-light-error">*</span>
                                </label>
                                <select id="tahun-lulus" name="tahunLulus" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary transition-colors">
                                    <option value="2026">2026</option>
                                    <option value="2025">2025</option>
                                    <option value="2024">2024</option>
                                </select>
                            </div>
                        </div>
                    </fieldset>

                    <hr class="border-light-outline-variant">

                    <!-- Step 2: Jalur Seleksi & Pilihan Prodi -->
                    <fieldset class="flex flex-col gap-gutter-lg">
                        <legend class="font-headline text-xl sm:text-headline-md text-light-on-surface font-bold mb-2">
                            2. Jalur Seleksi &amp; Pilihan Program Studi
                        </legend>

                        <div class="flex flex-col gap-gutter-sm">
                            <span class="font-label text-label-lg text-light-on-surface font-semibold">
                                Pilih Jalur Pendaftaran <span class="text-light-error">*</span>
                            </span>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
                                <label class="flex items-center gap-gutter-sm p-gutter-md rounded-md border border-light-outline-variant bg-light-surface-low cursor-pointer hover:border-warm-gold transition-colors">
                                    <input type="radio" name="jalur" value="mandiri" checked class="text-light-primary focus:ring-light-primary shrink-0">
                                    <div class="flex flex-col">
                                        <span class="font-title text-title-md text-light-on-surface font-bold">Seleksi Mandiri</span>
                                        <span class="font-body text-body-sm text-light-on-surface-variant">Ujian tulis CBT Poliban</span>
                                    </div>
                                </label>

                                <label class="flex items-center gap-gutter-sm p-gutter-md rounded-md border border-light-outline-variant bg-light-surface-low cursor-pointer hover:border-warm-gold transition-colors">
                                    <input type="radio" name="jalur" value="snbp" class="text-light-primary focus:ring-light-primary shrink-0">
                                    <div class="flex flex-col">
                                        <span class="font-title text-title-md text-light-on-surface font-bold">SNBP Vokasi</span>
                                        <span class="font-body text-body-sm text-light-on-surface-variant">Nilai rapor &amp; prestasi</span>
                                    </div>
                                </label>

                                <label class="flex items-center gap-gutter-sm p-gutter-md rounded-md border border-light-outline-variant bg-light-surface-low cursor-pointer hover:border-warm-gold transition-colors">
                                    <input type="radio" name="jalur" value="snbt" class="text-light-primary focus:ring-light-primary shrink-0">
                                    <div class="flex flex-col">
                                        <span class="font-title text-title-md text-light-on-surface font-bold">SNBT Vokasi</span>
                                        <span class="font-body text-body-sm text-light-on-surface-variant">Tes seleksi nasional</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                            <div class="flex flex-col gap-gutter-xs">
                                <label for="prodi-1" class="font-label text-label-lg text-light-on-surface font-semibold">
                                    Pilihan Program Studi 1 (Prioritas) <span class="text-light-error">*</span>
                                </label>
                                <select id="prodi-1" name="prodi1" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary transition-colors">
                                    <option value="">-- Pilih Program Studi Pertama --</option>
                                    <?php foreach ($program_studi as $prodi): ?>
                                        <option value="<?= htmlspecialchars($prodi['id']) ?>">
                                            <?= htmlspecialchars($prodi['jenjang_badge']) ?> — <?= htmlspecialchars($prodi['nama']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="prodi-2" class="font-label text-label-lg text-light-on-surface font-semibold">
                                    Pilihan Program Studi 2 (Alternatif) <span class="text-light-error">*</span>
                                </label>
                                <select id="prodi-2" name="prodi2" required class="w-full rounded-md border border-light-outline-variant bg-light-surface px-4 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-light-primary transition-colors">
                                    <option value="">-- Pilih Program Studi Kedua --</option>
                                    <?php foreach ($program_studi as $prodi): ?>
                                        <option value="<?= htmlspecialchars($prodi['id']) ?>">
                                            <?= htmlspecialchars($prodi['jenjang_badge']) ?> — <?= htmlspecialchars($prodi['nama']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </fieldset>

                    <hr class="border-light-outline-variant">

                    <!-- Step 3: Unggah Berkas Persyaratan -->
                    <fieldset class="flex flex-col gap-gutter-lg">
                        <legend class="font-headline text-xl sm:text-headline-md text-light-on-surface font-bold mb-2">
                            3. Unggah Dokumen Persyaratan
                        </legend>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
                            <div class="flex flex-col gap-gutter-xs">
                                <label for="berkas-foto" class="font-label text-label-lg text-light-on-surface font-semibold">
                                    Pas Foto Terbaru (3x4, JPG/PNG, Maks. 2MB) <span class="text-light-error">*</span>
                                </label>
                                <input id="berkas-foto" name="berkasFoto" type="file" accept=".jpg,.jpeg,.png" required class="block w-full rounded-md border border-light-outline-variant bg-light-surface-low px-3 py-2 font-body text-body-sm text-light-on-surface-variant file:mr-3 file:rounded-sm file:border-0 file:bg-deep-navy file:px-3.5 file:py-1.5 file:font-label file:text-label-sm file:text-on-deep-navy hover:file:opacity-90 transition-colors">
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="berkas-rapor" class="font-label text-label-lg text-light-on-surface font-semibold">
                                    Scan Rapor / SKL (PDF, Maks. 5MB) <span class="text-light-error">*</span>
                                </label>
                                <input id="berkas-rapor" name="berkasRapor" type="file" accept=".pdf" required class="block w-full rounded-md border border-light-outline-variant bg-light-surface-low px-3 py-2 font-body text-body-sm text-light-on-surface-variant file:mr-3 file:rounded-sm file:border-0 file:bg-deep-navy file:px-3.5 file:py-1.5 file:font-label file:text-label-sm file:text-on-deep-navy hover:file:opacity-90 transition-colors">
                            </div>
                        </div>

                        <label class="flex items-start gap-gutter-sm pt-gutter-xs cursor-pointer">
                            <input type="checkbox" required class="mt-1 rounded-sm border-light-outline-variant text-light-primary focus:ring-light-primary shrink-0">
                            <span class="font-body text-body-sm text-light-on-surface-variant">
                                Saya menyatakan bahwa seluruh data dan dokumen yang diunggah adalah benar, sah, dan dapat dipertanggungjawabkan serta bersedia mematuhi seluruh ketentuan seleksi PMB Politeknik Negeri Banjarmasin.
                            </span>
                        </label>
                    </fieldset>

                    <!-- Form Action Buttons -->
                    <div class="pt-gutter-md border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-md">
                        <button type="button" onclick="alert('Draf formulir berhasil disimpan pada peramban Anda.')" class="inline-flex items-center justify-center gap-gutter-sm px-6 py-3 rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-lg font-semibold hover:bg-light-surface-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary transition-colors">
                            <span>Simpan Draf</span>
                        </button>

                        <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm px-7 py-3 rounded-md bg-warm-gold text-on-warm-gold font-label text-label-lg font-semibold shadow-sm hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm-gold transition-all duration-state-change">
                            <span>Kirim Pendaftaran PMB</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Right Column: Sidebar (4 cols) -->
            <aside class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <!-- Card 1: Jadwal PMB -->
                <div class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-lg text-warm-gold" aria-hidden="true">event</span>
                        <h2 class="font-title text-title-lg text-light-on-surface font-bold">Jadwal Penting PMB</h2>
                    </div>
                    <ul class="flex flex-col gap-gutter-sm divide-y divide-light-outline-variant">
                        <li class="pt-gutter-xs flex items-center justify-between gap-gutter-sm">
                            <span class="font-body text-body-sm text-light-on-surface-variant">Gelombang I</span>
                            <span class="font-label text-label-sm text-light-on-surface font-semibold tabular-nums shrink-0">12 Jan – 28 Feb 2027</span>
                        </li>
                        <li class="pt-gutter-sm flex items-center justify-between gap-gutter-sm">
                            <span class="font-body text-body-sm text-light-on-surface-variant">Ujian Tulis (CBT)</span>
                            <span class="font-label text-label-sm text-light-on-surface font-semibold tabular-nums shrink-0">10 Mar 2027</span>
                        </li>
                        <li class="pt-gutter-sm flex items-center justify-between gap-gutter-sm">
                            <span class="font-body text-body-sm text-light-on-surface-variant">Pengumuman Hasil</span>
                            <span class="font-label text-label-sm text-light-on-surface font-semibold tabular-nums shrink-0">20 Mar 2027</span>
                        </li>
                    </ul>
                </div>

                <!-- Card 2: Checklist Berkas -->
                <div class="bg-light-surface rounded-md border border-light-outline-variant p-gutter-lg shadow-sm flex flex-col gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">fact_check</span>
                        <h2 class="font-title text-title-lg text-light-on-surface font-bold">Daftar Periksa Berkas</h2>
                    </div>
                    <ul class="flex flex-col gap-gutter-sm">
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-title-md text-warm-gold shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Kartu Tanda Penduduk (KTP) atau Kartu Pelajar aktif</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-title-md text-warm-gold shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Pas foto formal berwarna terbaru ukuran 3x4</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-title-md text-warm-gold shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Scan rapor semester 1–5 atau Ijazah / SKL</span>
                        </li>
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-title-md text-warm-gold shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm text-light-on-surface-variant">Sertifikat piagam prestasi akademik/non-akademik (jika ada)</span>
                        </li>
                    </ul>
                </div>

                <!-- Card 3: Helpdesk PMB -->
                <div class="bg-deep-navy text-on-deep-navy rounded-md p-gutter-lg flex flex-col gap-gutter-md shadow-sm">
                    <h2 class="font-title text-title-lg text-on-deep-navy font-bold">Pusat Bantuan PMB</h2>
                    <p class="font-body text-body-sm text-on-deep-navy/80 text-pretty">
                        Mengalami kendala saat pengisian formulir atau unggah berkas? Hubungi sekretariat admisi Poliban.
                    </p>
                    <div class="flex flex-col gap-gutter-xs">
                        <div class="flex items-center gap-gutter-sm">
                            <span class="material-symbols-outlined text-title-md text-warm-gold" aria-hidden="true">call</span>
                            <span class="font-body text-body-sm text-on-deep-navy tabular-nums">(0511) 3305052</span>
                        </div>
                        <div class="flex items-center gap-gutter-sm">
                            <span class="material-symbols-outlined text-title-md text-warm-gold" aria-hidden="true">mail</span>
                            <span class="font-body text-body-sm text-on-deep-navy">pmb@poliban.ac.id</span>
                        </div>
                        <div class="flex items-center gap-gutter-sm">
                            <span class="material-symbols-outlined text-title-md text-warm-gold" aria-hidden="true">chat</span>
                            <span class="font-body text-body-sm text-on-deep-navy tabular-nums">WhatsApp: 0811-5052-2026</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </section>
</main>

<script>
function handlePmbSubmit(event) {
    event.preventDefault();
    const successBanner = document.getElementById('submit-success');
    if (successBanner) {
        successBanner.classList.remove('hidden');
        successBanner.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}
</script>

<?php require_once __DIR__ . '/components/footer.php'; ?>
