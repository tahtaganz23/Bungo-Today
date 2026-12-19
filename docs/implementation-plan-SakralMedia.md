# Implementation Plan: Sakral Media

Acuan: PRD v1.1. Stack: WordPress, child theme dari GeneratePress, dikerjakan bersama AI agent.

## Aturan kerja untuk AI agent (salin ke `CLAUDE.md`)
- Jangan ubah file inti WordPress, tema induk, atau plugin pihak ketiga.
- Kode tampilan di child theme `sakral-media`; logika di plugin `sakral-media-core`.
- Sanitasi semua input, escape semua output, pakai nonce untuk aksi.
- Satu fitur per sesi. Tulis rencana dulu, tunggu persetujuan, baru kerjakan.
- Jangan simpan password atau kunci di repository.
- Fitur selesai jika kriteria uji lolos dan sudah di-commit.

## Struktur repository
```
sakral-media/
├── CLAUDE.md
├── docs/            (PRD, rencana ini, desain)
├── wp-content/
│   ├── themes/sakral-media/
│   └── plugins/sakral-media-core/
└── .gitignore
```

## Fase 0: Persiapan (1–2 hari)
- [ ] Pasang LocalWP atau Docker, Git, dan AI agent
- [ ] Instal WordPress lokal dan buat repository
- [ ] Masukkan PRD, desain, dan `CLAUDE.md`

**Uji:** situs lokal terbuka dan commit pertama berhasil.

## Fase 1: Fondasi (3–4 hari)
- [ ] Child theme dan plugin kosong, aktif tanpa error
- [ ] Permalink `/%postname%/`, zona waktu Asia/Jakarta, bahasa Indonesia
- [ ] Kategori sesuai PRD
- [ ] Role reporter, editor, admin, termasuk izin unggah gambar reporter (A02, A04)

**Uji:** reporter bisa mengirim draft dan mengunggah gambar, tetapi tidak bisa menerbitkan.

## Fase 2: Halaman publik (1–2 minggu)
- [ ] Header, menu, footer
- [ ] Beranda dan pilihan headline oleh editor (F01, A05)
- [x] Halaman artikel dan tombol bagikan (F02, F05)
- [ ] Kategori, tag, pencarian (F03, F04)
- [ ] Halaman statis (F06) - Tiga halaman publik selesai; Pedoman Media Siber dan Kebijakan Privasi menunggu tinjauan sebelum dipublikasikan.
- [ ] Slot iklan (F07)

**Uji:** setiap halaman rapi di lebar 360 px dan desktop, termasuk saat konten kosong atau judul panjang.

## Fase 3: Fitur admin (3–4 hari)
- [x] Jadwal terbit dan pratinjau (A01) - Editor/Admin dapat menjadwalkan dan mempratinjau; Reporter ditolak saat mencoba menjadwalkan/menerbitkan.
- [ ] Kompres gambar, wajib isi sumber foto (A03)
- [ ] Catatan ralat pada artikel (A06)

**Uji:** satu berita melewati alur draft, tinjauan, jadwal, terbit, lalu diralat.

## Fase 4: SEO, performa, keamanan (3–4 hari)
- [ ] Rank Math: sitemap, Open Graph, schema `NewsArticle`
- [ ] Plugin cache dan optimasi gambar
- [ ] Wordfence, 2FA, batas login
- [ ] Backup otomatis ke penyimpanan luar server
- [ ] Minta agent meninjau keamanan kode kustom

**Uji:** LCP mobile di bawah 2,5 detik (PageSpeed Insights, di staging) dan backup berhasil dipulihkan.

## Fase 5: Staging dan peluncuran (1 minggu)
- [ ] Beli domain dan hosting, buat staging
- [ ] Deploy, pasang SSL dan Cloudflare
- [ ] Uji semua peran pengguna
- [ ] Isi minimal 20 berita asli
- [ ] Hapus akun uji, aktifkan indeks mesin pencari, daftarkan ke Google Search Console

**Uji:** semua fitur berstatus Wajib di PRD lolos di server live.

## Template prompt per fitur
> Baca CLAUDE.md dan docs/. Kita akan mengerjakan [ID fitur]. Jelaskan file yang akan diubah dan cara mengujinya. Jangan menulis kode sebelum saya setuju.

## Setelah peluncuran
Perbarui WordPress dan plugin tiap minggu, uji pemulihan backup tiap bulan, lalu pertimbangkan komentar, notifikasi push, dan legalitas media.
