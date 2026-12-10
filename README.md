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
bash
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
 GEMINI_API_KEY=AIzaSy...
 GEMINI_BASE_URL=https://generativelanguage.googleapis.com/v1beta
 GEMINI_MODEL=gemini-3.8-flash

# 4. Generate Application Key:
php artisan key:generate

# 5. Buat Database
Buka phpMyAdmin (http://localhost/phpmyadmin), buat database baru dengan nama edusmart_ai.

# 6. Migrasi dan Seeder Data Demo
Jalankan perintah ini untuk membuat struktur tabel sekaligus mengisi data demo (User, Kelas, Mapel, Materi, Quiz, Nilai, Badge, dll):
php artisan migrate:fresh --seed

# 7. Storage Link
Agar foto profil dan file materi dapat diakses dengan benar:
php artisan storage:link

# 8. Jalankan Aplikasi:
php artisan serve
Buka browser dan akses: http://localhost:8000

Akun Demo
Semua akun di bawah ini menggunakan password default: password

Role	Email	Password
Admin	admin@edusmart.test	password
Guru	guru1@edusmart.test	password
Siswa	siswa1@edusmart.test	password
(Catatan: Terdapat 3 akun guru dan 20 akun siswa di dalam seeder. Anda dapat memeriksa file database/seeders/UserSeeder.php untuk melihat daftar email lengkapnya).


# halaman dashboard admin
<img width="1902" height="968" alt="image" src="https://github.com/user-attachments/assets/d88e23b8-69b6-4554-adf8-387eceda3f8b" />
<img width="1917" height="972" alt="image" src="https://github.com/user-attachments/assets/baf49c33-46cd-41ac-8d28-7c724a048f30" />
<img width="1911" height="972" alt="image" src="https://github.com/user-attachments/assets/fe557212-c3ba-45f8-913f-0c98ac289212" />
<img width="1916" height="977" alt="image" src="https://github.com/user-attachments/assets/9135e61a-0ff2-4f24-b494-23c09bb14ede" />
<img width="1917" height="976" alt="image" src="https://github.com/user-attachments/assets/80c0455f-b9af-42b6-890e-5e8b72ff493d" />
<img width="1910" height="972" alt="image" src="https://github.com/user-attachments/assets/2be4670c-0e6c-4825-b0aa-6192a3f924cc" />
<img width="1912" height="976" alt="image" src="https://github.com/user-attachments/assets/8c7ac7f5-c16d-499c-961f-a8be4593acd3" />
<img width="1911" height="967" alt="image" src="https://github.com/user-attachments/assets/2d4f9c48-ce9c-40c1-9852-c0364aad6f36" />
<img width="1915" height="962" alt="image" src="https://github.com/user-attachments/assets/4285ab07-d859-4dc4-acea-46c40b72b6fd" />
<img width="1917" height="978" alt="image" src="https://github.com/user-attachments/assets/9cad0519-d314-458a-a1ef-1110f28d170c" />
<img width="1916" height="971" alt="image" src="https://github.com/user-attachments/assets/4362eaf2-9094-47bd-946f-805762b5b3cd" />

# halaman dashboard guru
<img width="1916" height="972" alt="image" src="https://github.com/user-attachments/assets/5b802624-4d69-492a-a27b-4f63e666142e" />
<img width="1917" height="961" alt="image" src="https://github.com/user-attachments/assets/d0348c2f-bf43-4ba7-a40e-46677f52b0ee" />
<img width="1912" height="977" alt="image" src="https://github.com/user-attachments/assets/2f149a32-6f93-4fa6-8ae6-5965ea656353" />
<img width="1912" height="967" alt="image" src="https://github.com/user-attachments/assets/01d6b74d-3eed-4d39-a933-9cfb36ef3f53" />
<img width="1905" height="977" alt="image" src="https://github.com/user-attachments/assets/c4916ffb-1754-4dde-bc4b-e2ed7c7e8a7c" />
<img width="1917" height="977" alt="image" src="https://github.com/user-attachments/assets/c3698be7-719d-4b20-be1c-03159f0341e9" />
<img width="1917" height="973" alt="image" src="https://github.com/user-attachments/assets/0c118244-4a9f-4d22-9cb8-eda3cef3c594" />
<img width="1917" height="977" alt="image" src="https://github.com/user-attachments/assets/f56ad369-2686-429d-bd57-2f880e31d8a2" />
<img width="1917" height="972" alt="image" src="https://github.com/user-attachments/assets/2708b2e2-bfa9-4b67-9edd-01405046539a" />

# halaman dashboard siswa
<img width="1911" height="967" alt="image" src="https://github.com/user-attachments/assets/c3bee717-b18e-43a3-bdef-8a2e76e59cbf" />
<img width="1896" height="977" alt="image" src="https://github.com/user-attachments/assets/efc8a62e-70ad-4882-87bf-6e53c9275c9e" />
<img width="1912" height="981" alt="image" src="https://github.com/user-attachments/assets/038445ce-e8e7-4a84-aa7c-cd1f0c4c3a46" />
<img width="1917" height="970" alt="image" src="https://github.com/user-attachments/assets/4ae75e46-550d-4cb3-bc82-00a79c741af2" />
<img width="1916" height="972" alt="image" src="https://github.com/user-attachments/assets/94e24e89-bbbf-43fb-aae8-af88db5844a7" />
<img width="1912" height="975" alt="image" src="https://github.com/user-attachments/assets/e558da79-abe1-4b21-a02c-a32f9b44a0cb" />
<img width="1916" height="973" alt="image" src="https://github.com/user-attachments/assets/13e95eb0-0d08-4820-b971-fefdb13f6159" />
<img width="1911" height="980" alt="image" src="https://github.com/user-attachments/assets/deb54424-3ba8-4ee0-ab04-0548749f1d0c" />
<img width="1917" height="980" alt="image" src="https://github.com/user-attachments/assets/0d31d8c6-c604-4e87-9349-84e846a49912" />








