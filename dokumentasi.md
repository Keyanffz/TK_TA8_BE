# Dokumentasi Backend TK Tarbiyatul Athfal 8

REST API untuk sistem informasi TK Tarbiyatul Athfal 8. Dipakai oleh frontend Next.js dan nanti aplikasi Flutter. Acuan desain dan kontrak API: `PROMPT_BE_TK.md` (Bagian A sama persis dengan `PROMPT_FE_TK.md` di repo FE).

## Status

| Fase | Status |
|---|---|
| 0. Analisis | Selesai, rencana disetujui |
| 1. Fondasi | Selesai |
| 2. Database | Selesai |
| 3. Auth & akun | Selesai |
| 4. Master akademik | Selesai, disetujui (dengan revisi) |
| 5. Keuangan | Selesai, disetujui (dengan revisi) |
| 6. Akademik & komunikasi | Selesai, disetujui (dengan revisi) |
| 7. PPDB, CMS, dashboard | Selesai, disetujui (dengan revisi) |
| 8. Hardening | Selesai, disetujui |
| Revisi audit dashboard FE Fase 3 (branch `be/revisi-audit`) | Selesai, disetujui |
| Login wali dengan NIS (branch `be/login-nis`) | Selesai, disetujui |
| Perbaikan dokumentasi `PUT /kegiatan/{id}` dan `PUT /murid/{id}` (branch `be/fix-kegiatan`) | Selesai, disetujui |
| Login staff dan wali murid terpisah (branch `be/login-terpisah`) | Selesai, disetujui |
| Tautan login per role di email dan kartu akun (branch `be/tautan-login-per-role`) | Selesai, disetujui |
| Area `/mudarris` untuk guru dan Kepala Sekolah (branch `be/rute-mudarris`) | Selesai, disetujui |
| Login Google staff, guru dikelola Kepala Sekolah tanpa pendaftaran mandiri (branch `be/login-google-staff`) | Selesai, disetujui |
| Absensi guru dan Kepala Sekolah berbasis lokasi dan foto (branch `be/absensi`) | Selesai, disetujui |
| Absensi harian dan absen masuk yang dicatat Kepala Sekolah (branch `be/absensi-harian`) | Selesai, disetujui |
| Absen pulang yang dicatat Kepala Sekolah (branch `be/absensi-pulang`) | Selesai, disetujui |
| Izin dan sakit, pulang lebih awal, notifikasi absensi, rekap 1–3 bulan (branch `be/absensi-lanjutan`) | Selesai, disetujui |
| Perapian Bagian C untuk revisi absensi (branch `be/rapikan-slop`) | Selesai, disetujui |
| Judul blok keputusan, flowchart A6 absensi, dan pesan absen pulang saat tidak hadir (branch `be/rapikan-dokumentasi`) | Selesai, disetujui |
| Pembersihan gambar pengaturan yang tidak dipakai (branch `be/bersihkan-gambar`) | Selesai, disetujui, di-merge (PR #14) |
| Hak akses guru per modul, status murid, alumni, dan import murid (branch `be/hak-akses-status-murid`) | Selesai, disetujui, di-merge (PR #15) |
| Lampiran pengumuman (branch `be/lampiran-pengumuman`) | Selesai, diuji (test di SQLite dan MariaDB 10.11.14, Pint, PHPStan, `check:slop`, ekspor `api.json`, uji manual lewat curl; lihat Changelog), disetujui, di-merge (PR #17) |
| PHP minimum 8.5 (branch `ccr-321f1c6b-kacabx`) | Selesai, diminta pemilik repo; test SQLite, Pint, PHPStan, dan `check:slop` di PHP 8.5.9; di-merge (PR #18) |
| Pesan unggahan yang ditolak PHP (branch `ccr-321f1c6b-kacabx`) | Selesai, diminta pemilik repo; test SQLite, Pint, PHPStan, `check:slop`, dan uji manual dengan `upload_max_filesize=2M`; di-merge (PR #19) |
| Revisi sekolah R1: NISN murid yang dihapus bisa dipakai lagi (branch `be/perbaikan-tambah-murid`) | Selesai, menunggu review; test SQLite, test murid di MariaDB 13.0.2, Pint, PHPStan, `check:slop` |
| Revisi sekolah R2: PPDB tanpa unggah berkas, rapor tertutup untuk wali murid, contoh "uang pendidikan" (branch `be/revisi-kecil`) | Selesai, menunggu review; test SQLite dan MariaDB 13.0.2, Pint, PHPStan, `check:slop`, uji curl endpoint yang berubah |
| Revisi sekolah R3: pembayaran tunai dengan cicilan, wali kelas ikut mencatat, pembatalan pembayaran (branch `be/pembayaran-tunai-cicilan`, di atas `be/revisi-kecil`) | Selesai, menunggu review; test SQLite dan MariaDB 13.0.2, Pint, PHPStan, `check:slop`, uji curl endpoint yang berubah |
| Revisi sekolah R4: ekspor rekap absensi .xlsx dan PDF, lampiran koreksi, akses absen susulan (branch `be/absensi-ekspor-susulan`, di atas `be/pembayaran-tunai-cicilan`) | Selesai, menunggu review; test SQLite dan MariaDB 13.0.2, Pint, PHPStan, `check:slop`, uji curl endpoint yang baru dan berubah |
| Revisi sekolah R5: absensi murid per kelas oleh guru kelas (branch `be/absensi-murid`, di atas `be/absensi-ekspor-susulan`) | Selesai, menunggu review; test SQLite dan MariaDB 13.0.2, Pint, PHPStan, `check:slop`, uji curl endpoint baru |
| Revisi sekolah R6: ekspor rapor satu kelas (branch `be/ekspor-rapor-kelas`, di atas `be/absensi-murid`) | Selesai, menunggu review; test SQLite, test rapor dan absensi murid di MariaDB 13.0.2, Pint, PHPStan, `check:slop`, uji curl endpoint baru. Template kertas rapor menunggu contoh dari sekolah |
| Revisi sekolah R7: Docker (branch `be/docker`, di atas `be/ekspor-rapor-kelas`) | Selesai, menunggu review; build image dan `docker compose up` diuji di laptop. Pindah ke VPS belum, uji dulu di VM `debian-lab` (`docs/docker.md`) |
| Keputusan pemilik repo atas pertanyaan R3–R6 (branch `be/keputusan-revisi`, di atas `be/docker`) | Selesai, menunggu review; test SQLite dan MariaDB uji, migration diuji di database uji |
| Jam absensi per hari dan jam masuk/pulang di ekspor rekap (branch `be/jam-absensi`) | Selesai, di-merge (PR #29); test SQLite dan MariaDB 10.11.14, Pint, PHPStan, `check:slop`, ekspor `api.json`, unduhan lewat proxy FE; lihat Changelog |
| Jam absensi per rentang tanggal, misalnya Ramadan (branch `be/jam-tanggal`) | Selesai, di-merge (PR #31); test SQLite dan MariaDB 10.11.14, Pint, PHPStan, `check:slop`; lihat Changelog |
| Audit dan perbaikan AI-slop (branch `be/anti-slop`; FE `fe/anti-slop`) | Selesai, di-merge (PR #30); test SQLite dan MariaDB 10.11.14, Pint, PHPStan, `check:slop`, `DemoSeeder` di MariaDB |
| Teks izin Keuangan dari uji browser 14 November (branch `be/perbaikan-uji-browser`; FE `fe/perbaikan-uji-browser`) | Selesai, di-merge (PR #32; FE #38); test SQLite (1228 lolos), Pint, PHPStan, `check:slop`, dialog Atur Izin dicek di browser |
| Nama peserta di log absensi dan teks onboarding A6 dari uji browser 14 November (branch `be/temuan-kecil-uji`; FE `fe/temuan-kecil-uji`) | Selesai, di-merge (PR #33; FE #39); test SQLite (1228 lolos), Pint, PHPStan, `check:slop`, log aktivitas dicek di browser |
| NIS murid diisi Kepala Sekolah, akun wali dibuat saat NIS diisi (branch `be/nis-manual`) | Selesai bersama FE `fe/nis-manual`, menunggu review. Test SQLite dan MariaDB uji (1248 lolos), Pint, PHPStan, `check:slop`, migrate/rollback di database uji, ekspor `api.json`; lihat Changelog |
| Formulir data murid sesuai formulir resmi sekolah, berkas fisik, pendaftar mengundurkan diri, wali melengkapi data (branch `be/formulir-murid`) | Fase 2 BE selesai, menunggu review; FE belum dikerjakan. Test SQLite dan MariaDB uji (1305 lolos), Pint, PHPStan, `check:slop`, migrate/rollback dan pemindahan data PPDB lama di database uji, uji curl endpoint baru; lihat Changelog |
| Perbaikan hasil audit keamanan (branch `be/perbaikan-audit-keamanan`) | Selesai, test SQLite dan MariaDB uji (1321 lolos), Pint, PHPStan, `check:slop`, ekspor `api.json`; menunggu review |
| Import murid menerima Excel rekapan guru (branch `be/import-excel-guru`; FE `fe/import-excel-guru`) | Selesai, test SQLite (1328 lolos), Pint, PHPStan, `check:slop`, ekspor `api.json`, uji curl dengan file buatan; menunggu review. Alias pekerjaan dan keputusan di bagian "Keputusan menunggu review" menunggu konfirmasi pemilik repo |
| Caddyfile sendiri untuk image Docker, hanya `index.php` yang dijalankan (branch `be/docker-caddyfile`) | Selesai, menunggu review; test SQLite (1328 lolos), Pint, PHPStan, `check:slop`, build image dan uji curl ke container; lihat Changelog |
| Perbaikan hasil audit 24 Desember 2026 (branch `be/perbaikan-audit-desember`) | Selesai, menunggu review; test SQLite dan MariaDB 11.8, Pint, PHPStan, `check:slop`, `composer audit`, migrate/rollback dengan data uji, uji HTTP dan Caddyfile di container; lihat Changelog |
| Sisa temuan audit Desember: kode acak di kartu akun, laporan gagal import .xlsx, cakupan guru, dan temuan ringan (branch `be/temuan-sisa-desember`; FE `fe/temuan-sisa-desember`) | Selesai, menunggu review; lihat Changelog |
| Token aplikasi mobile bertahan 30 hari tanpa dipakai (branch `be/token-mobile-30-hari`) | Selesai, disetujui pemilik repo; di-merge (PR #44) |
| Push ke aplikasi mobile lewat FCM (branch `be/push-fcm`) | Selesai, menunggu review; test SQLite, Pint, PHPStan, `check:slop`; pengiriman ke Firebase sungguhan belum diuji |
| Push untuk guru dan Kepala Sekolah, `PUT /perangkat` (`main`, belum commit) | Selesai, menunggu review; test SQLite, Pint, PHPStan, `check:slop`, ekspor `api.json`, pendaftaran HP dari aplikasi di emulator; pengiriman ke Firebase sungguhan belum diuji |
| Bahasa formal di semua pesan API, notifikasi, kartu akun, dan petunjuk Excel (branch `be/bahasa-formal`) | Selesai, menunggu review; hanya kalimatnya yang berubah, tanpa perubahan kode, kontrak, atau migration; test SQLite, Pint, PHPStan, `check:slop` |

Endpoint yang sudah ada (prefix `/api/v1`):

| Kelompok | Endpoint |
|---|---|
| Umum | `GET /health`, `GET /media/{token}` (signed URL file private) |
| Auth publik | `POST /auth/staff/google` (guru, Kepala Sekolah), `POST /auth/staff/login`, `POST /auth/forgot-password`, `POST /auth/reset-password` (Kepala Sekolah), `POST /auth/wali/login` |
| Auth (login) | `GET /auth/me`, `POST /auth/logout` (semua), `PUT /auth/password` (Kepala Sekolah, wali murid; tetap terbuka saat wajib ganti password), `PUT /auth/profil` (semua), `PUT /perangkat` (semua; daftarkan HP untuk push) |
| Guru (SA) | `GET/POST /guru`, `GET/PUT /guru/{id}`, `PATCH /guru/{id}/status` (tanpa hapus), `POST /guru/{id}/reset-google` |
| Hak akses guru (SA) | `GET /izin`, `PUT /guru/{id}/izin`, `POST /guru/{id}/izin/preset`; izin guru juga ada di `GET /guru` |
| Wali murid (SA) | `GET /wali-murid`, `GET /wali-murid/{id}`, `PUT /wali-murid/{id}`, `PATCH /wali-murid/{id}/status`, `POST /wali-murid/{id}/reset-password` |
| Wali (W) | `PUT /wali/profil`, `PUT /wali/perangkat` (sama dengan `PUT /perangkat`, dipakai aplikasi 1.0.2), `POST /wali/tambah-anak`, `GET /wali/anak`, `PATCH /wali/anak/{id}` (lengkapi isian formulir yang masih kosong) |
| Tahun ajaran | `GET /tahun-ajaran` (SA, G), `POST /tahun-ajaran`, `PUT/DELETE /tahun-ajaran/{id}`, `POST /tahun-ajaran/{id}/aktifkan` (SA) |
| Kelas | `GET /kelas`, `GET /kelas/{id}` (SA, G terbatas), `POST /kelas`, `PUT/DELETE /kelas/{id}`, `POST /kelas/{id}/murid`, `DELETE /kelas/{id}/murid/{murid_id}`, `POST /kelas/kenaikan` (SA) |
| Murid | `GET /murid`, `GET /murid/{id}` (SA dan izin lihat data murid semua, G terbatas, W anak sendiri; filter `tahun_lulus` untuk alumni, `menunggu_nis` untuk murid tanpa NIS, `data_lengkap` untuk formulir yang belum lengkap), `GET /murid/tahun-lulus` (izin lihat data murid), `POST /murid`, `PUT/DELETE /murid/{id}`, `PATCH /murid/{id}/berkas`, `GET /murid/{id}/kartu-akun`, `PATCH /murid/{id}/status`, `POST /murid/status-massal`, `GET /murid/import/template`, `POST /murid/import/pratinjau`, `POST /murid/import` (izin kelola data murid), `PATCH /murid/{id}/wali/{wali_murid_id}`, `DELETE /murid/{id}/wali/{wali_murid_id}` (SA) |
| NIS murid (SA) | `PATCH /murid/{id}/nis`, `GET /murid/nis/template`, `POST /murid/nis/import/pratinjau`, `POST /murid/nis/import`, `POST /murid/nis/batch/pratinjau`, `POST /murid/nis/batch` |
| Jenis tagihan | `GET /jenis-tagihan` (izin lihat keuangan), `POST /jenis-tagihan`, `PUT/DELETE /jenis-tagihan/{id}` (SA) |
| Keringanan | `GET /keringanan` (izin lihat keuangan), `POST /keringanan`, `PUT/DELETE /keringanan/{id}` (K) |
| Tagihan | `GET /tagihan`, `GET /tagihan/{id}` (izin lihat keuangan semua, G murid kelasnya, W anak sendiri), `POST /tagihan`, `PUT /tagihan/{id}` (K), `POST /tagihan/generate`, `PATCH /tagihan/{id}/batalkan`, `POST /tagihan/{id}/aktifkan` (SA) |
| Pembayaran | `POST /tagihan/{id}/pembayaran` (K atau wali kelas murid itu; tunai, boleh dicicil), `GET /pembayaran` (izin lihat keuangan, W sendiri), `GET /pembayaran/{id}` dan `GET /pembayaran/{id}/kwitansi` (izin lihat keuangan, G kelasnya, W sendiri), `GET /pembayaran/{id}/bukti` (riwayat transfer lama), `POST /pembayaran/{id}/batalkan` (SA) |
| Laporan (izin lihat keuangan) | `GET /laporan/keuangan`, `GET /laporan/keuangan/export`, `GET /laporan/tunggakan` |
| Kegiatan kelas | `GET /kegiatan`, `GET /kegiatan/{id}` (SA, G kelas diampu, W kelas anak), `POST /kegiatan`, `PUT/DELETE /kegiatan/{id}`, `POST /kegiatan/{id}/foto`, `PUT/DELETE /kegiatan-foto/{id}` (G pembuat, SA) |
| Elemen penilaian | `GET /elemen-penilaian` (SA, G), `POST /elemen-penilaian`, `PUT/DELETE /elemen-penilaian/{id}` (SA) |
| Rapor | `GET /rapor`, `GET /rapor/{id}`, `GET /rapor/{id}/pdf` (SA, G kelas diampu; wali murid 403), `GET /kelas/{id}/rapor/pdf?semester=` (rapor terbit satu kelas dalam satu PDF; SA, wali kelas dan guru pendamping kelas itu), `POST /rapor` (G, SA; hanya kelas yang diampu), `PUT /rapor/{id}` (guru pembuat saat draft/revisi, SA saat diajukan), `POST /rapor/{id}/detail/{detail_id}/foto`, `POST /rapor/{id}/ajukan` (guru pembuat), `POST /rapor/{id}/terbitkan`, `POST /rapor/{id}/revisi`, `POST /rapor/{id}/tarik` (SA) |
| Pengumuman | `GET /pengumuman`, `GET /pengumuman/{id}` (feed per role; izin lihat pengumuman semua), `POST /pengumuman` (SA, G; target bebas untuk izin kelola pengumuman), `PUT/DELETE /pengumuman/{id}` (penulis, SA, izin kelola pengumuman); lampiran opsional lewat multipart (`lampiran`, dan `hapus_lampiran` di `PUT`) |
| Agenda | `GET /agenda?bulan=` (semua), `POST /agenda`, `PUT/DELETE /agenda/{id}` (SA) |
| Notifikasi | `GET /notifikasi`, `GET /notifikasi/belum-dibaca`, `POST /notifikasi/{id}/baca`, `POST /notifikasi/baca-semua` (semua) |
| Publik (tanpa login) | `GET /public/profil`, `GET /public/pengumuman`, `GET /public/pengumuman/{slug}`, `GET /public/pengumuman/{slug}/lampiran`, `GET /public/agenda`, `GET /public/galeri`, `GET /public/galeri/{slug}`, `GET /public/guru`, `GET /public/ppdb`, `POST /public/pendaftaran`, `GET /public/pendaftaran/status` |
| Dashboard | `GET /dashboard` (payload per role, W boleh `?murid_id=`) |
| PPDB | `GET /pendaftaran`, `GET /pendaftaran/{id}` (SA semua, W miliknya), `POST /pendaftaran` (W, kakak/adik, JSON tanpa unggahan), `POST /pendaftaran/{id}/verifikasi`, `POST /pendaftaran/{id}/terima`, `POST /pendaftaran/{id}/tolak`, `PATCH /pendaftaran/{id}/berkas`, `POST /pendaftaran/{id}/mengundurkan-diri`, `POST /pendaftaran/{id}/batalkan-mundur` (SA) |
| Absensi | `GET /absensi/hari-ini`, `POST /absensi` (multipart, 10/menit per user; juga izin, sakit, dan pulang lebih awal), `GET /absensi` (riwayat 1–3 bulan; G miliknya, SA boleh `user_id`), `GET /absensi/{id}/foto` (pemilik, SA) untuk SA dan G; `PATCH /absensi/{id}/koreksi`, `POST /absensi/koreksi` (absen masuk atau pulang untuk tanggal tanpa baris jenis itu; multipart dengan `lampiran` opsional; izin kelola laporan absensi, tidak untuk absensi sendiri), `GET /absensi/harian`, `GET /absensi/rekap`, `GET /absensi/rekap/export` (1–3 bulan, `format=xlsx|pdf`, berisi jumlah per peserta dan jam masuk/pulang per hari; izin lihat laporan absensi), `POST /absensi/susulan`, `DELETE /absensi/susulan/{id}` (SA), `POST /absensi/susulan/{id}/absen` (pemilik akses) |
| Absensi murid | `GET/PUT /kelas/{id}/absensi-murid`, `GET /kelas/{id}/absensi-murid/rekap`, `GET /kelas/{id}/absensi-murid/rekap/export`, `GET /kelas/{id}/hari-sekolah` (SA, wali kelas dan guru pendamping kelas itu di TA aktif); `PUT /kelas/{id}/hari-sekolah`, `POST /kelas/{id}/libur`, `DELETE /kelas/{id}/libur/{libur_id}` (SA dan wali kelas) |
| Pengaturan | `GET /pengaturan?grup=` (SA; grup `profil`/`landing`/`beranda` izin lihat konten website, grup `keuangan` izin lihat keuangan), `PUT /pengaturan` (SA; izin kelola konten website hanya grup `profil`/`landing`/`beranda`), `POST /pengaturan/upload` (izin kelola konten website). Grup `absensi` berisi aturan absensi |
| Galeri (izin konten website: lihat untuk GET, kelola untuk lainnya) | `GET/POST /galeri-album`, `GET/PUT/DELETE /galeri-album/{id}`, `POST /galeri-album/{id}/foto`, `PUT/DELETE /galeri-foto/{id}` |
| Log aktivitas (SA) | `GET /log-aktivitas` |

K = petugas keuangan (Kepala Sekolah atau guru dengan izin `keuangan` `kelola`). Route modul dijaga middleware `izin:modul,level` (A2.13); izin dibaca dari database di setiap request, jadi izin yang dicabut langsung berlaku. Kunci izin, preset, dan peta route lengkap ada di `docs/kontrak-api-fitur-baru.md`.

Semua endpoint kecuali `GET /health` dan `GET /media/{token}` dibatasi 120 request per menit (per user kalau sudah login, per IP kalau belum). Akun wali yang masih memakai password awal (`wajib_ganti_password`) hanya bisa memakai `GET /auth/me`, `PUT /auth/password`, dan `POST /auth/logout`; endpoint login lain membalas 403 `PASSWORD_WAJIB_DIGANTI`.

Command (bisa dijalankan manual, semua punya `--dry-run`): `tagihan:generate [--periode=YYYY-MM]` (tanggal 1 pukul 00:10), `tagihan:tandai-terlambat` (harian 00:30), `tagihan:pengingat` (harian 07:00), `absensi:tandai-tidak-hadir` (tiap 10 menit; hari ini setelah jam masuk hari itu tutup, ditambah susulan hari kerja 7 hari ke belakang dengan jam tutup tanggal masing-masing), `absensi:hapus-foto-lama` (harian 01:00), `pengaturan:bersihkan-gambar` (harian 02:00; gambar `pengaturan/` yang tidak dipakai dan lebih dari sehari). Jam dalam WIB. `kode-tautan:bersihkan` dihapus bersama fitur kode tautan.

## Keputusan menunggu review

Keputusan yang diambil saat pengerjaan dan belum disetujui pemilik repo. Mohon ditinjau; yang tidak disetujui akan diubah.

### Push untuk guru dan Kepala Sekolah (`main`, belum commit)

Endpoint `PUT /perangkat` disetujui pemilik repo 28 Desember 2026; yang berikut kupilih sendiri.

1. **Yang tidak dikirim sebagai push**: `absensi_tercatat`, karena penerimanya baru saja absen dari HP yang sama, dan `rapor_diajukan`, karena dikirim satu per anak dan satu kelas bisa membunyikan HP Kepala Sekolah puluhan kali. Keduanya tetap ada di daftar notifikasi, dan jumlah rapor yang menunggu tetap tampil di dashboard.
2. **Yang halamannya belum ada di aplikasi** (rapor perlu revisi, pendaftar PPDB, wali tertaut, tagihan belum dibuat) tetap dikirim. Ketukannya membuka daftar notifikasi, dan pesan lengkapnya terbaca di sana.

### Sisa temuan audit Desember (branch `be/temuan-sisa-desember`)

Kode acak di kartu akun diminta pemilik repo; rinciannya kupilih sendiri.

1. **Password awal wali**: kode 8 karakter yang dihitung dari id murid dan `APP_KEY`, tidak disimpan di database. Kodenya tetap, jadi kartu yang disimpan wali berlaku lagi setelah Kepala Sekolah mereset password. Kerugiannya: kartu yang hilang juga berlaku lagi sampai wali mengganti password-nya, dan mengganti `APP_KEY` mengubah semua kode. Alternatif yang tidak dipilih: kode baru setiap reset, disimpan terenkripsi di kolom baru.
2. **Akun lama**: migration `ganti_password_awal_wali_ke_kode_kartu` mengganti password semua akun wali yang belum mengganti password awalnya. Kartu yang sudah dibagikan ke wali itu harus dicetak ulang.
3. **Login Google pertama** hanya untuk Gmail dan Google Workspace. Domain sekolah tidak diperiksa karena guru memakai Gmail pribadi. Akun yang sudah pernah masuk dengan Google tidak terpengaruh sampai tautannya direset.
4. **Murid yang keluar, pindah, atau lulus** langsung hilang dari semua yang dilihat guru kelasnya (data murid, detail kelas, tagihan). Tunggakannya diurus petugas keuangan. Rapornya tetap terlihat.
5. **Pengumuman dan konten website** tidak lagi menerima gambar, h1, h4 sampai h6, dan warna teks. Editor FE memang tidak punya tombolnya; tautan tetap boleh. Isi lama baru dibersihkan saat disimpan lagi.

### Perbaikan hasil audit 24 Desember 2026 (branch `be/perbaikan-audit-desember`)

Aturan yang berubah atau angka yang kupilih sendiri; yang lain mengikuti saran laporan audit.

1. **Tautan wali**: setelah akun wali seorang anak pernah dipakai, atau Kepala Sekolah pernah menautkan atau melepas walinya, wali lain tidak bisa menambahkan anak itu sendiri (`murid.tautan_wali_dikunci`). Berlaku juga kalau akun lamanya nonaktif atau direset; sebelumnya kedua keadaan itu membuka jalan lagi. Jalan satu-satunya `POST /murid/{id}/wali`, dan **tombolnya belum ada di FE** (T6 di audit FE).
2. **Batas PPDB**: satu akun wali paling banyak 3 pendaftaran berjalan atau diterima per tahun ajaran, dan 3 per jam. Formulir yang isiannya salah tidak lagi menghabiskan jatah 3 per jam.
3. **NIK tercatat di PPDB**: satu pesan untuk murid dan pendaftar lain, tanpa menyebut sebabnya. Kepala Sekolah tetap mendapat pesan rinci.
4. **Batas gagal**: login staff 20/jam per email, password lama 10/jam dan 30/hari, NIK anak 10/hari, cek status PPDB 20/hari per kode, email reset 3/jam. IP yang pernah berhasil masuk punya hitungan sendiri selama 30 hari, jadi pemilik akun tidak ikut terkunci saat akunnya ditebak orang lain. Wali yang IP-nya sering berganti (paket data) tetap bisa tertahan sampai satu jam.
5. **Wali yang anaknya lulus atau keluar** tidak lagi melihat pengumuman dan kegiatan kelas itu, termasuk yang lama. Anak yang naik atau tinggal kelas tidak terpengaruh.
6. **Tanggal bayar** paling awal setahun sebelum tahun ajaran tagihannya mulai, supaya pembayaran di muka tetap bisa dicatat.
7. **Hapus murid** juga ditolak kalau muridnya sudah punya absensi, sama dengan aturan pendaftar yang mundur.
8. **Batas jumlah isian**: absensi 50, penempatan 50, kelas sasaran pengumuman 50, murid 500, elemen rapor 50. Gambar paling besar 24 megapiksel. File import paling banyak 1000 baris termasuk baris kosong dan 10 MB isi XML.
9. **Absensi murid pindahan**: absensi yang dicatat kelas lama di suatu tanggal tidak ditimpa dan tidak tampil di kelas baru pada tanggal itu.
10. **Naik kelas** (disetujui pemilik repo): murid yang sudah diproses naik atau tinggal kelas tetap ditagih, diabsen, dinilai, dan dihitung di kelas lamanya sampai tahun ajaran berikutnya diaktifkan (`KelasMurid::berjalan()`). Meluluskan satu kelas sekaligus tidak menyentuh mereka. Murid yang keluar sesudah itu tidak dihitung di kelas mana pun, dan keluarganya tidak melihat kabar kelas berikutnya.
11. **Koreksi absen masuk** (disetujui): menjadi izin, sakit, atau tidak hadir menghapus absen pulang di tanggal itu beserta fotonya, dicatat di log `absensi` event `pulang_dihapus`.
12. **Tagihan bulan ini belum dibuat** (disetujui): `tagihan:periksa-bulan-ini` harian 06:30 memberi tahu Kepala Sekolah sekali per bulan kalau jadwal tanggal 1 terlewat atau belum ada jenis tagihan. Tagihannya tidak dibuat otomatis. Keringanan baru tetap tidak mengubah tagihan lama.
13. **Paket**: 88 paket diperbarui (Laravel 13.49, Symfony 8.2, Guzzle 8.8); `composer audit` dari 85 advisori menjadi 0.

Tidak dikerjakan, menunggu keputusan pemilik repo:

- Kuota foto per album galeri (S/R audit, keputusan sekolah), host dari `X-Forwarded-Host` (S18, menunggu cek Nginx; langkahnya ada di `docs/docker.md`), dan keaslian lokasi absensi (S17, hanya ditegaskan di dokumentasi).

## Keputusan yang sudah diterapkan

Detail yang diputuskan saat pengerjaan fitur dan fase yang sudah di-merge ke `main`. Semuanya dianggap disetujui pemilik repo karena sudah dipakai; kontrak yang menyertainya ada di Bagian A dan B. Keputusan yang kemudian diubah oleh branch berikutnya diberi tanda "Diubah di …"; penomoran di setiap blok tetap, karena dirujuk dari blok lain.

### Caddyfile sendiri untuk image Docker (branch `be/docker-caddyfile`)

1. `docker/Caddyfile` menggantikan Caddyfile bawaan FrankenPHP. `php_server` bawaan menjalankan file `*.php` apa pun di `public/`, termasuk lewat symlink `public/storage`; sekarang semua request yang bukan file statis di-rewrite ke `index.php`, dan file `*.php` lain diteruskan ke Laravel (404), tidak dijalankan.
2. Daftar direktori dimatikan: path yang berakhir `/` selalu ke Laravel.

### Import murid menerima Excel rekapan guru (branch `be/import-excel-guru`)

Guru tidak bisa memasukkan murid lama karena rekapan mereka hanya 12 kolom dengan judul yang beda dari template. Keputusan pemilik repo: PPDB online tetap wajib lengkap; murid lama diimpor dari Excel guru apa adanya dan dilengkapi wali lewat dashboard (A2.16), dipantau lewat badge dan filter "Data belum lengkap". Wali bisa mengisi semua isian yang masih kosong lewat `PATCH /wali/anak/{id}` (dicek di kode dan dengan test); satu-satunya yang tidak bisa diisi wali adalah data diri lama (nama, nama panggilan, jenis kelamin, tempat dan tanggal lahir, agama, alamat, tanggal masuk), dan semuanya selalu terisi di murid hasil import.

- Tanpa endpoint baru. `POST /murid/import/pratinjau` dan `POST /murid/import` menerima field opsional `agama` (enum `Agama`) dan `tanggal_masuk` (`Y-m-d`, tidak setelah hari ini).
- Judul dicari di 10 baris pertama (baris pertama berisi `nama_lengkap` dan minimal tiga kolom dikenal, termasuk `nama_lengkap`; kalau tidak ada, baris pertama supaya pesan kolom wajib yang hilang tetap menyebut kolomnya). Judul kosong memakai sub-judul di bawahnya. Alias di `KolomImportMurid::ALIAS_JUDUL`; `pekerjaan` dan `perkerjaan` mengikuti kolom ayah, ibu, atau wali terakhir di kirinya. Baris yang isinya hanya judul dikenal, label tahun ajaran (`\d{4}/\d{4}`), dan baris tanpa data dilewati. `nomor` adalah nomor baris sebenarnya di spreadsheet.
- Kolom yang harus ada di file turun dari delapan menjadi lima (`KolomImportMurid::WAJIB`: `nama_lengkap`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `alamat`). `KolomImportMurid::BAWAAN` memuat tiga kolom wajib terisi yang boleh kosong (`nama_panggilan`, `agama`, `tanggal_masuk`); `SimpanMuridRequest::aturanDataDiri()` tetap mewajibkan delapan field, jadi `POST /murid` dan jalur lain tidak berubah. Template hanya menandai lima kolom itu dengan `*`.
- Default diterapkan sebelum validasi di `ImportMuridService::denganBawaan()` dan terlihat di `data` respons: `nama_panggilan` kosong = kata pertama `nama_lengkap`; `agama` dan `tanggal_masuk` kosong = field request. Tanpa field itu baris invalid dengan pesan yang menyebut kolom dan pilihannya; tidak ada tebakan diam-diam. Nilai di baris menang.
- Tanggal teks Indonesia `j F Y` (`4 Desember 2021`, tanpa beda huruf besar) diterima, selain format yang sudah ada. Tanggal yang tidak ada di kalender (`31 Februari 2021`) tetap ditolak.
- Perilaku template lama yang berubah: pekerjaan ayah, ibu, dan wali di luar daftar tidak lagi ditolak. Urutan: label atau kode `Pekerjaan`, lalu alias (`swasta` jadi `karyawan_swasta`, `wirausaha` jadi `wiraswasta`, `ibu rumah tangga` jadi `mengurus_rumah_tangga`, `pns` jadi `pns_tni_polri`), sisanya yang tidak kosong jadi `lainnya` dengan teks aslinya di `*_pekerjaan_lainnya`. Kalau kolom `*_pekerjaan_lainnya` di baris sudah terisi, isinya menang. Teks lebih dari 100 karakter membuat baris invalid (aturan `max:100` yang sama dengan formulir), bukan dipotong. "Karyawan Swasta" tidak perlu alias karena cocok dengan label enum.
- Murid tanpa kontak utama mendapat akun "Wali <nama panggilan>" tanpa nomor HP saat NIS diisi; sudah berlaku, hanya ditambah test, tidak diubah.
- Yang tidak dikerjakan: kolom Induk sebagai NIS (ada impor NIS terpisah), pemecahan RT/RW dari alamat, kabupaten/kota dan provinsi.
- Batas yang perlu diketahui: hanya sheet pertama di workbook yang dibaca (sheet lain harus dipindah ke depan atau disimpan terpisah); baris tanpa alamat tetap ditolak ("Alamat wajib diisi.") karena alamat bagian dari data diri lama dan wali tidak bisa mengisinya; murid yang muncul di dua blok tahun ajaran ditolak di kemunculan kedua ("Nama lengkap dan tanggal lahir sama dengan baris N.") kecuali ada NISN berbeda.
- `PROMPT_FE_TK.md` dan `PROMPT_BE_TK.md`: Bagian A disamakan lagi dengan versi BE. Sebelum ini Bagian A di FE tertinggal dari perubahan audit keamanan (A2.2, `PUT /guru/{id}`, `POST /murid/{id}/wali`, `POST /wali/tambah-anak`, `PUT /pengaturan`), jadi ikut terbawa.

### Perbaikan hasil audit keamanan (branch `be/perbaikan-audit-keamanan`)

Audit keamanan 29–30 November (skill security-audit, test di sandbox dengan data dummy) menemukan enam masalah yang bisa dibuktikan. Keputusan pemilik repo: batas gagal login per akun (password awal tetap tanggal lahir anak), tambah anak ditolak kalau anak sudah punya akun wali aktif, dan endpoint baru agar Kepala Sekolah bisa menautkan wali kedua.

1. **Login wali**: selain 5/menit per NIS+IP dan 20/menit per IP, login gagal (422) dihitung per NIS tanpa IP: maks 10 per jam dan 30 per hari. Sebelumnya password awal (tanggal lahir, beberapa ratus kemungkinan) bisa ditebak dalam 1–4 jam dari satu IP, lalu password diganti dan wali asli terkunci. Login yang berhasil tidak dihitung. Efek samping: saat satu NIS sedang ditebak, wali aslinya juga tertahan sampai batas jam atau hari lewat.
2. **Tambah anak**: ditolak (422 `BUSINESS_RULE`) kalau anak itu sudah punya akun wali aktif yang password awalnya sudah diganti; NIS dan tanggal lahir bukan rahasia, jadi sebelumnya wali lain bisa menautkan anak keluarga lain dan membuka NIK, alamat, data kesehatan, dan kontak orang tuanya. Akun otomatis yang belum dipakai tetap dinonaktifkan seperti sebelumnya. Tambahan batas: 10 percobaan gagal per hari per NIS dari akun mana pun.
3. **`POST /murid/{id}/wali`** (SA, baru) `{ wali_murid_id, hubungan }`: menautkan akun wali yang sudah ada sebagai wali kedua (ayah dan ibu dengan akun masing-masing). Jadi kontak utama kalau murid belum punya wali. Sudah tertaut → 422 `BUSINESS_RULE`. Dicatat di log aktivitas `wali` event `tertaut`. Tombol di FE belum dibuat.
4. **Ekspor Excel**: semua ekspor memakai value binder `App\Support\SelTeks` (`config/excel.php`), yang menyimpan teks berawalan `=` sebagai teks. Sebelumnya nama anak dari PPDB publik seperti `=HYPERLINK(...)` menjadi rumus di template NIS yang diunduh Kepala Sekolah, tepat di sebelah kolom tanggal lahir.
5. **`PUT /pengaturan`**: respons untuk guru hanya berisi grup yang ia kirim; Kepala Sekolah tetap menerima semua grup. Sebelumnya guru dengan izin konten website menerima pengaturan absensi dan PPDB yang ditolak di `GET`.
6. **Path gambar pengaturan** harus berbentuk `pengaturan/<nama>.jpg` (huruf, angka, `_`, `-`). Sebelumnya `pengaturan/../guru/x.jpg` lolos karena Flysystem menormalkan `..`, dan saat gambar diganti file lama (foto guru, avatar) ikut terhapus.
7. **Ganti email guru** mencabut semua token, sama seperti reset tautan Google.

Belum dikerjakan dan perlu dicek di server: nginx (penerusan `X-Forwarded-For` ke limiter), versi GD di image produksi (decode gambar tanpa batas piksel), header keamanan. Laporan lengkap ada di luar repo (`~/security-audit-skill/TK_TA8/run-1/`).

### Formulir data murid (branch `be/formulir-murid`)

Keputusan pemilik repo dari analisis Fase 1 (17 November): tabel `orang_tua` terpisah untuk murid dan pendaftaran; kolom `alamat` lama menjadi "jalan, RT/RW"; `catatan_khusus` tetap terpisah dari `ciri_khusus` dan `riwayat_penyakit`; pilihan pekerjaan dan penghasilan mengikuti Dapodik yang disederhanakan (ditambah "Mengurus rumah tangga"); staf boleh menyimpan formulir yang belum lengkap, PPDB online wajib lengkap; kontak utama harus masih hidup dan punya nomor HP; nama akun wali otomatis = nama kontak utama; data PPDB lama dimigrasikan; tahap `diverifikasi` tetap ada; checklist cukup KK dan akta; mundur sebelum diterima bisa dibatalkan, setelah diterima tidak; badge dan filter untuk semua status, Perlu Tindakan dan pengingat wali hanya murid aktif; tinggi dan berat badan data saat masuk. Yang diputuskan saat pengerjaan:

1. Respons detail memakai `orang_tua: { ayah, ibu, wali }`, bukan `ayah`/`ibu`/`wali` di tingkat atas, karena `wali` di detail murid sudah berarti daftar akun wali murid yang tertaut. Request tetap memakai `ayah`, `ibu`, `wali` di tingkat atas supaya nama error (`ayah.no_hp`) langsung cocok dengan isian form.
2. `data_kurang` (daftar field wajib yang kosong) ikut dikirim di detail murid, supaya FE tidak menulis ulang aturan wajib (yatim cukup nama, minimal satu HP) untuk badge dan halaman Lengkapi Data.
3. Pemeriksaan wajib ada di satu tempat (`KelengkapanFormulir`) dan dipakai PPDB (pesan per field), flag `data_lengkap`, dan `data_kurang`; aturan format di `FormulirMurid`.
4. Agama anak di `POST/PUT /murid` tetap teks bebas maks 20 (data lama), sedangkan PPDB dan agama orang tua divalidasi enum `Agama` (nilai = label) dan tidak di-cast di model.
5. `hubungan` pendaftaran menjadi nullable dan hanya untuk `POST /pendaftaran` dari wali yang login; pendaftaran tanpa login memakai `kontak_utama`. Rollback migration pendaftaran berhenti kalau sudah ada pendaftaran tanpa `hubungan`.
6. Daftar pendaftaran Kepala Sekolah tanpa `filter[status]` menyembunyikan `mengundurkan_diri`; daftar wali murid tetap menampilkan semua pendaftarannya.
7. Centang berkas pendaftaran hanya bisa diubah saat `diajukan` atau `diverifikasi`; setelah diterima, centang diubah di detail murid. Centang yang dikirim `true` lagi tidak mengubah waktunya.
8. `PATCH /wali/anak/{id}` mengabaikan field di luar formulir (nama, tanggal lahir, dan sebagainya tidak bisa dikirim wali); field formulir yang sudah terisi dan dikirim dengan nilai sama diterima, dengan nilai lain 422.
9. Import: dropdown Excel memakai gaya peringatan (bukan menolak), karena import tetap menerima kode dan memeriksa nilainya sendiri; alamat rumah orang tua ditulis `sama` untuk "sama dengan alamat anak"; imunisasi dipisah koma.
10. Mundur setelah diterima memakai `MuridService::hapusData()` yang sama dengan hapus murid (hapus murid sekarang juga mengosongkan NIK).

### NIS murid diisi Kepala Sekolah (branch `be/nis-manual`)

Keputusan pemilik repo dari analisis Fase 1 (16 November): NIS diisi manual dengan format bebas, akun wali dibuat saat NIS diisi, username ikut berubah saat NIS diubah (sesi tetap, wali diberi notifikasi), tanpa notifikasi baru saat akun dibuat selain "pendaftaran diterima" yang sudah ada, simpan massal menyimpan baris valid dan melaporkan baris gagal, dan panel "Murid menunggu NIS" di beranda Kepala Sekolah. Yang diputuskan saat pengerjaan:

1. Karakter NIS: huruf, angka, titik, strip, dan garis miring (contoh NIS dari sekolah belum dikirim; aturan ini mengikuti contoh `2026001`, `26.001`, `001/TA8` di permintaan). Garis miring di nama file kartu akun diganti `-`.
2. "Menunggu NIS" dibaca dari `nis` null, tanpa kolom atau status murid baru, supaya tagihan, kelas, kenaikan, dan alumni tidak ikut berubah. Murid yang menunggu NIS tetap ikut generate tagihan seperti murid aktif lain.
3. Mengubah NIS mengganti username akun yang username-nya sama dengan NIS lama, termasuk akun otomatis yang sudah dinonaktifkan, supaya NIS lama bebas dipakai lagi. Notifikasi hanya untuk akun aktif.
4. Pengisian massal hanya untuk murid tanpa NIS; mengubah NIS hanya lewat `PATCH /murid/{id}/nis`. Import NIS hanya menerima `.xlsx`.
5. Field `akun_wali_dibuat` dihapus dari respons `POST /murid/import` karena import tidak lagi membuat akun.

### Revisi sekolah R1: NISN murid yang dihapus (branch `be/perbaikan-tambah-murid`)

1. `DELETE /murid/{id}` mengosongkan `nisn` baris yang dihapus. Baris itu hanya di-soft-delete dan `nisn` berindeks unik, jadi tanpa dikosongkan murid yang dimasukkan ulang dengan NISN yang sama ditolak, baik lewat formulir (422 "NISN sudah digunakan.") maupun import ("NISN ... sudah dipakai ..."). Murid yang boleh dihapus hanya yang belum punya tagihan, rapor, atau data PPDB, dan tidak ada fitur memulihkan murid, jadi NISN di baris terhapus tidak dipakai lagi.
2. Migration `2026_11_12_100000_kosongkan_nisn_murid_terhapus` mengosongkan `nisn` murid yang sudah terhapus sebelum perbaikan ini. Migration ini mengubah data dan tidak punya `down()`; yang berubah hanya baris dengan `deleted_at` terisi. Kalau tidak disetujui, hapus file migration itu sebelum merge.
3. Penyebab murid tidak tersimpan di production belum terbukti. Cacat NISN ini satu-satunya yang bisa dibuktikan di lokal; daftar yang perlu dicek dari log VPS ada di laporan fase R1.

### Revisi sekolah R2: PPDB tanpa berkas dan rapor tertutup untuk wali murid (branch `be/revisi-kecil`)

1. Formulir PPDB tidak menerima unggahan. `POST /pendaftaran` dan `POST /public/pendaftaran` menerima JSON; field berkas yang masih dikirim klien lama diabaikan. Status `diverifikasi` berarti berkas (akta kelahiran, kartu keluarga, pas foto) sudah diterima dan dicek di sekolah. Detail pendaftaran tidak lagi punya `dokumen`.
2. Migration `2026_11_12_110000_hapus_pendaftaran_dokumen_table` menghapus tabel `pendaftaran_dokumen` beserta isinya. Pemilik repo menyatakan production belum punya pendaftaran sungguhan. `down()` hanya mengembalikan struktur tabel. File berkas lama di `storage/app/private/ppdb` tidak dihapus migration; hapus manual setelah migration jalan (perintahnya di laporan fase R2).
3. Murid yang diterima dari PPDB dibuat tanpa foto. Foto diunggah lewat ubah murid kalau diperlukan.
4. Wali murid tidak membuka rapor. `GET /rapor`, `GET /rapor/{id}`, dan `GET /rapor/{id}/pdf` masuk grup `role:super_admin,guru` (wali 403 `FORBIDDEN`), dan `Rapor::scopeVisibleTo` tidak mengembalikan apa pun untuk wali supaya pemanggil lain tidak membocorkannya. Dashboard wali tanpa `rapor_terbaru`. `catatan_revisi` sekarang selalu dikirim karena pembacanya tinggal guru dan Kepala Sekolah.
5. Menerbitkan rapor tidak mengirim notifikasi ke wali; `RaporTerbitNotification` dihapus. Jenis `rapor_terbit` tetap ada di enum `JenisNotifikasi`, berbeda dari usulan R0 yang menghapusnya: notifikasi lama berjenis itu masih tersimpan di tabel `notifications`, dan `GET /notifikasi` akan gagal (500) kalau jenisnya tidak dikenali. Notifikasi lama tidak dihapus; FE mengarahkannya ke beranda wali.
6. Contoh nama tagihan sekali bayar di dokumentasi API dan Bagian A memakai "uang pendidikan". Tidak ada data yang diubah; nama jenis tagihan tetap diisi sekolah.

### Revisi sekolah R3: pembayaran tunai dengan cicilan (branch `be/pembayaran-tunai-cicilan`)

1. Pembayaran baru hanya tunai dan dicatat petugas: `POST /tagihan/{id}/pembayaran` menerima JSON `{ jumlah, tanggal_bayar }`, langsung `diterima`. Wali murid tidak bisa lagi mengirim pembayaran (403). Endpoint `terima` dan `tolak` dihapus.
2. Cicilan tanpa status tagihan baru dan tanpa kolom baru di `tagihan`. `terbayar` dan `sisa` dihitung dari jumlah pembayaran `diterima` (`Tagihan::terbayar()`, `sisa()`, dan scope `denganTerbayar()` untuk daftar). Tagihan yang baru dicicil tetap `belum_bayar` atau `terlambat`.
3. Yang boleh mencatat: petugas keuangan (Kepala Sekolah, guru berizin kelola keuangan) dan wali kelas untuk murid yang penempatannya aktif di kelasnya pada tahun ajaran aktif. Guru pendamping tidak (403; keputusan final pemilik repo), guru lain 404. Wali kelas tidak mendapat menu pembayaran (`GET /pembayaran` tetap 403), tetapi bisa membuka `GET /pembayaran/{id}` dan kwitansi pembayaran murid kelasnya. Guru pendamping ikut bisa membuka keduanya karena cakupannya sama dengan cakupan tagihan.
4. `diverifikasi_oleh` dan `diverifikasi_at` dipakai untuk petugas pencatat dan waktu pencatatan. Nama kolom tidak diganti supaya riwayat lama tidak perlu dipindah.
5. `POST /pembayaran/{id}/batalkan` hanya untuk Kepala Sekolah, alasan wajib, hanya pembayaran `diterima` (termasuk transfer lama yang sudah diterima). Wali diberi notifikasi `pembayaran_dibatalkan` (diubah atas keputusan pemilik repo, lihat bagian keputusan R3–R6). Pembayaran yang dibatalkan tetap tampil di riwayat dan tidak punya kwitansi.
6. Tagihan yang sudah punya pembayaran `diterima` tidak bisa dibatalkan; pembayarannya dibatalkan dulu. Potongan dibatasi `nominal - terbayar`, dan potongan yang menutup sisa membuat tagihan `lunas`.
7. Migration `2026_11_13_100000_tambah_pembatalan_ke_pembayaran_table` berhenti dengan pesan kalau masih ada pembayaran `menunggu`. Periksa sebelum memasang: `SELECT COUNT(*) FROM pembayaran WHERE status = 'menunggu';`. Kalau ada, terima atau tolak dulu di versi sebelum R3. Database lokal yang berisi data demo lama perlu `migrate:fresh --seed` lalu `DemoSeeder`.
8. Rekening sekolah: kunci `keuangan.rekening` tidak lagi dikirim `GET /pengaturan`, tidak bisa diubah lewat `PUT /pengaturan` (422 kunci tidak dikenal), dan tidak ada di detail tagihan. Seeder tidak membuatnya lagi. Barisnya di database lama dihapus migration `2026_11_14_100000_hapus_rekening_dari_pengaturan` (keputusan pemilik repo).
9. `GET /pembayaran/{id}/bukti` tetap ada untuk riwayat transfer lama. Enum `menunggu_verifikasi`, `transfer`, `menunggu`, `ditolak`, dan jenis notifikasi `pembayaran_masuk`, `pembayaran_ditolak` tetap ada untuk data lama; tidak ada kode yang membuatnya lagi.
10. Kwitansi dibuat per pembayaran: total tagihan, sudah dibayar sebelumnya (pembayaran `diterima` yang dicatat lebih dulu, urut id), dibayar kali ini, dan sisa. Kalau pembayaran yang lebih awal dibatalkan, kwitansi cicilan sesudahnya ikut berubah saat diunduh ulang.
11. Notifikasi tagihan baru, pengingat, dan terlambat menyebut sisa yang belum dibayar, bukan total. Untuk tagihan yang belum dicicil angkanya sama.
12. Laporan: `terbayar` menjumlahkan pembayaran `diterima` tiap tagihan; tunggakan menjumlahkan sisa dan tiap tagihan di daftar tunggakan mendapat field `sisa`. Ekspor Excel mendapat kolom Terbayar dan Sisa; kolom "Diverifikasi Oleh" menjadi "Petugas".
13. Dashboard: `tertunda.pembayaran_menunggu` (Kepala Sekolah) dan `pembayaran_menunggu` (guru) dihapus; `total_belum_bayar` wali menjumlahkan sisa.
14. `DemoSeeder`: semua pembayaran tunai; ada tagihan lunas lewat dua cicilan dan tagihan terlambat yang baru dicicil separuh. Tidak ada lagi pembayaran menunggu atau ditolak.

### Revisi sekolah R4: ekspor rekap absensi, lampiran koreksi, akses absen susulan (branch `be/absensi-ekspor-susulan`)

1. Ekspor rekap CSV diganti .xlsx (bawaan) dan PDF (`format=pdf`). CSV tidak dipertahankan. `RekapAbsensiExport` memakai `WithStrictNullComparison`; tanpa itu maatwebsite/excel menulis angka 0 sebagai sel kosong.
2. PDF rekap A4 landscape, kop dari pengaturan profil, kolom Nama 270 px dan Jabatan 140 px. `table-layout: fixed` tidak dipakai karena dompdf lalu membagi lebar kolom sama rata dan nama bergelar biasa ikut terbungkus.
3. Lampiran koreksi: satu file JPG/PNG/WebP/PDF maks 5 MB di `PATCH /absensi/{id}/koreksi` dan `POST /absensi/koreksi` (multipart). Gambar dikompres seperti unggahan lain dan disimpan JPEG; PDF apa adanya. Lampiran baru menggantikan yang lama; koreksi tanpa lampiran tidak menghapus lampiran lama (tidak ada `hapus_lampiran`). Lampiran ikut masa simpan foto (`absensi.masa_simpan_foto_bulan`) dan dihapus `absensi:hapus-foto-lama`; pesan command menjadi "... foto dan lampiran absensi dihapus." dengan jumlah file.
4. `lampiran.url` signed URL 30 menit dibuat di `AbsensiResource` untuk semua penerima resource itu (pemilik, Kepala Sekolah, pemegang izin laporan absensi); tidak ada endpoint yang mengirim absensi ke pengguna lain.
5. Akses absen susulan hanya diberikan Kepala Sekolah (bukan pemegang izin kelola laporan absensi; keputusan final pemilik repo), satu akses per peserta, tanggal, dan jenis, sekali pakai, berlaku sampai 23:59 hari diberikan. Untuk Kepala Sekolah sendiri ditolak; ia mencatat absensinya di Rekap Absensi.
6. Tanggal akses: hari ini atau hari kerja terakhir sebelum hari ini yang bukan tanggal libur dan tidak sebelum tanggal mulai, dicari mundur paling jauh 31 hari (cukup untuk libur panjang). `GET /absensi/harian` mengirim `bisa_beri_susulan` supaya FE tidak menghitung sendiri.
7. Absen masuk susulan berstatus `hadir` (bukan `terlambat`, karena jam tidak diperiksa), `waktu` jam server saat dikirim walaupun tanggalnya kemarin, dan mengganti baris `tidak_hadir` buatan scheduler (id baris tetap). Baris itu tidak termasuk `scopeTidakHadirOtomatis` karena punya waktu, jadi tidak dihapus saat tanggalnya dijadikan libur.
8. Absen pulang susulan hanya setelah absen masuk tanggal itu `hadir`/`terlambat`; `pulang_awal` selalu false.
9. Akses yang sudah dipakai tidak bisa dicabut. Akses yang kedaluwarsa tidak dihapus otomatis; tetap tampil di `akses_susulan` absensi harian sebagai riwayat dan bisa dicabut.
10. Pemakaian akses tidak dicatat di log aktivitas; jejaknya `dipakai_at` di akses dan `susulan` di absensi. Pemberian dan pencabutan dicatat (`absensi`/`susulan_diberikan`, `susulan_dicabut`).
11. Jenis notifikasi baru `absensi_susulan_diberikan`. Notifikasi `absensi_tercatat` untuk absen susulan berjudul "Absen masuk susulan tercatat".

### Revisi sekolah R5: absensi murid (branch `be/absensi-murid`)

1. Tabel `absensi_murid` dan enum `StatusAbsensiMurid` (`hadir`, `izin`, `sakit`, `alpa`) sesuai rancangan R0. `kelas_id` disimpan per baris supaya rekap kelas tetap benar kalau murid pindah kelas; unique (murid_id, tanggal), jadi murid yang pindah di hari yang sama hanya punya satu baris (kelas terakhir yang menyimpan).
2. Akses: Kepala Sekolah untuk kelas mana pun (termasuk tahun ajaran lama, dibatasi rentang tanggal tahun ajarannya), wali kelas dan guru pendamping hanya kelasnya di tahun ajaran aktif. Izin `data_murid` tidak membuka absensi murid (404).
3. Hari kerja dan tanggal libur semula memakai pengaturan absensi guru; diganti hari sekolah dan libur per kelas (lihat bagian keputusan R3–R6). `absensi.tanggal_mulai` tidak dipakai; batas bawahnya awal tahun ajaran kelas.
4. `PUT` wajib memuat semua murid aktif dan menolak murid lain, supaya isian satu kelas selalu lengkap. Penyimpanan bersamaan oleh wali kelas dan pendamping untuk tanggal yang sama ditolak `BUSINESS_RULE` (bukan 500).
5. Daftar harian dan rekap ikut menampilkan murid yang penempatannya sudah tidak aktif tetapi punya absensi di kelas itu pada tanggal atau bulan tersebut.
6. Tidak ada log aktivitas per penyimpanan; `dicatat_oleh` berisi pencatat terakhir. Tidak ada notifikasi. `DemoSeeder` belum diisi absensi murid.
7. Pencarian baris lama memakai `whereDate`, bukan `updateOrCreate`: kolom date bercast tersimpan dengan jam di SQLite sehingga `updateOrCreate` membuat baris kedua dan melanggar unique (ditemukan oleh test).

### Revisi sekolah R6: ekspor rapor satu kelas (branch `be/ekspor-rapor-kelas`)

1. `GET /kelas/{id}/rapor/pdf?semester=1|2` sesuai rancangan R0: semua rapor `terbit` kelas dan semester itu di tahun ajaran kelas, urut nama, tiap murid halaman baru. Rapor yang belum terbit tidak ikut (tidak ada pratinjau satu kelas).
2. **Template kertas rapor belum ada.** Ekspor memakai template rapor sekarang. Template dipecah menjadi `pdf/bagian/gaya-rapor.blade.php` (gaya) dan `pdf/bagian/isi-rapor.blade.php` (isi satu rapor); saat contoh kertas dari sekolah datang (logo TK sebagai latar di tengah halaman dan detail lain), cukup dua file itu yang diubah dan PDF per murid ikut berubah.
3. Akses sama dengan absensi murid (`Kelas::untukPengampu()`): Kepala Sekolah kelas mana pun, wali kelas dan guru pendamping hanya kelasnya di tahun ajaran aktif. Guru pendamping ikut boleh (asumsi A7 R0).
4. Nama file memakai tahun ajaran dengan tanda hubung (`rapor-tk-a1-2026-2027-semester-1.pdf`). PDF per murid yang sudah ada tetap `...-20262027-...` (tidak diubah di fase ini).
5. PDF dibuat sekaligus dalam satu request. Untuk satu kelas (sekitar 20 murid) dengan foto per elemen, waktu dan memori dompdf belum diukur dengan data sebesar itu; data demo hanya 4 rapor terbit tanpa foto.

### Revisi sekolah R7: Docker (branch `be/docker`)

1. Satu image `tkta8-be` berbasis FrankenPHP (PHP 8.5) untuk tiga service: `app`, `queue` (`queue:work`), `scheduler` (`schedule:work`). FrankenPHP dipilih supaya tidak ada Nginx kedua di dalam container; Nginx host tetap memegang TLS dan meneruskan ke `127.0.0.1:8000`.
2. MariaDB 11.8 (sama dengan VPS) sebagai service dengan volume `tkta8_db`; `storage/` satu volume `tkta8_storage` untuk ketiga service BE.
3. Satu `deploy/.env` dipakai Laravel dan compose. Database dan user MariaDB dibuat dari `DB_*` saat volume pertama kali dibuat.
4. Migration tidak otomatis; entrypoint hanya `php artisan optimize`. Migration dijalankan manual setelah backup.
5. FE ikut di `deploy/compose.yaml` dengan jaringan host, karena `BE_API_URL` harus sama untuk browser dan server FE.
6. `TRUSTED_PROXIES` perlu `172.16.0.0/12` karena request dari Nginx host masuk lewat gateway jaringan Docker.
7. Backup DB lewat `mariadb-dump` di container dari crontab host. Langkah pindah, deploy berikutnya, dan rollback di `docs/docker.md`.

### Jam absensi per rentang tanggal (branch `be/jam-tanggal`)

Usulan di laporan `be/jam-absensi`, disetujui pemilik repo. Kontrak ditulis ke A2.12, A3, A4, A7, dan B6.2, B6.14; Bagian A tetap identik dengan PROMPT FE. Yang diputuskan saat pengerjaan:

1. Kunci `absensi.jam_tanggal`: daftar `{ mulai, selesai, keterangan, jam_masuk, jam_pulang }`, bawaan `[]`, disimpan urut `mulai`, paling banyak 50 rentang. `keterangan` wajib (maks 100, spasi di tepi dibuang) supaya pesan error dan daftar di FE bisa menyebut rentangnya ("Ramadan", "Pekan ujian").
2. Urutan pemilihan jam suatu tanggal: rentang jam per tanggal yang mencakupnya, lalu jam khusus harinya, lalu jam bawaan. Satu rentang memakai satu jam untuk semua hari di dalamnya; kalau Jumat di bulan Ramadan perlu jam lain, rentangnya dipecah.
3. Jam per tanggal tidak mengubah hari kerja dan tanggal libur: hari Minggu di dalam rentang tetap bukan hari kerja.
4. Validasi: tanggal `Y-m-d`, selesai tidak sebelum mulai, jam berurutan seperti jam bawaan, dan rentang tidak boleh bertumpuk (bersebelahan boleh). Pemeriksaan bertumpuk dilakukan setelah daftar diurutkan per `mulai`, jadi nomor di kunci error `absensi.jam_tanggal.<n>` adalah urutan per tanggal mulai; FE mengirim daftar yang sudah urut.
5. Rentang yang sudah lewat tidak dihapus otomatis; Kepala Sekolah menghapusnya sendiri di Pengaturan Absensi. Rentang yang sudah lewat masih dipakai scheduler untuk susulan 7 hari ke belakang dan untuk jam tutup di rekap.
6. `GET /absensi/hari-ini` tidak mendapat field baru (misalnya keterangan rentang); `masuk` dan `pulang` berisi jam hari itu seperti sebelumnya.
7. Migration data `2026_11_15_100001_isi_jam_tanggal_absensi` menambah kunci berisi `[]` di database yang sudah berjalan; database baru mendapatkannya dari `isi_pengaturan_absensi`. `DatabaseSeeder` sekarang menulis 35 kunci.

### Jam absensi per hari dan jam di ekspor rekap (branch `be/jam-absensi`)

Diminta pemilik repo dengan rancangan yang sudah disetujui. Kontrak ditulis ke Bagian A (A2.12, A3, A4, A6, A7) dan B6.2, B6.14; Bagian A tetap identik dengan PROMPT FE. Yang di bawah ini diputuskan saat pengerjaan:

1. Kunci baru `absensi.jam_khusus` berbentuk daftar `{ hari, jam_masuk: { buka, batas_terlambat, tutup }, jam_pulang: { buka, tutup } }[]`, bawaan `[]`, disimpan urut `hari`. Daftar dipilih, bukan objek berkunci nomor hari, karena objek kosong di PHP tersimpan dan terkirim sebagai `[]`, sehingga bentuknya di JSON tidak tetap; daftar juga sama dengan cara `absensi.hari_kerja` disimpan.
2. Satu jam khusus selalu memuat jam masuk dan jam pulang. Hari yang hanya beda jam pulang tetap mengirim jam masuk; FE mengisinya dari jam bawaan saat Jam khusus dipilih.
3. Validasi: urutan jam khusus sama dengan jam bawaan, dan `hari` harus ada di hari kerja gabungan nilai tersimpan dan nilai baru. Menyimpan hari kerja yang membuang hari berjam khusus ditolak di `absensi.jam_khusus.<n>.hari` ("Sabtu bukan hari kerja. Jam khusus hanya untuk hari kerja; tambahkan Sabtu ke hari kerja atau pakai jam bawaan."), jadi FE melepas jam khusus hari itu bersamaan. Nomor `<n>` adalah urutan setelah diurutkan per hari; FE mengirim daftar yang sudah urut sehingga nomornya sama. Pesan urutan jam bawaan dan jam khusus sekarang dikirim sekaligus; sebelumnya hanya pesan jam masuk yang muncul kalau jam masuk dan jam pulang sama-sama salah.
4. Migration data `2026_11_15_100000_isi_jam_khusus_absensi` menambah kunci itu berisi `[]` di database yang sudah berjalan (tanpa menimpa). Database baru sudah mendapatkannya dari `isi_pengaturan_absensi`, karena migration itu menyalin `AturanAbsensi::BAWAAN`. `DatabaseSeeder` sekarang menulis 34 kunci.
5. `AturanAbsensi`: jam bawaan disimpan di properti privat, jadi tidak ada pemanggil yang bisa membaca jam tanpa tanggal. `jamMasuk($tanggal)` dan `jamPulang($tanggal)` memilih jam khusus hari itu atau jam bawaan; `jendela()`, `jendelaTerbuka()`, `belumBuka()`, `terlambat()`, dan `jendelaSudahTutup()` memakainya. Pemanggilnya: `AbsensiService::absen()` (status, jam terbuka, pulang lebih awal, pesan penolakan), `AbsensiController::hariIni()`, `AbsensiService::tandaiTidakHadir()` (jam tutup hari ini dan jam tutup tiap tanggal susulan untuk menyaring akun yang dibuat setelah jam tutup), dan `RekapAbsensiService` (jam pulang tutup hari ini untuk `tidak_absen_pulang`; hari yang sudah lewat selalu dihitung, seperti sebelumnya).
6. Jam khusus berlaku tetap setiap minggu dan dibaca dari pengaturan saat dipakai, seperti hari kerja dan tanggal libur; riwayatnya tidak disimpan. Mengubah jam khusus Jumat juga mengubah jam tutup yang dipakai scheduler untuk Jumat yang masih dalam 7 hari susulan.
7. Tidak berubah: absensi murid (hari sekolah per kelas), absen susulan (jam tidak diperiksa), koreksi dan pencatatan Kepala Sekolah (jam tidak diperiksa). Bentuk `GET /absensi/hari-ini` tetap; `masuk` dan `pulang` sekarang berisi jam hari ini, tanpa penanda apakah itu jam khusus.
8. Ekspor rekap Excel: sheet `Rekap Absensi` (sama dengan sebelumnya) dan sheet `Harian`. Ekspor PDF: tabel ringkasan, lalu satu bagian per peserta dengan kop sekolah, mulai halaman baru; judul kolom tabel harian diulang dompdf di setiap halaman lanjutan.
9. Hari yang ditulis di bagian harian (diputuskan pemilik repo setelah review): semua hari kerja di rentang itu yang bukan tanggal libur dan tidak sebelum `absensi.tanggal_mulai`, menurut pengaturan sekarang, termasuk hari yang belum datang (berisi "-", seperti buku absen sebulan penuh). Hari sebelum tanggal mulai tidak ditulis karena absensinya belum ada. Peserta sama dengan rekap, termasuk hari sebelum akunnya dibuat (berisi "-").
10. Isi sel: Tanggal di Excel berupa sel tanggal (bukan teks) berformat `dd/mm/yyyy`, jadi bisa disaring dan diurutkan sebagai tanggal (diputuskan pemilik repo); "Kamis, 1 Oktober 2026" di PDF. Jam: jam server `HH:MM`; "Tanpa jam" untuk absensi tanpa jam yang bukan tidak hadir (dicatat lewat `POST /absensi/koreksi`, atau tidak hadir otomatis yang dikoreksi menjadi hadir lewat `PATCH`), sama dengan aturan "Tanpa jam" di FE; "-" kalau absensinya tidak ada, termasuk absen masuk tidak hadir (juga absen sungguhan yang dikoreksi menjadi tidak hadir). Jam masuk izin dan sakit yang dicatat peserta berisi jamnya. Status = label status absen masuk, "-" kalau belum ada. Keterangan menggabungkan, dipisah titik koma: keterangan peserta di absen masuk (alasan izin atau sakit), "Absen masuk susulan", "Catatan koreksi: ...", "Pulang lebih awal: <alasan>" (atau "Keterangan pulang: ..." untuk keterangan absen pulang biasa), "Absen pulang susulan", dan "Catatan absen pulang: ...".
11. Tanggal yang punya absensi peserta tetapi bukan hari absensi menurut pengaturan sekarang (dijadikan libur setelah ada absen sungguhan, dilepas dari hari kerja, atau sebelum tanggal mulai yang dimajukan) tetap ditulis untuk peserta itu, dengan Keterangan diawali "Tanggal libur", "Bukan hari kerja", atau "Sebelum tanggal mulai absensi". Ringkasan menghitung semua baris absensi di rentang, jadi tanpa baris ini jumlah di ringkasan bisa tidak cocok dengan bagian harian. Dipilih (pilihan b, disetujui pemilik repo) karena sama dengan tab Harian di web yang tetap menampilkan absensi di tanggal libur, tidak menyembunyikan absen sungguhan, dan tidak mengubah definisi rekap atau angka tab Bulanan.
12. Ukuran: 8 peserta, 3 bulan (Agustus–Oktober 2026, Senin–Sabtu, 1.139 baris absensi di database dev MariaDB): PDF 25 halaman (1 ringkasan + 3 per peserta), 118 KB, dibuat dalam 2,2 detik; .xlsx 0,4 detik. Rancangan tidak diubah.
13. Jam untuk rentang tanggal tertentu (misalnya Ramadan) dikerjakan di `be/jam-tanggal`.
### Audit AI-slop (branch `be/anti-slop`)

Acuan: Bagian C dan, sebagai rujukan tambahan, `antislop.md` dan `GUIDE.md` dari repo miqdadbadjuber/anti-slop (dibaca sebagai data di folder sementara, tidak dipasang dan tidak disalin). Pesan untuk pengguna, notifikasi, dan template PDF sudah spesifik; tidak ada pesan error generik, tanda seru, atau em dash di `app/`, `lang/`, dan `resources/`. Temuan dan tindakannya:

1. Diperbaiki: `PengaturanService::namaAtribut()` memakai bagian sebelum `.*` sebagai nama field, sehingga item daftar yang kosong judulnya mendapat pesan "Program wajib diisi." (docblock-nya menyebut "judul"). Sekarang bagian terakhir kunci: "Judul wajib diisi.". Kunci tanpa `.*` dan daftar seperti `absensi.tanggal_libur.*` tidak berubah. Ditambah test.
2. Diperbaiki: pengumuman demo "Pengingat pembayaran SPP September" (`KomunikasiDemoSeeder`) masih meminta wali mengunggah bukti transfer, padahal pembayaran hanya tunai sejak R3.
3. Diperbaiki: relasi `Pendaftaran::pemroses()` tidak dipakai di mana pun (dihapus); komentar stub Laravel "Run the migrations." dan "Reverse the migrations." di migration `personal_access_tokens` (dihapus, migration lain tidak memakainya).
4. Diperbaiki di branch `be/jam-absensi`, bukan di sini supaya tidak bentrok: komentar `pdf/bagian/kop.blade.php` yang menyebut kop hanya untuk kwitansi dan rapor.
5. `check:slop` mendapat dua pola: pesan error generik ("terjadi kesalahan", "something went wrong", "oops") di file konten, dan komentar banner (`// ====`, `/* ----`, `# ----`) di luar test. Keduanya nol temuan di kode sekarang dan diuji dengan file sementara.
6. Diusulkan: komentar banner `|----` di `config/*.php` adalah bawaan file konfigurasi Laravel. Tidak dihapus karena file itu disalin dari framework dan lebih mudah dibandingkan dengan versi Laravel berikutnya kalau tetap utuh.
7. Diperbaiki setelah disetujui pemilik repo: pesan format tanggal dan jam di `PUT /pengaturan` menyebut format mesin ("Buka tidak cocok dengan format H:i."). `PengaturanService::pesanFormat()` memberi pesan dengan contoh untuk setiap kunci beraturan `date_format:H:i` ("Isi jam dengan format JJ:MM, misalnya 07:15.") dan `date_format:Y-m-d` ("Isi tanggal dengan format TTTT-BB-HH, misalnya 2026-10-01."), termasuk kunci yang ditambahkan nanti. Pesan bawaan `lang/id/validation.php` untuk endpoint lain tidak diubah. Ditambah test.

### Keputusan pemilik repo atas pertanyaan R3–R6 (branch `be/keputusan-revisi`)

1. Guru pendamping tidak mencatat pembayaran. Tidak ada perubahan kode (sudah begitu sejak R3).
2. Wali murid diberi notifikasi `pembayaran_dibatalkan` (`PembayaranDibatalkanNotification`, turunan `NotifikasiTagihan`) setelah Kepala Sekolah membatalkan pembayaran: menyebut tagihan, nama panggilan anak, jumlah, alasan, dan sisa tagihan sesudah pembatalan; `url` detail tagihan. Dikirim ke semua wali murid tagihan itu, sama dengan `pembayaran_diterima`.
3. Migration `2026_11_14_100000_hapus_rekening_dari_pengaturan` menghapus baris `keuangan.rekening` dan membuang cache pengaturan; `KUNCI_TIDAK_DIPAKAI` di `PengaturanService` dihapus. Migration ini tidak punya `down()` (isi rekening lama tidak dipulihkan).
4. Akses absen susulan hanya Kepala Sekolah. Tidak ada perubahan kode.
5. `TagihanSheet` dan `PembayaranSheet` memakai `WithStrictNullComparison`, sama dengan rekap absensi R4; angka 0 (potongan, sisa) tidak lagi menjadi sel kosong. Di data demo, 174 dari 180 baris tagihan berpotongan 0 dan sekarang tertulis 0.
6. Hari sekolah dan libur per kelas untuk absensi murid:
   - Kolom `kelas.hari_sekolah` (json nomor hari ISO, default database `[1,2,3,4,5,6]`). Migration `2026_11_14_110000_tambah_hari_sekolah_ke_kelas_table` menyalin `absensi.hari_kerja` ke semua kelas yang ada saat dijalankan, jadi tanggal yang bisa dicatat tidak berubah sampai diatur. Kelas baru lewat `POST /kelas` juga mulai dengan `absensi.hari_kerja` saat itu (`KelasService::buat()`); seeder dan factory memakai default.
   - Tabel `libur_kelas` (kelas_id cascade, tanggal_mulai, tanggal_selesai, keterangan maks 100). Satu tanggal disimpan dengan mulai = selesai. Rentang harus di dalam tahun ajaran kelas dan tidak boleh bertumpuk dengan libur lain kelas itu (bersebelahan boleh); pemeriksaan bertumpuk di dalam transaksi yang mengunci baris kelas. Tidak ada fitur ubah libur: hapus lalu tambah lagi.
   - Endpoint `GET/PUT /kelas/{id}/hari-sekolah`, `POST /kelas/{id}/libur` (201), `DELETE /kelas/{id}/libur/{libur_id}`; semuanya membalas `{ hari_sekolah, libur[], bisa_diatur }`. Lihat: Kepala Sekolah, wali kelas, guru pendamping (TA aktif). Ubah: Kepala Sekolah dan wali kelas; guru pendamping 403 `FORBIDDEN` dengan pesan khusus, guru lain 404, wali murid 403.
   - `AbsensiMuridService::alasanTanggalDitolak()` memakai `Kelas::hariSekolah()` dan `Kelas::liburPada()`; pesannya "… bukan hari sekolah TK A1." dan "… termasuk libur TK A1: <keterangan>.". `AturanAbsensi` tidak dipakai lagi oleh absensi murid; absensi guru tidak berubah.
   - Absensi yang sudah tercatat pada tanggal yang kemudian dijadikan libur atau dilepas dari hari sekolah tidak dihapus. `GET /kelas/{id}/absensi-murid` untuk tanggal itu tetap menampilkan statusnya (dengan `bisa_dicatat` false), tetapi rekap dan ekspor hanya menghitung baris yang tanggalnya menurut aturan kelas sekarang adalah hari sekolah dan bukan libur, termasuk `hari_tercatat`. Kalau libur dihapus atau harinya dikembalikan, baris itu dihitung lagi. Pesan `POST /kelas/{id}/libur` menyebut kalau di rentang itu sudah ada absensi tercatat.
   - Tidak ada log aktivitas dan notifikasi untuk perubahan hari sekolah dan libur, sama dengan penyimpanan absensi murid.
   - `POST /kelas/{id}/libur` didokumentasikan lewat atribut `#[Response(201, ...)]`: dengan `@response` di docblock, Scramble menulis 200.

### Pesan unggahan yang ditolak PHP (branch `ccr-321f1c6b-kacabx`, PR #19)

Diminta pemilik repo: pesan "Lampiran gagal diunggah." untuk file di atas 2 MB (batas bawaan `php.ini` di laptop) dibuat lebih manusiawi.

1. Pesan `uploaded` di `lang/id/validation.php` menjadi "Maaf, :attribute gagal diunggah :sebab". `:sebab` diisi `MediaService::sebabGagalUnggah()` lewat replacer `uploaded` di `AppServiceProvider`, menurut kode galat unggahan PHP: melebihi batas server (`UPLOAD_ERR_INI_SIZE`, `UPLOAD_ERR_FORM_SIZE`) → "karena ukurannya lebih dari 2 MB. Pilih file yang lebih kecil."; terputus (`UPLOAD_ERR_PARTIAL`) → "karena sambungan terputus. Periksa sambungan internet, lalu coba lagi."; lainnya → "karena ada gangguan di server sekolah. Coba unggah ulang beberapa saat lagi.".
2. Angka batas dibaca dari server yang berjalan (`UploadedFile::getMaxFilesize()`, yaitu yang lebih kecil dari `upload_max_filesize` dan `post_max_size`), tidak ditulis tetap. File itu ditolak PHP sebelum aturan `max` aplikasi berjalan, jadi batas yang benar untuk pesan ini adalah batas server: 2 MB di `php.ini` bawaan, 5 MB kalau `upload_max_filesize` tepat `5M`. Dengan `php.ini` yang disarankan (`55M`), file di atas 5 MB tetap mendapat pesan aplikasi seperti "Ukuran lampiran maksimal 5 MB.".
3. Berlaku untuk semua unggahan, karena pesan `uploaded` dipakai semua field file. "Maaf" hanya dipakai di pesan ini: penyebabnya batas atau gangguan server, bukan isian pengguna yang salah.
4. Nama kolom unggahan berbentuk daftar diberi urutan: `foto.*` → "foto ke-:position" dan `lainnya.*` (dokumen PPDB lain) → "dokumen lain ke-:position". Sebelumnya pesan menyebut "foto.0". Ini juga berlaku untuk pesan validasi lain di kolom itu, misalnya "Foto ke-1 harus berupa gambar.".

### PHP minimum 8.5 (branch `ccr-321f1c6b-kacabx`, PR #18)

Diminta pemilik repo, yang memakai PHP 8.5 di laptop.

1. `composer.json` berisi `"php": "^8.5"` (sebelumnya `^8.4`). Sejak Fase 4 semua test, Pint, PHPStan, dan pengecekan lain hanya dijalankan di 8.5 (8.5.10 di laptop, 8.5.9 di container), jadi kecocokan dengan 8.4 tidak teruji lagi. Server produksi harus memakai PHP 8.5.
2. `composer.lock` hanya berubah di `content-hash` dan `platform.php`; versi paket tidak berubah. `composer update --lock` di container (Composer 2.8.12, karena getcomposer.org diblokir proxy) juga menulis `plugin-api-version` 2.6.0 dan URL baru `vlucas/phpdotenv` (repo pindah ke organisasi `phpdotenv` di Packagist, commit sama). Keduanya dikembalikan supaya perubahan lock hanya soal PHP; `composer validate` tidak memperingatkan lock yang usang.

### Lampiran pengumuman (branch `be/lampiran-pengumuman`, PR #17)

Disetujui pemilik repo lewat sesi FE, dengan pilihan: satu file PDF atau gambar, maksimal 5 MB, dan lampiran pengumuman publik bisa diunduh pengunjung. Kontrak di `docs/kontrak-api-lampiran-pengumuman.md`. Yang diputuskan saat pengerjaan:

1. Kolom baru `lampiran_nama` dan `lampiran_ukuran` di samping `lampiran_path` yang sudah ada, supaya nama asli dan ukuran tidak dibaca dari disk di setiap respons.
2. Lampiran gambar diproses seperti dokumen PPDB (`simpanDokumen()`: lebar 1600 px, JPEG), dan ekstensi `lampiran_nama` mengikuti file yang tersimpan.
3. `POST` dan `PUT /pengumuman` tetap menerima JSON; multipart hanya perlu kalau ada `lampiran`. `lampiran` bersama `hapus_lampiran: true` ditolak 422.
4. Lampiran pengumuman publik dilayani `GET /public/pengumuman/{slug}/lampiran` (alamat tetap, `throttle:api` seperti endpoint publik lain), bukan signed URL, karena halaman publik FE di-cache (ISR 5 menit) sedangkan signed URL berlaku 30 menit. `MediaService::responsPrivat()` mendapat parameter nama file opsional untuk `Content-Disposition`.
5. Menghapus pengumuman (soft delete) langsung menghapus file lampirannya, karena tidak ada jalan untuk memulihkan pengumuman yang terhapus.
6. Signed URL `GET /media/{token}` untuk pengguna yang login tetap memakai nama acak di disk; nama asli hanya tampil di FE dan di unduhan publik.
7. Unduhan publik memakai `Cache-Control: no-cache` (Symfony menulisnya `no-cache, private`), bukan `private, max-age=1800` seperti file privat lain. Alamatnya tetap walau lampiran diganti, jadi dengan max-age browser yang pernah membuka lampiran lama bisa menampilkannya lagi sampai 30 menit. Signed URL tidak punya masalah ini karena berganti setiap kali dibuat. Diputuskan di sesi pengecekan; header ini tidak tercantum di kontrak.
8. Kalau `upload_max_filesize` di `php.ini` tepat `5M`, file di atas 5 MB ditolak PHP sebelum validasi Laravel dan pesannya "Lampiran gagal diunggah." (pesan `uploaded` umum yang sama untuk semua field unggahan), bukan "Ukuran lampiran maksimal 5 MB.". Kode tidak diubah karena berlaku untuk semua unggahan; saran `php.ini` di "Instalasi dan menjalankan" diganti supaya pesan ukuran dari aplikasi yang muncul. **Diubah di "Pesan unggahan yang ditolak PHP"**: pesan `uploaded` sekarang menyebut sebab dan batas server, misalnya "Maaf, lampiran gagal diunggah karena ukurannya lebih dari 5 MB. Pilih file yang lebih kecil."; saran `php.ini` tetap.

### Hak akses guru, status murid, alumni, dan import (branch `be/hak-akses-status-murid`, PR #15)

Disetujui pemilik repo setelah analisis (usulan 1–13, dengan perubahan di nomor 9 dan 10). Yang diputuskan:

1. Izin disimpan di tabel sendiri `izin_guru` (satu baris per guru per modul) dan diperiksa middleware `izin:modul,level`, bukan `spatie/laravel-permission`. Izin dibaca dari database di setiap request tanpa cache supaya pencabutan langsung berlaku.
2. `keuangan` `kelola` sama persis dengan petugas keuangan lama. Jenis tagihan (tambah/ubah/hapus), generate manual, batal/aktifkan tagihan, dan rekening serta aturan tagihan (grup pengaturan `keuangan`) tetap khusus Kepala Sekolah. `keuangan` `lihat` baru: semua tagihan, pembayaran, laporan, tanpa aksi.
3. Route di luar lima modul tetap khusus Kepala Sekolah: guru dan izin, wali murid dan ubah/lepas tautan wali, tahun ajaran, kelas, penempatan, kenaikan, keputusan rapor, elemen penilaian, PPDB, agenda, log aktivitas, pengaturan grup `ppdb` dan `absensi`.
4. `laporan_absensi` `lihat` termasuk riwayat dan foto absensi peserta lain; `kelola` = koreksi dan catat absensi peserta lain, ditolak 422 `BUSINESS_RULE` untuk absensinya sendiri. Notifikasi `absensi_dikoreksi` menyebut nama guru pengoreksi (Kepala Sekolah tetap "Kepala Sekolah").
5. `data_murid` membuka semua murid termasuk `catatan_khusus` (pemegang izin kelola harus bisa mengubahnya), lewat scope terpisah `Murid::dataMuridUntuk`. Scope tagihan, rapor, kegiatan, dan pengumuman tetap memakai `Murid::visibleTo`, jadi izin data murid tidak membuka modul lain.
6. `pengumuman` `lihat` = semua pengumuman termasuk draft dan sasaran kelas/murid; `kelola` = target apa pun termasuk tampil di website, serta ubah dan hapus pengumuman siapa pun. Agenda tetap khusus Kepala Sekolah.
7. Kolom dan field `bisa_kelola_keuangan` dihapus tanpa kompatibilitas mundur; datanya dipindah migration ke `izin_guru`. `permissions` di respons auth diganti `izin` (kelima modul).
8. Status murid hanya diubah lewat `PATCH /murid/{id}/status` dan `POST /murid/status-massal`; `PUT /murid/{id}` menolak `status` dan `tanggal_keluar`, supaya setiap perubahan tercatat di riwayat.
9. Isian status: `tanggal` wajib dan tidak setelah hari ini; tidak sebelum tanggal masuk; `tahun_lulus` wajib untuk lulus (1950 sampai tahun ini, tidak sebelum tahun masuk); `sekolah_tujuan` opsional, hanya untuk pindah; `keterangan` opsional. Status yang sama ditolak; massal melewatinya.
10. `tanggal_keluar` yang sudah ada dipakai sebagai tanggal status. Riwayat dicatat untuk setiap perubahan; murid baru dari `POST /murid` dan import tidak punya baris riwayat awal. Murid yang sudah lulus sebelum migration diberi `tahun_lulus` dari tahun `tanggal_keluar`.
11. Wali yang semua anaknya tidak aktif: akun tetap aktif dan tidak dinonaktifkan otomatis (keputusan pemilik repo, termasuk akun yang belum pernah dipakai). Wali itu tidak melihat dan tidak menerima notifikasi pengumuman target `semua` dan `wali_murid`; pengumuman yang menyasar anaknya tetap sampai. `wali_murid.anak[].status` dikirim untuk badge status anak.
12. Import tanpa tabel penyimpanan: pratinjau dan simpan menerima file yang sama, dan simpan memeriksa ulang. Laporan baris gagal dibuat FE dari `gagal`. Kolom `kelas` opsional untuk murid aktif. Duplikat lewat NISN, atau nama lengkap + tanggal lahir untuk baris tanpa NISN. Untuk alumni NISN dan tanggal status opsional (keputusan pemilik repo); lulus tanpa tanggal memakai akhir tahun ajaran yang selesai di tahun lulus, atau 30 Juni kalau tahun ajarannya tidak tercatat; pindah dan keluar tanpa tanggal disimpan tanpa tanggal. Format xlsx dan csv (koma atau titik koma), maks 2 MB dan 500 baris.
13. Hash password awal murid aktif dibuat di luar transaksi per kelompok 50 baris, dengan `set_time_limit(60)` diulang setiap kelompok lalu dikembalikan ke nilai awal (diminta pemilik repo). Hashing bcrypt sekitar 0,17 detik per murid di laptop, jadi 500 murid aktif sekitar 90 detik. Batas waktu di luar PHP tetap berlaku: `fastcgi_read_timeout` Nginx (bawaan 60 detik) dan `request_terminate_timeout` PHP-FPM perlu dinaikkan untuk import sebesar itu, atau file dibagi.
14. Preset ditulis di kode (`PresetIzin`), tanpa kelola preset: Bendahara, Admin Website (konten website dan pengumuman), Admin Absensi, Tata Usaha (data murid). `DemoSeeder`: Siti Rahmawati Bendahara, Rina Kusumawati Admin Website.
15. Log aktivitas baru: `izin`, `murid`, `keringanan`, `jenis_tagihan`, dan event `tagihan`/`dibuat_sekali`. Aksi keuangan lain sudah tercatat sebelumnya. `filter[jenis]` juga menerima `absensi` (log `absensi` sudah ditulis sejak `be/absensi` tetapi belum bisa disaring).

### Pembersihan gambar pengaturan yang tidak dipakai (branch `be/bersihkan-gambar`, PR #14)

Diminta pemilik repo (rencana F7-3 di dokumentasi FE). Yang diputuskan saat pengerjaan:

1. `pengaturan:bersihkan-gambar` hanya memeriksa file langsung di folder `pengaturan/` disk public (tanpa subfolder), karena `POST /pengaturan/upload` selalu menyimpan ke sana dengan nama UUID. Folder lain di disk public (galeri, avatar, foto guru) tidak disentuh.
2. "Dipakai" = path yang ada di `profil.logo`, `landing.hero.gambar`, atau `landing.fasilitas[].gambar` saat command berjalan, sama dengan daftar yang dipakai `PUT /pengaturan` untuk menghapus gambar yang diganti.
3. Umur diukur dari waktu ubah file (`lastModified`), batasnya 24 jam (`PengaturanService::UMUR_GAMBAR_TAK_TERPAKAI_JAM`). File yang tepat 24 jam belum dihapus.
4. Jumlah dan path file yang dihapus ditulis ke log aplikasi (`storage/logs/laravel.log`, level info) setiap kali command berjalan tanpa `--dry-run`, termasuk kalau jumlahnya 0, supaya terlihat bahwa jadwalnya berjalan. Tidak ditulis ke log aktivitas karena bukan tindakan pengguna.
5. Jadwal harian 02:00 WIB, sejam setelah `absensi:hapus-foto-lama`.

### Izin dan sakit, pulang lebih awal, notifikasi absensi, dan rekap 1–3 bulan (branch `be/absensi-lanjutan`, PR #11)

Keempatnya diminta dan disetujui pemilik repo; kontrak ditulis ke Bagian A (A2.12, A3, A4, A5, A7 termasuk bentuk absensi dan jenis notifikasi) dan Bagian B (B6.14, B8). Yang di bawah ini diputuskan saat pengerjaan:

1. Migration `2026_10_17_100000_tambah_keterangan_dan_pulang_awal_ke_absensi_table` menambah `keterangan` (text nullable) dan `pulang_awal` (boolean, bawaan false). `status` sudah `string(20)`, jadi `izin`/`sakit` tidak butuh perubahan kolom. Batas 500 karakter `keterangan` dijaga validasi. Model memberi `pulang_awal = false` sebagai atribut bawaan supaya respons baris yang baru dibuat langsung boolean.
2. `POST /absensi`: `status` boleh kosong atau `null` (absen biasa), selain itu hanya `izin`/`sakit`, dan dilarang untuk jenis pulang (`prohibited_if`). `latitude`, `longitude`, `akurasi` wajib kecuali status izin atau sakit (`required_unless`), jadi di OpenAPI yang wajib tinggal `jenis` dan `foto`. Untuk izin dan sakit koordinat yang tetap dikirim diabaikan (disimpan null) dan pengecekan "lokasi sekolah belum diatur" dilewati. Kalau jenis pulang dikirim dengan status izin/sakit, validasi juga meminta keterangan; kedua pesan muncul bersamaan.
3. `keterangan` boleh diisi untuk absen masuk biasa dan absen pulang setelah jam pulang buka, dan ikut disimpan; kontrak hanya mewajibkannya untuk izin, sakit, dan pulang lebih awal. Pesan wajibnya "Tulis keterangan izin atau sakit.". Foto izin dan sakit memakai aturan swafoto (2 MB) dan pesan "Foto wajib diambil sebelum absen." yang sama.
4. Izin dan sakit memakai pemeriksaan tanggal mulai, hari kerja, libur, jam masuk, dan satu absen masuk per hari. Pesan baru: "Anda sudah mencatat izin hari ini pukul 06:40." (izin/sakit sendiri sudah ada), "Absen masuk hari ini sudah dicatat Kepala Sekolah dengan status Izin.", "Hari ini Anda tercatat izin, jadi tidak perlu absen pulang.", dan untuk `POST /absensi/koreksi` jenis pulang "Absen masuk … tercatat izin, jadi tidak ada absen pulang.".
5. Tanpa perubahan kode: scheduler melewati peserta yang izin/sakit karena sudah punya absen masuk; penghapusan tidak hadir saat tanggal libur ditambah tidak menyentuhnya (status bukan `tidak_hadir`); foto izin dan sakit ikut dihapus setelah masa simpan. Koreksi absen masuk menjadi izin/sakit lewat `PATCH` tidak menghapus absen pulang yang sudah ada, sama seperti koreksi ke tidak hadir.
6. `POST /absensi/koreksi` jenis masuk menerima `hadir`, `terlambat`, `izin`, `sakit` (`tidak_hadir` tetap hanya dari scheduler); `keterangan` baris itu null karena alasannya ada di catatan koreksi. `PATCH /absensi/{id}/koreksi` menerima kelima status.
7. Rekap dan CSV: `izin` dan `sakit` diletakkan setelah `terlambat`. `tidak_absen_pulang` sekarang hanya menghitung absen masuk `hadir`/`terlambat` (sebelumnya semua selain `tidak_hadir`). Status pembantu ada di `StatusAbsensi::berhalangan()` dan `perluAbsenPulang()`; sebutan absensi di pesan dan notifikasi di `Absensi::namaAbsen()`.
8. Pulang lebih awal: "belum buka" dibandingkan per menit (10:59:59 masih lebih awal, 11:00 sudah biasa). Pemeriksaan jam terjadi sebelum pemeriksaan absen masuk, jadi absen pulang sebelum jam buka tanpa keterangan selalu mendapat pesan "Absen pulang baru bisa mulai pukul 11:00. Kalau perlu pulang lebih awal, tulis alasannya di keterangan.", juga kalau absen masuknya belum ada. Rekap tidak membedakan pulang lebih awal; tandanya terlihat di riwayat (`pulang_awal`).
9. `GET /absensi/hari-ini`: `pulang.boleh_lebih_awal` diletakkan setelah `absensi`; `pulang.terbuka` tetap false sebelum jam pulang buka.
10. Notifikasi lewat `NotifikasiDatabase` (queue, channel database) seperti notifikasi lain. `absensi_tercatat`: judul "Absen masuk tercatat" / "Izin tercatat" / "Absen pulang lebih awal tercatat"; pesan misalnya "Absen masuk Kamis, 1 Oktober 2026 pukul 07:20 tercatat dengan status Terlambat." atau "Izin Kamis, 1 Oktober 2026 pukul 07:20 tercatat. Keterangan: …". Juga dikirim ke Kepala Sekolah yang absen sendiri; tidak dikirim untuk absen yang ditolak atau tanda tidak hadir dari scheduler.
11. `absensi_dikoreksi`: judul "Absensi dikoreksi Kepala Sekolah" untuk `PATCH` dan "Absensi dicatat Kepala Sekolah" untuk `POST /absensi/koreksi` (dibedakan lewat `wasRecentlyCreated`); pesan misalnya "Kepala Sekolah mengoreksi absen masuk Rabu, 30 September 2026 menjadi Hadir. Catatan: …". Dikirim dari dalam transaksi `POST /absensi/koreksi`; dengan queue `database` job-nya ikut transaksi itu. Worker `queue:work` yang sudah berjalan perlu `php artisan queue:restart` setelah kode ini dipasang.
12. Rekap 1–3 bulan: `jumlah_bulan` integer 1–3 di `BulanAbsensiRequest` (dipakai rekap, ekspor, dan riwayat); rentang boleh melewati pergantian tahun. Riwayat tetap tanpa paginasi, paling banyak sekitar 186 baris. Respons rekap tidak menyertakan rentangnya karena FE sudah tahu dari parameter. Nama file ekspor satu bulan tidak berubah; beberapa bulan `rekap-absensi-2026-08-sampai-2026-10.csv`.
13. Data demo: pola 9 hari per peserta (izin, sakit, dan satu pola pulang lebih awal pukul 10.xx dengan keterangan).
14. `api.json` dibentuk dari database di `.env` (Scramble membaca tipe kolom dari database), jadi database lokal perlu `php artisan migrate` sebelum ekspor; tanpa itu `keterangan` dan `pulang_awal` tertulis `string`. Migration ini sudah dijalankan di database lokal `TK_TA8`.
15. A6 (flowchart absensi) tidak diubah. **Diubah di `be/rapikan-dokumentasi`:** flowchart A6 diperbarui mengikuti fitur ini.

### Absen pulang yang dicatat Kepala Sekolah (branch `be/absensi-pulang`, PR #10)

Diminta pemilik repo: guru yang lupa absen pulang dicatat Kepala Sekolah lewat `POST /absensi/koreksi` yang diperluas, tanpa endpoint baru. Kontrak ditulis ke Bagian A (A2.12, A3, A7 termasuk bentuk absensi) dan Bagian B (B6.14); yang di bawah ini diputuskan saat pengerjaan:

1. `jenis` opsional dengan bawaan `masuk`, jadi isian lama tanpa `jenis` tetap membuat absen masuk persis seperti sebelumnya. `KoreksiAbsensiBaruRequest` sekarang berdiri sendiri, bukan turunan `KoreksiAbsensiRequest`, karena `status()` bisa null. Di OpenAPI `status` tidak lagi tercantum wajib (wajib bersyarat tidak bisa ditulis di skema), jadi FE perlu mewajibkannya sendiri untuk absen masuk; `jenis` memakai skema `JenisAbsensi`.
2. Validasi `status`: `required_unless:jenis,pulang` ("Status wajib diisi untuk absen masuk.") dan `prohibited_if:jenis,pulang` ("Absen pulang tidak punya status. Kosongkan status."). `prohibited_if` menerima `status` kosong atau `null`, jadi yang ditolak untuk absen pulang hanya status yang terisi. `jenis` selain `masuk`/`pulang`, termasuk `null`, ditolak.
3. Urutan pemeriksaan absen pulang: peserta dan tanggal (sama dengan absen masuk), absen masuk tanggal itu ada, absen masuk itu bukan `tidak_hadir`, lalu absen pulang belum ada. Pesannya: "Absen masuk Nafi tanggal 16 Oktober 2026 belum tercatat. Catat absen masuknya dulu sebelum absen pulang.", "… tercatat tidak hadir. Koreksi absen masuknya menjadi hadir atau terlambat dulu sebelum absen pulang.", dan "Absen pulang Nafi tanggal 16 Oktober 2026 sudah tercatat." (tanpa arahan koreksi karena `PATCH` hanya untuk absen masuk). Absen masuk yang memenuhi syarat boleh dari absen sendiri atau dicatat Kepala Sekolah; keduanya diuji. **Diubah di `be/absensi-lanjutan`:** absen masuk `izin` atau `sakit` juga ditolak dengan pesannya sendiri.
4. Jam tidak diperiksa, sama seperti absen masuk: absen pulang hari ini bisa dicatat sebelum jam pulang buka. Setelah itu `POST /absensi` jenis pulang membalas "Absen pulang hari ini sudah dicatat Kepala Sekolah." (tanpa status, berbeda dari absen masuk yang menyebut statusnya).
5. Log: properti `jenis` ditambahkan ke semua log `absensi`/`dikoreksi`, juga dari `PATCH /absensi/{id}/koreksi` (selalu `masuk`); log lama tidak punya properti ini. Untuk absen pulang `sebelum` dan `sesudah` null dan deskripsinya "Mencatat absen pulang YYYY-MM-DD".
6. Pesan respons: "Absen pulang dicatat." atau "Absen masuk dicatat dengan status Hadir.", disusun dari jenis supaya `message` di OpenAPI tetap `string` biasa.
7. Rekap dan harian tanpa perubahan kode: baris absen pulang membuat hari itu tidak lagi dihitung `tidak_absen_pulang` (diuji), dan `GET /absensi/harian` menampilkannya di `pulang`.
8. **Belum ditangani:** absensi yang salah dicatat Kepala Sekolah tidak bisa dihapus. Absen masuk hanya bisa diubah statusnya lewat `PATCH`, absen pulang sama sekali tidak bisa diubah. Kalau dibutuhkan, perlu endpoint baru (belum diusulkan ke kontrak).
9. A6 (flowchart absensi) tidak diubah.

### Absensi harian dan absen masuk yang dicatat Kepala Sekolah (branch `be/absensi-harian`, PR #9)

Diminta pemilik repo setelah uji di HP: Kepala Sekolah butuh tampilan per tanggal, dan guru yang lupa absen padahal masuk diperbaiki Kepala Sekolah lewat koreksi, bukan diajukan guru. Kontrak ditulis ke Bagian A (A2.12, A3, A7) dan Bagian B (B4, B6.14); yang di bawah ini diputuskan saat pengerjaan:

1. `POST /absensi/koreksi` hanya untuk tanggal yang belum punya absen masuk, apa pun statusnya. Baris yang sudah ada (termasuk `tidak_hadir` dari scheduler) tetap diubah lewat `PATCH /absensi/{id}/koreksi`, yang tidak berubah. `status` hanya `hadir`/`terlambat` (di OpenAPI enum dua nilai, bukan `$ref` `StatusAbsensi`); `tidak_hadir` tetap hanya dibuat scheduler. `catatan` wajib, maksimal 500 karakter seperti koreksi biasa (`KoreksiAbsensiBaruRequest` turunan `KoreksiAbsensiRequest`). **Diubah kemudian:** `be/absensi-pulang` menambah `jenis` dan menjadikan `KoreksiAbsensiBaruRequest` berdiri sendiri; `be/absensi-lanjutan` menambah status `izin` dan `sakit`.
2. Urutan pemeriksaan: bentuk isian (`VALIDATION_ERROR`: `user_id` tidak ada, format tanggal, status, catatan), lalu `BUSINESS_RULE`: akun bukan peserta absensi aktif (wali murid, guru nonaktif, akun terhapus), tanggal setelah hari ini, sebelum `absensi.tanggal_mulai`, bukan hari kerja, tanggal libur, sudah ada absen masuk. Jam tidak diperiksa, jadi hari ini bisa dicatat kapan saja, termasuk sebelum jam masuk buka. Pesan menyebut tanggal, dan untuk baris yang sudah ada juga nama peserta: "Absen masuk Nur Aini, S.Pd. tanggal 1 Oktober 2026 sudah tercatat. Koreksi status absensi yang sudah ada."
3. Status akun dibaca saat koreksi, sama seperti scheduler (riwayat status tidak disimpan): guru yang sekarang nonaktif tidak bisa dicatat walau aktif pada tanggal itu. Tanggal pembuatan akun tidak diperiksa (scheduler memakainya supaya akun baru tidak ditandai tidak hadir untuk hari sebelum akunnya ada); Kepala Sekolah dianggap tahu guru itu sudah bekerja.
4. Baris baru: jenis `masuk`, `waktu`, koordinat, akurasi, jarak, dan foto kosong, `catatan_koreksi`/`dikoreksi_oleh`/`dikoreksi_at` terisi. Baris dan log aktivitas `absensi`/`dikoreksi` (bentuk properti sama dengan koreksi biasa, `sebelum: null`) ditulis dalam satu transaksi; penulisan log kedua jalur memakai `AbsensiService::catatKoreksi()`. Kalau scheduler atau absen peserta membuat baris di antara pengecekan dan penyimpanan, unique (user_id, tanggal, jenis) menolak dan balasannya `BUSINESS_RULE` dengan pesan "sudah tercatat" yang sama. Guru tidak dikirimi notifikasi. **Diubah di `be/absensi-lanjutan`:** peserta mendapat notifikasi `absensi_dikoreksi`, kecuali Kepala Sekolah mencatat absensinya sendiri.
5. Efek ke fitur lain tanpa perubahan kode: `absensi:tandai-tidak-hadir` melewati peserta itu karena sudah punya absen masuk; `scopeTidakHadirOtomatis` tidak mencakup baris ini (status bukan `tidak_hadir` dan `dikoreksi_at` terisi), jadi tanggal libur yang ditambah belakangan tidak menghapusnya; peserta bisa absen pulang di jam pulang (keputusan absensi nomor 8 di blok `be/absensi`). Keduanya dibuktikan test.
6. **Perlu ditinjau (ditanggapi di `be/absensi-pulang`: Kepala Sekolah sekarang bisa mencatat absen pulang, definisi rekap tetap):** rekap menghitung baris ini sebagai `hadir`/`terlambat`, dan `tidak_absen_pulang` ikut menghitung hari itu kalau tidak ada absen pulang. Untuk hari yang sudah lewat hampir pasti terhitung, karena peserta tidak bisa absen pulang tanpa absen masuk. Hal yang sama sudah terjadi untuk `tidak_hadir` yang dikoreksi menjadi hadir lewat `PATCH`. Definisi rekap tidak diubah; kalau hari dengan absen masuk tanpa waktu sebaiknya tidak dihitung, perlu keputusan dan perubahan kontrak rekap.
7. Pesan `POST /absensi` kalau absen masuk hari itu sudah ada tanpa waktu sekarang dibedakan: `tidak_hadir` tetap "Absen masuk hari ini sudah tercatat tidak hadir. Hubungi Kepala Sekolah untuk koreksi."; `hadir`/`terlambat` (dicatat lewat `POST /absensi/koreksi`, atau `tidak_hadir` yang sudah dikoreksi) menjadi "Absen masuk hari ini sudah dicatat Kepala Sekolah dengan status Hadir.". Sebelumnya kasus kedua juga mendapat pesan tidak hadir.
8. `GET /absensi/harian`: `tanggal` format `YYYY-MM-DD`, bawaan hari ini; tanggal setelah hari ini 422 `VALIDATION_ERROR` di field `tanggal` "Tanggal tidak boleh setelah hari ini." (berbeda dari `POST /absensi/koreksi` yang `BUSINESS_RULE`, sesuai kontrak). Tidak ada batas bawah: tanggal sebelum `tanggal_mulai`, hari libur, dan bukan hari kerja tetap menampilkan peserta dengan `masuk`/`pulang` null. Seperti rekap, peserta tidak disaring tanggal pembuatan akun.
9. Logika harian ada di `RekapAbsensiService::harian()`. Aturan peserta (guru dan Kepala Sekolah aktif, ditambah akun nonaktif yang punya absensi di rentang itu, urut nama) dipisah ke `peserta()` dan dipakai rekap dan harian. Jumlah query tetap 4 berapa pun pesertanya (absensi dan pengoreksinya, akun dan profil guru), dibuktikan test yang menghitung query. `hari_kerja`, `tanggal_libur`, `tanggal_mulai` dihitung di controller dengan cara yang sama seperti `GET /absensi/hari-ini`.
10. Atribut validasi `user_id` diberi nama "peserta" di `lang/id/validation.php`; ini juga mengubah pesan `GET /absensi?user_id=` yang tidak valid ("Peserta yang dipilih tidak valid.").
11. A6 (flowchart absensi) tidak diubah.

### Absensi guru dan Kepala Sekolah (branch `be/absensi`, PR #8)

Fitur dan kontraknya diminta pemilik repo dan sudah ditulis ke Bagian A dan B; yang di bawah ini diputuskan saat pengerjaan:

1. Aturan absensi disimpan di tabel `pengaturan` sebagai grup baru `absensi` (8 kunci, A4), dibaca dan diubah lewat `GET /pengaturan?grup=absensi` dan `PUT /pengaturan` yang sudah ada dan memang hanya untuk Kepala Sekolah. Tidak ada tabel atau endpoint pengaturan baru. Hari kerja disimpan sebagai nomor hari ISO (1 = Senin sampai 7 = Minggu), jam sebagai teks `HH:MM`.
2. Nilai bawaan (`App\Support\AturanAbsensi::BAWAAN`): radius 100 m, batas akurasi 100 m, masa simpan foto 6 bulan (ketiganya dari permintaan); jam masuk 06:30, batas terlambat 07:15, tutup 09:00; jam pulang 11:00–15:00; hari kerja Senin–Sabtu; tanpa tanggal libur; `absensi.lokasi` null. Jam dan hari kerja bawaan adalah tebakan dan perlu disesuaikan Kepala Sekolah. Selama `absensi.lokasi` null, semua absen ditolak dengan pesan untuk mengisi pengaturan.
3. Migration data `2026_10_01_100001_isi_pengaturan_absensi` mengisi kedelapan kunci itu (tanpa menimpa yang sudah ada), supaya database yang sudah berjalan cukup `php artisan migrate`. `PengaturanSeeder` memuat nilai yang sama dari konstanta yang sama. Akibatnya setiap test sekarang berangkat dengan 8 baris `pengaturan`.
4. Batas isian: radius 10–5000 m, batas akurasi 5–1000 m, masa simpan foto 1–60 bulan, paling banyak 366 tanggal libur. Jam masuk harus berurutan (buka ≤ batas terlambat ≤ tutup, tutup setelah buka) dan jam pulang tutup setelah buka; diperiksa terhadap gabungan nilai tersimpan dan nilai baru. Jam pulang tidak diwajibkan setelah jam masuk tutup.
5. Satu baris `absensi` per peserta, tanggal, dan jenis. `status` hanya untuk jenis `masuk` (null untuk pulang). Baris `tidak_hadir` dari scheduler tidak punya waktu, koordinat, dan foto. `StatusAbsensi` hanya `hadir`, `terlambat`, `tidak_hadir` sesuai permintaan; tidak ada `izin`/`sakit`. Ketidakhadiran yang beralasan saat ini hanya bisa dicatat di catatan koreksi. **Diubah di `be/absensi-lanjutan`:** `izin` dan `sakit` ditambahkan dan dicatat peserta sendiri dengan keterangan dan foto.
6. Jam dibandingkan per menit sebagai teks `HH:MM` dengan jam server: absen pukul 07:15:40 masih `hadir` untuk batas 07:15, dan jam masuk yang tutup 09:00 masih menerima absen sampai 09:00:59. Scheduler baru menandai tidak hadir mulai 09:01.
7. Urutan pemeriksaan `POST /absensi`: lokasi sekolah sudah diatur, hari kerja, tanggal libur, jam, absen pulang butuh absen masuk, belum absen jenis itu, akurasi, jarak. Semua penolakan aturan `BUSINESS_RULE` dengan pesan yang menyebut angka (jarak, radius, akurasi, jam); bentuk isian (jenis, koordinat, foto) `VALIDATION_ERROR`. Foto baru disimpan setelah semua pemeriksaan lolos, dan dihapus lagi kalau penyimpanan baris gagal (termasuk karena unique index pada dua permintaan bersamaan). **Diubah di `be/absensi-lanjutan`:** izin dan sakit melewati pemeriksaan lokasi, akurasi, dan jarak, dan absen pulang sebelum jam pulang buka diterima kalau ada keterangan.
8. Absen pulang ditolak kalau absen masuk hari itu berstatus `tidak_hadir`. Setelah Kepala Sekolah mengoreksinya menjadi `hadir`/`terlambat`, absen pulang bisa dilakukan selama jam pulang masih terbuka.
9. Foto absensi tidak memakai signed URL `GET /media/{token}` seperti file private lain, karena permintaannya "endpoint yang hanya bisa diakses pemiliknya dan Kepala Sekolah": siapa pun yang memegang signed URL bisa membukanya selama 30 menit. `GET /absensi/{id}/foto` memakai `auth:sanctum` + `AbsensiPolicy`; guru lain mendapat 404 (B4), wali murid 403 dari middleware role. Resource hanya mengirim `ada_foto`. Foto diproses `MediaService::simpanGambar()` (maksimal lebar 1600 px, JPEG, EXIF dibuang).
10. Rate limit `absen` 10/menit per user (angka tidak disebut di permintaan), dihitung untuk setiap percobaan termasuk yang ditolak, di atas limiter `api`.
11. `absensi:tandai-tidak-hadir` dijadwalkan tiap 10 menit, bukan pada jam tetap, karena jam masuk tutup bisa diubah Kepala Sekolah kapan saja. Command memeriksa sendiri hari kerja, tanggal libur, dan jam tutup, dan aman dijalankan berulang: peserta yang sudah punya baris absen masuk dilewati, `firstOrCreate` dan unique index menjaga sisanya. **Tambahan setelah review (diminta pemilik repo):** setiap kali berjalan, command juga mengisi susulan hari kerja yang terlewat sampai 7 hari ke belakang (`AbsensiService::HARI_SUSULAN`), misalnya setelah scheduler mati. Yang diputuskan saat pengerjaan:
    - Jangkauannya hari ini ditambah 7 hari kalender sebelumnya; hari ke-8 dan yang lebih lama tidak disentuh. Hari ini baru dihitung setelah jam masuk tutup; hari sebelumnya selalu dianggap sudah tutup, jadi susulan tetap berjalan walau command dipanggil pagi hari.
    - Hari kerja, tanggal libur, dan jam tutup untuk hari yang lewat dibaca dari pengaturan saat command berjalan, karena riwayat pengaturan tidak disimpan. Mengubah hari kerja atau menghapus tanggal libur yang jatuh dalam 7 hari terakhir membuat hari itu ikut diisi; menambah tanggal libur belakangan menghapus tanda tidak hadir otomatis pada tanggal itu (nomor 19).
    - "Peserta yang saat itu aktif" = akun yang aktif saat command berjalan dan sudah dibuat sebelum jam masuk tutup pada hari yang diisi. Riwayat status akun tidak disimpan: guru yang nonaktif pada hari itu lalu diaktifkan kembali ikut ditandai untuk hari tersebut, dan guru yang aktif pada hari itu tetapi sekarang nonaktif tidak ditandai. Kepala Sekolah bisa mengoreksi yang pertama.
    - Susulan tidak pernah mundur melewati `absensi.tanggal_mulai` (nomor 18), jadi hari-hari sebelum fitur ini dipasang tidak ditandai.
    - Keluaran command sekarang menghitung baris, bukan peserta: "N absensi tidak hadir dicatat."
12. `absensi:hapus-foto-lama` (harian 01:00) memakai `tanggal` absensi: foto dengan tanggal lebih lama dari hari ini dikurangi masa simpan dihapus dan `foto_path` dikosongkan.
13. Koreksi hanya untuk baris absen masuk yang sudah ada dan menolak status yang sama. Kepala Sekolah belum bisa membuat absensi untuk hari yang tidak punya baris (misalnya sebelum scheduler berjalan, atau hari yang bukan hari kerja). **Diubah di `be/absensi-harian`:** untuk hari kerja yang tidak setelah hari ini, absen masuk tanpa baris dicatat lewat `POST /absensi/koreksi`; hari yang bukan hari kerja atau libur tetap tidak bisa. Selain `dikoreksi_oleh`/`dikoreksi_at` di baris absensi, koreksi dicatat di log aktivitas `absensi`/`dikoreksi` (status sebelum dan sesudah, catatan), sehingga riwayat koreksi berulang tidak hilang. Guru tidak dikirimi notifikasi. **Diubah di `be/absensi-lanjutan`:** peserta mendapat notifikasi `absensi_dikoreksi`.
14. `GET /absensi` mengembalikan baris absensi mentah (masuk dan pulang terpisah) satu bulan tanpa paginasi, paling banyak 62 baris; FE yang mengelompokkan per hari. **Diubah di `be/absensi-lanjutan`:** `jumlah_bulan` (1–3) memperluas rentangnya, paling banyak sekitar 186 baris. Endpoint yang sama dipakai riwayat pribadi dan detail per hari di rekap (`user_id`, hanya Kepala Sekolah).
15. Rekap memuat guru dan Kepala Sekolah yang aktif walau belum punya absensi, ditambah akun nonaktif yang punya absensi di bulan itu. `tidak_absen_pulang` baru dihitung setelah jam pulang hari itu tutup. Ekspor CSV berpemisah koma dengan BOM UTF-8 supaya terbaca di Excel; tidak memakai `maatwebsite/excel` karena isinya satu tabel kecil. **Diubah di `be/absensi-lanjutan`:** rentang 1–3 bulan, kolom `izin` dan `sakit`, dan `tidak_absen_pulang` hanya dari absen masuk hadir atau terlambat.
16. Kepala Sekolah ikut absen dan ikut ditandai tidak hadir, sesuai permintaan "guru aktif dan kepala sekolah".
17. `DemoSeeder` menambah `AbsensiDemoSeeder`: titik sekolah fiktif di Semarang dan absensi 14 hari terakhir tanpa hari ini; foto contoh hanya untuk tiga hari terakhir. `absensi.tanggal_mulai` data demo dimundurkan 14 hari supaya sesuai dengan absensi contohnya.
18. **Tambahan setelah review (diminta pemilik repo): tanggal mulai absensi.** Kunci baru `absensi.tanggal_mulai` (date, wajib). Migration `2026_10_01_100002_isi_tanggal_mulai_absensi` mengisinya dengan tanggal migration dijalankan tanpa menimpa nilai yang ada; `PengaturanSeeder` memuat hal yang sama. Yang diputuskan saat pengerjaan:
    - Kunci ini tidak masuk `AturanAbsensi::BAWAAN` karena nilai awalnya bukan nilai tetap. Kalau barisnya sampai tidak ada, absensi dianggap tanpa batas mulai.
    - Tanggal mulai itu sendiri sudah berlaku: absen diterima dan scheduler menandai tidak hadir mulai tanggal tersebut. Sebelum itu `POST /absensi` membalas `BUSINESS_RULE` "Absensi baru berlaku mulai 5 Oktober 2026." dan diperiksa lebih dulu daripada hari kerja.
    - `GET /absensi/hari-ini` mendapat field `tanggal_mulai`; `terbuka` false sebelum tanggal itu. `hari_kerja` tidak berubah arti.
    - Memundurkan tanggal mulai ke masa lalu membuat scheduler mengisi susulan untuk hari kerja di antara tanggal baru dan hari ini, paling jauh 7 hari. Memajukannya tidak menghapus baris yang sudah ada.
    - Karena nilai bawaannya tanggal migration, test absensi yang mengatur waktu mengisi `tanggal_mulai` sendiri (`aturAbsensi()`), supaya tidak bergantung pada tanggal test dijalankan.
19. **Tambahan setelah review (diminta pemilik repo): tanggal libur yang ditambah belakangan.** Saat `PUT /pengaturan` menambah tanggal ke `absensi.tanggal_libur`, baris `Absensi::scopeTidakHadirOtomatis` pada tanggal itu dihapus: jenis masuk, status `tidak_hadir`, tanpa waktu, tanpa foto, dan `dikoreksi_at` kosong. Yang diputuskan saat pengerjaan:
    - Hanya tanggal yang baru masuk daftar yang dibersihkan (selisih dengan daftar tersimpan), bukan seluruh daftar setiap kali disimpan.
    - Tidak disentuh: absen sungguhan (punya waktu dan foto) termasuk absen pulang, baris tidak hadir otomatis yang sudah dikoreksi walau statusnya tetap tidak hadir, dan absen sungguhan yang dikoreksi menjadi tidak hadir (masih punya waktu).
    - Absen sungguhan yang fotonya sudah dihapus setelah masa simpan tetap aman karena masih punya waktu.
    - Log aktivitas `absensi`/`tidak_hadir_dihapus` berisi daftar tanggal libur baru dan jumlah baris, hanya ditulis kalau ada yang dihapus. Baris dihapus permanen; menghapus tanggal itu lagi dari daftar libur tidak mengembalikannya, tetapi scheduler akan menandai ulang kalau tanggalnya masih dalam 7 hari terakhir.
    - Penghapusan dilakukan di `PengaturanService`, bukan `AbsensiService`, karena `AbsensiService` sudah bergantung pada `PengaturanService`.
20. **Disetujui pemilik repo (17 Oktober 2026): guru yang diaktifkan kembali setelah jam masuk tutup.** Guru itu tetap ditandai `tidak_hadir` untuk hari itu pada putaran `absensi:tandai-tidak-hadir` berikutnya, karena status akun dibaca saat command berjalan (nomor 11) dan akunnya dibuat sebelum jam tutup. Perilaku ini dibiarkan; Kepala Sekolah mengoreksinya lewat tab Harian (`GET /absensi/harian`, lalu `PATCH /absensi/{id}/koreksi`).

### Login Google staff dan guru tanpa pendaftaran mandiri (branch `be/login-google-staff`, PR #7)

Perubahan kontrak diminta pemilik repo dan sudah ditulis ke Bagian A dan B; yang di bawah ini diputuskan saat pengerjaan:

1. Verifikasi ID token memakai `firebase/php-jwt` 7.2.1 (dirawat tim googleapis, dipakai juga oleh `google/auth`). `google/auth` sempat dicoba: `AccessToken::verify()` butuh `phpseclib/phpseclib` tambahan dan mengunduh kunci publik Google di setiap request karena cache bawaannya hanya di memori. Tanda tangan, `exp`, `nbf`, dan `iat` diperiksa library; `iss` (`accounts.google.com` atau `https://accounts.google.com`), `aud` = `GOOGLE_CLIENT_ID`, keberadaan `exp`/`sub`/`email`, dan `email_verified === true` diperiksa `GoogleIdTokenVerifier`. Kunci publik dari `https://www.googleapis.com/oauth2/v3/certs` disimpan di cache Laravel (`google:kunci-publik`) selama `max-age` dari Google (bawaan 1 jam), unduhan dibatasi 5 detik. Tidak ada toleransi selisih jam (`JWT::$leeway` 0).
2. Balasan `POST /auth/staff/google`: token tidak sah (tanda tangan, `aud`, `iss`, kedaluwarsa, bukan JWT) → 422 di `credential` "Login Google tidak valid atau sudah kedaluwarsa. …"; email belum terverifikasi → 422 dengan pesan sendiri; email tidak terdaftar (termasuk email milik akun wali) → 422 "Akun Google ini tidak terdaftar sebagai guru atau Kepala Sekolah. …", selalu sama; `sub` berbeda dari yang tersimpan, atau `sub` itu sudah terikat ke akun lain (termasuk yang di-soft delete) → 422 "Email ini sudah terhubung dengan akun Google lain. …"; akun nonaktif → 403 `ACCOUNT_INACTIVE` tanpa menyimpan `sub`. Urutan: verifikasi token, email terverifikasi, cari akun, cek `sub`, cek status, simpan `sub`.
3. `GOOGLE_CLIENT_ID` kosong atau kunci publik Google gagal diunduh → 503 `SERVER_ERROR` lewat `LayananTidakTersediaException` (penyebab teknis tercatat di log). Kelas ini menggantikan `LayananBelumDikonfigurasiException` yang dihapus di `be/login-nis`, dengan nama yang juga mencakup gangguan layanan luar.
4. Limiter `login-google` 10/menit per IP saja, karena email baru diketahui setelah token diverifikasi.
5. Selain yang diminta, ikut dihapus karena tidak lagi punya jalur: status `ditolak` dan kode `ACCOUNT_REJECTED` (StatusAkun sekarang `aktif`, `nonaktif`), jenis notifikasi `guru_baru`, `tertunda.guru_pending` di dashboard Kepala Sekolah, dan kolom `guru.disetujui_oleh`, `disetujui_at`, `alasan_penolakan` (riwayat persetujuan lama tetap di log aktivitas `guru`). `GuruResource` tidak lagi memuat ketiga kolom itu dan `password_awal`.
6. Migration data `2026_09_30_100001`: akun berstatus `pending`/`ditolak` dijadikan `nonaktif` (tidak dihapus, profil guru tetap) dan tokennya dicabut, supaya Kepala Sekolah bisa mengaktifkannya lewat `PATCH /guru/{id}/status` kalau orangnya memang guru. Password dan `remember_token` semua guru dikosongkan, token reset password milik email guru dihapus, email Kepala Sekolah dan guru dijadikan huruf kecil, dan notifikasi `GuruBaruNotification` dihapus (jenis `guru_baru` tidak ada lagi di enum sehingga `GET /notifikasi` akan gagal membacanya). Id akun yang dinonaktifkan dicatat di `storage/logs/laravel.log`. `down()` sengaja kosong: status asal dan hash password tidak disimpan.
7. `PUT /auth/password` diberi `role:super_admin,wali_murid`; guru mendapat 403 `FORBIDDEN`. Route ini keluar dari daftar route bersama di `AksesSilangRoleTest`.
8. Email disimpan huruf kecil lewat mutator `User::email()` dan dinormalkan di request (`MenormalkanEmail`: `POST/PUT /guru`, login password, lupa dan reset password), sehingga unik tanpa membedakan huruf besar juga di SQLite. `SuperAdminSeeder` ikut menormalkan `SUPERADMIN_EMAIL`.
9. `PUT /guru/{id}` yang mengganti email mengosongkan `google_sub`. **Tambahan setelah review:** `POST /guru/{id}/reset-google` (SA) mengosongkan `google_sub` tanpa mengganti email, misalnya untuk guru yang membuat ulang akun Google dengan email yang sama. Ditolak `BUSINESS_RULE` kalau guru belum terhubung; semua token guru dicabut dalam transaksi yang sama (diminta pemilik repo setelah review, karena sesi itu dibuat lewat akun Google yang tautannya dilepas); dicatat di log aktivitas `akun` event `google_direset` (pelaku dan waktu dari `causer` dan `created_at`). Data guru memuat `terhubung_google` (bool) untuk FE; nilai `sub` tidak dikirim. Endpoint ini juga berlaku untuk profil guru milik Kepala Sekolah.
10. `POST /guru` membalas pesan "Akun guru … dibuat. Guru bisa masuk dengan akun Google …" dan tidak mengirim email. Pembuatan guru tidak dicatat di log aktivitas (sama seperti sebelumnya).
11. `UserFactory` bawaan (role guru) tanpa password; state `superAdmin()` dan `waliMurid()` memakai password `password`. `DemoSeeder`: 6 guru aktif tanpa password dan 1 guru nonaktif (`fitri.handayani@guru.tkta8.test`); dua guru pending dihapus dari data demo.

### Login staff dan wali murid terpisah (branch `be/login-terpisah`, PR #4)

Perubahan path diminta pemilik repo; detail di bawah diputuskan saat pengerjaan:

1. Path mengikuti prefix yang sudah ada: `POST /api/v1/auth/staff/login` dan `POST /api/v1/auth/wali/login` (permintaan menulis `/api/auth/...` tanpa `v1`). `POST /auth/login` dan `POST /auth/login-wali` dihapus, tidak di-deprecate, karena API belum dipakai di luar lokal dan FE memang harus diperbarui untuk halaman login yang terpisah. Request ke path lama sekarang 404 `NOT_FOUND`.
2. Body tidak berubah: staff `{ email, password, perangkat? }`, wali `{ username, password, perangkat? }` dengan `username` = NIS anak. Role dikirim lewat `user.role` yang sudah ada di respons; tidak ada field `role` tambahan di tingkat atas supaya bentuk `{ token, user }` tetap sama dengan `GET /auth/me`.
3. Sebelum branch ini, kedua endpoint sudah menolak role yang salah dengan pesan yang sama seperti kredensial salah (query dibatasi role, jadi akun role lain diperlakukan seperti tidak terdaftar). Yang ditambahkan hanya test yang membandingkan seluruh JSON balasan role salah dengan balasan password salah.
4. Limiter `login` diganti `login-staff`: 3/menit per email + IP dan 10/menit per IP. `login-wali`: 5/menit per NIS + IP dan 20/menit per IP. Batas per IP wali lebih longgar karena banyak wali bisa berbagi satu IP (wifi sekolah, NAT operator seluler); staff hanya belasan orang. Kedua batas dihitung untuk setiap percobaan, termasuk yang berhasil. Kunci per akun dan per IP diberi awalan berbeda (`akun:`, `ip:`) karena `ThrottleRequests` menggabungkan nama limiter dengan kunci.
5. Pesan 429 tetap dari `ApiExceptionRenderer` ("Terlalu banyak percobaan. Coba lagi dalam N detik.") dengan header `Retry-After`. `ResponsErrorRouteExtension` sekarang menulis header `Retry-After` (integer, wajib) di setiap respons 429 OpenAPI; karena semua route memakai `throttle:api`, header ini muncul di semua operasi (sebab utama `api.json` bertambah ±1.200 baris).
6. Otorisasi per role tidak diubah: semua route khusus staff sudah memakai `role:` atau `can:kelola-keuangan`, dan route khusus wali memakai `role:wali_murid`. Test baru `AksesSilangRoleTest` mengunci daftar route login tanpa `role:`/`can:` ke 26 route bersama yang memang dipakai semua role dengan data yang di-scope; route baru yang lupa dibatasi akan membuat test itu gagal.
7. Nama kode ikut diganti supaya sesuai path: `LoginRequest` → `LoginStaffRequest` (skema OpenAPI ikut berganti nama), `AuthController::login` → `loginStaff` (operationId `auth.loginStaff`), `AuthService::loginEmail` → `loginStaff`.
8. Bagian A `PROMPT_BE_TK.md` (A7 Auth) berubah, jadi Bagian A `PROMPT_FE_TK.md` belum identik sampai disalin di repo FE. A6 (flowchart `/login` → pilih jenis pengguna) tidak diubah karena menggambarkan halaman FE.

### Login wali dengan NIS (branch `be/login-nis`)

Perubahan kontrak dan skema sudah disetujui pemilik repo; yang di bawah ini detail yang diputuskan saat pengerjaan dan sudah ditulis ke Bagian A. Nomor 1–14 disetujui lebih dulu; sisanya dianggap disetujui setelah fitur di-merge dan dipakai:

1. Akun wali otomatis dari `POST /murid` memakai hubungan `wali`, karena body `POST /murid` tidak punya field hubungan. Kepala Sekolah mengubahnya lewat `PATCH /murid/{id}/wali/{wali_murid_id}`. Pembuatan akun ada di transaksi yang sama dengan pembuatan murid; kalau akun gagal dibuat, murid juga batal. Log `akun`/`dibuat` (properti `murid_id`, `username`).
2. "Akun otomatis yang belum pernah dipakai" = akun dengan username sama dengan NIS anak itu, `wajib_ganti_password = true`, dan hanya tertaut ke anak itu. Syarat terakhir mencegah akun keluarga yang password-nya direset Kepala Sekolah (sehingga `wajib_ganti_password` kembali true) ikut dinonaktifkan. Penonaktifan mencabut semua token dan dicatat di log `akun`/`dinonaktifkan`.
3. `DELETE /murid/{id}` (hanya untuk salah input) ikut menonaktifkan akun otomatis murid itu kalau belum pernah dipakai, supaya tidak ada akun menganggur dengan password tanggal lahir. Tidak diminta eksplisit.
4. Tambah anak: NIS tidak terdaftar dan tanggal lahir salah dibalas pesan yang sama di field `nis`, supaya percobaan tidak bisa memastikan NIS mana yang ada. NIS dinormalkan seperti username login. Anak berstatus selain `aktif` ditolak `BUSINESS_RULE`. Wali yang menambahkan menjadi kontak utama kalau anak tidak punya wali lain setelah akun otomatisnya dilepas. Notifikasi `anak_tertaut` tetap dikirim ke Kepala Sekolah dan wali lain yang masih tertaut (akun otomatis yang dinonaktifkan tidak). Log `wali`/`tertaut`.
5. Reset password: anak acuan dipilih dari anak yang wali itu jadi kontak utamanya, didahulukan yang NIS-nya sama dengan username, lalu yang paling awal tertaut. Wali yang bukan kontak utama anak mana pun ditolak `BUSINESS_RULE`. Status akun tidak diubah (akun nonaktif tetap nonaktif). Respons memakai bentuk daftar wali murid. Log `akun`/`password_direset` (properti `murid_id`).
6. `PUT /auth/password` untuk wali tetap meminta `current_password` (password awal = tanggal lahir yang wali ketahui). Tanggal lahir dicek terhadap semua anak yang tertaut. `Password::defaults()` (huruf dan angka) sudah menolak password yang hanya berisi angka, jadi untuk tanggal lahir kedua pesan muncul bersamaan; aturan tanggal lahir tetap dipasang supaya tidak bergantung pada aturan umum itu.
7. `PUT /auth/profil` ikut ditolak `PASSWORD_WAJIB_DIGANTI` karena bukan salah satu dari tiga endpoint yang dikecualikan. Guru dan Kepala Sekolah selalu `wajib_ganti_password = false`; `password_awal` dari `POST /guru` tidak mengubah itu.
8. Bentuk data: `username` dan `wajib_ganti_password` ditambahkan ke `user` di respons auth dan ke `user` di data wali murid (`AkunResource`); `email` menjadi nullable di keduanya. `wali[]` di detail murid mendapat `username`. `wali` di detail pendaftaran menjadi `{ id, nama, username, no_hp } | null`: `email` diganti `username` karena wali tidak punya email, dan `null` untuk pendaftaran tanpa login yang belum diterima.
9. PPDB tanpa login: `POST /public/pendaftaran` dan `GET /public/pendaftaran/status` membalas bentuk ringkas yang sama (`PendaftaranPublikResource`: `kode, status, nama_panggilan, tingkat_tujuan, tahun_ajaran, catatan, diproses_at, created_at`), tanpa NIK, alamat, dokumen, dan NIS. NIS tidak ditampilkan walau sudah diterima: kode pendaftaran berurutan dan tanggal lahir sudah cukup untuk login dengan password awal, jadi NIS hanya disampaikan lewat kartu akun dari sekolah. Kode dinormalkan ke huruf besar. Kode atau tanggal lahir yang tidak cocok dibalas 404 `NOT_FOUND` dengan pesan umum "Data tidak ditemukan.".
10. Rate limit `status-pendaftaran` 10/menit per IP ditambahkan walau tidak diminta, karena kode pendaftaran berurutan dan tanggal lahir anak hanya berkisar satu-dua tahun.
11. Rate limit `pendaftaran-publik` 3/jam per IP memakai middleware throttle, jadi permintaan yang gagal validasi (misalnya file terlalu besar) ikut terhitung. Kalau ingin hanya pendaftaran yang berhasil yang dihitung, limiter harus dipindah ke service.
12. Pendaftar tanpa login yang diterima: nomor HP dari formulir disalin ke akun wali, nama akun tetap "Wali <nama panggilan>" (tidak memakai nama ayah/ibu dari formulir), dan `pendaftaran.wali_murid_id` diisi akun baru sehingga pendaftaran itu terlihat di `GET /pendaftaran` akun tersebut. Notifikasi `pendaftaran_diproses` (diterima) dikirim ke akun baru dan terlihat setelah login pertama. Verifikasi dan penolakan pendaftar tanpa login tidak mengirim notifikasi.
13. Kartu akun: ditolak `BUSINESS_RULE` kalau tidak ada akun wali aktif dengan username NIS itu (misalnya adik yang akun otomatisnya sudah dinonaktifkan karena ditambahkan ke akun kakaknya). Kartu tetap bisa diunduh setelah wali mengganti password; isinya tetap "password awal". Alamat website = `FRONTEND_URL` + `/login`. Kelas kosong ditulis "Belum ada kelas". Ukuran A6 tegak, satu halaman.
14. `PUT /wali/profil`: `nama` dan `no_hp` wajib di setiap permintaan (tidak lagi boleh sebagian). `alamat`, `pekerjaan`, dan `nik` opsional; yang tidak dikirim tidak berubah, `null` mengosongkan (sebelumnya alamat dan pekerjaan tidak bisa dikosongkan). `PUT /wali-murid/{id}` oleh Kepala Sekolah tidak berubah.
15. Login wali: username dinormalkan (huruf besar, spasi dibuang). Akun guru yang kebetulan punya username tetap tidak bisa lewat `login-wali`. NIS salah dan password salah memberi pesan yang sama di field `username` ("NIS atau password salah.").
16. `LayananBelumDikonfigurasiException` dihapus karena hanya dipakai verifikasi Google. `GET /wali-murid` `search` juga mencari username.
17. A5 tidak diubah karena tidak ada enum baru; kode error `PASSWORD_WAJIB_DIGANTI` ditulis di daftar kode error A7. A4 ikut diperbarui (kolom `users`, `murid`, `pendaftaran`) walau tidak disebut di permintaan, karena skemanya berubah.
18. Hal yang belum ditangani: (a) akun wali lama hasil login Google tidak punya username sehingga tidak bisa login; tidak ada migrasi data karena belum dipakai di luar lokal. (b) Murid yang sudah ada sebelum migration tidak dibuatkan akun otomatis; tidak ada command untuk itu. (c) **Selesai** (lihat nomor 20). (d) Password awal berupa tanggal lahir mudah ditebak orang yang mengenal keluarga; pengamannya hanya rate limit per IP+username dan kewajiban ganti password.
19. `down()` migration `tambah_username_ke_users_table` gagal kalau sudah ada akun tanpa email (email kembali NOT NULL), dan `down()` `ubah_wali_murid_id_pendaftaran_nullable` gagal kalau ada pendaftaran tanpa wali. Keduanya sudah dicoba di database tanpa data seperti itu.
20. Permintaan pemilik repo setelah review: kalau `tanggal_lahir` murid berubah lewat `PUT /murid/{id}`, password akun otomatisnya ikut diganti ke tanggal lahir baru, dengan syarat "belum pernah dipakai" yang sama seperti nomor 2 (username = NIS, masih wajib ganti password, hanya tertaut ke murid itu). Akun keluarga yang direset dan tertaut ke beberapa anak tidak diubah; Kepala Sekolah mereset ulang kalau perlu. Password ikut berubah di transaksi yang sama dengan data murid, token tidak dicabut (akun belum pernah dipakai), dan dicatat di log `akun`/`password_disesuaikan` (properti `murid_id`). Ditulis di B6.8 dan B7; Bagian A tidak berubah karena bentuk request dan respons tetap.

### Revisi setelah review audit dashboard (branch `be/revisi-audit`)

Dua keputusan audit diubah pemilik repo; kontraknya sudah di Bagian A.

1. Migration `2026_09_27_100000_ubah_unique_tagihan_periode_aktif.php` dihapus, bukan dibalik dengan migration baru, karena branch ini belum di-merge ke `main` dan belum pernah dijalankan di luar laptop. Unique (murid_id, jenis_tagihan_id, periode) bawaan Fase 2 sudah persis menjaga aturan baru: satu tagihan bulanan per murid, jenis, dan periode, termasuk yang dibatalkan. Database lokal yang sempat menjalankan migration itu perlu `migrate:rollback --step=1` sebelum menarik commit ini, atau `migrate:fresh`.
2. `POST /tagihan/{id}/aktifkan`: status menjadi `terlambat` kalau `jatuh_tempo` sebelum hari ini, selain itu `belum_bayar`. `catatan` (berisi alasan pembatalan) tidak diubah; alasan pembatalan tetap ada di log. Wali tidak diberi notifikasi, termasuk kalau tagihan langsung `terlambat` (`tagihan:tandai-terlambat` hanya memproses `belum_bayar`). Pengecekan tagihan aktif lain praktis hanya berlaku untuk tagihan sekali bayar (periode null, tidak dijaga unique index), karena tagihan bulanan dengan periode sama tidak mungkin dua. Log `tagihan`/`diaktifkan` berisi status baru.
3. Field wajib di OpenAPI tanpa `allOf`: Resource tidak lagi memakai `whenLoaded`/`whenCounted` untuk relasi yang selalu dimuat, jadi Scramble menuliskannya wajib. Bentuk detail yang punya field tambahan dipisah ke kelas turunan dengan skema sendiri: `TagihanDetailResource` (tambah `pembayaran`, `rekening`), `MuridDetailResource` (`wali`), `KelasDetailResource` (`murid`), `RaporDetailResource` (`detail`), `PendaftaranDetailResource` (`wali`, `dokumen`), `WaliMuridDetailResource` (`anak`), `GaleriAlbumDetailResource` (`foto`). Riwayat pembayaran di detail tagihan memakai `RiwayatPembayaranResource` (tanpa `tagihan`); `PembayaranResource` = riwayat + `tagihan`. `withoutEagerLoadAnalysis()` tetap dipasang supaya `whenLoaded` baru tidak memunculkan `allOf` lagi. Yang tetap opsional hanya field yang bergantung role atau satu respons: `kode_tautan`/`kode_tautan_expired_at` murid, `catatan_revisi` rapor, `kelas`/`murid` pengumuman, `password_awal` guru. Relasi yang lupa dimuat langsung ketahuan di test karena `preventLazyLoading` aktif di luar production.
4. Perubahan JSON yang menyertai nomor 3 (semua penambahan atau urutan): `tagihan` di pembayaran pindah ke akhir objek; `PATCH /wali-murid/{id}/status` sekarang juga memuat `jumlah_anak`; `landing.hero` dan item `landing.program`/`landing.fasilitas`/`landing.keunggulan` di `GET /pengaturan` dan `GET /public/profil` selalu memuat semua field-nya (null kalau belum diisi), sehingga `@response` `GET /public/profil` tidak lagi punya field opsional; `hubungan` dan `is_kontak_utama` di data anak wali selalu ada (semua pemakaian `AnakWaliResource` memuat murid lewat relasi wali). Nama skema detail berubah, jadi tipe di FE perlu digenerate ulang.
5. Pengecekan di `KesesuaianDokumentasiTest` (helper `catatFieldSelaluAda()` di `tests/Pest.php`): untuk setiap objek respons dicatat field yang muncul di semua pengamatan. Skema komponen (`$ref`) digabung per nama komponen di semua endpoint dan role, karena satu skema hanya boleh mewajibkan field yang selalu ada di semua pemakaiannya; objek inline digabung per jalur. Objek berkunci bebas (pengaturan per grup) dilewati. Sudah dicoba gagal dengan mengembalikan `whenLoaded` di `GuruResource`.

### Revisi audit dashboard FE Fase 3 (branch `be/revisi-audit`)

Disetujui kecuali nomor 1 dan 10, yang direvisi di blok sebelumnya.

1. **Revisi:** tagihan yang dibatalkan tidak dibuat ulang oleh generate (terjadwal maupun manual) dan dipulihkan lewat `POST /tagihan/{id}/aktifkan`. Unique index kembali (murid_id, jenis_tagihan_id, periode); kolom `periode_aktif` tidak dipakai lagi (lihat revisi setelah review nomor 1).
2. `PUT /tagihan/{id}`: field boleh sebagian. Potongan maksimal nominal; potongan sebesar nominal membuat tagihan langsung `lunas` (sama dengan keringanan penuh saat generate). Jatuh tempo yang tidak berubah boleh sudah lewat, jatuh tempo baru minimal hari ini. Tagihan `terlambat` yang jatuh temponya dimundurkan kembali `belum_bayar`; tagihan `belum_bayar` tidak diubah menjadi `terlambat` di sini (tetap tugas `tagihan:tandai-terlambat` yang sekaligus mengirim notifikasi). Wali tidak diberi notifikasi (tidak ada jenis notifikasi untuk perubahan tagihan). Log aktivitas `tagihan`/`diubah` menyimpan jatuh tempo, potongan, total, dan status sebelum dan sesudah. `catatan` kosong disimpan `null`.
3. Banner info wali: enum baru `NadaInfo` (`info`, `penting`, `peringatan`; masuk A5). `info_sekolah` di dashboard tidak memuat `aktif` karena selalu aktif kalau tidak null. `isi` teks biasa, tidak disanitasi seperti kunci HTML, jadi FE menampilkannya sebagai teks. Kunci ini grup `beranda`, tidak ikut `GET /public/profil`. `PengaturanSeeder` menambahkannya nonaktif (sekarang 25 kunci); `DemoSeeder` mengaktifkannya sampai 10 Oktober 2026.
4. `PUT /kegiatan-foto/{id}` memakai aturan dan bentuk respons yang sama dengan `PUT /galeri-foto/{id}`: `caption` maks 255 atau `null`, `urutan` 0–1000, balasan `{ id, caption, urutan }`.
5. Rapor oleh Kepala Sekolah: perbaikan isi saat `diajukan` tercatat di log `rapor`/`diubah`. Kepala Sekolah yang bukan pembuat dan mengisi rapor `draft`/`revisi`/`terbit` sekarang mendapat 422 `BUSINESS_RULE` dengan pesan yang menjelaskan, bukan lagi 403 (test lama disesuaikan). Unggah foto elemen dan ajukan tetap hanya guru pembuat.
6. Tarik rapor: `terbit_at` dan `disetujui_oleh` dikosongkan, `catatan_revisi` diganti catatan tarik. Notifikasi ke guru pembuat berjenis `rapor_revisi` (tidak menambah jenis baru) dengan judul "Rapor terbit ditarik untuk revisi". Wali murid tidak diberi tahu; notifikasi `rapor_terbit` yang sudah mereka terima tetap ada dan tautannya membalas 404 sampai rapor diterbitkan ulang. Log `rapor`/`ditarik` berisi catatan.
7. `PATCH /murid/{id}/wali/{wali_murid_id}` membalas detail murid (bentuk `GET /murid/{id}`) supaya FE bisa langsung memperbarui daftar wali. Log `wali`/`diubah` berisi field yang dikirim.
8. `PUT /wali-murid/{id}` dan `PUT /wali/profil` memakai logika simpan yang sama: `profil_lengkap` = nomor HP, alamat, dan pekerjaan terisi. Perubahan oleh Kepala Sekolah dicatat di log `akun`/`data_diubah` dengan nama field yang berubah saja (tanpa nilai, karena berisi NIK dan nomor HP). Nomor HP, alamat, dan pekerjaan tidak bisa dikosongkan lewat kedua endpoint; NIK bisa.
9. Filter boolean (`filter[dibaca]`, `filter[terbit]`, `filter[is_publik]` galeri, `filter[is_aktif]` jenis tagihan): nilai `true`/`false` (tanpa membedakan huruf besar) diubah ke `1`/`0` di `prepareForValidation` (`MemvalidasiDaftar::normalkanFilterBoolean`) karena aturan `boolean` Laravel tidak menerima teks itu. Nilai lain tetap 422.
10. OpenAPI: `Scramble::configure()->withoutEagerLoadAnalysis()` di `AppServiceProvider`, sehingga tidak ada lagi `allOf: [$ref, { type: object, required: [...] }]` yang menjadi `Record<string, never>` di FE. **Revisi:** field relasi yang selalu dikirim sekarang wajib di skema (lihat revisi setelah review nomor 3).
11. Email factory: `UserFactory` memakai `@guru.tkta8.test`, `@wali.tkta8.test` (state `waliMurid`), dan `@tkta8.test` (state `superAdmin`); sebelumnya `freeEmail()` dipakai tiga wali pendaftar PPDB di data demo. Email Kepala Sekolah tetap dari `SUPERADMIN_EMAIL`. `check:slop` sekarang juga menolak faker email (`email()`, `safeEmail()`, `freeEmail()`, `companyEmail()`) di `database/` dan kata "kata sandi" di `app`, `database`, `lang`, `resources`, `routes`.

### Fase 8 (Hardening)

1. Rate limit: limiter `api` 120 request per menit, dihitung per user untuk request yang sudah login dan per IP untuk endpoint publik serta endpoint auth tanpa login (keduanya berbagi kuota per IP). **Catatan review:** karena FE memakai pola BFF, IP yang dipakai semua limiter berbasis IP (`api`, `login`, `login-google`) adalah IP klien dari `X-Forwarded-For` kalau request datang dari proxy di `TRUSTED_PROXIES` (middleware `TrustProxies` bawaan Laravel berjalan sebelum limiter, jadi tidak perlu kode tambahan). Diuji di `tests/Feature/Hardening/RateLimitProxyTest.php`; syarat deploy ada di "Instalasi dan menjalankan". `GET /health` dan `GET /media/{token}` tidak dibatasi: health dipanggil pemantau, dan satu halaman kegiatan bisa memuat puluhan foto lewat signed URL dari satu IP sekolah. Limiter khusus (`login`, `login-google`, `tautkan-anak`) tetap berlaku di atasnya.
2. Endpoint detail yang Policy `view`-nya hanya membalas 404 (murid, kelas, tagihan, kegiatan, rapor dan PDF-nya, pengumuman, pendaftaran) memakai `App\Support\Jangkauan::pastikanTerlihat()` alih-alih `Gate::authorize('view', …)`. Perilakunya sama (404 "Data tidak ditemukan."), tetapi OpenAPI tidak lagi mencantumkan 403 `FORBIDDEN` di endpoint tanpa middleware role. Pembayaran tetap memakai `Gate::authorize` karena guru tanpa izin keuangan memang mendapat 403.
3. OpenAPI: `ResponsFileExtension` membuang entri `application/json` kosong di respons file; `GET /media/{token}` bertipe `application/octet-stream` (isinya JPEG atau PDF); detail, bukti, dan kwitansi pembayaran mencantumkan 403; semua `*_url` file yang bisa kosong bertipe `string | null` lewat anotasi `@var` di Resource; `items` pada `PUT /pengaturan` bertipe objek.
4. Grup route `/public` dipindah ke akhir `routes/api.php`. Kalau `GET /public/pengumuman` dianalisis Scramble lebih dulu, item array bertingkat di Resource lain (`foto` kegiatan dan galeri, `wali` murid, `detail` rapor, `dokumen` PPDB, `kelas`/`murid` pengumuman, `anak` dan `kelas_diampu` di `/auth/me`) terbaca sebagai `string`. Masalah ini sudah ada sejak commit galeri Fase 7 (`73303be`) dan ikut di `api.json` Fase 7; ditemukan dengan membandingkan ekspor per commit. Test `DokumentasiApiTest` sekarang memeriksa beberapa tipe bertingkat supaya tidak terulang.
5. Proxy: `config/trustedproxy.php` membaca `TRUSTED_PROXIES` (IP/CIDR dipisah koma, atau `*`). Kosong berarti header `X-Forwarded-*` tidak dipercaya. Di balik reverse proxy HTTPS nilai ini harus diisi supaya signed URL file private memakai host dan skema yang benar.
6. Audit N+1: `tests/Feature/Hardening/AuditQueryTest.php` mengisi data demo lalu membandingkan jumlah query setiap daftar berpaginasi (28 kombinasi role dan endpoint) antara 8 dan 20 baris. Semua sama, jadi tidak ada perbaikan kode. Pembanding 1–3 baris sempat membuat `/pembayaran` tampak bertambah satu query, karena Laravel melewati eager load `pembayar` ketika semua baris tunai (kuncinya null); itu bukan N+1.
7. Index: semua kolom yang sering difilter sudah ber-index sejak Fase 2 (status, periode, jatuh tempo, tanggal bayar, `published_at`, `tanggal` kegiatan, `tanggal_mulai` agenda, `is_publik` galeri, semua foreign key, dan unique di A4). Tidak ada migration index baru. `murid.nik` dan `pendaftaran.nik` tidak ber-index; keduanya hanya dicari sekali saat pendaftaran PPDB dan datanya puluhan baris.
8. `composer phpstan` = `phpstan analyse --memory-limit=1G`, dipakai sebagai perintah pengecekan biasa.

## Keputusan Fase 6–7 (sudah direview)

Disetujui pemilik repo setelah Fase 7, kecuali tiga hal yang diubah (nomor 7, 19, 22; lihat "Revisi setelah review Fase 6–7" di Changelog).

Fase 6:

1. `be/fase-6-8` dibuat dari `main` (Fase 3); sebelum mulai, branch ini di-fast-forward ke `be/fase-4-5`.
2. Enum `JenisNotifikasi` (15 nilai A7, termasuk `tagihan_tertunda`) dipakai semua kelas notifikasi dan terdokumentasi sebagai enum di OpenAPI. Tidak mengubah nilai.
3. Notifikasi: `GET /notifikasi` berpaginasi, terbaru dulu, dengan `filter[dibaca]=0|1` (mulai revisi audit juga `true|false`). `POST /notifikasi/baca-semua` membalas `{ jumlah }` (yang baru ditandai). `{id}` notifikasi berupa UUID (id tabel `notifications`); id bukan UUID atau milik orang lain dibalas 404.
4. Agenda: `GET /agenda` tidak berpaginasi, `bulan` bawaan bulan ini, dan berisi agenda yang bersinggungan dengan bulan itu (agenda lintas bulan muncul di kedua bulan). Semua pengguna yang masuk melihat semua agenda, termasuk yang `is_publik = false`. `is_publik` bawaan `false`.
5. Elemen penilaian: `GET` tidak berpaginasi dan memuat elemen nonaktif (ada `is_aktif`). `kode` diubah ke huruf besar dan hanya boleh huruf, angka, garis bawah. Tanpa `urutan`, elemen baru ditaruh paling akhir. Hapus ditolak `BUSINESS_RULE` kalau elemen sudah dipakai di rapor. Elemen baru atau yang dinonaktifkan tidak mengubah rapor yang sudah dibuat.
6. Kegiatan kelas: guru hanya untuk kelas yang dia ampu di tahun ajaran aktif (selain itu 422 di `kelas_id`); Kepala Sekolah untuk kelas mana pun, tercatat atas profil gurunya. `tanggal` tidak boleh di masa depan. `PUT` hanya mengubah tanggal, tema, judul, deskripsi (`kelas_id` dan `foto` ditolak). Maksimal 10 foto per unggahan dan 30 per kegiatan. `caption` foto belum bisa diisi lewat API (A7 tidak punya field-nya), jadi `null` kecuali data demo (**sejak revisi audit** bisa lewat `PUT /kegiatan-foto/{id}`). Guru pengampu lain di kelas yang sama bisa melihat tetapi mendapat 403 saat mengubah. Parameter daftar: `filter[kelas_id]`, `search` (judul, tema), `sort=tanggal|created_at` (bawaan `-tanggal`).
7. Rapor, pembuat: **Revisi:** Kepala Sekolah boleh `POST /rapor` hanya untuk murid di kelas yang dia ampu (wali kelas atau pendamping) di tahun ajaran aktif, sama seperti guru, tercatat atas profil gurunya. Mengisi, mengunggah foto, dan mengajukan hanya oleh guru pembuat (Kepala Sekolah yang bukan pembuat mendapat 403). Kelas rapor = kelas murid dengan penempatan `aktif` di tahun ajaran aktif; semester 1 atau 2 bebas dipilih.
8. Rapor, isi: `tinggi_badan` 50–200 cm dan `berat_badan` 5–80 kg, satu desimal. `detail` di `PUT` boleh sebagian; elemen yang tidak ada di rapor ditolak 422. Mengajukan ditolak `BUSINESS_RULE` kalau ada elemen yang deskripsinya kosong; tinggi, berat, dan catatan guru tidak wajib. Foto per elemen menggantikan foto lama; tidak ada endpoint hapus foto rapor (tidak ada di A7).
9. Rapor, review: `catatan_revisi` tetap tersimpan setelah diajukan ulang atau terbit, dan tidak dikirim ke wali murid. Rapor terbit tidak bisa diubah atau ditarik lagi (**sejak revisi audit** bisa ditarik Kepala Sekolah lewat `POST /rapor/{id}/tarik`). `GET /rapor/{id}/pdf` untuk Kepala Sekolah dan guru bisa dipakai sebelum terbit sebagai pratinjau (PDF bertanda "Pratinjau"). Nama file `rapor-{nis}-{tahun-ajaran}-semester-{n}.pdf`. Parameter daftar: `filter[kelas_id|semester|status|tahun_ajaran_id|murid_id]`, `search` (nama/NIS murid), `sort=updated_at|diajukan_at|created_at` (bawaan `-updated_at`).
10. Notifikasi rapor: `rapor_diajukan` ke Kepala Sekolah aktif, `rapor_revisi` ke guru pembuat, `rapor_terbit` ke semua wali murid anak itu; url `/rapor/{id}` di area penerima (`/mudarris` untuk Kepala Sekolah dan guru, `/dashboard` untuk wali).
11. Pengumuman, penerima notifikasi `pengumuman_baru` (akun aktif, selain penulis): `semua` = semua guru dan wali murid; `guru`; `wali_murid`; `kelas` = wali murid yang anaknya berpenempatan aktif di kelas itu ditambah wali kelas dan guru pendampingnya; `murid` = wali murid anak itu ditambah guru pengampu kelasnya di tahun ajaran aktif. Kepala Sekolah tidak dikirimi karena melihat semua pengumuman. Judul notifikasi = judul pengumuman, pesan = 140 karakter pertama isi tanpa HTML, url `/pengumuman/{id}` di area penerima (`/mudarris` untuk guru, `/dashboard` untuk wali).
12. Pengumuman, terbit: notifikasi dikirim saat pengumuman berubah dari draft menjadi terbit (`published_at` kosong → terisi). Mengubah pengumuman yang sudah terbit tidak mengirim ulang dan `published_at` tetap. `publish: false` pada pengumuman terbit menariknya kembali jadi draft (`published_at` dikosongkan); kalau diterbitkan lagi, notifikasi terkirim lagi.
13. Pengumuman, data: slug dari judul dengan akhiran `-2`, `-3` kalau sudah dipakai (termasuk pengumuman terhapus) dan tidak berubah saat judul diganti. `lampiran_path` (kolom A4) belum dipakai karena body A7 tidak punya field lampiran (**diubah di `be/lampiran-pengumuman`:** lampiran PDF atau gambar lewat `lampiran` dan `hapus_lampiran`, ditambah kolom `lampiran_nama` dan `lampiran_ukuran`). `kelas` dan `murid` (daftar sasaran) hanya dikirim ke Kepala Sekolah dan penulis, supaya wali tidak melihat nama anak lain. Urutan feed: disematkan dulu, lalu `published_at` (draft: `created_at`) terbaru. Parameter: `filter[target]`, `filter[terbit]=0|1` (juga `true|false`), `search` (judul). Hapus = soft delete. Guru lain yang melihat pengumuman di feed mendapat 403 saat mengubah.
14. Di OpenAPI, `GET /kegiatan/{id}`, `GET /rapor/{id}`, `GET /pengumuman/{id}`, dan `GET /rapor/{id}/pdf` masih mencantumkan 403 `FORBIDDEN`. **Selesai di Fase 8** (lihat keputusan Fase 8 nomor 2).

Fase 7:

15. Pengaturan, simpan: `PUT /pengaturan` hanya mengubah kunci yang dikirim. Kunci di luar daftar A4 ditolak 422 di field `items`. Kesalahan per kunci memakai nama kunci sebagai field error (misalnya `profil.nama_sekolah`, `landing.program.0.judul`), tanpa awalan `items.`. Kunci angka disimpan sebagai integer walau dikirim sebagai string. Kunci HTML (`profil.sejarah`, `profil.sambutan_kepsek`, `ppdb.info`) disanitasi. Log aktivitas `pengaturan` mencatat nama kunci yang diubah, bukan nilainya.
16. Pengaturan, batas nilai: `profil.npsn` 8 digit, `profil.maps_embed_url` harus `https`, `keuangan.hari_pengingat` 1–14, `ppdb.kuota` 0–1000, `keuangan.rekening` paling banyak 5, daftar (misi, program, fasilitas, keunggulan) paling banyak 20, `ikon` huruf kecil/angka/tanda hubung (nama ikon lucide). `ppdb.tanggal_tutup` tidak boleh sebelum `ppdb.tanggal_buka`, dibandingkan juga dengan nilai yang sudah tersimpan. `ppdb.dibuka = true` tanpa tahun ajaran tujuan ditolak `BUSINESS_RULE`.
17. Pengaturan, gambar: `POST /pengaturan/upload` menyimpan ke disk public folder `pengaturan/`. Field gambar di `PUT` harus path dari folder itu yang filenya ada. Gambar yang tidak dipakai lagi setelah `PUT` dihapus dari disk; gambar yang diunggah tetapi tidak pernah disimpan ke pengaturan tetap tertinggal (tidak ada pembersihan otomatis).
18. Pengaturan, akses dan cache: guru berizin keuangan wajib mengirim `grup=keuangan` (tanpa itu 403). Semua kunci dibaca sekali lalu disimpan di cache tanpa batas waktu; cache dibuang lewat event `saved`/`deleted` model `Pengaturan`, jadi perubahan dari seeder atau Tinker juga langsung terbaca.
19. Galeri: **Revisi:** `GET /galeri-album/{id}` (Kepala Sekolah) mengembalikan album beserta semua foto, termasuk album yang belum publik; `GET /galeri-album` hanya berisi `cover_url` dan `jumlah_foto`. Respons `POST`/`PUT /galeri-album` dan `POST /galeri-album/{id}/foto` memakai bentuk detail (dengan `foto`). `cover` opsional (multipart); tanpa sampul, `cover_url` memakai foto dengan urutan terkecil. Album baru tidak publik kecuali `is_publik` dikirim. Slug album tetap walau judul diganti. Maksimal 20 foto per unggahan, tanpa batas total. `PUT /galeri-foto/{id}` menerima `caption` dan `urutan` dan membalas `{ id, caption, urutan }`. Menghapus foto yang sedang jadi sampul mengosongkan `cover_path`.
20. Publik: `/public/pengumuman` hanya `is_publik` yang `published_at`-nya sudah lewat, urut disematkan lalu terbaru, tanpa penulis dan sasaran. `/public/guru` berisi guru berakun aktif dengan `tampil_di_landing` (termasuk profil Kepala Sekolah), Kepala Sekolah lebih dulu lalu urut nama; bentuknya `{ id, nama, jabatan, foto_url }`. `/public/galeri` berpaginasi; `/public/agenda` memakai bentuk yang sama dengan `GET /agenda`.
21. `/public/ppdb`: `{ dibuka, tanggal_buka, tanggal_tutup, kuota, sisa_kuota, info, tahun_ajaran }`. `dibuka` sudah memperhitungkan tanggal buka/tutup dan keberadaan tahun ajaran tujuan, tetapi tidak memperhitungkan kuota (lihat `sisa_kuota`). `kuota = 0` berarti tidak ada tempat.
22. PPDB, pendaftaran: dokumen dikirim per jenis sebagai field multipart `akta_kelahiran` dan `kartu_keluarga` (gambar atau PDF, wajib), `pas_foto` (gambar, wajib), dan `lainnya[]` (opsional, maksimal 3). `nik` wajib 16 digit karena kolomnya tidak nullable di A4. **Revisi:** pendaftaran ditolak `BUSINESS_RULE` kalau NIK anak sudah punya pendaftaran selain `ditolak` (di tahun ajaran mana pun) atau sudah dipakai murid (yang tidak di-soft delete); pendaftar yang pernah ditolak boleh mendaftar ulang. Profil wali tidak harus lengkap untuk mendaftar. Kode `PPDB-{tahun mulai tahun ajaran}-XXXX`. Parameter daftar: `filter[status|tahun_ajaran_id|tingkat_tujuan]`, `search` (kode, nama anak), `sort=created_at|nama`.
23. PPDB, keputusan: `verifikasi` hanya dari `diajukan`; `terima` hanya dari `diverifikasi`; `tolak` dari `diajukan` atau `diverifikasi`, alasannya disimpan di `catatan`. `kelas_id` saat menerima harus kelas di tahun ajaran tujuan dan dicek kapasitasnya; kalau gagal, seluruh penerimaan dibatalkan. Ketiga keputusan dicatat di activity log `ppdb` dan mengirim `pendaftaran_diproses` ke wali pendaftar (url `/dashboard/ppdb/{id}`); `pendaftaran_baru` dikirim ke Kepala Sekolah aktif (url `/mudarris/ppdb/{id}`).
24. PPDB, murid baru: NIS memakai tahun `tanggal_mulai` tahun ajaran tujuan, `tanggal_masuk` = `tanggal_mulai` itu, pas foto disalin (kalau berupa gambar) ke folder `murid/`, dan wali pendaftar menjadi kontak utama. Nama dan pekerjaan orang tua dari formulir tidak disalin ke murid karena tabel murid tidak punya kolomnya.
25. Dashboard Kepala Sekolah: `guru_aktif` = akun guru berstatus aktif, `kelas` = kelas di tahun ajaran aktif, `wali_murid` = akun wali murid berstatus aktif. `keuangan_bulan_ini` memakai aturan laporan keuangan (tagihan menurut bulan jatuh tempo, tanpa yang dibatalkan). `grafik_pemasukan` 12 bulan sampai bulan ini dari pembayaran `diterima` menurut `tanggal_bayar`. `pendaftaran_baru` = pendaftaran berstatus `diajukan`. Daftar terbaru dan mendatang berisi paling banyak 5; `pengumuman_terbaru` hanya yang sudah terbit, `agenda_mendatang` agenda yang belum selesai.
26. Dashboard guru: `progres_rapor.total` = jumlah murid berpenempatan aktif di kelas yang diampu; keempat status menghitung rapor semester aktif, jadi yang belum dibuat = total dikurangi jumlah keempatnya. `keuangan_kelas` menghitung jumlah tagihan (bukan rupiah) murid kelasnya yang jatuh tempo bulan ini; `belum` mencakup belum bayar, menunggu verifikasi, dan terlambat.
27. Dashboard wali: tanpa `murid_id`, anak pertama menurut nama panggilan. `anak` memakai bentuk `GET /wali/anak`. `tagihan_aktif` = tagihan berstatus belum bayar, menunggu verifikasi, atau terlambat, urut jatuh tempo; `total_belum_bayar` tidak menghitung yang menunggu verifikasi. `kegiatan_terbaru` dari semua kelas yang pernah diikuti anak itu. Wali tanpa anak tertaut mendapat `anak: null`, daftar kosong, dan `rapor_terbaru: null`.
28. Log aktivitas: `{ id, jenis, event, deskripsi, pelaku { id, nama, role } | null, subjek { tipe, id } | null, properti, created_at }`, berpaginasi, terbaru dulu. Filter `filter[user_id]`, `filter[jenis]` (salah satu `akun, guru, wali, tagihan, pembayaran, rapor, ppdb, pengaturan`), `filter[tanggal]`.

## Keputusan Fase 4–5 (sudah direview)

Disetujui pemilik repo setelah Fase 5, kecuali empat hal yang diubah (lihat "Revisi setelah review Fase 4–5" di Changelog). Nomor 5, 15, 20, dan 22 di bawah sudah memuat keputusan setelah revisi.

Fase 4:

1. `GET /tagihan` dan `GET /tagihan/{id}` (baca saja, dengan scope B4 dan Policy) dibuat di Fase 4, bukan Fase 5, karena Policy dan scope diminta berlaku untuk semua endpoint murid, kelas, dan tagihan di Fase 4. Detail tagihan sudah berisi riwayat pembayaran dan `rekening` sekolah dari `keuangan.rekening`.
2. Tahun ajaran pertama yang dibuat langsung aktif; tahun ajaran berikutnya dibuat tidak aktif. `is_aktif` tidak diterima di `POST`/`PUT /tahun-ajaran`; satu-satunya jalan mengubahnya `POST /tahun-ajaran/{id}/aktifkan`. `semester_aktif` opsional (bawaan 1).
3. `DELETE /tahun-ajaran/{id}` ditolak `BUSINESS_RULE` kalau tahun ajaran sedang aktif, sudah punya kelas, tagihan, jenis tagihan, atau pendaftar PPDB, atau dipakai di `ppdb.tahun_ajaran_id`.
4. Kapasitas kelas dan `jumlah_murid` hanya menghitung penempatan berstatus `aktif`. `PUT /kelas/{id}` menolak kapasitas di bawah jumlah itu, dan menolak mengganti tahun ajaran kalau kelas sudah berisi murid. `DELETE /kelas/{id}` ditolak kalau kelas sudah punya murid, kegiatan, atau rapor. Wali kelas dan guru pendamping harus guru berakun aktif (profil guru Kepala Sekolah boleh) dan tidak boleh orang yang sama.
5. `DELETE /kelas/{id}/murid/{murid_id}` menghapus baris penempatan (untuk memperbaiki salah penempatan), bukan memberi status `keluar`. Murid yang keluar sekolah diubah lewat `PUT /murid/{id}`. **Revisi:** ditolak `BUSINESS_RULE` kalau murid sudah punya rapor di kelas itu (rapor di kelas lain tidak menghalangi).
6. Kenaikan kelas: tahun ajaran asal = tahun ajaran aktif, tujuan harus berbeda. Setiap murid harus aktif dan punya penempatan `aktif` di tahun ajaran asal, dan belum punya kelas di tahun ajaran tujuan. Tingkat kelas tujuan tidak dicek (naik dari A ke B tidak dipaksa). Murid `lulus` mendapat `status = lulus` dan `tanggal_keluar` = `tanggal_selesai` tahun ajaran asal. Respons `{ naik, tinggal, lulus }` (jumlah per status). Tidak dicatat di activity log karena tidak ada di daftar B7.
7. `POST /murid` tidak menerima `status` (selalu `aktif`). `PUT /murid/{id}` mewajibkan `status`; `tanggal_keluar` wajib untuk `lulus`/`pindah`/`keluar` dan dikosongkan untuk `aktif`. Perubahan status ikut mengubah penempatan di tahun ajaran aktif: `lulus` → `lulus`, `pindah`/`keluar` → `keluar`, kembali `aktif` → penempatan dibuka lagi (dengan cek kapasitas). NIS tidak bisa diubah.
8. `DELETE /murid/{id}` hanya untuk data salah input: ditolak kalau murid sudah punya tagihan, rapor, atau data PPDB. Murid di-soft delete, penempatannya dihapus, dan kode tautannya dikosongkan. **Sejak `be/login-nis`** tidak ada kode tautan lagi; akun wali otomatis yang belum dipakai ikut dinonaktifkan.
9. Isi `MuridResource` sama untuk semua yang boleh melihat murid (Kepala Sekolah, guru pengampu, wali anak itu), termasuk NIK, alamat, dan `catatan_khusus`. Detail murid berisi `wali[]` (`id, nama, email, no_hp, hubungan, is_kontak_utama, tertaut_at`), sehingga ayah dan ibu saling melihat kontak masing-masing. `kode_tautan` dan `kode_tautan_expired_at` hanya untuk Kepala Sekolah (**dihapus di `be/login-nis`**).
10. Kode tautan hanya dibuat untuk murid aktif; kode baru menggantikan kode lama. `kode-tautan:bersihkan` dijadwalkan harian pukul 01:00 WIB (B6.2 tidak menyebut jam). **Dihapus di `be/login-nis`** bersama fitur kode tautan.
11. Melepas wali yang menjadi kontak utama memindahkan kontak utama ke wali yang paling awal tertaut. Wali yang dilepas tidak diberi notifikasi (tidak ada jenis notifikasi untuk itu di A7).
12. `bukti_url` pembayaran hanya diisi untuk petugas keuangan dan wali murid; guru tanpa izin keuangan melihat riwayat pembayaran murid kelasnya dengan `bukti_url: null`.
13. Parameter daftar di luar yang disebut A7: `GET /murid` `sort=nama|nis|created_at`; `GET /kelas` `sort=nama|created_at`; `GET /tahun-ajaran` `sort=nama|tanggal_mulai`; `GET /tagihan` `search` (kode tagihan, nama murid) dan `sort=jatuh_tempo|periode|created_at`. Semua daftar berpaginasi (bawaan 15, maksimal 100).
14. Di OpenAPI, `GET /murid/{id}` dan `GET /tagihan/{id}` masih mencantumkan 403 `FORBIDDEN` karena Scramble membaca pemanggilan `Gate::authorize`. **Selesai di Fase 8.**

Fase 5:

15. Generate bulanan (manual maupun scheduler) hanya untuk bulan di dalam rentang tahun ajaran aktif; bulan pertama dan terakhir ikut walau tahun ajaran tidak mulai tanggal 1 (TA 13 Juli 2026 – 25 Juni 2027 → Juli 2026 s.d. Juni 2027). Di luar itu ditolak `BUSINESS_RULE`, dan command keluar dengan kode gagal. Akibatnya, kalau tahun ajaran baru belum diaktifkan saat 1 Juli, tagihan Juli harus dibuat manual setelah diaktifkan. **Revisi:** saat itu terjadi pada jadwal (`tagihan:generate` tanpa `--periode` dan tanpa `--dry-run`), Kepala Sekolah aktif mendapat notifikasi `tagihan_tertunda` (url `/mudarris/tahun-ajaran`), termasuk saat belum ada tahun ajaran aktif sama sekali. `--periode`, `--dry-run`, dan `POST /tagihan/generate` tidak mengirim notifikasi karena pesannya sudah terlihat oleh yang menjalankan.
16. Keringanan untuk tagihan bulanan dipakai kalau masa berlakunya menyentuh bulan periode (bukan hanya tanggal 1); untuk tagihan sekali, yang berlaku pada tanggal pembuatan. Kalau ada lebih dari satu (satu berakhir dan satu mulai di bulan yang sama), yang mulai paling akhir dipakai. Menambah, mengubah, atau menghapus keringanan, dan mengubah nominal jenis tagihan, tidak menghitung ulang tagihan yang sudah ada.
17. `dibuat_oleh` tagihan bulanan: id Kepala Sekolah kalau lewat `POST /tagihan/generate`, `null` (sistem) kalau dari scheduler. Tagihan dengan total 0 (keringanan penuh) langsung `lunas` dan tidak dikirimi notifikasi `tagihan_baru`.
18. `POST /tagihan`: `murid_ids` dan `kelas_id` tidak boleh dikirim bersamaan; `kelas_id` berarti murid dengan penempatan aktif di kelas itu. Selain murid yang sudah punya tagihan jenis itu, murid tidak aktif dan murid yang tingkat kelasnya tidak sesuai `jenis_tagihan.tingkat` juga dihitung sebagai `dilewati`. `jatuh_tempo` minimal hari ini. Jenis tagihan harus berperiode `sekali` dan aktif.
19. Jenis tagihan: tahun ajaran dan periode tidak bisa diganti setelah dipakai di tagihan; hapus ditolak kalau sudah dipakai di tagihan atau keringanan (disarankan menonaktifkan). Nominal maksimal Rp 100.000.000 untuk mencegah salah ketik.
20. `POST /tagihan/{id}/pembayaran`: wali selalu transfer dengan bukti gambar wajib (status `menunggu`). **Revisi:** petugas keuangan mengirim `metode: tunai` atau `metode: transfer`; keduanya langsung `diterima` dan tagihan lunas. Untuk transfer, `bukti`, `bank_pengirim`, dan `nama_pengirim` opsional; untuk tunai ketiganya ditolak validasi. Activity log `tunai_dicatat` / `transfer_dicatat`. `tanggal_bayar` tidak boleh di masa depan. Pembayaran yang dicatat petugas `dibayar_oleh = null`. Kode `PAY-YYYYMMDD` memakai tanggal pembayaran dicatat, bukan `tanggal_bayar`.
21. Akses guru tanpa izin keuangan: `GET /pembayaran` 403; `GET /pembayaran/{id}` (dan bukti, kwitansi) 403 untuk pembayaran murid kelasnya, 404 untuk lainnya; `POST /tagihan/{id}/pembayaran` sama. Urutannya: data di luar jangkauan selalu 404 dulu.
22. **Revisi:** `url` semua notifikasi tagihan dan pembayaran adalah `/tagihan/{tagihan_id}` di area penerima (peta route FE B4 tidak punya halaman detail pembayaran): `/dashboard/tagihan/{id}` untuk wali, `/mudarris/tagihan/{id}` untuk `pembayaran_masuk` ke petugas keuangan. `pembayaran_masuk` dikirim ke Kepala Sekolah dan guru berizin keuangan yang akunnya aktif; notifikasi tagihan dikirim ke semua wali yang tertaut.
23. Pengingat hanya untuk tagihan `belum_bayar` yang jatuh tempo tepat H-`keuangan.hari_pengingat`; penandaan terlambat hanya untuk `belum_bayar` (tagihan `menunggu_verifikasi` dilewati). Menjalankan `tagihan:pengingat` dua kali di hari yang sama mengirim dua kali.
24. Laporan keuangan: tagihan dikelompokkan menurut bulan `jatuh_tempo`, tagihan dibatalkan tidak dihitung, `terbayar` = total tagihan `lunas`, `pemasukan` = pembayaran `diterima` menurut `tanggal_bayar`, `persen_lunas` satu desimal. Bentuk respons: `{ dari, sampai, ringkasan, per_jenis[], per_bulan[] }` (field per bagian di OpenAPI). Rentang maksimal dua tahun. Ekspor `.xlsx` berisi sheet "Tagihan" dan "Pembayaran Diterima" dan tidak memakai `kelas_id` (A7 hanya menyebut `dari` dan `sampai`).
25. Tunggakan = tagihan berstatus `terlambat`, dikelompokkan per murid (urut total terbesar) dengan `kontak_wali` (kontak utama) untuk ditindaklanjuti; tidak berpaginasi.
26. `GET /pembayaran`: `filter[tanggal]` = tanggal bayar persis (YYYY-MM-DD), `search` mencari kode pembayaran dan nama murid.
27. Kwitansi: A5 mendatar, kop dari `profil.nama_sekolah`, `profil.alamat`, `profil.telepon`, `profil.email`, dan `profil.logo` (jika ada filenya), tanpa terbilang, dengan waktu cetak.
28. `phpunit.xml` memasang `memory_limit=512M` untuk test. PHP CLI di Arch bawaannya 128 MB (di container Ubuntu tanpa batas), dan seluruh suite (termasuk pembuatan dokumentasi OpenAPI) melewati 128 MB.
29. Di OpenAPI, respons file (`bukti`, `kwitansi`, `export`) sudah bertipe media yang benar, tetapi Scramble masih menambahkan entri `application/json` kosong; `bukti` dan `kwitansi` belum mencantumkan 403. **Selesai di Fase 8.**

## Stack terpasang

| Komponen | Versi |
|---|---|
| PHP | 8.5 (minimum sejak branch `ccr-321f1c6b-kacabx`, diminta pemilik repo; activitylog 5 dan Pest 5 sendiri butuh 8.4). Laptop 8.5.10, pengecekan di container 8.5.9 |
| laravel/framework | 13.33.0 |
| laravel/sanctum | 4.3.3 |
| dedoc/scramble | 0.13.45 |
| firebase/php-jwt | 7.2.1 (verifikasi ID token Google) |
| spatie/laravel-query-builder | 7.3.5 |
| spatie/laravel-activitylog | 5.1.1 |
| barryvdh/laravel-dompdf | 3.1.2 |
| maatwebsite/excel | 4.0.3 |
| intervention/image | 4.3.3 |
| stevebauman/purify | 6.3.2 |
| pestphp/pest (+ plugin laravel) | 5.2.1 / 5.0.1 |
| larastan/larastan | 3.12.2 (level 6) |
| laravel/pint | 1.32.1 |

Database: MySQL 8 (utf8mb4) di produksi. Migration, rollback, dan seeder sudah dijalankan di MySQL 8.0.46, MariaDB 10.11.14, dan MariaDB 12.3.3 (driver `mariadb`). Test memakai SQLite in-memory (`phpunit.xml`); seluruh test juga lulus saat dijalankan ke MySQL 8.0.46 dan MariaDB 10.11.14 (sampai Fase 3) dan ke MariaDB 12.3.3 (mulai Fase 4). Untuk `be/lampiran-pengumuman` seluruh test dijalankan ke MariaDB 10.11.14 di container cloud.

PHP: dikembangkan di 8.4.19 (Fase 0–3, container) dan 8.5.10 (mulai Fase 4, laptop). Test dijalankan dengan `--display-deprecations` di PHP 8.5.10 tanpa deprecation. Semua pengecekan `be/lampiran-pengumuman` (test SQLite dan MariaDB 10.11.14, Pint, PHPStan, `check:slop`, ekspor `api.json`, uji manual) dijalankan di container cloud Ubuntu 24.04 dengan PHP 8.5.9; seluruh suite yang dijalankan dengan `--display-deprecations` (ke MariaDB) tidak menampilkan deprecation. Minimum PHP 8.5 sejak branch `ccr-321f1c6b-kacabx` (diminta pemilik repo): `composer.json` berisi `"php": "^8.5"`, sama dengan versi di laptop dan di semua pengecekan sejak Fase 4. Sebelumnya `^8.4`. Tidak ada paket yang menolak 8.5; `composer why-not php 8.4.19` hanya menunjuk syarat proyek itu sendiri.

## Serah terima ke lingkungan lokal

Fase 0–3 dikerjakan di container cloud (Ubuntu 24.04, PHP 8.4.19, MySQL 8.0.46, dijalankan sebagai root). Mulai Fase 4 pengerjaan pindah ke laptop (Arch Linux, MariaDB). Sebelum serah terima, migration, rollback, `DatabaseSeeder`, `DemoSeeder`, dan seluruh test sudah dijalankan ke MariaDB 10.11.14 dengan driver `mariadb` dan lulus. MariaDB 11.x (versi di repo Arch) belum dicoba.

### Hasil di laptop (awal Fase 4)

Laptop: Arch Linux, PHP 8.5.10, Composer 2.9.2, MariaDB 12.3.3 (server `utf8mb4_unicode_ci`).

- `composer install` sempat gagal dua kali karena unduhan `google/apiclient-services` (±50 MB) dari codeload.github.com timeout di 300 detik. Berhasil setelah diulang dengan batas waktu lebih panjang: `COMPOSER_PROCESS_TIMEOUT=3600 php -d default_socket_timeout=3600 $(command -v composer) install`. Kalau ekstraksi gagal dengan "cannot find or open ... tmp-*.zip", hapus `vendor/composer/tmp-*` lalu ulangi. Ini masalah jaringan, bukan repo. Paket Google dilepas di `be/login-nis`, jadi unduhan besar ini tidak ada lagi.
- `php artisan key:generate`, `migrate:fresh --seed`, `storage:link`, dan `DemoSeeder` lancar di MariaDB 12.3.3.
- 190 test lulus di SQLite dan di MariaDB 12.3.3, tanpa deprecation PHP 8.5; Pint, PHPStan, dan `check:slop` tanpa temuan. Tidak ada perbaikan yang dibutuhkan karena perbedaan versi.
- Ekstensi `exif` belum aktif di laptop (`php -m`). Unggahan tetap berhasil, tetapi foto dari HP bisa tersimpan miring (lihat tabel di bawah).
- Tidak ada database test terpisah. Test ke MariaDB dijalankan ke database utama `TK_TA8` (`DB_CONNECTION=mariadb DB_DATABASE=TK_TA8 php artisan test`), lalu database diisi ulang dengan `php artisan migrate:fresh --seed && php artisan db:seed --class=DemoSeeder` karena `RefreshDatabase` mengosongkannya.

### Ekstensi PHP

PHP 8.5 atau lebih baru. `composer check-platform-reqs` menampilkan ekstensi yang diminta paket di `composer.lock`: `dom`, `fileinfo`, `gd`, `iconv`, `libxml`, `openssl`, `simplexml`, `xml`, `xmlreader`, `xmlwriter`, `zip`, `zlib`, ditambah `mbstring` dan `ctype` (ada polyfill, tetapi versi native lebih cepat). Ekstensi berikut dipakai saat aplikasi berjalan tetapi tidak dicek Composer:

| Ekstensi | Dipakai untuk |
|---|---|
| `pdo_mysql` | koneksi MariaDB/MySQL |
| `pdo_sqlite` | test (SQLite in-memory di `phpunit.xml`) |
| `gd` dengan dukungan JPEG, PNG, WebP | memproses gambar unggahan (intervention/image driver GD) |
| `exif` | memutar foto dari HP sesuai orientasi EXIF. Tanpa ekstensi ini unggahan tetap berhasil, tetapi foto bisa tersimpan miring |
| `pcntl` | `php artisan pail`, bagian dari `php artisan dev` |

Di Arch, cek dengan `php -m`; ekstensi yang belum muncul diaktifkan lewat baris `extension=` di `/etc/php/php.ini`.

### Variabel `.env` yang wajib diisi

Mulai dari `cp .env.example .env`, lalu isi:

| Variabel | Nilai di laptop |
|---|---|
| `APP_KEY` | diisi `php artisan key:generate` |
| `APP_URL` | `http://localhost:8000`, sama dengan alamat `php artisan serve`, karena URL file publik (`avatar_url`, `foto_url` guru) dibentuk dari sini |
| `DB_CONNECTION` | `mariadb`. `.env.example` berisi `mysql` karena produksi memakai MySQL 8 |
| `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` | sesuai database MariaDB lokal |
| `SUPERADMIN_NAME`, `SUPERADMIN_EMAIL`, `SUPERADMIN_PASSWORD` | akun Kepala Sekolah; `SuperAdminSeeder` berhenti kalau kosong atau password kurang dari 8 karakter huruf dan angka |
| `MAIL_FROM_ADDRESS` | alamat pengirim apa saja, misalnya `tu@tkta8.test`. Walau `MAIL_MAILER=log`, email tanpa alamat pengirim gagal dengan "An email must have a "From" or a "Sender" header" dan job-nya masuk `failed_jobs` |

Boleh dibiarkan seperti di `.env.example`: `FRONTEND_URL=http://localhost:3000` (alamat `next dev`), `MAIL_MAILER=log`, `QUEUE_CONNECTION=database`, `CACHE_STORE=database`, `SESSION_DRIVER=file`.

### Dari `composer install` sampai test lulus

Database MariaDB kosong sudah dibuat dan `.env` sudah diisi.

```bash
composer install
cp .env.example .env
php artisan key:generate
# isi .env sesuai tabel di atas
php artisan migrate --seed
php artisan storage:link
php artisan db:seed --class=DemoSeeder   # opsional: data contoh dan akun demo
php artisan test
./vendor/bin/pint --test
composer phpstan
composer check:slop
```

Hasil saat serah terima: 190 test lulus; Pint, PHPStan, dan `check:slop` tanpa temuan.

- Test memakai SQLite in-memory dari `phpunit.xml`, jadi tidak menyentuh database lokal. Untuk menjalankan test ke MariaDB, buat database terpisah lalu timpa lewat variabel environment, misalnya `DB_CONNECTION=mariadb DB_DATABASE=tk_test php artisan test`; variabel environment shell mengalahkan nilai di `phpunit.xml`. Jangan arahkan ke database utama, karena `RefreshDatabase` mengosongkannya.
- Kalau `php artisan config:cache` pernah dijalankan, test ikut membaca konfigurasi yang di-cache. Jalankan `php artisan config:clear`, atau pakai `composer test` yang membersihkannya lebih dulu.

### Queue dan scheduler

- `php artisan dev` menjalankan server di port 8000, `queue:listen --tries=1`, dan `pail` (butuh `pcntl`). Tanpa `pcntl`, jalankan `php artisan serve` dan `php artisan queue:listen --tries=1` di dua terminal.
- Semua notifikasi, baik database maupun email, lewat queue `database`. Tanpa worker, job menunggu di tabel `jobs`: notifikasi belum masuk tabel `notifications` dan email belum ditulis. Untuk memproses antrean sekali lalu berhenti: `php artisan queue:work --stop-when-empty`. `queue:work` yang dibiarkan jalan harus di-restart setelah kode berubah; `queue:listen` tidak.
- Dengan `MAIL_MAILER=log`, email ditulis ke `storage/logs/laravel.log`, termasuk tautan reset password.
- Jadwal scheduler ada di `routes/console.php` (`php artisan schedule:list`): `tagihan:generate` tanggal 1 pukul 00:10, `tagihan:tandai-terlambat` 00:30, `tagihan:pengingat` 07:00, `absensi:tandai-tidak-hadir` tiap 10 menit, `absensi:hapus-foto-lama` 01:00, `pengaturan:bersihkan-gambar` 02:00 (WIB). Tanpa scheduler yang berjalan, peserta yang tidak absen tidak ditandai tidak hadir; setelah berjalan lagi, hari kerja yang terlewat diisi susulan sampai 7 hari ke belakang. Di lokal jalankan `php artisan schedule:work` di terminal terpisah; di server produksi memakai cron (lihat "Instalasi dan menjalankan"). Semua command bisa dicoba tanpa mengubah data dengan `--dry-run`.
- Notifikasi tagihan dan pembayaran juga lewat queue: tanpa worker, notifikasi hasil generate masih di tabel `jobs`.
- Mencoba satu jadwal tanpa menunggu jamnya: `php artisan schedule:test --name=tagihan:generate` (atau nama command lain). Command yang dijalankan scheduler memakai jam sistem sebenarnya.

### Yang khusus container dan tidak berlaku di laptop

- Container berjalan sebagai root, jadi Composer dijalankan dengan `COMPOSER_ALLOW_SUPERUSER=1` supaya plugin Pest aktif. Di laptop jalankan Composer sebagai user biasa tanpa variabel itu.
- Database container dinyalakan dengan `service mysql start` (MySQL 8.0.46, lalu diganti MariaDB 10.11.14 untuk verifikasi serah terima), dengan user `tk` / `tkLokal2026`. Kredensial ini hanya ada di `.env` container yang tidak di-commit; di laptop pakai kredensial MariaDB sendiri.
- Jaringan container lewat proxy dengan CA bundle sendiri, dan unduhan zip dari api.github.com diblokir. Karena itu `phpstan/phpstan` dipasang dari clone git dan `lang/id/validation.php` dibuat dengan `laravel-lang` di proyek terpisah. Di laptop `composer install` biasa sudah cukup: `composer.json` tidak berisi repository atau path khusus, dan `lang/id/validation.php` sudah di-commit.
- PHP container sudah memuat hampir semua ekstensi (termasuk `exif`, `pcntl`, `pdo_sqlite`). Di Arch cek satu per satu dengan `php -m`.
- `.env`, `vendor/`, symlink `public/storage`, gambar demo di `storage/app/...`, dan log tidak ikut repo. Semuanya dibuat ulang lewat urutan perintah di atas; gambar demo ditulis ulang oleh `DemoSeeder`.
- Batas unggahan PHP bawaan (`upload_max_filesize=2M`, `post_max_size=8M`) sama di container dan di Arch, dan juga berlaku untuk `php artisan serve`. Untuk mencoba unggahan sampai 5 MB lewat server lokal, naikkan keduanya ke `55M` di `php.ini` (lihat "Instalasi dan menjalankan" untuk alasan `upload_max_filesize` tidak dibuat tepat `5M`). Test tidak terpengaruh karena memakai file palsu.
- Pekerjaan di container memakai branch `claude/project-spec-setup-1vjwxm` yang di-merge ke `main` lewat PR per fase. Di laptop mulai dari `main` terbaru setelah PR Fase 3 di-merge.
- Pengecekan `be/lampiran-pengumuman` dijalankan di container cloud Ubuntu 24.04 yang hanya membawa PHP 8.3 dan tanpa database. PPA PHP diblokir, jadi PHP 8.5.9 dibangun dari sumber paket Ubuntu (`php8.5_8.5.9.orig.tar.xz` di `archive.ubuntu.com/ubuntu/pool/main/p/php8.5/`) dengan ekstensi di "Ekstensi PHP" ditambah `bcmath`, `intl`, `mysqli`, dan `sodium`; MariaDB 10.11.14 dari repo Ubuntu. Unduhan zip dari api.github.com terputus di proxy, jadi `composer install --prefer-source` dipakai, dan `phpstan/phpstan` (di `composer.lock` hanya punya zip) dipasang dari zip yang dibuat dari clone tag 2.2.16 lalu ditaruh di cache Composer.

## Instalasi dan menjalankan

Prasyarat: PHP 8.5 dengan ekstensi di "Serah terima ke lingkungan lokal", Composer 2, MySQL 8 atau MariaDB.

```bash
composer install
cp .env.example .env
php artisan key:generate
# buat database MySQL sesuai DB_DATABASE, lalu isi SUPERADMIN_NAME/EMAIL/PASSWORD di .env
php artisan migrate --seed
php artisan storage:link
```

`migrate --seed` menjalankan `DatabaseSeeder`: akun Kepala Sekolah + profil gurunya, tiga elemen penilaian, dan 35 kunci pengaturan. Seeder ini aman dijalankan ulang (data yang sudah ada tidak ditimpa, termasuk password Kepala Sekolah).

Data contoh untuk pengembangan lokal (ditolak di production dan di database yang sudah berisi tahun ajaran):

```bash
php artisan migrate:fresh --seed
php artisan db:seed --class=DemoSeeder
```

Gambar placeholder demo ditulis ke `storage/app/private/{kegiatan,bukti-bayar,ppdb,murid}` dan `storage/app/public/galeri` (di-ignore git). `migrate:fresh` tidak menghapus file itu; hapus foldernya kalau ingin bersih.

Menjalankan di lokal:

```bash
php artisan dev            # server (port 8000) + queue:listen + log (pail)
php artisan schedule:work  # scheduler; dibutuhkan mulai Fase 5 (tagihan otomatis)
```

Di server produksi:

- Worker queue: `php artisan queue:work` (notifikasi dan email lewat queue driver `database`).
- `TRUSTED_PROXIES` **wajib berisi IP server FE (Next.js)**, ditambah IP reverse proxy di depan BE kalau ada (dipisah koma). FE memakai pola BFF, jadi semua request tanpa login datang dari IP server FE. Laravel hanya membaca IP asli klien dari `X-Forwarded-For` kalau request datang dari proxy yang terdaftar; tanpa itu, semua pengunjung dihitung sebagai satu IP dan berbagi satu kuota limiter `api` (120/menit), `login-staff` (10/menit per IP), dan `login-google` (10/menit per IP). Server FE harus meneruskan IP klien di `X-Forwarded-For`.
- Scheduler: cron `* * * * * cd /path/ke/app && php artisan schedule:run >> /dev/null 2>&1`.
- `php.ini`: `post_max_size` cukup untuk unggahan terbanyak dalam satu request (kegiatan: 10 foto, jadi minimal `55M`), dan `upload_max_filesize` disamakan dengan `post_max_size`. Batas 5 MB per file (B5) dijaga validasi aplikasi. Kalau `upload_max_filesize` tepat `5M`, file di atas 5 MB ditolak PHP lebih dulu dengan pesan "Maaf, lampiran gagal diunggah karena ukurannya lebih dari 5 MB. Pilih file yang lebih kecil." (atau nama field lain; angkanya dari `php.ini`), bukan pesan aplikasi seperti "Ukuran lampiran maksimal 5 MB.". Dengan `php.ini` bawaan (2M) angkanya 2 MB. Request yang melewati `post_max_size` dibalas 422 `VALIDATION_ERROR` dengan pesan "Ukuran file terlalu besar. Maksimal 5 MB per file.".

Composer yang dijalankan sebagai root (misalnya di container) menonaktifkan plugin; set `COMPOSER_ALLOW_SUPERUSER=1` supaya plugin Pest terpasang.

## Pengecekan di akhir setiap fase

```bash
php artisan test
./vendor/bin/pint --test
composer phpstan                 # phpstan analyse --memory-limit=1G
composer check:slop
php artisan scramble:export --path=storage/api-docs/api.json
DB_CONNECTION=mariadb DB_DATABASE=TK_TA8 php artisan test   # lalu isi ulang: migrate:fresh --seed + DemoSeeder
```

`composer check:slop` menjalankan `scripts/check-slop.sh` (Bagian C6): emoji di source/dokumentasi/pesan commit, sisa debug, placeholder, domain contoh di luar test, pembungkam checker, dan kata terlarang C3.

## Variabel `.env` penting

| Variabel | Keterangan |
|---|---|
| `APP_URL` | URL backend; dipakai sebagai server di dokumentasi OpenAPI |
| `APP_LOCALE`, `APP_FAKER_LOCALE` | `id`, `id_ID` |
| `DB_*` | Koneksi MySQL (`DB_CONNECTION=mysql`) atau MariaDB (`DB_CONNECTION=mariadb`) |
| `SESSION_DRIVER` | `file`; session hanya dipakai halaman `/docs/api` |
| `QUEUE_CONNECTION` | `database` |
| `CACHE_STORE` | `database` (rate limiter dan cache pengaturan) |
| `MAIL_MAILER`, `MAIL_FROM_ADDRESS` | `MAIL_MAILER=log` di `.env.example` untuk development (email ditulis ke `storage/logs/laravel.log`). `MAIL_FROM_ADDRESS` sengaja kosong di `.env.example` dan wajib diisi, juga dengan mailer `log`, karena email reset password Kepala Sekolah dikirim lewat queue |
| `FRONTEND_URL` | Satu-satunya origin yang diizinkan CORS; juga dasar tautan ke FE: `/mudarris/reset-password` (email reset password Kepala Sekolah), `/login` (kartu akun wali) |
| `GOOGLE_CLIENT_ID` | Client ID OAuth jenis Web application dari Google Cloud Console, sama dengan `NEXT_PUBLIC_GOOGLE_CLIENT_ID` di FE. `aud` ID token harus sama dengan nilai ini. Kosong → `POST /auth/staff/google` membalas 503 |
| `TRUSTED_PROXIES` | IP/CIDR proxy dipisah koma, atau `*`; kosong di lokal. Di server wajib berisi IP server FE (BFF) dan reverse proxy di depan BE. Menentukan apakah header `X-Forwarded-*` dipercaya: IP klien untuk semua rate limiter berbasis IP, serta skema dan host signed URL |
| `SUPERADMIN_NAME`, `SUPERADMIN_EMAIL`, `SUPERADMIN_PASSWORD` | Akun Kepala Sekolah untuk `SuperAdminSeeder` (lewat `config/superadmin.php`). Password minimal 8 karakter berisi huruf dan angka; seeder berhenti dengan pesan jelas kalau kosong atau tidak valid |

`APP_URL` harus sama dengan alamat yang dibuka klien untuk URL file publik (`avatar_url`, `foto_url` guru), karena URL disk `public` dibentuk dari `APP_URL`. Signed URL file private dibentuk dari host request, jadi di balik reverse proxy isi `TRUSTED_PROXIES` supaya header `X-Forwarded-*` dipercaya.

## Dokumentasi API

- UI: `GET /docs/api` (Stoplight Elements), JSON: `GET /docs/api.json`. Hanya terbuka di environment selain `production` (Gate `viewApiDocs`).
- Spec hasil export dikomit di `storage/api-docs/api.json` untuk generate tipe TypeScript di FE. Server di spec: `{APP_URL}/api/v1`, path relatif terhadap prefix itu (misal `/health`).
- Route dengan middleware `auth:sanctum` otomatis bertanda Bearer; route lain `security: []`.
- Respons error ditulis inline per operasi dengan skema A7 dan `code` berupa enum. `ApiErrorResponseExtension` memetakan exception yang terdeteksi Scramble (termasuk `@throws` di service) ke kode A7. `ResponsErrorRouteExtension` menambahkan respons dari middleware yang tidak terdeteksi otomatis: 403 `FORBIDDEN` (`role:`, `signed`), 403 `ACCOUNT_INACTIVE` (`akun.aktif`), 404 `NOT_FOUND` (route berparameter), 429 `TOO_MANY_REQUESTS` (`throttle:`). `ResponsFileExtension` membuang entri `application/json` kosong di respons file. Beberapa kode pada status yang sama digabung dalam satu enum, misal 422 `BUSINESS_RULE` + `VALIDATION_ERROR`.

## Pola respons

- Sukses: `ApiResponse::success($data, $message, $meta, $status)`.
- List berpaginasi: `ApiResponse::paginated(XResource::collection($paginator))` menghasilkan `meta: { current_page, per_page, total, last_page }`.
- Error: `ApiResponse::error($message, KodeError::X, $status = null, $errors = null)`. Status bawaan diambil dari `KodeError::status()`.
- Pelanggaran aturan bisnis: lempar `App\Exceptions\BusinessRuleException` dengan pesan untuk pengguna, dirender 422 `BUSINESS_RULE`.

Pemetaan exception ke format A7 (`App\Exceptions\ApiExceptionRenderer`, didaftarkan di `bootstrap/app.php`):

| Sumber | Status | Kode |
|---|---|---|
| `ValidationException` | 422 | `VALIDATION_ERROR` (pesan "Data tidak valid", `errors` per field) |
| `AuthenticationException` | 401 | `UNAUTHENTICATED` |
| `BusinessRuleException` | 422 | `BUSINESS_RULE` |
| `AuthorizationException` / 403 | 403 | `FORBIDDEN` |
| `AksesAkunDitolakException` (login dengan akun nonaktif) | 403 | `ACCOUNT_INACTIVE` |
| `IzinKurangException` (guru tanpa izin modul, atau grup pengaturan khusus Kepala Sekolah) | 403 | `FORBIDDEN` (pesan menyebut izin yang perlu diminta, atau "Bagian ini khusus Kepala Sekolah.") |
| `LayananTidakTersediaException` (`GOOGLE_CLIENT_ID` kosong, kunci publik Google gagal diunduh) | 503 | `SERVER_ERROR` |
| `InvalidSignatureException` (signed URL media kedaluwarsa atau diubah) | 403 | `FORBIDDEN` ("Tautan file sudah kedaluwarsa atau tidak valid. …") |
| `ModelNotFoundException` / `abort(404)` di route yang ada | 404 | `NOT_FOUND` ("Data tidak ditemukan.") |
| Route tidak ada, metode HTTP salah (405) | 404 | `NOT_FOUND` ("Endpoint tidak ditemukan. …") |
| `InvalidQuery` spatie (filter/sort di luar daftar) | 422 | `VALIDATION_ERROR` |
| Throttle | 429 | `TOO_MANY_REQUESTS` (header `Retry-After` ikut dikirim) |
| Unggahan melebihi `post_max_size` (413) | 422 | `VALIDATION_ERROR` ("Ukuran file terlalu besar. Maksimal 5 MB per file.") |
| Status 4xx lain di luar daftar A7 | 422 | `VALIDATION_ERROR` |
| Mode pemeliharaan | 503 | `SERVER_ERROR` |
| Exception lain | 500 | `SERVER_ERROR` (detail tidak dikirim ke klien, tetap tercatat di log) |

Middleware:

- `ForceJsonResponse`: dipasang di grup `api`, memaksa `Accept: application/json`.
- `akun.aktif` (`EnsureAccountActive`): token milik akun `nonaktif` ditolak 403 `ACCOUNT_INACTIVE`.
- `password.diganti` (`EnsurePasswordDiganti`): akun dengan `wajib_ganti_password` ditolak 403 `PASSWORD_WAJIB_DIGANTI`. Dipasang di semua route login kecuali `GET /auth/me`, `PUT /auth/password`, dan `POST /auth/logout` (grup route terpisah di `routes/api.php`). Terdokumentasi di OpenAPI lewat `ResponsErrorRouteExtension`.
- `role:super_admin,guru` (`EnsureRole`): role di luar daftar ditolak 403 `FORBIDDEN`. Nama role yang salah ketik di route memicu error 500 supaya cepat ketahuan.
- `izin:modul,level` (`EnsureIzin`): Kepala Sekolah lolos, guru butuh izin modul itu di level yang sama atau `kelola`, wali murid ditolak; lewat `IzinKurangException`. Nama modul atau level yang salah ketik memicu error 500. Terdokumentasi di OpenAPI lewat `ResponsErrorRouteExtension`.
- Policy (`app/Policies`, ditemukan otomatis dari nama model): `KelasPolicy`, `MuridPolicy`, `TagihanPolicy` memeriksa per data dengan scope yang sama seperti daftar (`Kelas::diampuOleh`, `Murid::visibleTo`, `Tagihan::visibleTo`) dan menolak dengan `Response::denyAsNotFound()`. Laravel mengubah penolakan itu menjadi `HttpException` 404 sebelum `ApiExceptionRenderer`, sehingga balasannya 404 `NOT_FOUND` "Data tidak ditemukan.", sama persis dengan id yang memang tidak ada. Setelah `findOrFail`, controller memanggil `Jangkauan::pastikanTerlihat($model)` untuk Policy `view` yang hanya membalas 404, dan `Gate::authorize(...)` untuk aksi yang bisa membalas 403.
- `signed:relative`: hanya di `GET /media/{token}`.
- Rate limiter (`AppServiceProvider`, alias `throttle` ke `BatasiPercobaan`): nama dan angkanya di `PROMPT_BE_TK.md` B7.

## Auth dan akun

- Token Sanctum dikirim sebagai `Authorization: Bearer`, berlaku 30 hari sejak login dan ditolak setelah 1 hari tidak dipakai untuk token `web` atau 30 hari untuk token `mobile` (`sanctum.batas_tidak_dipakai` dan `batas_tidak_dipakai_mobile`, callback `Sanctum::authenticateAccessTokensUsing` di `AppServiceProvider`), nama token = `perangkat` (`web` | `mobile`). Logout mencabut token yang sedang dipakai; ganti password mencabut token lain; reset password dan penonaktifan akun mencabut semua token.
- Login Google (`POST /auth/staff/google`) untuk guru dan Kepala Sekolah: `AuthService::loginGoogle()` memakai `GoogleIdTokenVerifier`, mencocokkan email dari token dengan akun yang ada (tidak pernah membuat akun), menyimpan `users.google_sub` saat login pertama, dan menolak akun Google lain dengan email yang sama. Guru hanya bisa login dengan cara ini.
- Login password (`POST /auth/staff/login`) hanya untuk Kepala Sekolah. Email tidak terdaftar, password salah, akun guru, dan akun wali murid mendapat pesan yang sama ("Email atau password salah."). Status akun baru dicek setelah password benar.
- Login wali (`POST /auth/wali/login`) dengan NIS anak sebagai username (dinormalkan ke huruf besar tanpa spasi). NIS tidak terdaftar, password salah, dan akun bukan wali mendapat pesan yang sama ("NIS atau password salah."). Status dicek setelah password benar. Akun wali tidak punya email.
- Akun wali otomatis (`WaliMuridService::buatAkunOtomatis()`) dibuat saat Kepala Sekolah mengisi NIS murid aktif yang belum punya wali (`NisMuridService::isi()`; murid dari `POST /murid`, import, dan PPDB tanpa login): username NIS, password `tanggal_lahir` format `dmY`, `wajib_ganti_password = true`, nama "Wali <nama panggilan>", `profil_lengkap = false`, kontak utama. `lepasAkunOtomatisBelumDipakai()` menonaktifkan akun itu saat anaknya ditambahkan ke akun lain atau murid dihapus. `resetPassword()` mengembalikan password ke tanggal lahir anak kontak utama.
- Lupa dan reset password hanya untuk Kepala Sekolah. Balasan tidak membedakan email terdaftar atau tidak, dan tidak mengirim apa pun ke akun guru (login lewat Google) atau wali murid (tidak punya email; reset lewat Kepala Sekolah). Tautan berlaku 60 menit (`auth.passwords.users.expire`).
- `PUT /auth/profil` dan `PUT /guru/{id}` menerima `multipart/form-data` dengan metode PUT langsung (tanpa `_method`): PHP 8.4 mem-parse body PUT lewat `request_parse_body()` di Symfony HttpFoundation. Sudah dicoba dengan curl ke server lokal.
- Password baru (ganti, reset): minimal 8 karakter berisi huruf dan angka (`Password::defaults()`). Nomor HP: diawali `08`, 10–15 digit (`App\Rules\NomorHp`).
- Izin modul guru (A2.13): `User::izinEfektif()` (Kepala Sekolah `kelola` semua modul, guru dari `izin_guru`, wali murid tanpa izin), `User::punyaIzin()`, dan `User::pastikanIzin()`. Endpoint modul memakai middleware `izin:modul,level`; pembatasan per role lewat middleware `role:`. Gate `kelola-keuangan` dan kolom `guru.bisa_kelola_keuangan` dihapus di `be/hak-akses-status-murid`.

## File dan media

`App\Services\MediaService` (B5):

- Gambar (`MediaService::aturanGambar()`: jpg/jpeg/png/webp, maksimal 5 MB) diperkecil ke lebar maksimal 1600 px, diputar sesuai EXIF, disimpan sebagai JPEG kualitas 80 dengan nama UUID, metadata EXIF dibuang.
- File publik (avatar, foto guru) di disk `public`, URL lewat `Storage::url()`. File lama dihapus setelah transaksi berhasil.
- File private di disk `local` disajikan lewat `GET /media/{token}`: token = path terenkripsi (`Crypt`, base64 url-safe), URL ditandatangani relatif (`URL::temporarySignedRoute(..., absolute: false)`) dan berlaku 30 menit, respons `Cache-Control: private, max-age=1800`. Token rusak atau file sudah dihapus dibalas 404.
- Lampiran pengumuman (disk `local`, folder `pengumuman/`, `MediaService::aturanDokumen()`) disimpan lewat `simpanDokumen()`: PDF apa adanya, gambar seperti di atas. Nama asli (`lampiran_nama`, ekstensinya mengikuti file tersimpan) dan ukuran file tersimpan (`lampiran_ukuran`) ikut dicatat. Pengguna yang login membukanya lewat signed URL; lampiran pengumuman publik yang sudah terbit lewat `GET /public/pengumuman/{slug}/lampiran` (alamat tetap, `responsPrivat()` dengan nama asli, `Cache-Control: no-cache` karena isi alamat itu berubah saat lampiran diganti).
- Foto absensi (disk `local`, folder `absensi/`, maksimal 2 MB) tidak diberi signed URL. `GET /absensi/{id}/foto` memakai `auth:sanctum` dan `AbsensiPolicy`: hanya pemilik absensi dan Kepala Sekolah. File dihapus `absensi:hapus-foto-lama` setelah `absensi.masa_simpan_foto_bulan`.

## Skema database

- 41 tabel: 32 tabel domain A4 (termasuk `users`, `izin_guru`, `riwayat_status_murid`, `akses_absen_susulan`, `absensi_murid`, `libur_kelas`, dan `orang_tua`), bawaan Laravel (`cache`, `cache_locks`, `jobs`, `failed_jobs`, `password_reset_tokens`, `personal_access_tokens`, `notifications`, `migrations`), dan `activity_log` (spatie). Satu migration per tabel; `job_batches` dan `sessions` bawaan tidak dibuat karena tidak dipakai.
- Foreign key: tabel anak dan pivot `cascade` (`murid_wali`, `kelas_murid`, `pengumuman_kelas`, `pengumuman_murid`, `kegiatan_foto`, `rapor_detail`, `galeri_foto`, profil `guru`/`wali_murid` ke `users`); kolom pelaku (`dibuat_oleh`, `diverifikasi_oleh`, `disetujui_oleh`, `diproses_oleh`, `dibayar_oleh`) `null on delete`; `kelas.wali_kelas_id`, `kelas.guru_pendamping_id`, `pendaftaran.murid_id` `null on delete`; sisanya (data keuangan, rapor, kegiatan, tahun ajaran) `restrict`. `users`, `murid`, dan `pengumuman` memakai soft delete, jadi hapus fisik jarang terjadi.
- Cascade di database tidak menjalankan observer Eloquent. Penghapusan data yang punya file (kegiatan, rapor, galeri) harus lewat Eloquent di service supaya file fisiknya ikut terhapus (B5).
- Scope visibilitas (B4), dipakai semua endpoint terkait mulai Fase 3:

| Scope | Kepala Sekolah | Guru | Wali murid |
|---|---|---|---|
| `Kelas::diampuOleh($user)` | – | kelas di tahun ajaran aktif tempat dia wali kelas atau guru pendamping | – |
| `GET /kelas`, `GET /kelas/{id}` | semua kelas | `Kelas::diampuOleh` | ditolak 403 (`role:`) |
| `Murid::visibleTo` | semua | murid di kelas yang diampu | anaknya |
| `Murid::dataMuridUntuk` (`GET /murid`, detail murid) | semua | izin lihat data murid: semua; lainnya `visibleTo` | anaknya |
| `Tagihan::visibleTo` | semua | izin lihat keuangan: semua; lainnya: murid yang terlihat (`visibleTo`) | tagihan anaknya |
| `Pembayaran::visibleTo` | semua | izin lihat keuangan: semua; lainnya: pembayaran dari tagihan yang terlihat (riwayat di detail tagihan) | pembayaran tagihan anaknya |
| `KegiatanKelas::visibleTo` | semua | kelas yang diampu | kelas yang diikuti anaknya yang masih bersekolah (`Kelas::diikutiAnak`) |
| `Rapor::visibleTo` | semua | kelas yang diampu | tidak ada |
| `Pengumuman::visibleTo` (feed) | semua, termasuk draft | izin lihat pengumuman: semua; lainnya: terbit untuk semua / guru / kelas yang diampu / murid di kelasnya, plus tulisannya sendiri (termasuk draft) | terbit untuk semua / wali murid (hanya kalau masih punya anak aktif) / kelas anaknya / anaknya, plus tulisannya sendiri |
| `Pendaftaran::visibleTo` | semua | tidak ada | miliknya |
| `Absensi::visibleTo` | semua | izin lihat laporan absensi: semua; lainnya: miliknya | ditolak 403 (`role:`) |

`User::punyaIzin()` menentukan cakupan per modul; petugas keuangan = izin `keuangan` `kelola`.

## Perubahan dari spesifikasi awal

Semua sudah ditulis ke `PROMPT_BE_TK.md` (Bagian A dan B) dan Bagian A `PROMPT_FE_TK.md`, sehingga Bagian A kedua file tetap identik. Nomor 1–11 disetujui setelah Fase 0 (commit `18b77e5` di BE, `d02aa0e` di FE); nomor 12–14 disetujui setelah Fase 1.

1. PHP minimum 8.4 (sebelumnya 8.3+), karena `spatie/laravel-activitylog` 5 dan Pest 5 membutuhkannya. **Diubah di `ccr-321f1c6b-kacabx`**: minimum 8.5 atas permintaan pemilik repo (lihat "Keputusan yang sudah diterapkan").
2. `intervention/image` v4 (sebelumnya v3), versi stabil terbaru.
3. Kepala Sekolah punya profil `guru` (jabatan "Kepala Sekolah") yang dibuat `SuperAdminSeeder`, supaya bisa mencatat kegiatan kelas (`kegiatan_kelas.guru_id` mengarah ke `guru`). Profil ini tidak muncul di `GET /guru`, tidak bisa dinonaktifkan, dan tidak dihitung di statistik `guru_aktif`.
4. Kunci pengaturan baru `ppdb.tahun_ajaran_id` sebagai tahun ajaran tujuan PPDB. `ppdb.dibuka = true` ditolak kalau kunci ini kosong atau tahun ajarannya tidak ada. Kuota dihitung per tahun ajaran tersebut.
5. Kolom baru `pendaftaran.hubungan` (enum Hubungan), diisi wali saat `POST /pendaftaran`, dipakai saat menautkan ketika diterima.
6. `ACCOUNT_REJECTED` saat login membawa alasan penolakan di `message`. **Dihapus di `be/login-google-staff`** bersama status `ditolak`.
7. Payload dashboard guru mendapat `pembayaran_menunggu` (int untuk guru `bisa_kelola_keuangan`, `null` untuk guru lain).
8. `POST /guru` mengembalikan `password_awal` sekali di respons 201; tidak dikirim lewat email dan tidak disimpan sebagai teks biasa. **Dihapus di `be/login-google-staff`**: guru tidak punya password.
9. Field opsional `perangkat` (`web` | `mobile`, default `web`) di `POST /auth/login` dan `POST /auth/google` (sejak `be/login-nis`: `POST /auth/login-wali`), dipakai sebagai nama token.
10. Field gambar di respons pengaturan mendapat pasangan `*_url` (`profil.logo_url`, `landing.hero.gambar_url`, `landing.fasilitas[].gambar_url`); diabaikan saat `PUT /pengaturan`.
11. `POST /tagihan` (tagihan sekali) melewati murid yang sudah punya tagihan jenis itu (selain `dibatalkan`) dan mengembalikan `{ dibuat, dilewati }`.
12. Signed URL file private (A7 "File private", `GET /media/{token}`, B5): `*_url` file private bisa langsung dipakai di `<img>` / `<a>` tanpa header Authorization dan berlaku 30 menit. Hak akses dicek saat URL dibuat di Resource; route media tidak memakai `auth:sanctum` dan hanya memvalidasi signature, masa berlaku, dan token.
13. Profil guru milik Kepala Sekolah tetap bisa dibuka dan diubah lewat `GET/PUT /guru/{id}`. `PATCH /guru/{id}/status` dan perubahan `bisa_kelola_keuangan` untuk profil itu ditolak dengan 422 `BUSINESS_RULE`.
14. Pemetaan status HTTP di luar daftar A7: 405 → 404 `NOT_FOUND`; 413 → 422 `VALIDATION_ERROR` dengan pesan "Ukuran file terlalu besar. Maksimal 5 MB per file."; 4xx lain → 422 `VALIDATION_ERROR`; 503 → 503 `SERVER_ERROR`.

Setelah review Fase 4–5 (commit `a460da8` di BE, `1562d42` di FE, Bagian A kedua file tetap identik):

15. Petugas keuangan bisa mencatat pembayaran transfer (bukti opsional, langsung diterima), selain tunai (A2.5, A3, A6, A7 `POST /tagihan/{id}/pembayaran`, B6.3).
16. Jenis notifikasi baru `tagihan_tertunda` untuk Kepala Sekolah saat generate terjadwal dilewati karena bulan di luar tahun ajaran aktif (A6, daftar jenis A7, B6.2).
17. Mengeluarkan murid dari kelas ditolak kalau murid sudah punya rapor di kelas itu (B6.5).

Setelah review Fase 6–7 (commit `3ecfee0` di BE, `a6a73e7` di FE, Bagian A tetap identik):

18. `POST /rapor` untuk G dan SA, hanya murid di kelas yang diampu sebagai wali kelas atau pendamping di tahun ajaran aktif.
19. `GET /galeri-album/{id}` (SA) untuk album beserta semua foto; `GET /galeri-album` berisi `cover_url` dan `jumlah_foto` tanpa daftar foto.
20. `POST /pendaftaran` ditolak kalau NIK anak sudah punya pendaftaran selain `ditolak` atau sudah dipakai murid; pendaftar yang pernah ditolak boleh daftar ulang (A7, B6.11).

Setelah audit dashboard FE Fase 3 (branch `be/revisi-audit`, Bagian A kedua file identik, di-push ke `main` repo FE):

21. Kunci pengaturan `beranda.info_wali` (grup `beranda`) dan `info_sekolah` di dashboard wali; enum `NadaInfo` (A4, A5, A7).
22. `PUT /tagihan/{id}` (K). **Revisi setelah review:** unique tagihan tetap (murid_id, jenis_tagihan_id, periode), generate melewati tagihan yang dibatalkan, dan `POST /tagihan/{id}/aktifkan` (SA) memulihkannya (A2.4, A3, A4, A6, A7, B6.1, B7).
23. `PUT /kegiatan-foto/{id}` (pembuat, SA).
24. `PUT /rapor/{id}` untuk SA saat `diajukan`; `POST /rapor/{id}/tarik` (A2.8, A6, A7, B6.9, B7).
25. `PATCH /murid/{id}/wali/{wali_murid_id}` dengan tepat satu kontak utama per murid.
26. `nik`, `alamat`, `pekerjaan` di `wali_murid` `/auth/me`; `PUT /wali/profil` boleh sebagian; `PUT /wali-murid/{id}` (SA).
27. Filter boolean menerima `true`/`false` (konvensi query A7).
28. Istilah "Password" masuk glosarium C4 (hanya di `PROMPT_BE_TK.md`; Bagian C FE tidak disentuh).
29. Setelah review: "Bentuk data" di A7 (field yang selalu dikirim wajib di OpenAPI, skema detail tersendiri) dan item `landing.*` di respons pengaturan selalu lengkap (commit `3d94a95` di `main` repo FE).

Login wali dengan NIS (branch `be/login-nis`, disetujui pemilik repo sebelum dikerjakan; Bagian A disalin identik ke `PROMPT_FE_TK.md`, commit `1d8355c` di `main` repo FE):

30. Wali murid login dengan NIS anak + password (`POST /auth/login-wali`); login Google dan `POST /auth/google` dihapus. Akun wali dibuat otomatis per murid (username NIS, password awal tanggal lahir DDMMYYYY, wajib ganti password), kode error `PASSWORD_WAJIB_DIGANTI`, `PUT /auth/password` untuk semua role (A2.1, A3, A6, A7).
31. Tambah anak dengan NIS + tanggal lahir (`POST /wali/tambah-anak`) menggantikan kode tautan; `POST /murid/{id}/kode-tautan`, `POST /wali/tautkan-anak`, dan `kode-tautan:bersihkan` dihapus (A2.2, A3, A6, A7, B6.2).
32. `POST /wali-murid/{id}/reset-password` dan `GET /murid/{id}/kartu-akun` (SA) (A3, A7).
33. PPDB tanpa login: `POST /public/pendaftaran`, `GET /public/pendaftaran/status`; pendaftar yang diterima dibuatkan akun wali (A2.3, A3, A6, A7, B6.11).
34. `PUT /wali/profil` dengan `nama` dan `no_hp` wajib (A7).
35. Skema: `users.username`, `users.wajib_ganti_password`, `users.email` nullable, `users.google_id` dan `murid.kode_tautan`/`kode_tautan_expired_at` dihapus, `pendaftaran.wali_murid_id` nullable (A4).

Login staff dan wali murid terpisah (branch `be/login-terpisah`, diminta pemilik repo; Bagian A `PROMPT_FE_TK.md` belum disalin):

36. `POST /auth/login` menjadi `POST /auth/staff/login` dan `POST /auth/login-wali` menjadi `POST /auth/wali/login`; batas percobaan per IP ditambahkan di kedua endpoint, login staff 3/menit per email + IP; balasan role salah sama persis dengan kredensial salah; 429 membawa `Retry-After` (A7, B4, B6.8, B7).
37. Satu dashboard bersama `/dashboard` (A1) dipisah: wali murid tetap di `/dashboard/...`, guru dan Kepala Sekolah di `/mudarris/...` termasuk halaman akun guru. `url` notifikasi dan tautan email mengikuti area penerima (A1, A6, A7).

Login Google staff (branch `be/login-google-staff`, diminta pemilik repo; Bagian A disalin identik ke `PROMPT_FE_TK.md` di branch `fe/login-google-staff` repo FE):

38. Guru dan Kepala Sekolah login dengan Google (`POST /auth/staff/google`), Kepala Sekolah juga dengan password; guru tidak punya password. Lupa/reset password dan `PUT /auth/password` hanya untuk Kepala Sekolah (dan wali murid untuk ganti password) (A2.1, A3, A6, A7, B6.7, B6.8, B7).
39. Pendaftaran guru mandiri dan persetujuan/penolakan dihapus: `POST /auth/register-guru`, `POST /guru/{id}/setujui`, `POST /guru/{id}/tolak`, status `pending`/`ditolak`, `ACCOUNT_PENDING`, `ACCOUNT_REJECTED`, notifikasi `guru_baru`, `tertunda.guru_pending`, halaman `/mudarris/daftar` dan `/mudarris/menunggu-persetujuan` (A1, A3, A5, A6, A7).
40. Skema: `users.google_sub`, email disimpan huruf kecil, `guru.disetujui_oleh`/`disetujui_at`/`alasan_penolakan` dihapus (A4). Guru tidak dihapus, hanya dinonaktifkan.

Absensi (branch `be/absensi`, diminta pemilik repo; Bagian A disalin identik ke `PROMPT_FE_TK.md` di branch `fe/absensi` repo FE):

41. "Tidak ada modul absensi" di A1 diganti absensi guru aktif dan Kepala Sekolah berbasis lokasi dan foto (A1, A2.12, A3, A6).
42. Tabel `absensi`, grup pengaturan `absensi` dengan 8 kunci, enum `JenisAbsensi` dan `StatusAbsensi` (A4, A5).
43. Endpoint `GET /absensi/hari-ini`, `POST /absensi`, `GET /absensi`, `GET /absensi/{id}/foto`, `PATCH /absensi/{id}/koreksi`, `GET /absensi/rekap`, `GET /absensi/rekap/export`; `grup=absensi` di `GET /pengaturan` (A7, B2, B4, B5, B6.2, B6.14, B7, B8).

Hak akses guru dan status murid (branch `be/hak-akses-status-murid`, diminta pemilik repo; Bagian A disalin identik ke `PROMPT_FE_TK.md` di branch `fe/hak-akses-status-murid`):

44. Izin modul guru `keuangan`, `konten_website`, `laporan_absensi`, `data_murid`, `pengumuman` dengan level `lihat`/`kelola`, preset, dan endpoint `GET /izin`, `PUT /guru/{id}/izin`, `POST /guru/{id}/izin/preset`; `user.izin` menggantikan `permissions.kelola_keuangan`; `guru.bisa_kelola_keuangan` dihapus (A1, A2.1, A2.6, A2.13, A3, A4, A5, A6, A7, B1, B4, B6.15, B7, B8).
45. Status murid lanjutan (`tahun_lulus`, `sekolah_tujuan`, `keterangan_status`), tabel `riwayat_status_murid`, `PATCH /murid/{id}/status`, `POST /murid/status-massal`, `GET /murid/tahun-lulus`, filter `tahun_lulus`; `PUT /murid/{id}` tidak lagi menerima status (A2.14, A3, A4, A6, A7, B6.16).
46. Import murid `GET /murid/import/template`, `POST /murid/import/pratinjau`, `POST /murid/import` (A2.14, A7, B6.17).
47. Wali yang semua anaknya tidak aktif tidak menerima pengumuman target `semua` dan `wali_murid`; `wali_murid.anak[].status` di `/auth/me` (A2.14, A7).

## Keputusan teknis

Disetujui di Fase 0 (belum semuanya dipakai; diterapkan di fase terkait):

- Kolom yang tidak diisi saat akun dibuat bersifat nullable: guru (nip, nuptk, tempat/tanggal lahir, alamat, pendidikan terakhir, foto; `jabatan` default "Guru"), wali murid (pekerjaan, alamat; diisi saat onboarding).
- Resource yang tidak dirinci A7 berisi kolom tabel tanpa password, token, `deleted_at`; `*_path` diganti `*_url`; relasi di-nest.
- Email hanya untuk reset password (sejak `be/login-google-staff` hanya Kepala Sekolah; email persetujuan/penolakan guru dihapus). Notifikasi lain lewat database.
- Link reset password: `{FRONTEND_URL}/mudarris/reset-password?token=…&email=…`. Field `url` notifikasi mengikuti peta route FE B4 di area penerima (`Role::beranda()`: `/mudarris` untuk Kepala Sekolah dan guru, `/dashboard` untuk wali murid).
- Wali tidak mengisi `jumlah` pembayaran; server mengisi `jumlah = total` tagihan (juga untuk tunai).
- Pembatalan tagihan ditolak kalau tagihan `lunas` atau masih ada pembayaran `menunggu`; alasan disimpan di `catatan` dan activity log.
- Keringanan untuk murid + jenis tagihan yang sama tidak boleh tumpang tindih periodenya; berlaku juga untuk tagihan sekali (acuan tanggal pembuatan).
- Generate tagihan bulanan hanya untuk periode dalam rentang tahun ajaran aktif. `keuangan.tanggal_jatuh_tempo` divalidasi 1–28.
- Kode `INV-YYYYMM` tagihan sekali memakai bulan pembuatan. NIS tidak lagi dibuat sistem sejak `be/nis-manual`; NIS lama berformat `TA{tahun masuk}{urut}`.
- Tautkan anak dibatasi 5 percobaan per menit per user. Wali pertama yang tertaut menjadi kontak utama. Sejak `be/login-nis` berlaku untuk tambah anak dengan NIS.
- Login mengecek status akun hanya setelah password benar.
- `PATCH /guru/{id}/status` hanya untuk guru `aktif`/`nonaktif`. Sejak `be/login-google-staff` tidak ada lagi status `pending`/`ditolak`.
- `GET /pengaturan` dan `GET /public/profil` mengembalikan objek datar dengan kunci lengkap (`"profil.visi": …`), sama seperti format `PUT /pengaturan`.
- Enum disimpan sebagai kolom `string` (bukan ENUM MySQL) dan di-cast ke enum PHP.
- Aturan yang tidak bisa dijaga index MySQL (tepat 1 tahun ajaran aktif, 1 kelas per tahun ajaran, maksimal 1 pembayaran `menunggu`/`diterima` per tagihan) dijaga di service dalam transaksi dengan lock baris.

Diambil selama Fase 1:

- Migration `users` (dan `password_reset_tokens` yang dipisah ke file sendiri) dikerjakan di Fase 1, bukan Fase 2, karena middleware `EnsureAccountActive` dan `EnsureRole` membaca kolom `role` dan `status`. Tabel `sessions` bawaan tidak dibuat.
- `ApiResponse::paginated()` menerima `XResource::collection($paginator)`, bukan `($paginator, ResourceClass)` seperti contoh di B3: dengan nama class sebagai string, Scramble mendokumentasikan `data` sebagai `string`; dengan koleksi, `data` terbaca sebagai array Resource.
- Kode error A7 dimodelkan sebagai enum `App\Enums\KodeError` beserta status HTTP-nya, dipakai bersama oleh `ApiExceptionRenderer`, middleware, dan extension Scramble.
- `App\Support\Scramble\ApiErrorResponseExtension` mengganti bentuk error bawaan Scramble (`{ message, errors }`) dengan format A7 di dokumentasi, supaya tipe yang digenerate FE sesuai respons sebenarnya. Respons 403 dari middleware (`ACCOUNT_*`, `FORBIDDEN` role) tidak terdeteksi otomatis oleh Scramble.
- Field `errors` selalu ada di respons error (`null` jika tidak ada detail per field).
- Serialisasi tanggal global lewat `Carbon::serializeUsing()` di `AppServiceProvider`: semua tanggal di JSON ditulis ISO 8601 dengan offset `+07:00`. Kolom tanggal murni (misal `tanggal_lahir`) tetap harus diformat `Y-m-d` di Resource.
- Pesan untuk pengguna memakai sapaan "Anda", mengikuti contoh di A7.
- `lang/id/validation.php` dibuat dengan `laravel-lang/common` 6.8.0 di proyek terpisah, lalu hanya file ini yang dikomit. Paket itu tidak dipasang di repo karena membutuhkan ekstensi `bcmath` lewat `dragon-code/support`. Pesan yang belum diterjemahkan atau keliru diperbaiki (misal `password.letters` sebelumnya berbunyi "karakter", sekarang "huruf"), dan daftar `attributes` bawaan dikosongkan untuk diisi nama field proyek ini per fase.
- Rute bawaan yang tidak ada di A7 dimatikan: rute web `/`, `/up`, `sanctum/csrf-cookie` (`sanctum.routes = false`), dan `storage/{path}` milik disk `local` (`serve = false`).
- `google/apiclient-services` dipangkas lewat skrip `Google\Task\Composer::cleanup` (hanya `Oauth2` disimpan). Tanpa daftar layanan, skrip tidak memangkas apa pun dan paket berukuran sekitar 370 MB. `verifyIdToken()` tidak membutuhkan kelas layanan. Paket dan skrip ini dilepas di `be/login-nis`.
- Larastan memakai `parseModelCastsMethod: true`; tanpa itu, cast di `casts()` diabaikan karena PHPDoc `array<string, string>` dan kolom enum terbaca sebagai `string`.
- `laravel/pao` (bawaan skeleton Laravel 13) dilepas karena tidak ada di desain. `CLAUDE.md`/`AGENTS.md` bawaan skeleton (instruksi Laravel Boost), `CHANGELOG.md`, workflow `.github` milik repo Laravel, dan aset npm/Vite tidak disalin.
- CORS: dengan satu origin yang diizinkan, header `Access-Control-Allow-Origin` selalu berisi `FRONTEND_URL`, sehingga browser di origin lain menolak respons.

Diambil selama Fase 2:

- Enum `JenisKelamin` (`L`, `P`) untuk kolom `jenis_kelamin` di `guru`, `murid`, dan `pendaftaran`. Nilainya dari A4; A5 tidak mendaftarkannya, jadi kontrak tidak berubah.
- `guru.jenis_kelamin` nullable karena profil guru Kepala Sekolah dibuat seeder dari `.env` yang tidak memuat jenis kelamin. Validasi pendaftaran dan pembuatan guru (Fase 3) tetap mewajibkannya.
- Kolom lain yang dibuat nullable karena desain tidak menyebut dan datanya memang bisa belum ada: `kegiatan_kelas.tema` dan `deskripsi`, `rapor_detail.deskripsi` (baris dibuat kosong saat `POST /rapor`), `rapor.catatan_guru`, `agenda.deskripsi`, `galeri_album.deskripsi` dan `cover_path`, `pendaftaran.nama_ayah`/`pekerjaan_ayah`/`nama_ibu`/`pekerjaan_ibu` (anak bisa hanya punya satu orang tua/wali), `pengaturan.nilai` (beberapa kunci bernilai null, misal `ppdb.tahun_ajaran_id`).
- Unique tambahan: `tahun_ajaran.nama` dan `kelas (tahun_ajaran_id, nama)`, supaya tidak ada dua "2026/2027" atau dua "TK A1" di tahun ajaran yang sama.
- `murid_wali` memakai primary key gabungan `(murid_id, wali_murid_id)` dan hanya `created_at`. Model pivot `MuridWali` meng-override `getUpdatedAtColumn()` ke `null`, karena pivot Laravel memakai nama kolom timestamp milik model induk sehingga konstanta `UPDATED_AT` di pivot tidak berlaku.
- `kelas_murid` punya `id` dan timestamp (statusnya diperbarui saat kenaikan kelas), memakai model pivot `KelasMurid`. `pengumuman_kelas` dan `pengumuman_murid` pivot murni tanpa `id`/timestamp.
- Scope memakai konvensi `scopeVisibleTo` (bukan atribut `#[Scope]`) supaya sama dengan nama di B4.
- Kode PPDB memakai tahun dari tahun ajaran tujuan (`PPDB-2027-0001` untuk TA 2027/2028).
- `SuperAdminSeeder` membaca `config('superadmin.*')`, bukan `env()`, supaya tetap bekerja saat konfigurasi di-cache. Seeder menolak kalau email dipakai akun non-Kepala Sekolah atau sudah ada Kepala Sekolah aktif dengan email lain.
- `PengaturanSeeder` hanya mengisi nilai yang tidak mengarang fakta sekolah: nama sekolah, visi, misi, hero, dua program (Kelompok A/B), dan nilai keuangan/PPDB dari A4. NPSN, alamat, kontak, logo, peta, sejarah, sambutan, fasilitas, dan keunggulan dibiarkan kosong untuk diisi lewat CMS.
- `DemoSeeder` dipecah per domain di `database/seeders/Demo/`. Email akun demo memakai domain `.test` (tidak bisa menerima email sungguhan). Alamat, telepon, email sekolah, dan rekening di `WebsiteDemoSeeder` fiktif.
- Tanggal data demo mengikuti waktu penulisan (September 2026): SPP Juli–September, rapor semester 1 sudah ada yang terbit, PPDB 2027/2028 sedang dibuka. Jumlah murid 61: 60 murid di kelas ditambah satu murid dari pendaftaran PPDB yang diterima (belum punya kelas karena kelas 2027/2028 belum dibuat).

Diambil selama Fase 5 (lihat juga "Keputusan Fase 4–5 (sudah direview)"):

- `App\Support\NomorUrut` membuat nomor berurutan berawalan (`INV-`, `PAY-`, `PPDB-`; dulu juga NIS) dari nilai terbesar dengan `lockForUpdate` di dalam transaksi; unique index tetap penjaga terakhir. Generate tagihan mengunci nomor dulu, baru membaca tagihan yang sudah ada, supaya dua generate bersamaan tidak membuat tagihan ganda.
- Layanan dipisah per tanggung jawab: `TagihanService` (generate bulanan, tagihan sekali, pembatalan, `potongan()`), `JatuhTempoTagihanService` (terlambat dan pengingat), `PembayaranService` (unggah, tunai, terima, tolak), `KwitansiService`, `LaporanKeuanganService`, `JenisTagihanService`, `KeringananService`.
- Pembayaran dan pembatalan mengunci baris tagihan (`lockForUpdate`) supaya aturan "maksimal satu `menunggu` dan satu `diterima`" terjaga. File bukti dihapus lagi kalau transaksi gagal.
- Laporan dihitung di PHP dari baris tagihan/pembayaran (bukan `GROUP BY` fungsi tanggal), supaya hasilnya sama di MySQL, MariaDB, dan SQLite. Datanya kecil (puluhan murid).
- Kwitansi dirender dompdf dengan font subsetting (`isFontSubsettingEnabled`; bawaan config laravel-dompdf mematikannya), ukuran sekitar 24 KB, bukan 880 KB.
- `Tagihan::label()` menghasilkan "SPP Oktober 2026" (bulanan) atau nama jenis (sekali) untuk notifikasi, kwitansi, laporan, dan ekspor. Rupiah ditulis lewat `App\Support\Rupiah::format()`.
- Notifikasi tagihan memakai kelas dasar `NotifikasiTagihan` (menyalin label, nama anak, total, jatuh tempo saat dibuat).
- `AlasanRequest` menggantikan `TolakGuruRequest`, dipakai tolak guru, batalkan tagihan, dan tolak pembayaran.
- `TagihanController` pindah ke `Api\V1\Keuangan` bersama controller keuangan lain.
- Respons laporan diberi anotasi `@response` di controller dan respons file diberi atribut `#[Response]` Scramble, karena Scramble tidak bisa menyimpulkan bentuknya dari service.

Diambil selama Fase 4 (lihat juga "Keputusan Fase 4–5 (sudah direview)"):

- Scope dipakai di dua tempat yang sama: query daftar (`visibleTo` / `diampuOleh`) dan Policy `view` untuk detail, supaya daftar dan detail tidak pernah berbeda. Pembatasan per role tetap di middleware `role:` (B4).
- `KelasService` memegang CRUD kelas dan penempatan; `KenaikanKelasService` terpisah karena alurnya panjang dan memakai aturan penempatan yang sama (`pastikanMuridAktif`, `pastikanBelumPunyaKelas`, `pastikanMuatKapasitas`). Penempatan mengunci baris kelas dan murid (`lockForUpdate`) di dalam transaksi supaya dua penempatan bersamaan tidak melewati kapasitas atau menaruh murid di dua kelas.
- NIS diisi Kepala Sekolah (`NisMuridService`, B6.19); keunikan diperiksa terhadap NIS murid termasuk yang di-soft delete dan username akun, dengan unique index sebagai penjaga terakhir. Sebelum `be/nis-manual`, NIS diambil dari NIS terbesar berawalan `TA{tahun masuk}`.
- Relasi `Kelas::muridAktif()` (penempatan `aktif`) dipakai untuk `jumlah_murid` dan kapasitas. `Kelas::muatDetail()` memuat relasi detail kelas di satu tempat.
- `PengaturanService` dibuat minimal (`nilai()`, `rekeningSekolah()`) tanpa cache, karena `PUT /pengaturan` (yang akan meng-invalidate cache) baru ada di Fase 7.
- Foto murid disimpan di disk private folder `murid/` lewat `MediaService`; foto lama dihapus setelah transaksi berhasil.
- `routes/console.php`: contoh command `inspire` bawaan skeleton dihapus, diganti jadwal `kode-tautan:bersihkan`.

Diambil selama Fase 3:

- `MediaService` dan `GET /media/{token}` dikerjakan di Fase 3, bukan Fase 4, karena `/auth/me` untuk wali memuat `anak[].foto_url` yang berupa signed URL.
- Parameter route ditulis `{id}` persis seperti A7 (`Route::pattern('id', '[0-9]+')`), sehingga id bukan angka langsung 404. Controller mengambil data dengan `findOrFail`, bukan route model binding.
- `GET /wali/anak` (A7 tidak merinci bentuknya) memakai `AnakWaliResource`: `id, nis, nama_lengkap, nama_panggilan, jenis_kelamin, tanggal_lahir, kelas {id, nama} | null, foto_url, hubungan, is_kontak_utama`. `catatan_khusus` dan data sensitif lain (NIK, alamat) tidak ikut; data lengkap murid ada di `GET /murid/{id}` (Fase 4). Resource yang sama dipakai untuk `anak` di `GET /wali-murid/{id}` dan respons `POST /wali/tautkan-anak`.
- Notifikasi `anak_tertaut` dikirim ke Kepala Sekolah (url `/mudarris/murid/{id}`) dan wali lain yang sudah tertaut ke anak yang sama (url `/dashboard/anak`), supaya penautan oleh orang yang tidak dikenal cepat ketahuan. Wali yang menautkan tidak dikirimi.
- `guru_baru` dikirim ke Kepala Sekolah aktif dengan url `/mudarris/guru/{id}` (**dihapus di `be/login-google-staff`** bersama pendaftaran guru). Semua notifikasi database memakai kelas dasar `App\Notifications\NotifikasiDatabase` (bentuk `{ jenis, judul, pesan, url }`) dan lewat queue; `url` dibentuk `halaman($notifiable, $path)` dari role penerima.
- Kode tautan dinormalisasi sebelum validasi (huruf besar, spasi dan tanda hubung dibuang), karena kode sering disalin dari pesan WhatsApp. Kode salah, kedaluwarsa, dan tanggal lahir tidak cocok dibalas 422 `VALIDATION_ERROR` dengan pesan berbeda di field `kode` / `tanggal_lahir`; anak yang sudah tertaut dibalas `BUSINESS_RULE`. **Dihapus di `be/login-nis`.**
- `GET /guru` dan `GET /wali-murid` menerima `sort` (`nama`, `created_at`, awali `-` untuk menurun; bawaan `nama`), `per_page` (bawaan 15, maksimal 100), dan `search`. Parameter di luar daftar ditolak 422.
- `PATCH /wali-murid/{id}/status` mencabut semua token saat menonaktifkan, sama seperti guru, dan dicatat di activity log `akun`.
- Profil guru Kepala Sekolah dibuat `SuperAdminSeeder` dengan `bisa_kelola_keuangan = true`, supaya data di `GET /guru/{id}` sesuai kenyataan. Nilai yang dikirim ulang tanpa perubahan di `PUT /guru/{id}` diterima; yang mengubahnya ditolak `BUSINESS_RULE`.
- Password awal dari `POST /guru`: 10 karakter huruf dan angka tanpa simbol, supaya mudah didiktekan.
- Enum `Perangkat` (`web`, `mobile`) untuk nama token.
- `lang/id.json` berisi terjemahan teks template email bawaan Laravel (tautan cadangan dan hak cipta). Atribut validasi (`name` → "nama", `no_hp` → "nomor HP", dan seterusnya) ditambahkan di `lang/id/validation.php`.
- Scramble: respons 403 middleware didokumentasikan lewat `ResponsErrorRouteExtension` (lihat "Dokumentasi API"). Skema error A7 dibentuk di satu tempat, `App\Support\Scramble\SkemaErrorA7`.

## Rencana yang sudah disepakati untuk fase berikutnya

- Sudah dikerjakan: `DemoSeeder` membuat kode tautan lewat `KodeTautanService::buat()` (Fase 4), nomor INV/PAY lewat `NomorUrut` dengan awalan dari `TagihanService`/`PembayaranService`, dan potongan lewat `TagihanService::potongan()` (Fase 5). Status dan tanggal data demo (lunas, terlambat, menunggu) tetap disusun seeder karena menggambarkan riwayat tiga bulan. Sejak `be/login-nis` `DemoSeeder` membuat akun wali lewat `WaliMuridService::buatAkunOtomatis()`.
- Sudah dikerjakan di Fase 7: `PengaturanService` dilengkapi penyimpanan, validasi per kunci, dan cache.
- Sudah dikerjakan di Fase 8: respons file, 403 di endpoint detail, dan tipe `*_url` nullable di OpenAPI.

## Saran dari Claude

- Payment gateway (Midtrans), supaya wali bisa membayar tagihan tanpa mengunggah bukti transfer dan menunggu verifikasi manual; belum dibuat karena A2.5 menetapkannya sebagai pengembangan nanti, di luar desain saat ini.

## Akun seed

- Kepala Sekolah: email dan password dari `SUPERADMIN_EMAIL` / `SUPERADMIN_PASSWORD` di `.env`.
- Guru demo (`DemoSeeder`), tanpa password; guru hanya bisa login dengan Google. Untuk mencoba login guru di lokal, Kepala Sekolah mengganti email salah satu guru demo ke alamat Gmail sendiri lewat `PUT /guru/{id}` (halaman Guru di `/mudarris`), lalu masuk dengan akun Google itu. `GOOGLE_CLIENT_ID` di BE dan `NEXT_PUBLIC_GOOGLE_CLIENT_ID` di FE harus terisi.

| Email | Keterangan |
|---|---|
| `siti.rahmawati@guru.tkta8.test` | preset Bendahara (izin kelola keuangan), guru pendamping TK B1 |
| `nur.aini@guru.tkta8.test` | wali kelas TK A1 |
| `dwi.lestari@guru.tkta8.test` | wali kelas TK A2 |
| `sri.wahyuni@guru.tkta8.test` | wali kelas TK B1 |
| `endang.susilowati@guru.tkta8.test` | wali kelas TK B2 |
| `rina.kusumawati@guru.tkta8.test` | preset Admin Website (izin kelola konten website dan pengumuman), guru pendamping TK A1 |
| `fitri.handayani@guru.tkta8.test` | status `nonaktif` |

- Wali murid demo (`DemoSeeder`): setiap murid punya akun wali dengan username NIS. Akun yang sudah dipakai memakai password `wali2026`; akun yang belum pernah login memakai password awal di kartu akunnya (tombol Unduh Kartu Akun di detail murid, atau `Murid::find(id)->passwordAwalWali()` di Tinker; kodenya mengikuti `APP_KEY` masing-masing laptop).

| Username (NIS) | Password | Keterangan |
|---|---|---|
| `TA20260001` | `wali2026` | ayah; tertaut ke dua anak (TK A1 dan TK B1) bersama akun ibu `TA20250001` |
| `TA20250001` | `wali2026` | ibu; tertaut ke dua anak yang sama |
| `TA20260004` | `wali2026` | satu akun untuk kakak-adik; akun otomatis adiknya (`TA20250004`) nonaktif |
| `TA20260011` | `wali2026` | satu anak, profil lengkap |
| `TA20260006` | `wali2026` | sudah ganti password, profil belum lengkap (onboarding) |
| `TA20250030` | kode di kartu akun | belum pernah login, wajib ganti password (anak di TK B2) |
| `TA20270001` | kode di kartu akun | akun otomatis pendaftar PPDB tanpa login yang diterima, wajib ganti password |

  Total 61 akun wali: 44 sudah dipakai, 10 wajib ganti password (`TA20250022`–`TA20250030` dan `TA20270001`), 7 nonaktif (`TA20250004`–`TA20250010`, akun otomatis adik yang ditambahkan ke akun kakaknya). Nama wali dan tanggal lahir anak diacak faker setiap seeding. Token Tinker untuk wali tidak diperlukan lagi.

## Changelog

### Push untuk guru dan Kepala Sekolah (`main`, belum commit)

Fase 9 aplikasi mobile guru. Tanpa migration dan paket baru.

- `PUT /perangkat` untuk semua role, memakai controller dan request yang sama dengan `PUT /wali/perangkat`. Endpoint lama tidak berubah karena dipakai aplikasi 1.0.2. `PerangkatController` dan `DaftarkanPerangkatRequest` pindah dari folder `Wali` ke `Auth`.
- `NotifikasiDatabase::via()` tidak lagi dibatasi ke wali murid. `JenisNotifikasi::lewatPush()` mengecualikan `absensi_tercatat` dan `rapor_diajukan`.
- Reset tautan Google, ganti email, dan penonaktifan guru sudah mencabut token login, jadi push-nya ikut berhenti tanpa kode tambahan.
- Test: isi push tiap jenis untuk staff, dua jenis yang tidak dikirim, pendaftaran HP per role, dan push yang berhenti sesudah keluar, reset Google, dan dinonaktifkan.

### Push ke aplikasi mobile lewat FCM (branch `be/push-fcm`)

Fase 4 aplikasi Flutter wali murid, disetujui pemilik repo pada 25 Desember 2026.

- Migration `2026_12_25_200000_tambah_fcm_token_ke_personal_access_tokens_table.php`. Token FCM disimpan di baris token login, bukan tabel sendiri, supaya push berhenti di semua tempat yang mencabut token login (keluar, reset password, akun dinonaktifkan) tanpa kode tambahan.
- `PUT /wali/perangkat` (`PerangkatController`, `AuthService::daftarkanPerangkat()`). Token FCM yang sama dilepas dari login lain, supaya HP yang berganti akun tidak menerima notifikasi keluarga sebelumnya.
- `PushFcmService`: FCM HTTP v1 dengan `firebase/php-jwt` yang sudah terpasang, tanpa paket baru. Token akses Google di-cache 50 menit. Token HP yang dijawab `UNREGISTERED` atau `SENDER_ID_MISMATCH` dihapus.
- `SaluranFcm` dan `NotifikasiDatabase::toFcm()`: semua notifikasi wali murid ikut terkirim, isinya hanya label jenis.
- `KirimPushFcm`: satu job per HP, dicoba tiga kali, paling banyak sepuluh login terbaru per akun. `KirimNotifikasiPengumuman` mengirim ke semua penerima di satu job, jadi mengirim push langsung dari salurannya akan membuat satu token rusak menghentikan pengumuman untuk wali sesudahnya.
- `config/services.php` dan `.env.example`: `FCM_KREDENSIAL`. Kosong berarti push mati.
- Perbaikan: cuplikan notifikasi pengumuman menempel antara butir daftar dan judul ("Yang dibawaBaju putih"), karena `strip_tags` tidak memberi spasi setelah `li`, `h2`, `h3`, dan `blockquote`.
- `api.json` diekspor ulang. Bagian A di `PROMPT_FE_TK.md` dan tipe API repo FE belum disamakan; web tidak memakai endpoint ini.

### Token aplikasi mobile bertahan 30 hari tanpa dipakai (branch `be/token-mobile-30-hari`)

Dibutuhkan aplikasi Flutter wali murid (`TK_TA8_Mobile`): dengan batas 1 hari, wali harus login lagi setiap kali sehari tidak membuka aplikasi. Pemilik repo menyetujui batas terpisah untuk token `mobile` pada 25 Desember 2026. Token `web` tetap 1 hari, dan batas 30 hari sejak login berlaku untuk keduanya.

- `config/sanctum.php`: kunci `batas_tidak_dipakai_mobile` (menit, 30 hari).
- `app/Providers/AppServiceProvider.php`: callback `Sanctum::authenticateAccessTokensUsing()` memilih batas dari nama token. Nama selain `mobile` memakai batas web.
- `tests/Feature/Auth/SesiDanProfilTest.php`: token `mobile` tetap sah setelah 29 hari tidak dipakai dan ditolak di hari ke-31 sejak login.
- `PROMPT_BE_TK.md` B7, `docs/API.md`, bagian "Auth dan akun" di file ini. Bentuk request dan respons tidak berubah, jadi `api.json` tidak diekspor ulang.

### Sisa temuan audit Desember (branch `be/temuan-sisa-desember`)

- Password awal wali: `Murid::passwordAwalWali()` membuat kode dari HMAC id murid dengan `APP_KEY`; `WaliMuridService::sesuaikanPasswordAwal()` dihapus karena password tidak lagi bergantung pada tanggal lahir. `KartuAkunService` dan `pdf/kartu-akun` menulis kodenya. `POST /wali-murid/{id}/reset-password` menambah `password_awal` (`ResetPasswordWaliResource`). `GantiPasswordRequest` menolak tanggal lahir dan kode itu.
- Migration data `2026_12_25_100000_ganti_password_awal_wali_ke_kode_kartu.php`, bisa dibatalkan (kembali ke tanggal lahir).
- Import murid: `laporan_gagal` (.xlsx base64) dari `TemplateMuridSheet` dengan kolom `alasan`.
- Cakupan guru: `Murid::visibleTo()` memakai `KelasMurid::berjalan()`, `Kelas::muatDetail()` menerima user. Wali kelas yang mencatat pembayaran murid yang sudah keluar sekarang dibalas 404, sebelumnya 403.
- `config/purify.php`, klaim `hd` di `GoogleIdTokenVerifier`, `SeederDemo` sebagai induk semua seeder contoh, dan kwitansi lunas tanpa angka berulang.
- Kontrak: A2, A6, A7, B6, dan B7 di `PROMPT_BE_TK.md`, `docs/kontrak-api-fitur-baru.md`, dan `api.json`.
- Test: 1.476 lolos di SQLite dan di MariaDB 11.8 (container sementara), Pint, PHPStan, `composer check:slop`, `composer audit` 0 advisori. Migration dicoba maju, mundur, dan maju lagi di MariaDB dengan data demo. Laporan 500 baris gagal: 1,3 detik, 107 KB.
- `PendaftaranTest` memakai nama tetap untuk pendaftar kedua; nama acaknya kadang ikut cocok dengan pencarian.

### Perbaikan hasil audit 24 Desember 2026 (branch `be/perbaikan-audit-desember`)

Nomor mengikuti laporan gabungan audit BE.

- Baru: `BatasiPercobaan` (middleware `throttle`, jatah diambil sebelum permintaan diproses), `IpDikenal`, `BatasPiksel`, `MembatasiDaftarIsian`, `LembarImport`.
- Migration: `ubah_kolasi_email_users_table` (`users.email` ke `utf8mb4_bin`, T2), `tambah_tautan_wali_dikunci_ke_murid_table` (T3; diisi dari akun yang sudah dipakai dan log penautan), `cabut_publik_pengumuman_terbatas` (T6).
- T1: NIS dengan huruf mirip ditolak sebelum pencarian akun. T4: kepemilikan anak diperiksa sebelum NIK. T5, T7: respons PPDB publik. T8, S7, S8, S15: limiter di `AppServiceProvider`, `Timebox` di reset password.
- S1: body selain unggahan multipart maksimal 1 MB di `docker/Caddyfile`. S2: dimensi gambar. S3, S11, S13, S14: pembaruan Laravel, `bail`, `max:254`, dan unggahan dibaca dari data tervalidasi. S4: batas jumlah isian. S5: import murid dan NIS. S6: batas PPDB per akun. S9, S10: `docs/docker.md` dan `deploy/.env.example`. S16: `Kelas::diikutiAnak()`. S19: username di notifikasi ke Kepala Sekolah.
- Integritas data: hapus murid, tagihan sekali bayar, tanda terlambat, pendaftaran NIK sama, login, ganti password, sesuaikan password awal, dan cabut akses susulan memeriksa ulang setelah mengunci baris. Log keringanan menyimpan nilai lama; log `murid` untuk tambah, ubah, hapus. `Tagihan::murid()` dan `Keringanan::murid()` memuat murid terhapus.
- Dari uji aturan bisnis dan input yang tidak ada di laporan gabungan: menerima pendaftar dengan NIK terpakai, isian berbentuk array, dan id yang terlalu panjang tidak lagi membalas 500; percobaan login bersamaan ikut terhitung.
- Struktur: foto dihapus lagi kalau penyimpanan data gagal (`MediaService::denganGambar()`), relasi dan scope yang tidak dipakai dihapus, komentar usang diperbaiki, rapor satu kelas tanpa query per murid, JavaScript dompdf dimatikan, `.dockerignore`.
- File konteks: `CLAUDE.md` tidak lagi mewajibkan membaca kedua dokumen besar sampai habis, ditambah `docs/ARCHITECTURE.md`, `docs/API.md`, `docs/DATABASE.md`, `docs/decisions/`, `docs/prd/`. CI di `.github/workflows/ci.yml`: Pint, PHPStan, `check:slop`, `composer audit`, test SQLite dan MariaDB.
- `PROMPT_BE_TK.md` diperbarui di A2, A4, A7, B2, B4–B7. Bagian A di `PROMPT_FE_TK.md` dan `src/types/api.d.ts` di repo FE belum ikut disamakan. `storage/api-docs/api.json` diekspor ulang: 137 path yang sama, tambahan `maxItems`, `maxLength`, dan `pattern`.
- Test: 1.460 lolos di SQLite dan di MariaDB 11.8 (container sementara), Pint, PHPStan, `composer check:slop`. Migration dicoba maju dan mundur dengan data uji. Uji HTTP ke server sementara: login, tambah anak, kwitansi, 240 tebakan bersamaan di MariaDB berhenti di batasnya tanpa balasan 500. Di image Docker: JSON 6 MB dibalas 413, JSON 1 MB aman, gambar 24 megapiksel memakai 130 MB dari 256 MB. 17.500 permintaan berisi input rusak ke semua route: tersisa satu sumber 500 (byte UTF-8 rusak di nama profil lewat form).
- Audit ulang seluruh kode (53 unit, baca kode), sudah diperbaiki:
  - Limiter: kode di cek status PPDB dibaca dari query, bukan dari isi JSON; batas gagal per IP untuk cek status dan login wali, per akun untuk tambah anak, dan per hari untuk pendaftaran PPDB; IPv6 per blok /64; kunci `IpDikenal` tidak bisa dipalsukan lewat nama akun; limiter unggah gambar dan ekspor dipasang di semua route sejenis.
  - NIK di `PATCH /wali/anak/{id}` diperiksa setelah semua isian lain lolos, jadi pesannya tidak bisa dipakai menebak NIK terdaftar tanpa batas.
  - Melepas wali ikut menutup pendaftaran PPDB anak itu, yang memuat NIS. Alasan mengundurkan diri tidak lagi dikirim ke wali.
  - Tambah anak menjawab sama untuk tanggal lahir yang salah dan anak yang tautannya dikunci. Mengganti NIS tidak lagi mengirim NIS baru ke akun wali yang sudah dilepas.
  - Balapan: reset password dengan ganti password wali, absen pulang dengan koreksi absen masuk, dan mengaktifkan murid saat kapasitas kelas tinggal satu.
  - Log pembayaran, tagihan, dan keringanan ditulis di transaksi yang sama dengan perubahannya, dan perubahan catatan tagihan ikut tercatat. Penggantian email akun masuk log `akun` (`email_diubah`).
  - Pencarian murid di daftar keuangan dan rapor tidak lagi memakai NISN. Koreksi oleh pemegang izin ditulis "(guru)" di notifikasi, supaya nama profil tidak bisa meniru Kepala Sekolah.
  - `status` dan `tanggal_keluar` yang dikirim kosong di `PUT /murid/{id}` diabaikan. Koreksi absen, ubah status murid, foto rapor, dan terbit pengumuman membaca ulang barisnya setelah terkunci.
  - Token dan kunci limiter yang kedaluwarsa dibersihkan tiap hari; `/docs/api` tidak membuat sesi; slug dan daftar pengaturan dibatasi. Unggahan di atas 10 MB hanya diterima Caddy di tiga route foto banyak dan dengan header `Authorization: Bearer`.
  - Kepala Sekolah wajib memasukkan password saat mengganti email akunnya sendiri (`PUT /guru/{id}`, disetujui Key 2026-12-24). Form di FE belum punya isiannya.
  - Token reset password dienkripsi di antrean. Import menghitung semua isi `.xlsx` apa pun ekstensinya dan menolak sel di atas 2.000 karakter.
- Belum: deploy (`php artisan migrate --force`, tiga migration baru) dan cek di VPS.

### Caddyfile sendiri untuk image Docker (branch `be/docker-caddyfile`)

- `docker/Caddyfile` baru, disalin ke `/etc/frankenphp/Caddyfile` di `Dockerfile`. `.dockerignore` mengecualikan `storage/framework/testing`. Dua item ini dari catatan audit keamanan 30 November.
- `docs/docker.md`: daftar file dan bagian yang sudah diuji.
- Test: `php artisan test --parallel` 1328 lolos (SQLite), Pint, PHPStan, `composer check:slop`. Kode aplikasi tidak berubah.
- Uji container di laptop (Docker 29.10): build `tkta8-be` dan `tkta8-fe` dari `main` terbaru, `migrate --force` menjalankan empat migration baru di volume lama, `health` 200, query string dan POST login sampai ke Laravel, `robots.txt` dan file di `/storage` tersaji, `x.php` di storage publik dan `public/lain.php` dijawab 404 tanpa dijalankan, `/storage/` 404, `/index.php/api/v1/health` 200, `app` healthy, FE `/` dan `/login` 200, `queue` dan `scheduler` jalan.

### Import murid menerima Excel rekapan guru (branch `be/import-excel-guru`, belum commit)

- `app/Support/KolomImportMurid.php`: `WAJIB` jadi lima kolom, konstanta `BAWAAN`, `ALIAS_JUDUL`, `JUDUL_PEKERJAAN`, `JUDUL_DIABAIKAN`, `ALIAS_PEKERJAAN`, `BULAN`; method `kolomDariJudul()`, `judulDikenal()`, `kodePekerjaan()`; petunjuk kolom diperbarui.
- `app/Services/ImportMuridService.php`: `baca()` dipecah menjadi `cariJudul()`, `petaKolom()`, `isiBaris()`, `hanyaJudul()`, `rapikan()`; nomor baris sebenarnya; `denganBawaan()`; tanggal `j F Y`; pekerjaan teks bebas; `pratinjau()` dan `simpan()` menerima nilai bawaan; pesan agama dan tanggal masuk kosong; pesan kolom wajib dan file kosong disesuaikan.
- `app/Http/Requests/Murid/ImportMuridRequest.php`: field `agama` dan `tanggal_masuk`, `bawaan()`. `ImportMuridController`: meneruskan nilai bawaan, dokumentasi endpoint.
- `app/Exports/PetunjukImportMuridSheet.php`: kolom Wajib memuat "Ya, kecuali ada bawaan".
- `tests/Feature/Murid/ImportMuridTest.php`: tujuh test baru (Excel guru dengan blok ganda dan judul dua baris, simpan dari Excel guru, default dan nilai baris menang, parameter ditolak, pekerjaan alias dan batas 100 karakter, template lama dengan `*`, alur NIS sampai wali melengkapi data) dan lima test lama disesuaikan (tanggal `Mei 2021` sebagai contoh tanggal tidak valid, pesan kolom wajib dan file kosong, judul `agama` tanpa `*`, contoh pilihan di luar daftar memakai status ayah).
- `PROMPT_BE_TK.md`, `PROMPT_FE_TK.md` (Bagian A identik lagi), `docs/kontrak-api-fitur-baru.md` bagian 4, `storage/api-docs/api.json` (diekspor dengan database SQLite sementara karena MariaDB lokal tidak menyala).
- Test: `php artisan test --parallel` 1328 lolos (SQLite), Pint, PHPStan, `composer check:slop`. MariaDB tidak diuji karena tidak ada migration, query, atau seeder yang berubah. Uji curl: lihat laporan fase.

### Sesi berakhir setelah 1 hari tidak dipakai (`main`, belum commit)

Laporan pemilik repo: perangkat yang ditinggal tanpa logout tetap masuk seminggu kemudian, karena token hanya kedaluwarsa 30 hari sejak dibuat. Pemilik repo memilih batas 1 hari tidak dipakai untuk semua role.

- `config/sanctum.php`: kunci `batas_tidak_dipakai` (menit, 1 hari).
- `app/Providers/AppServiceProvider.php`: `Sanctum::authenticateAccessTokensUsing()` menolak token yang `last_used_at` (atau `created_at`) lebih lama dari batas itu. Guard Sanctum memperbarui `last_used_at` di setiap request yang sah, jadi pemakaian rutin memperpanjang sesi; batas 30 hari sejak login tetap.
- `tests/Feature/Auth/SesiDanProfilTest.php`: token tetap sah kalau dipakai tiap 23 jam walau sudah lewat 1 hari sejak login, ditolak setelah 25 jam tidak dipakai.
- `PROMPT_BE_TK.md`: aturan token.
- Test: 1306 lolos (paralel, SQLite), Pint, PHPStan, check:slop. Uji curl ke `artisan serve` (database dev, token uji dicabut): token terakhir dipakai 2 hari lalu 401, token baru 200.

### Formulir data murid sesuai formulir resmi sekolah (branch `be/formulir-murid`)

Data murid mengikuti formulir pendaftaran resmi TK Tarbiyatul Athfal 8 (A2.16) di PPDB online, tambah dan ubah murid, import, detail murid, detail pendaftaran, dan dashboard wali. Kontrak lengkap di `docs/kontrak-api-fitur-baru.md` bagian 8.

- Migration `tambah_data_formulir_ke_murid_table` (kolom data anak, `kontak_utama`, `data_lengkap`, centang berkas; NIK unik, NIK murid terhapus dikosongkan, berhenti kalau ada NIK dobel), `tambah_data_formulir_ke_pendaftaran_table` (kolom yang sama, `anak_ke`, `status_sebelum_mundur`, `hubungan` nullable), `create_orang_tua_table`, dan `pindahkan_orang_tua_pendaftaran` (kolom orang tua dan `no_hp` lama pendaftaran ke `orang_tua`, termasuk salinan untuk murid PPDB yang menunggu NIS, lalu kolom lama dihapus).
- Enum baru `Agama`, `Kewarganegaraan`, `StatusYatimPiatu`, `GolonganDarah`, `Imunisasi`, `StatusOrangTua`, `HubunganWali`, `PendidikanTerakhir`, `Pekerjaan`, `Penghasilan`; `StatusPendaftaran` ditambah `mengundurkan_diri`.
- Model `OrangTua` (+ factory); `Murid` dan `Pendaftaran` mendapat relasi `orangTua`, `kkDiterimaOleh`, `aktaDiterimaOleh`; `Murid::perbaruiKelengkapan()`.
- `Support/FormulirMurid` (kolom, aturan format, nama field), `Support/KelengkapanFormulir` (field wajib dan aturan kontak utama), `Support/IsianKosong` (isian wali tanpa menimpa yang terisi), `Support/KolomImportMurid` (kolom template, pilihan, kolom teks).
- `OrangTuaService`, `BerkasFisikService`; `MuridService` (simpan orang tua dan kelengkapan, `hapusData()`, `lengkapi()`), `PendaftaranService` (simpan orang tua, salin ke murid saat terima, `mengundurkanDiri()`, `batalkanMundur()`, kuota dan NIK tidak menghitung yang mundur), `NisMuridService::buatAkun()` dan `WaliMuridService::buatAkunOtomatis()` (nama, hubungan, nomor HP kontak utama), `ImportMuridService` (kolom formulir, label pilihan, NIK dobel, kontak utama), `DashboardService` (`murid_data_belum_lengkap`).
- Request: `SimpanMuridRequest` (formulir opsional, NIK unik, kontak utama; docblock NIS dibetulkan), `BuatPendaftaranRequest` (formulir wajib lengkap, `pernyataan`, `hubungan` hanya untuk wali login), `LengkapiDataAnakRequest`, `BerkasFisikRequest`, `MundurPendaftaranRequest`, filter `data_lengkap` di `DaftarMuridRequest`; trait `MemeriksaFormulirMurid`.
- Resource: `MuridResource` tanpa `nik`, dengan `data_lengkap`; `MuridDetailResource` (formulir, `orang_tua`, `data_kurang`, `berkas`, `nik` hanya untuk SA, izin data murid, dan wali anak itu); `PendaftaranResource` tanpa `nik` dan kolom orang tua lama; `PendaftaranDetailResource` (formulir, `orang_tua`, `berkas`, `status_sebelum_mundur`); `AnakWaliResource` (`data_lengkap`); baru `OrangTuaResource`, `BerkasFisikResource`.
- Endpoint baru: `PATCH /murid/{id}/berkas`, `PATCH /pendaftaran/{id}/berkas`, `POST /pendaftaran/{id}/mengundurkan-diri`, `POST /pendaftaran/{id}/batalkan-mundur`, `PATCH /wali/anak/{id}`. Notifikasi verifikasi PPDB sekarang "Data pendaftaran ... sudah dicek sekolah".
- Template import: judul kolom wajib ber-`*`, kolom formulir, dropdown data validation ke daftar pilihan di sheet Petunjuk, kolom NIK dan nomor HP berformat teks.
- Factory dan seeder: `MuridFactory::lengkap()`, `PendaftaranFactory` dengan ayah dan ibu, `OrangTuaFactory`, alamat formulir Semarang; `DemoSeeder` mengisi empat dari lima murid dengan formulir lengkap dan PPDB dengan formulir lengkap. Semua data palsu.
- Test baru dan yang diubah: `Murid/FormulirMuridTest`, `Wali/LengkapiDataAnakTest`, tambahan di `Ppdb/PendaftaranTest` dan `Murid/ImportMuridTest`, `EnumKontrakTest`, `DashboardTest`, `DokumentasiApiTest`.

Pengecekan: `php artisan test --compact` 1305 lolos di SQLite dan di MariaDB `TK_TA8_uji`; Pint, PHPStan, `composer check:slop` bersih; `api.json` diekspor ulang. Database dev `TK_TA8` dicek tanpa NIK dobel sebelum migration (65 murid, 3 tanpa NIK), di-backup, lalu `migrate` (4 migration DONE; 6 pendaftaran lama mendapat `kontak_utama` dan 12 baris `orang_tua`). Database uji: `migrate:fresh --seed` + `DemoSeeder`, `migrate:rollback --step=4` (berhenti di penjaga `hubungan` kosong sampai `hubungan` diisi, lalu kolom orang tua lama terisi lagi dari `orang_tua`), data PPDB lama disisipkan (pendaftar tanpa login yang diterima, murid menunggu NIS) beserta dua murid ber-NIK sama: `migrate` berhenti dengan nama kedua murid, setelah NIK diperbaiki keempat migration jalan, orang tua tersalin ke pendaftaran dan murid, dan mengisi NIS membuat akun wali bernama ayah dengan nomor HP formulir. Uji curl ke `php artisan serve` dengan database uji (token Sanctum uji, sudah dicabut): PPDB tanpa pernyataan (422), PPDB lengkap dengan ayah yatim cukup nama (201), centang KK, daftar tanpa `nik`, verifikasi dan terima (murid `data_lengkap` true, centang ikut), `PUT /murid` multipart dengan `imunisasi=` dan `ibu[alamat_sama_dengan_anak]=1`, template import (25 dropdown), wali melengkapi data, mundur setelah diterima (murid dihapus) lalu batalkan (422), `tertunda.murid_data_belum_lengkap`, `filter[data_lengkap]=false`, `filter[status]=mengundurkan_diri`.

### Pesan NIS dobel menyebut nama murid (branch `be/pesan-nis-dobel`)

Uji tampilan NIS: di tabel web, "NIS 0012 dobel dengan baris 2" merujuk nomor yang tidak tampil di tabel. `NisMuridService` sekarang menyebut nama murid lain ("dobel dengan Salma Azzahra"), dan untuk file Excel juga nomor barisnya ("dobel dengan Salma Azzahra (baris 3)"). `docs/kontrak-api-fitur-baru.md` disesuaikan (juga di FE). Pengecekan: `php artisan test` (SQLite, 1249 lolos, termasuk test baru untuk pesan dobel di file), Pint, PHPStan, `composer check:slop` bersih.

### NIS murid diisi Kepala Sekolah (branch `be/nis-manual`)

Pasangan FE `fe/nis-manual`. Bagian A diperbarui (A2.1, A2.2, A2.3, A2.14, A3, A4 `murid.nis`, flowchart A6 autentikasi, PPDB, import, dan NIS murid baru, A7 murid, NIS, PPDB, dashboard, notifikasi) dan disalin ke PROMPT FE. B2, B6.8, B6.11, B6.17, B6.19 (baru), dan B7 diperbarui. Kontrak rinci di `docs/kontrak-api-fitur-baru.md` bagian 5 (juga disalin ke FE).

File baru:
- `database/migrations/2026_11_16_100000_nis_murid_diisi_kepala_sekolah.php`: `murid.nis` nullable `string(20)`. `down()` berhenti kalau ada murid tanpa NIS atau NIS lebih dari 10 karakter.
- `app/Services/NisMuridService.php`: `periksa()` (satu aturan untuk input satuan, tabel web, dan Excel), `isi()` (simpan NIS, buat akun wali otomatis atau ganti username), `pratinjau()`, `simpan()`, `baca()` file Excel, `menungguNis()`.
- `app/Http/Controllers/Api/V1/Murid/NisMuridController.php`, `app/Http/Requests/Murid/{IsiNisMuridRequest,BatchNisMuridRequest,ImportNisMuridRequest}.php`, `app/Exports/TemplateNisMuridExport.php`.
- `app/Notifications/UsernameWaliDiubahNotification.php` dan jenis `username_diubah` di `JenisNotifikasi`.
- `tests/Feature/Murid/NisMuridTest.php` (20 test).

File yang diubah:
- `MuridService`: generator NIS `TA{tahun}{urut}` dihapus; `buat()` membuat murid tanpa NIS dan tanpa akun wali (menggantikan `buatDenganFotoTersimpan()`); `hapus()` juga mengosongkan `nis` dan username akun otomatis yang belum dipakai.
- `PendaftaranService::terima()`: tidak membuat akun wali untuk pendaftar tanpa login; akun dibuat saat NIS diisi.
- `ImportMuridService` dan `ImportMuridController`: tanpa akun wali, tanpa hashing per kelompok, `akun_wali_dibuat` dihapus dari respons dan log; petunjuk kolom `tanggal_lahir` dan `tanggal_masuk` disesuaikan.
- `MuridController`: `POST /murid` tanpa NIS (pesan baru), filter `filter[menunggu_nis]` (juga di `DaftarMuridRequest`), dokumentasi kartu akun.
- `KartuAkunService`: tolak murid tanpa NIS, nama file aman untuk garis miring.
- `DashboardService`: `tertunda.murid_menunggu_nis`.
- `routes/api.php`: enam route NIS di grup `role:super_admin`.
- `nis` nullable di Resource (`MuridResource`, `AnakWaliResource`, `KelasDetailResource`, `TagihanResource`, `KeringananResource`, `RaporResource`, `PendaftaranResource`) dan PHPDoc absensi murid, tunggakan, dan rekap absensi murid.
- PDF: kwitansi tanpa keterangan NIS, rapor dan rekap absensi murid menulis `-`; nama file rapor memakai nama murid kalau NIS kosong.
- `NomorUrut`: contoh di komentar tidak lagi menyebut NIS.
- Test yang disesuaikan: `AkunWaliOtomatisTest` (akun dibuat saat NIS diisi), `ManajemenMuridTest`, `ImportMuridTest` (test batas waktu hashing dipindah ke `NisMuridTest`), `PendaftaranTest`, `KartuAkunTest`, `DashboardTest`, `EnumKontrakTest`.
- `storage/api-docs/api.json` diekspor ulang.

Data lama: NIS murid lama tidak diubah dan akun wali lama tetap. Migration sudah dijalankan di database dev `TK_TA8` (hanya mengubah kolom).

Pengecekan: `php artisan test` di SQLite dan di MariaDB `TK_TA8_uji` (1248 lolos), Pint, PHPStan, `composer check:slop` bersih, `migrate:rollback --step=1` lalu `migrate` di database uji, dan penjaga `down()` dicoba dengan satu murid tanpa NIS (berhenti dengan pesan). Uji curl ke `php artisan serve` dengan database uji (`migrate:fresh --seed` + `DemoSeeder` + tiga murid tanpa NIS, token Sanctum Kepala Sekolah dari tinker, sudah dicabut): daftar `filter[menunggu_nis]` dan `tertunda.murid_menunggu_nis` (3, lalu 0), template .xlsx (kolom `nis` berformat `@`), pratinjau file dengan NIS dobel (kedua baris ditandai), simpan file dengan satu NIS kosong (2 diisi, 2 akun, 1 gagal), kartu akun `001/TA8` → `kartu-akun-001-TA8.pdf`, pratinjau dan simpan tabel, login wali dengan NIS `0012`, ubah NIS ke `0020` (login `0012` ditolak, `0020` diterima, job notifikasi `username_diubah` masuk antrean), NIS yang sudah dipakai → 422 di `errors.nis`.

### Nama peserta di log absensi dan teks onboarding (branch `be/temuan-kecil-uji`)

Pasangan FE `fe/temuan-kecil-uji`. Bagian A diperbarui (A6) dan tetap identik dengan PROMPT FE.

- A6 flowchart onboarding: "nama, no HP, alamat, pekerjaan wajib; NIK opsional", sesuai aturan `profil_lengkap` di A7 yang sudah dijalankan `WaliMuridService`. Keputusan pemilik repo; kode tidak berubah.
- Keterangan log aktivitas absensi menyebut nama peserta: koreksi dan pencatatan absen (`AbsensiService::catatKoreksi`), beri dan cabut akses susulan (`AbsenSusulanService`). Sebelumnya hanya tanggal, sehingga Kepala Sekolah tidak tahu absensi siapa yang diubah.
- Test: keterangan log Catat Absen Pulang dan beri akses susulan diperiksa beserta namanya.

Pengecekan: `php artisan test` (SQLite, 1228 lolos), Pint, PHPStan, `composer check:slop` bersih. Log beri dan cabut akses susulan Linda dicek di halaman Log Aktivitas FE.

### Teks izin Keuangan (branch `be/perbaikan-uji-browser`)

Pasangan FE `fe/perbaikan-uji-browser`. Bagian A tidak berubah. Uji browser 14 November menemukan keterangan modul Keuangan di dialog Atur Izin masih menyebut "catat dan verifikasi pembayaran", padahal sejak pembayaran tunai (A2.5) tidak ada verifikasi.

- `ModulIzin::deskripsi()` untuk Keuangan: "Kelola: keringanan, tagihan sekali bayar, ubah tagihan, catat pembayaran tunai."

Pengecekan: `php artisan test` (SQLite, 1228 lolos), Pint, PHPStan, `composer check:slop` bersih. Teks baru tampil di dialog Atur Izin lewat FE.

### Jam absensi per rentang tanggal (branch `be/jam-tanggal`)

Disetujui pemilik repo. Bagian A (A2.12, A3, A4, A7) dan B6.2, B6.14 diperbarui; Bagian A tetap identik dengan PROMPT FE. Keputusan di "Jam absensi per rentang tanggal".

Baru: `database/migrations/2026_11_15_100001_isi_jam_tanggal_absensi.php`, `tests/Feature/Absensi/JamTanggalTest.php` (15 test).

Diubah: `AturanAbsensi` (`absensi.jam_tanggal` di `BAWAAN`, `rentangPada()`, prioritas di `jamMasuk()` dan `jamPulang()`), `PengaturanService` (aturan `absensi.jam_tanggal.*`, `rapikan()`, `pastikanJamAbsensiUrut()` dipecah ke `pesanJamKhusus()` dan `pesanJamTanggal()`); test `PengaturanTest` (11 kunci grup absensi, 36 kunci), `SeederTest` (35 kunci).

Pengecekan: `php artisan test --compact` 1226 lolos di SQLite dan di MariaDB 10.11.14 (database terpisah); Pint, PHPStan, `check:slop` bersih; `php artisan migrate` di database dev MariaDB. Empat test jam per tanggal gagal saat `jamMasuk()` dan `jamPulang()` sementara mengabaikan `rentangPada()`. Lewat FE (`fe/jam-tanggal`), lihat dokumentasi FE.

### Jam absensi per hari dan jam masuk/pulang di ekspor rekap (branch `be/jam-absensi`)

Diminta pemilik repo. Bagian A (A2.12, A3, A4, A6, A7) dan B6.2, B6.14 diperbarui; Bagian A tetap identik dengan PROMPT FE. Keputusan di "Jam absensi per hari dan jam di ekspor rekap".

Baru:

- `database/migrations/2026_11_15_100000_isi_jam_khusus_absensi.php`.
- `app/Exports/RekapAbsensiSheet.php` (isi `RekapAbsensiExport` lama, sheet pertama), `app/Exports/HarianAbsensiSheet.php`.
- Test: `tests/Feature/Absensi/JamKhususTest.php` (13 test), `tests/Feature/Absensi/EksporHarianTest.php` (5 test).

Diubah:

- `AturanAbsensi` (`absensi.jam_khusus` di `BAWAAN`, `jamMasuk()`, `jamPulang()`, jam bawaan privat, method jam menerima tanggal), `AbsensiService` (jam tutup per tanggal di `tandaiTidakHadirPadaHari()`, pesan jam memakai jam hari itu), `AbsensiController` (`hariIni()` jam hari ini, `export()` dengan baris harian), `PengaturanService` (aturan `absensi.jam_khusus.*`, `rapikan()`, `pastikanJamAbsensiUrut()` dan `pesanUrutanJam()`), `RekapAbsensiService` (`harianPerPeserta()`, `hariAbsensi()`, `barisHarian()`, `selJam()`, `keterangan()`, `dalamRentang()`; `isiPdf()` memuat `harian`), `RekapAbsensiExport` (dua sheet), `resources/views/pdf/rekap-absensi.blade.php` (bagian harian per peserta), komentar `pdf/bagian/kop.blade.php`.
- Test: `PengaturanTest` (validasi jam khusus, 10 kunci grup absensi), `SeederTest` (34 kunci).
- `storage/api-docs/api.json`: deskripsi `GET /absensi/hari-ini` dan `GET /absensi/rekap/export`; bentuk respons tidak berubah.

Pengecekan: `php artisan test --compact` 1211 lolos di SQLite dan di MariaDB 10.11.14 (database terpisah `tk_ta8_uji`, container cloud dengan PHP 8.5.9 yang dibangun dari sumber); Pint, PHPStan, `check:slop` bersih. Test jam khusus diperiksa gagal (8 dari 13) saat `jamMasuk()` dan `jamPulang()` sementara dibuat selalu mengembalikan jam bawaan. Database dev MariaDB: `migrate:fresh --seed` dan `DemoSeeder`. Lewat FE (`next start`, Chromium 390 px, masuk sebagai Kepala Sekolah): jam khusus Jumat disimpan dan dibaca ulang, urutan jam salah ditolak di form, halaman Absensi hari Jumat 13 November menampilkan jam khusus, unduhan Excel (sheet Rekap Absensi dan Harian) dan PDF (25 halaman) untuk Agustus–Oktober. Belum diuji: HP sungguhan, Excel dan PDF dibuka di aplikasi kantor (isi dibaca dengan PhpSpreadsheet dan `pdftotext`).
### Audit dan perbaikan AI-slop (branch `be/anti-slop`)

Pasangan FE `fe/anti-slop`. Bagian A tidak berubah. Temuan di "Audit AI-slop".

Diubah: `PengaturanService::namaAtribut()` dan `pesanFormat()`, `Pendaftaran` (relasi `pemroses()` dihapus), `database/seeders/Demo/KomunikasiDemoSeeder.php`, migration `2026_09_26_072119_create_personal_access_tokens_table.php` (komentar saja), `scripts/check-slop.sh`; test `PengaturanTest` (pesan validasi item daftar, pesan format jam dan tanggal).

Pengecekan: `php artisan test --compact` lolos di SQLite dan di MariaDB 10.11.14 (database terpisah); Pint, PHPStan, `check:slop` bersih; `migrate:fresh --seed` dan `DemoSeeder` di MariaDB. Test baru gagal dengan kode `namaAtribut()` lama.

### Keputusan pemilik repo atas pertanyaan R3–R6 (branch `be/keputusan-revisi`)

Bagian A (A2.5, A2.12, A2.13, A2.15, A3, A4, A6, A7) dan B4, B6.3, B6.18 diperbarui; Bagian A tetap identik dengan PROMPT FE. Keputusan di "Keputusan pemilik repo atas pertanyaan R3–R6".

Baru:

- `app/Notifications/PembayaranDibatalkanNotification.php`.
- `database/migrations/2026_11_14_100000_hapus_rekening_dari_pengaturan.php`, `2026_11_14_110000_tambah_hari_sekolah_ke_kelas_table.php`, `2026_11_14_110001_create_libur_kelas_table.php`.
- `app/Models/LiburKelas.php`, `app/Services/HariSekolahKelasService.php`, `app/Http/Controllers/Api/V1/AbsensiMurid/HariSekolahKelasController.php`, `app/Http/Requests/AbsensiMurid/UbahHariSekolahRequest.php`, `TambahLiburKelasRequest.php`.
- Test: `tests/Feature/AbsensiMurid/HariSekolahKelasTest.php` (18 test), `tests/Feature/Database/HapusRekeningPengaturanTest.php`.

Diubah: `JenisNotifikasi` (`pembayaran_dibatalkan`), `PembayaranService::batalkan()`, `PembayaranController`, `PengaturanService` (`KUNCI_TIDAK_DIPAKAI` dihapus), `TagihanSheet`, `PembayaranSheet`, `Kelas` (`hari_sekolah`, `hariSekolah()`, `liburPada()`, `libur()`), `KelasService::buat()`, `KelasFactory`, `AbsensiMuridService`, `AbsensiMuridController`, `IzinKurangException::khususWaliKelas()`, `routes/api.php`, `storage/api-docs/api.json`; test `PembayaranTest`, `LaporanKeuanganTest` (file .xlsx dibaca ulang), `AksesTagihanTest`, `AbsensiMuridTest`, `EnumKontrakTest`.

Pengecekan: `php artisan test --compact` 1184 lolos di SQLite dan di MariaDB 13.0.2 (database `TK_TA8_uji`); Pint, PHPStan, `check:slop` bersih. Database uji: `migrate:fresh --seed`, `DemoSeeder`, lalu baris `keuangan.rekening` ditambahkan dan `absensi.hari_kerja` diubah ke Senin–Jumat, `migrate:rollback --step=3` dan `migrate`: rekening terhapus, keempat kelas mendapat `hari_sekolah` `[1,2,3,4,5]`, kolom `longtext NOT NULL` dengan default `[1,2,3,4,5,6]`. Endpoint diuji lewat HTTP kernel (`php artisan tinker` dengan skrip, tanpa `php artisan serve`) ke database uji dengan token Sanctum sungguhan; hasilnya di laporan `laporan-keputusan.md` repo FE. Token uji dihapus lagi.

### Revisi sekolah R7: Docker (branch `be/docker`)

Diminta sekolah (revisi 2). Bagian A tidak berubah.

Baru: `Dockerfile`, `.dockerignore`, `docker/php.ini`, `docker/entrypoint.sh`, `deploy/compose.yaml`, `deploy/.env.example`, `docs/docker.md`. Pasangan FE: `Dockerfile` dan `.dockerignore` di `fe/docker`.

Pengecekan: `php artisan test --compact`, Pint, PHPStan, `check:slop` (kode aplikasi tidak berubah). Di laptop: build kedua image, `docker compose up`, migration dan seeder di container, health dan halaman publik FE 200, login Kepala Sekolah lewat BFF FE, unggah gambar sampai volume dan tersaji di `/storage`, notifikasi diproses `queue`, `scheduler` menjalankan `absensi:tandai-tidak-hadir`, data tetap ada setelah `down` dan `up`, dump dan impor lewat container, salin storage dengan `docker compose cp`. Nginx host, TLS, dan pindah data production belum diuji.

### Revisi sekolah R6: ekspor rapor satu kelas (branch `be/ekspor-rapor-kelas`)

Diminta sekolah (revisi 9). Bagian A (A2.8, A3, A7) dan B4, B6.9 diperbarui; Bagian A tetap identik dengan PROMPT FE.

Baru: `resources/views/pdf/rapor-kelas.blade.php`, `pdf/bagian/gaya-rapor.blade.php`, `pdf/bagian/isi-rapor.blade.php`, `app/Http/Requests/Rapor/RaporKelasPdfRequest.php`, `tests/Feature/Rapor/RaporKelasPdfTest.php` (6 test).

Diubah: `RaporPdfService` (`isi()`, `buatKelas()`, `isiKelas()`, `namaFileKelas()`), `RaporController::pdfKelas()`, `resources/views/pdf/rapor.blade.php` (memakai partial), `Kelas::untukPengampu()` (dipindah dari `AbsensiMuridService`), `AbsensiMuridController`, `routes/api.php`, `storage/api-docs/api.json`.

Pengecekan: `php artisan test --compact` 1163 lolos di SQLite; `tests/Feature/Rapor` dan `tests/Feature/AbsensiMurid` (58 test) lolos di MariaDB 13.0.2 (tanpa migration baru); Pint, PHPStan, `check:slop` bersih. Uji curl dengan database uji berisi `DemoSeeder`: PDF TK B1 semester 1 sebagai wali kelas (200, 4 halaman, 4 rapor urut nama, dicek dengan `pdfinfo` dan `pdftotext`), semester 2 (422), wali kelas lain (404). Lewat proxy FE: PDF yang sama.

### Revisi sekolah R5: absensi murid per kelas (branch `be/absensi-murid`)

Diminta sekolah (revisi 10). Bagian A (A1, A2.15 baru, A3, A4, A5, A6, A7) dan B2, B4, B6.18 baru diperbarui; Bagian A tetap identik dengan PROMPT FE.

Baru:

- `database/migrations/2026_11_13_120000_create_absensi_murid_table.php`, `app/Enums/StatusAbsensiMurid.php`, `app/Models/AbsensiMurid.php`, `database/factories/AbsensiMuridFactory.php`.
- `app/Services/AbsensiMuridService.php`, `app/Http/Controllers/Api/V1/AbsensiMurid/AbsensiMuridController.php`, `app/Http/Requests/AbsensiMurid/` (`HarianAbsensiMuridRequest`, `SimpanAbsensiMuridRequest`, `RekapAbsensiMuridRequest`).
- `app/Exports/RekapAbsensiMuridExport.php`, `resources/views/pdf/rekap-absensi-murid.blade.php`.
- Test: `tests/Feature/AbsensiMurid/AbsensiMuridTest.php` (14 test).

Diubah: `routes/api.php`, `tests/Unit/EnumKontrakTest.php`, `storage/api-docs/api.json`.

Pengecekan: `php artisan test --compact` 1157 lolos di SQLite dan di MariaDB 13.0.2 (database `TK_TA8_uji`); Pint, PHPStan, `check:slop` bersih. Database uji: `migrate:fresh --seed`, `DemoSeeder`, rollback satu langkah lalu migrate. Uji curl ke `php artisan serve` dengan database uji (Jumat 13 November): daftar harian TK A1 (15 murid, `bisa_dicatat` true), simpan semua murid sebagai wali kelas (200), wali kelas lain (404), tanggal besok (422), rekap November, ekspor .xlsx dan PDF (isi PDF dicek dengan `pdftotext`). Lewat proxy FE (`next start`): simpan absensi 12 November sebagai wali kelas dan kedua ekspor.

### Revisi sekolah R4: ekspor rekap absensi, lampiran koreksi, akses absen susulan (branch `be/absensi-ekspor-susulan`)

Diminta sekolah (revisi 7 dan 8): ekspor rekap yang terbuka benar di Excel dan PDF, lampiran foto atau dokumen pada koreksi, dan akses absen susulan. Bagian A (A2.12, A3, A4, A6, A7) dan B2, B1, B4, B5, B6.14, B7 diperbarui; Bagian A tetap identik dengan PROMPT FE.

Baru:

- `database/migrations/2026_11_13_110000_tambah_lampiran_dan_susulan_ke_absensi_table.php` (`lampiran_path`, `susulan`), `2026_11_13_110001_create_akses_absen_susulan_table.php`.
- `app/Models/AksesAbsenSusulan.php`, `database/factories/AksesAbsenSusulanFactory.php`, `app/Services/AbsenSusulanService.php`, `app/Http/Controllers/Api/V1/Absensi/AbsenSusulanController.php`, `app/Http/Requests/Absensi/BeriAksesSusulanRequest.php`, `AbsenSusulanRequest.php`, `EksporRekapAbsensiRequest.php`, `app/Http/Resources/AksesAbsenSusulanResource.php`, `app/Notifications/AbsensiSusulanDiberikanNotification.php`.
- `app/Exports/RekapAbsensiExport.php`, `resources/views/pdf/rekap-absensi.blade.php`.
- Test: `tests/Feature/Absensi/AbsenSusulanTest.php`, `LampiranKoreksiTest.php`.

Dihapus:

- `RekapAbsensiService::csv()`.

Diubah:

- `AbsensiService`: lampiran di `koreksi()` dan `koreksiBaru()` (`denganLampiran()`), `hapusFotoLama()` menghapus lampiran, `pastikanTanggalAbsensi()` public, `absensiTanggal()` dan `pastikanTanggalAbsensi()` menerima `CarbonInterface`.
- `RekapAbsensiService`: `pdf()`, `isiPdf()`, `labelRentang()`, `namaFile()`; `harian()` memuat `akses_susulan`.
- `AbsensiController`: ekspor .xlsx/PDF, lampiran, `susulan` di `hariIni`, `akses_susulan` dan `bisa_beri_susulan` di `harian`.
- `Absensi` (`lampiran_path`, `susulan`, `namaAbsen()` menyebut susulan), `AbsensiResource` (`susulan`, `lampiran`), `KoreksiAbsensiRequest`, `KoreksiAbsensiBaruRequest`, `JenisNotifikasi`, `HapusFotoAbsensiLamaCommand`, `routes/api.php`.
- Test: `KoreksiDanRekapTest`, `IzinSakitTest` (ekspor .xlsx dan PDF), `AbsenTest`, `SchedulerAbsensiTest`, `DokumentasiApiTest`, `EnumKontrakTest`.
- `storage/api-docs/api.json` diekspor ulang dari database uji yang sudah dimigrasi. Ikut berubah: `alasan_pembatalan` dan `dibatalkan_at` di `PembayaranResource`/`RiwayatPembayaranResource` sekarang nullable (ekspor R3 dibuat sebelum kolomnya ada di database dev, jadi tipenya kurang tepat).

Pengecekan: `php artisan test --compact` 1141 lolos di SQLite dan di MariaDB 13.0.2 (database `TK_TA8_uji`); Pint, PHPStan, `check:slop` bersih. Di database uji: `migrate:fresh --seed`, `DemoSeeder`, `migrate:rollback --step=2` lalu `migrate` jalan. Uji curl ke `php artisan serve` dengan database uji (Jumat 13 November 2026 pukul 06.27): ekspor .xlsx dan PDF (nama file, tipe), `format=csv` 422, isi PDF lewat `pdftotext -layout` dengan nama "Dra. Hj. Siti Nurhasanah Kusumawardhani Prameswari, S.Pd., M.Pd." (terbungkus di sel Nama, 1 halaman A4 landscape); beri akses (201), akses kedua yang sama (422), guru memberi akses (403), `susulan` di status hari ini, absen susulan multipart (201, `hadir`, `susulan` true, tanpa koordinat), pakai ulang (422), `akses_susulan` di harian, akses dua hari kerja lalu (422), cabut (200); `PATCH /absensi/{id}/koreksi` multipart dengan PDF (lampiran tersimpan, signed URL membalas `application/pdf`), `POST /absensi/koreksi` absen pulang dengan foto. Lewat proxy FE (`next start`): beri akses, absen pulang susulan, dan `PATCH` multipart yang mengganti lampiran PDF dengan foto (file lama terhapus). File dan token uji dihapus lagi.

### Revisi sekolah R3: pembayaran tunai dengan cicilan (branch `be/pembayaran-tunai-cicilan`)

Diminta sekolah: pembayaran hanya tunai, boleh dicicil, wali kelas ikut mencatat untuk kelasnya; wali murid tidak mengunggah bukti. Pembatalan pembayaran salah catat disetujui pemilik repo. Bagian A (A1, A2.4, A2.5, A2.13, A3, A4, A5, A6, A7) dan B4, B6.3, B6.13, B7, B8 diperbarui; Bagian A tetap identik dengan PROMPT FE.

Baru:

- `database/migrations/2026_11_13_100000_tambah_pembatalan_ke_pembayaran_table.php`: `alasan_pembatalan`, `dibatalkan_oleh`, `dibatalkan_at`.

Dihapus:

- `app/Notifications/PembayaranMasukNotification.php`, `app/Notifications/PembayaranDitolakNotification.php`.
- `PembayaranService::unggahBukti()`, `catatOlehPetugas()`, `terima()`, `tolak()`; `PengaturanService::rekeningSekolah()`; route `POST /pembayaran/{id}/terima` dan `/tolak`.

Diubah:

- `PembayaranService`: `catat()` (tunai, jumlah 1 sampai sisa, lunas saat sisa habis) dan `batalkan()`.
- `Tagihan`: `scopeDenganTerbayar()`, `terbayar()`, `sisa()`. `Pembayaran`: kolom pembatalan dan relasi `pembatal`. `StatusPembayaran`: `dibatalkan`.
- `TagihanService`: potongan dibatasi yang sudah dibayar, lunas saat total sama dengan terbayar, batalkan ditolak kalau sudah ada pembayaran.
- `TagihanPolicy::bayar` (petugas keuangan atau wali kelas murid itu), `PembayaranPolicy` (`view` menurut cakupan, `lihatBukti` untuk bukti lama).
- `BayarTagihanRequest`, `PembayaranController` (`bayar`, `batalkan`, relasi dengan `terbayar`), `TagihanController`, `routes/api.php` (`POST /tagihan/{id}/pembayaran` masuk grup `role:super_admin,guru`).
- `TagihanResource` (`terbayar`, `sisa`), `TagihanDetailResource` (tanpa `rekening`), `RiwayatPembayaranResource` (data pembatalan).
- `KwitansiService` dan `resources/views/pdf/kwitansi.blade.php`: rincian cicilan.
- `LaporanKeuanganService`, `LaporanController`, `TagihanSheet`, `PembayaranSheet`, `DashboardService`, `JatuhTempoTagihanService`.
- `NotifikasiTagihan` dan turunannya memakai sisa; `PembayaranDiterimaNotification` menyebut jumlah dan sisa.
- `PengaturanService`: `keuangan.rekening` tidak dikirim dan tidak divalidasi. `PengaturanSeeder`, `WebsiteDemoSeeder`, `KeuanganDemoSeeder`, `PembayaranFactory` (bawaan tunai diterima, state `transferLama`).
- Test: `PembayaranTest` ditulis ulang; `UbahTagihanTest`, `TagihanSekaliDanPembatalanTest`, `LaporanKeuanganTest`, `JatuhTempoTagihanTest`, `DashboardTest`, `AksesTagihanTest`, `PengaturanTest`, `CakupanIzinTest`, `EnforcementIzinTest`, `AksesSilangRoleTest`, `DokumentasiApiTest`, `SeederTest`, `RelasiModelTest`, `EnumKontrakTest`.
- `storage/api-docs/api.json` diekspor ulang.

Pengecekan: `php artisan test --compact` 1107 lolos di SQLite dan di MariaDB 13.0.2 (database `TK_TA8_uji`); Pint, PHPStan, `check:slop` bersih. Di database uji MariaDB: `migrate:fresh --seed` dan `DemoSeeder` jalan (203 tagihan lunas, 37 terlambat, 6 di antaranya sudah dicicil; 212 pembayaran tunai diterima), `migrate:rollback --step=1` lalu `migrate` jalan, dan migration berhenti dengan pesan saat satu pembayaran diubah menjadi `menunggu`. Uji curl ke `php artisan serve` dengan database uji: wali kelas mencicil (201), jumlah di atas sisa dan tanggal besok (422), pelunasan oleh Kepala Sekolah, kwitansi kedua cicilan (PDF), wali murid mencatat (403), guru lain (404), wali kelas membuka daftar pembayaran dan membatalkan (403), Kepala Sekolah membatalkan (tagihan kembali `terlambat` dengan sisa), batalkan ulang dan kwitansi pembayaran dibatalkan (422), potongan di atas sisa (422), endpoint `terima` lama (404), dashboard ketiga role, tunggakan dengan `sisa`, pengaturan keuangan tanpa rekening, dan ekspor Excel. Notifikasi dan log aktivitas hanya diperiksa lewat test (queue tidak dijalankan saat uji curl).

### Revisi sekolah R2: PPDB tanpa unggah berkas, rapor tertutup untuk wali murid (branch `be/revisi-kecil`)

Revisi 1, 4, dan 6 dari sekolah. Bagian A diubah di kedua PROMPT (A2.3, A2.8, A2.9, A2.14, A3, A4, A5, A6, A7) dan tetap identik. Keputusan di "Keputusan menunggu review".

Baru:

- `database/migrations/2026_11_12_110000_hapus_pendaftaran_dokumen_table.php`.

Dihapus:

- `app/Enums/JenisDokumen.php`, `app/Models/PendaftaranDokumen.php`, `database/factories/PendaftaranDokumenFactory.php`, `app/Notifications/RaporTerbitNotification.php`.
- `MediaService::salinPrivat()` (pemakainya hanya penyalinan pas foto PPDB).

Diubah:

- `PendaftaranService`, `BuatPendaftaranRequest`, `PendaftaranController`, `PendaftaranDetailResource`, `Pendaftaran`: pendaftaran tanpa berkas; `terima()` membuat murid tanpa foto.
- `PendaftaranBaruNotification`, `PendaftaranDiprosesNotification`: pesan menyebut berkas dibawa ke sekolah dan sudah dicek sekolah.
- `routes/api.php`: tiga route `GET /rapor*` pindah ke grup `role:super_admin,guru`.
- `Rapor::scopeVisibleTo`, `RaporPolicy`, `RaporResource`, `RaporService::terbitkan()`, `DashboardService::waliMurid()`, `JenisNotifikasi`.
- `PpdbDemoSeeder`: tanpa dokumen dan pas foto; teks `ppdb.info` menyebut berkas dibawa ke sekolah.
- Docblock `TagihanService` dan `TagihanController`: contoh "uang pendidikan".
- Test: `PendaftaranTest`, `AksesRaporTest`, `AlurRaporTest`, `DashboardTest`, `ScopeVisibilitasTest`, `AksesSilangRoleTest`, `AuditQueryTest`, `DokumentasiApiTest`, `RelasiModelTest`, `EnumKontrakTest`, `NotifikasiTest`.
- `storage/api-docs/api.json` diekspor ulang.

Pengecekan: `php artisan test --compact` 1105 lolos di SQLite dan di MariaDB 13.0.2; Pint, PHPStan, `check:slop` bersih. Di database uji MariaDB: `migrate:fresh --seed` dan `DemoSeeder` jalan, `migrate:rollback --step=1` mengembalikan tabel lalu `migrate` menghapusnya lagi. Uji curl: pendaftaran publik dan wali dengan JSON (201), detail tanpa `dokumen`, verifikasi, terima (murid tanpa foto), `GET /rapor`, `/rapor/{id}`, `/rapor/{id}/pdf` dengan token wali (403 `FORBIDDEN`) dan token Kepala Sekolah (200), dashboard wali tanpa `rapor_terbaru`.

### Revisi sekolah R1: NISN murid yang dihapus bisa dipakai lagi (branch `be/perbaikan-tambah-murid`)

Revisi 3 dari sekolah (murid baru tidak tersimpan). Alur tambah murid, akun wali otomatis, import, dan ubah status lolos uji di MariaDB lokal; yang ditemukan dan diperbaiki adalah NISN murid terhapus yang tetap terkunci. Keputusan di "Keputusan menunggu review".

Baru:

- `database/migrations/2026_11_12_100000_kosongkan_nisn_murid_terhapus.php`.
- Test di `ManajemenMuridTest` (NISN murid yang dihapus bisa dipakai saat murid dimasukkan ulang) dan `ImportMuridTest` (baris dengan NISN murid terhapus diterima). Keduanya gagal dengan kode lama.

Diubah:

- `app/Services/MuridService.php`: `hapus()` mengosongkan `nisn` sebelum soft delete. Validasi formulir dan pemeriksaan duplikat import tidak diubah karena keduanya membaca kolom yang sama.

Pengecekan: `php artisan test --compact` (SQLite) 1108 lolos; `tests/Feature/Murid` di MariaDB 13.0.2 83 lolos; Pint, PHPStan, `check:slop` bersih. Migration dicoba di database uji MariaDB: NISN baris terhapus menjadi kosong dan bisa dipakai murid baru. Kontrak API tidak berubah, `api.json` tidak diekspor ulang.

### Ejaan nama sekolah "Tarbiyatul" (branch `be/ejaan-nama-sekolah`)

Diminta pemilik repo: nama sekolah yang benar "TK Tarbiyatul Athfal 8", tanpa h setelah t. Semua teks yang tampil ke pengguna diganti. Nama repo lama (`BE_TK_Tarbiyathul_athfal_8`, `FE_TK_Tarbiyathul_athfal_8`) di PROMPT dan contoh `DB_DATABASE` di `.env.example` tidak diubah karena berupa pengenal. Bagian A tetap identik dengan PROMPT FE.

Diubah:

- `.env.example`: `APP_NAME` (juga nama pengirim email).
- `config/scramble.php`: judul dokumentasi API.
- `database/seeders/PengaturanSeeder.php`: `profil.nama_sekolah` dan judul hero landing. Database yang sudah di-seed tidak ikut berubah; nilainya diubah lewat pengaturan website.
- Seeder demo `KeuanganDemoSeeder` dan `WebsiteDemoSeeder`, serta test yang memeriksa nama sekolah.
- `composer.json` (description), README, PROMPT, dokumentasi.

### Pesan unggahan yang ditolak PHP (branch `ccr-321f1c6b-kacabx`, PR #19)

Diminta pemilik repo: pesan "Lampiran gagal diunggah." yang muncul untuk file di atas batas `php.ini` (bawaan 2 MB) dibuat lebih manusiawi. Keputusan di "Keputusan yang sudah diterapkan".

Baru:

- `tests/Feature/Media/UnggahanGagalTest.php`: lampiran di atas batas unggah server menyebut batasnya; unggahan terputus meminta memeriksa sambungan; gangguan server meminta mencoba lagi nanti; foto galeri yang gagal disebut dengan urutannya ("foto ke-2"); pesan validasi lain ikut menyebut urutan foto. Keempat test pertama gagal dengan kode lama (pesannya masih "Lampiran gagal diunggah.").

Diubah:

- `lang/id/validation.php`: pesan `uploaded` dengan `:sebab`, nama kolom `foto.*` dan `lainnya.*`.
- `app/Services/MediaService.php`: `sebabGagalUnggah()` dan `formatUkuran()`.
- `app/Providers/AppServiceProvider.php`: replacer `uploaded`.
- `PROMPT_BE_TK.md` B5, `dokumentasi.md` (status, keputusan, keputusan lampiran nomor 8, saran `php.ini`).

Hasil pengecekan di PHP 8.5.9: 1106 test lulus (5408 assertion, SQLite); Pint, PHPStan, dan `check:slop` tanpa temuan. Uji manual: server `php -S` dengan `upload_max_filesize=2M` dan `post_max_size=8M` membalas PDF 3 MB di `POST /pengumuman` dengan 422 "Maaf, lampiran gagal diunggah karena ukurannya lebih dari 2 MB. Pilih file yang lebih kecil.", PDF kecil tetap 201. Pesan yang sama tampil di bawah kolom Lampiran di form pengumuman FE (build produksi yang diarahkan ke server itu). Pengumuman uji dan filenya dihapus lagi lewat API. Test ke MariaDB tidak dijalankan karena tidak ada perubahan migration, query, atau seeder.

Temuan, belum diubah: `tests/Feature/Kelas/KelasTest.php` sesekali gagal dengan `UniqueConstraintViolationException`. `beforeEach` membuat kelas bernama tetap "TK A1" dan "TK B1", sedangkan `KelasFactory` memberi nama acak "TK A/B + 1–99" di tahun ajaran yang sama, jadi sesekali keduanya bentrok di unique (`tahun_ajaran_id`, `nama`). Terjadi sekali dari tiga putaran penuh di sesi ini; diulang 8 kali sendirian dan sekali lagi seluruh suite, semuanya lulus.

### PHP minimum 8.5 (branch `ccr-321f1c6b-kacabx`, PR #18)

Diminta pemilik repo: PHP 8.5 menjadi versi minimum, sama dengan laptop pengembangan. Sebelumnya `^8.4`, yang sudah menerima 8.5 tetapi tidak lagi diuji di 8.4 sejak Fase 4. Keputusan di "Keputusan yang sudah diterapkan".

Diubah:

- `composer.json`: `"php": "^8.5"`.
- `composer.lock`: `content-hash` dan `platform.php` lewat `composer update --lock`; versi paket tetap.
- `PROMPT_BE_TK.md` B1, `README.md`, `dokumentasi.md` (status, keputusan, Stack terpasang, Ekstensi PHP, Instalasi, Perubahan dari spesifikasi awal nomor 1). Bagian A tidak berubah, jadi tetap identik dengan `PROMPT_FE_TK.md`.

Hasil pengecekan di container cloud dengan PHP 8.5.9 (dipasang seperti di "Yang khusus container dan tidak berlaku di laptop"): 1101 test lulus (5396 assertion, SQLite); Pint, PHPStan, dan `check:slop` tanpa temuan; `composer validate` tanpa peringatan lock usang; `composer check-platform-reqs` lulus untuk PHP 8.5.9, dan `composer why-not php 8.4.19` menunjuk syarat proyek. Test ke MariaDB dan ekspor `api.json` tidak dijalankan karena tidak ada perubahan migration, query, seeder, atau API.

Di laptop, jalankan `composer install` setelah menarik `main`, supaya `vendor/composer/platform_check.php` ikut memeriksa PHP 8.5.

Temuan saat pengecekan, belum diubah: `composer audit` melaporkan CVE-2026-45070 (tingkat medium) di `symfony/mime` v8.1.7, yaitu injeksi header email lewat nama parameter MIME; perbaikannya ada di 8.1.10. Paket ini dipakai `laravel/framework` dan `symfony/mailer` untuk email (reset password Kepala Sekolah). Perlu `composer update symfony/mime` di branch terpisah.

### Lampiran pengumuman (branch `be/lampiran-pengumuman`)

Diminta pemilik repo lewat sesi FE. Bagian A `PROMPT_BE_TK.md` disalin identik dari repo FE: A2.9, A3, A4, dan A7 untuk lampiran, serta node E3 flowchart A6 (foto pulang lebih awal dari kamera atau galeri) yang sudah diubah di FE sebelumnya. B5 dan B6.10 diperbarui. Kontrak di `docs/kontrak-api-lampiran-pengumuman.md`; keputusan di "Keputusan yang sudah diterapkan".

Baru:

- Migration `2026_11_01_100000_tambah_nama_dan_ukuran_lampiran_ke_pengumuman_table` (`lampiran_nama`, `lampiran_ukuran`).
- `docs/kontrak-api-lampiran-pengumuman.md`.
- Test `tests/Feature/Pengumuman/LampiranPengumumanTest.php`: simpan lampiran PDF; gambar dikecilkan jadi JPEG dengan nama berekstensi .jpg; tolak dokumen Word dan PDF 6 MB; lampiran tetap saat diubah lewat JSON; ganti lampiran menghapus file lama dan `hapus_lampiran` mengosongkan kolom; tolak `lampiran` bersama `hapus_lampiran`; url lampiran hanya untuk sasaran pengumuman kelas; unduh lampiran publik tanpa login lewat alamat tetap; 404 untuk pengumuman bukan publik, draft, atau tanpa lampiran; file terhapus saat pengumuman dihapus. Ditambah di sesi pengecekan: file baru dihapus lagi kalau penyimpanan gagal dan lampiran lama tetap (dicoba gagal dulu tanpa pembersihan di service); nama dibersihkan dari karakter kontrol dan dibatasi 200 karakter; header unduhan publik (`Content-Type`, `Content-Disposition` `inline`, `Cache-Control`).

Diubah:

- `app/Models/Pengumuman.php`: fillable dan cast kolom baru, `jenisLampiran()`.
- `app/Http/Requests/Pengumuman/SimpanPengumumanRequest.php`: `lampiran` (`MediaService::aturanDokumen()`, dilarang bersama `hapus_lampiran`), `hapus_lampiran`, pesan validasi, `lampiran()`, `hapusLampiran()`.
- `app/Services/PengumumanService.php`: simpan, ganti, dan hapus file lampiran di `buat()`, `perbarui()`, dan `hapus()` yang baru.
- `app/Http/Controllers/Api/V1/Pengumuman/PengumumanController.php`: meneruskan lampiran; `destroy` lewat `PengumumanService::hapus()`.
- `app/Http/Controllers/Api/V1/Publik/PublikController.php`: `lampiranPengumuman()`, dengan `Cache-Control: no-cache` (keputusan nomor 7).
- `app/Http/Resources/PengumumanResource.php`, `PengumumanPublikResource.php`: field `lampiran`.
- `app/Services/MediaService.php`: `responsPrivat()` menerima nama file opsional; docblock kelas dan `EKSTENSI_DOKUMEN` menyebut lampiran pengumuman.
- `app/Http/Controllers/Api/V1/MediaController.php`: deskripsi isi `GET /media/{token}` menyebut lampiran pengumuman.
- `routes/api.php`: `GET /public/pengumuman/{slug}/lampiran` (nama route `publik.pengumuman.lampiran`).
- `tests/Feature/DokumentasiApiTest.php`: path unduhan publik masuk daftar endpoint publik tanpa auth dan daftar respons file (`application/octet-stream`); test baru untuk `lampiran` di `PengumumanResource` dan `PengumumanPublikResource` (objek nullable yang wajib, `jenis` enum `pdf`/`gambar`, `ukuran` integer), body `POST`/`PUT /pengumuman` (multipart, `lampiran` binary, `hapus_lampiran` boolean, keduanya tidak wajib), 404 unduhan publik, dan respons sungguhan dengan dan tanpa lampiran yang cocok dengan skema.
- `storage/api-docs/api.json`: diekspor ulang setelah migration dijalankan di database dev. Perubahan: `lampiran` di `PengumumanResource` dan `PengumumanPublikResource` (wajib, `object | null`), `lampiran` dan `hapus_lampiran` di `SimpanPengumumanRequest`, body `POST /pengumuman` dan `PUT /pengumuman/{id}` dari `application/json` menjadi `multipart/form-data`, path baru `/public/pengumuman/{slug}/lampiran`, dan ringkasan operasi `POST`/`PUT`/`DELETE /pengumuman` serta `GET /media/{token}`.
- `PROMPT_BE_TK.md`, `dokumentasi.md`, `docs/kontrak-api-lampiran-pengumuman.md`. "Unggah lampiran pengumuman" dihapus dari "Saran dari Claude" karena sudah dibuat; keputusan Fase 6–7 nomor 13 diberi tanda "diubah di"; saran `php.ini` untuk `upload_max_filesize` diganti (keputusan nomor 8). Setelah PR #17 dibuat, blok keputusan dipindah dari "Keputusan menunggu review" ke "Keputusan yang sudah diterapkan" dengan nomor PR di judulnya, sebagai commit terakhir di PR itu.

Sesi penulisan hanya menjalankan `php -l` (PHP 8.3), karena container-nya tidak punya PHP 8.4 dan PPA PHP diblokir. Semua pengecekan di bawah dijalankan di sesi lanjutan, di container cloud Ubuntu 24.04 dengan PHP 8.5.9 dan MariaDB 10.11.14 (cara memasangnya di "Yang khusus container dan tidak berlaku di laptop"), bukan di laptop.

Hasil pengecekan: 1101 test lulus (5396 assertion) di SQLite dan di MariaDB 10.11.14 (database terpisah `TK_TA8_uji`, seluruh suite karena ada migration baru, dengan `--display-deprecations` tanpa deprecation). Test lampiran dan dokumentasi yang ditulis di sesi penulisan langsung lulus, jadi tidak ada kode yang perlu diperbaiki; perubahan sesi lanjutan ada di daftar di atas. Pint, PHPStan (402 file), dan `check:slop` tanpa temuan. Migration dicoba di database dev `TK_TA8` berisi data demo: rollback satu langkah menghapus kedua kolom, lalu `php artisan migrate` menambahkannya lagi tanpa mengubah 7 baris pengumuman. Dua kali ekspor `api.json` menghasilkan file yang sama; 10 peringatan Scramble saat ekspor berasal dari file yang tidak disentuh branch ini.

Uji manual lewat curl ke `php artisan serve` (`upload_max_filesize=10M`, `post_max_size=55M`) dengan akun Kepala Sekolah dari `.env`:

- Pengumuman publik dengan PDF: 201, `lampiran` `{ nama: "Surat Edaran Libur Semester.pdf", jenis: "pdf", ukuran: 1346, url }`, file `pengumuman/<uuid>.pdf` di disk privat. Signed URL dan `GET /public/pengumuman/{slug}/lampiran` tanpa token sama-sama 200 dengan isi yang identik dengan file asli; unduhan publik membawa `Content-Disposition: inline; filename="Surat Edaran Libur Semester.pdf"` dan `Cache-Control: no-cache, private`.
- PNG 2400×1800 px: tersimpan sebagai JPEG 1600×1200 px, `nama` "Jadwal Lomba Mewarnai.jpg", `jenis` `gambar`, unduhan publik `image/jpeg`.
- `PUT` multipart mengganti PDF: file lama hilang dari `pengumuman/` dan unduhan publik memakai nama baru. `lampiran` bersama `hapus_lampiran=1` 422 "Pilih salah satu: ganti lampiran atau hapus lampiran.". `hapus_lampiran=1` mengosongkan ketiga kolom dan menghapus file.
- Unduhan publik 404 `NOT_FOUND` untuk pengumuman tanpa lampiran, bukan publik, draft, dan slug yang tidak ada.
- `.docx` 422 "Lampiran harus berupa PDF atau gambar (JPG, PNG, WebP)." dan PDF 6 MB 422 "Ukuran lampiran maksimal 5 MB.", tanpa file tertinggal di disk. Server kedua dengan `upload_max_filesize=5M` membalas PDF yang sama dengan "Lampiran gagal diunggah." (keputusan nomor 8).
- Body JSON tanpa lampiran tetap 201 dengan `lampiran: null`.
- Wali murid demo melihat `lampiran` di `GET /pengumuman/{id}` dan di `pengumuman_terbaru` `GET /dashboard`, dan signed URL-nya bisa dibuka.
- `DELETE /pengumuman/{id}` untuk tiga pengumuman berlampiran (gambar, bukan publik, draft): file ikut terhapus dan folder `pengumuman/` kosong.

Pengumuman, antrean notifikasi, dan token uji dihapus lagi dari database dev. Database dev di laptop belum di-migrate oleh sesi ini: jalankan `php artisan migrate` di laptop supaya kolom `lampiran_nama` dan `lampiran_ukuran` ada.

### Hak akses guru, status murid, alumni, dan import murid (branch `be/hak-akses-status-murid`)

Diminta pemilik repo. Bagian A (A1, A2.1, A2.6, A2.13, A2.14, A3, A4, A5, A6, A7) dan Bagian B (B1, B2, B4, B6.7, B6.13, B6.15–B6.17, B7, B8) `PROMPT_BE_TK.md` diperbarui; Bagian A disalin identik ke repo FE. Kontrak lengkap di `docs/kontrak-api-fitur-baru.md`. Keputusan detail ada di "Keputusan menunggu review".

Baru:

- `app/Enums/ModulIzin.php`, `LevelIzin.php`, `PresetIzin.php`.
- `app/Exceptions/IzinKurangException.php`: 403 `FORBIDDEN` dengan pesan izin yang perlu diminta.
- `app/Http/Middleware/EnsureIzin.php` (alias `izin` di `bootstrap/app.php`).
- `app/Models/IzinGuru.php`, `app/Models/RiwayatStatusMurid.php`.
- Migration `2026_10_18_100000_create_izin_guru_table`, `…100001_pindahkan_izin_keuangan_ke_izin_guru` (pindah data lalu hapus kolom; `down()` mengembalikan), `…100002_tambah_status_lanjutan_ke_murid_table` (dengan backfill `tahun_lulus`), `…100003_create_riwayat_status_murid_table`.
- `app/Services/IzinGuruService.php`, `StatusMuridService.php`, `ImportMuridService.php`.
- `app/Http/Controllers/Api/V1/Guru/IzinGuruController.php`, `Murid/StatusMuridController.php`, `Murid/ImportMuridController.php`.
- `app/Http/Requests/Guru/SimpanIzinGuruRequest.php`, `TerapkanPresetIzinRequest.php`, `Murid/UbahStatusMuridRequest.php`, `UbahStatusMassalRequest.php`, `ImportMuridRequest.php`.
- `app/Exports/TemplateImportMuridExport.php`, `TemplateMuridSheet.php`, `PetunjukImportMuridSheet.php`.
- `docs/kontrak-api-fitur-baru.md`.
- Test `tests/Feature/Izin/EnforcementIzinTest.php` (403 tanpa izin dengan pesannya, lolos dengan izin, izin lihat ditolak di aksi kelola, Kepala Sekolah selalu lolos dan wali murid selalu ditolak, bagian khusus Kepala Sekolah tetap tertutup untuk guru berizin penuh, pencabutan berlaku di request berikutnya), `KelolaIzinGuruTest.php` (daftar izin dan preset, ganti izin dan log sebelum/sesudah, tanpa log kalau sama, validasi, preset lalu disesuaikan, profil Kepala Sekolah ditolak, izin di daftar guru dan `/auth/me`), `CakupanIzinTest.php` (data murid tanpa membuka tagihan, lihat keuangan tanpa verifikasi, log keringanan, konten website per grup pengaturan, pengumuman bebas target, koreksi absensi orang lain tetapi tidak diri sendiri), `tests/Feature/Murid/StatusMuridTest.php` (pindah dan riwayat, aktif kembali, kelas penuh, validasi, status sama, luluskan kelas, massal melewati status sama, tagihan tidak dibuat untuk murid lulus dan tagihan lama tetap, kenaikan kelas mencatat tahun lulus, alumni per tahun lulus, wali tanpa anak aktif tidak menerima pengumuman umum dan akunnya tetap aktif), `ImportMuridTest.php` (template dua sheet berformat teks, pratinjau per baris tanpa menyimpan, simpan baris valid dengan akun wali dan kelas, tanggal lulus bawaan, tanggal seri Excel dan CSV titik koma, duplikat nama dan tanggal lahir, kelas penuh, rollback seluruh import, lebih dari satu kelompok dan batas waktu dikembalikan, error file).

Diubah:

- `routes/api.php`: route modul dikelompokkan per `izin:modul,level`; `GET/PUT /pengaturan` pindah ke grup `role:super_admin,guru` dengan pemeriksaan per grup; route baru izin, status, alumni, dan import.
- `app/Models/User.php` (`izinEfektif()`, `punyaIzin()`, `pastikanIzin()`, `scopeWaliDenganAnakAktif()`, `scopePetugasKeuanganAktif()` dari `izin_guru`; `bisaKelolaKeuangan()` dihapus), `Guru.php` (relasi `izin`, `izinPerModul()`, kolom lama dilepas), `Murid.php` (kolom status lanjutan, `riwayatStatus`, `scopeDataMuridUntuk()`, `muatDetail()`, `passwordAwalDari()`), `Tagihan.php`, `Pembayaran.php`, `Pengumuman.php` (feed per izin dan wali tanpa anak aktif), `Absensi.php`.
- Policy `TagihanPolicy`, `PembayaranPolicy`, `PengumumanPolicy`, `MuridPolicy`, `AbsensiPolicy`.
- Resource `UserResource` (`izin`, `anak[].status`), `GuruResource` (`izin`), `MuridResource` (field status lanjutan), `MuridDetailResource` (`riwayat_status`), `PengumumanResource`, `RiwayatPembayaranResource`.
- `PengaturanController` + `PengaturanService` (`pastikanBolehBaca()`, `pastikanBolehUbah()`), `AbsensiController` + `AbsensiService` (izin laporan absensi, larangan koreksi diri), `AbsensiDikoreksiNotification` (nama pengoreksi), `SimpanPengumumanRequest` + `PengumumanService` (target untuk izin kelola, penerima tanpa wali alumni), `MuridController`, `SimpanMuridRequest` (`aturanDataDiri()`), `DaftarMuridRequest` (filter dan urutan `tahun_lulus`), `MuridService` (logika status dipindah ke `StatusMuridService`; status bawaan bisa diisi import), `KenaikanKelasService` + `PenempatanMuridController` (riwayat dan tahun lulus), `WaliMuridService` (hash password awal dari import), `GuruController` + `GuruService` + `SimpanGuruRequest` (izin keuangan dilepas), `DashboardService`, `KeringananService` + `KeringananController`, `JenisTagihanService` + `JenisTagihanController`, `TagihanService` (log tagihan sekali), `DaftarLogAktivitasRequest`, `AppServiceProvider` (Gate `kelola-keuangan` dihapus), `ApiExceptionRenderer`, `ApiErrorResponseExtension`, `ResponsErrorRouteExtension`, `lang/id/validation.php`.
- Dihapus: `app/Http/Requests/Murid/PerbaruiMuridRequest.php` (`PUT /murid/{id}` memakai `SimpanMuridRequest`).
- Seeder dan factory: `SuperAdminSeeder`, `Demo/SekolahDemoSeeder.php` (preset), `Demo/KeuanganDemoSeeder.php`, `GuruFactory` (`izin()`, `kelolaKeuangan()`).
- Test lama yang memakai kontrak lama disesuaikan: `AksesSilangRoleTest` (`izin:` dihitung sebagai pembatas), `LoginTest`, `LoginGoogleTest`, `ManajemenGuruTest`, `PembayaranTest`, `SeederTest`, `ManajemenMuridTest` dan `AkunWaliOtomatisTest` (`PUT /murid` tanpa status; test perubahan status pindah ke `StatusMuridTest`), `DokumentasiApiTest`, `tests/Pest.php`.
- `storage/api-docs/api.json` diekspor ulang (diff teksnya besar karena urutan route berubah; isinya: 9 path baru, 11 operasi dan 8 skema berubah, `PerbaruiMuridRequest` dihapus).

Hasil pengecekan: 1087 test lulus di SQLite dan di MariaDB 13.0.2 (database terpisah `TK_TA8_uji`, seluruh suite karena ada migration, query, dan seeder baru); Pint, PHPStan, dan `check:slop` tanpa temuan. Migration dan backfill diuji di `TK_TA8_uji` dengan skrip sekali jalan: rollback empat migration, isi data bentuk lama (Kepala Sekolah, guru berizin keuangan, guru tanpa izin, murid lulus/pindah/aktif), migrate (izin pindah hanya untuk guru berizin, kolom lama hilang, `tahun_lulus` terisi hanya untuk murid lulus, tabel riwayat kosong), rollback lagi (izin kembali ke kolom lama termasuk profil Kepala Sekolah, kolom status lanjutan hilang), dan migrate ulang; kesepuluh pemeriksaan lulus. Migration juga dijalankan di database lokal `TK_TA8` (satu guru berizin keuangan pindah ke `izin_guru`). Tidak ada uji manual lewat curl atau server; uji tampilan dilakukan pemilik repo.

### Pembersihan gambar pengaturan yang tidak dipakai (branch `be/bersihkan-gambar`)

Diminta pemilik repo. Bagian B (B2, B5, B6.2) `PROMPT_BE_TK.md` diperbarui; Bagian A dan kontrak A7 tidak berubah. Keputusan detail ada di "Keputusan menunggu review".

Baru:

- `app/Console/Commands/BersihkanGambarPengaturanCommand.php` (`pengaturan:bersihkan-gambar`, `--dry-run`).
- Test `tests/Feature/Pengaturan/BersihkanGambarPengaturanTest.php`: gambar yang tidak dipakai dan lebih dari sehari dihapus dan tercatat di log, gambar logo, hero, dan fasilitas tetap, unggahan yang belum sehari dan file di luar folder tetap, unggahan itu terhapus setelah lewat sehari, `--dry-run` hanya menghitung, jadwal 02:00.

Diubah:

- `app/Services/PengaturanService.php` (`bersihkanGambar()`, konstanta umur), `routes/console.php` (jadwal harian 02:00).

Dokumentasi (`dokumentasi.md`, diminta pemilik repo):

- Semua fitur yang sudah di-merge dan dipakai dianggap disetujui pemilik repo. Blok keputusan login Google staff, login terpisah, login NIS, dua revisi audit dashboard, dan Fase 8 dipindah dari "Keputusan menunggu review" ke "Keputusan yang sudah diterapkan" dengan subjudul; isi dan penomoran tetap. Rujukan "Keputusan detail ada di …" di changelog ketiga branch itu dan dua rujukan di "Keputusan teknis" (yang sebenarnya menunjuk keputusan Fase 4–5) diperbarui. Tabel Status memakai "Selesai, disetujui" untuk semua fase dan branch yang sudah di-merge. "Keputusan menunggu review" sekarang hanya berisi pembersihan gambar.
- Keputusan absensi nomor 20 (blok `be/absensi`): guru yang diaktifkan kembali setelah jam masuk tutup tetap ditandai tidak hadir hari itu dan dikoreksi Kepala Sekolah lewat tab Harian. Disetujui pemilik repo; tidak ada perubahan kode.
- Baris "Belum ada rencana lanjutan dari BE …" di "Rencana yang sudah disepakati untuk fase berikutnya" diganti bagian baru "Saran dari Claude" berisi payment gateway, push notification (FCM), dan unggah lampiran pengumuman, masing-masing dengan alasan belum dibuat.

Hasil pengecekan: 973 test lulus di SQLite (`--parallel`); Pint, PHPStan, dan `check:slop` tanpa temuan; ekspor ulang `api.json` tanpa perubahan. `pengaturan:bersihkan-gambar --dry-run` dicoba di database lokal (0 gambar akan dihapus); command tanpa `--dry-run` tidak dijalankan di laptop supaya gambar lokal tidak terhapus. Tidak diuji ke MariaDB karena tidak ada migration, query database, atau seeder yang berubah.

### Judul blok keputusan, flowchart A6 absensi, dan pesan absen pulang saat tidak hadir (branch `be/rapikan-dokumentasi`)

Diminta pemilik repo, dari saran review Bagian C. Kontrak A7 tidak berubah; di Bagian A hanya flowchart A6 absensi yang diperbarui (disetujui pemilik repo), jadi Bagian A perlu disalin identik ke `PROMPT_FE_TK.md` di repo FE. Kode hanya berubah di satu pesan penolakan `POST /absensi`.

- Empat blok keputusan absensi (`be/absensi`, `be/absensi-harian`, `be/absensi-pulang`, `be/absensi-lanjutan`, PR #8–#11) dipindah dari "Keputusan menunggu review" ke bagian baru "Keputusan yang sudah diterapkan", masing-masing dengan subjudul. Isi dan penomoran setiap blok tetap; rujukan "Keputusan detail ada di …" di changelog keempat branch itu diarahkan ke bagian baru.
- Kalimat pembuka "Keputusan menunggu review" tidak lagi menyebut keputusannya "tidak mengubah kontrak A7 atau skema A4".
- Status `be/rapikan-slop` diperbarui menjadi sudah di-merge (PR #12).
- `PROMPT_BE_TK.md` A6 "Absensi guru dan Kepala Sekolah": flowchart mengikuti A7 yang sudah ada, dengan cabang izin atau sakit (jam masuk, tanpa lokasi, keterangan dan foto, tanpa absen pulang), pulang lebih awal (sebelum jam pulang buka, alasan wajib, lokasi dan foto tetap diperiksa, `pulang_awal`), notifikasi `absensi_tercatat`, serta koreksi status atau pencatatan absen yang terlupa oleh Kepala Sekolah dengan notifikasi `absensi_dikoreksi`. Keenam blok mermaid di `PROMPT_BE_TK.md` diperiksa dengan parser `mermaid` 11.4.1 dan semuanya valid.
- `app/Services/AbsensiService.php`: absen pulang yang absen masuknya `tidak_hadir` sekarang dibalas "Anda tercatat tidak hadir hari ini. Hubungi Kepala Sekolah kalau perlu koreksi.", bukan "Absen pulang hanya bisa setelah absen masuk, dan hari ini Anda belum absen masuk."; pesan kedua tetap untuk peserta yang belum punya absen masuk. Aturan dan kode error tidak berubah (422 `BUSINESS_RULE`), dan A7 tidak mengutip pesan ini. Test: `AbsenTest` (absen pulang setelah tidak hadir, tanpa baris pulang tersimpan) dan `PulangLebihAwalTest` (dataset absen masuk tidak hadir); pesan belum absen masuk tetap diuji di `AbsenTest` dan `PulangLebihAwalTest`.

Hasil pengecekan: 967 test lulus di SQLite (`--parallel`); Pint, PHPStan, dan `check:slop` tanpa temuan; ekspor ulang `api.json` tanpa perubahan. Tidak diuji ke MariaDB dan tidak diuji manual lewat curl karena tidak ada migration, query, atau endpoint baru; yang berubah hanya teks satu pesan.

### Perapian Bagian C untuk revisi absensi (branch `be/rapikan-slop`)

Diminta pemilik repo: review anti AI-slop (Bagian C) atas semua perubahan sejak merge PR #8 (`615a0da..bd863a4`).

Diubah:

- `app/Services/AbsensiService.php`: penyimpanan foto dan baris dipindah dari `absen()` (46 baris, C1) ke `simpanDenganFoto()`; perilaku sama.
- `app/Http/Controllers/Api/V1/Absensi/AbsensiController.php`: variabel nama file ekspor `$rentang` diganti `$bulanFile` supaya tidak tertukar dengan `rentang()`.
- `app/Http/Requests/Absensi/AbsenRequest.php`: pesan status untuk absen pulang disamakan dengan `POST /absensi/koreksi` ("Absen pulang tidak punya status. Kosongkan status."); `IzinSakitTest` ikut disesuaikan.
- `tests/Feature/Absensi/HarianDanKoreksiBaruTest.php`: nama satu test disesuaikan dengan datasetnya (C2).
- `dokumentasi.md`: status branch absensi yang sudah di-merge, dan tanda "Diubah di …" pada keputusan lama yang sudah tidak berlaku (status absensi, urutan pemeriksaan, notifikasi koreksi, rentang riwayat dan rekap, request koreksi baru).

Hasil pengecekan: 967 test lulus di SQLite (`--parallel`); Pint, PHPStan, dan `check:slop` tanpa temuan; ekspor ulang `api.json` tanpa perubahan. Tidak diuji ke MariaDB dan tidak diuji manual karena tidak ada migration, query, seeder, atau kontrak yang berubah. Hal yang hanya dicatat (tanpa perubahan) ada di laporan review.

### Izin dan sakit, pulang lebih awal, notifikasi absensi, rekap 1–3 bulan (branch `be/absensi-lanjutan`)

Diminta pemilik repo. Kontrak ditulis ke Bagian A (A2.12, A3, A4, A5, A7 termasuk bentuk absensi dan jenis notifikasi) dan Bagian B (B6.14, B8) `PROMPT_BE_TK.md`; Bagian A perlu disalin identik ke `PROMPT_FE_TK.md` di repo FE. Keputusan detail ada di "Keputusan yang sudah diterapkan". Satu commit per fitur, lalu satu commit dokumentasi.

Baru:

- `database/migrations/2026_10_17_100000_tambah_keterangan_dan_pulang_awal_ke_absensi_table.php`.
- `app/Notifications/{AbsensiTercatatNotification, AbsensiDikoreksiNotification}.php`.
- Test `tests/Feature/Absensi/IzinSakitTest.php` (izin dan sakit tanpa lokasi, lokasi yang dikirim diabaikan, keterangan di absen biasa, setiap penolakan tanggal dan jam, dobel, validasi isian beserta pesannya, absen pulang ditolak di hari izin, scheduler melewati, koreksi dan pencatatan oleh Kepala Sekolah, rekap dan CSV), `PulangLebihAwalTest.php` (diterima dengan keterangan, ditolak tanpa keterangan, setiap penolakan absen pulang, batas per menit, absen pulang biasa, `boleh_lebih_awal` di setiap keadaan), `NotifikasiAbsensiTest.php` (bentuk lewat `GET /notifikasi`, judul dan pesan per jenis absen, Kepala Sekolah yang absen sendiri, absen ditolak, koreksi, pencatatan masuk dan pulang, koreksi absensi sendiri dan koreksi ditolak tanpa notifikasi).

Diubah:

- `app/Enums/StatusAbsensi.php` (`izin`, `sakit`, `berhalangan()`, `perluAbsenPulang()`), `app/Enums/JenisNotifikasi.php` (`absensi_tercatat`, `absensi_dikoreksi`).
- `app/Models/Absensi.php` (kolom baru, bawaan `pulang_awal`, `namaAbsen()`), `app/Http/Resources/AbsensiResource.php` (`keterangan`, `pulang_awal`), `app/Support/AturanAbsensi.php` (`belumBuka()`).
- `app/Http/Requests/Absensi/{AbsenRequest, KoreksiAbsensiBaruRequest, BulanAbsensiRequest}.php` (status izin/sakit, lokasi bersyarat, keterangan; status koreksi baru; `jumlah_bulan` dan `rentang()`).
- `app/Services/AbsensiService.php` (absen izin/sakit dan pulang lebih awal, pesan baru, notifikasi), `app/Services/RekapAbsensiService.php` (rentang, `izin`, `sakit`, `tidak_absen_pulang` hanya hadir/terlambat), `app/Http/Controllers/Api/V1/Absensi/AbsensiController.php` (`boleh_lebih_awal`, pesan, rentang, nama file ekspor).
- `database/seeders/Demo/AbsensiDemoSeeder.php` (izin, sakit, pulang lebih awal).
- Test: `AbsenTest` (`boleh_lebih_awal` di status hari ini), `KoreksiDanRekapTest` (kolom rekap dan CSV, status asing, rentang 1–3 bulan, akun nonaktif di rentang, nama file, riwayat beberapa bulan, `jumlah_bulan` di luar 1–3), `DokumentasiApiTest`, `Unit/EnumKontrakTest`.
- `storage/api-docs/api.json`: diekspor ulang setelah migration dijalankan di database lokal. Perubahan hanya di path absensi (`/absensi` GET dan POST, `/absensi/hari-ini`, `/absensi/rekap`, `/absensi/rekap/export`, `/absensi/koreksi`) dan skema `AbsenRequest`, `AbsensiResource`, `KoreksiAbsensiBaruRequest`, `StatusAbsensi`, `JenisNotifikasi`.

Hasil pengecekan: 967 test lulus di SQLite (`--parallel`) dan di MariaDB 12.3.3 (database terpisah `TK_TA8_uji`, seluruh suite karena ada migration, query, dan seeder baru); Pint, PHPStan, dan `check:slop` tanpa temuan. `down()` migration dicoba di `TK_TA8_uji` (rollback satu langkah menghapus kedua kolom, migrate mengembalikannya). Uji manual lewat curl ke `php artisan serve` dengan database lokal (Sabtu 17 Oktober, bukan hari kerja di pengaturan lokal): `boleh_lebih_awal` muncul di status hari ini, izin tanpa lokasi lolos validasi lalu ditolak "bukan hari kerja", izin tanpa keterangan dan absen pulang dengan status 422 `VALIDATION_ERROR`, Kepala Sekolah mencatat izin untuk Jumat 16 Oktober (201, `keterangan` null, `pulang_awal` false), absen pulang di hari izin ditolak, `PATCH` izin menjadi sakit, kedua notifikasi `absensi_dikoreksi` sampai ke guru lewat worker `queue:work` yang sedang berjalan, rekap 3 bulan dengan kolom `sakit`, `jumlah_bulan=4` 422, ekspor bernama `rekap-absensi-2026-08-sampai-2026-10.csv` dengan kolom baru, dan riwayat 2 bulan. Baris, log, notifikasi, dan token uji dihapus lagi; migration baru tetap terpasang di database lokal.

Yang belum diuji: izin, sakit, pulang lebih awal, dan notifikasi `absensi_tercatat` lewat curl (hari uji bukan hari kerja; ketiganya diuji lewat test dengan waktu yang diatur), alur di FE dan HP.

### Absen pulang yang dicatat Kepala Sekolah (branch `be/absensi-pulang`)

Diminta pemilik repo. Kontrak ditulis ke Bagian A (A2.12, A3, A7 termasuk bentuk absensi) dan Bagian B (B6.14) `PROMPT_BE_TK.md`; Bagian A perlu disalin identik ke `PROMPT_FE_TK.md` di repo FE. Keputusan detail ada di "Keputusan yang sudah diterapkan".

Diubah:

- `app/Http/Requests/Absensi/KoreksiAbsensiBaruRequest.php`: `jenis` opsional, `status` wajib untuk masuk dan dilarang untuk pulang, tidak lagi turunan `KoreksiAbsensiRequest`.
- `app/Services/AbsensiService.php`: `koreksiBaru()` menerima jenis, pemeriksaan absen masuk dan baris yang sudah ada dipindah ke `pastikanBelumTercatat()`, properti `jenis` dan deskripsi absen pulang di `catatKoreksi()`, pesan absen pulang yang sudah dicatat Kepala Sekolah di `pastikanBolehAbsen()`.
- `app/Http/Controllers/Api/V1/Absensi/AbsensiController.php` (`koreksiBaru`: jenis, pesan, deskripsi OpenAPI).
- Test `tests/Feature/Absensi/HarianDanKoreksiBaruTest.php`: absen pulang setelah absen masuk sendiri dan setelah absen masuk yang dicatat Kepala Sekolah (isi baris, log, tampil di harian, `PATCH` tetap ditolak), setiap penolakan `BUSINESS_RULE` absen pulang tanpa menyimpan baris atau log, validasi `jenis` dan status per jenis beserta pesannya, `jenis` masuk yang dikirim, rekap `tidak_absen_pulang` turun setelah absen pulang dicatat, peserta tidak bisa absen pulang sendiri setelahnya; log absen masuk sekarang memuat `jenis`. `DokumentasiApiTest`: field wajib dan `jenis`.
- `storage/api-docs/api.json`: diekspor ulang; hanya `/absensi/koreksi` (deskripsi) dan skema `KoreksiAbsensiBaruRequest` (field `jenis`, `status` tidak lagi wajib) yang berubah.

Hasil pengecekan: 898 test lulus di SQLite (`--parallel`); 140 test folder `Absensi` lulus di MariaDB (database terpisah `TK_TA8_uji`); Pint, PHPStan, dan `check:slop` tanpa temuan. Uji manual lewat curl ke `php artisan serve` dengan database lokal (hari kerja di database lokal sekarang Senin–Jumat, jadi Sabtu 17 Oktober ditolak "bukan hari kerja" dan uji memakai Jumat 16 Oktober): absen pulang tanpa absen masuk ditolak, absen masuk tanpa `jenis` 201, absen pulang dengan status 422 `VALIDATION_ERROR`, absen pulang 201 (status, waktu, lokasi null), dobel ditolak, rekap `tidak_absen_pulang` peserta itu turun dari 2 ke 1, harian menampilkan kedua baris, kedua log memuat `jenis`, dan `PATCH` pada baris pulang ditolak. Baris, log, dan token uji dihapus lagi dari database lokal.

Yang belum diuji: alur di FE dan HP.

### Absensi harian dan absen masuk yang dicatat Kepala Sekolah (branch `be/absensi-harian`)

Diminta pemilik repo. Kontrak ditulis ke Bagian A (A2.12, A3, A7) dan Bagian B (B4, B6.14) `PROMPT_BE_TK.md`; Bagian A perlu disalin identik ke `PROMPT_FE_TK.md` di repo FE. Keputusan detail ada di "Keputusan yang sudah diterapkan".

Baru:

- `app/Http/Requests/Absensi/HarianAbsensiRequest.php` (`tanggal`), `app/Http/Requests/Absensi/KoreksiAbsensiBaruRequest.php` (`user_id`, `tanggal`, `status` hadir/terlambat, `catatan`).
- Test `tests/Feature/Absensi/HarianDanKoreksiBaruTest.php`: absensi harian (bentuk dan urutan, bawaan hari ini, akun nonaktif hanya di tanggal yang punya absensi, bukan hari kerja dan tanggal libur, jumlah query tetap, tanggal besok dan format salah 422), akses (guru dan wali 403, tanpa login 401), absen masuk baru (hari ini dan hari yang lewat, isi baris dan log), setiap penolakan `BUSINESS_RULE` tanpa menyimpan baris atau log, validasi isian, scheduler melewati baris ini, tanggal libur baru tidak menghapusnya, pesan absen sendiri setelah dicatat Kepala Sekolah, absen pulang setelahnya.

Diubah:

- `app/Services/AbsensiService.php`: `koreksiBaru()`, `pastikanTanggalAbsensi()`, log koreksi dipindah ke `catatKoreksi()`, pesan absen masuk yang sudah dicatat Kepala Sekolah.
- `app/Services/RekapAbsensiService.php`: `harian()`, aturan peserta dipisah ke `peserta()` dan ringkasan akun ke `ringkasan()`.
- `app/Http/Controllers/Api/V1/Absensi/AbsensiController.php` (`harian`, `koreksiBaru`), `routes/api.php` (grup `role:super_admin`), `lang/id/validation.php` (atribut `user_id`).
- Test: `Absensi/AbsenTest` (dua endpoint baru di daftar endpoint yang menolak wali murid), `DokumentasiApiTest` (skema `KoreksiAbsensiBaruRequest`, enum status, 201, kode 403 dan 422, parameter `tanggal`).
- `storage/api-docs/api.json`: diekspor ulang. Dua path baru (`/absensi/harian` GET, `/absensi/koreksi` POST) dan satu skema baru (`KoreksiAbsensiBaruRequest`); tidak ada baris lain yang berubah.

Hasil pengecekan: 879 test lulus di SQLite (`--parallel`); 190 test di folder `Absensi`, `Pengaturan`, dan `DokumentasiApiTest` lulus di MariaDB (database terpisah `TK_TA8_uji`) karena ada query baru; Pint, PHPStan, dan `check:slop` tanpa temuan. Uji manual lewat curl ke `php artisan serve` dengan database lokal: harian hari ini (3 peserta, urut nama), tanggal besok 422 `VALIDATION_ERROR`, guru 403 di kedua endpoint, absen masuk baru ditolak untuk hari Minggu, tanggal besok, dan sebelum tanggal mulai, diterima untuk hari ini (201, waktu dan lokasi null), dobel ditolak, harian menampilkan baris itu, `PATCH` pada baris itu tetap jalan dan kedua koreksi tercatat di log. Baris, log, dan token uji dihapus lagi dari database lokal.

Yang belum diuji: alur di FE dan HP, dan scheduler yang benar-benar berjalan setelah Kepala Sekolah mencatat absen masuk (diuji lewat test dengan waktu yang diatur).

### Absensi guru dan Kepala Sekolah (branch `be/absensi`)

Diminta pemilik repo. Kontrak ditulis ke Bagian A (A1, A2.12, A3, A4, A5, A6, A7) dan Bagian B (B2, B4, B5, B6.2, B6.14, B7, B8) `PROMPT_BE_TK.md`, lalu Bagian A disalin identik ke `PROMPT_FE_TK.md`. Keputusan detail ada di "Keputusan yang sudah diterapkan".

Baru:

- `app/Enums/{JenisAbsensi, StatusAbsensi}.php`.
- `database/migrations/2026_10_01_100000_create_absensi_table.php` (unique `user_id, tanggal, jenis`), `2026_10_01_100001_isi_pengaturan_absensi.php` (data: 8 kunci grup `absensi`).
- `app/Models/Absensi.php` (`visibleTo`, relasi `user` dan `pengoreksi`), `database/factories/AbsensiFactory.php`, `app/Policies/AbsensiPolicy.php`.
- `app/Support/AturanAbsensi.php` (nilai bawaan dan pembacaan aturan dari pengaturan: hari kerja, tanggal libur, jam terbuka, terlambat), `app/Support/Jarak.php` (Haversine).
- `app/Services/AbsensiService.php` (absen, koreksi, tandai tidak hadir, hapus foto lama), `app/Services/RekapAbsensiService.php` (rekap per bulan dan CSV).
- `app/Http/Controllers/Api/V1/Absensi/AbsensiController.php`, `app/Http/Requests/Absensi/{AbsenRequest, BulanAbsensiRequest, RiwayatAbsensiRequest, KoreksiAbsensiRequest}.php`, `app/Http/Resources/AbsensiResource.php`.
- `app/Console/Commands/{TandaiTidakHadirCommand, HapusFotoAbsensiLamaCommand}.php`.
- `database/seeders/Demo/AbsensiDemoSeeder.php`.
- Test `tests/Feature/Absensi/`: `AbsenTest` (absen masuk dan pulang, jam server, hadir dan terlambat di sekitar batas, setiap aturan penolakan tanpa menyimpan data atau foto, dobel, unique index, validasi isian dan foto, rate limit, guru nonaktif, status hari ini, wali murid ditolak di semua endpoint absensi), `SchedulerAbsensiTest` (tidak hadir untuk peserta aktif termasuk Kepala Sekolah, guru nonaktif dan wali tidak ditandai, idempoten, sebelum jam tutup, tanggal libur, bukan hari kerja, jam tutup dari pengaturan, akun baru, `--dry-run`, hapus foto lama dengan data tetap, masa simpan dari pengaturan, jadwal), `KoreksiDanRekapTest` (akses foto pemilik, Kepala Sekolah, guru lain 404, wali 403, tanpa login 401, koreksi tercatat di baris dan log, guru ditolak, catatan wajib, riwayat, rekap, CSV). Waktu memakai `Carbon::setTestNow`.

Diubah:

- `app/Services/PengaturanService.php` (aturan validasi grup `absensi`, urutan jam, perapian nilai), `app/Http/Requests/Pengaturan/DaftarPengaturanRequest.php` (`grup=absensi`), `app/Http/Controllers/Api/V1/Pengaturan/PengaturanController.php` (deskripsi).
- `app/Models/User.php` (`scopePesertaAbsensi`, relasi `absensi`), `app/Providers/AppServiceProvider.php` (limiter `absen`), `routes/api.php`, `routes/console.php`, `lang/id/validation.php` (atribut `akurasi`).
- `database/seeders/{PengaturanSeeder, DemoSeeder}.php`.
- Test: `tests/Pest.php` (`aturAbsensi()`, `isianAbsen()`), `Pengaturan/PengaturanTest` (grup `absensi`: validasi, simpan, akses; jumlah kunci 34), `Database/SeederTest` (33 baris pengaturan), `DokumentasiApiTest`, `Unit/EnumKontrakTest`.
- `storage/api-docs/api.json`: diekspor ulang. Enam path baru `/absensi…`, lima skema baru (`AbsenRequest`, `AbsensiResource`, `JenisAbsensi`, `KoreksiAbsensiRequest`, `StatusAbsensi`); path lain hanya berubah di `/pengaturan` (enum `grup`).

Hasil pengecekan: 829 test lulus di SQLite (`--parallel`) dan di MariaDB 12.3.3 (database terpisah `TK_TA8_uji`); Pint, PHPStan, dan `check:slop` tanpa temuan. Uji manual lewat curl ke `php artisan serve` dengan database lokal: status hari ini, penolakan di luar radius (1.146 m), akurasi 300 m, absen pulang di luar jam, absen masuk sah (status terlambat pukul 08:24, jarak 16 m), dobel, foto dibuka pemilik dan Kepala Sekolah (200 `image/jpeg`) dan ditolak tanpa token (401), koreksi oleh guru 403 dan oleh Kepala Sekolah tercatat, rekap, CSV, `grup=absensi` 403 untuk guru, kedua command dengan `--dry-run`, dan `schedule:list`. Tambahan setelah review (susulan hari terlewat): `AbsensiService::tandaiTidakHadir()` mengulang hari ini dan 7 hari sebelumnya, `TandaiTidakHadirCommand` (keluaran dan deskripsi), `SchedulerAbsensiTest` (hari terlewat diisi susulan per peserta, hari libur dan bukan hari kerja dilewati, lebih dari 7 hari tidak disentuh, dua kali jalan tanpa baris dobel, susulan tetap jalan sebelum jam tutup hari ini, akun tidak ditandai sebelum tanggal dibuatnya; test lama memakai akun yang dibuat pagi itu supaya tidak ikut susulan). 835 test lulus di SQLite; Pint, PHPStan, `check:slop` bersih. Tidak diulang ke MariaDB karena tidak ada migration, seeder, atau bentuk query baru.

Tambahan setelah review (tanggal mulai dan libur belakangan): migration `2026_10_01_100002_isi_tanggal_mulai_absensi.php`; `AturanAbsensi` (`KUNCI_TANGGAL_MULAI`, `sudahMulai()`), `AbsensiService` (absen dan scheduler), `Absensi::scopeTidakHadirOtomatis`, `PengaturanService` (validasi `absensi.tanggal_mulai`, `hapusTidakHadirPadaLiburBaru()`), `AbsensiController::hariIni` (`tanggal_mulai`), `PengaturanSeeder`, `AbsensiDemoSeeder`. Test: `AbsenTest` (ditolak sebelum tanggal mulai, diterima tepat di tanggal mulai, status hari ini), `SchedulerAbsensiTest` (susulan berhenti di tanggal mulai, tidak ada yang ditandai kalau mulai besok), `PengaturanTest` (nilai bawaan dari migration, validasi, menambah libur menghapus tidak hadir otomatis dan mencatat log, absen sungguhan dan baris terkoreksi tetap, hanya tanggal baru, tanpa log kalau tidak ada yang dihapus), `SeederTest`. Bagian A (A2.12, A3, A4, A6, A7) diubah dan disalin identik ke `PROMPT_FE_TK.md`. `api.json` diekspor ulang (field `tanggal_mulai` di `GET /absensi/hari-ini`). 847 test lulus di SQLite dan MariaDB (database terpisah); Pint, PHPStan, `check:slop` bersih.

Yang belum diuji: absen dari HP sungguhan dengan GPS dan kamera, scheduler yang dibiarkan berjalan melewati jam masuk tutup (logikanya diuji lewat test dengan waktu yang diatur), dan wali murid lewat curl (database lokal tidak punya akun wali aktif; ditutup test).

### Login Google staff dan guru tanpa pendaftaran mandiri (branch `be/login-google-staff`)

Diminta pemilik repo. Kontrak ditulis ke Bagian A (A1, A2.1, A3, A4, A5, A6, A7) dan Bagian B (B1, B4, B6.7, B6.8, B7, B8) `PROMPT_BE_TK.md`, lalu Bagian A disalin identik ke `PROMPT_FE_TK.md`. Keputusan detail ada di "Keputusan yang sudah diterapkan".

Baru:

- `app/Services/GoogleIdTokenVerifier.php`: verifikasi ID token Google (tanda tangan RS256, `exp`, `iss`, `aud`, `email_verified`) dengan kunci publik Google yang di-cache.
- `app/Http/Requests/Auth/LoginGoogleRequest.php` (`credential`, `perangkat`), `app/Http/Requests/Concerns/MenormalkanEmail.php`, `app/Exceptions/LayananTidakTersediaException.php` (503).
- Migration `2026_09_30_100000_tambah_google_sub_ke_users_table.php`, `2026_09_30_100001_nonaktifkan_akun_guru_pending_dan_ditolak.php` (data), `2026_09_30_100002_hapus_kolom_persetujuan_dari_guru_table.php`.
- Test: `tests/Feature/Auth/LoginGoogleTest.php` (22 test: token valid, Kepala Sekolah lewat Google, email beda huruf besar, login ulang dengan sub sama, sub berbeda, sub milik akun lain, tujuh bentuk token tidak sah termasuk `aud` salah dan kedaluwarsa, email belum terverifikasi, email tidak terdaftar tanpa membuat akun, akun nonaktif, cache kunci, 503 konfigurasi dan gangguan Google, rate limit dengan `Retry-After`), `tests/Feature/Database/MigrasiAkunGuruTest.php` (3 test migration data). Kunci RSA uji dilayani `Http::fake` di alamat kunci publik Google (`palsukanGoogle()` di `tests/Pest.php`), jadi verifier benar-benar memeriksa tanda tangan; test `aud` dicoba gagal dulu dengan pengecekan `aud` dihapus.

Diubah:

- `app/Services/AuthService.php`: `loginGoogle()`; `loginStaff()` dan tautan/reset password hanya untuk Kepala Sekolah; `pastikanAktif()` tanpa alasan penolakan.
- `app/Http/Controllers/Api/V1/Auth/AuthController.php` (`loginGoogle`, deskripsi `loginStaff`), `ProfilController.php`, `ResetPasswordController.php` (pesan hanya Kepala Sekolah).
- `app/Services/GuruService.php`: `buat()` tanpa password dan tanpa `password_awal`; `perbarui()` mengosongkan `google_sub` kalau email berubah; `daftar()`, `setujui()`, `tolak()` dihapus. `app/Http/Controllers/Api/V1/Guru/GuruController.php`, `app/Http/Resources/GuruResource.php`, `app/Models/Guru.php` (relasi `penyetuju` dihapus), `app/Http/Requests/Guru/SimpanGuruRequest.php`.
- `app/Models/User.php`: mutator email huruf kecil, `google_sub` disembunyikan dari serialisasi.
- `app/Enums/{StatusAkun, KodeError, JenisNotifikasi}.php`, `app/Exceptions/{AksesAkunDitolakException, ApiExceptionRenderer}.php`, `app/Support/Scramble/{ApiErrorResponseExtension, ResponsErrorRouteExtension}.php`, `app/Services/DashboardService.php` (`guru_pending` dihapus).
- `app/Providers/AppServiceProvider.php` (limiter `login-google`), `routes/api.php`, `config/services.php` dan `.env.example` (`GOOGLE_CLIENT_ID`), `lang/id/validation.php` (atribut `credential`), `composer.json`/`composer.lock` (`firebase/php-jwt` ^7.2).
- `database/factories/{UserFactory, GuruFactory}.php`, `database/seeders/SuperAdminSeeder.php` (email huruf kecil), `database/seeders/Demo/SekolahDemoSeeder.php` (guru tanpa password, 1 guru nonaktif).
- Test yang diubah: `Auth/{LoginTest, ResetPasswordTest, SesiDanProfilTest, AksesSilangRoleTest}` (login password hanya Kepala Sekolah, guru ditolak dengan balasan identik dengan password salah, token guru diambil lewat login Google), `Guru/ManajemenGuruTest` (CRUD dan ubah status hanya Kepala Sekolah untuk lima endpoint, guru tanpa password, email unik tanpa membedakan huruf besar, ganti email melepas akun Google, nonaktif tanpa hapus, endpoint hapus/daftar/setujui/tolak 404), `MiddlewareAksesTest`, `Dashboard/DashboardTest`, `Kelas/KelasTest`, `Database/SeederTest`, `DokumentasiApiTest`, `Unit/EnumKontrakTest`, dan `Notifikasi/NotifikasiTest`, `FilterBooleanTest`, `Hardening/KesesuaianDokumentasiTest` (memakai notifikasi pendaftar PPDB sebagai contoh notifikasi).
- `storage/api-docs/api.json`: diekspor ulang. Path baru `/auth/staff/google`; `/auth/register-guru`, `/guru/{id}/setujui`, `/guru/{id}/tolak` hilang; skema berubah `GuruResource`, `SimpanGuruRequest`, `StatusAkun`, `JenisNotifikasi`, `LoginGoogleRequest` (baru), `RegistrasiGuruRequest` (hilang). 83 path lain hanya berubah di enum 403 (`ACCOUNT_PENDING`/`ACCOUNT_REJECTED` hilang).

Tambahan setelah review (reset tautan Google): `routes/api.php` (`POST /guru/{id}/reset-google`), `GuruController::resetGoogle`, `GuruService::resetGoogle()` (log `akun`/`google_direset`, semua token dicabut), `GuruResource` (`terhubung_google`), test di `Guru/ManajemenGuruTest` (Kepala Sekolah berhasil dengan log pelaku, guru dan wali 403 lewat dataset akses, guru belum terhubung 422, token lama `web` dan `mobile` ditolak 401 setelah reset (dicoba gagal dulu tanpa pencabutan token), setelah reset guru masuk dengan akun Google baru beremail sama yang sebelumnya ditolak) dan `DokumentasiApiTest`; `api.json` diekspor ulang (path baru, `GuruResource.terhubung_google` wajib). 731 test lulus di SQLite; Pint, PHPStan, `check:slop` bersih. Tidak ada migration, query berat, atau seeder baru, jadi tidak diulang ke MariaDB.

Dihapus: `app/Http/Controllers/Api/V1/Auth/RegistrasiGuruController.php`, `app/Http/Requests/Auth/RegistrasiGuruRequest.php`, `app/Notifications/{GuruBaruNotification, GuruDisetujuiNotification, GuruDitolakNotification}.php`, `tests/Feature/Auth/RegistrasiGuruTest.php`, `tests/Feature/Guru/PersetujuanGuruTest.php` (test status guru dipindah ke `ManajemenGuruTest`).

Data guru `pending` di database: dijadikan `nonaktif`, tidak dihapus. Dicoba di MariaDB 12.3.3 di atas data demo versi `main` (6 guru aktif, 2 guru `pending`, semua guru ber-password): setelah migrate, 2 akun pending menjadi `nonaktif` (id tercatat di log), 9 profil guru tetap ada, 0 guru ber-password, password Kepala Sekolah tetap, kolom persetujuan hilang. `migrate:rollback --step=3` lalu `migrate` lagi lancar (kolom dan foreign key `disetujui_oleh` kembali saat rollback). Data demo lalu diisi ulang dengan seeder baru.

Hasil pengecekan: 724 test lulus di SQLite (`--parallel`) dan di MariaDB 12.3.3; Pint, PHPStan, dan `check:slop` tanpa temuan. Uji manual lewat curl ke `php artisan serve` dengan `GOOGLE_CLIENT_ID` uji: token palsu dibalas 422 setelah kunci publik Google asli terunduh dan tersimpan di cache (2 kunci RS256), percobaan ke-11 dalam semenit dibalas 429 dengan `Retry-After`, login password guru demo ditolak dengan pesan umum, lupa password guru tidak mengirim apa pun, login password Kepala Sekolah dengan email huruf besar berhasil, `POST /guru` dengan `Wulan.Sari@Gmail.com` tersimpan huruf kecil dan email yang sama dengan huruf besar ditolak, `PATCH /guru/{id}/status` nonaktif berhasil, `DELETE /guru/{id}` dan `POST /auth/register-guru` 404. Login Google dengan ID token asli dari Google belum bisa dicoba karena belum ada Client ID OAuth; verifikasi token asli diuji dengan kunci RSA uji.

### Area `/mudarris` untuk guru dan Kepala Sekolah (branch `be/rute-mudarris`)

FE memisahkan area: wali murid di `/dashboard/...`, guru dan Kepala Sekolah di `/mudarris/...` (termasuk `/mudarris/login`, `/mudarris/daftar`, `/mudarris/lupa-password`, `/mudarris/reset-password`, `/mudarris/menunggu-persetujuan`). Diminta pemilik repo; Bagian A (A1, A6, A7) disesuaikan dan disalin identik ke `PROMPT_FE_TK.md`.

| Tempat | Penerima | Sebelum | Sesudah |
|---|---|---|---|
| `GuruDisetujuiNotification` (email) | guru | `/staff/login` | `/mudarris/login` |
| `ResetPasswordNotification` (email) | guru, Kepala Sekolah | `/reset-password?…` | `/mudarris/reset-password?…` |
| `KartuAkunService` (PDF) | wali murid | `/login` | tidak berubah |
| `url` notifikasi database | semua | `/dashboard/...` | `/mudarris/...` untuk Kepala Sekolah dan guru, `/dashboard/...` untuk wali |

- `app/Enums/Role.php`: `halamanLogin()` staff → `/mudarris/login`; `beranda()` baru (`/mudarris` atau `/dashboard`).
- `app/Notifications/NotifikasiDatabase.php`: `halaman($notifiable, $path)` membentuk `url` dari role penerima. Dipakai semua notifikasi yang punya `url` (tagihan, pembayaran masuk, rapor, pengumuman, PPDB, guru baru, tagihan tertunda, anak tertaut), jadi notifikasi yang dikirim ke beberapa role (rapor, pengumuman) otomatis benar per penerima.
- `app/Notifications/ResetPasswordNotification.php`: tautan `/mudarris/reset-password`.
- `app/Http/Resources/NotifikasiResource.php`, `storage/api-docs/api.json`: deskripsi field `url`. Bentuk respons tidak berubah.
- Notifikasi lama di database tetap berisi `/dashboard/...`; FE memetakan `/dashboard/*` milik staff ke `/mudarris/*` di `proxy.ts`, jadi tidak perlu migrasi data.
- Test yang diubah: `Ppdb/PendaftaranTest`, `Auth/RegistrasiGuruTest`, `Auth/ResetPasswordTest`, `Guru/PersetujuanGuruTest`, `Murid/KartuAkunTest`, `Notifikasi/NotifikasiTest`, `Keuangan/GenerateTagihanTest`, `Keuangan/PembayaranTest` (url petugas keuangan dan wali sekarang berbeda), `Rapor/AlurRaporTest` (url `rapor_diajukan` ke Kepala Sekolah dan `rapor_terbit` ke wali sekarang berbeda). Notifikasi ke wali tetap `/dashboard/...`.

Hasil pengecekan: 691 test lulus di SQLite (`--parallel`); Pint, PHPStan, dan `check:slop` tanpa temuan.

### Tautan login per role di email dan kartu akun (branch `be/tautan-login-per-role`)

FE sekarang punya `/login` (wali murid) dan `/staff/login` (guru dan Kepala Sekolah). Audit semua tautan ke FE yang dibentuk BE:

| Tempat | Penerima | Tautan |
|---|---|---|
| `GuruDisetujuiNotification` (email) | guru | `/login` → `/staff/login` |
| `KartuAkunService` (PDF kartu akun) | wali murid | `/login`, tidak berubah |
| `ResetPasswordNotification` (email) | guru, Kepala Sekolah | `/reset-password?token=…&email=…`, tidak berubah |
| `GuruDitolakNotification` (email) | guru | tanpa tautan |
| Field `url` notifikasi database | semua | path `/dashboard/...` relatif, tidak ada yang ke halaman login |

`POST /auth/reset-password` membalas JSON tanpa tautan; pengalihan ke halaman login setelah reset berhasil ditentukan FE (harus `/staff/login`, karena lupa password hanya untuk guru dan Kepala Sekolah).

- `app/Enums/Role.php`: `halamanLogin()` memetakan role ke path login FE (`super_admin`, `guru` → `/staff/login`; `wali_murid` → `/login`). Dipakai email persetujuan guru dan kartu akun, sehingga path login hanya ditulis di satu tempat.
- `app/Notifications/GuruDisetujuiNotification.php`, `app/Services/KartuAkunService.php`: memakai `Role::halamanLogin()`.
- Test: `Guru/PersetujuanGuruTest` membandingkan tautan email persetujuan persis dengan `http://localhost:3000/staff/login` (sebelumnya hanya awalan `/login`, jadi bug ini lolos; dicoba gagal dulu dengan notifikasi versi lama). `Murid/KartuAkunTest` memastikan kartu berisi `Masuk di: https://tkta8.test/login` dan tidak memuat `/staff/login`.

Kontrak API dan `api.json` tidak berubah.

Hasil pengecekan: 691 test lulus di SQLite (`--parallel`); Pint, PHPStan, dan `check:slop` tanpa temuan. Tidak dijalankan ke MariaDB karena tidak ada perubahan migration, query, atau seeder, dan tidak diuji lewat curl karena tidak ada endpoint yang berubah.

### Login staff dan wali murid terpisah (branch `be/login-terpisah`)

- `routes/api.php`: `POST /auth/staff/login` (`throttle:login-staff`) dan `POST /auth/wali/login` (`throttle:login-wali`) menggantikan `POST /auth/login` dan `POST /auth/login-wali`.
- `app/Http/Requests/Auth/LoginRequest.php` diganti nama menjadi `LoginStaffRequest.php`; `AuthController::login` menjadi `loginStaff`, `AuthService::loginEmail` menjadi `loginStaff`. Deskripsi OpenAPI kedua endpoint menyebut role di `user.role`, balasan role salah, dan batas percobaan.
- `app/Providers/AppServiceProvider.php`: limiter `login-staff` dan `login-wali` masing-masing berisi batas per akun + IP dan batas per IP.
- `app/Support/Scramble/ResponsErrorRouteExtension.php`: header `Retry-After` di respons 429.
- `app/Services/AuthService.php` (setelah review): akun yang tidak ditemukan, termasuk role yang bukan milik endpoint, atau tanpa password tetap melewati `Hash::check` terhadap hash palsu (`passwordCocok()`), supaya waktu respons akun ada dan tidak ada setara. Hash palsu dibuat sekali dengan `Hash::make` lalu disimpan di cache (`auth:hash-palsu:{driver}:{cost}`), karena membuatnya di setiap request justru membuat jalur akun tidak ada dua kali lebih lambat; cost di kunci membuat hash ikut dibuat ulang kalau `BCRYPT_ROUNDS` berubah. Hanya request pertama setelah cache kosong yang lebih lambat. Bentuk respons dan pesan tidak berubah. Test `tests/Feature/Auth/HashPalsuLoginTest.php` (baru) memastikan `Hash::check` terpanggil sekali dengan hash bcrypt ber-cost sama di empat jalur akun tidak ditemukan dan hash palsu dipakai ulang; durasi tidak diukur. Test ini dicoba gagal dulu dengan `AuthService` versi sebelumnya. Uji manual lewat curl ke `php artisan serve` dengan MariaDB lokal dan cache `database` (cost 12): email tidak terdaftar ±0,21 detik, password salah untuk akun yang ada ±0,22 detik; hash palsu tersimpan dengan kunci `auth:hash-palsu:bcrypt:12`.
- Test: `tests/Feature/Auth/AksesSilangRoleTest.php` (baru; token wali ke 14 endpoint staff, token guru dan Kepala Sekolah ke 4 endpoint wali, token guru ke 4 endpoint khusus Kepala Sekolah, semuanya 403 `FORBIDDEN`, token diambil lewat endpoint login baru; audit route login tanpa `role:`/`can:`). `LoginTest` dan `LoginWaliTest`: balasan role salah identik dengan password salah, batas per akun dengan header `Retry-After` dan pesan 429, batas per IP. `DokumentasiApiTest`: kedua endpoint dan header `Retry-After` di OpenAPI, path lama tidak ada. `RateLimitProxyTest` mengikuti batas staff 3. Path lama di test lain diganti.
- `storage/api-docs/api.json`: diekspor ulang. Selain header `Retry-After`, yang berubah hanya path login, deskripsinya, dan skema `LoginRequest` → `LoginStaffRequest` (dibandingkan per path dengan ekspor sebelumnya).
- `PROMPT_BE_TK.md`: A7 Auth, B4, B6.8, B7.

Hasil pengecekan: 686 test lulus di SQLite (`--parallel`), 691 setelah perbaikan timing; Pint, PHPStan, dan `check:slop` tanpa temuan. Tidak dijalankan ke MariaDB karena tidak ada perubahan migration, query, atau seeder. Uji manual lewat curl ke `php artisan serve`: 429 dengan `Retry-After: 60` pada percobaan ke-4 login staff (database lokal MariaDB); login guru dan wali wajib ganti password (`wajib_ganti_password: true`), guru `pending` (403 `ACCOUNT_PENDING`), dan path lama (404) ke database SQLite sementara berisi `DemoSeeder`, karena database MariaDB lokal belum diisi data demo dan tidak saya ubah.

### Perbaikan dokumentasi `PUT /kegiatan/{id}` dan `PUT /murid/{id}` (branch `be/fix-kegiatan`)

Laporan FE: `api.json` mewajibkan `kelas_id` di `PUT /kegiatan/{id}`, padahal backend menolaknya (422 di `kelas_id`). Penyebabnya, `POST` dan `PUT` memakai `SimpanKegiatanRequest` yang bercabang lewat `route('id')`; saat ekspor tidak ada route aktif, jadi Scramble selalu membaca aturan `POST` dan menulis satu skema untuk keduanya. Perilaku API tidak berubah.

- `app/Http/Requests/Kegiatan/PerbaruiKegiatanRequest.php` (baru): aturan `PUT` (`tanggal`, `judul` wajib; `tema`, `deskripsi` opsional). `kelas_id` dan `foto` tetap ditolak dengan pesan yang sama, tetapi disembunyikan dari OpenAPI lewat `@ignoreParam`.
- `SimpanKegiatanRequest` hanya untuk `POST`; `KegiatanKelasController::update` memakai request baru.
- `tests/Feature/DokumentasiApiTest.php`: body `PUT /kegiatan/{id}` bertipe `application/json` dengan field `tanggal, tema, judul, deskripsi` (wajib `tanggal`, `judul`), dan `POST /kegiatan` tetap multipart dengan `kelas_id` wajib dan `foto`. Dicoba gagal dulu sebelum perbaikan.
- `storage/api-docs/api.json`: diekspor ulang; skema baru `PerbaruiKegiatanRequest`, body `PUT /kegiatan/{id}` pindah dari `multipart/form-data` ke `application/json`.

Hasil pengecekan: 651 test lulus di SQLite (`--parallel`); Pint, PHPStan, dan `check:slop` tanpa temuan. Tidak dijalankan ke MariaDB karena tidak ada perubahan migration, query, atau seeder. Tidak diuji manual lewat curl; perilaku `PUT` sudah dicakup test `KegiatanKelasTest` yang ada.

Setelah disetujui pemilik repo, `SimpanMuridRequest` yang memakai pola yang sama ikut diperbaiki. Sebelumnya `api.json` menulis `status` sebagai string opsional tanpa enum di `POST /murid` dan `PUT /murid/{id}`, padahal `status` ditolak di `POST` dan wajib di `PUT`. Perilaku API tidak berubah.

- `app/Http/Requests/Murid/PerbaruiMuridRequest.php` (baru): turunan `SimpanMuridRequest` untuk `PUT` dengan `status` wajib (enum `StatusMurid`) dan `tanggal_keluar` (wajib kecuali status `aktif`, ditolak untuk `aktif`) beserta pesannya. Turunan dipilih supaya aturan data murid, `dataMurid()`, dan `foto()` tidak ditulis dua kali.
- `SimpanMuridRequest` hanya untuk `POST`: `status` dan `tanggal_keluar` tetap ditolak 422, tetapi disembunyikan dari OpenAPI lewat `@ignoreParam`. `MuridController::update` memakai request baru.
- Test: `DokumentasiApiTest` (body `PUT /murid/{id}` mewajibkan `status` dengan `$ref` ke enum `StatusMurid` dan memuat `tanggal_keluar`; body `POST /murid` tanpa keduanya), dicoba gagal dulu sebelum perbaikan. `Murid/ManajemenMuridTest` mendapat 2 test perilaku: `POST /murid` menolak `status` dan `tanggal_keluar`, `PUT /murid/{id}` tanpa `status` ditolak.
- `storage/api-docs/api.json`: diekspor ulang; skema baru `PerbaruiMuridRequest`, `SimpanMuridRequest` tanpa `status` dan `tanggal_keluar`. Keduanya tetap `multipart/form-data`.
- `CLAUDE.md`: aturan hemat pengujian dari pemilik repo, di-commit terpisah.

Hasil pengecekan setelah perbaikan murid: 654 test lulus di SQLite (`--parallel`); Pint, PHPStan, dan `check:slop` tanpa temuan. Tidak dijalankan ke MariaDB dan tidak diuji manual lewat curl, dengan alasan yang sama seperti di atas.

### Login wali dengan NIS (branch `be/login-nis`)

Tambahan setelah review: `WaliMuridService::sesuaikanPasswordAwal()` dipanggil `MuridService::perbarui()` saat `tanggal_lahir` berubah; pemeriksaan akun otomatis yang belum dipakai dipindah ke `akunOtomatisBelumDipakai()` dan dipakai bersama `lepasAkunOtomatisBelumDipakai()`. `MuridController::update` meneruskan Kepala Sekolah sebagai pelaku log. Test baru di `tests/Feature/Murid/AkunWaliOtomatisTest.php` (4 test; test pertama dicoba gagal dulu tanpa perbaikannya). `PROMPT_BE_TK.md` B6.8 dan B7; `api.json` diekspor ulang (hanya deskripsi `PUT /murid/{id}` yang berubah). Hasil: 650 test lulus di SQLite dan MariaDB 12.3.3; Pint, PHPStan, dan `check:slop` tanpa temuan; data demo diisi ulang.

Perubahan desain yang disetujui pemilik repo: login Google diganti login NIS anak + password, kode tautan diganti akun wali otomatis dan tambah anak, PPDB bisa tanpa login. Kontrak ditulis ke Bagian A `PROMPT_BE_TK.md` (A2, A3, A4, A6, A7) dan Bagian B (B1, B2, B6.2, B6.8, B6.11, B7, B8) serta glosarium C4 (baris Kode Tautan dihapus), lalu Bagian A disalin identik ke `PROMPT_FE_TK.md` di `main` repo FE (commit `1d8355c`). Keputusan detail ada di "Keputusan yang sudah diterapkan".

Migration baru (migration lama tidak diubah):

- `2026_09_27_200000_tambah_username_ke_users_table.php`: `users.username` (nullable unique), `users.wajib_ganti_password` (default false), `users.email` nullable.
- `2026_09_27_200001_hapus_google_id_dari_users_table.php`: hapus `users.google_id` beserta unique index-nya.
- `2026_09_27_200002_hapus_kode_tautan_dari_murid_table.php`: hapus `murid.kode_tautan` (beserta unique index) dan `kode_tautan_expired_at`.
- `2026_09_27_200003_ubah_wali_murid_id_pendaftaran_nullable.php`: `pendaftaran.wali_murid_id` nullable, foreign key tetap.

File baru:

- `app/Http/Middleware/EnsurePasswordDiganti.php` (alias `password.diganti`), `app/Http/Requests/Auth/LoginWaliRequest.php`, `app/Http/Requests/Wali/TambahAnakRequest.php`, `app/Http/Requests/Pendaftaran/StatusPendaftaranPublikRequest.php`.
- `app/Http/Resources/PendaftaranPublikResource.php`, `app/Services/KartuAkunService.php`, `resources/views/pdf/kartu-akun.blade.php`.
- Test: `tests/Feature/Auth/LoginWaliTest.php`, `Wali/TambahAnakTest.php`, `Murid/AkunWaliOtomatisTest.php`, `Murid/KartuAkunTest.php`, `WaliMurid/ResetPasswordWaliTest.php`.

File yang dihapus:

- `app/Services/{GoogleLoginService, GoogleIdTokenVerifier, KodeTautanService}.php`, `app/Http/Requests/Auth/LoginGoogleRequest.php`, `app/Http/Requests/Wali/TautkanAnakRequest.php`, `app/Exceptions/LayananBelumDikonfigurasiException.php`, `app/Console/Commands/BersihkanKodeTautanCommand.php`.
- Test: `tests/Feature/Auth/LoginGoogleTest.php`, `tests/Feature/Wali/TautkanAnakTest.php`. `tests/Feature/Murid/KodeTautanDanWaliTest.php` diganti nama menjadi `TautanWaliTest.php` tanpa test kode tautan.

File yang diubah:

- `app/Services/AuthService.php` (`loginWali()`, ganti password mematikan `wajib_ganti_password`), `WaliMuridService.php` (`buatAkunOtomatis()`, `lepasAkunOtomatisBelumDipakai()`, `tambahAnak()`, `resetPassword()`, profil dengan nama), `MuridService.php` (akun otomatis saat membuat murid, penonaktifan saat menghapus), `PendaftaranService.php` (pendaftaran tanpa wali, akun otomatis saat diterima, notifikasi hanya kalau ada akun, `cariUntukPublik()`).
- Controller: `Auth/AuthController` (`loginWali`, `google` dihapus), `Auth/ProfilController`, `Wali/AnakController` (`tambah`), `Wali/ProfilWaliController`, `WaliMurid/WaliMuridController` (`resetPassword`), `Murid/MuridController` (`kartuAkun`, `kodeTautan` dihapus), `Ppdb/PendaftaranController` (`storePublik`, `statusPublik`).
- Request dan Resource: `GantiPasswordRequest` (tanggal lahir anak ditolak), `LengkapiProfilWaliRequest` (`nama` dan `no_hp` wajib), `PerbaruiWaliMuridRequest` (keterangan), `UserResource`/`AkunResource` (`username`, `wajib_ganti_password`, `email` nullable), `MuridResource` (tanpa kode tautan), `MuridDetailResource` (`username` wali), `PendaftaranDetailResource` (`wali` nullable, `username` menggantikan `email`).
- Model: `User` (kolom baru, tanpa `google_id`), `Murid` (`passwordAwalWali()`, tanpa kode tautan), `WaliMurid` (cari username). `app/Enums/KodeError.php` (`PASSWORD_WAJIB_DIGANTI`), `app/Exceptions/ApiExceptionRenderer.php`, `app/Notifications/AnakTertautNotification.php` (keterangan).
- `app/Providers/AppServiceProvider.php`: limiter `login-wali`, `tambah-anak`, `pendaftaran-publik`, `status-pendaftaran`; `login-google` dan `tautkan-anak` dihapus. `bootstrap/app.php` (alias middleware), `routes/api.php` (grup route tanpa `password.diganti`, route baru dan yang dihapus), `routes/console.php` (jadwal kode tautan dihapus).
- `app/Support/Scramble/ResponsErrorRouteExtension.php` (403 `PASSWORD_WAJIB_DIGANTI`), `ApiErrorResponseExtension.php` (tanpa status khusus 503).
- `composer.json`/`composer.lock`: `google/apiclient` dilepas (ikut terlepas `google/apiclient-services`, `google/auth`, `firebase/php-jwt`, `psr/cache`) beserta skrip cleanup dan daftar layanan Google. `config/services.php` dan `.env.example` tanpa `GOOGLE_CLIENT_ID`. `lang/id/validation.php` (atribut `username`; `id_token` dan `kode` dihapus).
- Factory dan seeder: `UserFactory` (wali tanpa email dengan username, state `wajibGantiPassword()`), `MuridFactory` (tanpa kode tautan), `PendaftaranFactory` (state `publik()`), `SekolahDemoSeeder` (akun wali per murid), `PpdbDemoSeeder` (tiga pendaftar tanpa login), `KeuanganDemoSeeder` (transfer hanya dari akun yang sudah dipakai), `KomunikasiDemoSeeder` (teks pengumuman PPDB).
- Test yang disesuaikan: `Auth/{LoginTest, ResetPasswordTest, SesiDanProfilTest}`, `Database/{RelasiModelTest, SeederTest}`, `DokumentasiApiTest`, `Hardening/RateLimitProxyTest` (limiter login wali lewat server FE), `Murid/{AksesMuridTest, ManajemenMuridTest}`, `Ppdb/PendaftaranTest` (7 test PPDB tanpa login), `Wali/ProfilDanAnakWaliTest`, `Unit/EnumKontrakTest`.
- `PROMPT_BE_TK.md`, `storage/api-docs/api.json`, `dokumentasi.md`, `README.md`.

Hasil pengecekan: 646 test lulus di SQLite (`php artisan test --parallel`) dan di MariaDB 12.3.3 (`DB_CONNECTION=mariadb DB_DATABASE=TK_TA8 php artisan test`); Pint, PHPStan (`composer phpstan`), dan `check:slop` tanpa temuan. Keempat migration baru dijalankan di MariaDB 12.3.3 di atas data demo lama (akun Google dan kode tautan), di-rollback, lalu dijalankan lagi; hal yang sama dicoba di SQLite. Foreign key `pendaftaran.wali_murid_id` tetap ada di keduanya. Data demo diisi ulang (`migrate:fresh --seed` + `DemoSeeder`, sekitar 16 detik karena 61 password di-hash dengan `BCRYPT_ROUNDS=12`). Kartu akun dirender ke PNG dan diperiksa: satu halaman A6. `api.json` diekspor ulang: `/auth/google`, `/murid/{id}/kode-tautan`, dan `/wali/tautkan-anak` tidak ada lagi.

### Revisi setelah review audit dashboard (branch `be/revisi-audit`)

File baru:

- `app/Http/Resources/{TagihanDetailResource, RiwayatPembayaranResource, MuridDetailResource, KelasDetailResource, RaporDetailResource, PendaftaranDetailResource, WaliMuridDetailResource, GaleriAlbumDetailResource}.php`.

File yang dihapus:

- `database/migrations/2026_09_27_100000_ubah_unique_tagihan_periode_aktif.php` (lihat revisi nomor 1).

File yang diubah:

- `app/Services/TagihanService.php`: generate kembali menghitung tagihan dibatalkan sebagai sudah ada; `aktifkan()`. `Keuangan/TagihanController` (`aktifkan`, `show` memakai `TagihanDetailResource`), `routes/api.php` (`POST /tagihan/{id}/aktifkan`).
- Resource: `TagihanResource`, `PembayaranResource`, `MuridResource`, `KelasResource`, `RaporResource`, `PendaftaranResource`, `WaliMuridResource`, `GaleriAlbumResource`, `GuruResource`, `JenisTagihanResource`, `KeringananResource`, `KegiatanKelasResource`, `PengumumanResource`, `AnakWaliResource` (relasi tanpa `whenLoaded`, bentuk detail dipindah ke kelas turunan).
- Controller yang membalas bentuk detail: `Murid/MuridController`, `Kelas/KelasController`, `Kelas/PenempatanMuridController`, `Galeri/GaleriController`, `Publik/PublikController`, `WaliMurid/WaliMuridController` (`ubahStatus` memuat jumlah anak), `Rapor/RaporController`, `Ppdb/PendaftaranController`.
- `app/Services/PengaturanService.php` (`lengkapiFieldItem()`), `Publik/PublikController` (`@response` tanpa field opsional).
- Test: `tests/Pest.php` (`catatFieldSelaluAda()`), `Hardening/KesesuaianDokumentasiTest` (field yang selalu ada harus wajib), `DokumentasiApiTest` (skema detail, field wajib, field opsional hanya yang bergantung role), `Keuangan/GenerateTagihanTest` (generate melewati tagihan dibatalkan, unique termasuk yang dibatalkan), `Keuangan/TagihanSekaliDanPembatalanTest` (5 test aktifkan).
- `PROMPT_BE_TK.md` (Bagian A; B6.1, B7), `storage/api-docs/api.json`, `dokumentasi.md`.

Hasil pengecekan: 632 test lulus di SQLite (`--parallel`) dan MariaDB 12.3.3; Pint, PHPStan, dan `check:slop` tanpa temuan. Data demo diisi ulang (`migrate:fresh --seed` + `DemoSeeder`). `api.json` diekspor ulang: tidak ada `allOf`.

### Revisi audit dashboard FE Fase 3 (branch `be/revisi-audit`)

Laporan FE setelah Fase 3 (audit data dashboard). Kontrak ditulis ke Bagian A `PROMPT_BE_TK.md` dan disalin identik ke `PROMPT_FE_TK.md` (commit `5e1a44d` di `main` repo FE). Keputusan detail ada di "Keputusan yang sudah diterapkan".

File baru:

- `database/migrations/2026_09_27_100000_ubah_unique_tagihan_periode_aktif.php` (dihapus lagi setelah review): kolom virtual `periode_aktif` dan unique (murid_id, jenis_tagihan_id, periode_aktif) menggantikan unique (murid_id, jenis_tagihan_id, periode). Unique baru dibuat sebelum yang lama dihapus karena MySQL/MariaDB memakainya untuk foreign key `murid_id`. Dicoba `migrate`, `migrate:rollback --step=1`, dan `migrate` lagi di MariaDB 12.3.3 dan SQLite.
- `app/Enums/NadaInfo.php`.
- `app/Http/Requests/Tagihan/PerbaruiTagihanRequest.php`, `Kegiatan/PerbaruiFotoKegiatanRequest.php`, `Murid/UbahTautanWaliRequest.php`, `WaliMurid/PerbaruiWaliMuridRequest.php`.
- `app/Notifications/RaporDitarikNotification.php`.
- Test: `tests/Feature/Keuangan/UbahTagihanTest.php`, `tests/Feature/FilterBooleanTest.php`.

File yang diubah:

- `app/Services/TagihanService.php`: `perbarui()`; generate tidak menghitung tagihan yang dibatalkan sebagai sudah ada; pemeriksaan lunas/dibatalkan/menunggu dipakai bersama dengan pembatalan (`pastikanBisaDiubah()`). `Keuangan/TagihanController` (`update`).
- `app/Services/PengaturanService.php`: aturan `beranda.info_wali`, `infoWali()`. `DashboardService`: `info_sekolah` untuk wali. `DaftarPengaturanRequest`, `PengaturanController`: grup `beranda`.
- `app/Services/RaporService.php`: `isi()` menerima pengubah (guru pembuat atau Kepala Sekolah), `tarik()`. `RaporPolicy::isi()`, `RaporController` (`update`, `tarik`), `RaporRevisiNotification` (`catatanTanpaTitik()` dipakai bersama).
- `app/Services/MuridService.php` (`ubahTautanWali()`), `MuridController` (`ubahWali`).
- `app/Services/WaliMuridService.php` (`perbarui()`, simpan sebagian), `WaliMuridController` (`update`), `ProfilWaliController`, `LengkapiProfilWaliRequest` (semua field `sometimes`), `UserResource` (`nik`, `alamat`, `pekerjaan`).
- `KegiatanKelasController` (`perbaruiFoto`).
- `app/Http/Requests/Concerns/MemvalidasiDaftar.php` (`normalkanFilterBoolean()`), dipakai `DaftarNotifikasiRequest`, `DaftarPengumumanRequest`, `DaftarGaleriRequest`, `DaftarJenisTagihanRequest`; keterangan filter di `NotifikasiController` dan `PengumumanController`.
- `app/Providers/AppServiceProvider.php`: `Scramble::configure()->withoutEagerLoadAnalysis()`.
- `routes/api.php`: lima route baru.
- `database/factories/UserFactory.php`, `database/seeders/PengaturanSeeder.php` (`beranda.info_wali`), `database/seeders/Demo/WebsiteDemoSeeder.php` (banner demo), `lang/id/validation.php` (`current_password`: "Password salah."), `scripts/check-slop.sh` (faker email dan "kata sandi").
- Test yang ditambah atau disesuaikan: `DokumentasiApiTest` (tidak ada `allOf` berisi objek kosong, item array `$ref` langsung, `info_sekolah`), `Dashboard/DashboardTest`, `Pengaturan/PengaturanTest`, `Database/SeederTest` (25 kunci, banner demo, semua email `.test`), `Keuangan/GenerateTagihanTest` (generate ulang dan unique di database), `Kegiatan/KegiatanKelasTest`, `Rapor/AlurRaporTest` (Kepala Sekolah mengisi draft kini 422, perbaikan saat diajukan, tarik), `Murid/KodeTautanDanWaliTest`, `Wali/ProfilDanAnakWaliTest` (onboarding sebagian menggantikan test "mewajibkan semua field"), `WaliMurid/ManajemenWaliMuridTest`, `Auth/SesiDanProfilTest`, `Unit/EnumKontrakTest`.
- `PROMPT_BE_TK.md` (Bagian A; B6.1, B6.9, B7; glosarium C4), `storage/api-docs/api.json`, `dokumentasi.md`.

Hasil pengecekan: 624 test lulus di SQLite (`php artisan test --parallel`) dan di MariaDB 12.3.3 (`DB_CONNECTION=mariadb DB_DATABASE=TK_TA8 php artisan test`); Pint, PHPStan (`composer phpstan`), dan `check:slop` tanpa temuan. Test baru untuk poin 8 dan pengecekan `check:slop` baru dicoba gagal dulu tanpa perbaikannya. Data demo diisi ulang (`migrate:fresh --seed` + `DemoSeeder`) di MariaDB; semua email demo berdomain `.test` kecuali akun Kepala Sekolah dari `.env`. `api.json` diekspor ulang.

### Perbaikan OpenAPI (branch `be/fix-openapi`)

Laporan FE: tipe di `api.json` tidak sesuai respons. Respons JSON tidak berubah; yang diubah hanya informasi tipe untuk Scramble.

- `app/Support/ApiResponse.php`: `meta` paginasi (`current_page`, `per_page`, `total`, `last_page`) di-cast `int`, karena Scramble tidak membaca anotasi `@var` paginator dan menulis keempatnya sebagai string di 18 endpoint berpaginasi.
- `app/Http/Controllers/Api/V1/Publik/PublikController.php`: `@response` untuk `GET /public/profil` berisi 16 kunci pengaturan grup `profil` dan `landing` beserta pasangan `*_url`. Field opsional item `landing.*` (misalnya `deskripsi`, `gambar`) ditandai opsional karena tidak ada kalau tidak dikirim saat `PUT /pengaturan`.
- `app/Http/Resources/{AnakWaliResource, MuridResource, TagihanResource}.php`: anotasi bentuk `kelas` (`id` integer). Ditemukan juga lewat test baru: `MuridResource.wali[]` (`hubungan` enum, `is_kontak_utama` boolean, `tertaut_at` date-time) dan `TagihanResource.rekening` (sebelumnya tertulis `null`).
- `tests/Pest.php`: helper `selisihDenganSkema()` dan `skemaSukses()` untuk mencocokkan respons JSON dengan skema OpenAPI (tipe, field wajib, field yang tidak terdokumentasi).
- `tests/Feature/DokumentasiApiTest.php`: meta angka di semua endpoint berpaginasi, bentuk dan respons `GET /public/profil`, `kelas.id` integer, dan respons `GET /wali/anak` serta `GET /murid/{id}` cocok dengan skema.
- `tests/Feature/Hardening/KesesuaianDokumentasiTest.php` (baru): dengan data demo, respons setiap endpoint GET untuk lima jenis pengguna (publik, Kepala Sekolah, guru, bendahara, wali) dicocokkan dengan dokumentasi; lebih dari 100 kombinasi diperiksa dan semuanya cocok.
- `storage/api-docs/api.json`: diekspor ulang.

Hasil pengecekan: 559 test lulus di SQLite dan MariaDB 12.3.3; Pint, PHPStan, dan `check:slop` tanpa temuan.

### Fase 8

File baru:

- `app/Support/Jangkauan.php`: pemeriksaan jangkauan data untuk Policy `view` yang hanya membalas 404.
- `app/Support/Scramble/ResponsFileExtension.php`: membuang `application/json` kosong di respons file.
- `config/trustedproxy.php`: `TRUSTED_PROXIES`.
- Test: `tests/Feature/Hardening/{AuditQueryTest, RateLimitTest, TrustedProxyTest}.php`.

File yang diubah:

- `app/Providers/AppServiceProvider.php`: limiter `api` 120/menit.
- `routes/api.php`: `throttle:api` di grup publik, auth tanpa login, dan grup login; grup `/public` dipindah ke akhir file.
- Controller `Keuangan/TagihanController`, `Kegiatan/KegiatanKelasController`, `Murid/MuridController`, `Ppdb/PendaftaranController`, `Kelas/KelasController`, `Rapor/RaporController`, `Pengumuman/PengumumanController`: `Jangkauan::pastikanTerlihat()`. `Keuangan/PembayaranController`: `@throws AuthorizationException` untuk detail, bukti, dan kwitansi. `MediaController`: atribut respons file.
- `app/Http/Resources/{AkunResource, AnakWaliResource, GaleriAlbumResource, GuruPublikResource, GuruResource, KelasResource, MuridResource, RaporResource, UserResource}.php`: anotasi `@var string|null` untuk `*_url`.
- `app/Http/Requests/Pengaturan/SimpanPengaturanRequest.php`: tipe `items` untuk OpenAPI.
- `config/scramble.php`, `.env.example` (`TRUSTED_PROXIES`), `tests/Feature/DokumentasiApiTest.php` (respons file, 403, tipe bertingkat, url nullable), `README.md`, `storage/api-docs/api.json`, `dokumentasi.md`.

Tambahan setelah review Fase 8: `tests/Feature/Hardening/RateLimitProxyTest.php` (4 test) memastikan limiter `api`, `login`, dan `login-google` memakai IP klien dari `X-Forwarded-For` untuk request dari server FE yang ada di `TRUSTED_PROXIES`, dan mengabaikan header itu dari sumber lain. `config/trustedproxy.php` dan bagian deploy di dokumen ini mencatat bahwa `TRUSTED_PROXIES` wajib berisi IP server FE. Tidak ada perubahan kode aplikasi. Total 554 test.

Hasil pengecekan: 550 test lulus di SQLite dan di MariaDB 12.3.3; Pint, PHPStan (`composer phpstan`), dan `check:slop` tanpa temuan. `api.json` diekspor ulang dan diperiksa dengan skrip: tidak ada field tanpa tipe, tidak ada array bertingkat bertipe `string`, respons file hanya bertipe file.

Verifikasi di MariaDB dengan data demo:

- Queue worker sungguhan: `tagihan:generate --periode=2026-10` (60 tagihan) dan `POST /pengumuman` target semua lewat `php artisan serve` menghasilkan 57 job. `php artisan queue:work --stop-when-empty` memproses semuanya tanpa `failed_jobs`; tabel `notifications` berisi 56 `tagihan_baru` dan 53 `pengumuman_baru` (6 guru + 47 wali; job pengumuman mengirim per potongan di dalam satu job).
- Scheduler: laptop tidak punya `faketime`, jadi `schedule:run` dijalankan lewat skrip kecil (tidak di-commit) yang memalsukan jam scheduler dengan `Carbon::setTestNow`: 1 Oktober 2026 00:10 menjalankan `tagihan:generate`, 00:30 `tagihan:tandai-terlambat`, 01:00 `kode-tautan:bersihkan`, 07:00 `tagihan:pengingat`, dan 09:00 tidak ada jadwal. Keempatnya selesai dengan exit 0. Karena command dijalankan scheduler sebagai proses terpisah dengan jam sistem (27 September), keempat command juga dijalankan langsung: generate September 0 dibuat 60 sudah ada, terlambat 0, pengingat 0, kode tautan 0.
- Data demo diisi ulang setelah verifikasi.

### Revisi setelah review Fase 6–7

- `app/Http/Requests/Rapor/BuatRaporRequest.php`, `app/Services/RaporService.php`: Kepala Sekolah membuat rapor hanya untuk kelas yang dia ampu.
- `app/Http/Controllers/Api/V1/Galeri/GaleriController.php` (`show`), `routes/api.php`: `GET /galeri-album/{id}`; daftar album tanpa foto.
- `app/Services/PendaftaranService.php`: NIK dobel dicek terhadap pendaftaran selain ditolak dan data murid.
- `composer.json`: script `phpstan`.
- `PROMPT_BE_TK.md` (Bagian A, B6.11), `../TK_TA8_FE/PROMPT_FE_TK.md` (Bagian A, di-push ke `main` repo FE).
- Test: `Rapor/AlurRaporTest` (1 baru, 1 disesuaikan), `Galeri/GaleriTest` (1 baru, 1 disesuaikan), `Ppdb/PendaftaranTest` (3 baru menggantikan 1).

### Fase 7

File baru:

- `app/Http/Controllers/Api/V1/Pengaturan/PengaturanController.php`, `Galeri/GaleriController.php`, `Publik/PublikController.php`, `Ppdb/PendaftaranController.php`, `Dashboard/DashboardController.php`, `LogAktivitas/LogAktivitasController.php`.
- `app/Http/Requests/HalamanRequest.php`, `Pengaturan/{DaftarPengaturanRequest, SimpanPengaturanRequest, UnggahGambarPengaturanRequest}.php`, `Galeri/{DaftarGaleriRequest, SimpanAlbumRequest, TambahFotoGaleriRequest, PerbaruiFotoGaleriRequest}.php`, `Pendaftaran/{DaftarPendaftaranRequest, BuatPendaftaranRequest, TerimaPendaftaranRequest}.php`, `Dashboard/DashboardRequest.php`, `LogAktivitas/DaftarLogAktivitasRequest.php`.
- `app/Http/Resources/{GaleriAlbumResource, PengumumanPublikResource, GuruPublikResource, PendaftaranResource, LogAktivitasResource}.php`.
- `app/Policies/PendaftaranPolicy.php`.
- `app/Services/{GaleriService, PendaftaranService, DashboardService}.php`.
- `app/Notifications/{PendaftaranBaruNotification, PendaftaranDiprosesNotification}.php`.
- `app/Support/SlugUnik.php`.
- Test: `tests/Feature/Pengaturan/PengaturanTest.php`, `Galeri/GaleriTest.php`, `Publik/LandingPublikTest.php`, `Ppdb/PendaftaranTest.php`, `Dashboard/DashboardTest.php`, `LogAktivitas/LogAktivitasTest.php`.

File yang diubah:

- `routes/api.php`: 26 operasi Fase 7, grup `/public` tanpa login.
- `app/Services/PengaturanService.php`: ditulis ulang (cache, `untukRespons()`, `simpan()`, `aturan()` per kunci). `app/Models/Pengaturan.php`: event `saved`/`deleted` membuang cache.
- `app/Services/MediaService.php` (`aturanDokumen()`, `simpanDokumen()` untuk gambar/PDF, `salinPrivat()`), `MuridService.php` (`buatDenganFotoTersimpan()`, `FOLDER_FOTO` publik), `PengumumanService.php` (slug lewat `SlugUnik`).
- `app/Models/GaleriAlbum.php` (`fotoPertama()`).
- `tests/Feature/DokumentasiApiTest.php` (endpoint publik tanpa auth, dashboard tiga bentuk).
- `storage/api-docs/api.json`, `dokumentasi.md`.

Hasil pengecekan: 537 test lulus di SQLite dan di MariaDB 12.3.3; Pint, PHPStan, dan `check:slop` tanpa temuan. Data demo diisi ulang lalu dicoba lewat `php artisan serve`: dashboard ketiga role, `/public/*`, daftar PPDB, dan pendaftaran PPDB sungguhan lewat `curl` multipart dengan akta berupa PDF asli (tersimpan `.pdf`, tersaji `application/pdf` lewat signed URL).

### Fase 6

File baru:

- `app/Enums/JenisNotifikasi.php`.
- `app/Http/Controllers/Api/V1/Notifikasi/NotifikasiController.php`, `Agenda/AgendaController.php`, `Kegiatan/KegiatanKelasController.php`, `Rapor/{ElemenPenilaianController, RaporController}.php`, `Pengumuman/PengumumanController.php`.
- `app/Http/Requests/Notifikasi/DaftarNotifikasiRequest.php`, `Agenda/{DaftarAgendaRequest, SimpanAgendaRequest}.php`, `ElemenPenilaian/SimpanElemenPenilaianRequest.php`, `Kegiatan/{DaftarKegiatanRequest, SimpanKegiatanRequest, TambahFotoKegiatanRequest}.php`, `Rapor/{DaftarRaporRequest, BuatRaporRequest, IsiRaporRequest, FotoRaporRequest, CatatanRevisiRequest}.php`, `Pengumuman/{DaftarPengumumanRequest, SimpanPengumumanRequest}.php`.
- `app/Http/Resources/{NotifikasiResource, AgendaResource, ElemenPenilaianResource, KegiatanKelasResource, RaporResource, PengumumanResource}.php`.
- `app/Policies/{KegiatanKelasPolicy, RaporPolicy, PengumumanPolicy}.php`.
- `app/Services/{ElemenPenilaianService, KegiatanKelasService, RaporService, RaporPdfService, PengumumanService}.php`.
- `app/Jobs/KirimNotifikasiPengumuman.php`: mengirim `pengumuman_baru` per 200 penerima di dalam satu job antrean.
- `app/Notifications/{NotifikasiRapor, RaporDiajukanNotification, RaporRevisiNotification, RaporTerbitNotification, PengumumanBaruNotification}.php`.
- `resources/views/pdf/rapor.blade.php`, `resources/views/pdf/bagian/kop.blade.php`.
- Test: `tests/Feature/Notifikasi/NotifikasiTest.php`, `Agenda/AgendaTest.php`, `Kegiatan/KegiatanKelasTest.php`, `Rapor/{ElemenPenilaianTest, AlurRaporTest, AksesRaporTest}.php`, `Pengumuman/PengumumanTest.php`.

File yang diubah:

- `routes/api.php`: 31 operasi Fase 6; pola angka untuk `detail_id`; `{id}` notifikasi memakai `whereUuid`.
- `app/Notifications/*`: `jenis()` mengembalikan `JenisNotifikasi`.
- `app/Models/User.php` (`profilGuru()`), `Agenda.php` (`scopeBerlangsungDi`).
- `app/Services/PengaturanService.php` (`kopSekolah()`, dipindah dari `KwitansiService`), `KwitansiService.php`, `resources/views/pdf/kwitansi.blade.php` (memakai partial kop).
- `tests/Unit/EnumKontrakTest.php` (JenisNotifikasi), `tests/Feature/DokumentasiApiTest.php` (jenis notifikasi enum, rapor PDF).
- `storage/api-docs/api.json`, `dokumentasi.md`.

Hasil pengecekan: 473 test lulus di SQLite dan di MariaDB 12.3.3; Pint, PHPStan (level 6), dan `check:slop` tanpa temuan. Data demo diisi ulang (`migrate:fresh --seed` + `DemoSeeder`) lalu dicoba lewat `php artisan serve`: guru `sri.wahyuni` melihat rapor TK B1 dan mengunduh rapor PDF terbit (satu halaman A4, sekitar 25 KB, dicek visual).

PHPStan: di laptop (PHP CLI `memory_limit` 128M) worker paralel PHPStan kehabisan memori, jadi dijalankan dengan `./vendor/bin/phpstan analyse --memory-limit=1G`.

### Revisi setelah review Fase 4–5

Dikerjakan di branch `be/fase-6-8`. Branch ini dibuat dari `main` (Fase 3), jadi lebih dulu di-fast-forward ke `be/fase-4-5` supaya pekerjaan Fase 4–5 ikut.

- `app/Services/KelasService.php`, `Kelas/PenempatanMuridController.php`: `keluarkanMurid()` menolak murid yang sudah punya rapor di kelas itu.
- `app/Exceptions/PeriodeDiLuarTahunAjaranException.php` (baru, turunan `BusinessRuleException`): dilempar `TagihanService::generateBulanan()` untuk bulan di luar tahun ajaran aktif atau saat belum ada tahun ajaran aktif; membawa periode dan nama tahun ajaran.
- `app/Notifications/TagihanTertundaNotification.php` (baru), `app/Console/Commands/GenerateTagihanCommand.php`: notifikasi `tagihan_tertunda` ke Kepala Sekolah aktif.
- `app/Http/Requests/Pembayaran/BayarTagihanRequest.php`, `app/Services/PembayaranService.php` (`catatTunai()` diganti `catatOlehPetugas()`, penyimpanan bukti bersama di `simpanDenganBukti()`), `Keuangan/PembayaranController.php`, `app/Policies/TagihanPolicy.php`: petugas keuangan mencatat transfer.
- `app/Notifications/PembayaranMasukNotification.php`: url ke `/dashboard/tagihan/{tagihan_id}`.
- `PROMPT_BE_TK.md` (Bagian A dan B6), `../TK_TA8_FE/PROMPT_FE_TK.md` (Bagian A; commit lokal di `main` repo FE, belum di-push). Bagian B FE (tabel route `/dashboard/pembayaran` masih menulis "catat tunai") tidak diubah.
- Test: `Kelas/PenempatanMuridTest` (2), `Keuangan/GenerateTagihanTest` (3), `Keuangan/PembayaranTest` (5 baru, 1 diganti, 1 untuk url). Total 405 test.

### Fase 5

File baru:

- `app/Http/Controllers/Api/V1/Keuangan/{JenisTagihanController, KeringananController, PembayaranController, LaporanController}.php`.
- `app/Http/Requests/AlasanRequest.php`, `JenisTagihan/{DaftarJenisTagihanRequest, SimpanJenisTagihanRequest}.php`, `Keringanan/{DaftarKeringananRequest, SimpanKeringananRequest}.php`, `Tagihan/{BuatTagihanSekaliRequest, GenerateTagihanRequest}.php`, `Pembayaran/{BayarTagihanRequest, DaftarPembayaranRequest}.php`, `Laporan/{LaporanKeuanganRequest, LaporanTunggakanRequest}.php`.
- `app/Http/Resources/{JenisTagihanResource, KeringananResource}.php`.
- `app/Services/{TagihanService, JatuhTempoTagihanService, PembayaranService, KwitansiService, LaporanKeuanganService, JenisTagihanService, KeringananService}.php`.
- `app/Policies/PembayaranPolicy.php`.
- `app/Notifications/{NotifikasiTagihan, TagihanBaruNotification, PengingatTagihanNotification, TagihanTerlambatNotification, PembayaranMasukNotification, PembayaranDiterimaNotification, PembayaranDitolakNotification}.php`.
- `app/Console/Commands/{GenerateTagihanCommand, TandaiTagihanTerlambatCommand, PengingatTagihanCommand}.php`.
- `app/Exports/{LaporanKeuanganExport, TagihanSheet, PembayaranSheet}.php`.
- `app/Support/{NomorUrut, Rupiah}.php`.
- `resources/views/pdf/kwitansi.blade.php`.
- Test: `tests/Feature/Keuangan/{GenerateTagihanTest, TagihanSekaliDanPembatalanTest, PembayaranTest, JatuhTempoTagihanTest, JenisTagihanDanKeringananTest, LaporanKeuanganTest}.php`.

File yang diubah:

- `routes/api.php`: 20 operasi Fase 5; grup `can:kelola-keuangan`.
- `routes/console.php`: jadwal tiga command tagihan.
- `app/Http/Controllers/Api/V1/Tagihan/TagihanController.php` → `Keuangan/TagihanController.php`: ditambah `store`, `generate`, `batalkan`.
- `app/Http/Controllers/Api/V1/Guru/GuruController.php`: memakai `AlasanRequest`; `app/Http/Requests/Guru/TolakGuruRequest.php` dihapus.
- `app/Policies/TagihanPolicy.php`: `bayar()`.
- `app/Models/Tagihan.php` (`label()`), `User.php` (`scopePetugasKeuanganAktif`).
- `app/Services/MediaService.php` (`responsPrivat()`), `MuridService.php` (NIS lewat `NomorUrut`).
- `app/Support/Scramble/ResponsErrorRouteExtension.php`: middleware `can:` didokumentasikan sebagai 403 `FORBIDDEN`.
- `database/seeders/Demo/KeuanganDemoSeeder.php`: nomor INV/PAY dan potongan lewat service.
- `lang/id/validation.php`: nama atribut field Fase 5.
- `phpunit.xml`: `memory_limit=512M`.
- `storage/api-docs/api.json`, `dokumentasi.md`.

Hasil pengecekan: 395 test lulus di SQLite dan di MariaDB 12.3.3; Pint, PHPStan, dan `check:slop` tanpa temuan. Dicoba juga lewat `php artisan serve` dengan data demo: wali mengunggah bukti (JPEG asli), bendahara `siti.rahmawati` menerima, kwitansi PDF terunduh (satu halaman A5, sekitar 24 KB, dicek visual), bukti tersaji `image/jpeg`, laporan dan tunggakan sesuai data demo, ekspor `.xlsx` berisi dua sheet. `schedule:list` menampilkan empat jadwal, dan ketiga command tagihan jalan dengan `--dry-run` di data demo.

### Fase 4

File baru:

- `app/Policies/{KelasPolicy, MuridPolicy, TagihanPolicy}.php`: otorisasi per data, di luar jangkauan dibalas 404.
- `app/Http/Controllers/Api/V1/TahunAjaran/TahunAjaranController.php`, `Kelas/{KelasController, PenempatanMuridController}.php`, `Murid/MuridController.php`, `Tagihan/TagihanController.php`.
- `app/Http/Requests/TahunAjaran/{DaftarTahunAjaranRequest, SimpanTahunAjaranRequest}.php`, `Kelas/{DaftarKelasRequest, SimpanKelasRequest, TempatkanMuridRequest, KenaikanKelasRequest}.php`, `Murid/{DaftarMuridRequest, SimpanMuridRequest}.php`, `Tagihan/DaftarTagihanRequest.php`.
- `app/Http/Resources/{TahunAjaranResource, KelasResource, MuridResource, TagihanResource, PembayaranResource}.php`.
- `app/Services/{TahunAjaranService, KelasService, KenaikanKelasService, MuridService, PengaturanService}.php`.
- `app/Console/Commands/BersihkanKodeTautanCommand.php`: `kode-tautan:bersihkan [--dry-run]`.
- Test: `tests/Feature/TahunAjaran/TahunAjaranTest.php`, `Kelas/{KelasTest, PenempatanMuridTest, KenaikanKelasTest}.php`, `Murid/{AksesMuridTest, ManajemenMuridTest, KodeTautanDanWaliTest}.php`, `Tagihan/AksesTagihanTest.php`.

File yang diubah:

- `routes/api.php`: 21 operasi Fase 4; pola angka untuk parameter `murid_id` dan `wali_murid_id`.
- `routes/console.php`: jadwal `kode-tautan:bersihkan` harian 01:00.
- `app/Models/Kelas.php` (`muridAktif()`, `muatDetail()`, `KAPASITAS_BAWAAN`), `Murid.php` (`scopeCari`).
- `app/Services/KodeTautanService.php`: `buat()` dan `bersihkanKedaluwarsa()`.
- `database/seeders/Demo/SekolahDemoSeeder.php`: kode tautan demo dibuat lewat `KodeTautanService::buat()`.
- `lang/id/validation.php`: nama atribut field Fase 4.
- `tests/Feature/DokumentasiApiTest.php`: 404 terdokumentasi untuk detail murid, kelas, dan tagihan.
- `storage/api-docs/api.json`, `dokumentasi.md`.

Hasil pengecekan: 301 test lulus di SQLite dan di MariaDB 12.3.3; Pint, PHPStan, dan `check:slop` tanpa temuan. Endpoint baru juga dicoba lewat `php artisan serve` dengan data demo (guru `nur.aini` hanya melihat TK A1 beserta 15 murid dan 60 tagihannya, kelas lain dibalas 404; wali hanya melihat anaknya).

### Fase 0

- `PROMPT_BE_TK.md`: spesifikasi proyek, lalu diperbarui dengan perubahan yang disetujui (lihat "Perubahan dari spesifikasi awal").
- `CLAUDE.md`: aturan kerja agent (baca spesifikasi dan dokumentasi, satu fase per sesi, patuhi Bagian C).

### Fase 3

Revisi setelah laporan Fase 3:

- `app/Exceptions/LayananBelumDikonfigurasiException.php` (baru): `POST /auth/google` dengan `GOOGLE_CLIENT_ID` kosong membalas 503 `SERVER_ERROR` "Login Google belum dikonfigurasi. Hubungi pihak sekolah." (sebelumnya 500); penyebabnya tetap tercatat di log.
- `app/Services/GoogleIdTokenVerifier.php`, `GoogleLoginService.php`, `app/Exceptions/ApiExceptionRenderer.php`: melempar dan merender exception itu.
- `app/Support/Scramble/{ApiErrorResponseExtension, ResponsErrorRouteExtension, SkemaErrorA7}.php`: respons 503 terdokumentasi di `POST /auth/google`; status respons error bisa berbeda dari status bawaan kodenya.
- `tests/Feature/Auth/LoginGoogleTest.php`, `tests/Feature/DokumentasiApiTest.php`: test respons 503, isi log, dan dokumentasinya.
- `.env.example` sudah memakai `MAIL_MAILER=log`; tidak diubah.
- `dokumentasi.md`: bagian "Serah terima ke lingkungan lokal"; migration, seeder, dan test diverifikasi di MariaDB 10.11.14.
- `storage/api-docs/api.json`: diekspor ulang.

File baru:

- `app/Http/Controllers/Api/V1/Auth/{AuthController, RegistrasiGuruController, ResetPasswordController, ProfilController}.php`, `Guru/GuruController.php`, `WaliMurid/WaliMuridController.php`, `Wali/{ProfilWaliController, AnakController}.php`, `MediaController.php`.
- `app/Http/Requests/Auth/*` (7 request), `Guru/{DaftarGuruRequest, SimpanGuruRequest, TolakGuruRequest}.php`, `WaliMurid/DaftarWaliMuridRequest.php`, `Wali/{LengkapiProfilWaliRequest, TautkanAnakRequest}.php`, `UbahStatusAkunRequest.php`, `Concerns/MemvalidasiDaftar.php` (aturan `page`, `per_page`, `search`, `sort`).
- `app/Http/Resources/{UserResource, AkunResource, GuruResource, WaliMuridResource, AnakWaliResource}.php`.
- `app/Services/{AuthService, GoogleIdTokenVerifier, GoogleLoginService, GuruService, WaliMuridService, KodeTautanService, MediaService}.php`.
- `app/Notifications/{NotifikasiDatabase, GuruBaruNotification, AnakTertautNotification, GuruDisetujuiNotification, GuruDitolakNotification, ResetPasswordNotification}.php`.
- `app/Exceptions/AksesAkunDitolakException.php`, `app/Enums/Perangkat.php`, `app/Rules/NomorHp.php`.
- `app/Support/Scramble/{ResponsErrorRouteExtension, SkemaErrorA7}.php`.
- `lang/id.json`.
- Test: `tests/Feature/Auth/{LoginTest, LoginGoogleTest, RegistrasiGuruTest, ResetPasswordTest, SesiDanProfilTest}.php`, `Guru/{ManajemenGuruTest, PersetujuanGuruTest}.php`, `WaliMurid/ManajemenWaliMuridTest.php`, `Wali/{TautkanAnakTest, ProfilDanAnakWaliTest}.php`, `Media/MediaPrivatTest.php` (100 test, dihitung per dataset).

File yang diubah:

- `routes/api.php`: 24 operasi Fase 3.
- `app/Exceptions/ApiExceptionRenderer.php`: `AksesAkunDitolakException`, `InvalidSignatureException`, `InvalidQuery`; pesan 404 dibedakan antara data dan endpoint.
- `app/Providers/AppServiceProvider.php`: `Password::defaults()`, Gate `kelola-keuangan`, rate limiter `login`, `login-google`, `tautkan-anak`.
- `app/Models/User.php` (`scopeKepalaSekolahAktif`, `profilWaliMurid()`, notifikasi reset password FE), `Guru.php` (`milikKepalaSekolah()`, `scopeBukanKepalaSekolah`, `scopeCari`), `WaliMurid.php` (`scopeCari`), `Murid.php` (`kelasAktif()`).
- `app/Support/Scramble/ApiErrorResponseExtension.php`: satu exception bisa dipetakan ke beberapa kode (`AksesAkunDitolakException` → `ACCOUNT_*`); skema dari `SkemaErrorA7`.
- `config/app.php` (`frontend_url`), `config/services.php` (`google.client_id`), `config/scramble.php` (extension baru), `.env.example` (`GOOGLE_CLIENT_ID`).
- `database/seeders/SuperAdminSeeder.php`: profil guru Kepala Sekolah dengan `bisa_kelola_keuangan = true`.
- `database/factories/TahunAjaranFactory.php`: tahun acak diambil dari 1990–2020. Sebelumnya 2015–2045, sehingga test yang menulis nama `2025/2026` langsung sesekali gagal karena nama tahun ajaran bentrok (unique).
- `lang/id/validation.php`: nama atribut field Fase 3.
- `phpunit.xml`: `MAIL_FROM_ADDRESS` dan `FRONTEND_URL` untuk test.
- `tests/Pest.php` (helper `buatKepalaSekolah()`, `buatGuru()`), `tests/Feature/DokumentasiApiTest.php` (memeriksa kode error 401/403/404/429 per operasi). Total test sekarang 189.
- `storage/api-docs/api.json`, `dokumentasi.md`.

### Fase 2

File baru:

- `database/migrations/0001_01_01_000004_create_cache_locks_table.php`, `0001_01_01_000005_create_failed_jobs_table.php`: dipisah dari migration bawaan (satu migration per tabel).
- `database/migrations/2026_09_26_153852_create_notifications_table.php`, `2026_09_26_153853_create_activity_log_table.php` (spatie, ditambah `down()`).
- `database/migrations/2026_09_26_160001` … `160025`: 25 tabel domain A4 sesuai urutan dependensi (guru, wali_murid, tahun_ajaran, murid, murid_wali, kelas, kelas_murid, jenis_tagihan, keringanan, tagihan, pembayaran, pengumuman, pengumuman_kelas, pengumuman_murid, agenda, kegiatan_kelas, kegiatan_foto, elemen_penilaian, rapor, rapor_detail, pendaftaran, pendaftaran_dokumen, galeri_album, galeri_foto, pengaturan).
- `app/Enums/JenisKelamin.php`.
- `app/Models/*.php`: 23 model domain dengan `$table` eksplisit, relasi ERD, cast enum/tanggal, dan scope B4. Pivot `MuridWali` dan `KelasMurid`.
- `database/factories/*.php`: factory untuk semua model domain, data Indonesia (alamat Semarang lewat trait `Concerns/MembuatAlamatSemarang`, NIK berawalan kode wilayah Semarang 3374, HP `081…`), tanpa teks lorem.
- `config/superadmin.php`.
- `database/seeders/SuperAdminSeeder.php`, `ElemenPenilaianSeeder.php`, `PengaturanSeeder.php`, `DemoSeeder.php`, dan `Demo/{GambarContoh, SekolahDemoSeeder, KeuanganDemoSeeder, AkademikDemoSeeder, KomunikasiDemoSeeder, PpdbDemoSeeder, WebsiteDemoSeeder}.php`.
- `tests/Feature/Database/RelasiModelTest.php`, `ScopeVisibilitasTest.php`, `SeederTest.php`.

File yang diubah:

- `database/migrations/0001_01_01_000001_create_cache_table.php`, `0001_01_01_000002_create_jobs_table.php`: hanya satu tabel per file; `job_batches` dihapus.
- `app/Models/User.php`: relasi `guru()`, `waliMurid()`, dan `bisaKelolaKeuangan()`.
- `database/seeders/DatabaseSeeder.php`: memanggil seeder wajib.
- `.env.example`: `SUPERADMIN_NAME`, `SUPERADMIN_EMAIL`, `SUPERADMIN_PASSWORD`.
- `tests/Unit/EnumKontrakTest.php`: menyertakan `JenisKelamin`.
- `dokumentasi.md`.

### Fase 1

Revisi setelah laporan Fase 1:

- `PROMPT_BE_TK.md` (Bagian A, B5, B6.7) dan Bagian A `PROMPT_FE_TK.md`: perubahan spesifikasi nomor 12–14.
- `CLAUDE.md` (kedua repo): aturan laporan fase dalam Bahasa Indonesia.
- `app/Exceptions/ApiExceptionRenderer.php`: pesan 413 menjadi "Ukuran file terlalu besar. Maksimal 5 MB per file." (konstanta `PESAN_UNGGAHAN_TERLALU_BESAR`).
- `tests/Feature/FormatErrorTest.php`: test untuk respons 413.

File baru:

- `app/Support/ApiResponse.php`: helper format respons sukses, berpaginasi, dan error A7.
- `app/Enums/*.php`: 16 enum A5 dengan `label()`, `KodeError` (kode error A7 + status HTTP). `StatusAkun` punya `kodeErrorAkses()` dan `pesanAksesDitolak()` untuk middleware dan login.
- `app/Exceptions/BusinessRuleException.php`, `app/Exceptions/ApiExceptionRenderer.php`: penanganan semua exception API ke format A7.
- `app/Http/Middleware/ForceJsonResponse.php`, `EnsureAccountActive.php`, `EnsureRole.php`.
- `app/Http/Controllers/Api/V1/HealthController.php`, `routes/api.php`: `GET /api/v1/health`.
- `app/Support/Scramble/ApiErrorResponseExtension.php`: format error A7 di dokumentasi OpenAPI.
- `config/scramble.php`: `api_path = api/v1`, judul, `MiddlewareAuthSecurityStrategy` (Bearer), extension error.
- `config/cors.php`: hanya `FRONTEND_URL`, header Authorization diizinkan, tanpa credentials.
- `config/sanctum.php`: token berlaku 30 hari, rute csrf-cookie dimatikan.
- `database/migrations/0001_01_01_000003_create_password_reset_tokens_table.php` (dipisah dari migration users), `2026_09_26_072119_create_personal_access_tokens_table.php` (Sanctum).
- `lang/id/validation.php`: pesan validasi bahasa Indonesia.
- `storage/api-docs/api.json`: hasil export OpenAPI.
- `pint.json`, `phpstan.neon` (level 6), `scripts/check-slop.sh`.
- `tests/Pest.php` dan test: `HealthTest`, `FormatErrorTest`, `FormatSuksesTest`, `MiddlewareAksesTest`, `CorsTest`, `DokumentasiApiTest`, `SerialisasiTanggalTest`, `Unit/EnumKontrakTest` (60 test).
- `README.md`, `dokumentasi.md`.

File bawaan skeleton yang diubah:

- `bootstrap/app.php`: rute API dengan prefix `api/v1`, tanpa rute web dan `/up`; `ForceJsonResponse` di grup api; alias `akun.aktif` dan `role`; renderer exception API.
- `app/Providers/AppServiceProvider.php`: `preventLazyLoading` di non-production, serialisasi tanggal `+07:00`, Gate `viewApiDocs`.
- `app/Models/User.php`: kolom sesuai desain, cast enum `Role`/`StatusAkun`, `HasApiTokens`, `SoftDeletes`.
- `database/migrations/0001_01_01_000000_create_users_table.php`: kolom sesuai A4 (password nullable, google_id, role, status, no_hp, avatar_path, last_login_at, soft delete); `password_reset_tokens` dan `sessions` dikeluarkan.
- `database/factories/UserFactory.php`: data Indonesia, state `superAdmin()`, `waliMurid()`, `status()`.
- `database/seeders/DatabaseSeeder.php`: contoh "Test User" dihapus.
- `config/app.php`: timezone `Asia/Jakarta`, locale `id`, faker `id_ID`.
- `config/filesystems.php`: disk `local` tidak lagi melayani file lewat `storage/{path}`.
- `config/mail.php`: alamat pengirim bawaan `hello@example.com` dihapus.
- `.env.example`: MySQL, session `file`, queue/cache `database`, `FRONTEND_URL`.
- `composer.json`: paket B1, PHP ^8.4, skrip cleanup Google, `check:slop`; `laravel/pao` dan `phpunit/phpunit` langsung dilepas (PHPUnit 13 ikut lewat Pest).
- `tests/TestCase.php`; `tests/Feature/ExampleTest.php` dan `tests/Unit/ExampleTest.php` dihapus.
- `app/Http/Controllers/Controller.php`: komentar kosong dihapus.
