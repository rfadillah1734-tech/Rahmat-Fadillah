# DESIGN.md — Portal Web Universitas Pendidikan

Dokumen ini merangkum sistem desain dan daftar seluruh halaman hasil ekspor dari proyek Stitch **"Portal Web Universitas Pendidikan"** (`projects/1210044482891464558`).

## 1. Gambaran Umum

Sistem desain akademik yang **bersih, ramah, dan terpercaya** untuk melayani calon mahasiswa, mahasiswa aktif, dosen, dan pengelola akademik.

- **Gaya Visual:** Corporate / Modern dengan ruang napas lega, hierarki tipografi tegas, latar putih bersih (`#FFFFFF`), biru tua akademik sebagai warna primer, dan kuning emas sebagai aksen.
- **Target Viewport:** Mobile (`360px`–`390px`, margin sisi `16px`) dan Desktop (`1366px`, kontainer `max-w-7xl` / `1280px`, grid 12 kolom).
- **Ikon:** Material Symbols Outlined.
- **Strategi Bahasa:** Bahasa Indonesia, *Title Case* untuk judul halaman/navigasi/program studi, *Sentence case* untuk isi teks dan deskripsi, format tanggal Indonesia (`28 Desember 2026`), pemisah ribuan titik (`1.240 unduhan`), dan satuan berkas konsisten (`2,4 MB`, `850 KB`).

---

## 2. Warna (Color Tokens)

### Aksen & Status Global

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `accent` | `#D99B16` | Garis/sorotan aksen emas |
| `success` | `#15803D` | Status berhasil / terverifikasi |
| `on-success` | `#FFFFFF` | Teks di atas warna `success` |
| `success-container` | `#DCFCE7` | Latar lencana terverifikasi |
| `on-success-container` | `#14532D` | Teks lencana terverifikasi |

### Mode Terang (Light Mode) — Mode Utama

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `light-primary` | `#102A54` | Header, tombol utama, navigasi aktif |
| `light-on-primary` | `#FFFFFF` | Teks/ikon di atas `primary` |
| `light-primary-container` | `#D8E2FF` | Latar lencana primer / aksen lembut |
| `light-on-primary-container` | `#001A41` | Teks di atas `primary-container` |
| `light-secondary` | `#7E5700` | Aksen sekunder (emas tua) |
| `light-on-secondary` | `#FFFFFF` | Teks di atas `secondary` |
| `light-secondary-container` | `#FDBB3A` | Tombol sekunder, lencana akreditasi & sorotan |
| `light-on-secondary-container` | `#271900` | Teks di atas `secondary-container` |
| `light-tertiary` | `#2F4672` | Hover tombol utama, aksen biru pendukung |
| `light-on-tertiary` | `#FFFFFF` | Teks di atas `tertiary` |
| `light-error` | `#BA1A1A` | Pesan kesalahan / validasi gagal |
| `light-on-error` | `#FFFFFF` | Teks di atas `error` |
| `light-error-container` | `#FFDAD6` | Latar peringatan error |
| `light-on-error-container` | `#93000A` | Teks peringatan error |
| `light-background` | `#FFFFFF` | Latar utama halaman |
| `light-on-background` | `#0B1C30` | Teks utama di atas background |
| `light-surface` | `#FFFFFF` | Latar kartu dan panel |
| `light-surface-dim` | `#E2EAF6` | Variasi permukaan redup |
| `light-surface-bright` | `#FFFFFF` | Variasi permukaan terang |
| `light-surface-container-lowest` | `#FFFFFF` | Wadah tingkat paling rendah |
| `light-surface-container-low` | `#F4F7FC` | Latar bagian bergantian (biru sangat muda) |
| `light-surface-container` | `#EBF1FA` | Latar panel / header tabel |
| `light-surface-container-high` | `#DCE9FF` | Wadah penekanan |
| `light-on-surface` | `#0B1C30` | Teks utama pada kartu/permukaan |
| `light-surface-variant` | `#E1E2EC` | Variasi permukaan / tombol nonaktif |
| `light-on-surface-variant` | `#44474F` | Teks sekunder / metadata |
| `light-outline` | `#747780` | Garis batas tegas |
| `light-outline-variant` | `#C4C6D0` | Garis batas tipis kartu & input |
| `light-inverse-surface` | `#102A54` | Permukaan kontras terbalik (footer/snackbar) |
| `light-inverse-on-surface` | `#FFFFFF` | Teks di atas `inverse-surface` |

