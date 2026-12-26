# PRODUCT REQUIREMENT DOCUMENT (PRD)
# PORTAL POLITEKNIK PERTANIAN

## 1. Latar Belakang dan Tujuan

Portal Politeknik Pertanian merupakan aplikasi berbasis web yang berfungsi sebagai pusat informasi resmi institusi perguruan tinggi. Aplikasi ini menyediakan informasi mengenai profil kampus, berita, pengumuman, program studi, fasilitas, dan produk unit usaha kampus.

Tujuan utama aplikasi adalah mempermudah masyarakat memperoleh informasi mengenai institusi serta memperkenalkan produk hasil kegiatan unit usaha kampus kepada masyarakat luas.

## 2. Pengguna Aplikasi

1. Pengunjung:
   - Melihat halaman beranda.
   - Melihat profil dan visi misi kampus.
   - Melihat program studi dan fasilitas.
   - Membaca berita dan pengumuman.
   - Melihat katalog produk unit usaha kampus.
   - Melihat detail produk.

2. Editor:
   - Login ke dashboard.
   - Menambah berita.
   - Mengubah berita.
   - Menghapus berita.
   - Mengelola pengumuman.

3. Admin:
   - Memiliki seluruh hak akses editor.
   - Mengelola profil kampus.
   - Mengelola visi dan misi.
   - Mengelola program studi.
   - Mengelola fasilitas.
   - Mengelola berita dan pengumuman.
   - Mengelola produk unit usaha kampus.
   - Mengelola pengguna dan hak akses.

## 3. Fitur Halaman Publik

### A. Beranda
- Navbar dan logo kampus.
- Hero section atau banner utama.
- Sambutan pimpinan.
- Informasi singkat profil kampus.
- Berita terbaru.
- Pengumuman terbaru.
- Informasi program studi.
- Informasi fasilitas.
- Produk unggulan unit usaha kampus.
- Footer dan tautan informasi kampus.

### B. Halaman Profil
- Sejarah singkat kampus.
- Visi.
- Misi.

### C. Halaman Program Studi
- Daftar program studi.
- Deskripsi program studi.
- Informasi program studi.

### D. Halaman Fasilitas
- Daftar fasilitas kampus.
- Foto dan deskripsi fasilitas.

### E. Halaman Berita
- Daftar berita.
- Pencarian berita.
- Detail berita.

### F. Halaman Pengumuman
- Daftar pengumuman.
- Detail pengumuman.

### G. Modul Khusus: Produk Unit Usaha Kampus
- Menampilkan katalog produk.
- Menampilkan foto produk.
- Menampilkan nama produk.
- Menampilkan kategori produk.
- Menampilkan harga produk.
- Menampilkan deskripsi produk.
- Menampilkan stok atau ketersediaan.
- Pencarian produk.
- Filter berdasarkan kategori.
- Detail produk berdasarkan slug.

## 4. Fitur Admin

- Login dan logout.
- Dashboard admin.
- CRUD hero slider.
- CRUD profil dan visi misi.
- CRUD berita.
- CRUD pengumuman.
- CRUD program studi.
- CRUD fasilitas.
- CRUD testimoni.
- CRUD tautan kampus.
- CRUD produk unit usaha kampus.
- Manajemen pengguna.
- Pengaturan role admin dan editor.

## 5. Hak Akses

### Admin
Memiliki akses penuh terhadap seluruh modul dan manajemen pengguna.

### Editor
Hanya memiliki akses untuk mengelola berita dan pengumuman.

Editor tidak diperbolehkan mengakses manajemen pengguna maupun modul produk.

### Pengunjung
Hanya dapat mengakses halaman publik tanpa login.

## 6. Struktur Data

Tabel database yang digunakan:

1. users
2. posts
3. announcements
4. pages
5. study_programs
6. facilities
7. hero_slides
8. testimonials
9. site_links
10. products

Tabel products merupakan tabel utama modul khusus Project 16.

## 7. Struktur Data Products

- id
- name
- slug
- category
- description
- price
- stock
- unit
- image
- status
- created_at
- updated_at

## 8. Kebutuhan Nonfungsional

- Tampilan responsif.
- Validasi dilakukan di server.
- Menggunakan CSRF protection.
- Password disimpan dalam bentuk hash.
- Menggunakan pagination.
- Slug setiap konten harus unik.
- Hak akses dilindungi middleware dan Policy.
- Kode dapat berjalan di MySQL dan PostgreSQL.
- Gambar produk disimpan menggunakan Storage.
- Halaman publik dapat diakses tanpa login.

## 9. Teknologi

- Laravel 13.
- PHP 8.3 atau lebih baru.
- Blade.
- Tailwind CSS.
- Alpine.js.
- Vite.
- MySQL 8 untuk database lokal.
- PostgreSQL Supabase untuk database online.
- Supabase Storage untuk gambar.
- GitHub untuk version control.
- Vercel untuk deployment.

## 10. Di Luar Lingkup

- Sistem pembayaran online.
- Transaksi penjualan online.
- Keranjang belanja.
- Sistem pengiriman produk.
- Sistem akademik mahasiswa.

## 11. Kriteria Selesai

1. Seluruh halaman publik dapat dibuka tanpa login.
2. Produk yang ditambahkan admin tampil di katalog publik.
3. Admin dapat melakukan CRUD produk.
4. Produk memiliki slug unik.
5. Pengunjung dapat mencari dan memfilter produk.
6. Editor dapat mengelola berita dan pengumuman.
7. Editor mendapatkan respons HTTP 403 ketika membuka manajemen pengguna.
8. Seluruh validasi berjalan di server.
9. Aplikasi responsif pada resolusi 360 px dan 1366 px.
10. Minimal lima feature test berhasil dijalankan.
11. Database berjalan menggunakan PostgreSQL Supabase.
12. Aplikasi dapat diakses melalui URL Vercel.