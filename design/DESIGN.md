# DESIGN.md — Politeknik Pertanian Nusantara (Poltani)

Dokumentasi sistem desain hasil ekspor dari proyek Stitch **`portal-politeknik-pertanian`** (`projects/12715506364532576737`).

- **Karakter Visual:** Akademik modern, terpercaya, dan membumi (*Corporate / Modern* dengan sentuhan *Editorial Organik*).
- **Prinsip Utama:** Ruang krem & putih lega, tipografi tegas dan mudah dibaca, fotografi pertanian beresolusi tinggi, hierarki permukaan tonal (*tonal layers*) dengan garis tepi tipis `1px` tanpa bayangan tebal maupun efek `backdrop-blur`.
- **Bahasa & Format:** Bahasa Indonesia baku yang komunikatif. Format harga Rupiah (`Rp 85.000`), satuan jelas (`/ 5 kg`, `/ 250 gr`, `/ 500 ml`), dan tanggal Indonesia (`24 Desember 2026`).
- **Kapitalisasi:** *Title Case* untuk nama halaman, judul bagian utama, dan program studi; *Sentence case* untuk paragraf, label formulir, dan deskripsi kartu.

---

## Struktur File Hasil Ekspor

```text
design/
├── DESIGN.md
├── html/
│   ├── 01-beranda-desktop.html
│   ├── 01-beranda-mobile.html
│   ├── 02-profil-institusi.html
│   ├── 03-program-studi.html
│   ├── 04-fasilitas-kampus.html
│   ├── 05-berita-pengumuman.html
│   ├── 06-produk-unit-usaha.html
│   ├── 07-detail-produk.html
│   ├── 08-login-admin.html
│   ├── 09-dashboard-admin.html
│   └── 10-kelola-produk.html
└── screenshots/
    ├── project-thumbnail.png
    ├── 01-beranda-desktop.png
    ├── 01-beranda-mobile.png
    ├── 02-profil-institusi.png
    ├── 03-program-studi.png
    ├── 04-fasilitas-kampus.png
    ├── 05-berita-pengumuman.png
    ├── 06-produk-unit-usaha.png
    ├── 07-detail-produk.png
    ├── 08-login-admin.png
    ├── 09-dashboard-admin.png
    └── 10-kelola-produk.png
```

> **Catatan:** Seluruh file HTML bersifat *self-contained* untuk aset gambar (disematkan sebagai data URI base64 dari Stitch). Styling menggunakan Tailwind CSS CDN dengan konfigurasi token kustom inline, serta Google Fonts (`Volkhov`, `Lato`, `Spline Sans Mono`, dan `Material Symbols Outlined`).

---

## 1. Warna Utama dan Warna Aksen

Palet warna berakar pada identitas agraris dan institusi pendidikan tinggi vokasi: **hijau tua** untuk otoritas dan aksi utama, **hijau muda** untuk aksen pertumbuhan/status, serta **krem hangat & putih** untuk permukaan baca yang bersih.

### 1.1 Warna Brand & Semantik

| Token Tailwind | Hex | Kegunaan |
| :--- | :--- | :--- |
| `brand-hijau-tua` | `#1B4332` | Identitas hijau tua institusi |
| `brand-hijau-muda` | `#52B788` | Identitas hijau muda agritech |
| `brand-krem` | `#FCF9F1` | Latar belakang utama bernuansa hangat |
| `success` | `#15885D` | Status berhasil / positif |
| `warning` | `#B45309` | Peringatan / perhatian |

### 1.2 Palet Mode Terang (Aktif di Seluruh Halaman)

