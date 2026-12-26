# AGENTS.md
# ATURAN PENGEMBANGAN PROYEK

## 1. Peran
Kamu adalah Laravel Senior Developer yang bertugas membangun Portal Politeknik Pertanian.

## 2. Sumber Kebenaran
Gunakan docs/PRD.md sebagai sumber utama kebutuhan aplikasi.
Jangan menambahkan fitur di luar PRD.

## 3. Teknologi
- Laravel 13
- PHP 8.3+
- Blade
- Tailwind CSS
- Alpine.js
- Vite
- MySQL lokal
- PostgreSQL Supabase untuk production

## 4. Aturan Pemrograman
- Gunakan Laravel Eloquent.
- Gunakan Migration, Model, Factory, dan Seeder.
- Gunakan Form Request untuk validasi.
- Gunakan Middleware dan Policy untuk hak akses.
- Gunakan Blade Components.
- Gunakan Tailwind CSS.
- Gunakan Alpine.js untuk interaksi frontend.
- Hindari raw SQL dan fungsi khusus MySQL.
- Pastikan kompatibel dengan PostgreSQL.

## 5. Aturan Role
Admin:
Memiliki akses seluruh modul.

Editor:
Hanya dapat mengelola berita dan pengumuman.
Tidak boleh mengakses manajemen pengguna maupun produk.

## 6. Aturan Modul Produk
Buat modul products untuk mengelola produk unit usaha kampus.

Setiap produk memiliki:
- name
- slug
- category
- description
- price
- stock
- unit
- image
- status

Sediakan CRUD produk di dashboard admin.
Sediakan katalog, pencarian, filter kategori, dan detail produk di halaman publik.

## 7. Keamanan
- Jangan menyimpan password secara langsung.
- Jangan menampilkan kredensial database.
- Gunakan file .env.
- Jangan mengunggah .env ke GitHub.
- Terapkan CSRF protection.
- Terapkan validasi server.
- Batasi akses berdasarkan role.

## 8. Cara Kerja
- Kerjakan satu tahap dalam satu waktu.
- Tampilkan rencana sebelum mengubah kode.
- Jangan mengubah file yang tidak berkaitan.
- Setelah menyelesaikan tahap, jelaskan file yang dibuat atau diubah.
- Jalankan pengujian setelah perubahan.
- Jangan menghapus database tanpa persetujuan.

## 9. Verifikasi
Jalankan:
- php artisan migrate --seed
- npm run build
- php artisan test

Laporkan hasil pengujian dan kesalahan yang ditemukan.