### Mode Gelap (Dark Mode) — Token Tersedia di Sistem Desain

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `dark-primary` | `#B0C6FA` | Elemen utama mode gelap |
| `dark-on-primary` | `#17305A` | Teks di atas `dark-primary` |
| `dark-primary-container` | `#102A54` | Wadah primer mode gelap |
| `dark-on-primary-container` | `#D8E2FF` | Teks di atas `dark-primary-container` |
| `dark-secondary` | `#FDBB3A` | Aksen emas mode gelap |
| `dark-on-secondary` | `#422C00` | Teks di atas `dark-secondary` |
| `dark-secondary-container` | `#7E5700` | Wadah sekunder mode gelap |
| `dark-on-secondary-container` | `#FFEED9` | Teks di atas `dark-secondary-container` |
| `dark-tertiary` | `#95ABDD` | Aksen pendukung mode gelap |
| `dark-on-tertiary` | `#001A41` | Teks di atas `dark-tertiary` |
| `dark-error` | `#FFB4AB` | Pesan error mode gelap |
| `dark-on-error` | `#690005` | Teks di atas `dark-error` |
| `dark-error-container` | `#93000A` | Wadah error mode gelap |
| `dark-on-error-container` | `#FFDAD6` | Teks di atas `dark-error-container` |
| `dark-background` | `#031427` | Latar halaman mode gelap |
| `dark-on-background` | `#D3E4FE` | Teks utama mode gelap |
| `dark-surface` | `#0B1C30` | Latar kartu mode gelap |
| `dark-surface-dim` | `#031427` | Permukaan redup mode gelap |
| `dark-surface-bright` | `#213145` | Permukaan terang mode gelap |
| `dark-surface-container-lowest` | `#031427` | Wadah terendah mode gelap |
| `dark-surface-container-low` | `#0B1C30` | Wadah rendah mode gelap |
| `dark-surface-container` | `#102034` | Wadah standar mode gelap |
| `dark-surface-container-high` | `#1B2B3F` | Wadah tinggi mode gelap |
| `dark-on-surface` | `#EAF1FF` | Teks utama pada permukaan |
| `dark-surface-variant` | `#38485D` | Variasi permukaan |
| `dark-on-surface-variant` | `#C4C6D0` | Teks sekunder mode gelap |
| `dark-outline` | `#8E9099` | Garis batas tegas mode gelap |
| `dark-outline-variant` | `#38485D` | Garis batas tipis mode gelap |
| `dark-inverse-surface` | `#EAF1FF` | Permukaan kontras terbalik |
| `dark-inverse-on-surface` | `#0B1C30` | Teks di atas `inverse-surface` |

---

## 3. Tipografi (Typography)

### Keluarga Font

| Peran | Font Family | Weight yang Dimuat | Fallback |
| :--- | :--- | :--- | :--- |
| **Display & Headline** | `Instrument Sans` | `600`, `700` | `sans-serif` |
| **Title, Body & Label** | `Plus Jakarta Sans` | `400`, `600` | `sans-serif` |
| **Mono (Kode / Metadata)** | `Source Code Pro` | `500` | `monospace` |
| **Ikon** | `Material Symbols Outlined` | `100..700` | — |

URL Google Fonts yang digunakan di seluruh halaman:
- `https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@600;700&display=swap`
- `https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&display=swap`
- `https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@500&display=swap`
- `https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block`

### Skala Ukuran