| Token Tailwind | Hex | Kegunaan Utama |
| :--- | :--- | :--- |
| `light-primary` | `#012D1D` | Tombol utama, sidebar admin, footer, panel visi, aksen judul brand |
| `light-on-primary` | `#FFFFFF` | Teks/ikon di atas `light-primary` |
| `light-primary-container` | `#1B4332` | Hover tombol utama, header/pill filter sekunder, garis pemisah footer & sidebar |
| `light-on-primary-container` | `#CFFBE2` | Teks sekunder di atas latar hijau tua |
| `light-secondary` | `#006C48` | Aksen interaktif, label kategori uppercase, tombol CTA hero, menu aktif sidebar |
| `light-on-secondary` | `#FFFFFF` | Teks/ikon di atas `light-secondary` |
| `light-secondary-container` | `#92F7C3` | Badge status `Tersedia`, badge akreditasi, ikon kotak program studi |
| `light-on-secondary-container` | `#005235` | Teks/ikon di atas `light-secondary-container` |
| `light-tertiary` | `#401B1B` | Aksen tersier (cokelat-merah tanah) |
| `light-on-tertiary` | `#FFFFFF` | Teks di atas `light-tertiary` |
| `light-tertiary-container` | `#5A302F` | Wadah aksen tersier |
| `light-on-tertiary-container` | `#FFDAD8` | Teks di atas `light-tertiary-container` |
| `light-error` | `#BA1A1A` | Teks aksi hapus / status error |
| `light-on-error` | `#FFFFFF` | Teks di atas `light-error` |
| `light-error-container` | `#FFDAD6` | Latar badge `Stok Habis` / hover tombol `Hapus` |
| `light-on-error-container` | `#93000A` | Teks di atas `light-error-container` |
| `light-background` / `light-surface` | `#FCF9F1` | Latar halaman utama |
| `light-on-background` / `light-on-surface` | `#1C1C17` | Teks utama |
| `light-surface-container-lowest` | `#FFFFFF` | Latar kartu, navbar, tabel, formulir, top bar admin |
| `light-surface-container-low` | `#F6F3EB` | Section alternatif, kartu sekunder, header tabel, footer card katalog |
| `light-surface-container` | `#F1EEE6` | Placeholder gambar, chip kategori produk |
| `light-surface-container-high` | `#EBE8E0` | Badge netral |
| `light-surface-container-highest` | `#E5E2DA` | Permukaan tonal tertinggi |
| `light-surface-dim` | `#DCDAD2` | Permukaan redup |
| `light-surface-bright` | `#FCF9F1` | Permukaan terang |
| `light-surface-variant` | `#DDE4DE` | Varian permukaan kehijauan tipis |
| `light-on-surface-variant` | `#414844` | Teks sekunder, deskripsi, label metadata, menu non-aktif |
| `light-outline` | `#717973` | Border tombol sekunder dan input formulir |
| `light-outline-variant` | `#C1C8C2` | Border `1px` kartu, pembatas baris (*divider*), garis header |
| `light-inverse-surface` | `#31312B` | Permukaan kontras terbalik |
| `light-inverse-on-surface` | `#F3F1E9` | Teks di atas `inverse-surface` |
| `light-inverse-primary` | `#A5D0B9` | Aksen primer pada latar gelap |

### 1.3 Palet Mode Gelap (Didefinisikan di Config Tailwind)

Seluruh token `dark-*` sudah tersedia di `tailwind.config` untuk pengembangan lanjutan (`darkMode: 'class'`), meski halaman ekspor saat ini aktif di mode terang:
- `dark-primary`: `#A5D0B9` (`on-primary`: `#0E3727`, `container`: `#1B4332`, `on-container`: `#CFFBE2`)
- `dark-secondary`: `#75DAA8` (`on-secondary`: `#003823`, `container`: `#008056`, `on-container`: `#D1FFE3`)
- `dark-tertiary`: `#F5B7B4` (`on-tertiary`: `#4C2524`, `container`: `#5A302F`, `on-container`: `#FFDAD8`)
- `dark-error`: `#FFB4AB` (`on-error`: `#690005`, `container`: `#93000A`, `on-container`: `#FFDAD6`)
- `dark-background` / `dark-surface`: `#13140F` (`on-surface`: `#E5E2DA`, `on-surface-variant`: `#C1C8C2`)
- `dark-surface-container`: lowest `#0E0E0A`, low `#1C1C17`, default `#20201B`, high `#2A2A25`, highest `#353530`
- `dark-outline`: `#8B938D`, `dark-outline-variant`: `#414844`

---

## 2. Jenis Font

Sistem tipografi memadukan tiga keluarga font Google Fonts ditambah ikon Material Symbols Outlined:

| Peran | Font Family | Kelas Tailwind | Bobot | Kegunaan |
| :--- | :--- | :--- | :--- | :--- |
| Display / Headline | **Volkhov** (Serif) | `font-display`, `font-headline` | `700` | Judul hero, heading halaman & section, angka KPI besar, wordmark brand |
| Title / Body / Label | **Lato** (Sans-serif) | `font-title`, `font-body`, `font-label` | `400`, `700` | Judul kartu, paragraf artikel, navigasi, tombol, badge, label formulir |
| Monospace / Numerik | **Spline Sans Mono** | `font-mono` | `500` | Harga produk (`Rp 85.000`), durasi semester, tahun tonggak sejarah, stok & input angka |
| Ikonografi | **Material Symbols Outlined** | `material-symbols-outlined` | `wght 100..700` | Ikon navigasi, logo (`eco`), aksi, indikator status, kontrol admin |

> Gunakan `tabular-nums` pada harga, angka KPI, nomor halaman, tahun, dan nomor telepon agar sejajar rapi.

### Skala Tipografi Lengkap

