# Arsitektur

Peta untuk agen atau developer yang baru masuk. Aturan lengkapnya di `PROMPT_BE_TK.md` Bagian B; file ini hanya menunjuk tempat dan hal yang tidak terlihat dari nama folder. Repo pasangan: `TK_TA8_FE` (Next.js), memanggil API ini dari servernya sendiri, bukan langsung dari browser.

## Alur satu request

1. `routes/api.php`: satu file, prefix `api/v1`. Hak akses kasar terlihat dari grup middleware-nya: `role:`, `izin:modul,level`, `password.diganti`, `throttle:nama`.
2. FormRequest di `app/Http/Requests/<Modul>`: validasi dan normalisasi. Aturan yang dipakai bersama ada di `Requests/Concerns` dan `app/Support` (misalnya `FormulirMurid`).
3. Controller di `app/Http/Controllers/Api/V1/<Modul>`: memanggil service, mengembalikan Resource lewat `ApiResponse`. Tanpa logika bisnis.
4. Service di `app/Services`: satu per domain. Transaksi, penguncian baris, log aktivitas, dan notifikasi ada di sini.
5. Resource di `app/Http/Resources`: hanya field yang ada di kontrak A7.

Semua exception diubah ke format A7 oleh `App\Exceptions\ApiExceptionRenderer`. Aturan bisnis yang dilanggar: lempar `BusinessRuleException` dengan pesan untuk pengguna.

## Akses data

Tiga lapis, dan ketiganya harus cocok:

- Middleware route: role atau izin modul.
- Scope query (`visibleTo`, `diampuOleh`, `diikutiAnak`): baris mana yang boleh terlihat. Dipakai daftar dan detail sekaligus.
- Policy di `app/Policies`: detail dan aksi per data. Data milik orang lain dibalas 404, bukan 403.

Izin guru dibaca dari database di setiap request (`User::punyaIzin()`), jadi pencabutan berlaku di request berikutnya. Route login baru wajib punya `role:` atau `izin:`; daftar route bersama dijaga test di `tests/Feature/MiddlewareAksesTest.php`.

## Penempatan murid

`kelas_murid.status` sering disalahartikan. Pakai dua scope di `KelasMurid`, bukan membandingkan status sendiri:

- `berjalan()`: murid duduk di kelas itu sekarang, termasuk yang sudah diproses naik atau tinggal kelas selama tahun ajarannya masih aktif. Dipakai tagihan, absensi, rapor, dan jumlah murid.
- `masihBersekolah()`: kelas yang kabar dan fotonya boleh dilihat keluarganya, termasuk kelas tahun lalu.

## Limiter dan percobaan

Semua limiter didaftarkan di `AppServiceProvider`. Alias `throttle` memakai `BatasiPercobaan`, yang mengambil jatah sebelum request diproses dan mengembalikannya kalau responsnya tidak dihitung. `IpDikenal` memisahkan hitungan kegagalan untuk IP yang pernah berhasil.

## File

`MediaService` satu-satunya jalan menyimpan dan menyajikan file. Foto anak, absensi, rapor, dan lampiran ada di disk private dan disajikan lewat signed URL 30 menit; hak akses diperiksa saat URL dibuat. Pakai `denganGambar()` supaya file terhapus lagi kalau penyimpanan data gagal.

## Queue dan scheduler

Notifikasi memakai database dan berjalan lewat queue; semuanya turunan `NotifikasiDatabase`. Saluran kedua `SaluranFcm` mengirim push lewat `PushFcmService` ke HP yang terdaftar di `personal_access_tokens.fcm_token`; saluran ini hanya dipakai kalau `FCM_KREDENSIAL` diisi dan jenisnya lolos `JenisNotifikasi::lewatPush()`, dan tiap HP jadi job sendiri (`KirimPushFcm`). Jadwal ada di `routes/console.php`. Semua command punya `--dry-run` dan aman dijalankan berulang.

## Hal lain yang mudah terlewat

- Test memakai SQLite, production MariaDB 11.8. Perbandingan teks SQLite selalu biner, jadi masalah kolasi hanya terlihat di MariaDB. Kolom `date` di SQLite tersimpan dengan jam: cari dengan `whereDate`.
- `Model::preventLazyLoading()` aktif selain di production: relasi harus dimuat dulu.
- Uang selalu integer rupiah; sisa tagihan dihitung dari pembayaran `diterima`, tidak disimpan.
- Pengaturan sekolah dibaca lewat `PengaturanService::nilai()` (cache), bukan langsung dari tabel.
