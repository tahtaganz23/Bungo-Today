# AGENTS.md — Aturan Kerja Proyek Sakral Media

Acuan utama:
- [docs/PRD-website-berita-lokal.md](docs/PRD-website-berita-lokal.md)
- [docs/implementation-plan-SakralMedia.md](docs/implementation-plan-SakralMedia.md)

Stack: WordPress, child theme dari **GeneratePress**, dikembangkan bersama AI agent.

## Aturan Kerja Wajib
- **Jangan ubah file inti WordPress, tema induk (GeneratePress), atau plugin pihak ketiga.**
- **Pemisahan kode:**
  - Kode tampilan di child theme `wp-content/themes/sakral-media/`.
  - Logika bisnis/fitur kustom di plugin `wp-content/plugins/sakral-media-core/`.
- **Keamanan kode:** sanitasi semua input (`sanitize_*`), escape semua output (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_*`), dan gunakan `nonce` + pemeriksaan hak akses (`current_user_can`) untuk setiap aksi.
- **Alur pengerjaan:** satu fitur/tugas per sesi. Tulis rencana dulu, tunggu persetujuan pengguna sebelum mengubah file atau menjalankan perintah yang menginstal/menghapus sesuatu, baru kerjakan.
- **Kerahasiaan:** jangan pernah menyimpan password, API key, token, atau `wp-config.php` di repository.
- **Definisi selesai:** sebuah fitur/tugas dianggap selesai hanya jika sudah diuji sesuai kriteria uji dan sudah di-commit ke Git.
- **Komunikasi:** gunakan bahasa Indonesia sederhana; jika ada yang tidak jelas, tanyakan terlebih dahulu.
