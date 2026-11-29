<?php
// components/navbar.php
if (!isset($current_page)) {
    $current_page = '';
}
?>
<!-- 1. Top Utility Bar -->
<div class="bg-deep-navy text-on-deep-navy border-b border-on-deep-navy/10 text-xs">
    <div class="max-w-7xl mx-auto px-page-margin py-2 flex items-center justify-between gap-gutter-md">
        <div class="flex items-center gap-gutter-sm">
            <span class="font-body text-body-sm text-on-deep-navy/80">Portal Resmi Politeknik Negeri Banjarmasin</span>
        </div>
        <div class="flex items-center gap-gutter-lg">
            <nav aria-label="Tautan Cepat Akademik" class="hidden sm:flex items-center gap-gutter-lg">
                <a href="#siakad" class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-on-deep-navy/90 hover:text-warm-gold transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">school</span>
                    <span>SIAKAD</span>
                </a>
                <a href="#elearning" class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-on-deep-navy/90 hover:text-warm-gold transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">computer</span>
                    <span>E-Learning</span>
                </a>
                <a href="#perpustakaan" class="inline-flex items-center gap-gutter-xs font-label text-label-sm text-on-deep-navy/90 hover:text-warm-gold transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">menu_book</span>
                    <span>Perpustakaan</span>
                </a>
            </nav>

            <div class="hidden sm:block h-4 w-px bg-on-deep-navy/20" aria-hidden="true"></div>

            <!-- Language Switcher -->
            <div class="inline-flex items-center rounded-sm bg-light-primary-container p-0.5" role="group" aria-label="Pilih Bahasa">
                <button type="button" class="px-2 py-0.5 rounded-sm font-label text-label-sm bg-warm-gold text-on-warm-gold transition-colors duration-state-change ease-state-change font-semibold">
                    ID
                </button>
                <button type="button" class="px-2 py-0.5 rounded-sm font-label text-label-sm text-on-deep-navy/80 hover:text-on-deep-navy transition-colors duration-state-change ease-state-change">
                    EN
                </button>
            </div>
        </div>
    </div>
</div>

