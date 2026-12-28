# Prompt deploy (Antigravity / OpenCode)

```
Siapkan proyek ini untuk deploy ke Vercel dengan database Supabase PostgreSQL (session pooler). Buat vercel.json dan konfigurasi PHP serverless yang mendukung versi Laravel proyek ini. Vercel tidak bisa menyimpan file permanen, jadi upload dan unduhan perangkat ajar harus memakai Supabase Storage (protokol S3), termasuk file contoh dari seeder. Atur juga session, cache, dan log agar jalan di serverless. Jangan merusak versi lokal dan jangan menulis rahasia ke file yang di-commit. Simpan prompt ini ke docs/prompt-deploy.md. Terakhir, jelaskan langkah di Supabase dan daftar environment variable yang harus saya isi di Vercel.
```

```
Deploy Vercel gagal dengan error: [STATIC_BUILD_NO_OUT_DIR] No Output Directory named "dist" found  Perbaiki vercel.json: set "framework": null dan "outputDirectory": "public". Pastikan route Laravel tetap jalan lewat api/, aset di public/build tetap bisa diakses, dan file .php di public tidak tampil sebagai file statis (cek juga .vercelignore).  Tambahkan prompt ini ke docs/prompt-deploy.md, lalu commit dan push. Jangan commit .env atau .env.production, dan jangan tulis password atau key di file mana pun.
```
