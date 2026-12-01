# Login Aman dengan Laravel (register, login, password terenkripsi)

Folder ini berisi **file-file custom** yang ditempel ke project Laravel baru. Struktur foldernya sama persis dengan Laravel, jadi tinggal digabung (merge).

> File ini belum diuji di project Laravel asli. Kalau ada error saat menjalankan, catat pesan errornya lalu tanyakan lagi.

## Persiapan

Butuh **PHP 8.2+** dan **Composer** (https://getcomposer.org). Cek dengan `php -v` dan `composer -V` di terminal.

## Langkah-langkah

1. **Buat project Laravel baru**
   ```
   composer create-project laravel/laravel login-secure
   cd login-secure
   ```
2. **Salin file dari folder ini** ke dalam folder `login-secure`, gabungkan dengan folder yang sudah ada. Kalau ditanya "replace", pilih **replace** (yang tertimpa hanya `routes/web.php`).
   - `routes/web.php`
   - `app/Http/Controllers/AuthController.php`
   - `app/Console/Commands/DecryptPassword.php`
   - `database/migrations/2026_12_01_000000_add_password_encrypted_to_users_table.php`
   - `resources/views/layouts/app.blade.php`
   - `resources/views/auth/login.blade.php`
   - `resources/views/auth/register.blade.php`
   - `resources/views/dashboard.blade.php`
3. **Atur keamanan sesi** di file `.env` (tambah atau ubah barisnya):
   ```
   SESSION_LIFETIME=15
   SESSION_SAME_SITE=strict
   SESSION_HTTP_ONLY=true
   # aktifkan baris di bawah jika memakai HTTPS:
   # SESSION_SECURE_COOKIE=true
   ```
   Database bawaan Laravel baru adalah SQLite dan langsung bisa dipakai. Kalau ingin MySQL (XAMPP), ubah `DB_CONNECTION=mysql`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`, lalu buat databasenya dulu di phpMyAdmin.
4. **Jalankan migrasi**
   ```
   php artisan migrate
   ```
   Kalau ditanya membuat file `database.sqlite`, jawab **yes**.
5. **Jalankan server**
   ```
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000`, daftar akun, lalu login.

## Alur enkripsi

Saat register (`AuthController@register`), password disimpan dua kali di tabel `users`:

| Kolom | Isi | Fungsi |
|---|---|---|
| `password` | Hash bcrypt + salt (`Hash::make`) | Verifikasi login (`Auth::attempt`). Satu arah, tidak bisa di-decrypt. |
| `password_encrypted` | Enkripsi AES (`Crypt::encryptString`) memakai `APP_KEY` | Bisa di-decrypt. Untuk demonstrasi tugas. |

Halaman login tidak pernah menampilkan password. Pengecekan login memakai hash bcrypt.

## Cara decrypt (di sisi database / backend, bukan di halaman login)

Lewat terminal, di folder project:

```
php artisan password:decrypt              # semua user
php artisan password:decrypt user@mail.com   # satu user
```

Keluarannya: nilai terenkripsi dari database (teks acak) dan hasil decrypt (password asli). Decrypt hanya berhasil dengan `APP_KEY` yang sama dengan saat register. Kalau `APP_KEY` diganti, data lama tidak bisa di-decrypt.

Alternatif lewat Tinker:
```
php artisan tinker
>>> Crypt::decryptString(DB::table('users')->value('password_encrypted'));
```

## Fitur keamanan (sesuai materi Autentikasi)

| Fitur | Penerapan |
|---|---|
| Password tidak disimpan polos | AES (`Crypt`) + bcrypt (`Hash`) |
| Hash lambat dengan salt | `Hash::make` (bcrypt) |
| Panjang minimum | Validasi `min:8` + konfirmasi password |
| Anti SQL injection | Eloquent / Query Builder (parameter ter-bind) |
| Anti brute force | `RateLimiter`: 5 kali gagal, terkunci 15 menit (per email + IP) |
| Pesan error generik | "Email atau password salah." |
| Cegah session fixation | `session()->regenerate()` setelah login |
| Cookie sesi aman | `HttpOnly`, `SameSite=strict`, `Secure` (jika HTTPS) |
| Anti CSRF | `@csrf` di semua form |
| Timeout sesi | `SESSION_LIFETIME=15` (menit tidak aktif) |
| Anti XSS | Blade `{{ }}` otomatis di-escape |
| Logout benar-benar mengakhiri sesi | `invalidate()` + `regenerateToken()` |

## Catatan keamanan

- Di sistem sungguhan, password cukup disimpan sebagai **hash**. Password yang bisa di-decrypt berarti bocor kalau database dan `APP_KEY` sama-sama bocor. Kolom `password_encrypted` ada untuk memenuhi kebutuhan tugas.
- `APP_KEY` ada di file `.env`. File itu **tidak ikut ter-push** ke GitHub (sudah masuk `.gitignore` bawaan Laravel). Jangan pernah mengunggah `.env`.

## Mengirim ke GitHub dan menambah collaborator

1. Buat repository baru di GitHub (boleh private), misalnya `login-secure`. Jangan centang "Add a README".
2. Di folder project, jalankan:
   ```
   git init
   git add .
   git commit -m "Implementasi keamanan login dengan Laravel"
   git branch -M main
   git remote add origin https://github.com/USERNAMEKAMU/login-secure.git
   git push -u origin main
   ```
3. Di halaman repository: **Settings → Collaborators → Add people**, ketik **Fiqhanhusnan**, lalu pilih akunnya dan klik **Add**.
4. Fiqhanhusnan akan menerima undangan lewat email/notifikasi GitHub dan harus menerimanya dulu sebelum bisa melihat kode.
