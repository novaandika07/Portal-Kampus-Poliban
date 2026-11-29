# Design System — Portal Kampus Politeknik Negeri Banjarmasin (Poliban)

- **ID Proyek:** `7295140015156398598`
- **Nama Proyek:** `Portal-kampus-C030325113`
- **Tema:** Academic Digital Identity (Corporate / Modern Academic)

---

## 1. Palet Warna (Color Palette)

| Kategori | Token | Nilai Hex | Penggunaan |
|---|---|---|---|
| **Primary** | `deep-navy` / `light-primary` | `#0F172A` | Background navbar, hero, footer, heading teks, tombol sekunder |
| **On Primary** | `on-deep-navy` / `light-on-primary` | `#FFFFFF` | Teks di atas warna primary |
| **Primary Container** | `light-primary-container` | `#1E293B` | Elemen penampung gelap (switcher bahasa, badge logo footer) |
| **Secondary (Aksen)** | `warm-gold` / `light-secondary` | `#D97706` | Tombol CTA utama ("Daftar PMB"), aksen tab aktif, ikon sorotan |
| **On Secondary** | `on-warm-gold` / `light-on-secondary` | `#0F172A` | Teks di atas warna Warm Gold |
| **Secondary Container** | `light-secondary-container` | `#FFEDE3` | Latar badge jenjang/status (D4, Prestasi) |
| **On Secondary Container** | `light-on-secondary-container` | `#4D2600` | Teks pada badge status secondary |
| **Surface** | `light-surface` | `#FFFFFF` | Latar kartu, navbar sticky, input form, baris utama |
| **Surface Low** | `light-surface-low` / `soft-gray` | `#F8FAFC` | Latar selang-seling section, input file, badge kalender |
| **Surface Container** | `light-surface-container` | `#EFF1F3` | Kontainer netral & status disabled |
| **Surface Container High**| `light-surface-container-high` | `#E0E3E5` | Elemen netral batas tinggi |
| **Text On Surface** | `light-on-surface` | `#0F172A` | Teks judul dan body utama di atas surface terang |
| **Text Variant** | `light-on-surface-variant` | `#45464D` | Teks paragraf pendukung & deskripsi sekunder |
| **Outline** | `light-outline` | `#64748B` | Ikon sekunder, border netral, teks tanggal |
| **Outline Variant** | `light-outline-variant` | `#CBD5E1` | Garis tepi kartu, border input, garis pemisah (`hr`) |
| **Error** | `light-error` | `#BA1A1A` | Status validasi form atau pesan error |

---

## 2. Tipografi (Typography)

- **Headings & Statistik:** `Plus Jakarta Sans`, sans-serif
- **Body & Label:** `Inter`, sans-serif

| Token | Family | Size | Weight | Line Height | Letter Spacing |
|---|---|---|---|---|---|
| `display-lg` | Plus Jakarta Sans | 52px | 800 (Extra Bold) | 60px | -1px |
| `display-lg-mobile` | Plus Jakarta Sans | 32px | 800 (Extra Bold) | 40px | -0.5px |
| `headline-lg` | Plus Jakarta Sans | 36px | 700 (Bold) | 44px | -0.5px |
| `headline-lg-mobile`| Plus Jakarta Sans | 28px | 700 (Bold) | 36px | -0.25px |
| `headline-md` | Plus Jakarta Sans | 24px | 700 (Bold) | 32px | -0.25px |
| `title-lg` | Plus Jakarta Sans | 20px | 600 (Semi Bold) | 28px | 0px |
| `title-md` | Plus Jakarta Sans | 16px | 600 (Semi Bold) | 24px | 0px |
| `body-lg` | Inter | 18px | 400 (Regular) | 28px | 0px |
| `body-md` | Inter | 16px | 400 (Regular) | 24px | 0px |
| `body-sm` | Inter | 14px | 400 (Regular) | 20px | 0px |
| `label-lg` | Inter | 14px | 600 (Semi Bold) | 20px | 0.1px |
| `label-sm` | Inter | 12px | 600 (Semi Bold) | 16px | 0.4px |

---

## 3. Spacing, Radius, & Layout

- **Lebar Maksimal Konten:** `1280px` (`max-w-7xl`), `page-margin: 32px`.
- **Skala Spacing (Gutter):**
  - `gutter-xs`: `4px` | `gutter-sm`: `8px` | `gutter-md`: `16px` | `gutter-lg`: `24px` | `gutter-xl`: `32px`
  - `section-md`: `64px` | `section-lg`: `80px`
- **Border Radius:**
  - `sm`: `6px` | `md` / `DEFAULT`: `12px` (standar tombol & kartu) | `lg`: `16px` | `xl`: `24px` | `full`: `9999px` (badge & chip)
- **Transisi & Animasi:**
  - `state-change`: `150ms ease-out`
  - `surface-enter`: `250ms cubic-bezier(0.2, 0, 0, 1)`

---

## 4. Aturan Komponen (Component Rules)

### Tombol (Button)
- **Primary:** `bg-warm-gold (#D97706)`, `text-on-warm-gold (#0F172A)`, `rounded-md` (12px), `px-6 py-3`, font `label-lg`. Efek: `hover:opacity-90`, focus ring Warm Gold, `active:scale-95`.
- **Secondary:** `bg-light-primary (#0F172A)`, `text-light-on-primary (#FFFFFF)`, `rounded-md`, `hover:bg-light-primary-container`.
- **Tertiary / Outlined:** `border border-light-outline-variant (#CBD5E1)`, `bg-light-surface`, `text-light-on-surface`, `hover:bg-light-surface-low`.
- **Disabled:** `bg-light-surface-container (#EFF1F3)`, `text-light-outline (#64748B)`, `cursor-not-allowed`, `opacity-70`.
- **With Icon:** Memadukan teks `label-lg` dengan ikon Material Symbols (`arrow_forward`, dsb.) berjarak `gap-gutter-sm`.

