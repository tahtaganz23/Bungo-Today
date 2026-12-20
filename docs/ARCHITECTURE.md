# ARCHITECTURE.md: Sakral Media

Arsitektur teknis portal berita lokal Muara Bungo, Jambi, berbasis WordPress. Acuan: PRD v1.1 dan DESIGN.md.

## 1. Gambaran Umum

Arsitektur monolit sederhana: satu aplikasi WordPress di satu server, dilindungi Cloudflare. Pilihan ini sengaja dibuat sederhana karena trafik rendah dan pengelola tunggal.

```mermaid
flowchart TD
    P[Pembaca] --> CF[Cloudflare: DNS, CDN, WAF]
    R[Redaksi] --> CF
    CF --> N[Nginx atau LiteSpeed]
    N --> C[Cache halaman]
    C --> WP[WordPress + PHP 8.3]
    WP --> DB[(MariaDB)]
    WP --> FS[wp-content/uploads]
    WP --> SM[SMTP: email notifikasi]
    FS --> BK[Backup luar server]
    DB --> BK
```

## 2. Komponen

| Lapisan | Komponen | Fungsi |
|---|---|---|
| Edge | Cloudflare | DNS, CDN, WAF, SSL, perlindungan DDoS dasar |
| Web server | Nginx atau LiteSpeed | Melayani HTTP, kompresi, header cache |
| Aplikasi | WordPress (versi stabil terbaru) | CMS, alur editorial, rendering halaman |
| Runtime | PHP 8.3 atau lebih baru, OPcache | Menjalankan WordPress |
| Database | MariaDB atau MySQL | Artikel, pengguna, pengaturan |
| Penyimpanan | `wp-content/uploads` | Gambar dan lampiran |
| Cache | Plugin cache halaman + object cache (opsional) | Mempercepat respons |
| Email | SMTP (bukan `mail()` bawaan PHP) | Reset sandi, notifikasi |
| Backup | UpdraftPlus ke penyimpanan eksternal | Pemulihan bencana |

## 3. Struktur Kode

```
sakral-media/
├── AGENTS.md
├── docs/                      (PRD, DESIGN, ARCHITECTURE, plan)
└── wp-content/
    ├── themes/
    │   ├── generatepress/     (tema induk, tidak diubah)
    │   └── sakral-media/      (child theme: tampilan)
    └── plugins/
        └── sakral-media-core/ (logika kustom)
```

**Pembagian tanggung jawab**
- **Child theme `sakral-media`:** template, CSS, dan komponen tampilan publik.
- **Plugin `sakral-media-core`:** role dan izin, field kustom (sumber foto, catatan ralat), penanda headline, serta migrasi metadata. Logika tidak diletakkan di tema agar tetap aman saat ganti tema.
- File inti WordPress, tema induk, dan plugin pihak ketiga tidak diubah.

## 4. Model Data

WordPress memakai tabel bawaan; tidak ada tabel kustom pada MVP.

| Kebutuhan | Implementasi |
|---|---|
| Berita | Post type `post` |
| Kategori dan tag | Taksonomi `category` dan `post_tag` |
| Halaman statis | Post type `page` |
| Headline (A05) | Post meta `sakral_is_headline` (boolean) |
| Catatan ralat (A06) | Post meta `sakral_correction` (teks) |
| Sumber foto (A03) | Meta lampiran `sakral_photo_credit` |
| Terpopuler | Hitungan tayang dari plugin statistik atau meta `sakral_views` |
| Tanggal diperbarui | `post_modified` bawaan |

## 5. Alur Utama

**Penerbitan berita**
1. Reporter menulis dan menyimpan draft, lalu mengirim ke status "Menunggu tinjauan".
2. Editor menyunting, mengisi sumber foto, dan memilih terbit atau menjadwalkan.
3. Saat berita terbit, cache halaman terkait (beranda, kategori, artikel) dibersihkan.
4. Sitemap diperbarui otomatis oleh plugin SEO.

**Permintaan pembaca**
1. Browser meminta halaman, lalu Cloudflare melayani dari CDN bila tersedia.
2. Bila tidak ada di CDN, server memeriksa cache halaman.
3. Bila tidak ada, WordPress merender halaman dari database, lalu menyimpannya ke cache.

## 6. Role dan Akses