| Token | Font | Ukuran | Line Height | Weight | Letter Spacing |
| :--- | :--- | :---: | :---: | :---: | :---: |
| `display-lg` | Volkhov | `48px` | `56px` | `700` | `-0.5px` |
| `display-lg-mobile` | Volkhov | `32px` | `38px` | `700` | `-0.25px` |
| `display-md` | Volkhov | `36px` | `44px` | `700` | `-0.25px` |
| `display-md-mobile` | Volkhov | `28px` | `34px` | `700` | `0px` |
| `headline-lg` | Volkhov | `32px` | `40px` | `700` | `0px` |
| `headline-md` | Volkhov | `24px` | `32px` | `700` | `0px` |
| `headline-sm` | Lato | `20px` | `28px` | `700` | `0px` |
| `title-lg` | Lato | `18px` | `26px` | `700` | `0px` |
| `title-md` | Lato | `16px` | `24px` | `700` | `0.1px` |
| `body-lg` | Lato | `16px` | `26px` | `400` | `0px` |
| `body-md` | Lato | `14px` | `22px` | `400` | `0.1px` |
| `body-sm` | Lato | `12px` | `18px` | `400` | `0.2px` |
| `label-lg` | Lato | `14px` | `20px` | `700` | `0.2px` |
| `label-md` | Lato | `12px` | `16px` | `700` | `0.3px` |
| `label-sm` | Lato | `12px` | `14px` | `700` | `0.4px` |
| `mono-md` | Spline Sans Mono | `14px` | `20px` | `500` | `0px` |

---

## 3. Jarak dan Ukuran Elemen

### 3.1 Sistem Grid & Breakpoint

- **Desktop (`1366px`, breakpoint `lg`):** *Fixed-max-width container* `max-w-7xl` (`1280px`), 12 kolom (`grid-cols-12`), margin horizontal `32px` (`px-page-margin-desktop`), gutter utama `24px` (`gap-gutter-lg`) atau `32px` (`gap-gutter-xl`).
- **Mobile (`360px`–`390px`):** *Fluid grid* 1–2 kolom dengan margin horizontal `16px` (`px-page-margin-mobile`).
- **Ritme Spasi:** Berbasis kelipatan `8px` (`4px` untuk mikro-penyesuaian).

### 3.2 Token Jarak (*Spacing*)

| Token Tailwind | Nilai | Kegunaan Umum |
| :--- | :---: | :--- |
| `gutter-xs` | `4px` | Jarak ikon–teks rapat, padding vertikal badge |
| `gutter-sm` | `8px` | Jarak antar label/elemen dalam header kartu, padding tombol |
| `gutter-md` | `16px` | Margin mobile, padding kartu mobile, jarak input formulir |
| `gutter-lg` | `24px` | Gutter grid utama, padding kartu desktop (`p-gutter-lg`) |
| `gutter-xl` | `32px` | Gutter antar blok besar, padding kartu fitur (`p-gutter-xl`) |
| `section-sm` | `40px` | Padding vertikal section ringkas, header halaman dalam, footer atas |
| `section-lg` | `64px` | Padding vertikal section utama halaman publik |
| `page-margin-mobile` | `16px` | Padding horizontal kontainer di mobile |
| `page-margin-desktop` | `32px` | Padding horizontal kontainer di desktop |

### 3.3 Radius Sudut (*Border Radius*)

| Token | Nilai | Penggunaan |
| :--- | :---: | :--- |
| `rounded-xs` | `4px` | Penyesuaian sudut kecil |
| `rounded-sm` | `6px` | Elemen ringkas |
| `rounded` (`DEFAULT`) | `8px` | Tombol, input, logo kotak, ikon kotak, kartu fasilitas kecil |
| `rounded-md` | `12px` | Kartu konten (prodi, produk, berita, KPI admin), gambar artikel |
| `rounded-lg` | `16px` | Kartu panel besar (Sambutan Direktur, Visi/Misi, Tabel & Form Admin, Login Card) |
| `rounded-xl` | `24px` | Kontainer besar opsional |
| `rounded-full` | `9999px` | Badge status, pill filter kategori, avatar inisial |

### 3.4 Elevasi, Border, & Transisi

- **Elevasi:** Mengandalkan perbedaan warna permukaan tonal (`#FFFFFF` di atas `#FCF9F1` atau `#F6F3EB`) dengan border tipis `1px solid #C1C8C2` (`border-light-outline-variant`). **Hindari** drop-shadow tebal dan `backdrop-blur`.
- **Transisi:**
  - `state-change`: `120ms ease-out` (perubahan warna hover/aktif tombol & tautan).
  - `surface-enter`: `240ms cubic-bezier(0.2, 0, 0, 1)` (kemunculan panel/drawer).
  - `surface-exit`: `160ms cubic-bezier(0.3, 0, 1, 1)`.

### 3.5 Dimensi Elemen Kunci

