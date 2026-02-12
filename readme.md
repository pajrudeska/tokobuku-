# Sistem Inventaris dan Peminjaman Buku Berbasis Web

Proyek ini merupakan tugas praktik pembuatan **web internal toko buku** sederhana menggunakan PHP dan MySQL.  
Fitur utama:
- Menampilkan daftar buku dengan fitur pencarian berdasarkan nama buku (halaman publik)
- Manajemen data buku dan penerbit (tambah, ubah, hapus) tanpa login (halaman admin)
- Desain modern menggunakan Tailwind CSS + dark mode

Struktur Folder

```
toko-buku/
├── data.sql        # File SQL untuk membuat database + data awal
├── koneksi.php     # File koneksi ke database MySQL
├── index.php       # Halaman utama (daftar buku + pencarian)
├── admin.php       # Halaman admin (CRUD buku & penerbit)
└── README.md       # Cara penggunaan
```

## Persyaratan Sistem

- XAMPP / Laragon / MAMP (Apache + MySQL)
- PHP ≥ 7.4
- MySQL / MariaDB
- Browser modern (Chrome, Edge, Firefox)

## Cara Instalasi & Menjalankan

1. **Siapkan folder proyek**
   - Buat folder baru di `htdocs` (XAMPP) atau `www` (Laragon)
   - Namai sesuai instruksi: `kelas_nama_peserta` (contoh: `XIIRPL_Ali`)

2. **Copy semua file**
   - Salin keempat file di atas ke dalam folder tersebut

3. **Buat database**
   - Buka **phpMyAdmin** (biasanya `http://localhost/phpmyadmin`)
   - Buat database baru bernama `toko_buku`
   - Pilih tab **Import** → pilih file `data.sql` → klik **Go**

4. **Jalankan aplikasi**
   - Pastikan Apache dan MySQL sudah running di XAMPP
   - Buka browser dan akses:
     - Halaman utama:  
       http://localhost/kelas_nama_peserta/index.php
     - Halaman admin:  
       http://localhost/kelas_nama_peserta/admin.php

## Fitur Utama

- **Halaman Beranda (index.php)**
  - Menampilkan semua buku dalam tampilan card modern
  - Pencarian real-time berdasarkan **Nama Buku**
  - Desain responsif & dark mode

- **Halaman Admin (admin.php)**
  - Tab Buku & Penerbit
  - Tambah data baru (Add)
  - Edit data (Edit)
  - Hapus data (Delete) dengan konfirmasi
  - Form dalam modal modern (glassmorphism style)


- Halaman Beranda  
  ![Halaman Beranda](screenshot/index.jpeg)

- Halaman Admin – Tab Buku  
  ![Admin Buku](screenshot/admin_buku.jpeg)

- Halaman Admin – Tab Penerbit  
  ![Admin Penerbit](screenshot/admin_penerbit.jpeg)
