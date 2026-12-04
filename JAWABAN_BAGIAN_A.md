# UTS PEMROGRAMAN WEB — BAGIAN A
## Analisis Konsep & Troubleshooting (Bobot 30%)

---

## Soal 1 — Konsep Request Lifecycle, Routing & Blade (Skor: 10)

Ketika mahasiswa mengetik URL `/biodata/create` di browser dan menekan Enter, terjadi alur sebagai berikut:

1. **Browser mengirim HTTP GET** ke web server (Apache/Nginx). Server mengarahkan seluruh request aplikasi ke satu titik masuk, yaitu `public/index.php`.
2. **Bootstrap aplikasi.** `index.php` memuat `vendor/autoload.php` dan file `bootstrap/app.php`, yang membuat instance `Illuminate\Foundation\Application` sekaligus mendaftarkan tiga kernel utama (HTTP, Console, Exception).
3. **Kernel HTTP menangani request** (`App\Http\Kernel`). Request terlebih dahulu melewati *global middleware* dan **web middleware group** — antara lain session, cookie, dan CSRF — sebelum dicocokkan dengan rute.
4. **Router mencocokkan rute.** `Illuminate\Routing\Router` mencari rute di `routes/web.php` yang sesuai dengan method `GET` dan URI `biodata/create`, misalnya:
   `Route::get('/biodata/create', [BiodataController::class, 'create'])->middleware('auth');`
   Karena rute dilindungi middleware `auth`, pengguna yang belum login akan dialihkan ke `/login` dan proses berhenti di sini. Jika sudah login, request lanjut.
5. **Controller dieksekusi.** Router memanggil method `create()` pada `BiodataController`. Controller berperan sebagai pengatur alur: menerima objek `Request`, memanggil Model bila perlu data (misalnya daftar program studi), lalu mengembalikan `view('biodata.create', compact('programStudi'))`.
6. **Blade dirender.** View Engine Blade meng-compile `resources/views/biodata/create.blade.php` menjadi file PHP di `storage/framework/views`, memproses directive (`@extends`, `@section`, `@csrf`, `@error`, `old()`), dan menghasilkan HTML akhir.
7. **Response dikirim balik.** HTML melewati middleware "sesudah" (misalnya penulisan cookie/session ke header) melalui kernel, dikirim web server ke browser.
8. **Browser merender HTML**, sehingga form biodata tampil di layar.

**Peran masing-masing komponen:**

| Komponen | Peran spesifik |
|---|---|
| **Route** | "Peta" aplikasi: memetakan pasangan HTTP method + URL ke method Controller tertentu, sekaligus menjadi gerbang middleware (`auth`, CSRF, dll). Menentukan rute mana yang boleh diakses. |
| **Controller** | Lapisan logika/orkestrasi: menerima request, memvalidasi input, memanggil Model untuk mengambil/menyimpan data, lalu memilih view dan mengirim data ke view. Memisahkan logika dari tampilan. |
| **Blade Template** | Lapisan presentasi: menyusun HTML memakai layout (`@extends`/`@section`), menampilkan data dengan `{{ }}` (yang otomatis di-*escape* sehingga aman dari XSS), serta directive seperti `@csrf` dan `@error` untuk keamanan dan umpan balik validasi. |

---

## Soal 2 — Keamanan Form Login & Hashing Password (Skor: 10)

### 1. Penyebab utama error `419 PAGE EXPIRED`

Laravel mengaktifkan **perlindungan CSRF** melalui middleware `VerifyCsrfToken` di dalam group `web`. Setiap request yang mengubah data (`POST`, `PUT`, `PATCH`, `DELETE`) wajib menyertakan token CSRF yang **sama** dengan token yang tersimpan di session pengguna. Error 419 muncul ketika verifikasi gagal, karena:

- token CSRF tidak disertakan dalam form (lupa `@csrf`);
- token tidak cocok dengan token di session (misalnya halaman form dibuka terlalu lama lalu session diperbarui);
- **session expired / cookie session hilang** (browser di-refresh setelah waktu lama, cookie dihapus, atau konfigurasi session berubah);
- `APP_KEY` berubah atau file `.env` baru di-generate sehingga seluruh token lama menjadi invalid.

Jadi akar masalahnya adalah **token CSRF tidak valid atau session tidak lagi tersedia**, bukan kesalahan kredensial login.

### 2. Directive Blade yang wajib ditambahkan

```blade
<form method="POST" action="{{ route('login.post') }}">
    @csrf
    ...
</form>
```

`@csrf` akan menghasilkan `<input type="hidden" name="_token" value="...">` berisi token dari session. (Alternatif ekuivalen: `{{ csrf_field() }}`.)

### 3. Mengapa password tidak boleh disimpan sebagai plain text

- Jika database bocor atau dibackup, penyerang langsung mendapat password dalam bentuk jadi.
- Banyak pengguna memakai password yang sama di banyak layanan, sehingga kebocoran satu situs bisa dipakai untuk login di situs lain (*credential stuffing*).
- Melanggar privasi pengguna dan praktik keamanan standar (password tidak boleh bisa dibaca siapa pun, termasuk admin).
- Password harus disimpan sebagai **hash satu arah** yang dilengkapi *salt* otomatis, sehingga tidak bisa dibalik ke teks asli dan dua password yang sama pun menghasilkan hash berbeda.

