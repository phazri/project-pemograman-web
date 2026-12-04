# Portal Profil & Biodata Mahasiswa D3 — UTS Pemrograman Web

Modul **Autentikasi (Login/Logout)** dan **Manajemen Biodata Mahasiswa** menggunakan Laravel.
Dibangun di atas project Laravel 13 (Laragon).

---

## 1. Persyaratan

- PHP >= 8.3 (Laragon: `C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe`)
- Composer 2.x
- Database: MySQL (XAMPP) **atau** SQLite (sudah disiapkan di `database/database.sqlite`)

## 2. Instalasi & Menjalankan

```bash
cd project-pemograman-web
composer install
cp .env.example .env          # jika belum ada .env
php artisan key:generate
php artisan migrate --seed    # atau migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000/login`.

### Akun demo

| Email | Password |
|---|---|
| `mahasiswa@example.com` | `password123` |

> Password disimpan sebagai hash bcrypt (bukan plain text), dibuat lewat `Hash::make()`.

### Mode database

`.env` saat ini memakai `DB_CONNECTION=sqlite`. Untuk MySQL, ubah:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

Lalu `php artisan migrate --seed`. Ekspor database siap pakai ada di
`database/dump-biodata.sql` (MySQL: users, biodatas, sessions + data seeder).

---

## 3. Daftar Rute

| Method | URI | Fungsi | Middleware |
|---|---|---|---|
| GET | `/login` | Form login | guest (redirect jika login) |
| POST | `/login` | Proses `Auth::attempt()` | — |
| POST | `/logout` | `invalidate()` + `regenerateToken()` | — |
| GET | `/` | Redirect ke `/biodata` | — |
| GET | `/biodata` | Daftar/kartu biodata (+ pencarian) | `auth` |
| GET | `/biodata/create` | Form tambah | `auth` |
| POST | `/biodata` | Simpan biodata + upload foto | `auth` |
| GET | `/biodata/{biodata}` | Detail | `auth` |
| GET | `/biodata/{biodata}/edit` | Form ubah | `auth` |
| PUT/PATCH | `/biodata/{biodata}` | Update | `auth` |
| DELETE | `/biodata/{biodata}` | Hapus (+ hapus foto) | `auth` |

> Catatan: `Route::resource('biodata', ...)->parameters(['biodata' => 'biodata'])`
> diperlukan karena Laravel men-singular-kan "biodata" menjadi "biodatum".

---

## 4. Pemetaan terhadap Soal (Bagian B)

### Modul Autentikasi (25)
- [x] Rute GET/POST `/login` dan POST `/logout`
- [x] Form: Email, Password, checkbox "Ingat sesi saya", tombol Masuk, `@csrf`
- [x] Area notifikasi error + `old()` untuk email
- [x] `Auth::attempt()` → `session()->regenerate()` → redirect `/biodata`
- [x] Login gagal: `withErrors()` + `withInput()`
- [x] Logout: `Auth::logout()`, `invalidate()`, `regenerateToken()`

### Struktur Database & Model (15)
- [x] Migration `biodatas`: id, user_id (FK constrained), nim unique(20),
      nama_lengkap(100), program_studi(50), enum JK, tanggal_lahir date,
      no_hp(15), alamat text, foto(255) nullable
- [x] Model `Biodata` dengan `$fillable`, relasi `user()`, accessor prodi/JK

### Form & CRUD Biodata (30)
- [x] Semua rute `/biodata` pakai middleware `auth`
- [x] Form lengkap: text, select, radio, date, textarea, file/dropzone
- [x] Validasi server-side + pesan per field + `old()`
- [x] Foto: `jpg,jpeg,png`, maks 2MB, `store('foto-biodata','public')`
- [x] Tampil foto di daftar & detail (`php artisan storage:link`)
- [x] CRUD lengkap + dialog konfirmasi hapus + pencarian + pagination

---

## 5. Checklist Pengumpulan (deadline 5 Des 2026, 23:59)

Sesuai petunjuk soal:

1. **Folder project Laravel** — sudah siap di folder ini.
   - ❗ **Jangan sertakan folder `vendor/`** saat dikompres.
   - Sertakan `.env.example` (jangan `.env` berisi APP_KEY asli).
2. **Scan tulisan tangan source code (.pdf)** —
   gunakan `SOURCE_CODE.txt` sebagai referensi untuk ditulis tangan, lalu di-scan.
   *Bagian ini harus dikerjakan secara fisik oleh Anda; saya tidak bisa menulis tangan.*
3. **Ekspor database (.sql)** — `database/dump-biodata.sql`.
4. **Arsip ZIP/RAR** berisi ketiga item di atas.
5. **Upload ke GitHub masing-masing** (repo `project-pemograman-web`).

### Perintah bungkus arsip (tanpa vendor)

```powershell
$src = 'C:\laragon\www\wl\project-pemograman-web'
$out = 'C:\Users\Lenovo\Downloads\tugas pa wahyu\pemrograman-web\UTS_PemrogramanWeb.zip'
Compress-Archive -Path "$src\app","$src\bootstrap","$src\config","$src\database","$src\public","$src\resources","$src\routes","$src\storage","$src\tests","$src\artisan","$src\composer.json","$src\composer.lock","$src\package.json","$src\.env.example","$src\.gitignore","$src\README.md","$src\SOURCE_CODE.txt" -DestinationPath $out -Force
```

### Cara commit ke GitHub (Laragon Git)

```powershell
$git = 'C:\laragon\bin\git\cmd\git.exe'
& $git -C 'C:\Users\Lenovo\OneDrive\Documents\GitHub\project-pemograman-web' status --short
& $git -C 'C:\Users\Lenovo\OneDrive\Documents\GitHub\project-pemograman-web' add .
& $git -C 'C:\Users\Lenovo\OneDrive\Documents\GitHub\project-pemograman-web' commit -m "UTS Pemrograman Web - modul auth & biodata"
& $git -C 'C:\Users\Lenovo\OneDrive\Documents\GitHub\project-pemograman-web' push
```

---

## 6. File utama yang ditambahkan/diubah

```
app/Http/Controllers/AuthController.php
app/Http/Controllers/BiodataController.php
app/Http/Requests/BiodataRequest.php
app/Models/Biodata.php
database/migrations/2026_12_05_000000_create_biodatas_table.php
database/seeders/DatabaseSeeder.php
database/dump-biodata.sql
routes/web.php
resources/views/layouts/app.blade.php
resources/views/auth/login.blade.php
resources/views/biodata/{index,create,edit,show,_form}.blade.php
public/css/style.css
```