| Token | Font Family | Size | Weight | Line Height | Letter Spacing |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | `Instrument Sans` | `48px` | `700` | `56px` | `-0.75px` |
| `display-lg-mobile` | `Instrument Sans` | `30px` | `700` | `38px` | `-0.4px` |
| `headline-lg` | `Instrument Sans` | `36px` | `700` | `44px` | `-0.5px` |
| `headline-lg-mobile` | `Instrument Sans` | `24px` | `700` | `32px` | `-0.25px` |
| `headline-md` | `Instrument Sans` | `24px` | `600` | `32px` | `-0.2px` |
| `headline-sm` | `Instrument Sans` | `20px` | `600` | `28px` | `0px` |
| `title-md` | `Plus Jakarta Sans` | `16px` | `600` | `24px` | `0px` |
| `body-lg` | `Plus Jakarta Sans` | `16px` | `400` | `26px` | `0px` |
| `body-md` | `Plus Jakarta Sans` | `14px` | `400` | `22px` | `0px` |
| `label-lg` | `Plus Jakarta Sans` | `14px` | `600` | `20px` | `0.1px` |
| `label-sm` | `Plus Jakarta Sans` | `12px` | `600` | `16px` | `0.2px` |
| `mono-sm` | `Source Code Pro` | `12px` | `500` | `18px` | `0px` |

---

## 4. Spasi, Sudut, dan Gerakan (Layout Tokens)

### Spacing

| Token | Nilai |
| :--- | :--- |
| `gutter-xs` | `4px` |
| `gutter-sm` | `8px` |
| `gutter-md` | `16px` |
| `gutter-lg` | `24px` |
| `gutter-xl` | `32px` |
| `section-sm` | `40px` |
| `section-lg` | `64px` |
| `page-mobile` | `16px` |
| `page-desktop` | `32px` |

### Border Radius

| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `sm` | `4px` | Elemen kecil / indikator |
| `DEFAULT` | `8px` | Tombol dan kolom input |
| `md` | `10px` | Panel menengah |
| `lg` | `12px` | Kartu konten utama |
| `xl` | `16px` | Wadah hero / gambar sorotan |
| `full` | `9999px` | Lencana kategori dan tag |

### Motion

| Token | Durasi | Timing Function |
| :--- | :--- | :--- |
| `state-change` | `150ms` | `ease-out` |
| `surface-enter` | `250ms` | `cubic-bezier(0.2, 0, 0, 1)` |
| `surface-exit` | `150ms` | `cubic-bezier(0.3, 0, 1, 1)` |

---

## 5. Komponen Utama

Komponen kanonik pada sistem desain Stitch:
- **Badge:** `badge-status`, `badge-primary`, `badge-success`, `badge-numeric`
- **Button:** `button-primary`, `button-secondary` (aksen emas), `button-tertiary` (outline), `button-primary-disabled`, `button-icon`, `button-with-icon`
- **Card:** `card-elevated`, `card-action`, `card-interactive`
- **Input Field:** `input-field-text`, `input-field-icon` (pencarian)
- **Typography:** `typography-display`, `typography-headline`, `typography-body`, `typography-label`, `typography-mono`

---

## 6. Daftar Halaman yang Diekspor

Total **14 layar** (7 halaman × 2 ukuran viewport: Desktop `1366px` dan Mobile `390px` untuk desain target `360px`).