<!-- 2. Sticky Main Navbar -->
<header class="sticky top-0 z-50 bg-light-surface border-b border-light-outline-variant shadow-sm">
    <div class="max-w-7xl mx-auto px-page-margin py-3.5 flex items-center justify-between gap-gutter-lg">
        <!-- Logo -->
        <a href="index.php" class="flex items-center gap-gutter-sm shrink-0 group">
            <svg width="42" height="42" viewBox="0 0 42 42" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" class="transition-transform group-hover:scale-105 duration-state-change">
                <rect width="42" height="42" rx="10" fill="#0F172A"></rect>
                <path d="M21 7L32 12V21.5C32 28.2 27.3 33.8 21 35.5C14.7 33.8 10 28.2 10 21.5V12L21 7Z" stroke="#D97706" stroke-width="2.2"></path>
                <path d="M16 20.5L21 15.5L26 20.5L21 25.5L16 20.5Z" fill="#D97706"></path>
                <circle cx="21" cy="20.5" r="2" fill="#0F172A"></circle>
            </svg>
            <div class="flex flex-col">
                <span class="font-headline text-title-md text-light-on-surface leading-tight font-bold">Politeknik Negeri Banjarmasin</span>
                <span class="font-label text-label-sm text-light-outline">Vokasi Unggul & Berdaya Saing</span>
            </div>
        </a>

        <!-- Desktop Navigation Links -->
        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-xl">
            <a href="#" class="font-label text-label-lg transition-colors duration-state-change ease-state-change <?= ($current_page === 'profil') ? 'text-light-primary border-b-2 border-warm-gold pb-0.5' : 'text-light-on-surface hover:text-warm-gold' ?>">
                Profil
            </a>
            <a href="prodi.php" class="font-label text-label-lg transition-colors duration-state-change ease-state-change <?= ($current_page === 'prodi') ? 'text-light-primary border-b-2 border-warm-gold pb-0.5' : 'text-light-on-surface hover:text-warm-gold' ?>">
                Akademik
            </a>
            <a href="pmb.php" class="font-label text-label-lg transition-colors duration-state-change ease-state-change <?= ($current_page === 'pmb') ? 'text-light-primary border-b-2 border-warm-gold pb-0.5' : 'text-light-on-surface hover:text-warm-gold' ?>">
                PMB
            </a>
            <a href="#" class="font-label text-label-lg transition-colors duration-state-change ease-state-change <?= ($current_page === 'riset') ? 'text-light-primary border-b-2 border-warm-gold pb-0.5' : 'text-light-on-surface hover:text-warm-gold' ?>">
                Riset
            </a>
            <a href="berita.php" class="font-label text-label-lg transition-colors duration-state-change ease-state-change <?= ($current_page === 'berita') ? 'text-light-primary border-b-2 border-warm-gold pb-0.5' : 'text-light-on-surface hover:text-warm-gold' ?>">
                Berita
            </a>
        </nav>

        <!-- CTA & Hamburger -->
        <div class="flex items-center gap-gutter-md">
            <a href="pmb.php" class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-6 py-2.5 rounded-md bg-warm-gold text-on-warm-gold font-label text-label-lg shadow-sm hover:opacity-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-warm-gold active:scale-95 transition-all duration-state-change ease-state-change font-semibold">
                Daftar PMB
            </a>

            <!-- Mobile Hamburger Toggle Button -->
            <button id="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka navigasi menu" class="lg:hidden p-2 rounded-md border border-light-outline-variant text-light-on-surface hover:bg-light-surface-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-light-primary transition-colors">
                <span id="menu-icon" class="material-symbols-outlined text-2xl">menu</span>
            </button>
        </div>
    </div>

    <!-- Mobile Drawer Menu -->
    <div id="mobile-menu" class="hidden lg:hidden border-t border-light-outline-variant bg-light-surface px-page-margin py-4">
        <nav class="flex flex-col gap-gutter-md">
            <a href="#" class="font-label text-label-lg py-2 border-b border-light-outline-variant/50 text-light-on-surface hover:text-warm-gold">
                Profil
            </a>
            <a href="prodi.php" class="font-label text-label-lg py-2 border-b border-light-outline-variant/50 <?= ($current_page === 'prodi') ? 'text-warm-gold font-bold' : 'text-light-on-surface hover:text-warm-gold' ?>">
                Akademik
            </a>
            <a href="pmb.php" class="font-label text-label-lg py-2 border-b border-light-outline-variant/50 <?= ($current_page === 'pmb') ? 'text-warm-gold font-bold' : 'text-light-on-surface hover:text-warm-gold' ?>">
                PMB
            </a>
            <a href="#" class="font-label text-label-lg py-2 border-b border-light-outline-variant/50 text-light-on-surface hover:text-warm-gold">
                Riset
            </a>
            <a href="berita.php" class="font-label text-label-lg py-2 border-b border-light-outline-variant/50 <?= ($current_page === 'berita') ? 'text-warm-gold font-bold' : 'text-light-on-surface hover:text-warm-gold' ?>">
                Berita
            </a>

            <!-- Mobile Sub-links -->
            <div class="pt-2 flex flex-col gap-gutter-sm text-sm text-light-outline">
                <a href="#siakad" class="inline-flex items-center gap-gutter-xs hover:text-warm-gold">
                    <span class="material-symbols-outlined text-body-md">school</span> SIAKAD
                </a>
                <a href="#elearning" class="inline-flex items-center gap-gutter-xs hover:text-warm-gold">
                    <span class="material-symbols-outlined text-body-md">computer</span> E-Learning
                </a>
                <a href="#perpustakaan" class="inline-flex items-center gap-gutter-xs hover:text-warm-gold">
                    <span class="material-symbols-outlined text-body-md">menu_book</span> Perpustakaan
                </a>
            </div>

            <div class="pt-2">
                <a href="pmb.php" class="w-full inline-flex items-center justify-center gap-gutter-sm px-6 py-3 rounded-md bg-warm-gold text-on-warm-gold font-label text-label-lg shadow-sm font-semibold hover:opacity-90">
                    Daftar PMB Sekarang
                </a>
            </div>
        </nav>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const toggleBtn = document.getElementById('menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');

        if (toggleBtn && mobileMenu && menuIcon) {
            toggleBtn.addEventListener('click', function () {
                const isHidden = mobileMenu.classList.contains('hidden');
                if (isHidden) {
                    mobileMenu.classList.remove('hidden');
                    menuIcon.textContent = 'close';
                    toggleBtn.setAttribute('aria-expanded', 'true');
                } else {
                    mobileMenu.classList.add('hidden');
                    menuIcon.textContent = 'menu';
                    toggleBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });
</script>
