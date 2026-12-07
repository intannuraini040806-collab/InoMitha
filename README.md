# 🌸 InoMitha
### Sistem Informasi Manajemen Toko

**InoMitha** merupakan aplikasi berbasis web yang dikembangkan untuk membantu pengelolaan operasional toko secara digital dan terintegrasi. Aplikasi ini dirancang untuk mempermudah pengelolaan produk, kategori, pelanggan, transaksi penjualan, persediaan barang, serta pemantauan aktivitas bisnis dalam satu sistem.

InoMitha menerapkan konsep **Enterprise System** melalui integrasi fungsi pengelolaan sumber daya dan hubungan pelanggan dalam satu aplikasi. Sistem ini menggabungkan konsep **Enterprise Resource Planning (ERP)** dan **Customer Relationship Management (CRM)** untuk mendukung kegiatan operasional toko secara lebih efektif, terstruktur, dan efisien.

---

## 🎯 Tujuan Pengembangan

Pengembangan InoMitha bertujuan untuk:

- Mendigitalisasi proses operasional dan manajemen toko.
- Mengintegrasikan pengelolaan produk, pelanggan, transaksi, dan persediaan.
- Mempermudah pemantauan aktivitas serta kondisi bisnis.
- Mendukung pengambilan keputusan berdasarkan informasi yang tersedia.
- Menerapkan konsep ERP dan CRM dalam sebuah sistem informasi enterprise.

---

## ✨ Fitur dan Modul Aplikasi

### 👑 1. Administrator

Administrator memiliki hak akses untuk mengelola dan memantau aktivitas sistem secara menyeluruh, meliputi:

- **Dashboard:** Menampilkan ringkasan informasi dan statistik bisnis.
- **Manajemen Produk:** Mengelola data produk dan informasi barang.
- **Manajemen Kategori:** Mengatur pengelompokan produk.
- **Manajemen Pelanggan:** Mengelola informasi dan data pelanggan.
- **Transaksi Penjualan:** Mengelola dan memantau transaksi penjualan.
- **Manajemen Stok:** Memantau serta mengelola persediaan barang.
- **Laporan Penjualan:** Menampilkan informasi dan riwayat penjualan.
- **AI Business Assistant:** Memberikan dukungan informasi dan analisis terkait aktivitas bisnis.

### 🛍️ 2. Petugas

Petugas membantu pelaksanaan operasional toko melalui fitur sesuai hak akses yang diberikan, meliputi:

- Mengakses dashboard petugas.
- Membantu proses transaksi penjualan.
- Mengakses informasi produk.
- Membantu pengelolaan data pelanggan.
- Memantau informasi persediaan barang.
- Menjalankan aktivitas operasional sesuai kewenangan.

### 🤖 3. AI Business Assistant

AI Business Assistant merupakan asisten berbasis kecerdasan buatan yang terintegrasi dengan Gemini API. Fitur ini dirancang untuk membantu pengguna memperoleh informasi dan dukungan dalam memahami aktivitas serta kondisi bisnis.

---

## 🏢 Implementasi Konsep Enterprise System

InoMitha menerapkan dua konsep utama dalam Enterprise System, yaitu ERP dan CRM.

### 1. Enterprise Resource Planning (ERP)

**ERP** merupakan sistem yang mengintegrasikan berbagai proses dan sumber daya operasional organisasi ke dalam satu sistem terpusat.

Pada InoMitha, konsep ERP diterapkan melalui modul berikut:

| Modul | Implementasi dalam InoMitha |
|---|---|
| Manajemen Produk | Mengelola informasi dan data produk toko. |
| Manajemen Kategori | Mengelompokkan produk berdasarkan kategori. |
| Manajemen Stok | Memantau dan mengelola persediaan barang. |
| Transaksi Penjualan | Mencatat dan mengelola aktivitas penjualan. |
| Laporan Penjualan | Menyajikan informasi transaksi dan hasil penjualan. |
| Dashboard | Menampilkan ringkasan informasi operasional dan bisnis. |

**Tujuan penerapan ERP:** Mengintegrasikan proses operasional toko, terutama pengelolaan produk, persediaan, dan penjualan, agar informasi dapat dikelola secara lebih terstruktur dan saling mendukung.

### 2. Customer Relationship Management (CRM)

**CRM** merupakan pendekatan pengelolaan hubungan antara bisnis dan pelanggan untuk meningkatkan kualitas pelayanan serta mempertahankan hubungan dengan pelanggan.

Pada InoMitha, konsep CRM diterapkan melalui modul berikut:

| Modul | Implementasi dalam InoMitha |
|---|---|
| Manajemen Pelanggan | Menyimpan dan mengelola informasi pelanggan. |
| Riwayat Transaksi | Membantu melihat catatan pembelian pelanggan melalui data transaksi. |
| Integrasi Penjualan | Menghubungkan aktivitas penjualan dengan data pelanggan. |
| Informasi Pelanggan | Memudahkan petugas dan administrator mengakses data pelanggan sesuai hak akses. |

