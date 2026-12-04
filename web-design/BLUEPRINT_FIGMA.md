# BLUEPRINT FIGMA — UTS WEB DESIGN
## Portal Profil & Biodata Mahasiswa D3 — Siap Diikuti Langkah Demi Langkah

> Dokumen ini adalah "resep" pengerjaan Bagian B di Figma. Ikuti urutannya agar
> Frame, Component, Auto Layout, Style, dan Prototype memenuhi seluruh poin soal.

---

## 0. Struktur Halaman (Figma Pages)

Buat 5 page dengan nama berikut:

```
01 — Design System
02 — Login
03 — Daftar Biodata
04 — Form Biodata
05 — Prototype
```

---

## 1. Design System — Color Styles

Buat di page `01 — Design System`. Pilih warna → klik ikon **Style** di panel kanan → **Create color style** → beri nama persis berikut:

| Nama Style | Hex | Pakai untuk |
|---|---|---|
| `Primary/Blue` | `#2563EB` | Tombol utama, fokus, link, brand |
| `Primary/Blue-Dark` | `#1D4ED8` | Hover tombol primary |
| `Accent/Purple` | `#7C3AED` | Logo/brand mark |
| `Neutral/Background` | `#F1F5F9` | Latar halaman |
| `Neutral/Surface` | `#FFFFFF` | Kartu, panel, top bar |
| `Neutral/Text-Primary` | `#0F172A` | Judul, teks utama, label |
| `Neutral/Text-Secondary` | `#64748B` | Teks pendukung, caption |
| `Neutral/Border` | `#E2E8F0` | Border input & kartu |
| `Status/Success` | `#16A34A` | Teks sukses |
| `Status/Success-Bg` | `#DCFCE7` | Latar alert sukses |
| `Status/Warning` | `#D97706` | Teks edit/peringatan |
| `Status/Warning-Bg` | `#FEF3C7` | Latar tombol Edit/badge |
| `Status/Error` | `#DC2626` | Border & teks error, tombol Hapus |
| `Status/Error-Bg` | `#FEE2E2` | Latar alert error |
| `Badge/Prodi-Bg` | `#DBEAFE` | Latar badge program studi |
| `Badge/Prodi-Text` | `#1E40AF` | Teks badge program studi |

---

## 2. Design System — Text Styles

| Nama Style | Font | Size | Line Height | Weight | Pakai |
|---|---|---|---|---|---|
| `Heading/H1` | Inter | 28 | 34 | 700 | Judul halaman |
| `Heading/H2` | Inter | 22 | 28 | 700 | Judul section |
| `Subheading/S1` | Inter | 18 | 24 | 600 | Subjudul kartu |
| `Body/B1` | Inter | 15 | 22 | 400 | Teks isi |
| `Label/L1` | Inter | 14 | 20 | 600 | Label input |
| `Caption/C1` | Inter | 12 | 16 | 400 | Helper, hint, badge |

> Cara: atur teks → klik ikon **Text Style** → **Create style** → beri nama sesuai tabel.

---

## 3. Komponen & Variants

Buat **Component** (Ctrl+Alt+K), lalu tambahkan **Variant properties** di panel kanan.

### 3.1 Button
- Property `Type`: `Primary | Secondary | Danger`
- Property `State`: `Default | Hover | Focus | Disabled | Loading`
- Property `Size`: `SM | MD | LG`
- Auto Layout: horizontal, `Align: Center`, `Gap: 8`, padding `12 / 16` (MD), corner radius `9`.
- Height: `Hug`, Width: `Hug` (kecuali state full-width → pakai instance dengan `Fill`).

| Type | Default | Hover | Disabled |
|---|---|---|---|
| Primary | bg `#2563EB`, text putih | bg `#1D4ED8` | opacity 50%, cursor not-allowed |
| Secondary | bg putih, border `#E2E8F0`, text `#0F172A` | bg `#F8FAFC` | opacity 50% |
| Danger | bg `#DC2626`, text putih | bg `#B91C1C` | opacity 50% |

