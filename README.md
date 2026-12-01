<div align="center">

  <!-- Laravel -->
  <img src="https://icon.icepanel.io/Technology/svg/Laravel.svg" width="120" alt="Laravel Logo">

  # Website Portofolio Fotografi untuk Mendalami Pembelajaran Web Framework -- Güss & Bjourdan

  **Ujian Akhir Semester Mata Kuliah Pemrograman Web Framework**
  
  [![Laravel](https://img.shields.io/badge/Laravel-v13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
  [![PHP](https://img.shields.io/badge/PHP-v8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://php.net)

  <p align="center">
    Sistem berbasis web  yang dibangun menggunakan framework Laravel untuk memenuhi tugas kelompok Pemrograman Web Framework.
  </p>

</div>

---

## Instalasi

Ikuti langkah berikut dari atas ke bawah. Project ini menggunakan SQLite, jadi Anda tidak perlu memasang atau mengatur MySQL.

### 1. Pasang program yang dibutuhkan

Pastikan komputer Anda memiliki:

- PHP 8.3 atau lebih baru, dengan ekstensi `pdo_sqlite` aktif
- Composer
- Node.js 20.19+ atau 22.12+ (npm ikut terpasang bersama Node.js)

### 2. Download project

Salin perintah berikut ke terminal, lalu tekan Enter:

```sh
git clone https://github.com/Abix-1/ProjectFramewrok.git
cd ProjectFramewrok
```

Perintah pertama mengunduh project. Perintah kedua masuk ke folder project. Semua perintah selanjutnya harus dijalankan dari folder ini.

### 3. Siapkan project

Jalankan:

```sh
composer run setup
```

Tunggu sampai proses selesai. Perintah ini memasang paket yang dibutuhkan, membuat file `.env` dari `.env.example`, membuat kunci aplikasi, menyiapkan database SQLite, dan membangun file frontend. Anda tidak perlu mengunduh `.env` dari GitHub atau membuatnya sendiri.

### 4. Jalankan website

Setelah setup selesai, jalankan:

```sh
composer run dev
```

Biarkan terminal tetap terbuka. Buka alamat yang muncul di terminal, biasanya `http://localhost:8000`, di browser. Untuk mematikan server, kembali ke terminal dan tekan `Ctrl+C`.

### Jika ada pesan error

- `composer` tidak dikenali: pasang Composer, lalu tutup dan buka kembali terminal.
- `npm` tidak dikenali: pasang Node.js, lalu tutup dan buka kembali terminal.
- `could not find driver`: aktifkan ekstensi PHP `pdo_sqlite`.
- Jika setup berhenti karena file `.env` belum ada, jalankan `Copy-Item .env.example .env` di PowerShell atau `cp .env.example .env` di macOS/Linux, lalu ulangi `composer run setup`.

---

## Tentang Project

Güss & Bjourdan adalah website yang dirancang untuk mempelajari cara menggunakan framework untuk merancang website. Sistem ini memanfaatkan arsitektur MVC (Model-View-Controller) milik Laravel untuk memastikan kode tetap terstruktur, aman, dan *scalable*.

### Fitur Utama

paralax ciuy
coming soon 2027

---

## Tech Stack

- **Framework**  : [Laravel 13.x](https://laravel.com)
- **Language**  : PHP 8.4+
- **Frontend** : Blade Templating, Tailwind CSS, Alpine.js
- **Version Control**  : Git & GitHub

---

## Anggota Kelompok

| NIM | Nama | GitHub |
| :---: | :--- | :--- |
| `2501010284` | **Hermawan Setiawan** | [@AkatsuMiku](https://github.com/AkatsuMiku) |
| `2501010286` | **I Nyoman Arjun Setiawan** | [@ArjunS](https://github.com/arjunsetiawan020605-wq) |
| `2501010285` | **Ida Bagus Wibawa** | [@guswii](https://github.com/guswii) |
| `2501010234` | **Komang Abie Raditya Mahotama** | [@Abix-1](https://github.com) |
| `2501010222` | **I Komang Duta Parasara** | [@duta-x777](https://github.com/duta-x777) |

---

Projek ini dibuat untuk keperluan akademik mata kuliah **Pemrograman Web Framework**.
