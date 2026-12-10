# EduSmart AI - Sistem Informasi Pembelajaran Online

**EduSmart AI** adalah aplikasi berbasis web yang dirancang untuk memfasilitasi pembelajaran online interaktif antara Guru dan Siswa, dilengkapi dengan Asisten Tutor AI (EduBot) bertenaga Google Gemini / DeepSeek API.

> **Tagline:** "Belajar Lebih Mudah, Cerdas Bersama AI."

Aplikasi ini dibangun sebagai proyek Uji Kompetensi Keahlian (UKK) tingkat SMK dengan mengedepankan arsitektur kode yang bersih (Clean Code), keamanan (Security), dan antarmuka modern (UI/UX).

---

## 🚀 Teknologi yang Digunakan

- **Backend:** Laravel 11 (PHP 8.2+)
- **Database:** MySQL 8.0 / MariaDB
- **Frontend:** Laravel Blade, Bootstrap 5.3, Vanilla JS, Chart.js
- **AI Engine:** DeepSeek API (Rekomendasi) / Google Gemini API
- **Library Tambahan:** `barryvdh/laravel-dompdf` (PDF), `maatwebsite/excel` (Excel)

---

## 🛠️ Persyaratan Instalasi

Sebelum memulai, pastikan sistem Anda telah terpasang:
1. **XAMPP / Laragon** (dengan PHP 8.2 atau lebih baru).
2. **Composer** (Dependency Manager PHP).
3. **Git** (Opsional).
4. **API Key AI** (Dapatkan gratis di [DeepSeek Platform](https://platform.deepseek.com/) atau [Google AI Studio](https://aistudio.google.com/)).

---

## 📦 Panduan Instalasi

**1. Clone / Ekstrak Project**
Letakkan folder project di dalam direktori server lokal Anda (misal: `C:\laragon\www\` atau `C:\xampp\htdocs\`). Buka terminal/CMD di dalam folder project.

**2. Install Dependensi**
```bash
composer install

3. Konfigurasi Environment
Salin file .env.example menjadi .env:
copy .env.example .env

Buka file .env dan sesuaikan konfigurasi database:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=edusmart_ai
DB_USERNAME=root
DB_PASSWORD=

Tambahkan API Key AI Anda di bagian paling bawah (Pilih salah satu):
# Opsi 1: Menggunakan DeepSeek (Sangat Direkomendasikan)
DEEPSEEK_API_KEY=sk-isi_api_key_anda_disini
DEEPSEEK_BASE_URL=https://api.deepseek.com/v1
DEEPSEEK_MODEL=deepseek-chat

# Opsi 2: Menggunakan Gemini
# GEMINI_API_KEY=AIzaSy...
# GEMINI_BASE_URL=https://generativelanguage.googleapis.com/v1beta
# GEMINI_MODEL=gemini-3.8-flash

4. Generate Application Key:
php artisan key:generate

5. Buat Database
Buka phpMyAdmin (http://localhost/phpmyadmin), buat database baru dengan nama edusmart_ai.

6. Migrasi dan Seeder Data Demo
Jalankan perintah ini untuk membuat struktur tabel sekaligus mengisi data demo (User, Kelas, Mapel, Materi, Quiz, Nilai, Badge, dll):
php artisan migrate:fresh --seed

7. Storage Link
Agar foto profil dan file materi dapat diakses dengan benar:
php artisan storage:link

8. Jalankan Aplikasi:
php artisan serve
Buka browser dan akses: http://localhost:8000

Akun Demo
Semua akun di bawah ini menggunakan password default: password

Role	Email	Password
Admin	admin@edusmart.test	password
Guru	guru1@edusmart.test	password
Siswa	siswa1@edusmart.test	password
(Catatan: Terdapat 3 akun guru dan 20 akun siswa di dalam seeder. Anda dapat memeriksa file database/seeders/UserSeeder.php untuk melihat daftar email lengkapnya).

halaman utama login
<img width="1911" height="973" alt="image" src="https://github.com/user-attachments/assets/66875cf4-dbab-400d-9c00-61e2ebd62c65" />

halaman dashboard admin
<img width="1902" height="968" alt="image" src="https://github.com/user-attachments/assets/d88e23b8-69b6-4554-adf8-387eceda3f8b" />

halaman dashboard guru
<img width="1916" height="972" alt="image" src="https://github.com/user-attachments/assets/5b802624-4d69-492a-a27b-4f63e666142e" />

halaman dashboard siswa
<img width="1911" height="967" alt="image" src="https://github.com/user-attachments/assets/c3bee717-b18e-43a3-bdef-8a2e76e59cbf" />