| Role | Dapat | Tidak dapat |
|---|---|---|
| Reporter (Contributor + izin unggah) | Menulis draft, unggah gambar, kirim tinjauan | Menerbitkan, mengubah berita orang lain |
| Editor | Menyunting semua berita, menerbitkan, menjadwalkan, headline, ralat | Mengelola plugin dan pengguna |
| Admin | Semua, termasuk pengguna, tema, plugin | - |

Pembaca tidak memiliki akun pada MVP.

## 7. Keamanan

| Area | Kontrol |
|---|---|
| Transport | HTTPS wajib, HSTS |
| Autentikasi | 2FA untuk admin dan editor, batas percobaan login, URL login kustom |
| Hak akses | Prinsip hak minimum; satu admin aktif sebisa mungkin |
| Aplikasi | Sanitasi input, escape output, nonce untuk setiap aksi |
| Pembaruan | Inti, tema, dan plugin diperbarui mingguan |
| File | Edit file dari dashboard dimatikan (`DISALLOW_FILE_EDIT`) |
| Privasi | Matikan enumerasi author; jangan bocorkan nama pengguna |
| Rahasia | Kredensial di `wp-config.php` di luar repository |
| Pemantauan | Peringatan login gagal dan perubahan file |

## 8. Performa dan Cache

Target: LCP mobile di bawah 2,5 detik, CLS di bawah 0,1.

- Cache halaman penuh untuk pengunjung anonim.
- Cloudflare menyimpan aset statis dan gambar.
- Gambar WebP, `loading="lazy"`, dimensi eksplisit.
- Font dimuat dengan `font-display: swap`, maksimal 2 keluarga.
- Plugin dibatasi satu per fungsi; tidak memakai page builder.
- Slot iklan berukuran tetap agar halaman tidak bergeser.

## 9. SEO

- Permalink `/%postname%/`.
- Sitemap, kanonikal, dan meta Open Graph dari plugin SEO.
- Schema `NewsArticle` pada setiap artikel.
- Daftarkan situs di Google Search Console.

## 10. Lingkungan

| Lingkungan | Tujuan | Catatan |
|---|---|---|
| Lokal | Pengembangan bersama AI agent | LocalWP atau Docker, Git |
| Staging | Uji sebelum rilis | Salinan produksi, dikecualikan dari indeks mesin pencari |
| Produksi | Situs publik | Hanya menerima deploy dari kode yang sudah diuji |

**Alur deploy:** commit di Git, deploy ke staging, uji, lalu deploy ke produksi. Konten (database dan uploads) tidak masuk repository; hanya tema, plugin kustom, dan dokumen.

## 11. Backup dan Pemulihan

- Backup harian database dan uploads ke penyimpanan di luar server.
- Simpan minimal 14 hari terakhir.
- Uji pemulihan ke staging setiap bulan.
- Backup sebelum setiap pembaruan besar.

## 12. Pemantauan

- Uptime: layanan pemantau gratis (mis. UptimeRobot), target 99,5%.
- Statistik pembaca: Site Kit by Google.
- Kinerja: PageSpeed Insights dan Core Web Vitals di Search Console.
- Log error PHP dan Nginx diperiksa berkala.

## 13. Kapasitas dan Skala

Untuk target awal (10.000 kunjungan per bulan), VPS 2 GB RAM dengan cache sudah memadai. Bila trafik naik:

1. Aktifkan object cache (Redis).
2. Tingkatkan RAM atau CPU server.
3. Pindahkan gambar ke object storage (mis. Cloudflare R2).
4. Pisahkan database ke server tersendiri.

## 14. Keputusan Arsitektur

| Keputusan | Alasan | Konsekuensi |
|---|---|---|
| WordPress, bukan framework kustom | Fitur editorial siap pakai, cepat online | Perlu disiplin keamanan dan pembaruan |
| Monolit satu server | Sederhana dan murah | Titik kegagalan tunggal; ditutup dengan backup |
| Logika kustom di plugin | Tidak hilang saat ganti tema | Ada satu kode yang harus dirawat |
| Tanpa akun pembaca di MVP | Kurangi beban keamanan dan privasi | Komentar dan newsletter ditunda |
| Cloudflare di depan server | CDN dan perlindungan tanpa biaya besar | Ketergantungan pada satu layanan |

## 15. Di Luar Cakupan Saat Ini

Aplikasi mobile, akun pembaca, komentar, langganan berbayar, notifikasi push, multibahasa, dan kepatuhan hukum media (diurus pada tahap berikutnya).