### 3.2 Input Field
- Property `State`: `Default | Focus | Error | Disabled`
- Property `Type`: `Text | Password | Date | Select | File`
- Auto Layout vertikal: `Gap: 7`. Isi: `Label` (Label/L1) → `Box` → `Helper` (Caption/C1).
- Box: padding `11 / 13`, radius `9`, border `1px #E2E8F0`, latar putih.

| State | Tampilan box | Helper |
|---|---|---|
| Default | border `#E2E8F0` | abu `#64748B` |
| Focus | border `#2563EB` + ring 3px `rgba(37,99,235,.15)` | abu |
| Error | border `#DC2626` | teks merah `#DC2626` + ikon |
| Disabled | latar `#F1F5F9`, teks abu | — |

### 3.3 Badge Status
- Property `Type`: `Prodi | JenisKelamin`
- Property `Value`: `TI | SI | MI | L | P`
- Auto Layout horizontal, padding `3 / 9`, radius `999` (pill), teks `Caption/C1`.
- Prodi: bg `#DBEAFE`, teks `#1E40AF`. JK: bg `#F3E8FF`, teks `#7E22CE`.

### 3.4 Komponen pendukung (opsional, nilai tambah)
- `Checkbox — Ingat sesi saya`
- `Radio — Jenis Kelamin`
- `Dropzone — Upload Foto` (border dashed `#CBD5E1`, radius 10, bg `#F8FAFC`)
- `Alert — Success/Error`
- `TopBar` (brand kiri, user chip + Logout kanan, tinggi 64px)
- `Card — Biodata` (gabungan avatar, nama, NIM, badge, detail list, 3 tombol aksi)

---

## 4. Konvensi Penamaan Layer

```
Design System/Colors/Primary/Blue
Design System/Text Styles/Label/L1
Components/Button/Type=Primary, State=Default, Size=MD
Components/Input Field/State=Error, Type=Text
Login/Frame — Login Desktop/Container/Card/Form/Input — Email
Daftar Biodata/Frame — Desktop/TopBar/Card Grid/Card 01 — Andi Pratama
```

Gunakan awalan nomor untuk urutan section, misalnya `01 — Identitas Mahasiswa`,
`02 — Program Studi & Data Pribadi`, dst. Hindari nama `Frame 147`.

---

## 5. Spesifikasi Frame

### 5.1 Login
| Item | Desktop | Mobile (nilai tambah) |
|---|---|---|
| Ukuran frame | 1440 × 1024 | 390 × 844 |
| Grid | 12 columns, margin 64, gutter 24 | 4 columns, margin 20, gutter 16 |
| Kartu | 430 × auto, di tengah (col 5–8), radius 20, shadow | `Fill container`, margin 20 |
| Isi | Brand mark D3 60×60, H1, subtitle, alert error, Input Email, Input Password, Checkbox, Button Primary "Masuk" full-width, hint demo | sama, susunan vertikal |

Tampilkan **contoh state error**: alert merah "Login gagal. Periksa kembali email dan password Anda." + Input Email dalam state `Error` dengan pesan "Email atau password yang Anda masukkan salah."

### 5.2 Daftar Biodata
| Item | Desktop | Mobile |
|---|---|---|
| Ukuran frame | 1440 × 1024 | 390 × 844 |
| Grid | 12 columns, margin 64, gutter 24 | 4 columns, margin 20, gutter 16 |
| TopBar | tinggi 64, padding 22, logo kiri, user + Logout kanan | logo + ikon logout |
| Konten | max 1180, center | margin 20 |
| Header | H1 "Data Biodata Mahasiswa" + Button Primary "+ Tambah Biodata" | tumpuk vertikal |
| Pencarian | input `Fill` + tombol Cari + Reset | sama |
| Kartu | lebar 4 kolom (≈370px), **3 per baris** | 1 per baris |
| Isi kartu | avatar 56×56, nama (Subheading/S1), NIM (Caption), badge prodi + JK, 3 baris detail, tombol Detail/Edit/Hapus | sama |

