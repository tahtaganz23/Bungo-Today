# Laporan audit Sakral Media

## Ringkasan

Audit awal B1–B3 berdasarkan kode dan berkas repository. Terdapat 0 temuan Kritis, 0 Tinggi terkonfirmasi, 4 Sedang, dan 2 Rendah. Tingkat menunjukkan dampak yang diperkirakan dari kode. Semua temuan masih memerlukan uji WordPress langsung.

Sembilan file PHP lolos `php -l`. WordPress, konfigurasi server, dan URL lokal tidak tersedia di repository. Pengujian A1–A6 dan B4 belum dilakukan. PHPCS dan PHPStan belum terdeteksi. Tidak ada pemasangan alat atau akses jaringan selama audit.

## Temuan

| ID | Area | Langkah mengulang | Hasil nyata | Hasil diharapkan | Keparahan | Bukti | Status |
|---|---|---|---|---|---|---|---|
| T-001 | Jadwal editorial | Atur zona situs Asia/Jakarta, jadwalkan berita dari ruang redaksi | `strtotime` mengikuti zona PHP, sehingga waktu dapat bergeser | Jadwal mengikuti zona waktu situs | Sedang | `includes/editorial.php:131–136` | Terbuka, berdasarkan kode |
| T-002 | Pembatasan login | Ulangi percobaan salah dengan nama pengguna dan variasi identitas akun atau IP | Kunci dibentuk dari username dan IP, sehingga setiap kombinasi memiliki batas terpisah | Batas melindungi akun dari percobaan yang tersebar | Sedang | `includes/editorial.php:9–29` | Terbuka, berdasarkan kode |
| T-003 | Tayangan | Buka artikel melalui cache halaman atau beberapa permintaan bersamaan | Penghitungan PHP tidak berjalan pada cache hit dan pembaruan baca-tulis dapat kehilangan kenaikan | Statistik sesuai definisi tayangan saat cache aktif | Sedang | `sakralmedia.php:322–359` | Terbuka, berdasarkan kode |
| T-004 | Daftar redaksi | Siapkan lebih dari 20 berita untuk satu redaksi | Daftar dibatasi 20 tanpa navigasi halaman berikutnya | Semua berita yang diizinkan dapat diakses | Rendah | `includes/editorial.php:150,166` | Terbuka, berdasarkan kode |
| T-005 | Kategori beranda | Tambahkan kategori di luar tujuh slug bawaan | Blok hanya mengambil kategori dalam daftar tetap | Daftar kategori dapat disesuaikan bila cakupan redaksi berubah | Rendah | `sakralmedia.php:482–490` | Terbuka, berdasarkan kode |
| T-006 | Pesan penerbitan | Terbitkan lewat ruang redaksi dengan gambar yang metadata sumbernya kosong | Filter mengubah status menjadi draft, tetapi handler menganggap hasil ID sebagai sukses | Tampilkan alasan penolakan kepada editor | Sedang | `includes/media.php:168–171`, `includes/editorial.php:138–139` | Terbuka, berdasarkan kode |

## Pemeriksaan keamanan dan konfigurasi

- Tidak ditemukan penggunaan SQL langsung, `eval`, atau `base64_decode` dalam kode kustom yang diperiksa. Form editorial memakai nonce dan pemeriksaan kemampuan. Ini belum membuktikan seluruh jalur aman.
- Validasi media klasik memeriksa nonce dan izin pada `includes/media.php:158–166`. Jalur REST diperiksa pada `includes/media.php:184–205`. Perlu uji penerbitan dengan dan tanpa gambar, sumber, dan alt melalui editor klasik serta REST.
- Validasi tipe dan ukuran unggahan, eksekusi PHP di uploads, enumerasi pengguna, 2FA, HTTPS, header, dan izin berkas server belum teruji. Konfigurasi WordPress dan server tidak disertakan.
- Tidak ada manifest Composer atau npm yang tercatat di Git. Versi WordPress, tema induk, dan plugin pihak ketiga belum dapat dinilai. Pemeriksaan kerentanan dependensi memerlukan daftar versi dan akses jaringan.
- Tidak ditemukan berkas konfigurasi atau rahasia yang tercatat melalui daftar nama berkas Git. Pemeriksaan riwayat Git dan rahasia di luar repository belum dilakukan.

## Status fitur PRD

| Fitur | Status | Catatan |
|---|---|---|
| F01–F05 | Belum teruji | Template tersedia. Perlu uji browser dan data nyata. |
| F06 | Belum teruji | Isi dan tautan halaman bergantung pada konfigurasi WordPress. |
| F07 | Belum teruji | Slot iklan belum terlihat di kode kustom. |
| A01–A03 | Belum teruji | Kode editorial dan media tersedia. Perlu uji peran serta penerbitan. |
| A04 | Belum teruji | Bergantung pada pengelolaan pengguna WordPress. |
| A05–A06 | Belum teruji | Metabox tersedia. Perlu uji izin dan tampilan. |

## Urutan tindak lanjut

1. Siapkan WordPress lokal dan akun uji sementara, lalu uji izin serta validasi media.
2. Perbaiki pembatasan login dan zona waktu setelah reproduksi.
3. Uji statistik dengan cache aktif, lalu perbaiki sesuai kebutuhan.
4. Uji tampilan responsif, SEO, aksesibilitas, dan performa. Catat hasil pengukuran sebelum keputusan rilis.