**Tujuan penerapan CRM:** Membantu toko mengelola informasi pelanggan dan memahami aktivitas pembelian sehingga pelayanan kepada pelanggan dapat dilakukan secara lebih baik.

### 3. Integrasi ERP dan CRM

ERP dan CRM pada InoMitha saling melengkapi melalui keterhubungan proses operasional dan pengelolaan pelanggan.

Contoh alur integrasi:

1. Administrator mengelola data produk dan persediaan melalui modul ERP.
2. Petugas melakukan transaksi penjualan.
3. Data transaksi dicatat dan dihubungkan dengan informasi pelanggan.
4. Informasi penjualan dan persediaan dapat digunakan untuk pemantauan melalui dashboard dan laporan.
5. Data yang terintegrasi membantu administrator memahami kondisi operasional toko dan aktivitas pelanggan.

Dengan integrasi tersebut, InoMitha mendukung pengelolaan operasional toko sekaligus membantu pengelolaan hubungan pelanggan.

---

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman backend. |
| Laravel | Framework pengembangan aplikasi web. |
| MySQL | Pengelolaan basis data. |
| HTML | Penyusunan struktur halaman web. |
| CSS | Pengaturan tampilan dan desain antarmuka. |
| JavaScript | Mendukung interaktivitas halaman. |
| Vite | Pengelolaan dan build aset frontend. |
| Gemini API | Integrasi layanan kecerdasan buatan. |

---

## 📋 Persyaratan Sistem

Untuk menjalankan aplikasi secara lokal, perangkat perlu memiliki:

- PHP 8.3 atau lebih baru.
- Composer.
- Node.js dan NPM.
- MySQL.
- Git.

---

## 🚀 Instalasi dan Menjalankan Aplikasi

**1. Clone repository**

```bash
git clone https://github.com/intannuraini040806-collab/InoMitha.git
```

**2. Masuk ke direktori proyek**

```bash
cd InoMitha
```

**3. Instal dependensi PHP**

```bash
composer install
```

**4. Buat file environment**

Salin `.env.example` menjadi `.env`. Pada Windows, proses ini dapat dilakukan dengan menyalin file secara manual.

**5. Generate application key**

```bash
php artisan key:generate
```

**6. Konfigurasikan database**

Sesuaikan pengaturan database pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inomitha
DB_USERNAME=root
DB_PASSWORD=
```

**7. Jalankan migrasi database**

```bash
php artisan migrate
```

**8. Instal dependensi frontend**

```bash
npm install
```

**9. Build aset frontend**

```bash
npm run build
```

**10. Jalankan aplikasi**

```bash
php artisan serve
```

Akses aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

---

## 🔐 Hak Akses Pengguna

InoMitha menerapkan pembagian hak akses berdasarkan peran pengguna (*Role-Based Access Control*).

- **Administrator:** Memiliki kewenangan untuk mengelola dan memantau sistem secara menyeluruh.
- **Petugas:** Memiliki kewenangan untuk menjalankan aktivitas operasional sesuai hak akses yang diberikan.

Setiap pengguna harus melakukan autentikasi sebelum mengakses fitur sesuai perannya.

---

## 📁 Struktur Proyek

```text
InoMitha/
├── app/                  # Logika utama aplikasi
├── bootstrap/            # Konfigurasi bootstrap Laravel
├── config/               # Konfigurasi aplikasi
├── database/             # Migrasi dan seeder database
├── public/               # Aset publik aplikasi
│   └── css/              # Stylesheet aplikasi
├── resources/
│   └── views/            # Template halaman Blade
├── routes/               # Definisi routing
├── storage/              # Penyimpanan file dan log
├── tests/                # Pengujian aplikasi
├── composer.json         # Dependensi PHP
└── package.json          # Dependensi frontend
```

---

## 📚 Informasi Proyek Akademik

| Keterangan | Informasi |
|---|---|
| Nama Proyek | InoMitha |
| Mata Kuliah | Enterprise System |
| Jenis Proyek | Sistem Informasi Manajemen Toko |
| Konsep Sistem | Enterprise Resource Planning (ERP) dan Customer Relationship Management (CRM) |
| Platform | Aplikasi Berbasis Web |

---

## 👩‍💻 Tim Pengembang

Proyek InoMitha dikembangkan oleh:

| Nama | NIM |
|---|---|
| Mitha Aulia Nisrina | 250441100011 |
| Intan Nuraini | 250441100125 |

---

## 🌷 Penutup

InoMitha merupakan implementasi pengembangan sistem informasi manajemen toko yang mengintegrasikan konsep ERP dan CRM untuk mendukung proses bisnis secara digital.

Melalui sistem ini, pengelolaan operasional, persediaan, transaksi, dan informasi pelanggan dapat dilakukan secara lebih terstruktur dalam satu platform.

**InoMitha – Manage Smarter, Grow Better.**