### Kartu (Card)
- **Action Card (Prodi):** Border `#CBD5E1`, padding `24px`, layout flex column justify-between. Memuat badge jenjang, judul prodi, deskripsi ringkas, serta footer pemisah dengan link "Detail Prodi". Hover: `shadow-md`.
- **Elevated Card (Berita):** Gambar cover berorientasi horizontal/atas, padding `p-gutter-lg`, tag kategori + tanggal terbit, headline berita, ringkasan, dan link aksi di bawah.
- **Interactive Card (Agenda):** Layout horizontal flex, kotak tanggal di sebelah kiri (`bg-deep-navy` dengan teks tanggal putih dan bulan Warm Gold), detail agenda di kanan. Hover: `border-warm-gold`.

### Navbar
- **Top Utility Bar:** Background Deep Navy (`#0F172A`), tinggi ringkas (`py-2`), memuat identitas resmi portal, quick links (SIAKAD, E-Learning, Perpustakaan), dan switcher bahasa (ID/EN).
- **Main Header (Sticky):** Background Putih (`#FFFFFF`), border bawah `#CBD5E1`, `shadow-sm`, `sticky top-0 z-50`. Logo Poliban di kiri, menu navigasi utama (Profil, Akademik, PMB, Riset, Berita) di tengah, tombol CTA "Daftar PMB" di kanan. Item aktif menggunakan garis bawah Warm Gold (`border-b-2 border-warm-gold`).

### Footer
- Background Deep Navy (`#0F172A`), teks putih bergradasi opasitas (80–90%).
- 4 kolom: Identitas & alamat kampus, Tautan Cepat, Layanan Digital sivitas akademika, dan Kontak Resmi (telepon, email, media sosial).
- Sub-footer dipisahkan garis batas beropasitas 15%, memuat copyright dan hak cipta.

---

## 5. Daftar Layar & Navigasi Antar Layar

### Daftar Layar
1. **Beranda — Politeknik Negeri Banjarmasin** (`node_18008519193727833103` / `BerandaPoliban.html`)
   - Halaman utama: Top bar, Hero dengan banner PMB, Statistik Mengambang (Akreditasi Unggul, 24+ Prodi, 96% Serapan Kerja, 120+ Mitra Industri), Katalog 6 Prodi Pilihan, Berita Utama & Agenda Terdekat, Footer.
2. **Formulir Pendaftaran PMB — Politeknik Negeri Banjarmasin** (`node_539716785863878447` / `FormulirPMB.html`)
   - Formulir pendaftaran mahasiswa baru: Banner PMB & breadcrumb, wizard form 3 tahap (Data Diri & Asal Sekolah, Pilihan Jalur Seleksi & Program Studi, Unggah Dokumen), Sidebar Jadwal PMB, Checklist Berkas, dan Helpdesk.
3. **Daftar & Detail Program Studi — Politeknik Negeri Banjarmasin** (`node_9570808408481142713` / `ProgramStudi.html`)
   - Katalog akademik lengkap: Header banner, filter tab jenjang (Semua, D3, D4), Grid 9 program studi beserta status akreditasi, Section Sorotan Detail Prodi Unggulan (D4 Teknologi Rekayasa Komputer: profil, masa studi, capaian lulusan, prospek karir, CTA pendaftaran).
4. **Berita & Agenda Kampus — Politeknik Negeri Banjarmasin** (`node_12980832947936614968` / `BeritaAgenda.html`)
   - Portal berita & aktivitas kampus: Berita utama bergambar besar (Prestasi Tim Robotik), filter kategori (Semua, Prestasi, Akademik, Kemahasiswaan), Grid 4 berita terpopuler, Sidebar Agenda Kampus Terdekat (4 jadwal event), Pengumuman Resmi, dan CTA box PMB.

### Alur Navigasi Antar Layar
```
[ Beranda ]
   │─── CTA "Daftar PMB" / "Daftar Sekarang" / "Jadwal PMB" ─────────► [ Formulir PMB ]
   │─── "Lihat Program Studi" / "Jelajahi 24+ Prodi" / "Detail Prodi" ─► [ Program Studi ]
   └─── "Lihat Semua Berita" / "Baca Selengkapnya" / Klik Agenda ─────► [ Berita & Agenda ]

[ Formulir PMB ]
   │─── Breadcrumb / Navigasi "Beranda" / Logo ────────────────────────► [ Beranda ]
   │─── Menu "Akademik" ───────────────────────────────────────────────► [ Program Studi ]
   └─── Menu "Berita" ─────────────────────────────────────────────────► [ Berita & Agenda ]

[ Program Studi ]
   │─── Breadcrumb / Navigasi "Beranda" / Logo ────────────────────────► [ Beranda ]
   │─── CTA "Daftar PMB" / "Daftar Sekarang" (Sorotan Prodi) ──────────► [ Formulir PMB ]
   └─── Menu "Berita" ─────────────────────────────────────────────────► [ Berita & Agenda ]

[ Berita & Agenda ]
   │─── Breadcrumb / Navigasi "Beranda" / Logo ────────────────────────► [ Beranda ]
   │─── Menu "Akademik" ───────────────────────────────────────────────► [ Program Studi ]
   └─── CTA "Daftar PMB" / "Daftar Sekarang" (Sidebar PMB) ────────────► [ Formulir PMB ]
```
