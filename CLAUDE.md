# CLAUDE.md

Aturan kerja untuk repo backend ini, berlaku di setiap sesi. REST API Laravel 13 (PHP 8.5) untuk TK Tarbiyatul Athfal 8; frontend-nya repo `TK_TA8_FE`.

1. `PROMPT_BE_TK.md` adalah acuan tunggal desain dan kontrak API; `dokumentasi.md` mencatat status, changelog, dan keputusan teknis. Keduanya besar, jadi baca bagian yang menyangkut tugasnya (daftar di bawah), bukan seluruh file. Baca utuh hanya kalau tugasnya mengubah desain lintas modul.
2. Kerjakan satu fase (Bagian D) atau satu tugas saja. Di akhirnya jalankan pengecekan yang diwajibkan, perbarui `dokumentasi.md`, laporkan hasilnya, lalu berhenti dan tunggu konfirmasi sebelum lanjut.
3. Patuhi Bagian C (anti AI-slop) di semua kode, test, teks, dokumentasi, dan pesan commit.
4. Laporan akhir fase (dan balasan ke pemilik repo) ditulis dalam Bahasa Indonesia.

## Yang dibaca

Cari judulnya dulu dengan `grep -n '^#' PROMPT_BE_TK.md dokumentasi.md`, lalu baca bagian itu sampai habis.

| Tugas | Baca |
|---|---|
| apa pun | `docs/ARCHITECTURE.md`, Bagian C, dan status serta "Keputusan menunggu review" di `dokumentasi.md` |
| endpoint atau bentuk respons | A7 modul itu, B3, `docs/API.md` |
| aturan bisnis | A2 dan A6 modul itu, B6 |
| tabel, relasi, migration | A4, A5, `docs/DATABASE.md` |
| login, izin, cakupan data | A2.1, A2.2, A2.13, B4, B7 |
| unggahan dan file | B5 |
| deploy | `docs/docker.md` |

## Batasan

- Tanya dulu: mengubah kontrak API, membuat atau mengubah migration, mengubah auth, policy, atau role, menambah paket.
- Jangan: commit atau push tanpa diminta, membaca `.env`, mengubah migration yang sudah dijalankan (buat migration baru), mengubah data production.
- Perubahan kontrak ditulis di A7 pada perubahan yang sama, lalu `storage/api-docs/api.json` diekspor ulang.

## Hemat pengujian

- `php artisan test --parallel` (SQLite), Pint, PHPStan, dan `composer check:slop` tetap dijalankan penuh. Pakai output ringkas (misalnya `--compact`) dan tampilkan hanya ringkasan dan error.
- Test ke MariaDB hanya kalau ada perubahan migration, query, atau seeder. GitHub Actions menjalankan keduanya di setiap PR.
- Uji manual lewat curl atau server hanya untuk endpoint yang baru atau berubah.
- Jangan membaca ulang file besar (`api.json`, `composer.lock`) kecuali perlu.