| Elemen | Desktop | Mobile |
| :--- | :--- | :--- |
| Tinggi Navbar Publik | `80px` (`h-20`) | `64px` (`h-16`) |
| Kotak Logo Brand | `40 × 40 px` (`w-10 h-10`) | `36 × 36 px` (`w-9 h-9`) |
| Tombol Ikon Hamburger | — | `40 × 40 px` (`w-10 h-10`) |
| Tinggi Minimum Hero | `540px` (`min-h-[540px]`) | `420px` (`min-h-[420px]`) |
| Foto Potret Direktur | `176 × 176 px` (`sm:w-44 sm:h-44`) | `64 × 64 px` (`w-16 h-16`) |
| Gambar Fasilitas (Beranda) | `384px` (`lg:h-96`) | `192px` (`h-48`) |
| Gambar Card Program Studi | `192px` (`h-48`) | `192px` (`h-48`) |
| Gambar Card Fasilitas (Galeri) | `256px` (`h-64`) | `256px` (`h-64`) |
| Gambar Card Produk | `208px` (`h-52` Beranda) / `224px` (`h-56` Katalog) | `176px` (`h-44`) |
| Gambar Detail Produk | `460px` (`lg:h-[460px]`) | `320px` (`h-80`) |
| Sidebar Admin | `256px` (`lg:w-64`) | Collapsible penuh |
| Top Bar Admin | `64px` (`h-16`) | `64px` (`h-16`) |
| Thumbnail Produk (Tabel Admin) | `48 × 48 px` (`w-12 h-12`) | `48 × 48 px` |
| Avatar Inisial | `44 × 44 px` (Testimoni) / `36 × 36 px` (Admin) | `36 × 36 px` |
| Lebar Card Login Admin | `max-w-md` (`448px`) | Penuh dikurangi margin `16px` |

---

## 4. Komponen Navbar

Dipasang sebagai `<header class="sticky top-0 z-40 bg-light-surface-container-lowest border-b border-light-outline-variant">`.

### 4.1 Varian Desktop (`≥ 1024px`)

- **Kontainer:** `max-w-7xl mx-auto px-page-margin-desktop h-20 flex items-center justify-between gap-gutter-lg`.
- **Kiri (Brand):**
  - Kotak ikon `w-10 h-10 rounded bg-light-primary text-light-on-primary` berisi ikon `eco`.
  - Wordmark dua baris: `Politeknik Pertanian` (`font-headline text-title-md text-light-primary`) dan `NUSANTARA` (`font-label text-label-sm text-light-secondary`).
- **Tengah (Navigasi Utama — 6 Menu):**
  - `Beranda`, `Profil`, `Program Studi`, `Fasilitas`, `Berita`, `Produk Kampus`.
  - Jarak antar menu: `gap-gutter-lg` (`24px`), tipografi `font-label text-label-lg`.
  - **Status Aktif:** `text-light-primary border-b-2 border-light-primary py-gutter-xs`.
  - **Status Normal:** `text-light-on-surface-variant hover:text-light-primary`.
- **Kanan (Aksi):**
  - Tombol sekunder `Login Admin` (`bg-light-surface-container-lowest text-light-primary border border-light-outline rounded px-gutter-md py-gutter-sm`) dengan ikon `admin_panel_settings`.

### 4.2 Varian Mobile (`< 1024px`)

- **Bar Atas (`h-16`):**
  - Brand ringkas (`01-beranda-mobile.html`): kotak `w-9 h-9`, teks `Poltani Nusantara` / `Portal Resmi`.
  - Tombol hamburger `w-10 h-10 rounded border border-light-outline-variant` dengan ikon `menu` (`#mobile-menu-toggle`).
  - Pada halaman responsif `06-produk-unit-usaha.html`, tombol `Login Admin` tetap tampil ringkas di sebelah kiri tombol hamburger (ikon disembunyikan di `< sm`).
- **Drawer Navigasi (`#mobile-nav`):**
  - Muncul tepat di bawah bar atas dengan `border-t border-light-outline-variant bg-light-surface-container-lowest px-page-margin-mobile py-gutter-md`.
  - Susunan vertikal berisi 6 tautan halaman + tombol penuh `Login Admin` (`bg-light-primary text-light-on-primary rounded`) pada versi Beranda Mobile.

> **Catatan Konsistensi dari Ekspor Stitch:** Pada `01-beranda-desktop.html`, `02-profil-institusi.html`, `03-program-studi.html`, `04-fasilitas-kampus.html`, `05-berita-pengumuman.html`, dan `07-detail-produk.html`, tombol hamburger mobile tidak disertakan di markup desktop; pola responsif paling lengkap terdapat pada `06-produk-unit-usaha.html` (gabungan menu desktop + hamburger + drawer mobile).

---

## 5. Komponen Footer

Seluruh footer menggunakan latar hijau tua **`bg-light-primary text-light-on-primary border-t border-light-primary-container`**.

### 5.1 Footer Lengkap Desktop (6 Halaman Publik Utama)

