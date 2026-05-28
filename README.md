# Aplikasi To-Do List Laravel

## Identitas

Nama: MARIA GENI ANITA MARE
NIM: 202359201025

---

## Deskripsi Aplikasi

Aplikasi ini digunakan untuk mencatat tugas-tugas yang perlu dilakukan.

Fitur aplikasi:
- Menambah tugas
- Mengedit tugas
- Menghapus tugas
- Menyelesaikan tugas
- Filter tugas selesai berdasarkan tanggal
- Laporan deadline tugas

---

## Teknologi

- Laravel
- SQLite
- PHP
- Blade

---

## Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan serve
