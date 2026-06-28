<div align="center">

# 🎓 SIAKAD
### Sistem Informasi Akademik Sederhana

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

> Proyek ini dibuat sebagai Tugas Besar Mata Kuliah **Pemrograman Web II**
> di Universitas Suryakancana Cianjur.

</div>

---

## 📌 Tentang Proyek

SIAKAD adalah aplikasi web yang dirancang untuk membantu pengelolaan data akademik secara digital. Mulai dari pengelolaan data dosen, mahasiswa, mata kuliah, jadwal perkuliahan, hingga pengisian Kartu Rencana Studi (KRS) oleh mahasiswa — semuanya bisa dilakukan dalam satu platform.

---

## ⚙️ Teknologi yang Dipakai

| Komponen | Teknologi |
|---|---|
| Backend Framework | Laravel 12 |
| Autentikasi | Laravel Breeze |
| Bahasa Pemrograman | PHP 8.2 |
| Tampilan (Frontend) | Bootstrap 5 + Font Awesome 6 |
| Database | MySQL |
| ORM | Eloquent Laravel |
| Version Control | Git & GitHub |

---

## ✨ Fitur Aplikasi

### 🔐 Autentikasi & Hak Akses
- Login dan logout dengan sistem autentikasi Laravel
- Terdapat **2 role pengguna**: Admin dan Mahasiswa
- Setiap halaman dilindungi middleware sesuai role

### 🛠️ Fitur Admin
- ✅ Kelola data **Dosen** (Tambah, Edit, Hapus, Lihat)
- ✅ Kelola data **Mahasiswa** (Tambah, Edit, Hapus, Lihat)
- ✅ Kelola data **Mata Kuliah** (Tambah, Edit, Hapus, Lihat)
- ✅ Kelola data **Jadwal Perkuliahan** (Tambah, Edit, Hapus, Lihat)
- ✅ Monitoring **KRS** seluruh mahasiswa
- ✅ Dashboard dengan statistik data

### 🎓 Fitur Mahasiswa
- ✅ Melihat jadwal perkuliahan yang tersedia
- ✅ Mengambil mata kuliah (input KRS)
- ✅ Membatalkan / drop mata kuliah
- ✅ Dashboard ringkasan KRS pribadi

---

## 🚀 Cara Menjalankan Project

### Prasyarat
Pastikan sudah terinstall:
- PHP >= 8.2
- Composer
- MySQL (XAMPP/Laragon)
- Node.js & NPM

### Langkah Instalasi

```bash
# Clone repository ini
git clone https://github.com/USERNAME/tubes-siakad-ifa24-5520124009-ikhsan.git

# Masuk ke direktori project
cd tubes-siakad-ifa24-5520124009-ikhsan

# Install semua package PHP
composer install

# Install package frontend
npm install && npm run build

# Salin file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Konfigurasi Database

Buka file `.env` lalu sesuaikan:
```env
DB_DATABASE=siakad
DB_USERNAME=root
DB_PASSWORD=
```

### Jalankan Migrasi & Seeder

```bash
php artisan migrate --seed
```

### Jalankan Aplikasi

```bash
php artisan serve
```

Buka browser dan akses: **https://ikhsan.ifalgorithm24.web.id/**

---

## 🔑 Akun Login Default

| Role | Email | Password |
|------|-------|----------|
| 👨‍💼 Admin | admin@siakad.com | password |
| 🎓 Mahasiswa | ikhsan@siakad.com | password |

---

## 👨‍💻 Profil Pengembang

<table>
  <tr>
    <td><b>Nama</b></td>
    <td>Ikhsan Salman Alfaris</td>
  </tr>
  <tr>
    <td><b>NPM</b></td>
    <td>5520124009</td>
  </tr>
  <tr>
    <td><b>Kelas</b></td>
    <td>IF A 2024</td>
  </tr>
  <tr>
    <td><b>Mata Kuliah</b></td>
    <td>Pemrograman Web II — IF53413</td>
  </tr>
  <tr>
    <td><b>Dosen Pengampu</b></td>
    <td><i>Lalan Jaelani, ST., M.Kom</i></td>
  </tr>
  <tr>
    <td><b>Universitas</b></td>
    <td>Universitas Suryakancana Cianjur</td>
  </tr>
</table>

---

<div align="center">

Dibuat dengan ❤️ menggunakan Laravel &nbsp;•&nbsp; IF A 24 &nbsp;•&nbsp; 2026

</div>