- **Area Atas (`max-w-7xl mx-auto px-page-margin-mobile lg:px-page-margin-desktop py-section-sm grid grid-cols-1 md:grid-cols-12 gap-gutter-xl`):**
  - **Kolom 1 — Identitas (`md:col-span-5`):**
    - Pada Beranda Desktop disertai ikon kotak `eco` (`bg-light-secondary-container text-light-on-secondary-container`) + tagline *Pendidikan Vokasi Pertanian & Agribisnis*.
    - Judul `Politeknik Pertanian Nusantara` (`font-headline text-title-lg`).
    - Alamat: *Jl. Raya Agropolitan No. 45, Kabupaten Bogor, Jawa Barat 16680, Indonesia.* (`text-light-on-primary-container max-w-sm`).
  - **Kolom 2 — Navigasi Portal (`md:col-span-3`):**
    - 5 tautan vertikal (`gap-gutter-xs`): *Profil Institusi*, *Program Studi*, *Fasilitas Kampus*, *Berita & Pengumuman*, *Produk Unit Usaha*.
  - **Kolom 3 — Hubungi Kami (`md:col-span-4`):**
    - Email (`humas@poltani-nusantara.ac.id`), Telepon (`(0251) 842-1900` dengan `tabular-nums`), dan Jam Layanan (*Senin–Jumat, 08.00–16.00 WIB* pada Beranda).
- **Bar Copyright Bawah (`border-t border-light-primary-container py-gutter-md`):**
  - Kiri: `© 2026 Politeknik Pertanian Nusantara. Hak cipta dilindungi undang-undang.` (`body-sm text-light-on-primary-container`).
  - Kanan: tautan `Portal Admin Kampus` (`label-md text-light-secondary-container hover:underline`).

### 5.2 Footer Ringkas (Halaman Detail Produk)

- Satu baris `py-gutter-lg flex flex-col sm:flex-row justify-between` berisi teks copyright di kiri dan tautan `Lihat Produk Lainnya` (`text-light-secondary-container`) di kanan.

### 5.3 Footer Mobile (`01-beranda-mobile.html`)

- Tumpukan vertikal ringkas `px-page-margin-mobile py-gutter-xl gap-gutter-md`: nama & alamat singkat, tautan horizontal wrap (*Profil*, *Program Studi*, *Fasilitas*, *Produk*), dan copyright dipisah `border-t border-light-primary-container`.

---

## 6. Komponen Card Produk

Semua kartu produk menggunakan basis `card-action` (`bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col justify-between h-full`).

### 6.1 Varian Beranda Desktop (`01-beranda-desktop.html`)

Grid 3 kolom (`grid-cols-1 md:grid-cols-3 gap-gutter-lg`):
- **Media:** `<img class="w-full h-52 object-cover">` tanpa overlay.
- **Body (`p-gutter-lg gap-gutter-sm`):**
  - Baris meta: kategori (`label-sm uppercase text-light-on-surface-variant`) di kiri + badge status `Tersedia` (`bg-light-secondary-container text-light-on-secondary-container rounded-full`) di kanan.
  - Judul produk (`font-title text-title-lg text-light-on-surface`).
  - Deskripsi ringkas (`font-body text-body-md text-light-on-surface-variant`).
- **Footer (`px-gutter-lg py-gutter-md border-t border-light-outline-variant flex items-center justify-between`):**
  - Harga & satuan satu baris (`font-mono text-mono-md text-light-primary tabular-nums`, contoh: `Rp 85.000 / 5 kg`).
  - Tautan teks `Lihat Detail` (`font-label text-label-lg text-light-secondary hover:text-light-primary`).

### 6.2 Varian Katalog Produk Interaktif (`06-produk-unit-usaha.html`)

Grid 3 kolom responsif (`grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg`) dengan hover `hover:border-light-secondary`:
- **Media (`relative overflow-hidden bg-light-surface-container`):**
  - `<img class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-300">`.
  - **Badge status overlay (`absolute top-3 right-3 rounded-full`):**
    - *Tersedia:* `bg-light-secondary-container text-light-on-secondary-container border border-light-secondary/20` + ikon `check_circle`.
    - *Stok Habis:* `bg-light-error-container text-light-on-error-container border border-light-error/20` + ikon `inventory_2` (gambar sedikit redup `opacity-90`).
- **Body (`p-gutter-lg gap-gutter-sm`):**
  - Chip kategori (`bg-light-surface-container text-light-on-surface-variant rounded px-gutter-sm py-gutter-xs label-sm uppercase`).
  - Judul produk (`title-lg group-hover:text-light-primary`).
  - Deskripsi maksimal 2 baris (`body-md line-clamp-2`).
- **Footer (`bg-light-surface-container-low/60 border-t border-light-outline-variant px-gutter-lg py-gutter-md`):**
  - Harga bertumpuk 2 baris: nominal (`font-mono text-mono-md tabular-nums`; berubah ke `text-light-on-surface-variant` saat habis) dan satuan (`body-sm`, contoh: `per kemasan 5 kg`).
  - Tombol CTA `Lihat Detail` + ikon `arrow_forward`: `button-primary` saat tersedia, `button-secondary` saat stok habis.

### 6.3 Varian Mobile (`01-beranda-mobile.html`)

- Gambar `h-44`, tanpa paragraf deskripsi untuk menghemat ruang vertikal.
- Meta kategori + badge `Tersedia`, judul produk, dan footer `Rp 85.000 / 5 kg` + tautan `Lihat Detail`.

