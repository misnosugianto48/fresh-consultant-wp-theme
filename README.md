# Fresh Consultant — WordPress Theme

Tema custom untuk PT Fresh Galang Mandiri. Mencakup 3 halaman dari desain: **Daftar Pelatihan** (archive), **Detail Pelatihan**, **Pendaftaran Pelatihan** (form 3 langkah).

## Coba cepat (WP Playground)

Buka langsung di browser tanpa install WordPress:

- **WordPress Playground (playground.wordpress.net)**: <https://playground.wordpress.net/>

  *Testing lingkungan WordPress langsung di browser tanpa install lokal*

1. Klik **Download WP** → pilih **WordPress** (latest).
2. Di dashboard, **Appearance → Themes → Add New → Upload Theme**, pilih `fresh-consultant.zip`.
3. **Activate**, lalu **Settings → Permalinks → Save Changes** (agar URL `/pelatihan/` aktif).
4. **Appearance → Customize → Fresh Consultant: Konten**: isi logo, hero, foto panel pendaftaran, badge ALPK3/ISO, sosial media, kontak, dan email penerima pendaftaran.
5. **Appearance → Menus**: buat menu dan tetapkan ke lokasi *Menu Utama* dan *Menu Footer*. Tanpa menu, tema memakai menu bawaan (Beranda, Tentang Kami, Pelatihan ▾, Artikel, Aktivitas, Kontak) yang menunjuk ke `/tentang-kami/`, `/kontak/`, `/artikel/`, `/aktivitas/`.
6. **Pages → Add New** → judul "Pendaftaran Pelatihan" → Template: **Pendaftaran Pelatihan**.
7. **Pelatihan → Tambah Pelatihan**: isi judul, deskripsi, Featured Image, kategori, dan kotak **Detail Pelatihan**.

*Catatan: Semua langkah di atas dapat dilakukan langsung di https://playground.wordpress.net/ tanpa perlu instalasi lokal WordPress.*

## Instalasi manual

1. Dashboard → Appearance → Themes → Add New → Upload Theme → pilih `fresh-consultant.zip` → Activate.
2. Settings → Permalinks → klik **Save Changes** (memastikan URL `/pelatihan/` aktif).
3. Appearance → Customize → **Fresh Consultant: Konten**: isi logo versi terang, gambar hero, foto panel pendaftaran, badge ALPK3/ISO, sosial media, kontak, dan email penerima pendaftaran.
4. Appearance → Menus: buat menu dan tetapkan ke lokasi *Menu Utama* dan *Menu Footer*. Tanpa menu, tema memakai menu bawaan (Beranda, Tentang Kami, Pelatihan ▾, Artikel, Aktivitas, Kontak) yang menunjuk ke `/tentang-kami/`, `/kontak/`, `/artikel/`, `/aktivitas/`. Buat halaman dengan slug tersebut atau atur menu sendiri agar tidak ada link mati.
5. Pages → Add New → judul "Pendaftaran Pelatihan" → Template: **Pendaftaran Pelatihan**.
6. Pelatihan → Tambah Pelatihan: isi judul, deskripsi, Featured Image, kategori, dan kotak **Detail Pelatihan**.

## Format kotak Detail Pelatihan

- Modul: `# Kelompok Dasar` lalu satu modul per baris; ulangi `# Kelompok ...` untuk kelompok berikutnya.
- Persyaratan / Fasilitas / Training Method: satu butir per baris.
- Jadwal: `Tanggal | Tempat | Kota` per baris.
- Centang "Pelatihan bersertifikasi" agar tampil di blok *Sertifikasi*; jika tidak, masuk *Non Sertifikasi*.

## Pendaftar

Semua kiriman form disimpan di menu **Pendaftaran** (read-only) dan dikirim via `wp_mail` ke email penerima. Jika email gagal, data tetap tersimpan dan ditandai ✗. Untuk pengiriman email andal, pasang plugin SMTP.

## Catatan teknis

- Font: Plus Jakarta Sans & Inter dimuat dari Google Fonts (dugaan dari desain; ganti di `inc/enqueue.php` bila berbeda atau ingin self-host).
- Form: nonce, honeypot, rate limit 10 detik per IP, sanitasi & validasi server.
- JavaScript vanilla, tanpa dependensi; menghormati `prefers-reduced-motion`.
- Template kartu pelatihan ada di `template-parts/loop/card-pelatihan.php`, bisa ditimpa child theme.
- Hook tersedia di `archive-pelatihan.php` dan `single-pelatihan.php` untuk menyisipkan konten tanpa edit file induk.

## Pengembangan dengan bantuan AI

Tema ini dikembangkan dengan bantuan AI coding assistant: **Claude** dan **Freebuff** (model **Nemotron 3.5**), di bawah arahan dan review manusia. Disclosure ini sengaja ditulis terbuka: kode hasil AI tidak diperlakukan sebagai kode jadi tanpa pemeriksaan.

**Peran AI:**

- Refactor struktur: memindahkan kartu pelatihan dari fungsi PHP ke `template-parts/loop/card-pelatihan.php`, menambah hook extensibilitas (`fc_before_cards`, `fc_after_registration_form`, dll).
- Mengisi konten stater halaman bawaan (Tentang Kami, Artikel, Aktivitas, Kontak) lewat `inc/defaults.php`.
- Menulis dan memperbarui dokumentasi, termasuk bagian ini.
- Membantu diagnosis bug: template Pendaftaran Pelatihan yang hilang pada halaman existing, dan syntax error di `single-pelatihan.php` yang menyebabkan critical error.
- Pemeriksaan sintaks (`php -l`) sebelum commit.

**Peran manusia (project owner):**

- Menentukan kebutuhan dan arah: struktur boleh dirapikan, halaman bawaan tidak boleh kosong saat pertama install, README harus bisa dipakai orang lain lewat WP Playground.
- Menguji langsung di WordPress Playground / Sandbox: mengaktifkan tema, klik menu Pelatihan, membuka detail pelatihan.
- Melaporkan bug dari hasil uji (bukan dari tebakan): template hilang, menu tidak bisa diklik, critical error di `/pelatihan/pelatihan-k3/`.
- Menyetujui setiap commit dan memutuskan perubahan yang masuk.

**Batas dan tanggung jawab:**

- AI bisa salah. Contoh nyata di proyek ini: refactor hook sempat menghasilkan syntax error fatal, dan perbaikan template awalnya hanya berlaku untuk halaman baru. Keduanya ketahuan lewat uji manusia, bukan lewat output AI.
- Sebelum dipakai di produksi, tema tetap perlu review manual: keamanan form, pengiriman email/SMTP, aksesibilitas, dan konten bisnis.
- Tidak ada kredensial, token, atau data pribadi di kode yang di-commit. Email penerima pendaftaran diatur lewat Customizer.
- Tanggung jawab atas kode yang dirilis tetap pada pengembang manusia, bukan pada AI.