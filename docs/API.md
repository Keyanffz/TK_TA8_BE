# API

Sumbernya tiga, jangan disalin ke sini:

- Kontrak dan aturan tiap endpoint: `PROMPT_BE_TK.md` bagian A7. Rincian tambahan: `docs/kontrak-api-fitur-baru.md` dan `docs/kontrak-api-lampiran-pengumuman.md`.
- Bentuk mesin: `storage/api-docs/api.json` (OpenAPI dari Scramble). FE membuat tipe TypeScript dari file ini.
- Daftar route: `php artisan route:list --path=api/v1`.

## Yang berlaku di semua endpoint

- Base URL `/api/v1`, header `Authorization: Bearer <token>` (Sanctum). Token berlaku 30 hari sejak login. Token `web` juga ditolak kalau tidak dipakai sehari; token `mobile` tidak punya batas itu selama 30 harinya belum habis.
- Sukses: `{ success, message, data, meta }`. Error: `{ success, message, code, errors }`; daftar `code` di A7.
- Data milik orang lain: 404. Tanpa role atau izin: 403 dengan pesan izin yang perlu diminta.
- 429 selalu membawa `Retry-After`. Angka batasnya di B7.
- Daftar isian di body selalu punya jumlah maksimal, dan body JSON maksimal 1 MB.

## Kelompok

| Kelompok | Untuk siapa |
|---|---|
| `/public/*` | pengunjung tanpa login: profil, pengumuman, agenda, galeri, guru, PPDB |
| `/auth/*` | login staff, Google, dan wali; profil dan password sendiri |
| `/perangkat` | semua role: pendaftaran HP untuk push |
| `/guru`, `/izin`, `/wali-murid`, `/log-aktivitas` | Kepala Sekolah |
| `/tahun-ajaran`, `/kelas`, `/murid` | Kepala Sekolah, guru sesuai kelas atau izin; wali hanya anaknya di `/murid` |
| `/jenis-tagihan`, `/keringanan`, `/tagihan`, `/pembayaran`, `/laporan` | izin `keuangan`; wali melihat tagihan anaknya |
| `/kegiatan`, `/rapor`, `/pengumuman`, `/agenda`, `/notifikasi` | sesuai role; rapor tertutup untuk wali |
| `/absensi`, `/kelas/{id}/absensi-murid` | guru dan Kepala Sekolah |
| `/pendaftaran` | Kepala Sekolah, wali (kakak/adik) |
| `/pengaturan`, `/galeri-album` | Kepala Sekolah, izin `konten_website` |
| `/wali/*` | wali murid: profil, anak, tambah anak, dan pendaftaran HP yang dipakai aplikasi 1.0.2 |

## Mengubah kontrak

Ubah A7 pada perubahan yang sama, jalankan `php artisan scramble:export --path=storage/api-docs/api.json`, lalu samakan Bagian A di `PROMPT_FE_TK.md` dan tipe API di repo FE. `tests/Feature/Hardening/KesesuaianDokumentasiTest.php` mencocokkan respons dengan spec.