### 6.4 Halaman Detail Produk (`07-detail-produk.html`)

- Didahului tautan kembali (`arrow_back` *Kembali ke Katalog Produk*).
- Kartu utama horizontal 12 kolom (`bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-md lg:p-gutter-xl`):
  - **Kiri (6 kolom):** Foto besar `w-full h-80 lg:h-[460px] object-cover rounded-md border border-light-outline-variant`.
  - **Kanan (6 kolom):**
    1. Baris badge: kategori netral (`bg-light-surface-container-high`) + status `Tersedia` (`bg-light-secondary-container`).
    2. Judul produk (`font-headline text-display-md-mobile lg:text-display-md`).
    3. Harga menonjol (`font-mono text-headline-lg text-light-primary tabular-nums`).
    4. Kotak spesifikasi 2×2 (`<dl class="grid grid-cols-2 gap-gutter-md p-gutter-md rounded-md bg-light-surface-container-low border border-light-outline-variant">`): *Satuan Produk*, *Stok Tersedia* (hijau mono), *Unit Produksi*, *Sertifikasi*.
    5. Deskripsi lengkap (2 paragraf).
    6. Baris aksi bawah dengan divider `border-t`: tombol utama `Hubungi Unit Usaha Kampus` (ikon `storefront`).

---

## 7. Komponen Dashboard Admin

### 7.1 Halaman Login Admin (`08-login-admin.html`)

- Tanpa navbar/footer publik; latar `bg-light-surface` penuh (`min-h-screen flex items-center justify-center`).
- Kartu login tunggal (`w-full max-w-md bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-gutter-xl`):
  - Header rata tengah: ikon `eco` dalam kotak `w-12 h-12 rounded-md bg-light-primary`, judul `Portal Admin Kampus` (`headline-md`), deskripsi singkat.
  - Formulir vertikal (`gap-gutter-md`):
    - Input `Email Institusi` (`admin@poltani-nusantara.ac.id`).
    - Input `Kata Sandi` dengan tautan `Lupa kata sandi?` di label dan tombol toggle `visibility` di sisi kanan input.
    - Checkbox `Ingat sesi saya di perangkat ini`.
    - Tombol penuh `Masuk ke Dashboard` (`button-primary w-full`).
  - Footer kartu dengan divider `border-t`: tautan `Kembali ke Beranda Portal` (`arrow_back`).

### 7.2 Shell Admin (Sidebar & Top Bar)

Digunakan konsisten pada `09-dashboard-admin.html` dan `10-kelola-produk.html`:

- **Layout:** `min-h-screen flex flex-col lg:flex-row`.
- **Sidebar Kiri (`lg:w-64 bg-light-primary text-light-on-primary lg:min-h-screen`):**
  - Header sidebar: ikon `eco` (`w-9 h-9 bg-light-secondary-container text-light-on-secondary-container`), teks `Admin Poltani` / `Portal Manajemen`, serta tombol toggle menu di mobile (`#sidebar-toggle`).
  - Daftar navigasi 7 menu (`p-gutter-md gap-gutter-xs`):
    1. `Dashboard` (`dashboard`)
    2. `Berita` (`newspaper`)
    3. `Pengumuman` (`campaign`)
    4. `Program studi` (`school`)
    5. `Fasilitas` (`domain`)
    6. `Produk` (`inventory_2`)
    7. `Pengguna` (`group`)
  - **Menu Aktif:** `bg-light-secondary text-light-on-secondary rounded`.
  - **Menu Normal:** `text-light-on-primary-container hover:bg-light-primary-container hover:text-light-on-primary rounded`.
  - Footer sidebar (`border-t border-light-primary-container`): tautan `Logout` (ikon `logout`).
- **Top Bar (`bg-light-surface-container-lowest border-b border-light-outline-variant h-16 px-page-margin-mobile lg:px-page-margin-desktop`):**
  - Kiri: judul halaman (`font-headline text-title-lg`).
  - Kanan: nama peran (`Admin Humas & Unit Usaha`) + avatar inisial `AH` (`w-9 h-9 rounded-full bg-light-primary text-light-on-primary`) pada Dashboard, atau tombol `Tambah Produk` (`button-primary`) pada Kelola Produk.

### 7.3 Konten Dashboard Admin (`09-dashboard-admin.html`)

- **Baris KPI (4 kolom: `grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg`):**
  - Kartu metrik putih (`rounded-md p-gutter-lg border border-light-outline-variant`) berisi label `label-md`, angka besar `font-headline text-display-md text-light-primary tabular-nums`, dan keterangan tambahan `body-sm`:
    1. Total Berita Terbit — `42` (`+3 artikel bulan ini`)
    2. Program Studi Aktif — `12` (`6 Prodi D3 & 6 Prodi D4`)
    3. Produk Unit Usaha — `18` (`15 tersedia, 3 habis`)
    4. Pengumuman Aktif — `4` (`PMB & Registrasi Ulang`)
