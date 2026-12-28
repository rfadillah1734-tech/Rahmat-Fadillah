# PRD: Portal Universitas Pendidikan

**Nama:** Rahmat Fadillah | **NIM:** C030325037 | **Absen/Project:** 10

## 1. Latar belakang dan tujuan
Portal resmi sebuah universitas pendidikan (institusi contoh) untuk menyampaikan informasi kampus dan menyediakan **repositori perangkat ajar yang dapat diunduh**.

## 2. Pengguna dan hak akses
| Peran | Hak akses |
|---|---|
| Pengunjung (tanpa login) | Membaca semua halaman publik, mencari, menyaring, dan mengunduh perangkat ajar |
| Admin (login) | Mengelola (CRUD) berita, pengumuman, program studi, fasilitas, dan perangkat ajar; mengubah sambutan serta visi-misi |

Tidak ada pendaftaran akun dari publik. Akun admin dibuat lewat seeder dengan password dari `.env`.

## 3. Fitur publik
- Beranda: hero, sambutan rektor, berita terbaru, pengumuman, visi-misi, program studi, fasilitas, perangkat ajar terbaru, footer.
- Daftar dan detail berita serta pengumuman.
- **Repositori perangkat ajar:** daftar berhalaman, pencarian judul, filter program studi, jenis, dan semester, halaman detail, tombol unduh, dan jumlah unduhan.

## 4. Fitur admin
- Login dan logout.
- Dashboard berisi jumlah data dan total unduhan.
- CRUD semua konten, termasuk unggah berkas perangkat ajar (PDF, DOCX, PPTX; maksimal 4 MB) dan status terbit/draf.

## 5. Data
| Tabel | Kolom utama |
|---|---|
| users | name, email, password |
| study_programs | name, slug, level, description |
| teaching_materials | study_program_id, title, slug, type (RPP, modul ajar, media, asesmen), semester (1-8), author, description, file_path, file_size, download_count, is_published |
| news | title, slug, body, image_path, published_at |
| announcements | title, slug, body, published_at |
| facilities | name, description, image_path |
| site_settings | key, value (sambutan, visi, misi) |

Relasi: satu program studi memiliki banyak perangkat ajar.

## 6. Kebutuhan teknis
- Laravel 13, Blade, Tailwind CSS, Alpine.js.
- MySQL untuk lokal; PostgreSQL Supabase dan Vercel untuk online.
- Berkas unggahan online disimpan di Supabase Storage, karena penyimpanan Vercel tidak permanen.
- Responsif pada lebar 360 px dan 1366 px.
- Validasi input, proteksi CSRF, rute admin dilindungi, `.env` tidak diunggah.

## 7. Kriteria selesai
- [ ] Semua bagian beranda tampil dengan data dari database.
- [ ] Pencarian dan ketiga filter bekerja.
- [ ] Unduhan berhasil dan jumlah unduhan bertambah.
- [ ] Berkas berstatus draf tidak bisa dilihat atau diunduh publik.
- [ ] Admin dapat tambah, ubah, dan hapus data; pengunjung tidak bisa membuka halaman admin.
- [ ] Tampilan rapi di 360 px dan 1366 px.
- [ ] Versi online dapat dibuka tanpa login.