Tampilkan minimal 3–6 kartu dengan data:
`D32021001 — Andi Pratama — TI — L`, `D32021002 — Siti Nurhaliza — SI — P`, `D32021003 — Rizky Ramadhan — MI — L`.

### 5.3 Form Biodata (Tambah & Edit)
| Item | Desktop | Mobile |
|---|---|---|
| Ukuran frame | 1440 × 1024 | 390 × 844 |
| Panel | lebar ~800 (8 kolom), center, radius 14, padding 28 | `Fill`, margin 20 |
| Layout form | 2 kolom (grid 12 → field span 6), field panjang span 12 | 1 kolom |
| Section 01 — Identitas Mahasiswa | NIM, Nama Lengkap | sama |
| Section 02 — Program Studi & Data Pribadi | Program Studi (dropdown), Jenis Kelamin (radio), Tanggal Lahir (date) | sama |
| Section 03 — Kontak & Alamat | No. HP, Alamat (textarea, span 12) | sama |
| Section 04 — Foto Profil | Dropzone (span 12) + helper "JPG/PNG, maks 2MB" | sama |
| Footer | Button Primary "Simpan Biodata" + Button Secondary "Batal" | full-width |

Tampilkan **contoh state error** pada field NIM: border merah + helper "NIM tersebut sudah terdaftar." (sesuai Bagian A soal 3).

---

## 6. Prototype

Di page `05 — Prototype`, hubungkan alur:

```
Login — [Masuk]  ──> Daftar Biodata
Daftar — [+ Tambah Biodata] ──> Form Biodata (Tambah)
Daftar — [Edit] ──> Form Biodata (Edit)
Daftar — [Detail] ──> Detail Biodata (opsional)
Form — [Batal] / [Kembali] ──> Daftar Biodata
Daftar — [Logout] ──> Login
```

Cara: pilih objek → panel **Prototype** (ikon panah) → **+** pada *Interaction* →
`On click` → `Navigate to` → pilih frame tujuan → atur *Animation* (misal `Instant` atau `Slide from Right`).

---

## 7. Urutan Pengerjaan Cepat

1. Buat 5 page sesuai Bagian 0.
2. Di `01 — Design System`, buat semua Color Styles & Text Styles (Bagian 1–2).
3. Masih di page itu, buat 3 komponen utama + variants (Bagian 3).
4. Duplikasi/instance komponen ke frame Login → lengkapi state error.
5. Buat frame Daftar Biodata → card grid → isi dengan data contoh.
6. Buat frame Form Biodata → susun section → tampilkan error pada NIM.
7. Tambahkan versi Mobile untuk Login & Daftar (nilai tambah).
8. Hubungkan Prototype (Bagian 6).
9. Cek: semua frame/component/style punya nama jelas (Bagian 4).
10. Export `.fig` dan/atau share link dengan akses **lihat/komentar**.

---

## 8. Checklist Pengumpulan (deadline 5 Des 2026, 23:59)

- [ ] File ekspor `.fig` **atau** tautan Figma (akses lihat/komentar)
- [ ] Dokumen jawaban Bagian A (`JAWABAN_BAGIAN_A_WEB_DESIGN.md`)
- [ ] Frame, Component, Auto Layout, dan Style diberi nama jelas & terstruktur
- [ ] Upload keduanya ke GitHub masing-masing

---

## 9. File pendukung

- `referensi-login.svg` — wireframe visual halaman login
- `referensi-daftar-biodata.svg` — wireframe visual daftar/kartu biodata
- `referensi-form-biodata.svg` — wireframe visual form dengan section & state error

Buka file `.svg` di browser untuk melihat panduan visualnya.