- **Baris Konten Utama (`grid-cols-1 lg:grid-cols-12 gap-gutter-xl`):**
  - **Aktivitas Pembaruan Konten (`lg:col-span-8`):** Kartu putih `rounded-lg p-gutter-lg`, header judul + tautan `Kelola Produk`, daftar aktivitas dipisah `divide-y divide-light-outline-variant` (deskripsi + unit/aktor + tanggal kanan).
  - **Aksi Cepat (`lg:col-span-4`):** Kartu krem `bg-light-surface-container-low rounded-lg p-gutter-lg`, berisi tombol `Tambah Produk Baru` (`button-primary`, ikon `add_box`) dan `Tulis Berita Kampus` (`button-secondary`, ikon `edit_note`).

### 7.4 Modul Kelola Produk (`10-kelola-produk.html`)

- **Search & Summary Bar:** Input pencarian (`max-w-md`, ikon `search` kiri) + ringkasan jumlah (`Menampilkan 1–4 dari 6 produk`, `tabular-nums`).
- **Tabel Produk (`rounded-lg border border-light-outline-variant overflow-x-auto bg-light-surface-container-lowest`):**
  - Header `bg-light-surface-container-low border-b`, 7 kolom: `Gambar` (`48×48px rounded object-cover`), `Nama Produk`, `Kategori`, `Harga` (`font-mono tabular-nums`), `Stok` (`font-mono tabular-nums`), `Status` (badge `Tersedia` / `Stok Habis`), `Aksi` (tombol `Edit` dan `Hapus` berborder halus; hover `Hapus` memakai `bg-light-error-container`).
  - Menyertakan *empty state* saat pencarian tidak menemukan hasil.
- **Paginasi:** Tombol `Sebelumnya`, nomor halaman aktif (`w-8 h-8 rounded bg-light-primary text-light-on-primary`) & non-aktif (border putih), dan `Berikutnya` (4 item/halaman).
- **Panel Formulir Tambah / Edit Produk (`#product-form-panel`, `rounded-lg p-gutter-lg`):**
  - Grid 2 kolom (`grid-cols-1 md:grid-cols-2 gap-gutter-md`): Nama Produk, Kategori (`select`), Deskripsi Produk (`textarea` 2 kolom), Harga (`number` mono), Stok (`number` mono) + Satuan, Status Ketersediaan (`select`: *Tersedia*, *Stok Habis*, *Nonaktif*).
  - **Upload Gambar:** Dropzone `border-2 border-dashed border-light-outline-variant bg-light-surface-container-low rounded-md` dengan ikon `cloud_upload` dan keterangan format (*JPG/PNG, maks. 2 MB*).
  - Footer formulir (`border-t`): tombol `Batal` (`reset`, outline) dan `Simpan Produk` (`button-primary`).

---

## 8. Layout Halaman Publik

Semua halaman publik menggunakan struktur luar `min-h-screen flex flex-col` dengan ritme latar bergantian antara krem utama (`#FCF9F1`), krem sekunder (`#F6F3EB` + `border-y`), dan header hijau tua (`#012D1D`) untuk halaman dalam.

### 8.1 Beranda Desktop (`01-beranda-desktop.html` — `1366 × 4792 px`)

1. **Navbar Sticky** (`80px`).
2. **Hero Section:** Full-bleed foto `min-h-[540px]` + gradient kiri-ke-kanan (`from-light-primary/95 via-light-primary/80 to-light-primary/35`), badge status, headline `display-lg`, deskripsi `body-lg`, 2 CTA (*Eksplorasi Program Studi* hijau `secondary` + *Katalog Produk Kampus* putih `secondary`).
3. **Sambutan Direktur & Profil Singkat (`lg:grid-cols-12`):** 7 kolom kartu putih Sambutan Direktur (foto + kutipan + nama) + 5 kolom kartu krem Profil Singkat (deskripsi + 3 statistik: `12`, `45 Ha`, `94%` + tautan sejarah).
4. **Visi dan Misi (latar krem low, `lg:grid-cols-12`):** 5 kolom panel hijau tua (`bg-light-primary`) Visi 2035 + 7 kolom kartu putih Misi Utama (grid 2×2 dengan ikon `check_circle`).
5. **Berita Terbaru & Pengumuman (`lg:grid-cols-12`):** 8 kolom Berita (1 kartu featured horizontal 6:6 dengan gambar + 2 kartu teks sejajar) + 4 kolom sidebar Pengumuman putih (header ikon `campaign` + badge angka `4`, daftar 4 item dipisah divider, indikator `badge-dot` hijau pada pengumuman terbaru).
6. **Program Studi Unggulan (latar krem low):** Header + tombol `Lihat 12 Program Studi`, grid 4 kolom (`lg:grid-cols-4`) kartu putih dengan ikon kotak `bg-light-secondary-container`, label jenjang/akreditasi, judul, deskripsi, dan tautan `Detail Program`.
7. **Fasilitas Kampus (`lg:grid-cols-12`):** 6 kolom foto besar `Smart Greenhouse` + 6 kolom narasi dan grid 2×2 kartu fasilitas ringkas (*Smart Greenhouse*, *Lab Kultur Jaringan*, *Workshop Alsintan*, *Unit Pascapanen*) + tautan galeri.
8. **Produk Unggulan Unit Usaha (latar krem low):** Header + tombol `Lihat Semua Produk`, grid 3 kolom (`md:grid-cols-3`) `card-action`.
9. **Testimoni Lulusan & Industri:** Grid 2 kolom (`md:grid-cols-2`) `blockquote` putih dengan avatar inisial (`RA`, `SW`) dan identitas alumni/mitra.
10. **Footer Lengkap.**

