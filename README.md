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
<img width="1917" height="972" alt="image" src="https://github.com/user-attachments/assets/3f251f15-1d97-4a7f-a6df-7905c5b0238e" />
<img width="1910" height="972" alt="image" src="https://github.com/user-attachments/assets/8fa6a8e1-eb76-4198-8487-00e0ba66410f" />
<img width="1910" height="977" alt="image" src="https://github.com/user-attachments/assets/4e66657d-02bb-4045-a1d1-67355f488f4f" />
<img width="1912" height="976" alt="image" src="https://github.com/user-attachments/assets/2fa1f1b9-00f2-493d-9cca-ce55d6502b91" />
<img width="1917" height="973" alt="image" src="https://github.com/user-attachments/assets/fbfedcdf-e68b-4f30-9f7e-a0de2ada28f6" />
<img width="1907" height="972" alt="image" src="https://github.com/user-attachments/assets/4728120d-c3ef-4cbb-81ff-424cebfbc01c" />
<img width="1917" height="973" alt="image" src="https://github.com/user-attachments/assets/09cc4e73-d919-4f76-83a4-a2b480c24420" />
<img width="1917" height="975" alt="image" src="https://github.com/user-attachments/assets/4c0ef6bc-6847-4bb7-811f-33a68618c7ca" />
<img width="1917" height="967" alt="image" src="https://github.com/user-attachments/assets/835046c0-65e0-423f-812e-ad27b3413daa" />
<img width="1915" height="973" alt="image" src="https://github.com/user-attachments/assets/6cae12e5-3ba6-4f4a-9b95-8dac1b3a393b" />

halaman dashboard guru
<img width="1916" height="972" alt="image" src="https://github.com/user-attachments/assets/5b802624-4d69-492a-a27b-4f63e666142e" />
<img width="1917" height="973" alt="image" src="https://github.com/user-attachments/assets/e2bf21c0-d59d-4d7e-9934-74bf95c32afe" />
<img width="1898" height="957" alt="image" src="https://github.com/user-attachments/assets/604b938b-ef98-43be-92a1-c8193505cfcd" />
<img width="1917" height="972" alt="image" src="https://github.com/user-attachments/assets/ba624e5b-046d-4a39-9984-f7974ecdd7d1" />
<img width="1897" height="977" alt="image" src="https://github.com/user-attachments/assets/b7f339c3-50a3-4085-9060-a6fe6462db1c" />
<img width="1906" height="967" alt="image" src="https://github.com/user-attachments/assets/1b4dabe6-27d8-4a85-a126-dc79225fe2a5" />
<img width="1917" height="972" alt="image" src="https://github.com/user-attachments/assets/cc520200-ab54-4803-a1e4-9ee5694a4048" />
<img width="1917" height="977" alt="image" src="https://github.com/user-attachments/assets/29b25dff-f861-42dc-9df7-c66280a010b9" />
<img width="1916" height="975" alt="image" src="https://github.com/user-attachments/assets/9f505740-db46-4935-815e-a9e82f3fe331" />
<img width="1916" height="967" alt="image" src="https://github.com/user-attachments/assets/eccc0bdf-f11b-498c-905d-2452b6d499e9" />


halaman dashboard siswa
<img width="1911" height="967" alt="image" src="https://github.com/user-attachments/assets/c3bee717-b18e-43a3-bdef-8a2e76e59cbf" />
<img width="1917" height="975" alt="image" src="https://github.com/user-attachments/assets/e6c889e5-5d17-4ac0-abe1-f8b6e4a3a06b" />
<img width="1911" height="975" alt="image" src="https://github.com/user-attachments/assets/97ad31fd-78f9-4aa6-8f4d-aade3bf4d609" />
<img width="1912" height="972" alt="image" src="https://github.com/user-attachments/assets/7585d744-c92d-4266-9db3-2cb73894f177" />
<img width="1917" height="972" alt="image" src="https://github.com/user-attachments/assets/5c36fa6e-d75e-45a9-877d-827eb3d0d17d" />
<img width="1911" height="970" alt="image" src="https://github.com/user-attachments/assets/c348a9f5-a9f4-4c74-a63b-09fb4cec7c8f" />
<img width="1917" height="976" alt="image" src="https://github.com/user-attachments/assets/cfb64bf0-eddc-44a7-a0f0-382905c639e1" />
<img width="1911" height="960" alt="image" src="https://github.com/user-attachments/assets/1977ffa2-cc6f-4962-91f9-3ebbe5dc77c4" />
<img width="1917" height="977" alt="image" src="https://github.com/user-attachments/assets/041d54b6-27ce-4d65-89c3-eb2626c984e5" />
<img width="1915" height="972" alt="image" src="https://github.com/user-attachments/assets/4f441118-5fa0-4194-8e0e-fddd937e6efa" />