| # | Halaman | Viewport | Dimensi (px) | ID Screen Stitch | Berkas HTML | Gambar Tangkapan |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| 1 | Beranda (Desktop 1366px) | Desktop | `1366 × 4160` | `node_88744776349330152` | [beranda-desktop.html](beranda-desktop.html) | [beranda-desktop.png](beranda-desktop.png) |
| 2 | Beranda (Mobile 360px) | Mobile | `390 × 3944` | `node_10053393650241808207` | [beranda-mobile.html](beranda-mobile.html) | [beranda-mobile.png](beranda-mobile.png) |
| 3 | Repositori Perangkat Ajar (Desktop 1366px) | Desktop | `1366 × 1331` | `node_12212406221702956958` | [repositori-desktop.html](repositori-desktop.html) | [repositori-desktop.png](repositori-desktop.png) |
| 4 | Repositori Perangkat Ajar (Mobile 360px) | Mobile | `390 × 1345` | `node_14036660746649410181` | [repositori-mobile.html](repositori-mobile.html) | [repositori-mobile.png](repositori-mobile.png) |
| 5 | Detail Perangkat Ajar (Desktop 1366px) | Desktop | `1366 × 1033` | `node_10037175722084713900` | [detail-perangkat-ajar-desktop.html](detail-perangkat-ajar-desktop.html) | [detail-perangkat-ajar-desktop.png](detail-perangkat-ajar-desktop.png) |
| 6 | Detail Perangkat Ajar (Mobile 360px) | Mobile | `390 × 975` | `node_3504536807778444476` | [detail-perangkat-ajar-mobile.html](detail-perangkat-ajar-mobile.html) | [detail-perangkat-ajar-mobile.png](detail-perangkat-ajar-mobile.png) |
| 7 | Daftar Berita & Pengumuman (Desktop 1366px) | Desktop | `1366 × 1176` | `node_3080061042107283376` | [berita-pengumuman-desktop.html](berita-pengumuman-desktop.html) | [berita-pengumuman-desktop.png](berita-pengumuman-desktop.png) |
| 8 | Daftar Berita & Pengumuman (Mobile 360px) | Mobile | `390 × 971` | `node_1381594598215133857` | [berita-pengumuman-mobile.html](berita-pengumuman-mobile.html) | [berita-pengumuman-mobile.png](berita-pengumuman-mobile.png) |
| 9 | Detail Berita & Pengumuman (Desktop 1366px) | Desktop | `1366 × 1024` | `node_3030934034249457586` | [detail-berita-pengumuman-desktop.html](detail-berita-pengumuman-desktop.html) | [detail-berita-pengumuman-desktop.png](detail-berita-pengumuman-desktop.png) |
| 10 | Detail Berita & Pengumuman (Mobile 360px) | Mobile | `390 × 884` | `node_8249387402644972036` | [detail-berita-pengumuman-mobile.html](detail-berita-pengumuman-mobile.html) | [detail-berita-pengumuman-mobile.png](detail-berita-pengumuman-mobile.png) |
| 11 | Login Admin (Desktop 1366px) | Desktop | `1366 × 1024` | `node_2565179458933300797` | [login-admin-desktop.html](login-admin-desktop.html) | [login-admin-desktop.png](login-admin-desktop.png) |
| 12 | Login Admin (Mobile 360px) | Mobile | `390 × 884` | `node_330172723885925951` | [login-admin-mobile.html](login-admin-mobile.html) | [login-admin-mobile.png](login-admin-mobile.png) |
| 13 | Dashboard Admin (Desktop 1366px) | Desktop | `1366 × 1024` | `node_13063747558912814440` | [dashboard-admin-desktop.html](dashboard-admin-desktop.html) | [dashboard-admin-desktop.png](dashboard-admin-desktop.png) |
| 14 | Dashboard Admin (Mobile 360px) | Mobile | `390 × 1355` | `node_7329117777179943699` | [dashboard-admin-mobile.html](dashboard-admin-mobile.html) | [dashboard-admin-mobile.png](dashboard-admin-mobile.png) |

> **Catatan ekspor:** Gambar dalam berkas HTML sudah tersemat (inline base64). Karena API Stitch untuk proyek bertipe `DESIGN_V2` ini tidak menyertakan referensi berkas `screenshot` terpisah pada tiap layar (`screenshot: {}`), tangkapan layar PNG di atas dirender langsung dari masing-masing berkas HTML yang diekspor menggunakan Chrome headless pada ukuran viewport sesuai Stitch.