### 8.2 Beranda Mobile (`01-beranda-mobile.html` — `390 × 4510 px`)

Tumpukan 1 kolom berurutan dari atas ke bawah dengan margin horizontal `16px` dan padding section `40px`:
1. Navbar Mobile (`h-16`) + Drawer Menu tersembunyi.
2. Hero vertikal (`min-h-[420px]`, gradient bawah-ke-atas, teks rata bawah, 2 tombol penuh bertumpuk).
3. Sambutan Direktur (foto `64×64px` di samping nama).
4. Profil Singkat (3 kolom statistik ringkas).
5. Visi (panel hijau tua) & Misi (kartu putih, daftar 3 poin).
6. Berita Terbaru (1 kartu gambar + 1 kartu teks).
7. Pengumuman (2 item ringkas + badge angka `4`).
8. Program Studi (3 kartu vertikal).
9. Fasilitas Kampus (1 foto `h-48` + grid 2 kolom kartu ringkas).
10. Produk Unit Usaha (2 kartu produk vertikal).
11. Testimoni Alumni (1 `blockquote`).
12. Footer Mobile ringkas.

### 8.3 Pola Header Halaman Dalam (Halaman 2–6)

Seluruh halaman dalam (kecuali Detail Produk) dibuka dengan **Page Header Banner** berlatar hijau tua (`bg-light-primary text-light-on-primary py-section-sm`):
- Label kategori uppercase (`text-light-secondary-container`).
- Judul halaman (`font-headline text-display-md-mobile lg:text-display-md`).
- Subjudul deskripsi (`body-lg text-light-on-primary-container max-w-prose`).
- (Khusus Halaman 5 & 6): terintegrasi bar pencarian & pill filter kategori di bawah subjudul.

### 8.4 Ringkasan Layout Setiap Halaman Dalam

| Halaman | File HTML | Layout Utama |
| :--- | :--- | :--- |
| **Profil Institusi** | `02-profil-institusi.html` | Banner + Split 7:5 (*Sejarah & Timeline 3 kartu tahun* : *Aside foto & tabel `<dl>` Informasi Institusi*) + Band Visi & Misi 5:7 |
| **Program Studi** | `03-program-studi.html` | Banner + Grid 3 kolom (`lg:grid-cols-3`) berisi 6 kartu `card-elevated` (foto `h-48`, label jenjang & akreditasi, durasi `mono-md`, judul, deskripsi) |
| **Fasilitas Kampus** | `04-fasilitas-kampus.html` | Banner + Grid 2 kolom (`md:grid-cols-2 gap-gutter-xl`) berisi 4 kartu galeri besar (foto `h-64`, label kategori, judul `headline-md`, deskripsi) |
| **Berita & Pengumuman** | `05-berita-pengumuman.html` | Banner + Pencarian & pill kategori + Split 5:7 (*Daftar Berita kiri* dengan highlight `border-2 border-light-primary` untuk item aktif : *Panel Detail Artikel kanan* dengan foto `h-64 lg:h-80`, badge, metadata, dan isi artikel) |
| **Produk Unit Usaha Kampus** | `06-produk-unit-usaha.html` | Banner + Panel Search & Filter Kategori (`Semua`, `Tanaman Pangan`, `Perkebunan`, `Hasil Olahan`, `Sarana Tani`) + Counter hasil & tombol `Reset Filter` + Grid 3 kolom 6 kartu produk + *Empty State* |
| **Detail Produk** | `07-detail-produk.html` | Tanpa banner gelap; langsung konten di latar krem: tautan kembali + Kartu Detail 6:6 (foto besar : info, harga, spesifikasi 2×2, deskripsi, CTA) + Footer ringkas |

---

## 9. Daftar Komponen Kanonik di Design System Stitch

Tercatat dari metadata `list_design_systems` proyek ini:
- **Badge:** `badge-numeric`, `badge-status`, `badge-neutral`, `badge-dot`
- **Button:** `button-primary`, `button-primary-disabled`, `button-secondary`, `button-icon`, `button-with-icon`
- **Card:** `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`, `card-featured`
- **Typography:** `typography-display`, `typography-body`, `typography-label`
