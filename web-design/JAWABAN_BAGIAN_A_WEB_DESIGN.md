# UTS WEB DESIGN — BAGIAN A
## Analisis Prinsip UI/UX & Figma (Bobot 30%)

---

## Soal 1 — Layout Grid, Auto Layout & Responsivitas Web (Skor: 10)

### Layout Grid (Columns, Gutter, Margin)
Layout Grid adalah kerangka pedoman yang digunakan Figma untuk menata elemen secara konsisten:

| Elemen | Fungsi | Contoh Desktop 1440px | Contoh Mobile 390px |
|---|---|---|---|
| **Columns** | Jumlah kolom vertikal yang membagi area konten | 12 kolom | 4 kolom |
| **Gutter** | Jarak antar kolom | 24 px | 16 px |
| **Margin** | Jarak antara tepi frame dengan area konten | 64 px (kiri/kanan) | 20 px (kiri/kanan) |

Lebar tiap kolom dihitung otomatis:
`(lebar frame − 2 × margin − (jumlah kolom − 1) × gutter) ÷ jumlah kolom`
Misalnya Desktop: `(1440 − 128 − 11×24) ÷ 12 = 82 px` per kolom.

Manfaatnya, elemen selalu ditempatkan pada kolom yang sama sehingga perataan, jarak, dan komposisi tetap konsisten di seluruh halaman. Saat konten teks atau data bertambah, perubahan hanya terjadi di dalam kolom tersebut, tidak merusak tata letak keseluruhan.

### Auto Layout
Auto Layout adalah fitur Figma yang membuat frame mengatur posisi child secara otomatis. Pengaturan utamanya:

- **Direction**: horizontal atau vertical.
- **Spacing (gap)**: jarak antar child, dapat di-apply ke seluruh isi frame sekaligus.
- **Padding**: jarak antara child dengan tepi frame (atas/kanan/bawah/kiri).
- **Alignment & Distribution**: perataan (start/center/end) dan pembagian ruang.
- **Sizing**: `Fixed` (ukuran tetap), `Hug contents` (mengikuti isi), `Fill container` (mengisi ruang induk).

### Penerapan pada Desktop vs Mobile
- **Desktop 1440px:** grid 12 kolom, margin 64px, gutter 24px. Form login ditempatkan pada 4–6 kolom di tengah; kartu biodata dengan lebar 4 kolom sehingga 3 kartu per baris. Auto Layout vertikal dengan gap 20–24px dan padding 28–32px; tombol memakai `Hug`, input memakai `Fill`.
- **Mobile 390px:** grid 4 kolom, margin 20px, gutter 16px. Form dan kartu memakai `Fill container` sehingga memenuhi lebar layar; arah Auto Layout diubah ke vertikal, badge dibungkus (`wrap`), dan tombol dibuat full-width.

### Manfaat saat konten berubah
Ketika teks menjadi lebih panjang atau jumlah data bertambah, Auto Layout secara otomatis mendorong elemen lain, menjaga jarak tetap sama, dan mencegah tumpang tindih. Kombinasi Grid + Auto Layout membuat desain responsif tanpa harus menggeser elemen satu per satu, serta memudahkan kolaborasi dan *handoff* ke developer karena jarak dan ukuran sudah eksplisit.

---

## Soal 2 — Desain Sistem, Kontras Warna & State Komponen (Skor: 10)

### 1. Pentingnya kontras warna
Teks, label input, dan tombol harus memiliki kontras yang cukup terhadap latarnya agar mudah dibaca. Kontras rendah (misalnya teks abu-abu terang di atas putih, atau teks putih di atas kuning muda) menyulitkan keterbacaan terutama bagi pengguna dengan gangguan penglihatan, saat layar terpapar cahaya terang, atau pada monitor berkualitas rendah. Pedoman WCAG menyarankan rasio kontras minimal **4.5:1** untuk teks normal dan **3:1** untuk teks besar serta elemen antarmuka.

Dalam form login dan biodata, gunakan teks gelap `#0F172A` di atas latar terang `#F1F5F9`/`#FFFFFF`, teks sekunder `#64748B`, dan tombol primary biru `#2563EB` dengan teks putih. Hindari menggunakan placeholder abu sangat muda sebagai satu-satunya petunjuk isian.