**Facade/helper Laravel:** `Illuminate\Support\Facades\Hash`
- `Hash::make($password)` → membuat hash (bcrypt/argon2) saat registrasi.
- `Hash::check($password, $user->password)` → memverifikasi password saat login.
- `Hash::needsRehash($hash)` → mengecek apakah hash perlu diperbarui.

`Auth::attempt()` pada Laravel sudah otomatis memanggil `Hash::check()` di belakang layar.

---

## Soal 3 — Identifikasi & Perbaikan Kode Controller (Skor: 10)

Kode yang diberikan:

```php
public function store(Request $request)
{
    $request->validate([
        'nim' => 'required|unique:biodatas,nim',
        'nama_lengkap' => 'required|max:100',
        'email' => 'required|email',
        'no_hp' => 'required|numeric',
    ]);

    Biodata::create($request->all());

    return redirect('/biodata')->with('success', 'Data berhasil disimpan');
}
```

### Minimal 3 potensi masalah + perbaikannya

**Masalah 1 — Mass Assignment pada Model.**
`Biodata::create($request->all())` menerima *semua* field yang dikirim user, termasuk field yang seharusnya tidak boleh diubah (misalnya `id`, `user_id`, atau kolom lain). Penyerang bisa menyisipkan input tambahan lewat request.

Perbaikan:
- Tentukan `$fillable` di Model `Biodata`:
  ```php
  protected $fillable = [
      'user_id','nim','nama_lengkap','program_studi','jenis_kelamin',
      'tanggal_lahir','no_hp','alamat','foto',
  ];
  ```
- Lebih baik lagi gunakan **hanya data yang sudah tervalidasi**: `$request->validated()` (atau `$request->only([...])`), bukan `$request->all()`.
- `user_id` harus diambil dari `auth()->id()`, **jangan** dipercaya dari input user.

**Masalah 2 — Validasi `unique` gagal saat proses Ubah/Edit.**
Aturan `unique:biodatas,nim` akan menolak NIM milik data yang sedang diedit, karena NIM tersebut memang sudah ada di tabel.

Perbaikan — abaikan ID yang sedang diedit:
```php
use Illuminate\Validation\Rule;

// di method update($id)
'nim' => ['required', 'max:20', Rule::unique('biodatas', 'nim')->ignore($biodata->id)],
```
Pisahkan aturan `store()` (tanpa `ignore`) dan `update()` (dengan `ignore`), atau pakai satu FormRequest dengan pengecekan `$this->route('biodata')`.

**Masalah 3 — Input tidak terkontrol & validasi belum lengkap.**
`$request->all()` bisa membawa field di luar daftar yang diizinkan; validasi juga belum mencakup field wajib sesuai struktur tabel (`program_studi`, `jenis_kelamin`, `tanggal_lahir`, `alamat`, `foto`) dan belum membatasi panjang/format. Selain itu `no_hp` memakai `numeric` — nomor HP sebaiknya bertipe **string** karena bisa diawali `0` dan melebihi batas integer, serta regex lebih tepat daripada `numeric`.

Perbaikan — validasi semua field dan pakai `validated()`:
```php
$data = $request->validate([
    'nim'           => ['required', 'string', 'max:20', Rule::unique('biodatas', 'nim')],
    'nama_lengkap'  => ['required', 'string', 'max:100'],
    'program_studi' => ['required', 'in:TI,SI,MI'],
    'jenis_kelamin' => ['required', 'in:L,P'],
    'tanggal_lahir' => ['required', 'date', 'before:today'],
    'no_hp'         => ['required', 'string', 'max:15', 'regex:/^[0-9]+$/'],
    'alamat'        => ['required', 'string', 'max:1000'],
    'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
]);

$data['user_id'] = auth()->id();
if ($request->hasFile('foto')) {
    $data['foto'] = $request->file('foto')->store('foto-biodata', 'public');
}

Biodata::create($data);
```
Idealnya aturan ini dipindah ke **FormRequest** (`php artisan make:request BiodataRequest`) agar terpusat dan method `authorize()` bisa membatasi akses.

**Masalah tambahan (bonus) — Otorisasi & upload foto.**
Rute belum terlihat dilindungi `auth`, dan tidak ada jaminan user hanya mengubah biodatanya sendiri. Perbaikan: terapkan `middleware('auth')`, simpan `user_id` dari `auth()->id()`, dan gunakan Policy untuk operasi edit/hapus. Field `foto` juga belum di-upload di kode asli — harus disimpan dengan `store('foto-biodata', 'public')` seperti contoh di atas.

### Kode `store()` setelah diperbaiki (ringkas)

```php
public function store(BiodataRequest $request)
{
    $data = $request->validated();
    $data['user_id'] = auth()->id();

    if ($request->hasFile('foto')) {
        $data['foto'] = $request->file('foto')->store('foto-biodata', 'public');
    }

    Biodata::create($data);

    return redirect()->route('biodata.index')->with('success', 'Data berhasil disimpan');
}
```

```php
public function update(BiodataRequest $request, Biodata $biodata)
{
    $data = $request->validated();

    if ($request->hasFile('foto')) {
        $data['foto'] = $request->file('foto')->store('foto-biodata', 'public');
    }

    $biodata->update($data);

    return redirect()->route('biodata.index')->with('success', 'Data berhasil diubah');
}
```

---

*Catatan pengumpulan: Bagian A ditulis pada dokumen laporan/lembar jawaban. Bagian B dikerjakan langsung pada project Laravel (`biodata-portal`).*
