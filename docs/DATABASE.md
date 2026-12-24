# Database

Skema: folder `database/migrations`. ERD, kolom, dan enum: `PROMPT_BE_TK.md` bagian A4 dan A5. File ini hanya memuat relasi kunci dan aturannya.

## Relasi yang menentukan

- `users` punya paling banyak satu profil: `guru` atau `wali_murid`. Murid tidak punya akun.
- `murid_wali` (pivot): siapa boleh melihat anak siapa. Tepat satu `is_kontak_utama` per murid. `murid.tautan_wali_dikunci` menutup penautan mandiri oleh wali lain.
- `kelas_murid`: satu murid paling banyak satu kelas per tahun ajaran, dijaga service, bukan index. Arti statusnya di `docs/ARCHITECTURE.md`.
- `tagihan` unik per (`murid_id`, `jenis_tagihan_id`, `periode`). Tagihan sekali bayar berperiode null, jadi tidak dijaga index; `TagihanService` mengunci baris murid.
- `pembayaran` dijumlahkan untuk menghitung sisa; tidak ada kolom sisa.
- `orang_tua` milik murid atau pendaftaran, tidak pernah keduanya.

## Aturan migration

- Migration yang sudah dijalankan di production tidak diubah; buat migration baru.
- Production memakai MariaDB 11.8, test SQLite. Jalankan test ke MariaDB untuk setiap perubahan migration atau query, dan coba `migrate` lalu `migrate:rollback` dengan data.
- Nama tabel bahasa Indonesia ditulis eksplisit di `$table` model. Enum disimpan sebagai `string` dan di-cast di model.
- `users.email` berkolasi `utf8mb4_bin`; kolom teks lain `utf8mb4_unicode_ci`, yang menyamakan huruf beraksen dan huruf lebar. Nilai yang dipakai sebagai identitas (NIS, kode PPDB) harus dibatasi polanya sebelum dicari.
- Data yang punya file dihapus lewat Eloquent di service, bukan cascade, supaya filenya ikut terhapus.

## Seeder

`DatabaseSeeder` wajib di instalasi baru (Kepala Sekolah dari `.env`, elemen penilaian, pengaturan). `DemoSeeder` hanya untuk lokal; akun demonya di `dokumentasi.md`.
