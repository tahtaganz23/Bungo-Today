# PRD: Sakral Media, Website Berita Lokal (WordPress)

**Versi:** 1.1 (draft) · **Tanggal:** 16 Desember 2026

## 1. Latar Belakang dan Tujuan
Warga Muara Bungo, Jambi, membutuhkan sumber berita daerah yang cepat, mudah dibaca di HP, dan tepercaya. Produk ini adalah portal berita dengan website publik dan dashboard admin berbasis WordPress.

**Tujuan**
- Redaksi dapat menerbitkan berita tanpa bantuan developer.
- Pembaca menemukan berita terbaru dengan cepat.
- Situs siap diindeks mesin pencari dan siap dimonetisasi.

## 2. Target Pengguna dan Peran

| Peran | Role WordPress | Hak akses |
|---|---|---|
| Pembaca | Tanpa login | Membaca, mencari, membagikan berita |
| Reporter | Contributor | Menulis draft dan mengirim untuk ditinjau |
| Editor | Editor | Meninjau, menyunting, menjadwalkan, menerbitkan |
| Admin | Administrator | Mengelola pengguna, tema, plugin, pengaturan |

Catatan: Contributor bawaan tidak bisa mengunggah gambar. Izin ini perlu ditambahkan lewat plugin pengelola role.

## 3. Ruang Lingkup

**Masuk MVP:** beranda, kategori, artikel, pencarian, halaman statis, alur editorial, SEO dasar, slot iklan, statistik, keamanan, backup.

**Di luar MVP:** aplikasi mobile, akun pembaca, komentar, langganan berbayar, notifikasi push, multibahasa.

## 4. Kebutuhan Fungsional

### Website publik
| ID | Fitur | Kriteria penerimaan | Prioritas |
|---|---|---|---|
| F01 | Beranda | Menampilkan headline, berita terbaru, terpopuler, dan blok per kategori | Wajib |
| F02 | Halaman artikel | Judul, penulis, tanggal terbit dan diperbarui, gambar dengan caption dan sumber, berita terkait | Wajib |
| F03 | Kategori dan tag | Daftar berita urut terbaru dengan pagination | Wajib |
| F04 | Pencarian | Hasil sesuai kata kunci, ada pesan jika kosong | Wajib |
| F05 | Tombol bagikan | WhatsApp, Facebook, X, salin tautan | Wajib |
| F06 | Halaman statis | Tentang, Redaksi, Kontak, Pedoman Media Siber, Kebijakan Privasi | Wajib |
| F07 | Slot iklan | Header, sidebar, dalam artikel; bisa diatur admin | Sebaiknya |

### Dashboard admin
| ID | Fitur | Kriteria penerimaan | Prioritas |
|---|---|---|---|
| A01 | Manajemen berita | Buat, edit, hapus, pratinjau, jadwalkan | Wajib |
| A02 | Alur editorial | Draft → Menunggu tinjauan → Terbit; reporter tidak bisa menerbitkan | Wajib |
| A03 | Media | Unggah, kompres otomatis, isi alt dan sumber foto | Wajib |
| A04 | Pengguna | Admin menambah, menonaktifkan, dan mengatur role | Wajib |
| A05 | Headline | Editor memilih berita yang tampil sebagai headline | Wajib |
| A06 | Koreksi | Editor dapat menambahkan catatan ralat pada artikel | Sebaiknya |

## 5. Kebutuhan Non-Fungsional
- **Performa:** LCP di bawah 2,5 detik pada perangkat mobile.
- **Responsif:** nyaman dipakai mulai lebar layar 360 px.
- **Keamanan:** HTTPS, 2FA untuk admin dan editor, batas percobaan login, pembaruan rutin.
- **Backup:** harian, disimpan di luar server, uji pemulihan tiap bulan.
- **SEO:** permalink `/nama-berita/`, sitemap, Open Graph, schema `NewsArticle`.
- **Privasi:** hanya mengumpulkan data yang diperlukan.

## 6. Tech Stack

| Komponen | Pilihan |
|---|---|
| CMS | WordPress versi stabil terbaru |
| Server | VPS 2 GB RAM atau managed WordPress hosting |
| Web server | Nginx atau LiteSpeed |
| PHP dan database | PHP 8.3 atau lebih baru, MariaDB atau MySQL |
| Tema | GeneratePress, Newspaper, atau JNews |
| CDN dan proteksi | Cloudflare |

**Plugin** (satu per fungsi):
- SEO: Rank Math atau Yoast SEO
- Cache: LiteSpeed Cache (server LiteSpeed) atau WP Super Cache
- Keamanan dan 2FA: Wordfence
- Backup: UpdraftPlus
- Role: User Role Editor
- Iklan: Ad Inserter
- Statistik: Site Kit by Google

## 7. Struktur Konten Awal
Kategori: Daerah, Pemerintahan, Ekonomi, Hukum, Pendidikan, Olahraga, Budaya. Sesuaikan dengan cakupan liputan.

## 8. Rencana Pengerjaan (estimasi untuk 1 orang)

| Tahap | Isi | Estimasi |
|---|---|---|
| 1 | Domain, hosting, instalasi, SSL | 2–3 hari |
| 2 | Tema, desain, kategori, halaman statis | 1 minggu |
| 3 | Role, alur editorial, plugin | 3–4 hari |
| 4 | SEO, performa, keamanan, backup | 3–4 hari |
| 5 | Uji coba, isi konten awal, peluncuran | 1 minggu |

## 9. Indikator Keberhasilan (3 bulan pertama, usulan)
- Berita terbit rutin (usulan awal 5 per hari, sesuaikan dengan jumlah redaksi).
- 10.000 kunjungan per bulan.
- Uptime 99,5%.
- LCP memenuhi target pada mayoritas kunjungan mobile.

## 10. Risiko

| Risiko | Mitigasi |
|---|---|
| Situs diretas | 2FA, update rutin, tema dan plugin resmi (bukan bajakan) |
| Lambat saat berita viral | Cache halaman dan CDN |
| Sengketa konten atau foto | Verifikasi, cantumkan sumber, sediakan hak jawab |
| Konten tidak konsisten | Kalender redaksi |

## 11. Keputusan Proyek
- **Nama media:** Sakral Media.
- **Wilayah liputan:** Muara Bungo, Jambi.
- **Anggaran hosting dan tema:** fleksibel, disesuaikan kebutuhan. Mulai dari paket hemat dan tema gratis (GeneratePress), lalu naikkan jika trafik bertambah.
- **Redaksi:** jumlah anggota tidak dibatasi; admin dapat menambah atau menonaktifkan pengguna sesuai kebutuhan.
- **Status:** proyek personal. Badan hukum, ketentuan Dewan Pers, dan PSE diurus pada tahap pengembangan berikutnya.

**Masih perlu diputuskan:** nama domain.
