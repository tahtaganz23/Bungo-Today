# Sakral Media

Sakral Media adalah portal berita lokal berbasis WordPress untuk wilayah Muara Bungo, Jambi. Proyek ini menyediakan tema publik yang responsif serta fitur editorial khusus tanpa mengubah inti WordPress, tema induk, atau plugin pihak ketiga.

Dokumentasi acuan:

- [PRD website berita lokal](docs/PRD-website-berita-lokal.md)
- [Rencana implementasi](docs/implementation-plan-SakralMedia.md)
- [Aturan kerja proyek](AGENTS.md)

## Fitur

### Tampilan publik

- Beranda dengan headline pilihan editor, berita terbaru, berita terpopuler, dan blok kategori.
- Halaman artikel dengan penulis, tanggal terbit, tanggal pembaruan, gambar, sumber foto, ralat, dan berita terkait.
- Arsip kategori dan tag yang diurutkan dari berita terbaru.
- Pencarian berita beserta keadaan hasil kosong.
- Tombol bagikan WhatsApp, Facebook, X, dan salin tautan.
- Header, bilah lokasi dan tanggal, menu footer, serta footer redaksi.
- Tata letak responsif untuk layar desktop dan perangkat mobile.

### Fitur editorial

- Hak unggah gambar untuk role Contributor tanpa izin menerbitkan berita.
- Pemilihan artikel sebagai headline beranda khusus Editor dan Administrator.
- Kolom status headline pada daftar artikel dashboard.
- Meta sumber foto dan catatan ralat pada artikel.
- Kompresi gambar JPEG, PNG, dan WebP saat unggah.
- Peringatan apabila gambar yang digunakan belum memiliki sumber foto atau teks alternatif.
- Penghitungan jumlah baca untuk daftar berita terpopuler.
- Dukungan penyimpanan artikel melalui dashboard klasik dan REST API.

## Stack

- WordPress versi stabil terbaru
- GeneratePress sebagai tema induk
- Tema anak `sakral-media`
- Plugin kustom `sakral-media-core`
- PHP 8.3 atau lebih baru
- MariaDB atau MySQL
- Bahasa Indonesia
- Zona waktu `Asia/Jakarta`

## Struktur Repository

```text
.
├── docs/
│   ├── PRD-website-berita-lokal.md
│   └── implementation-plan-SakralMedia.md
├── wp-content/
│   ├── plugins/
│   │   └── sakral-media-core/
│   └── themes/
│       └── sakral-media/
├── AGENTS.md
├── LICENSE
└── README.md
```

Kode tampilan berada di tema anak `wp-content/themes/sakral-media`. Logika bisnis dan fitur editorial berada di plugin `wp-content/plugins/sakral-media-core`.

## Persyaratan

- WordPress versi stabil terbaru
- PHP 8.3 atau lebih baru
- MariaDB atau MySQL
- Tema induk GeneratePress
- Lingkungan pengembangan lokal seperti LocalWP, Laragon, atau Docker

## Instalasi Pengembangan

1. Pasang dan jalankan WordPress beserta GeneratePress.
2. Salin folder `wp-content/themes/sakral-media` ke instalasi WordPress pada lokasi `wp-content/themes/`.
3. Salin folder `wp-content/plugins/sakral-media-core` ke instalasi WordPress pada lokasi `wp-content/plugins/`.
4. Aktifkan tema **Sakral Media** dari menu `Appearance > Themes`.
5. Aktifkan plugin **Sakral Media Core** dari menu `Plugins`.
6. Atur permalink menjadi **Post name** atau `/%postname%/`.
7. Atur bahasa situs ke **Bahasa Indonesia** dan zona waktu ke **Jakarta**.

## Konfigurasi Awal

Buat kategori berita sesuai cakupan redaksi, misalnya:

- Daerah
- Pemerintahan
- Ekonomi
- Hukum
- Pendidikan
- Olahraga
- Budaya

Rekomendasi pengaturan dashboard:

- Buat menu untuk lokasi footer melalui `Appearance > Menus`.
- Aktifkan role Contributor untuk reporter.
- Pastikan Editor atau Administrator memilih berita headline dari kotak **Headline Beranda**.
- Isi **Sumber Foto** dan teks alternatif setiap gambar sebelum menerbitkan artikel.

## Status Pengembangan

Komponen berikut telah tersedia pada repository:

- Tema publik dan tampilan responsif
- Beranda, artikel, pencarian, kategori, dan tag
- Headline, berita terpopuler, berita terkait, dan pembagian berita
- Meta sumber foto, catatan ralat, dan validasi kelengkapan media
- Hak akses unggah reporter

Masih perlu diselesaikan pada tahap berikutnya:

- Konfigurasi dan pengujian alur editorial penuh
- Slot iklan
- Plugin SEO, cache, keamanan, backup, dan statistik
- Halaman Pedoman Media Siber dan Kebijakan Privasi
- Pengujian staging, performa, kepatuhan responsive, dan peluncuran produksi

Status lengkap dapat dilihat pada [rencana implementasi](docs/implementation-plan-SakralMedia.md).

## Pengujian Manual

Periksa paling sedikit hal berikut setelah perubahan:

1. Aktifkan tema dan plugin tanpa pesan fatal error.
2. Buka beranda dengan konten berita dan dalam keadaan belum ada berita.
3. Buka artikel dan periksa sumber foto, ralat, tanggal, dan tautan bagikan.
4. Uji pencarian dengan kata kunci yang menghasilkan data dan yang tidak menghasilkan data.
5. Uji kategori, tag, dan pagination.
6. Uji lebar layar 360 px hingga desktop.
7. Pastikan Contributor dapat mengunggah gambar tetapi tidak dapat menerbitkan atau menjadwalkan penerbitan.
8. Pastikan hanya Editor atau Administrator yang dapat memilih headline dan catatan ralat.
9. Coba penerbitan artikel tanpa sumber foto atau teks alternatif gambar; sistem wajib menolak penerbitan.

## Keamanan

- Jangan mengubah atau menulis langsung ke file inti WordPress, tema induk GeneratePress, atau plugin pihak ketiga.
- Gunakan fungsi sanitasi WordPress untuk input dan escape untuk seluruh output.
- Lindungi aksi dengan nonce dan pemeriksaan `current_user_can()`.
- Jangan menyimpan password, API key, token, atau `wp-config.php` di repository.
- Gunakan HTTPS, pembaruan rutin, 2FA, dan pembatasan percobaan login pada lingkungan produksi.
- Jangan menyimpan kredensial atau data pribadi di file proyek.

## Backup dan Operasional

Untuk produksi, siapkan:

- Backup basis data dan file media secara harian.
- Penyimpanan backup di luar server produksi.
- Pengujian pemulihan paling sedikit satu kali setiap bulan.
- Pembaruan WordPress, GeneratePress, dan plugin setiap minggu.
- Pemantauan uptime, performa, dan log keamanan.

## Lisensi

Rincian lisensi proyek tersedia pada [LICENSE](LICENSE).
