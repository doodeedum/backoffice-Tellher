# BACKOFFICE TELLHER

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/laravel-logo.png" width="150" alt="Laravel Logo">
</p>

## 1. Identitas Kelompok

Nama Aplikasi: TellHer  
Kelas: XI PPLG 3  
Mata Pelajaran: MK3  

### Anggota Kelompok

| No. | Nama Anggota | Absen 
| 1 | Jihan Aulia | [13] 
| 2 | Syafrida Khumayra | 29 
| 3 | Queen Abkar Utsruba | 23 
| 4 | Lintang Nur Azizah | 15 
| 5 | Naywa Mufidah | 19

## 2. Deskripsi Aplikasi

TellHer merupakan aplikasi berbasis web yang dirancang untuk membantu pengguna dalam memantau siklus menstruasi, mencatat gejala, mengelola informasi kesehatan, serta memperoleh edukasi seputar kesehatan menstruasi.

Aplikasi ini juga menyediakan fitur HerShop yang memungkinkan pengguna melihat dan membeli berbagai produk kebutuhan menstruasi.

Backoffice TellHer merupakan bagian admin yang digunakan untuk mengelola data, informasi, artikel edukasi, produk, dan pesanan yang terdapat dalam aplikasi TellHer.

## 3. Fitur Backoffice

- Dashboard: Menampilkan ringkasan informasi dan data aplikasi.
- Manajemen Pengguna: Mengelola informasi akun pengguna.
- Manajemen Artikel: Menambahkan, mengubah, dan menghapus artikel edukasi.
- Manajemen Kategori: Mengelola kategori artikel.
- Manajemen Produk: Mengelola katalog dan stok produk HerShop.
- Manajemen Pesanan: Mengelola dan memperbarui status pesanan pengguna.

## 4. Teknologi yang Digunakan

- Laravel sebagai framework backend.
- PHP sebagai bahasa pemrograman.
- MySQL sebagai database.
- HTML, CSS, dan JavaScript untuk pengembangan antarmuka.
- Visual Studio Code sebagai code editor.
- Git dan GitHub sebagai version control dan penyimpanan repository.

## 5. Persyaratan Instalasi

Sebelum menjalankan aplikasi, pastikan perangkat telah memiliki:

- PHP.
- Composer.
- MySQL.
- Node.js dan NPM (jika project menggunakan Vite atau dependency frontend).
- Git.

## 6. Cara Instalasi dan Menjalankan Aplikasi

**Langkah 1. Clone Repository**

```bash
git clone https://github.com/doodeedum/backoffice-Tellher.git
```

**Langkah 2. Masuk ke Folder Project**

```bash
cd backoffice-Tellher
```

**Langkah 3. Install Dependency Laravel**

```bash
composer install
```

**Langkah 4. Buat File Environment**

```bash
cp .env.example .env
```

**Langkah 5. Generate Application Key**

```bash
php artisan key:generate
```

**Langkah 6. Konfigurasi Database**

Buka file `.env`, kemudian sesuaikan konfigurasi database MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=root
DB_PASSWORD=
```

Sesuaikan nama database dan username dengan konfigurasi MySQL masing-masing.

**Langkah 7. Jalankan Migration**

```bash
php artisan migrate
```

**Langkah 8. Install Dependency Frontend (Jika Digunakan)**

```bash
npm install
```

**Langkah 9. Jalankan Aplikasi**

```bash
php artisan serve
```

Jika menggunakan Vite, jalankan juga:

```bash
npm run dev
```

Buka browser dan akses:

`http://127.0.0.1:8000`

## 7. Repository GitHub

Repository Backoffice TellHer:

(https://github.com/doodeedum/backoffice-Tellher.git)

## 8. Kontributor

Project Backoffice TellHer dikembangkan secara berkelompok oleh siswa kelas XI PPLG 3 sebagai bagian dari pemenuhan tugas Backoffice MK3.