### 2. Minimal 3 state interaktif pada komponen

| State | Perbedaan visual utama |
|---|---|
| **Default** | Border abu `#CBD5E1`, latar putih, teks gelap, tampilan tenang. |
| **Hover** | Border berubah lebih gelap/biru muda, latar `#F8FAFC`, kursor berubah `pointer`, tombol mendapat elevasi ringan. |
| **Focus** | Border biru `#2563EB` disertai *focus ring* 3px `rgba(37,99,235,.15)`; memberi tahu pengguna field mana yang aktif. |
| **Error** | Border merah `#DC2626`, pesan merah di bawah input, opsional ikon peringatan; menunjukkan validasi gagal. |
| **Disabled** | Opasitas ~50%, latar abu `#F1F5F9`, teks abu, kursor `not-allowed`, tidak merespons klik. |

### 3. Manfaat Color Styles dan Text Styles
Mengatur warna dan ukuran huruf satu per satu rawan inkonsistensi (misalnya ada tombol biru `#2563EB` dan ada pula `#2564EB`). Dengan **Color Styles** dan **Text Styles**:

- Perubahan satu style langsung diterapkan ke seluruh frame yang menggunakannya.
- Warna, ukuran, *line height*, dan *weight* menjadi seragam di seluruh desain.
- Memudahkan pembuatan *team library*, tema (misalnya mode gelap), dan *handoff* ke developer karena nilainya sudah terdokumentasi.
- Menghemat waktu dan mengurangi human error saat desain berkembang.

---

## Soal 3 — Evaluasi Desain Form Biodata (Skor: 10)

Desain yang menempatkan 10 field dalam satu kolom panjang, memakai placeholder abu terang sebagai pengganti label, dan tidak menampilkan pesan validasi memiliki beberapa kelemahan:

### Kelemahan 1 — Satu kolom panjang tanpa pengelompokan
Sepuluh field berturut-turut membuat pengguna harus memindai seluruh halaman, meningkatkan beban kognitif dan memicu rasa lelah. Sulit juga mengetahui bagian mana yang sudah terisi.

**Perbaikan:** Kelompokkan field menjadi beberapa section dengan judul dan pemisah, misalnya:
- **Identitas Mahasiswa**: NIM, Nama Lengkap
- **Program Studi & Data Pribadi**: Program Studi, Jenis Kelamin, Tanggal Lahir
- **Kontak & Alamat**: No. HP, Alamat
- **Foto Profil**: area unggah

Berikan jarak 24–32px antar section dan judul section yang lebih menonjol (Subheading/Heading 2).

### Kelemahan 2 — Placeholder sebagai pengganti label
Placeholder hilang begitu pengguna mengetik, kontrasnya biasanya rendah, dan tidak terbaca oleh pembaca layar. Pengguna bisa lupa field tersebut berisi apa.

**Perbaikan:** Gunakan **label permanen di atas input** (ukuran 14px, semi-bold, warna `#0F172A`). Placeholder hanya boleh berisi contoh format, misalnya `Contoh: D32021001` atau `08xxxxxxxxxx`, dengan warna yang masih cukup kontras.

### Kelemahan 3 — Tidak ada pesan validasi saat field wajib kosong
Pengguna baru mengetahui kesalahan setelah menekan tombol kirim, atau bahkan tidak tahu sama sekali mengapa data gagal disimpan.

**Perbaikan:**
- Tandai field wajib dengan tanda `*` merah.
- Tampilkan **state Error** segera setelah validasi: border merah, teks bantuan merah di bawah field, dan ikon peringatan.
- Tampilkan ringkasan error di bagian atas form, misalnya "Periksa kembali 3 field yang ditandai".
- Pertahankan nilai yang sudah diisi pengguna agar tidak perlu mengulang.

### Kelemahan tambahan
- Tidak ada indikator format tanggal/angka ⇒ tambahkan *helper caption*.
- Urutan field belum mengikuti alur berpikir ⇒ foto sebaiknya di akhir atau di section terpisah.
- Tombol submit tidak memiliki state `Disabled`/`Loading` ⇒ tambahkan agar pengguna tidak menekan dua kali.

---

*Dokumen ini dikerjakan pada lembar jawaban. Bagian B dikerjakan langsung pada file Figma.*
