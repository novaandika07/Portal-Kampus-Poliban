<?php
// components/footer.php
?>
<footer class="bg-deep-navy text-on-deep-navy border-t border-on-deep-navy/10 mt-auto">
    <div class="max-w-7xl mx-auto px-page-margin py-section-md">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-gutter-xl pb-12 border-b border-on-deep-navy/15">
            <!-- Kolom 1: Brand & Alamat (4 cols) -->
            <div class="lg:col-span-4 flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-sm">
                    <svg width="40" height="40" viewBox="0 0 42 42" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect width="42" height="42" rx="10" fill="#1E293B"></rect>
                        <path d="M21 7L32 12V21.5C32 28.2 27.3 33.8 21 35.5C14.7 33.8 10 28.2 10 21.5V12L21 7Z" stroke="#D97706" stroke-width="2.2"></path>
                        <path d="M16 20.5L21 15.5L26 20.5L21 25.5L16 20.5Z" fill="#D97706"></path>
                    </svg>
                    <span class="font-headline text-title-lg text-on-deep-navy font-bold">Politeknik Negeri Banjarmasin</span>
                </div>
                <p class="font-body text-body-sm text-on-deep-navy/80 text-pretty">
                    Kampus pendidikan tinggi vokasi negeri unggulan yang berkomitmen mencetak sumber daya manusia terampil, inovatif, dan siap bersaing di era industri global.
                </p>
                <div class="flex items-start gap-gutter-sm text-on-deep-navy/80">
                    <span class="material-symbols-outlined text-title-md text-warm-gold shrink-0 mt-0.5" aria-hidden="true">location_on</span>
                    <span class="font-body text-body-sm">Jl. Brigjen H. Hasan Basri, Kayutangi, Banjarmasin 70123, Kalimantan Selatan</span>
                </div>
            </div>

            <!-- Kolom 2: Tautan Cepat (2 cols) -->
            <div class="lg:col-span-2 flex flex-col gap-gutter-md">
                <h3 class="font-title text-title-md text-on-deep-navy font-semibold">Tautan Cepat</h3>
                <ul class="flex flex-col gap-gutter-sm">
                    <li><a href="#" class="font-body text-body-sm text-on-deep-navy/80 hover:text-warm-gold transition-colors duration-state-change">Profil Kampus</a></li>
                    <li><a href="prodi.php" class="font-body text-body-sm text-on-deep-navy/80 hover:text-warm-gold transition-colors duration-state-change">Program Studi</a></li>
                    <li><a href="pmb.php" class="font-body text-body-sm text-on-deep-navy/80 hover:text-warm-gold transition-colors duration-state-change">Informasi PMB</a></li>
                    <li><a href="#" class="font-body text-body-sm text-on-deep-navy/80 hover:text-warm-gold transition-colors duration-state-change">Riset & Pengabdian</a></li>
                    <li><a href="berita.php" class="font-body text-body-sm text-on-deep-navy/80 hover:text-warm-gold transition-colors duration-state-change">Berita & Agenda</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Layanan Sivitas (3 cols) -->
            <div class="lg:col-span-3 flex flex-col gap-gutter-md">
                <h3 class="font-title text-title-md text-on-deep-navy font-semibold">Layanan Sivitas</h3>
                <ul class="flex flex-col gap-gutter-sm">
                    <li><a href="#siakad" class="font-body text-body-sm text-on-deep-navy/80 hover:text-warm-gold transition-colors duration-state-change">Sistem Informasi Akademik (SIAKAD)</a></li>
                    <li><a href="#elearning" class="font-body text-body-sm text-on-deep-navy/80 hover:text-warm-gold transition-colors duration-state-change">LMS E-Learning Terpadu</a></li>
                    <li><a href="#perpustakaan" class="font-body text-body-sm text-on-deep-navy/80 hover:text-warm-gold transition-colors duration-state-change">Perpustakaan & Repositori Digital</a></li>
                    <li><a href="#tracer" class="font-body text-body-sm text-on-deep-navy/80 hover:text-warm-gold transition-colors duration-state-change">Tracer Study & Karir Alumni</a></li>
                </ul>
            </div>

            <!-- Kolom 4: Kontak & Bantuan (3 cols) -->
            <div class="lg:col-span-3 flex flex-col gap-gutter-md">
                <h3 class="font-title text-title-md text-on-deep-navy font-semibold">Kontak Resmi</h3>
                <div class="flex flex-col gap-gutter-sm text-on-deep-navy/80">
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md text-warm-gold shrink-0" aria-hidden="true">call</span>
                        <span class="font-body text-body-sm tabular-nums">(0511) 3305052 / 3305053</span>
                    </div>
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md text-warm-gold shrink-0" aria-hidden="true">mail</span>
                        <span class="font-body text-body-sm">pmb@poliban.ac.id</span>
                    </div>
                    <div class="flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md text-warm-gold shrink-0" aria-hidden="true">schedule</span>
                        <span class="font-body text-body-sm">Senin - Jumat: 08.00 - 16.00 WITA</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sub-footer -->
        <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-gutter-md text-on-deep-navy/60 font-body text-body-sm">
            <p>&copy; <?= date('Y') ?> Politeknik Negeri Banjarmasin. Hak Cipta Dilindungi Undang-Undang.</p>
            <div class="flex items-center gap-gutter-lg">
                <a href="#" class="hover:text-warm-gold transition-colors">Kebijakan Privasi</a>
                <a href="#" class="hover:text-warm-gold transition-colors">Syarat & Ketentuan</a>
                <a href="#" class="hover:text-warm-gold transition-colors">Peta Situs</a>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
