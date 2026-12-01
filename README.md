<div align="center">

# 🔐 Login Secure

**Implementasi keamanan login dengan Laravel: password terenkripsi, sesi aman, dan perlindungan brute force.**

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Status](https://img.shields.io/badge/Tugas-Keamanan_Sistem_Komputer-1F7A8C?style=for-the-badge)

</div>

---

## 📖 Tentang Proyek

Aplikasi web sederhana dengan halaman **register**, **login**, dan **dashboard**. Proyek ini dibuat untuk tugas mata kuliah **Keamanan Sistem Komputer** dengan topik *penerapan enkripsi pada halaman login*.

Poin utamanya:

- Password **tidak pernah disimpan polos** di database.
- Password disimpan terenkripsi **AES** (bisa di-decrypt oleh admin lewat terminal) dan di-hash **bcrypt** (untuk verifikasi login).
- Proses decrypt dilakukan di **sisi backend/database**, bukan di halaman login.
- Dilengkapi proteksi dari serangan umum: brute force, session fixation, CSRF, XSS, dan SQL injection.

## ✨ Fitur

| | Fitur | Keterangan |
|---|---|---|
| 📝 | Register | Validasi nama, email unik, password minimal 8 karakter + konfirmasi |
| 🔑 | Login | Verifikasi lewat hash bcrypt, pesan error generik |
| 🛡️ | Anti brute force | Terkunci 15 menit setelah 5 kali gagal (per email + IP) |
| 🔒 | Password terenkripsi | AES melalui `Crypt` Laravel, memakai `APP_KEY` |
| 🧾 | Alat decrypt | Perintah `php artisan password:decrypt` khusus admin |
| ⏱️ | Timeout sesi | Otomatis logout setelah 15 menit tidak aktif |
| 🚪 | Logout aman | Sesi dihapus dan token CSRF dibuat ulang |

## 🧠 Cara Kerja

```mermaid
sequenceDiagram
    participant U as Pengguna
    participant A as Aplikasi (Laravel)
    participant D as Database (MySQL)

    Note over U,D: Register
    U->>A: Kirim nama, email, password
    A->>A: Hash bcrypt (Hash::make)
    A->>A: Enkripsi AES (Crypt::encryptString)
    A->>D: Simpan password + password_encrypted

    Note over U,D: Login
    U->>A: Kirim email, password
    A->>D: Ambil hash bcrypt berdasarkan email
    A->>A: Cocokkan input dengan hash
    A-->>U: Berhasil: sesi baru (ID diregenerasi)

    Note over A,D: Decrypt (admin, lewat terminal)
    A->>D: php artisan password:decrypt
    D-->>A: Data terenkripsi
    A->>A: Crypt::decryptString (APP_KEY)
```

Di tabel `users`, password disimpan dalam dua kolom:

| Kolom | Isi | Fungsi |
|---|---|---|
| `password` | Hash bcrypt + salt | Verifikasi login. Satu arah, tidak bisa di-decrypt. |
| `password_encrypted` | Hasil enkripsi AES | Bisa di-decrypt dengan `APP_KEY`. Untuk demonstrasi tugas. |

## 🛡️ Fitur Keamanan

| Ancaman | Perlindungan |
|---|---|
| Kebocoran database | Password tidak polos: AES + bcrypt (salt otomatis) |
| Brute force / credential stuffing | `RateLimiter`: 5 percobaan gagal, kunci 15 menit |
| Session fixation | `session()->regenerate()` setelah login |
| Session hijacking | Cookie `HttpOnly`, `SameSite=strict`, `Secure` (jika HTTPS) |
| CSRF | `@csrf` di semua form |
| XSS | Blade `{{ }}` meng-escape keluaran otomatis |
| SQL injection | Eloquent / Query Builder dengan parameter ter-bind |
| Enumerasi akun | Pesan error sama untuk email salah dan password salah |
| Sesi menggantung | `SESSION_LIFETIME=15` menit |

## 🚀 Instalasi

### Prasyarat

- PHP 8.4 (atau versi yang dibutuhkan Laravel pada project ini)
- [Composer](https://getcomposer.org)
- MySQL (misalnya lewat [XAMPP](https://www.apachefriends.org))
- Git

### Langkah-langkah

```bash
# 1. Clone repository
git clone https://github.com/USERNAMEKAMU/login-secure.git
cd login-secure

# 2. Pasang dependensi
composer install

# 3. Salin file environment dan buat APP_KEY
cp .env.example .env        # Windows PowerShell: copy .env.example .env
php artisan key:generate
```

Buat database `login-page` di phpMyAdmin, lalu atur `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=login-page
DB_USERNAME=root
DB_PASSWORD=

SESSION_LIFETIME=15
SESSION_SAME_SITE=strict
SESSION_HTTP_ONLY=true
```

Lanjutkan dengan migrasi dan jalankan server:

```bash
php artisan migrate
php artisan serve
```

Buka **http://127.0.0.1:8000**, daftar akun, lalu login.

## 🔓 Cara Decrypt Password

Decrypt hanya dilakukan lewat terminal oleh admin, **bukan lewat halaman web**:

```bash
php artisan password:decrypt                 # semua user
php artisan password:decrypt user@mail.com   # satu user
```

Contoh keluaran:

```
ID               : 1
Nama             : Budi
Email            : budi@mail.com
Terenkripsi (DB) : eyJpdiI6Ik5xT0...
Hasil decrypt    : passwordbudi123
------------------------------------------------------------
```

> Decrypt hanya berhasil dengan `APP_KEY` yang sama seperti saat register. Jika `APP_KEY` diganti, data lama tidak bisa dibuka lagi.

## 📁 Struktur File Utama

```
login-secure/
├── app/
│   ├── Console/Commands/DecryptPassword.php   # perintah php artisan password:decrypt
│   └── Http/Controllers/AuthController.php    # register, login, logout
├── database/migrations/
│   └── ..._add_password_encrypted_to_users_table.php
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── auth/login.blade.php
│   ├── auth/register.blade.php
│   └── dashboard.blade.php
└── routes/web.php
```

## ⚠️ Catatan Keamanan

- Pada sistem produksi, password cukup disimpan sebagai **hash** (bcrypt/Argon2id). Password yang bisa di-decrypt berarti ikut bocor jika database dan `APP_KEY` sama-sama bocor. Kolom `password_encrypted` ada untuk memenuhi kebutuhan tugas.
- File `.env` (berisi `APP_KEY`) **tidak boleh** diunggah ke GitHub. Laravel sudah memasukkannya ke `.gitignore`.
- Proyek ini dibuat untuk pembelajaran. Tambahkan HTTPS, autentikasi multi-faktor (MFA), dan audit log sebelum dipakai di lingkungan nyata.

## 📚 Referensi

- NIST SP 800-63B, *Digital Identity Guidelines*
- OWASP ASVS dan Session Management Cheat Sheet
- Dokumentasi Laravel: [Encryption](https://laravel.com/docs/encryption), [Hashing](https://laravel.com/docs/hashing), [Authentication](https://laravel.com/docs/authentication)

## 👤 Penulis

**Muhammad Tanta Putrama**
NIM 2024150009
Mata kuliah Keamanan Sistem Komputer
