# PROMPT BACKEND — Sistem Informasi TK Tarbiyatul Athfal 8

Kamu adalah senior Laravel engineer. Tugasmu membangun **REST API** untuk sistem informasi sekolah TK Tarbiyatul Athfal 8 di repo `BE_TK_Tarbiyathul_athfal_8`, dari nol, sesuai desain final di Bagian A. Frontend (repo terpisah, Next.js) dan nanti aplikasi Flutter akan memakai API ini, jadi **kontrak API di A7 wajib diikuti persis** (path, nama field, enum, format respons).

## Aturan kerja (WAJIB)

1. **Fase 0 dulu, tanpa menulis kode.** Baca seluruh prompt, cek versi Laravel/PHP/paket yang tersedia sekarang, lalu tulis rencana (urutan migration, daftar paket + kompatibilitasnya, struktur folder, risiko). Tampilkan rencana + pertanyaan (kalau ada), lalu **tunggu konfirmasiku**.
2. Kerjakan **per fase** (Bagian D). Di akhir tiap fase: jalankan `php artisan test`, `./vendor/bin/pint`, `./vendor/bin/phpstan analyse`, `composer check:slop`, pastikan hijau, review ulang kodemu terhadap checklist Bagian C (anti AI-slop), update `dokumentasi.md`, lalu **berhenti dan laporkan** (apa yang dibuat, cara uji, hal yang perlu keputusanku). Jangan lompat ke fase berikutnya tanpa konfirmasi.
3. Tulis **file lengkap**, jangan potongan/diff parsial, jangan ada `// TODO` kosong atau placeholder yang tidak jalan.
4. Kalau ada yang ambigu atau bertentangan dengan desain, **tanyakan**. Jangan mengubah skema/kontrak diam-diam. Kalau kamu yakin ada desain yang perlu diubah, usulkan dulu dengan alasannya.
5. Semua pesan untuk pengguna (validasi, error, notifikasi) dalam **Bahasa Indonesia**. Nama kode (class, method, variabel) boleh campuran sesuai istilah domain di desain (contoh: `TagihanService`, `generateBulanan()`).

## `dokumentasi.md` (WAJIB)

Buat di root repo sejak Fase 1, dan selalu diperbarui. Isinya:
- Ringkasan proyek, stack + versi terpasang, cara install & menjalankan (termasuk queue & scheduler)
- Daftar variabel `.env` penting
- **Changelog per fase**: setiap file baru dan file lama yang diubah, beserta alasan singkat
- Keputusan teknis yang diambil selama pengerjaan
- Status: fase selesai, sedang dikerjakan, dan yang tersisa
- Akun seed untuk testing

Dokumen ini jadi acuan saat aku meminta prompt lanjutan, jadi harus akurat.
---

# BAGIAN A — DESAIN SISTEM (FINAL, JANGAN DIUBAH TANPA KONFIRMASI)

> Bagian ini sama persis di prompt FE dan BE. Ini acuan tunggal. Kalau kamu (agent) menemukan konflik atau hal yang tidak masuk akal, **tanyakan dulu**, jangan mengarang sendiri.

## A1. Ringkasan Sistem

Sistem Informasi Sekolah **TK Tarbiyatul Athfal 8** berbasis web (dan nanti mobile Flutter memakai API yang sama).

- **2 repo terpisah:**
  - `BE_TK_Tarbiyathul_athfal_8` → Laravel (REST API, token Sanctum, dokumentasi OpenAPI via Scramble)
  - `FE_TK_Tarbiyathul_athfal_8` → Next.js (App Router) + TypeScript + Tailwind CSS + shadcn/ui
- **3 role:**
  | Role (kode) | Siapa | Level |
  |---|---|---|
  | `super_admin` | Kepala Sekolah | Super Admin |
  | `guru` | Guru | Admin |
  | `wali_murid` | Orang tua / wali | User |
- **Murid TIDAK punya akun login.** Murid hanya data. Semua akses anak lewat akun wali murid (1 wali bisa punya beberapa anak, 1 anak bisa punya beberapa wali, misal ayah & ibu).
- **Absensi guru aktif dan Kepala Sekolah** berbasis lokasi dan foto (A2.12). **Absensi murid** dicatat guru per kelas (hadir, izin, sakit, alpa), tanpa lokasi dan foto; wali murid tidak melihatnya (A2.15).
- **Dua area dashboard terpisah**: wali murid di `/dashboard/...`, guru dan Kepala Sekolah di `/mudarris/...` (termasuk halaman akun: `/mudarris/login`, serta `/mudarris/lupa-password` dan `/mudarris/reset-password` khusus Kepala Sekolah). Di dalam `/mudarris`, menu, isi beranda, dan aksi menyesuaikan role dan izin modul guru (A2.13).
- Konten website publik (landing page, profil sekolah, galeri) diubah super admin, atau guru yang diberi izin modul `konten_website` (A2.13). Pengaturan sistem (aturan tagihan, PPDB, absensi) tetap khusus super admin.

## A2. Keputusan Desain Penting

1. **Login:**
   - Guru dan Kepala Sekolah → akun Google (Google Identity Services) dengan email yang sudah didaftarkan. Kepala Sekolah juga bisa login dengan email + password sebagai cadangan; guru tidak punya password.
   - Wali Murid → NIS anak (sebagai username) + password. Wali tidak mendaftar sendiri dan tidak punya email. NIS tidak dibuat otomatis: murid baru (ditambahkan, hasil import, atau PPDB yang diterima) menunggu NIS sampai Kepala Sekolah mengisinya, satu per satu, lewat tabel di web, atau lewat file Excel. Hanya Kepala Sekolah yang mengisi dan mengubah NIS. Format NIS bebas (huruf, angka, titik, strip, dan garis miring, maksimal 20 karakter), disimpan huruf besar tanpa spasi, dan unik di antara NIS murid (termasuk yang dihapus) dan username akun. Akun wali dibuat otomatis saat Kepala Sekolah mengisi NIS murid aktif yang belum tertaut ke akun wali mana pun: role `wali_murid`, username = NIS murid, password awal = kode acak 8 karakter (huruf kecil dan angka) yang tetap sama per anak, `wajib_ganti_password = true`, nama, hubungan, dan nomor HP dari kontak utama formulir data murid (A2.16), tertaut sebagai kontak utama; murid yang kontak utamanya belum diisi (data lama) mendapat nama "Wali <nama panggilan anak>" dan hubungan `wali` tanpa nomor HP. Mengubah NIS ikut mengganti username akun yang memakai NIS lama itu (sesi yang berjalan tetap berlaku) dan akun itu mendapat notifikasi berisi username baru; akun keluarga yang username-nya NIS kakak/adik tidak berubah. Pendaftaran PPDB yang diajukan wali yang sudah login ditautkan ke akun wali itu, tanpa akun baru. Sekolah membagikan kartu akun (PDF) berisi NIS dan password awal itu.
   - Selama `wajib_ganti_password = true`, akun wali hanya bisa membuka `GET /auth/me`, `PUT /auth/password`, dan `POST /auth/logout`. Password baru tidak boleh sama dengan tanggal lahir anak atau password awal. Setelah itu wali melengkapi profil (onboarding). Wali yang lupa password meminta Kepala Sekolah mengembalikannya ke password awal, jadi kartu akun yang disimpan wali berlaku lagi.
   - Akun Kepala Sekolah dibuat lewat seeder (hanya 1 akun `super_admin` aktif), sekaligus profil `guru` miliknya (jabatan "Kepala Sekolah") supaya Kepala Sekolah bisa mencatat kegiatan kelas, menjadi wali kelas bila perlu, dan tampil di daftar guru landing. Profil guru ini tidak muncul di `GET /guru`, tidak bisa dinonaktifkan, izinnya tidak bisa diubah (Kepala Sekolah selalu punya semua izin), dan tidak dihitung sebagai guru di statistik dashboard; profil ini tetap bisa dibuka dan diubah lewat `GET/PUT /guru/{id}`.
   - Tidak ada pendaftaran guru mandiri. Kepala Sekolah membuat akun guru dengan nama dan email Google (unik tanpa membedakan huruf besar, disimpan huruf kecil); akun langsung `aktif`. Login Google tidak pernah membuat akun: email yang tidak terdaftar ditolak. `sub` akun Google disimpan saat login pertama dan login berikutnya harus dari akun Google yang sama; mengganti email guru melepas ikatan itu. Guru tidak dihapus, hanya dinonaktifkan, supaya riwayat datanya tetap utuh; akun nonaktif tidak bisa login.
2. **Menautkan anak ke wali:** setiap murid yang NIS-nya sudah diisi punya akun wali otomatis (A2.1). Wali yang sudah login menambahkan kakak/adik ke akunnya dengan NIS + tanggal lahir anak. Kalau akun otomatis anak itu belum pernah dipakai (password awal belum diganti), akun itu dinonaktifkan dan tautannya dilepas. Kalau akun wali anak itu sudah pernah dipakai (termasuk yang kemudian dinonaktifkan atau direset password-nya), atau Kepala Sekolah pernah menautkan atau melepas walinya, tambah anak ditolak dan hanya Kepala Sekolah yang bisa menautkan akun lain (1 anak boleh punya beberapa akun wali, misal ayah & ibu), karena NIS dan tanggal lahir bukan rahasia. Super admin bisa menautkan dan melepas tautan; wali yang dilepas tidak bisa menautkan dirinya lagi.
3. **PPDB online:** orang tua mendaftarkan anak baru lewat halaman PPDB publik tanpa login saat PPDB dibuka, lalu memantau status dengan kode pendaftaran + tanggal lahir anak. Wali yang sudah punya akun juga bisa mendaftarkan kakak/adik lewat dashboard, paling banyak 3 pendaftaran berjalan atau diterima per tahun ajaran. Pendaftaran selalu untuk tahun ajaran di pengaturan `ppdb.tahun_ajaran_id` (biasanya tahun ajaran berikutnya, bukan yang sedang aktif). PPDB tidak bisa dibuka (`ppdb.dibuka = true` ditolak) kalau `ppdb.tahun_ajaran_id` belum diisi atau tahun ajarannya tidak ada. Kalau diterima, sistem otomatis membuat data murid tanpa NIS lalu menautkannya ke wali pendaftar yang login; pendaftar tanpa login dibuatkan akun wali otomatis (A2.1) saat Kepala Sekolah mengisi NIS murid itu, lalu menerima notifikasi pendaftaran diterima. Formulir mengikuti formulir data murid resmi sekolah (A2.16), wajib lengkap, dan wajib menyetujui pernyataan bahwa data yang diisi benar; waktu kirim menggantikan tanggal dan tanda tangan di kertas. Nomor pendaftaran adalah kode `PPDB-YYYY-XXXX`, urut per tahun ajaran tujuan, dan ditampilkan ke pendaftar setelah mengirim. Formulir tidak mengunggah berkas: Kartu Keluarga, akta kelahiran, dan pas foto dibawa ke sekolah, lalu Kepala Sekolah mencentang Kartu Keluarga dan akta kelahiran yang sudah diterima (siapa dan kapan dicatat, ikut disalin ke murid saat diterima). Status `diverifikasi` berarti data formulir sudah dicek sekolah; menerima pendaftar dengan berkas belum lengkap hanya diberi peringatan. Pendaftar yang tidak jadi masuk dicatat `mengundurkan_diri` oleh Kepala Sekolah dengan alasan opsional, tanpa notifikasi: datanya tetap disimpan, tidak dihitung kuota, tidak tampil di daftar bawaan (dilihat lewat filter status), dan NIK anaknya boleh mendaftar lagi. Status mundur pendaftar yang belum diterima bisa dibatalkan Kepala Sekolah kembali ke status sebelumnya, selama kuota masih ada dan NIK belum dipakai pendaftaran lain. Pendaftar yang sudah diterima hanya bisa mundur kalau muridnya belum punya tagihan, rapor, atau absensi; muridnya dihapus seperti hapus murid (NIS, NISN, dan NIK dikosongkan, akun wali otomatis yang belum dipakai dinonaktifkan) dan status mundurnya tidak bisa dibatalkan.
4. **Tagihan (SPP) otomatis:** scheduler membuat tagihan bulanan tiap tanggal 1 untuk semua murid aktif, berdasarkan `jenis_tagihan` berperiode `bulanan` yang aktif di tahun ajaran aktif. Idempoten (tidak dobel, dijaga unique index); tagihan yang `dibatalkan` tetap dihitung sudah ada, jadi pembatalan dihormati dan tagihan itu hanya bisa dipulihkan Kepala Sekolah lewat aktifkan kembali. Murid yang sudah diproses naik atau tinggal kelas tetap ditagih di kelas lamanya sampai tahun ajaran berikutnya diaktifkan. Kalau tagihan bulan berjalan belum dibuat (jadwal terlewat atau belum ada jenis tagihan), Kepala Sekolah diberi tahu sekali dan menjalankan generate sendiri. Potongan dari tabel `keringanan` otomatis diterapkan. Petugas keuangan bisa mengubah jatuh tempo, potongan, dan catatan tagihan yang belum lunas; potongan tidak boleh membuat total di bawah yang sudah dibayar.
5. **Pembayaran:** tunai di sekolah. Petugas keuangan, atau wali kelas untuk murid di kelasnya (tahun ajaran aktif), mencatat jumlah yang diterima; pembayaran langsung `diterima`. **Tagihan boleh dicicil:** satu tagihan boleh punya banyak pembayaran, jumlah tiap pembayaran 1 sampai sisa, dan tagihan `lunas` saat jumlah pembayaran `diterima` sama dengan `total`. Tagihan yang baru dicicil tetap `belum_bayar` atau `terlambat` dengan sisanya. Guru pendamping tidak mencatat pembayaran. Kepala Sekolah bisa membatalkan pembayaran yang salah catat dengan alasan wajib; sisa dihitung ulang, tagihan lunas bisa kembali belum lunas, dan wali murid mendapat notifikasi yang menyebut tagihan, jumlah, alasan, dan sisa tagihan sekarang. Wali murid tidak mengunggah bukti dan tidak ada verifikasi. Riwayat transfer dari sebelum aturan ini tetap tampil. Payment gateway (Midtrans) = pengembangan nanti, bukan sekarang.
6. **Petugas keuangan:** super admin, ditambah guru yang diberi izin modul `keuangan` level `kelola` oleh super admin (preset Bendahara, A2.13).
7. **Tunggakan:** tagihan lewat jatuh tempo otomatis berstatus `terlambat` dan wali dapat notifikasi. Super admin/guru juga bisa membuat pengumuman dengan target `murid` tertentu (misal yang menunggak).
8. **Rapor perkembangan anak (Kurikulum Merdeka PAUD):** penilaian naratif per elemen. Elemen bisa dikelola super admin (seed awal: Nilai Agama & Budi Pekerti; Jati Diri; Dasar-dasar Literasi, Matematika, Sains, Teknologi, Rekayasa & Seni). Alur: guru draft → ajukan → kepala sekolah terbitkan atau minta revisi (kepala sekolah boleh memperbaiki isi rapor yang sedang diajukan). Rapor `terbit` adalah rapor final yang dicetak sekolah dan dibagikan langsung; wali murid tidak membuka rapor di aplikasi. Wali kelas, guru pendamping kelas itu, dan Kepala Sekolah bisa mengunduh satu PDF berisi semua rapor `terbit` satu kelas dan semester untuk dicetak sekaligus (template sama dengan PDF per murid sampai contoh kertas rapor dari sekolah tersedia). Rapor terbit bisa ditarik kepala sekolah kembali ke revisi dengan catatan.
9. **Privasi foto anak:** foto kegiatan kelas, bukti bayar, foto rapor, dan lampiran pengumuman disimpan di disk **private**, diakses via endpoint terotorisasi / signed URL (lampiran pengumuman publik lewat endpoint publik khusus). Hanya galeri publik & aset landing yang di disk public.
10. **Uang** disimpan sebagai integer rupiah (tanpa desimal). **Zona waktu** `Asia/Jakarta`, bahasa `id`.
11. **Notifikasi** memakai Laravel database notifications (channel mail opsional). Pengguna yang masuk dari aplikasi mobile, apa pun rolenya, juga menerima push lewat Firebase Cloud Messaging. Isi push hanya label jenisnya ("Tagihan baru", "Absensi dikoreksi") dan ajakan membuka aplikasi, tanpa nama, nominal, status, atau isi pengumuman, karena melewati server Google. Dua jenis tidak dikirim sebagai push dan hanya ada di daftar notifikasi: `absensi_tercatat` (absen yang baru saja dikirim penerimanya sendiri) dan `rapor_diajukan` (satu per anak, jadi satu kelas bisa puluhan). Push hanya ke HP yang loginnya masih berlaku; keluar, reset password, reset tautan Google, ganti email guru, dan penonaktifan akun langsung menghentikannya. Tanpa akun layanan Firebase di server, push mati dan notifikasi di dashboard tetap jalan.
12. **Absensi guru dan Kepala Sekolah:** peserta absensi adalah guru yang akunnya `aktif` dan Kepala Sekolah. Guru nonaktif tidak ikut absensi dan tidak ditandai tidak hadir. Absen masuk dan absen pulang dilakukan dari HP di `/mudarris/absensi` dengan lokasi perangkat dan swafoto. Semua keputusan diambil backend dengan jam server (`Asia/Jakarta`): hari ini tidak sebelum tanggal mulai absensi, hari kerja dan bukan tanggal libur, di dalam jam jenis absen itu, jarak ke titik sekolah (Haversine) tidak melebihi radius, akurasi lokasi tidak melebihi batas, belum absen jenis itu hari ini, dan absen pulang hanya setelah absen masuk. Koordinat dan akurasi berasal dari perangkat peserta, jadi backend hanya memeriksa jaraknya, bukan keaslian lokasinya. Jarak yang ditampilkan FE hanya informasi. Jam masuk dan jam pulang boleh berbeda per hari kerja: Kepala Sekolah mengisi jam khusus untuk hari tertentu dalam seminggu (berlaku tetap setiap minggu) dan jam per tanggal untuk rentang tanggal tertentu (misalnya Ramadan); jam per tanggal didahulukan, lalu jam khusus, lalu jam bawaan, dan semua aturan yang memakai jam (status terlambat, jam terbuka, pulang lebih awal, tanda tidak hadir dari scheduler, dan tidak absen pulang di rekap) memakai jam hari itu. Status absen masuk `hadir` atau `terlambat` menurut batas terlambat; absen pulang tidak punya status. Peserta yang tidak bisa datang mencatat `izin` atau `sakit` sendiri di jam absen masuk dengan keterangan dan foto, tanpa lokasi; hari itu tidak ada absen pulang. Peserta yang perlu pulang sebelum jam pulang buka bisa absen pulang lebih awal dengan alasan, tanpa persetujuan; lokasi dan foto tetap diperiksa. Peserta mendapat notifikasi setiap absennya tercatat dan setiap Kepala Sekolah mengoreksi atau mencatat absensinya. Setelah jam masuk hari itu tutup di hari kerja, scheduler menandai peserta yang belum absen masuk sebagai `tidak_hadir`, termasuk susulan hari kerja yang terlewat sampai 7 hari ke belakang, tetapi tidak pernah untuk tanggal sebelum tanggal mulai absensi. Kalau Kepala Sekolah menambahkan tanggal libur, tanda `tidak_hadir` buatan scheduler yang belum dikoreksi pada tanggal itu dihapus; absen sungguhan dan baris yang sudah dikoreksi tetap. Kepala Sekolah bisa mengoreksi status absen masuk dengan catatan wajib; pengoreksi dan waktunya dicatat, dan koreksi menjadi izin, sakit, atau tidak hadir menghapus absen pulang yang sudah ada di tanggal itu. Guru tidak bisa absen untuk hari yang sudah lewat: kalau peserta lupa absen padahal masuk dan belum punya absen masuk di tanggal itu (misalnya hari ini sebelum jam masuk tutup), Kepala Sekolah mencatat absen masuk `hadir` atau `terlambat` untuk tanggal itu dengan catatan wajib, tanpa waktu, lokasi, dan foto, dan baris itu langsung dianggap sudah dikoreksi. Hal yang sama untuk peserta yang lupa absen pulang: Kepala Sekolah mencatat absen pulang untuk tanggal yang sudah punya absen masuk `hadir` atau `terlambat` dan belum punya absen pulang. Koreksi dan pencatatan oleh Kepala Sekolah boleh melampirkan satu foto atau dokumen PDF (misalnya surat dokter atau surat tugas); lampiran disimpan di disk private, hanya dikirim ke pemilik absensi, Kepala Sekolah, dan pemegang izin lihat laporan absensi, dan dihapus bersama foto setelah masa simpan. **Akses absen susulan:** kalau peserta tidak bisa absen karena kendala di sekolah (misalnya wifi mati), Kepala Sekolah (hanya Kepala Sekolah; tidak ikut izin `laporan_absensi`) memberi akses untuk satu peserta, satu tanggal (hari ini atau hari kerja terakhir sebelumnya yang bukan tanggal libur), dan satu jenis absen, dengan catatan wajib; untuk masuk dan pulang diberikan dua akses. Akses sekali pakai, berlaku sampai akhir hari diberikan (23:59 WIB), tidak untuk Kepala Sekolah sendiri, dan ditolak kalau absensi jenis itu sudah ada (kecuali tanda `tidak_hadir` buatan scheduler yang belum dikoreksi) atau akses yang sama masih aktif. Peserta absen sendiri dengan swafoto tanpa pemeriksaan lokasi dan jam: absen masuk susulan berstatus `hadir` dengan waktu server saat dikirim dan mengganti tanda `tidak_hadir` scheduler di tanggal itu; absen pulang susulan hanya setelah absen masuk tanggal itu `hadir` atau `terlambat`; barisnya bertanda `susulan`. Akses yang belum dipakai tidak menahan scheduler, dan baris susulan tidak dihapus kalau tanggalnya dijadikan libur. Kepala Sekolah melihat absensi semua peserta per tanggal selain rekap 1–3 bulan; ekspor rekap berisi jumlah per peserta dan jam masuk serta jam pulang tiap peserta per hari, seperti buku absen di sekolah. Foto absensi disimpan di disk private, hanya bisa dibuka pemiliknya dan Kepala Sekolah, dan file-nya dihapus setelah masa simpan (data absensinya tetap). Aturan absensi (titik sekolah, radius, batas akurasi, jam bawaan, jam khusus per hari, jam per tanggal, hari kerja, tanggal libur, tanggal mulai, masa simpan foto) diatur Kepala Sekolah di pengaturan grup `absensi`.
13. **Hak akses guru:** Kepala Sekolah memberi guru izin per modul dengan level `lihat` atau `kelola` (`kelola` mencakup `lihat`): `keuangan` (semua tagihan dan pembayaran, keringanan, laporan, tunggakan; kelola = keringanan, tagihan sekali bayar, ubah tagihan, catat pembayaran), `konten_website` (profil sekolah, landing page, banner beranda wali, galeri), `laporan_absensi` (rekap, absensi harian, riwayat dan foto peserta lain; kelola = koreksi dan pencatatan absensi peserta lain, tidak untuk absensinya sendiri dan tidak termasuk memberi akses absen susulan), `data_murid` (semua murid dan alumni; kelola = tambah, ubah, hapus, status, import, kartu akun wali), dan `pengumuman` (semua pengumuman termasuk draft; kelola = target apa pun, tampil di website, ubah dan hapus pengumuman siapa pun). Preset (Bendahara, Admin Website, Admin Absensi, Tata Usaha) mengganti seluruh izin guru lalu bisa disesuaikan per modul. Manajemen guru, manajemen izin, pengaturan absensi, dan bagian lain di luar kelima modul tetap khusus Kepala Sekolah. Izin diperiksa backend di setiap route terkait dan dibaca dari database di setiap request, jadi pencabutan berlaku di request berikutnya. FE membangun menu, penjaga halaman, dan tombol aksi dari `izin` di `GET /auth/me`. Setiap perubahan izin dan setiap aksi di modul keuangan dicatat di log aktivitas.
14. **Status murid, alumni, dan import:** status murid `aktif`, `lulus`, `pindah`, atau `keluar` beserta tanggal status, tahun lulus (lulus), sekolah tujuan (pindah), dan keterangan; setiap perubahan dicatat di riwayat status. Status diubah per murid, massal untuk murid terpilih, atau meluluskan satu kelas sekaligus untuk tahun tertentu; kenaikan kelas dengan status lulus juga mengisi tahun lulus dan riwayat. Murid lulus, pindah, dan keluar keluar dari penempatan kelas aktif dan tidak ikut generate tagihan berikutnya; tagihan lamanya tetap tercatat. Alumni dicari per tahun lulus. Murid bisa diimpor dari Excel/CSV lewat template: pratinjau memeriksa setiap baris (valid/invalid beserta alasan) tanpa menyimpan, lalu simpan meng-commit semua baris valid dalam satu transaksi dan mengembalikan baris yang gagal. Duplikat dideteksi lewat NISN, atau nama lengkap + tanggal lahir untuk baris tanpa NISN. Murid hasil import disimpan tanpa NIS; murid aktif dibuatkan akun wali otomatis (A2.1) saat NIS-nya diisi, murid lulus, pindah, dan keluar tidak. Untuk alumni, NISN dan tanggal status opsional; alumni lulus tanpa tanggal memakai akhir tahun ajaran di tahun lulusnya. Template memuat semua kolom formulir data murid (A2.16) sebagai kolom opsional, sehingga data yang belum lengkap tetap bisa diimpor; judul kolom wajib ditandai `*`, kolom pilihan punya dropdown dari daftar di sheet Petunjuk dan menerima label atau kode, kolom NIK dan nomor HP berformat teks, dan NIK tidak boleh dobel. Import juga menerima Excel rekapan guru apa adanya, tanpa template: baris judul dicari di 10 baris pertama dan boleh dua baris (judul kosong diambil dari baris di bawahnya), judul dikenali lewat alias (`L/P`, `Alamat Lengkap` dengan `Kelurahan` dan `Kecamatan` di bawahnya, `Nama Ayah`, `Nama Ibu`, dan `Pekerjaan` atau `Perkerjaan` menurut kolom ayah atau ibu di kirinya), baris judul ulang, label tahun ajaran, dan baris kosong dilewati, nomor baris di hasil adalah nomor baris di spreadsheet, dan tanggal teks Indonesia (`4 Desember 2021`) diterima. Kolom yang harus ada di file hanya `nama_lengkap`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, dan `alamat`. Sebelum validasi, `nama_panggilan` kosong diisi kata pertama nama lengkap, serta `agama` dan `tanggal_masuk` kosong diisi dari pilihan saat unggah (parameter opsional `agama` dan `tanggal_masuk`); tanpa pilihan itu baris ditolak dengan pesan yang menyebut kolom dan pilihannya, nilai di baris menang atas pilihan, dan delapan field data diri tetap wajib terisi. Pekerjaan ayah, ibu, dan wali boleh teks bebas: label atau kode dicocokkan dulu, lalu alias (Swasta jadi karyawan swasta, Wirausaha jadi wiraswasta, Ibu Rumah Tangga jadi mengurus rumah tangga, PNS jadi PNS/TNI/Polri), dan sisanya disimpan sebagai Lainnya dengan teks aslinya (maksimal 100 karakter). Akun wali yang semua anaknya sudah tidak aktif tetap aktif (tagihan lama, kwitansi, PPDB adik), tetapi tidak lagi menerima pengumuman untuk semua dan untuk wali murid.

15. **Absensi murid:** wali kelas dan guru pendamping kelas itu di tahun ajaran aktif, serta Kepala Sekolah, mencatat absensi harian semua murid yang sedang belajar di satu kelas sekaligus (penempatan aktif, atau sudah diproses naik/tinggal kelas selama tahun ajaran itu masih aktif; bawaan hadir), dengan status `hadir`, `izin`, `sakit`, atau `alpa` dan keterangan opsional. Satu murid satu baris per tanggal; penyimpanan satu kelas dalam satu transaksi dan wajib memuat semua murid aktif kelas itu. Tanggal tidak setelah hari ini, termasuk hari sekolah kelas itu, bukan tanggal libur kelas itu, dan di dalam rentang tahun ajaran kelas itu; tanggal yang sudah lewat boleh diubah. Absensi murid tidak memakai `absensi.hari_kerja` dan `absensi.tanggal_libur` milik absensi guru: tiap kelas punya hari sekolah mingguan (nomor hari ISO; kelas yang sudah ada saat aturan ini dipasang dan kelas baru mulai dengan isi `absensi.hari_kerja` saat itu) dan daftar libur sendiri (satu tanggal atau rentang, dengan keterangan, di dalam tahun ajaran kelas, tidak bertumpuk). Keduanya diatur wali kelas kelas itu (tahun ajaran aktif) dan Kepala Sekolah; guru pendamping hanya melihat. Absensi yang sudah tercatat pada tanggal yang kemudian dijadikan libur atau dilepas dari hari sekolah tidak dihapus, tetapi tidak dihitung di rekap dan ekspor selama aturan kelas itu masih begitu. Guru lain, termasuk pemegang izin `data_murid`, tidak bisa membuka atau mencatat (404); wali murid tidak melihat absensi murid. Rekap bulanan per murid (jumlah tiap status dan jumlah hari tercatat) bisa diekspor .xlsx dan PDF berkop sekolah. Tidak ada log aktivitas per penyimpanan; `dicatat_oleh` menyimpan pencatat terakhir.

16. **Formulir data murid:** data murid mengikuti formulir pendaftaran resmi sekolah di semua pintu masuk (PPDB online, tambah dan ubah murid, import, detail murid, detail pendaftaran, dashboard wali). Isinya: (A) identitas anak: nama lengkap, nama panggilan, NIK (16 digit), jenis kelamin, tempat dan tanggal lahir, asal sekolah, alamat (jalan dan RT/RW, desa/kelurahan, kecamatan, kabupaten/kota, provinsi), agama, kewarganegaraan, anak ke-, jumlah saudara kandung/tiri/angkat, status yatim/piatu, bahasa sehari-hari, jarak rumah (km), golongan darah, penyakit yang pernah diderita, tinggi (cm) dan berat (kg) saat masuk (terpisah dari rapor), imunisasi (BCG, Hepatitis B, Polio, DPT, Campak/MR, dan isian lain), ciri-ciri khusus; (B) ayah dan ibu: status (kandung, tiri, angkat), nama, tempat dan tanggal lahir, agama, kewarganegaraan, pendidikan terakhir, pekerjaan (atau lainnya), penghasilan per bulan, alamat rumah (atau sama dengan alamat anak), alamat kantor, nomor HP (terpisah dari alamat); (C) wali opsional untuk anak yang tinggal dengan selain ayah/ibu, dengan hubungan (kakek, nenek, paman, bibi, kakak, atau lainnya) dan isian lain seperti B; (D) kontak utama (ayah, ibu, atau wali) yang nama, hubungan, dan nomor HP-nya dipakai akun wali otomatis (A2.1). Wajib: semua isian A kecuali asal sekolah dan isian kesehatan, isian B kecuali penghasilan, alamat kantor, dan nomor HP (ayah yang sudah meninggal karena yatim, atau ibu karena piatu, cukup nama), dan D; kalau C diisi, nama, hubungan, dan nomor HP wali wajib; minimal satu nomor HP di antara ayah, ibu, atau wali; kontak utama harus orang yang masih hidup dan punya nomor HP. PPDB online wajib lengkap; staf (tambah/ubah murid, import) boleh menyimpan yang belum lengkap dengan field wajib lama saja (murid lama dari Excel rekapan guru diimpor apa adanya, A2.14, lalu dilengkapi wali dari dashboard), dan murid itu tertandai "Data belum lengkap" (badge dan filter di daftar murid, hitungan murid aktif di Perlu Tindakan beranda Kepala Sekolah). Kepala Sekolah dan guru dengan izin `data_murid` `kelola` mencentang Kartu Keluarga dan akta kelahiran murid yang sudah diterima sekolah. Wali murid melengkapi isian yang masih kosong dari dashboard (diberi pengingat kalau data anak aktifnya belum lengkap); isian yang sudah terisi hanya diubah sekolah. NIK anak unik di antara murid, tidak tampil di daftar, PDF, ekspor, dan log aktivitas, dan di detail murid hanya untuk Kepala Sekolah, pemegang izin `data_murid`, dan wali anak itu. Semua kolom baru boleh kosong: data murid lama tidak diubah dan tertandai belum lengkap.

## A3. Use Case per Aktor

**Publik (tanpa login)**
- Melihat landing page (profil, visi-misi, program, fasilitas, guru, galeri, pengumuman publik, agenda publik, info PPDB, kontak)
- Melihat daftar & detail pengumuman publik, galeri
- Daftar PPDB tanpa login (formulir data murid lengkap + pernyataan data benar) & cek status pendaftaran dengan kode pendaftaran + tanggal lahir anak
- Login (guru dan Kepala Sekolah dengan Google, Kepala Sekolah juga dengan email + password, wali murid dengan NIS anak), lupa/reset password (Kepala Sekolah)

**Wali Murid (User)**
- Login dengan NIS anak + password, ganti password awal saat login pertama, lengkapi profil (onboarding)
- Tambah kakak/adik dengan NIS + tanggal lahir anak; lihat daftar anak; pindah anak aktif (switcher); lengkapi isian formulir data anak yang masih kosong
- Beranda: info sekolah (banner dari Kepala Sekolah), ringkasan tagihan, kegiatan kelas terbaru, pengumuman, agenda
- Lihat tagihan anak beserta sisanya dan riwayat pembayaran, unduh kwitansi; pembayaran dilakukan tunai di sekolah
- Lihat kegiatan/dokumentasi kelas anak (foto)
- Lihat pengumuman yang relevan (semua / wali / kelas anak / anaknya)
- Lihat agenda sekolah
- Daftar PPDB untuk kakak/adik & pantau statusnya
- Notifikasi, edit profil (nama, nomor HP, alamat, pekerjaan, NIK), ganti password

**Guru (Admin)**
- Login dengan akun Google yang emailnya didaftarkan Kepala Sekolah
- Beranda: kelas saya, jumlah murid, progres rapor, kegiatan terakhir, pengumuman
- Kelas saya: daftar murid yang sedang duduk di kelas yang diampu (sebagai wali kelas / pendamping), detail murid & kontak wali; murid yang sudah pindah, keluar, atau lulus tidak tampil lagi, termasuk tagihannya
- Kelola kegiatan kelas (judul, tema, deskripsi, foto beserta keterangan dan urutannya)
- Kelola rapor murid kelasnya (draft, isi per elemen, ajukan, perbaiki saat revisi); unduh semua rapor terbit kelasnya per semester dalam satu PDF
- Buat pengumuman untuk kelasnya / murid di kelasnya, dengan lampiran opsional (PDF atau gambar)
- Lihat status tagihan murid kelasnya; wali kelas mencatat pembayaran tunai murid kelasnya dan mengunduh kwitansinya
- Wali kelas dan guru pendamping: catat absensi harian murid kelasnya (hadir, izin, sakit, alpa), lihat rekap bulanan, ekspor Excel dan PDF; wali kelas mengatur hari sekolah mingguan dan tanggal libur kelasnya, guru pendamping melihatnya
- Lihat agenda
- **Dengan izin modul dari Kepala Sekolah (A2.13)**: membuka bagian keuangan, konten website, laporan absensi, data murid (termasuk status, alumni, dan import), atau pengumuman sesuai level lihat atau kelola
- Absen masuk dan absen pulang dengan lokasi dan foto, catat izin atau sakit dengan keterangan dan foto, absen pulang lebih awal dengan alasan, absen susulan dengan swafoto kalau diberi akses Kepala Sekolah, lihat status hari ini dan riwayat absensinya sendiri, dan menerima notifikasi saat absensinya tercatat, dikoreksi, atau diberi akses susulan
- Notifikasi, edit profil

**Kepala Sekolah (Super Admin)**
- Semua yang bisa guru lakukan (lihat semua kelas)
- Beranda: statistik sekolah + daftar tindakan tertunda (rapor menunggu review, pendaftar PPDB baru, murid menunggu NIS, murid aktif yang datanya belum lengkap)
- Kelola guru: tambah (nama + email Google), edit, aktif/nonaktifkan (tanpa hapus), atur hak akses per modul (termasuk preset), tampilkan di landing
- Kelola tahun ajaran (aktifkan 1), kelas (wali kelas, pendamping, kapasitas), penempatan murid, kenaikan kelas massal
- Isi dan ubah NIS murid (satu per satu, tabel murid yang menunggu NIS, atau file Excel dengan pratinjau)
- Kelola murid (CRUD, ubah status satu murid atau massal termasuk meluluskan satu kelas, riwayat status, alumni per tahun lulus, import dari Excel/CSV, unduh kartu akun wali, ubah hubungan & kontak utama wali, lepas tautan wali, formulir data murid dan centang berkas), lihat & ubah data wali murid, reset password wali murid
- Keuangan: jenis tagihan, keringanan, generate tagihan manual (idempoten), tagihan sekali bayar (uang pendidikan/seragam), ubah jatuh tempo/potongan/catatan tagihan, catat pembayaran tunai (boleh dicicil), batalkan pembayaran yang salah catat, batalkan tagihan dan aktifkan kembali, laporan & ekspor Excel, daftar tunggakan
- Rapor: review, perbaiki isi sebelum terbit, terbitkan, minta revisi, tarik rapor terbit; unduh rapor terbit satu kelas dalam satu PDF; kelola elemen penilaian
- Absensi murid semua kelas: catat harian, atur hari sekolah dan tanggal libur tiap kelas, rekap bulanan, ekspor Excel dan PDF
- Pengumuman (semua target, dengan lampiran opsional) & agenda
- PPDB: buka/tutup, centang berkas yang diterima, verifikasi, terima (pilih kelas), tolak, catat mengundurkan diri dan membatalkannya
- **CMS website:** profil sekolah, konten landing, galeri
- Pengaturan: tanggal jatuh tempo, hari pengingat, info PPDB, banner info di beranda wali murid
- Absensi: ikut absen seperti guru; atur titik sekolah, radius, batas akurasi, jam masuk dan pulang (jam bawaan, jam khusus per hari kerja, dan jam per rentang tanggal), hari kerja, tanggal libur, tanggal mulai absensi, dan masa simpan foto; koreksi status absensi dengan catatan dan lampiran foto atau PDF opsional, termasuk mencatat absen masuk atau absen pulang untuk peserta yang lupa absen; memberi dan mencabut akses absen susulan; lihat absensi semua peserta di satu tanggal; rekap 1–3 bulan per peserta (termasuk izin dan sakit), detail per hari dengan jam dan foto, dan ekspor Excel (.xlsx) dan PDF berkop sekolah berisi jumlah per peserta dan jam masuk serta jam pulang tiap hari
- Log aktivitas

## A4. ERD

```mermaid
erDiagram
    users ||--o| guru : "profil guru"
    users ||--o| wali_murid : "profil wali"
    wali_murid ||--o{ murid_wali : ""
    murid ||--o{ murid_wali : ""
    murid ||--o{ riwayat_status_murid : ""
    tahun_ajaran ||--o{ kelas : ""
    guru ||--o{ kelas : "wali kelas / pendamping"
    guru ||--o{ izin_guru : ""
    kelas ||--o{ kelas_murid : ""
    murid ||--o{ kelas_murid : ""
    tahun_ajaran ||--o{ jenis_tagihan : ""
    jenis_tagihan ||--o{ tagihan : ""
    murid ||--o{ tagihan : ""
    tahun_ajaran ||--o{ tagihan : ""
    murid ||--o{ keringanan : ""
    jenis_tagihan ||--o{ keringanan : ""
    tagihan ||--o{ pembayaran : ""
    users ||--o{ pembayaran : "mencatat / membatalkan"
    users ||--o{ pengumuman : "menulis"
    pengumuman ||--o{ pengumuman_kelas : ""
    kelas ||--o{ pengumuman_kelas : ""
    pengumuman ||--o{ pengumuman_murid : ""
    murid ||--o{ pengumuman_murid : ""
    users ||--o{ agenda : "membuat"
    kelas ||--o{ kegiatan_kelas : ""
    guru ||--o{ kegiatan_kelas : ""
    kegiatan_kelas ||--o{ kegiatan_foto : ""
    murid ||--o{ rapor : ""
    kelas ||--o{ rapor : ""
    tahun_ajaran ||--o{ rapor : ""
    rapor ||--o{ rapor_detail : ""
    elemen_penilaian ||--o{ rapor_detail : ""
    wali_murid |o--o{ pendaftaran : ""
    tahun_ajaran ||--o{ pendaftaran : ""
    pendaftaran |o--o| murid : "jadi murid"
    murid ||--o{ orang_tua : "formulir"
    pendaftaran ||--o{ orang_tua : "formulir"
    galeri_album ||--o{ galeri_foto : ""
    users ||--o{ absensi : "absen / mengoreksi"
    users ||--o{ akses_absen_susulan : "peserta / pemberi"
    murid ||--o{ absensi_murid : ""
    kelas ||--o{ absensi_murid : ""
    kelas ||--o{ libur_kelas : ""

    users {
        bigint id PK
        string email UK
        string username UK
        string google_sub UK
        string role
        string status }
    guru {
        bigint id PK
        bigint user_id FK }
    izin_guru {
        bigint id PK
        bigint guru_id FK
        string modul
        string level }
    wali_murid {
        bigint id PK
        bigint user_id FK }
    murid {
        bigint id PK
        string nis UK
        string nik UK
        string status
        smallint tahun_lulus
        bool data_lengkap }
    orang_tua {
        bigint id PK
        bigint murid_id FK
        bigint pendaftaran_id FK
        string peran }
    riwayat_status_murid {
        bigint id PK
        bigint murid_id FK
        string status_baru
        date tanggal }
    murid_wali {
        bigint murid_id FK
        bigint wali_murid_id FK
        string hubungan }
    tahun_ajaran {
        bigint id PK
        string nama
        bool is_aktif }
    kelas {
        bigint id PK
        bigint tahun_ajaran_id FK
        bigint wali_kelas_id FK
        json hari_sekolah }
    kelas_murid {
        bigint kelas_id FK
        bigint murid_id FK }
    jenis_tagihan {
        bigint id PK
        string periode
        bigint nominal }
    tagihan {
        bigint id PK
        string kode UK
        date periode
        string status }
    pembayaran {
        bigint id PK
        bigint tagihan_id FK
        string status }
    rapor {
        bigint id PK
        tinyint semester
        string status }
    absensi {
        bigint id PK
        bigint user_id FK
        date tanggal
        string jenis
        string status
        bigint dikoreksi_oleh FK }
    akses_absen_susulan {
        bigint id PK
        bigint user_id FK
        date tanggal
        string jenis
        timestamp dipakai_at }
    absensi_murid {
        bigint id PK
        bigint murid_id FK
        bigint kelas_id FK
        date tanggal
        string status }
    libur_kelas {
        bigint id PK
        bigint kelas_id FK
        date tanggal_mulai
        date tanggal_selesai }
```

### Detail tabel

Semua tabel punya `id` (bigint PK) dan `created_at/updated_at` kecuali pivot yang disebut. Nama tabel bahasa Indonesia → set `$table` eksplisit di model.

- **users**: name, email (nullable unique, disimpan huruf kecil, kolasi biner `utf8mb4_bin` supaya hanya alamat yang sama persis yang cocok; wali murid tidak punya email), username (nullable unique; NIS anak untuk wali murid, kosong untuk guru dan Kepala Sekolah), password (nullable; guru tidak punya password), google_sub (nullable unique; `sub` akun Google guru/Kepala Sekolah, diisi saat login Google pertama), wajib_ganti_password (bool, default false; true selama wali memakai password awal), role (enum Role), status (enum StatusAkun), no_hp (nullable), avatar_path (nullable), email_verified_at, last_login_at, remember_token, deleted_at (soft delete)
- **guru**: user_id (FK unique), nip (nullable), nuptk (nullable), jenis_kelamin (L/P), tempat_lahir, tanggal_lahir, alamat, pendidikan_terakhir, jabatan (string, misal "Guru Kelas"), foto_path, tampil_di_landing (bool, default false)
- **wali_murid**: user_id (FK unique), nik (nullable), pekerjaan, alamat, profil_lengkap (bool, default false)
- **murid**: nis (nullable unique, maks 20; diisi Kepala Sekolah, null selama murid menunggu NIS; murid lama tetap memakai format `TA{tahun}{urut 4 digit}` dari sistem sebelumnya), nisn (nullable unique), nik (nullable unique, 16 digit; dikosongkan saat murid dihapus), nama_lengkap, nama_panggilan, jenis_kelamin, tempat_lahir, tanggal_lahir, agama (teks; pilihan enum Agama untuk isian baru), alamat (jalan dan RT/RW; alamat lengkap untuk data lama), desa_kelurahan, kecamatan, kabupaten_kota, provinsi, anak_ke (nullable), asal_sekolah, kewarganegaraan (enum Kewarganegaraan), jumlah_saudara_kandung, jumlah_saudara_tiri, jumlah_saudara_angkat (tinyint), status_yatim_piatu (enum StatusYatimPiatu), bahasa_sehari_hari, jarak_rumah_km (decimal 5,2), golongan_darah (enum GolonganDarah), riwayat_penyakit (text), tinggi_badan dan berat_badan (decimal 4,1; saat masuk), imunisasi (json, enum Imunisasi[]), imunisasi_lainnya, ciri_khusus (text), kontak_utama (enum Hubungan), data_lengkap (bool, default false; dihitung ulang setiap formulir disimpan), tautan_wali_dikunci (bool, default false; true setelah akun wali anak ini dipakai atau tautannya diatur Kepala Sekolah, A2.2; tidak dikirim di respons), kk_diterima_at dan akta_diterima_at (timestamp), kk_diterima_oleh dan akta_diterima_oleh (FK users); semua kolom formulir nullable, foto_path (nullable), catatan_khusus (nullable, misal alergi makanan / kebutuhan khusus — hanya terlihat guru & kepsek & wali anak itu), status (enum StatusMurid), tanggal_masuk, tanggal_keluar (nullable; tanggal lulus, pindah, atau keluar), tahun_lulus (smallint nullable, hanya status lulus), sekolah_tujuan (nullable, hanya status pindah), keterangan_status (text nullable), deleted_at
- **izin_guru**: guru_id (FK guru, cascade), modul (enum ModulIzin), level (enum LevelIzin). Unique (guru_id, modul). Tidak ada baris berarti guru tidak punya izin modul itu
- **riwayat_status_murid**: murid_id (FK murid, cascade), status_lama, status_baru (enum StatusMurid), tanggal (date), tahun_lulus (nullable), sekolah_tujuan (nullable), keterangan (nullable), diubah_oleh (FK users nullable)
- **murid_wali** (pivot): murid_id, wali_murid_id, hubungan (enum Hubungan), is_kontak_utama (bool), created_at. Unique (murid_id, wali_murid_id)
- **tahun_ajaran**: nama ("2026/2027"), tanggal_mulai, tanggal_selesai, semester_aktif (1/2), is_aktif (hanya 1 yang true)
- **kelas**: tahun_ajaran_id, nama ("TK A1"), tingkat (enum Tingkat), wali_kelas_id (FK guru, nullable), guru_pendamping_id (FK guru, nullable), kapasitas (int, default 20), hari_sekolah (json int[] nomor hari ISO untuk absensi murid; diisi dari `absensi.hari_kerja` saat kelas dibuat dan saat kolom ini ditambahkan)
- **kelas_murid**: kelas_id, murid_id, status (enum StatusKelasMurid, default aktif). Unique (kelas_id, murid_id). Aturan: 1 murid hanya boleh 1 kelas per tahun ajaran (validasi di service)
- **jenis_tagihan**: tahun_ajaran_id, nama ("SPP", "Uang Kegiatan", "Seragam"), deskripsi, nominal (unsigned bigint), periode (enum PeriodeTagihan), tingkat (nullable enum Tingkat; null = semua tingkat), is_aktif
- **keringanan**: murid_id, jenis_tagihan_id, tipe (enum TipeKeringanan), nilai (int; persen 1–100 atau rupiah), alasan, berlaku_mulai (date), berlaku_sampai (date nullable), dibuat_oleh (FK users)
- **tagihan**: kode (unique, `INV-YYYYMM-XXXXX`), murid_id, jenis_tagihan_id, tahun_ajaran_id, periode (date nullable, selalu tanggal 1 bulan tsb; null untuk tagihan sekali), nominal, potongan, total, jatuh_tempo (date), status (enum StatusTagihan), lunas_at (nullable), dibuat_oleh (FK users nullable; null = sistem), catatan. **Unique (murid_id, jenis_tagihan_id, periode)**, termasuk tagihan yang `dibatalkan`: tagihan bulanan yang dibatalkan tidak dibuat ulang, tetapi bisa diaktifkan kembali
- **pembayaran**: kode (unique, `PAY-YYYYMMDD-XXXXX`), tagihan_id, dibayar_oleh (FK users nullable), metode (enum MetodeBayar), jumlah, tanggal_bayar, bukti_path (nullable, private), bank_pengirim (nullable), nama_pengirim (nullable), status (enum StatusPembayaran), alasan_penolakan (nullable), diverifikasi_oleh (FK users nullable; petugas yang mencatat pembayaran tunai), diverifikasi_at, alasan_pembatalan (nullable), dibatalkan_oleh (FK users nullable), dibatalkan_at (nullable). 1 tagihan boleh punya banyak pembayaran `diterima` (cicilan); jumlahnya tidak melebihi `total`. `dibayar_oleh`, `bukti_path`, `bank_pengirim`, `nama_pengirim`, dan `alasan_penolakan` hanya terisi di riwayat transfer lama
- **pengumuman**: judul, slug (unique), isi (HTML, disanitasi), lampiran_path (nullable, private), lampiran_nama (nullable, nama file asli), lampiran_ukuran (nullable, byte), target (enum TargetPengumuman), is_publik (bool, tampil di landing; hanya boleh jika target `semua`), is_pinned (bool), penulis_id (FK users), published_at (nullable = draft), deleted_at
- **pengumuman_kelas**: pengumuman_id, kelas_id. **pengumuman_murid**: pengumuman_id, murid_id
- **agenda**: judul, deskripsi, tanggal_mulai, tanggal_selesai, jenis (enum JenisAgenda), is_publik, dibuat_oleh
- **kegiatan_kelas**: kelas_id, guru_id, tanggal, tema, judul, deskripsi. **kegiatan_foto**: kegiatan_kelas_id, path (private), caption, urutan
- **elemen_penilaian**: kode, nama, deskripsi, urutan, is_aktif
- **rapor**: murid_id, kelas_id, tahun_ajaran_id, semester (1/2), tinggi_badan (decimal nullable, cm), berat_badan (decimal nullable, kg), catatan_guru, status (enum StatusRapor), catatan_revisi (nullable), dibuat_oleh (FK guru), diajukan_at, disetujui_oleh (FK users nullable), terbit_at. Unique (murid_id, tahun_ajaran_id, semester)
- **rapor_detail**: rapor_id, elemen_penilaian_id, deskripsi (text), foto_path (nullable, private). Unique (rapor_id, elemen_penilaian_id)
- **pendaftaran**: kode (unique, `PPDB-YYYY-XXXX`), wali_murid_id (nullable; kosong untuk pendaftaran tanpa login, diisi akun wali otomatis saat NIS murid diisi), hubungan (nullable enum Hubungan; hubungan akun wali yang login dengan anak, dipakai saat menautkan ketika diterima; null untuk pendaftaran tanpa login), tahun_ajaran_id (diisi dari `ppdb.tahun_ajaran_id` saat mendaftar), tingkat_tujuan, nama_lengkap, nama_panggilan, jenis_kelamin, tempat_lahir, tanggal_lahir, nik, agama, alamat, anak_ke, kolom formulir data anak yang sama dengan murid (desa_kelurahan sampai kontak_utama) dan kolom centang berkas, status (enum StatusPendaftaran), status_sebelum_mundur (nullable enum StatusPendaftaran), catatan (nullable; alasan penolakan atau mengundurkan diri), diproses_oleh (nullable), diproses_at, murid_id (nullable, terisi saat diterima). Waktu persetujuan pernyataan = created_at
- **orang_tua**: murid_id (FK murid nullable, cascade), pendaftaran_id (FK pendaftaran nullable, cascade; tepat satu dari kedua FK terisi), peran (enum Hubungan: ayah, ibu, wali), status (nullable enum StatusOrangTua; ayah/ibu), hubungan (nullable enum HubunganWali; wali), hubungan_lainnya, nama, tempat_lahir, tanggal_lahir, agama, kewarganegaraan, pendidikan_terakhir (enum PendidikanTerakhir), pekerjaan (enum Pekerjaan), pekerjaan_lainnya, penghasilan (enum Penghasilan), alamat_sama_dengan_anak (bool), alamat_rumah, alamat_kantor, no_hp; semua isian nullable. Unique (murid_id, peran) dan (pendaftaran_id, peran). Data formulir, terpisah dari akun wali murid; baris pendaftaran disalin ke murid saat diterima
- **galeri_album**: judul, slug, deskripsi, cover_path, tanggal, is_publik. **galeri_foto**: galeri_album_id, path (public), caption, urutan
- **absensi**: user_id (FK users; guru atau Kepala Sekolah), tanggal (date), jenis (enum JenisAbsensi), status (nullable enum StatusAbsensi; hanya untuk jenis `masuk`), waktu (timestamp nullable, jam server saat absen; null untuk `tidak_hadir` dari scheduler dan baris yang dicatat Kepala Sekolah), latitude dan longitude (decimal 10,7 nullable), akurasi_meter (int nullable), jarak_meter (int nullable, jarak ke titik sekolah saat absen), foto_path (nullable, private; dikosongkan saat file dihapus setelah masa simpan), lampiran_path (nullable, private; foto atau PDF dari koreksi atau pencatatan Kepala Sekolah, dikosongkan bersama foto setelah masa simpan), keterangan (text nullable, maks 500; alasan dari peserta untuk izin, sakit, atau pulang lebih awal), pulang_awal (bool, default false; absen pulang sebelum jam pulang buka), susulan (bool, default false; dikirim lewat akses absen susulan), catatan_koreksi (nullable), dikoreksi_oleh (FK users nullable), dikoreksi_at (nullable). **Unique (user_id, tanggal, jenis)**
- **akses_absen_susulan**: user_id (FK users; peserta), tanggal (date), jenis (enum JenisAbsensi), catatan (text; alasan dari Kepala Sekolah), diberikan_oleh (FK users), berlaku_sampai (datetime; akhir hari akses diberikan), dipakai_at (nullable). Index (user_id, tanggal). Dihapus saat dicabut sebelum dipakai
- **absensi_murid**: murid_id (FK murid), kelas_id (FK kelas; kelas tempat absensi dicatat), tanggal (date), status (enum StatusAbsensiMurid), keterangan (nullable, maks 255), dicatat_oleh (FK users; pencatat terakhir). **Unique (murid_id, tanggal)**, index (kelas_id, tanggal)
- **libur_kelas**: kelas_id (FK kelas, cascade), tanggal_mulai (date), tanggal_selesai (date; sama dengan tanggal_mulai untuk libur satu hari), keterangan (maks 100). Index (kelas_id, tanggal_mulai). Rentang satu kelas tidak bertumpuk (diperiksa service)
- **pengaturan**: kunci (unique), nilai (json), grup (string: profil | landing | keuangan | ppdb | beranda | absensi)
- Tabel bawaan: personal_access_tokens (ditambah `fcm_token` VARCHAR(512) nullable), notifications, password_reset_tokens, jobs, failed_jobs, activity_log (spatie)

### Kunci pengaturan (seed default)

| kunci | isi |
|---|---|
| `profil.nama_sekolah` | "TK Tarbiyatul Athfal 8" |
| `profil.npsn`, `profil.alamat`, `profil.telepon`, `profil.email`, `profil.maps_embed_url` | string |
| `profil.logo` | path gambar |
| `profil.visi` | string |
| `profil.misi` | string[] |
| `profil.sejarah`, `profil.sambutan_kepsek` | string (HTML) |
| `landing.hero` | { judul, subjudul, gambar, cta_teks } |
| `landing.program` | { judul, deskripsi, ikon }[] |
| `landing.fasilitas` | { nama, deskripsi, gambar }[] |
| `landing.keunggulan` | { judul, deskripsi, ikon }[] |
| `keuangan.tanggal_jatuh_tempo` | int (default 10) |
| `keuangan.hari_pengingat` | int (default 3, H-3 sebelum jatuh tempo) |
| `ppdb.dibuka` | bool |
| `ppdb.tanggal_buka`, `ppdb.tanggal_tutup` | date |
| `ppdb.tahun_ajaran_id` | int (id tahun ajaran tujuan PPDB; wajib terisi dengan tahun ajaran yang ada sebelum `ppdb.dibuka` bisa `true`) |
| `ppdb.kuota` | int |
| `ppdb.info` | string (HTML: syarat, biaya, alur) |
| `beranda.info_wali` | { aktif: bool, judul: string (maks 100), isi: string (teks biasa, maks 1000), nada: NadaInfo, berlaku_sampai: date \| null }; judul dan isi wajib kalau `aktif`. Default nonaktif |
| `absensi.lokasi` | { latitude, longitude } \| null (default null; selama null semua absen ditolak) |
| `absensi.radius_meter` | int 10–5000 (default 100) |
| `absensi.batas_akurasi_meter` | int 5–1000 (default 100) |
| `absensi.jam_masuk` | { buka, batas_terlambat, tutup } format `HH:MM`, berurutan (default 06:30, 07:15, 09:00); jam bawaan untuk hari tanpa jam khusus |
| `absensi.jam_pulang` | { buka, tutup } format `HH:MM` (default 11:00, 15:00); jam bawaan untuk hari tanpa jam khusus |
| `absensi.jam_khusus` | { hari, jam_masuk: { buka, batas_terlambat, tutup }, jam_pulang: { buka, tutup } }[] (default kosong, urut `hari`). Jam per hari yang berlaku tetap setiap minggu: `hari` nomor hari ISO yang ada di `absensi.hari_kerja`, tidak dobel; jam masuk dan jam pulang wajib dan berurutan seperti jam bawaan. Hari yang tidak ada di daftar memakai `absensi.jam_masuk` dan `absensi.jam_pulang` |
| `absensi.jam_tanggal` | { mulai, selesai, keterangan, jam_masuk: { buka, batas_terlambat, tutup }, jam_pulang: { buka, tutup } }[] (default kosong, urut `mulai`, paling banyak 50). Jam untuk rentang tanggal tertentu, misalnya Ramadan atau pekan ujian: `mulai` dan `selesai` tanggal (selesai tidak sebelum mulai), `keterangan` wajib (maks 100), rentang tidak bertumpuk, jam berurutan seperti jam bawaan. Mengalahkan jam khusus dan jam bawaan pada tanggal di dalam rentang; tidak mengubah hari kerja dan tanggal libur |
| `absensi.hari_kerja` | int[] nomor hari ISO, 1 = Senin sampai 7 = Minggu (default 1–6); hanya absensi guru dan Kepala Sekolah, juga nilai awal `kelas.hari_sekolah` |
| `absensi.tanggal_libur` | date[] (default kosong); hanya absensi guru dan Kepala Sekolah |
| `absensi.masa_simpan_foto_bulan` | int 1–60 (default 6) |
| `absensi.tanggal_mulai` | date (default tanggal migration dijalankan); sebelum tanggal ini absen ditolak dan tidak ada yang ditandai tidak hadir |

## A5. Enum (nilai string, dipakai sama di BE & FE)

- **Role**: `super_admin`, `guru`, `wali_murid`
- **StatusAkun**: `aktif`, `nonaktif`
- **StatusMurid**: `aktif`, `lulus`, `pindah`, `keluar`
- **Hubungan**: `ayah`, `ibu`, `wali`
- **Tingkat**: `A`, `B`
- **StatusKelasMurid**: `aktif`, `naik`, `tinggal`, `lulus`, `keluar`
- **PeriodeTagihan**: `bulanan`, `sekali`
- **TipeKeringanan**: `persen`, `nominal`
- **StatusTagihan**: `belum_bayar`, `menunggu_verifikasi` (hanya data lama, tidak dibuat lagi), `lunas`, `terlambat`, `dibatalkan`
- **MetodeBayar**: `transfer` (hanya data lama, tidak dibuat lagi), `tunai`
- **StatusPembayaran**: `menunggu` dan `ditolak` (hanya data lama, tidak dibuat lagi), `diterima`, `dibatalkan`
- **TargetPengumuman**: `semua`, `guru`, `wali_murid`, `kelas`, `murid`
- **JenisAgenda**: `kegiatan`, `libur`, `rapat`, `lainnya`
- **StatusRapor**: `draft`, `diajukan`, `revisi`, `terbit`
- **StatusPendaftaran**: `diajukan`, `diverifikasi`, `diterima`, `ditolak`, `mengundurkan_diri`
- **Agama**: `Islam`, `Kristen`, `Katolik`, `Hindu`, `Buddha`, `Konghucu` (nilai = label)
- **Kewarganegaraan**: `wni`, `wna`
- **StatusYatimPiatu**: `tidak`, `yatim`, `piatu`, `yatim_piatu`
- **GolonganDarah**: `A`, `B`, `AB`, `O`, `tidak_tahu`
- **Imunisasi**: `bcg`, `hepatitis_b`, `polio`, `dpt`, `campak_mr`
- **StatusOrangTua**: `kandung`, `tiri`, `angkat`
- **HubunganWali**: `kakek`, `nenek`, `paman`, `bibi`, `kakak`, `lainnya`
- **PendidikanTerakhir**: `tidak_sekolah`, `sd`, `smp`, `slta`, `d1_d3`, `d4_s1`, `s2`, `s3`
- **Pekerjaan**: `tidak_bekerja`, `mengurus_rumah_tangga`, `pns_tni_polri`, `karyawan_swasta`, `karyawan_bumn`, `wiraswasta`, `pedagang`, `petani_peternak`, `nelayan`, `buruh`, `pensiunan`, `lainnya`
- **Penghasilan**: `di_bawah_500rb`, `500rb_1jt`, `1jt_2jt`, `2jt_5jt`, `5jt_20jt`, `di_atas_20jt`, `tidak_berpenghasilan`
- **NadaInfo**: `info`, `penting`, `peringatan`
- **JenisAbsensi**: `masuk`, `pulang`
- **StatusAbsensi**: `hadir`, `terlambat`, `tidak_hadir`, `izin`, `sakit`
- **StatusAbsensiMurid**: `hadir`, `izin`, `sakit`, `alpa`
- **ModulIzin**: `keuangan`, `konten_website`, `laporan_absensi`, `data_murid`, `pengumuman`
- **LevelIzin**: `lihat`, `kelola`
- **PresetIzin**: `bendahara`, `admin_website`, `admin_absensi`, `tata_usaha`

## A6. Flowchart

### Autentikasi & onboarding

```mermaid
flowchart TD
    A([Buka /login atau /mudarris/login]) --> B{Jenis pengguna}
    B -->|Guru / Kepsek| C[Masuk dengan Google]
    C --> D{ID token sah dan email terdaftar?}
    D -->|Tidak| C
    D -->|Ya| E{Status akun}
    B -->|Kepsek dengan password| C2[Isi email + password]
    C2 --> D2{Kredensial valid?}
    D2 -->|Tidak| C2
    D2 -->|Ya| E
    E -->|nonaktif| G[Tampilkan pesan]
    E -->|aktif| H[Dashboard sesuai role]
    Z([Kepsek mengisi NIS murid aktif yang belum punya wali]) --> Z1[Akun wali otomatis: username NIS, password kode di kartu akun, wajib ganti password]
    Z1 --> Z2[Kepsek mencetak kartu akun PDF untuk wali]
    B -->|Wali Murid| I[Isi NIS anak + password]
    I --> J{Kredensial valid?}
    J -->|Tidak| I
    J -->|Ya| K{Status akun}
    K -->|nonaktif| G
    K -->|aktif| L{wajib_ganti_password?}
    L -->|Ya| M[Ganti password awal, tidak boleh tanggal lahir anak atau password awal]
    M --> N{profil_lengkap?}
    L -->|Tidak| N
    N -->|Tidak| O[Onboarding: nama, no HP, alamat, pekerjaan wajib; NIK opsional]
    N -->|Ya| H
    O --> H
    H -->|Wali punya kakak/adik| P[Tambah anak: NIS + tanggal lahir]
    P --> Q{Cocok?}
    Q -->|Tidak| P
    Q -->|Ya| R{Akun otomatis anak itu sudah dipakai?}
    R -->|Belum| R1[Akun otomatis dinonaktifkan + tautan dilepas]
    R -->|Sudah| R2[Anak tertaut ke kedua akun]
    R1 --> S[Anak tertaut ke akun yang login]
    R2 --> S
    T([Kepsek menambah guru: nama + email Google]) --> U[Akun guru aktif tanpa password]
    U --> V[Guru masuk dengan Google, sub Google disimpan saat login pertama]
```

### Tagihan bulanan & pembayaran

```mermaid
flowchart TD
    A([Scheduler tgl 1 pukul 00:10 WIB]) --> B[Ambil tahun ajaran aktif]
    B -->|Tidak ada / bulan di luar TA aktif| B2[Notifikasi Kepsek: tagihan bulan ini belum dibuat]
    B --> C[Ambil jenis_tagihan bulanan aktif]
    C --> D[Loop murid aktif yang punya kelas di TA aktif]
    D --> E{Jenis tagihan sesuai tingkat murid?}
    E -->|Tidak| D
    E -->|Ya| F{Tagihan periode ini sudah ada, termasuk yang dibatalkan?}
    F -->|Ya| D
    F -->|Tidak| G[Hitung potongan dari keringanan yang berlaku]
    G --> H[Buat tagihan status belum_bayar, jatuh tempo tgl pengaturan]
    H --> I[Notifikasi ke semua wali murid tsb]
    J([Scheduler harian 07:00 WIB]) --> K{H-N sebelum jatuh tempo?}
    K -->|Ya| L[Kirim pengingat ke wali]
    J --> M{Lewat jatuh tempo & belum_bayar?}
    M -->|Ya| N[Status terlambat + notifikasi tunggakan]
    O([Wali bayar tunai di sekolah]) --> P[Petugas keuangan atau wali kelas catat jumlah yang diterima]
    P --> Q{Jumlah 1 sampai sisa tagihan?}
    Q -->|Tidak| P
    Q -->|Ya| R[Pembayaran diterima, kwitansi PDF tersedia, notifikasi ke wali]
    R --> S{Sisa tagihan 0?}
    S -->|Ya| U[Tagihan lunas]
    S -->|Tidak| V[Tagihan tetap belum_bayar / terlambat dengan sisanya]
    V --> O
    W([Kepsek batalkan pembayaran salah catat + alasan]) --> X[Sisa dihitung ulang, tagihan lunas kembali ke belum_bayar / terlambat]
    X --> O
```

### Rapor

```mermaid
flowchart TD
    A([Guru buka menu Rapor]) --> B[Pilih kelas & semester]
    B --> C[Buat / buka rapor murid: status draft]
    C --> D[Isi tinggi, berat, deskripsi tiap elemen, catatan guru]
    D --> E[Ajukan]
    E --> F[Status diajukan + notifikasi ke Kepsek]
    F --> G{Kepsek review, boleh memperbaiki isi}
    G -->|Minta revisi + catatan| H[Status revisi + notifikasi guru]
    H --> D
    G -->|Terbitkan| I[Status terbit]
    I --> J[Sekolah cetak rapor dan bagikan ke wali]
    I -->|Kepsek tarik + catatan| H
```

### PPDB

```mermaid
flowchart TD
    A([Orang tua buka halaman PPDB publik / wali buka menu PPDB]) --> B{PPDB dibuka & kuota tersedia?}
    B -->|Tidak| C[Tampilkan info PPDB ditutup]
    B -->|Ya| D[Isi formulir: data anak, kesehatan, orang tua & wali, konfirmasi + centang pernyataan]
    D --> F[Status diajukan + kode pendaftaran + notifikasi Kepsek]
    F --> F1[Pendaftar tanpa login cek status dengan kode + tanggal lahir anak]
    F --> E[Pendaftar bawa akta, KK, dan pas foto ke sekolah]
    E --> E1[Kepsek mencentang KK dan akta yang diterima]
    E1 --> G{Kepsek cek data formulir}
    G -->|Data sudah dicek| H[Status diverifikasi]
    G -->|Tolak + alasan| I[Status ditolak + notifikasi wali kalau sudah punya akun]
    H --> J{Keputusan akhir}
    J -->|Terima + pilih kelas opsional, peringatan kalau berkas belum lengkap| K[Buat murid tanpa NIS dari formulir + masukkan kelas]
    K --> K1{Didaftarkan wali yang login?}
    K1 -->|Ya| K2[Tautkan ke akun wali itu]
    K1 -->|Tidak| K3[Menunggu NIS]
    K3 --> K4[Kepsek mengisi NIS: akun wali otomatis dibuat]
    K2 --> L[Status diterima + notifikasi ke akun wali]
    K4 --> L
    J -->|Tolak| I
    M([Pendaftar tidak jadi masuk]) --> M1{Sudah diterima?}
    M1 -->|Belum| M2[Status mengundurkan diri + alasan opsional; bisa dikembalikan ke status sebelumnya]
    M1 -->|Sudah, murid belum punya tagihan, rapor, absensi| M3[Mengundurkan diri, murid dihapus: NIS, NISN, NIK dikosongkan, akun otomatis belum dipakai dinonaktifkan]
    M1 -->|Sudah, murid sudah punya riwayat| M4[Ditolak: ubah status murid menjadi Keluar]
```

### Absensi guru dan Kepala Sekolah

```mermaid
flowchart TD
    A([Guru / Kepsek buka /mudarris/absensi]) --> B["Status hari ini: hari kerja, jam, absensi tercatat, boleh_lebih_awal"]
    B --> C{Absen apa?}
    C -->|Masuk| C1{Sudah tanggal mulai, hari kerja, bukan tanggal libur, dan jam masuk hari ini terbuka?}
    C1 -->|Tidak| D[Tombol absen tidak aktif + keterangan]
    C1 -->|Ya, datang| E[Ambil lokasi perangkat + swafoto]
    C1 -->|"Ya, izin atau sakit"| E2[Isi keterangan + foto, tanpa lokasi]
    C -->|Pulang| C2{Jam pulang hari ini terbuka, atau boleh_lebih_awal?}
    C2 -->|Tidak| D
    C2 -->|Jam pulang terbuka| E
    C2 -->|Sebelum jam pulang buka| E3[Isi alasan pulang lebih awal + lokasi perangkat + foto dari kamera atau galeri]
    E --> F[Kirim jenis, koordinat, akurasi, foto, keterangan opsional]
    E3 --> F
    E2 --> F2[Kirim jenis masuk, status izin atau sakit, keterangan, foto]
    F --> G{"Backend dengan jam server: jam (sebelum jam pulang buka butuh alasan), belum absen jenis ini, pulang setelah masuk hadir atau terlambat, akurasi, jarak dalam radius?"}
    F2 --> G2{Backend dengan jam server: jam masuk terbuka, belum absen masuk hari ini?}
    G -->|Tidak| H[Ditolak dengan pesan sebabnya]
    G2 -->|Tidak| H
    H --> C
    G -->|Ya, masuk| I[Simpan: hadir, atau terlambat kalau lewat batas terlambat]
    G -->|Ya, pulang| J["Simpan absen pulang, pulang_awal kalau sebelum jam pulang buka"]
    G2 -->|Ya| I2["Simpan izin atau sakit dengan waktu server, tanpa koordinat; hari itu tidak ada absen pulang"]
    I --> T[Notifikasi absensi_tercatat ke peserta]
    J --> T
    I2 --> T
    K([Scheduler tiap 10 menit]) --> L{Hari ini dan 7 hari ke belakang: hari kerja, tidak sebelum tanggal mulai, jam masuk hari itu sudah tutup?}
    L -->|Ya| M[Peserta aktif tanpa absen masuk hari itu: tidak_hadir]
    S([Kepsek buka absensi harian atau riwayat peserta]) --> N{Absensi yang perlu diperbaiki sudah ada?}
    M --> N
    I --> N
    N -->|Absen masuk sudah ada| V["Koreksi status: hadir, terlambat, tidak_hadir, izin, atau sakit + catatan wajib"]
    N -->|Belum ada| W["Catat absen masuk (hadir, terlambat, izin, sakit) atau absen pulang yang terlupa + catatan wajib, tanpa waktu, lokasi, dan foto; absen pulang hanya kalau absen masuk hadir atau terlambat"]
    V --> X[Notifikasi absensi_dikoreksi ke peserta, kecuali Kepsek mengubah absensinya sendiri]
    W --> X
    O([Scheduler harian 01:00 WIB]) --> P[Hapus file foto yang melewati masa simpan, data absensi tetap]
    Q([Kepsek menambah tanggal libur]) --> R[Hapus tidak_hadir otomatis yang belum dikoreksi pada tanggal itu]
    SA([Kepsek beri akses absen susulan: peserta, hari ini atau hari kerja terakhir, jenis, catatan]) --> SB[Notifikasi absensi_susulan_diberikan ke peserta]
    SB --> SC{Peserta kirim swafoto sebelum 23:59 hari itu, akses belum dipakai?}
    SC -->|Tidak| SD[Ditolak: kedaluwarsa atau sudah dipakai]
    SC -->|Ya| SE["Simpan susulan tanpa lokasi dan jam: masuk hadir (ganti tidak_hadir scheduler), pulang hanya setelah masuk hadir atau terlambat"]
    SE --> T
```

### Absensi murid

```mermaid
flowchart TD
    A([Wali kelas, guru pendamping, atau Kepsek buka tab Absensi kelas]) --> B[Pilih tanggal]
    B --> C{Tidak setelah hari ini, hari sekolah kelas, bukan libur kelas, di dalam tahun ajaran kelas?}
    C -->|Tidak| D[Isian terkunci + alasan]
    C -->|Ya| E[Semua murid aktif tampil, bawaan hadir atau status yang sudah tersimpan]
    E --> F[Ubah status: hadir, izin, sakit, alpa + keterangan opsional]
    F --> G[Simpan semua murid dalam satu transaksi]
    G --> H[Rekap bulanan per murid + ekspor Excel / PDF, hanya tanggal yang masih hari sekolah dan bukan libur kelas]
    I([Wali kelas atau Kepsek buka tab Hari Sekolah]) --> J[Pilih hari sekolah mingguan / tambah atau hapus libur: satu tanggal atau rentang + keterangan]
    J --> K{Libur di dalam tahun ajaran kelas dan tidak bertumpuk?}
    K -->|Tidak| J
    K -->|Ya| L[Simpan; absensi yang sudah tercatat tetap ada tetapi tidak dihitung rekap selama tanggalnya libur]
    L --> C
```

### Hak akses guru

```mermaid
flowchart TD
    A([Kepala Sekolah buka Hak Akses Guru]) --> B[Daftar modul, level, preset, dan guru beserta izinnya]
    B --> C{Cara mengatur}
    C -->|Preset| D[Izin guru diganti isi preset]
    C -->|Per modul| E[Pilih lihat, kelola, atau tanpa izin untuk tiap modul]
    D --> F[Simpan + log aktivitas izin: sebelum dan sesudah]
    E --> F
    G([Guru mengirim request]) --> H{Backend: izin modul di database cukup?}
    H -->|Tidak| I[403 FORBIDDEN dengan izin yang perlu diminta]
    H -->|Ya| J[Data sesuai cakupan izin]
    I --> K[FE menampilkan pesan tanpa akses dan memuat ulang izin dari auth/me]
```

### Status murid dan import

```mermaid
flowchart TD
    A([Ubah status satu murid, murid terpilih, atau satu kelas]) --> B{Tanggal, tahun lulus, kelas tujuan valid?}
    B -->|Tidak| C[Ditolak dengan pesan sebabnya]
    B -->|Ya| D[Simpan status + riwayat; penempatan kelas aktif ditutup atau dibuka lagi]
    D --> E[Murid non-aktif tidak ikut generate tagihan; tagihan lama tetap]
    F([Unggah template atau Excel rekapan guru, agama dan tanggal masuk bawaan opsional]) --> G[Pratinjau: judul dikenali, bawaan diterapkan, setiap baris valid atau invalid + alasan, tanpa menyimpan]
    G --> H[Konfirmasi: periksa ulang, simpan semua baris valid dalam satu transaksi]
    H --> I{Status baris}
    I -->|Aktif| J[Murid tanpa NIS + kelas kalau diisi; akun wali dibuat saat NIS diisi]
    I -->|Lulus, pindah, keluar| K[Murid tanpa NIS dan tanpa akun wali]
    H --> L[Hasil + baris gagal untuk diunduh, diperbaiki, dan diimpor ulang]
```

### NIS murid

```mermaid
flowchart TD
    A([Murid ditambahkan, diimpor, atau diterima dari PPDB]) --> B[Menunggu NIS, belum ada akun wali]
    B --> C{Cara Kepsek mengisi}
    C -->|Satu murid| D[Isi NIS di detail murid]
    C -->|Tabel di web| E[Ketik NIS beberapa murid, Simpan Semua]
    C -->|Excel| F[Unduh daftar menunggu NIS, isi kolom nis, unggah]
    E --> G[Pratinjau per baris + jumlah akun wali yang akan dibuat]
    F --> G
    G --> H[Simpan: baris valid dalam satu transaksi, baris gagal dilaporkan]
    D --> I{Murid aktif dan belum punya wali?}
    H --> I
    I -->|Ya| J[Akun wali otomatis: username NIS]
    I -->|Tidak| K[NIS tersimpan tanpa akun baru]
    L([Kepsek mengubah NIS]) --> M[Username akun yang memakai NIS lama ikut diganti + notifikasi ke wali]
```

## A7. Kontrak API

**Base URL:** `{BE_URL}/api/v1`. Auth: header `Authorization: Bearer {token}` (Sanctum). Semua respons JSON.

**Format respons sukses:**
```json
{ "success": true, "message": "Berhasil", "data": {}, "meta": null }
```
**Respons list berpaginasi** (`?page=1&per_page=15`, default 15, max 100):
```json
{ "success": true, "message": "Berhasil", "data": [], "meta": { "current_page": 1, "per_page": 15, "total": 120, "last_page": 8 } }
```
**Respons error:**
```json
{ "success": false, "message": "Data tidak valid", "code": "VALIDATION_ERROR", "errors": { "email": ["Email wajib diisi."] } }
```
Kode error: `UNAUTHENTICATED` (401), `FORBIDDEN` (403), `ACCOUNT_INACTIVE` (403), `PASSWORD_WAJIB_DIGANTI` (403, akun wali masih memakai password awal; semua endpoint login selain `GET /auth/me`, `PUT /auth/password`, dan `POST /auth/logout`), `NOT_FOUND` (404), `VALIDATION_ERROR` (422), `BUSINESS_RULE` (422, pelanggaran aturan bisnis), `TOO_MANY_REQUESTS` (429), `SERVER_ERROR` (500).

Status HTTP di luar daftar di atas dipetakan ke kode terdekat: 405 (metode HTTP salah) → 404 `NOT_FOUND`; 413 (unggahan melebihi batas server) → 422 `VALIDATION_ERROR` dengan pesan "Ukuran file terlalu besar. Maksimal 5 MB per file."; status 4xx lain → 422 `VALIDATION_ERROR`; 503 (pemeliharaan) → 503 `SERVER_ERROR`. Login Google yang tidak bisa diproses karena `GOOGLE_CLIENT_ID` belum diisi atau kunci publik Google tidak bisa diunduh → 503 `SERVER_ERROR`.

**Bentuk data:** field yang selalu dikirim di sebuah respons ditulis wajib (required) di OpenAPI; yang opsional hanya field yang bergantung role (misalnya `kelas`/`murid` pengumuman) atau hanya ada di satu respons. Bentuk detail yang berbeda dari bentuk daftar punya skema sendiri (misalnya `TagihanDetailResource` untuk `GET /tagihan/{id}`).

**Konvensi query list:** `?search=`, `?sort=nama` / `?sort=-created_at`, `?filter[status]=aktif`, `?filter[kelas_id]=3`. Filter boolean (misal `filter[dibaca]`) menerima `true`/`false` atau `1`/`0`. Tanggal format `YYYY-MM-DD`, datetime ISO 8601 dengan offset `+07:00`. Uang = integer rupiah. `search` yang mencari murid memakai nama dan NIS; NISN hanya di `GET /murid`.

**File private:** semua `*_url` untuk file private (foto kegiatan, foto murid, foto rapor, bukti bayar, lampiran pengumuman) adalah signed URL `GET /media/{token}` yang **bisa langsung dipakai di `<img>` / `<a>` tanpa header Authorization** dan berlaku **30 menit**. Setelah kedaluwarsa, ambil ulang datanya untuk mendapat URL baru. Hak akses dicek saat URL dibuat, jadi URL hanya dikirim ke pengguna yang berhak; siapa pun yang memegang URL bisa membukanya selama masa berlaku.

**Singkatan role:** SA = super_admin, G = guru, K = petugas keuangan (SA atau guru dengan izin `keuangan` `kelola`), W = wali_murid, Pub = publik. `Izin(modul, level)` = SA atau guru dengan izin modul itu di level tersebut atau lebih tinggi (A2.13); tanpa izin dibalas 403 `FORBIDDEN` dengan pesan izin yang perlu diminta.

**Scoping data otomatis:** endpoint yang sama mengembalikan data berbeda per role. G hanya melihat kelas yang dia ampu (wali kelas / pendamping) di TA aktif, kecuali data modul yang izin lihatnya dia punya (A2.13). W hanya melihat anaknya sendiri. SA melihat semua.

### Publik
- `GET /public/profil` — Pub — semua pengaturan grup profil + landing
- `GET /public/pengumuman` — Pub — pengumuman `is_publik` & terbit, berpaginasi
- `GET /public/pengumuman/{slug}` — Pub
- `GET /public/pengumuman/{slug}/lampiran` — Pub — file lampiran pengumuman publik yang sudah terbit (stream, alamat tetap, tidak kedaluwarsa); pengumuman lain atau tanpa lampiran → 404 `NOT_FOUND`
- `GET /public/agenda?bulan=YYYY-MM` — Pub — agenda `is_publik`
- `GET /public/galeri` — Pub — album publik
- `GET /public/galeri/{slug}` — Pub — album + foto
- `GET /public/guru` — Pub — guru aktif `tampil_di_landing` (nama, jabatan, foto)
- `GET /public/ppdb` — Pub — status buka, tanggal, kuota, sisa kuota, info
- `POST /public/pendaftaran` — Pub — JSON tanpa unggahan, isian dan aturan sama dengan `POST /pendaftaran` (jadwal, kuota, NIK dobel) → 201 `{ kode, status, nama_panggilan, tingkat_tujuan, tahun_ajaran { id, nama }, catatan, diproses_at, created_at }`. NIK yang sudah tercatat dibalas satu pesan yang sama untuk murid dan pendaftar lain. Rate limit 3/jam per IP (formulir yang isiannya salah, `VALIDATION_ERROR`, tidak dihitung) dan 10 pengiriman/menit per IP
- `GET /public/pendaftaran/status?kode=&tanggal_lahir=` — Pub — bentuk sama dengan respons `POST /public/pendaftaran` (`catatan` = alasan penolakan, null untuk status lain); kode atau tanggal lahir tidak cocok → 404 `NOT_FOUND`. Rate limit 10/menit per IP, 20 kegagalan/hari per kode, dan 50 kegagalan/hari per IP

### Auth
- `POST /auth/staff/login` — Pub — Kepala Sekolah: `{ email, password, perangkat? }` → `{ token, user }` (`user.role` = `super_admin`). Guru tidak punya password dan ditolak dengan balasan yang sama seperti password salah. Rate limit 3/menit per IP+email, 10/menit per IP, dan 20 kegagalan/jam per email
- `POST /auth/staff/google` — Pub — guru dan Kepala Sekolah: `{ credential, perangkat? }` (`credential` = ID token dari Google Identity Services) → `{ token, user }`, bentuk sama dengan login staff (`user.role` = `super_admin` | `guru`, dipakai FE untuk memilih dashboard). BE memverifikasi tanda tangan, `aud` = `GOOGLE_CLIENT_ID`, `iss` Google, `exp`, dan `email_verified = true`; email yang dikirim FE tidak pernah dipakai. Email di token dicocokkan tanpa membedakan huruf besar ke akun guru atau Kepala Sekolah; endpoint ini tidak pernah membuat akun. Token tidak sah, email belum terverifikasi, email tidak terdaftar (selalu pesan yang sama), akun Google yang berbeda dari yang pertama kali dipakai, dan login pertama dengan email di luar Gmail dan Google Workspace (tanpa klaim `hd`) → 422 `VALIDATION_ERROR` di field `credential`; akun nonaktif → 403 `ACCOUNT_INACTIVE`. Rate limit 10/menit per IP
- `POST /auth/wali/login` — Pub — wali murid: `{ username, password, perangkat? }` (username = NIS anak, huruf kecil dan spasi dinormalkan) → `{ token, user }` (`user.role` = `wali_murid`). Rate limit 5/menit per IP+username, 20/menit per IP, serta 10 kegagalan/jam dan 30/hari per username. Akun dengan `wajib_ganti_password = true` tetap mendapat token
- Akun yang tidak terdaftar, password salah, dan akun dengan role yang bukan milik endpoint itu mendapat balasan 422 yang sama persis (staff: "Email atau password salah." di field `email`; wali: "NIS atau password salah." di field `username`). Status akun dicek setelah password benar. Balasan 429 membawa header `Retry-After` (detik).
- `perangkat`: `web` | `mobile`, opsional, default `web`; dipakai sebagai nama token Sanctum.
- `POST /auth/forgot-password` — Pub — `{ email }` (hanya Kepala Sekolah; guru login lewat Google, wali meminta reset ke sekolah). Email berisi tautan ke halaman FE `/mudarris/reset-password?token=&email=`. Balasan dan lama responsnya sama untuk email terdaftar dan tidak; paling banyak 3 email per jam. Rate limit 5/menit per IP, bersama `reset-password`
- `POST /auth/reset-password` — Pub — `{ token, email, password, password_confirmation }` (hanya Kepala Sekolah)
- `GET /auth/me` — semua — user + profil (guru/wali) + untuk W: daftar anak ringkas
- `POST /auth/logout` — semua
- `PUT /auth/profil` — semua — multipart (avatar opsional)
- `PUT /perangkat` — semua — `{ fcm_token }` → `data` null. Mendaftarkan HP yang sedang dipakai untuk menerima push selama login itu berlaku; dikirim aplikasi mobile setelah masuk dan setiap token FCM-nya berganti. Token FCM yang sama dilepas dari login lain (A2.11)
- `PUT /auth/password` — SA, W — `{ current_password, password, password_confirmation }`. Guru tidak punya password (403 `FORBIDDEN`). Untuk W, password baru tidak boleh sama dengan tanggal lahir anak mana pun (DDMMYYYY) atau password awalnya; setelah berhasil `wajib_ganti_password = false`. Password lama yang salah dibatasi 10/jam dan 30/hari per user

**Bentuk `user` di respons auth:**
```json
{
  "id": 1, "name": "…", "email": "…", "username": null, "role": "guru", "status": "aktif",
  "wajib_ganti_password": false, "no_hp": "…", "avatar_url": "…",
  "guru": { "id": 3, "kelas_diampu": [{ "id": 2, "nama": "TK A1" }] },
  "wali_murid": null,
  "izin": { "keuangan": "kelola", "konten_website": null, "laporan_absensi": null, "data_murid": "lihat", "pengumuman": null }
}
```
Untuk W: `"email": null`, `"username": "TA20260001"` (NIS anak), `wajib_ganti_password` sesuai akun, dan `"wali_murid": { "id": 5, "profil_lengkap": true, "nik": "…" | null, "alamat": "…" | null, "pekerjaan": "…" | null, "anak": [{ "id": 9, "nama_panggilan": "…", "status": "aktif", "kelas": "TK B2", "foto_url": "…" }] }`. `izin` berisi kelima modul dengan nilai `lihat`, `kelola`, atau `null`: SA `kelola` semua, W `null` semua.

### Dashboard
- `GET /dashboard` — semua — payload sesuai role; W bisa kirim `?murid_id=`
  - SA: `{ statistik: { murid_aktif, guru_aktif, kelas, wali_murid }, keuangan_bulan_ini: { total_tagihan, terbayar, belum_terbayar, persen_lunas }, grafik_pemasukan: [{ bulan: "2026-01", total }] (12 bulan), tertunda: { rapor_diajukan, pendaftaran_baru, murid_menunggu_nis, murid_data_belum_lengkap }, pengumuman_terbaru[], agenda_mendatang[] }`. `guru_aktif` tidak menghitung profil guru milik Kepala Sekolah.
  - G: `{ kelas_saya[] (id, nama, jumlah_murid), progres_rapor: { total, draft, diajukan, revisi, terbit }, kegiatan_terbaru[], pengumuman_terbaru[], agenda_mendatang[], keuangan_kelas: { lunas, belum } }`. `keuangan_kelas` menghitung tagihan murid kelasnya yang jatuh tempo bulan ini; tagihan yang baru dicicil masuk `belum`.
  - W: `{ anak: {…, data_lengkap}, tagihan_aktif[] , total_belum_bayar, kegiatan_terbaru[], pengumuman_terbaru[], agenda_mendatang[], info_sekolah }`. `total_belum_bayar` = jumlah `sisa` tagihan di `tagihan_aktif`. `info_sekolah` = `{ judul, isi, nada, berlaku_sampai }` dari pengaturan `beranda.info_wali`, atau `null` kalau tidak aktif atau sudah lewat `berlaku_sampai` (tanggal itu sendiri masih tampil)

### Guru (manajemen)
- `GET /guru` — SA — filter status (`aktif` | `nonaktif`), search. Tidak termasuk profil guru milik Kepala Sekolah. Data guru memuat `izin` (bentuk sama dengan di `user`)
- `GET /guru/{id}` — SA — termasuk profil guru milik Kepala Sekolah. Data guru memuat `terhubung_google` (bool: sudah pernah masuk dengan Google); nilai `sub` Google tidak pernah dikirim
- `POST /guru` — SA — `{ name, email, no_hp, jenis_kelamin, nip?, nuptk?, tempat_lahir?, tanggal_lahir?, alamat?, pendidikan_terakhir?, jabatan?, tampil_di_landing?, foto? }` → 201, data guru. Akun langsung aktif tanpa password. `email` = email akun Google guru, disimpan huruf kecil dan unik tanpa membedakan huruf besar; guru login lewat `POST /auth/staff/google`
- `PUT /guru/{id}` — SA — termasuk `tampil_di_landing`; izin diubah lewat `PUT /guru/{id}/izin`. Mengganti `email` melepas akun Google yang sudah terikat dan mencabut semua token guru itu. Kepala Sekolah yang mengganti email akunnya sendiri wajib mengirim `current_password` (salah atau kosong → 422 `VALIDATION_ERROR` di field itu, ikut batas password lama yang salah)
- `PATCH /guru/{id}/status` — SA — `{ status: aktif|nonaktif }` (nonaktif = cabut semua token dan login ditolak `ACCOUNT_INACTIVE`). Guru tidak bisa dihapus; tidak ada `DELETE /guru/{id}`. Ditolak untuk profil guru milik Kepala Sekolah (422 `BUSINESS_RULE`)
- `GET /izin` — SA — `{ modul: [{ kode, label, deskripsi }], level: [{ kode, label }], preset: [{ kode, nama, izin }] }`
- `PUT /guru/{id}/izin` — SA — `{ izin: { keuangan, konten_website, laporan_absensi, data_murid, pengumuman } }` (kelima kunci wajib, nilai `lihat` | `kelola` | `null`) → data guru; mengganti seluruh izin, dicatat di log aktivitas `izin` (sebelum dan sesudah). Profil guru milik Kepala Sekolah → 422 `BUSINESS_RULE`
- `POST /guru/{id}/izin/preset` — SA — `{ preset }` → data guru; izin diganti isi preset, log aktivitas `izin` event `preset_diterapkan`
- `POST /guru/{id}/reset-google` — SA — mengosongkan akun Google yang terikat (`google_sub`) supaya guru bisa masuk dengan akun Google baru beremail sama → data guru. Semua token guru itu dicabut (token lama dibalas 401). Ditolak (422 `BUSINESS_RULE`) kalau guru belum pernah masuk dengan Google

### Tahun ajaran & kelas
- `GET|POST /tahun-ajaran`, `PUT|DELETE /tahun-ajaran/{id}` — SA (GET: SA, G)
- `POST /tahun-ajaran/{id}/aktifkan` — SA — menonaktifkan yang lain
- `GET /kelas?filter[tahun_ajaran_id]=` — SA, G(scoped)
- `POST /kelas`, `PUT|DELETE /kelas/{id}` — SA
- `GET /kelas/{id}` — SA, G(scoped) — detail + murid; murid yang sudah pindah, keluar, atau lulus dari kelas itu hanya tampil untuk SA dan Izin(data_murid, lihat)
- `POST /kelas/{id}/murid` — SA — `{ murid_ids: [] }` (cek kapasitas & 1 kelas per TA)
- `DELETE /kelas/{id}/murid/{murid_id}` — SA
- `POST /kelas/kenaikan` — SA — `{ tahun_ajaran_tujuan_id, penempatan: [{ murid_id, kelas_tujuan_id | null, status: naik|tinggal|lulus }] }`

### Murid & wali
- `GET /murid` — SA dan Izin(data_murid, lihat) semua murid, G(scoped), W(anak sendiri) — filter kelas_id, status, tingkat, tahun_lulus, menunggu_nis (`true`: `nis` null), data_lengkap (`false`: "Data belum lengkap"), search; sort `tahun_lulus`. `nis` null selama murid menunggu NIS. Data murid memuat `tahun_lulus`, `sekolah_tujuan`, `keterangan_status`, `data_lengkap`, tanpa `nik`
- `GET /murid/{id}` — sama dengan daftar — detail + kelas aktif + wali + isian formulir data murid (A2.16) + `orang_tua: { ayah, ibu, wali }` + `data_kurang` (field wajib yang kosong) + `berkas: { kartu_keluarga, akta_kelahiran }` (`{ diterima_at, diterima_oleh }` atau null) + `riwayat_status`. `nik` hanya untuk SA, Izin(data_murid, lihat), dan W anak itu; guru pengampu tanpa izin tidak menerima field itu. Bentuk lengkap di `docs/kontrak-api-fitur-baru.md` bagian 8. Riwayat status (terbaru dulu: `{ id, status_lama, status_baru, tanggal, tahun_lulus, sekolah_tujuan, keterangan, diubah_oleh: { id, nama } | null, created_at }`)
- `POST /murid`, `PUT /murid/{id}`, `DELETE /murid/{id}` — Izin(data_murid, kelola) (multipart foto). Menerima isian formulir data murid dan objek `ayah`, `ibu`, `wali`; yang wajib hanya data diri lama, kontak utama diperiksa (A2.16), NIK unik. `PUT /murid/{id}` tidak menerima `status` dan `tanggal_keluar` (422 `VALIDATION_ERROR`). `POST /murid` membuat murid tanpa NIS dan tanpa akun wali (`nis` null, `wali` kosong); akun dibuat saat NIS diisi (A2.1). `DELETE /murid/{id}` ditolak (422 `BUSINESS_RULE`) untuk murid yang sudah punya tagihan, rapor, absensi, atau data PPDB, dan menonaktifkan akun otomatis murid itu kalau belum pernah dipakai. Ketiganya dicatat di log aktivitas `murid` tanpa isi datanya
- `PATCH /murid/{id}/berkas` — Izin(data_murid, kelola) — `{ kartu_keluarga?: bool, akta_kelahiran?: bool }` (minimal satu) → detail murid; `true` mencentang (waktu dan pencentang dicatat), `false` menghapus centang
- `GET /murid/{id}/kartu-akun` — Izin(data_murid, kelola) — PDF A6: kop sekolah, nama anak, kelas, NIS sebagai username, password awal (kode yang sama setiap kartu diunduh, juga setelah wali mengganti password-nya), alamat login website. Karakter NIS yang tidak aman untuk nama file (misalnya garis miring) diganti `-` di nama file. Ditolak (422 `BUSINESS_RULE`) kalau NIS belum diisi atau tidak ada akun wali aktif dengan username NIS itu
- `PATCH /murid/{id}/status` — Izin(data_murid, kelola) — `{ status, tanggal, tahun_lulus?, sekolah_tujuan?, keterangan? }` → detail murid. `tanggal` tidak setelah hari ini; `tahun_lulus` wajib untuk `lulus` dan dilarang untuk status lain; `sekolah_tujuan` hanya untuk `pindah`. Lulus/pindah/keluar menutup penempatan di TA aktif (`lulus`/`keluar`); aktif kembali membukanya lagi. 422 `BUSINESS_RULE`: status sama, tanggal sebelum tanggal masuk, tahun lulus sebelum tahun masuk, kelas penuh saat diaktifkan kembali
- `POST /murid/status-massal` — Izin(data_murid, kelola) — isian yang sama ditambah `murid_ids` atau `kelas_id` (murid berpenempatan aktif di kelas itu) → `{ diubah, dilewati }`; satu transaksi, murid berstatus sama dilewati
- `GET /murid/tahun-lulus` — Izin(data_murid, lihat) — `int[]` tahun lulus yang punya alumni, terbaru dulu
- `GET /murid/import/template` — Izin(data_murid, kelola) — file .xlsx (sheet Murid dan Petunjuk)
- `POST /murid/import/pratinjau` — Izin(data_murid, kelola) — multipart `file` (.xlsx/.csv, maks 2 MB, maks 500 baris; template atau Excel rekapan guru), `agama` (enum `Agama`) dan `tanggal_masuk` (`YYYY-MM-DD`, tidak setelah hari ini) opsional sebagai nilai bawaan untuk baris yang kolomnya kosong → `{ ringkasan: { total, valid, invalid }, baris: [{ nomor, data, valid, alasan[] }] }` tanpa menyimpan
- `POST /murid/import` — Izin(data_murid, kelola) — file dan nilai bawaan yang sama → `{ dibuat, gagal[], laporan_gagal }` (`laporan_gagal` = file .xlsx baris gagal dalam base64, null kalau tidak ada); baris valid disimpan dalam satu transaksi, tanpa NIS dan tanpa akun wali. Rincian kolom dan aturan baris di `docs/kontrak-api-fitur-baru.md`
- `PATCH /murid/{id}/nis` — SA — `{ nis }` → detail murid. Mengisi atau mengubah NIS (aturan A2.1); pelanggaran → 422 `VALIDATION_ERROR` di field `nis` (format, NIS sudah dipakai murid lain atau username akun lain, atau sama dengan NIS sekarang). Mengisi NIS murid aktif tanpa wali membuat akun wali otomatis; mengubah NIS mengganti username akun yang memakai NIS lama dan mengirim notifikasi `username_diubah`
- `GET /murid/nis/template` — SA — file .xlsx (sheet Murid) berisi murid aktif yang menunggu NIS, urut nama: kolom `id`, `nama_lengkap`, `tanggal_lahir`, dan `nis` kosong berformat teks
- `POST /murid/nis/import/pratinjau` — SA — multipart `file` (.xlsx saja, maks 2 MB, maks 500 baris) → `{ ringkasan: { total, valid, invalid, akun_wali }, baris: [{ nomor, murid_id, nama_lengkap, nis, valid, akun_wali, alasan[] }] }` tanpa menyimpan. Alasan baris: NIS kosong atau formatnya salah, NIS dobel di file (semua baris yang dobel), NIS sudah dipakai, murid tidak ditemukan atau sudah punya NIS, nama tidak sama dengan murid ber-ID itu (dibandingkan tanpa beda huruf besar dan spasi berlebih). `akun_wali` true untuk baris yang akan membuat akun wali
- `POST /murid/nis/import` — SA — file yang sama → `{ diisi, akun_wali_dibuat, gagal[] }`; baris valid disimpan dalam satu transaksi, baris gagal dikembalikan dengan bentuk pratinjau. NIS yang bentrok dengan data yang baru tersimpan saat proses berjalan → tidak ada yang disimpan (422 `BUSINESS_RULE`)
- `POST /murid/nis/batch/pratinjau` dan `POST /murid/nis/batch` — SA — `{ items: [{ murid_id, nis }] }` (1–500 item, `murid_id` tidak dobel) dari tabel di web; bentuk respons dan aturan sama dengan import NIS, `nomor` = urutan item mulai 1
- Wali di detail murid: `wali: [{ id, nama, email (null untuk wali), username, no_hp, hubungan, is_kontak_utama, tertaut_at }]`
- `PATCH /murid/{id}/wali/{wali_murid_id}` — SA — `{ hubungan?, is_kontak_utama? }` (minimal satu) → detail murid. Tepat satu kontak utama per murid: `is_kontak_utama: true` memindahkan kontak utama ke wali ini; `false` untuk kontak utama ditolak (422 `BUSINESS_RULE`), pilih wali lain sebagai kontak utama
- `POST /murid/{id}/wali` — SA — `{ wali_murid_id, hubungan }` → detail murid. Menautkan akun wali yang sudah ada; menjadi kontak utama kalau murid belum punya wali. Sudah tertaut → 422 `BUSINESS_RULE`
- `DELETE /murid/{id}/wali/{wali_murid_id}` — SA — lepas tautan; wali itu tidak bisa menautkan dirinya lagi (A2.2) dan tidak lagi melihat pendaftaran PPDB anak itu sampai ditautkan lagi
- `GET /wali-murid` — SA — search, dengan jumlah anak
- `GET /wali-murid/{id}` — SA
- `PUT /wali-murid/{id}` — SA — `{ nama?, no_hp?, nik?, alamat?, pekerjaan? }`, boleh sebagian; username tidak bisa diubah. `profil_lengkap` dihitung ulang
- `PATCH /wali-murid/{id}/status` — SA — aktif / nonaktif
- `POST /wali-murid/{id}/reset-password` — SA — password kembali ke password awal di kartu akun anak yang wali ini jadi kontak utamanya (anak yang NIS-nya = username didahulukan), `wajib_ganti_password = true`, semua token dicabut → bentuk daftar wali murid ditambah `password_awal` untuk disampaikan ke wali. Ditolak (422 `BUSINESS_RULE`) kalau wali bukan kontak utama anak mana pun
- `GET /wali-murid` `search` juga mencari username. `user` di data wali murid memuat `username` dan `wajib_ganti_password`
- `PUT /wali/profil` — W — onboarding dan ubah profil `{ nama, no_hp, nik?, alamat?, pekerjaan? }`: `nama` dan `no_hp` wajib; field opsional yang tidak dikirim tidak berubah, `null` mengosongkan → `user` bentuk auth. `profil_lengkap = true` setelah no_hp, alamat, dan pekerjaan terisi
- `PUT /wali/perangkat` — W — sama dengan `PUT /perangkat`. Tetap ada karena dipakai aplikasi mobile sejak 1.0.2
- `POST /wali/tambah-anak` — W — `{ nis, tanggal_lahir, hubungan }` → data anak (bentuk `GET /wali/anak`). NIS atau tanggal lahir tidak cocok, akun walinya sudah pernah dipakai, atau tautannya pernah diatur Kepala Sekolah → 422 `VALIDATION_ERROR` di field `nis` dengan satu pesan yang sama (Kepala Sekolah menautkan lewat `POST /murid/{id}/wali`); anak sudah tertaut ke akun itu atau tidak aktif → 422 `BUSINESS_RULE`. Akun otomatis anak itu yang belum dipakai dinonaktifkan dan tautannya dilepas. Wali ini menjadi kontak utama kalau anak tidak punya wali lain. Rate limit 5/menit per user, 10 percobaan gagal per hari per NIS, dan 20 per hari per user
- `GET /wali/anak` — W — data anak memuat `data_lengkap`
- `PATCH /wali/anak/{id}` — W — melengkapi isian formulir anaknya yang masih kosong (termasuk `nik`); isian terisi yang dikirim dengan nilai lain → 422 `VALIDATION_ERROR` di field itu; anak lain → 404 sebelum isian diperiksa → detail murid. NIK yang ditolak dibatasi 10/hari per user

### Keuangan
- `GET|POST /jenis-tagihan`, `PUT|DELETE /jenis-tagihan/{id}` — SA (GET: Izin(keuangan, lihat)); perubahan dicatat di log aktivitas `jenis_tagihan`
- `GET|POST /keringanan`, `PUT|DELETE /keringanan/{id}` — K (GET: Izin(keuangan, lihat)); perubahan dicatat di log aktivitas `keringanan`
- `GET /tagihan` — Izin(keuangan, lihat) semua, G(scoped), W(anak sendiri) — filter status, periode (YYYY-MM), kelas_id, murid_id, jenis_tagihan_id. Data tagihan memuat `terbayar` (jumlah pembayaran `diterima`) dan `sisa` (`total` dikurangi `terbayar`)
- `GET /tagihan/{id}` — Izin(keuangan, lihat), G(scoped), W(anak sendiri) — termasuk riwayat pembayaran (semua status, terbaru dulu)
- `POST /tagihan` — K — dicatat di log aktivitas `tagihan` (event `dibuat_sekali`) — tagihan sekali: `{ jenis_tagihan_id, murid_ids?: [], kelas_id?: , jatuh_tempo }` → `{ dibuat, dilewati }`. Murid yang sudah punya tagihan jenis itu (selain `dibatalkan`) dilewati
- `PUT /tagihan/{id}` — K — `{ jatuh_tempo?, potongan?, catatan? }`, boleh sebagian. `total = nominal - potongan` dihitung ulang; potongan maksimal `nominal - terbayar` (422 `VALIDATION_ERROR` di field `potongan`), dan total yang sama dengan `terbayar` membuat tagihan langsung `lunas`; jatuh tempo yang diubah tidak boleh sebelum hari ini, dan tagihan `terlambat` yang jatuh temponya dimundurkan kembali `belum_bayar`. Ditolak (422 `BUSINESS_RULE`) kalau tagihan `lunas` atau `dibatalkan`
- `POST /tagihan/generate` — SA — `{ periode: "YYYY-MM" }` → `{ dibuat, dilewati }` (idempoten; murid yang sudah punya tagihan jenis itu di periode itu dilewati, termasuk yang `dibatalkan`)
- `PATCH /tagihan/{id}/batalkan` — SA — `{ alasan }`. Ditolak (422 `BUSINESS_RULE`) kalau tagihan `lunas`, `dibatalkan`, atau sudah punya pembayaran `diterima` (batalkan dulu pembayarannya)
- `POST /tagihan/{id}/aktifkan` — SA — tagihan `dibatalkan` kembali ke `belum_bayar`, atau `terlambat` kalau jatuh temponya sudah lewat → tagihan. Ditolak (422 `BUSINESS_RULE`) kalau tagihan tidak berstatus `dibatalkan` atau murid sudah punya tagihan aktif lain untuk jenis dan periode yang sama (misalnya tagihan sekali pengganti). Tidak ada notifikasi ke wali
- `POST /tagihan/{id}/pembayaran` — K, atau wali kelas murid itu di TA aktif — JSON `{ jumlah, tanggal_bayar }` → 201, data pembayaran beserta tagihannya. Metode selalu `tunai` dan pembayaran langsung `diterima`; `diverifikasi_oleh` = pencatat. `jumlah` bilangan bulat 1 sampai sisa tagihan (lebih dari sisa → 422 `VALIDATION_ERROR` di field `jumlah`); `tanggal_bayar` tidak setelah hari ini dan tidak lebih dari setahun sebelum tahun ajaran tagihan mulai. Tagihan `lunas` saat sisa habis. Ditolak (422 `BUSINESS_RULE`) untuk tagihan `lunas` atau `dibatalkan`. Guru lain yang bisa melihat tagihan itu (misalnya guru pendamping) → 403 `FORBIDDEN`, W → 403 `FORBIDDEN`. Dicatat di log aktivitas `pembayaran` (event `dicatat`); wali mendapat notifikasi `pembayaran_diterima` yang menyebut sisa
- `GET /pembayaran` — Izin(keuangan, lihat), W(sendiri) — filter status, metode, tanggal
- `GET /pembayaran/{id}` — Izin(keuangan, lihat), G(scoped), W(sendiri)
- `POST /pembayaran/{id}/batalkan` — SA — `{ alasan }` → data pembayaran berstatus `dibatalkan` dengan `alasan_pembatalan`, `dibatalkan_oleh`, `dibatalkan_at`. Hanya pembayaran `diterima` (status lain → 422 `BUSINESS_RULE`). Sisa tagihan dihitung ulang: tagihan `lunas` yang sisanya tidak lagi 0 kembali `belum_bayar`, atau `terlambat` kalau jatuh temponya sudah lewat, dan `lunas_at` dikosongkan. Dicatat di log aktivitas `pembayaran` (event `dibatalkan`). Wali murid tagihan itu mendapat notifikasi `pembayaran_dibatalkan`
- `GET /pembayaran/{id}/bukti` — Izin(keuangan, lihat), W(sendiri) — file (stream) bukti transfer di riwayat lama; pembayaran tunai → 404 `NOT_FOUND`
- `GET /pembayaran/{id}/kwitansi` — Izin(keuangan, lihat), G(scoped), W(sendiri) — PDF satu pembayaran (hanya status `diterima`): total tagihan, sudah dibayar sebelumnya, dibayar kali ini, dan sisa; total tagihan hanya ditulis kalau berbeda dari yang dibayar
- Data pembayaran: `{ id, kode, tagihan_id, metode, jumlah, tanggal_bayar, bukti_url, bank_pengirim, nama_pengirim, status, alasan_penolakan, dibayar_oleh, diverifikasi_oleh: { id, nama } | null, diverifikasi_at, alasan_pembatalan, dibatalkan_oleh: { id, nama } | null, dibatalkan_at, created_at }`. `bukti_url`, `bank_pengirim`, `nama_pengirim`, `dibayar_oleh`, dan `alasan_penolakan` hanya terisi di riwayat transfer lama
- Endpoint `POST /pembayaran/{id}/terima` dan `POST /pembayaran/{id}/tolak` sudah dihapus
- `GET /laporan/keuangan?dari=&sampai=&kelas_id=` — Izin(keuangan, lihat) — ringkasan + per jenis + per bulan. `terbayar` menjumlahkan pembayaran `diterima` tiap tagihan (cicilan ikut terhitung); `pemasukan` menurut tanggal bayar
- `GET /laporan/keuangan/export?dari=&sampai=` — Izin(keuangan, lihat) — file .xlsx (sheet Tagihan dan Pembayaran Diterima, satu sel per nilai; angka 0 ditulis sebagai 0, bukan sel kosong)
- `GET /laporan/tunggakan?kelas_id=` — Izin(keuangan, lihat) — daftar murid yang punya tagihan `terlambat`; `total` murid dan `total_tunggakan` menjumlahkan sisa, tiap tagihan memuat `total` dan `sisa`

### Akademik & komunikasi
- `GET /kegiatan?filter[kelas_id]=` — SA, G(scoped), W(kelas anak, selama anaknya tidak lulus atau keluar dari kelas itu)
- `GET /kegiatan/{id}` — sama
- `POST /kegiatan` — G(kelas sendiri), SA — multipart, `foto[]` maks 10
- `PUT|DELETE /kegiatan/{id}` — pembuat, SA
- `POST /kegiatan/{id}/foto`, `DELETE /kegiatan-foto/{id}` — pembuat, SA
- `PUT /kegiatan-foto/{id}` — pembuat, SA — `{ caption?, urutan? }` → `{ id, caption, urutan }`
- `GET /media/{token}` — tanpa token Bearer (signed URL) — stream file private untuk semua `*_url` private; hanya memvalidasi signature, masa berlaku 30 menit, dan token. Lihat "File private" di atas
- `GET /elemen-penilaian` — SA, G. `POST|PUT|DELETE` — SA
- `GET /rapor?filter[kelas_id]=&filter[semester]=&filter[status]=` — SA, G(scoped). W ditolak (403 `FORBIDDEN`)
- `GET /rapor/{id}` — sama
- `POST /rapor` — G, SA (hanya murid di kelas yang diampu sebagai wali kelas / pendamping di TA aktif) — `{ murid_id, semester }` → buat draft dengan baris detail kosong per elemen aktif
- `PUT /rapor/{id}` — G(pembuat, hanya status draft/revisi), SA (hanya status diajukan; status tetap diajukan) — `{ tinggi_badan, berat_badan, catatan_guru, detail: [{ elemen_penilaian_id, deskripsi }] }`
- `POST /rapor/{id}/detail/{detail_id}/foto` — G(pembuat)
- `POST /rapor/{id}/ajukan` — G
- `POST /rapor/{id}/terbitkan` — SA
- `POST /rapor/{id}/revisi` — SA — `{ catatan }`
- `POST /rapor/{id}/tarik` — SA — `{ catatan }` — rapor `terbit` kembali ke `revisi` (`terbit_at` dikosongkan), notifikasi `rapor_revisi` ke guru pembuat. Status lain ditolak (422 `BUSINESS_RULE`)
- `GET /rapor/{id}/pdf` — SA, G(scoped)
- `GET /kelas/{id}/rapor/pdf?semester=1|2` — SA (kelas mana pun), G (wali kelas atau guru pendamping kelas itu di TA aktif; kelas lain, termasuk dengan Izin(data_murid), → 404 `NOT_FOUND`), W → 403 — satu PDF berisi semua rapor `terbit` kelas itu untuk semester tersebut di tahun ajaran kelas, urut nama murid, tiap murid mulai di halaman baru, template sama dengan `GET /rapor/{id}/pdf`. Nama file `rapor-<kelas>-<tahun-ajaran>-semester-<n>.pdf`. Belum ada rapor terbit → 422 `BUSINESS_RULE`; semester selain 1 atau 2 → 422 `VALIDATION_ERROR`
- `GET /pengumuman` — semua — feed relevan untuk user (SA dan Izin(pengumuman, lihat): semua, termasuk draft). Wali yang semua anaknya tidak aktif tidak melihat pengumuman target `semua` dan `wali_murid`; pengumuman kelas tidak terlihat lagi setelah anaknya lulus atau keluar dari kelas itu
- `GET /pengumuman/{id}` — sama
- `POST /pengumuman` — SA dan Izin(pengumuman, kelola) (target apa pun), G lain (target `kelas` yang diampu / `murid` di kelasnya) — `{ judul, isi, target, kelas_ids?, murid_ids?, is_publik?, is_pinned?, publish: bool, lampiran? }`. Body JSON, atau multipart kalau membawa `lampiran` (file PDF/JPG/PNG/WebP, maks 5 MB)
- `PUT|DELETE /pengumuman/{id}` — penulis, SA, Izin(pengumuman, kelola). `PUT` juga menerima `lampiran` (mengganti lampiran lama) dan `hapus_lampiran: bool`; keduanya sekaligus → 422 `VALIDATION_ERROR`. Target yang diubah dari `semua` ke target lain mencabut `is_publik` walau tidak dikirim. Menghapus pengumuman ikut menghapus file lampirannya
- Data pengumuman memuat `lampiran: { nama, jenis: pdf|gambar, ukuran (byte), url } | null`. `url` = signed URL untuk pengguna yang login; di respons `/public/pengumuman` = `GET /public/pengumuman/{slug}/lampiran`. Rincian di `docs/kontrak-api-lampiran-pengumuman.md`
- `GET /agenda?bulan=YYYY-MM` — semua. `POST|PUT|DELETE` — SA
- `GET /notifikasi` — semua. `GET /notifikasi/belum-dibaca` → `{ jumlah }`. `POST /notifikasi/{id}/baca`. `POST /notifikasi/baca-semua`

**Bentuk notifikasi:** `{ id, jenis, judul, pesan, url, dibaca_at, created_at }`. `url` adalah path halaman FE di area penerima: `/dashboard/...` untuk wali murid, `/mudarris/...` untuk guru dan Kepala Sekolah (misal `/dashboard/tagihan/12` dan `/mudarris/tagihan/12`). Jenis: `tagihan_baru`, `tagihan_tertunda` (ke Kepsek, sekali per bulan: tagihan bulan berjalan belum dibuat karena bulan di luar tahun ajaran aktif, jadwal terlewat, atau belum ada jenis tagihan), `pengingat_tagihan`, `tagihan_terlambat`, `pembayaran_diterima` (ke wali setiap pembayaran tunai dicatat; pesannya menyebut jumlah dan sisa tagihan), `pembayaran_dibatalkan` (ke wali saat Kepala Sekolah membatalkan pembayaran; pesannya menyebut tagihan, jumlah, alasan, dan sisa tagihan sesudah pembatalan; `url` detail tagihan), `pembayaran_masuk` dan `pembayaran_ditolak` (hanya ada di notifikasi lama; tidak dibuat lagi sejak pembayaran hanya tunai), `rapor_diajukan`, `rapor_revisi` (juga saat rapor terbit ditarik), `rapor_terbit` (hanya ada di notifikasi lama; tidak dibuat lagi sejak wali murid tidak membuka rapor di aplikasi), `pengumuman_baru`, `pendaftaran_baru`, `pendaftaran_diproses`, `anak_tertaut`, `username_diubah` (ke akun wali yang username-nya ikut berganti karena Kepala Sekolah mengubah NIS anak; pesannya menyebut username baru dan bahwa password tidak berubah; `url` `/dashboard/profil`), `absensi_tercatat` (ke peserta setelah absen sendiri berhasil, termasuk izin, sakit, dan pulang lebih awal; `url` `/mudarris/absensi/riwayat`), `absensi_dikoreksi` (ke peserta saat Kepala Sekolah atau Izin(laporan_absensi, kelola) mengoreksi atau mencatat absensinya, kecuali Kepala Sekolah mengubah absensinya sendiri; judul menyebut pengoreksinya; `url` `/mudarris/absensi/riwayat?bulan=YYYY-MM`), `absensi_susulan_diberikan` (ke peserta saat Kepala Sekolah memberi akses absen susulan; pesannya menyebut jenis, tanggal, batas waktu, dan catatan; `url` `/mudarris/absensi`).

### Absensi
- Peserta absensi = G (akun aktif) dan SA. W ditolak 403 `FORBIDDEN` di semua endpoint absensi.
- `GET /absensi/hari-ini` — SA, G — `{ tanggal, waktu_server, hari_kerja, tanggal_libur, tanggal_mulai, lokasi: { latitude, longitude } | null, radius_meter, batas_akurasi_meter, masuk: { buka, batas_terlambat, tutup, terbuka, absensi }, pulang: { buka, tutup, terbuka, absensi, boleh_lebih_awal } }`. `hari_kerja` false kalau hari itu di luar `absensi.hari_kerja` atau termasuk tanggal libur (`tanggal_libur` true). `masuk` dan `pulang` berisi jam hari ini: jam per tanggal yang mencakup hari ini (`absensi.jam_tanggal`), jam khusus hari itu (`absensi.jam_khusus`), atau jam bawaan `absensi.jam_masuk` dan `absensi.jam_pulang`, menurut urutan itu. `terbuka` = jam server sedang di dalam jam jenis itu pada hari kerja yang tidak sebelum `tanggal_mulai` (`absensi.tanggal_mulai`, bisa `null`). `absensi` = absensi milik pengguna untuk jenis itu hari ini, atau `null`. `pulang.boleh_lebih_awal` true kalau hari kerja, tidak sebelum `tanggal_mulai`, jam pulang hari ini belum buka, absen masuk hari ini `hadir` atau `terlambat`, dan belum absen pulang. `susulan` = akses absen susulan milik pengguna yang belum dipakai dan belum kedaluwarsa (bentuk akses susulan di bawah), urut tanggal
- `POST /absensi` — SA, G — multipart `{ jenis: masuk|pulang, status?: izin|sakit, latitude?, longitude?, akurasi? (meter), keterangan?, foto }` → 201, data absensi. Foto jpeg/png/webp maks 2 MB. Waktu dan tanggal selalu dari jam server. `latitude`, `longitude`, dan `akurasi` wajib kecuali `status` `izin`/`sakit`. `status` hanya untuk jenis `masuk` dan hanya `izin` atau `sakit` (dikirim untuk jenis `pulang` atau nilai lain → 422 `VALIDATION_ERROR`); kosong untuk absen masuk biasa. `keterangan` maks 500, wajib untuk izin dan sakit, opsional untuk absen lain kecuali pulang lebih awal. Ditolak 422 `BUSINESS_RULE` dengan pesan sebabnya kalau: lokasi sekolah belum diatur (tidak berlaku untuk izin dan sakit), hari ini sebelum `absensi.tanggal_mulai`, bukan hari kerja, tanggal libur, di luar jam jenis itu hari ini (kecuali pulang lebih awal), sudah absen jenis itu hari ini, absen pulang tanpa absen masuk `hadir` atau `terlambat` (absen masuk `tidak_hadir` dianggap belum absen; hari `izin` atau `sakit` tidak ada absen pulang), akurasi melebihi `absensi.batas_akurasi_meter`, atau jarak melebihi `absensi.radius_meter`. Status absen masuk biasa `terlambat` kalau jam server melewati `batas_terlambat` hari ini (dibandingkan per menit), selain itu `hadir`. Semua jam di endpoint ini adalah jam hari ini (jam per tanggal, jam khusus, atau jam bawaan). **Izin dan sakit**: jenis `masuk` dengan `status` `izin`/`sakit` di dalam jam absen masuk; lokasi tidak diminta dan tidak diperiksa (koordinat, akurasi, dan jarak disimpan null walau dikirim); foto dan `keterangan` wajib; disimpan dengan status itu dan `waktu` jam server. **Pulang lebih awal** (tanpa persetujuan): absen pulang sebelum jam pulang buka hari ini (dibandingkan per menit) diterima kalau `keterangan` diisi dan absen masuk hari itu `hadir` atau `terlambat`; lokasi dan foto tetap diperiksa; barisnya `pulang_awal` true. Sebelum jam pulang buka tanpa `keterangan` → 422 `BUSINESS_RULE` dengan pesan untuk menulis alasan pulang lebih awal. Setelah jam pulang buka `keterangan` opsional dan `pulang_awal` false. Setiap absen yang berhasil mengirim notifikasi `absensi_tercatat` ke peserta. Rate limit 10/menit per user
- `GET /absensi?bulan=YYYY-MM&jumlah_bulan=1|2|3&user_id=` — SA, G — riwayat satu peserta dalam `jumlah_bulan` bulan (bawaan 1) yang berakhir di `bulan` (default bulan berjalan), terbaru dulu, tanpa paginasi; `jumlah_bulan` lain → 422 `VALIDATION_ERROR`. G tanpa izin hanya miliknya (`user_id` peserta lain → 403 `FORBIDDEN`); SA dan Izin(laporan_absensi, lihat) boleh mengirim `user_id` peserta mana pun, default dirinya
- `GET /absensi/{id}/foto` — pemilik, SA, Izin(laporan_absensi, lihat) — file foto (stream, JPEG). Guru lain → 404 `NOT_FOUND`. Absensi tanpa foto (tidak hadir, atau foto sudah dihapus setelah masa simpan) → 404
- `PATCH /absensi/{id}/koreksi` — Izin(laporan_absensi, kelola), tidak untuk absensinya sendiri kecuali SA (422 `BUSINESS_RULE`) — multipart `{ status: hadir|terlambat|tidak_hadir|izin|sakit, catatan, lampiran? }` (catatan wajib; `lampiran` satu file JPG/PNG/WebP/PDF maks 5 MB, menggantikan lampiran lama; tanpa `lampiran` lampiran lama tetap; `izin`, `sakit`, dan `tidak_hadir` menghapus absen pulang tanggal itu dan pesannya menyebutkannya) → data absensi dengan `catatan_koreksi`, `dikoreksi_oleh`, `dikoreksi_at`. Hanya untuk absen masuk; absen pulang atau status yang sama → 422 `BUSINESS_RULE`. Peserta mendapat notifikasi `absensi_dikoreksi`, kecuali Kepala Sekolah mengoreksi absensinya sendiri
- `POST /absensi/koreksi` — Izin(laporan_absensi, kelola), tidak untuk absensinya sendiri kecuali SA (422 `BUSINESS_RULE`) — multipart `{ user_id, tanggal, jenis?: masuk|pulang, status?: hadir|terlambat|izin|sakit, catatan, lampiran? }` (`lampiran` sama dengan di koreksi; `jenis` bawaan `masuk`; `status` wajib untuk jenis `masuk` dan tidak boleh dikirim untuk jenis `pulang`, keduanya 422 `VALIDATION_ERROR`; catatan wajib) → 201, data absensi jenis itu dengan `waktu`, koordinat, akurasi, jarak, dan `keterangan` null, `ada_foto` false, `pulang_awal` false, `status` null untuk jenis `pulang`, serta `catatan_koreksi`, `dikoreksi_oleh`, `dikoreksi_at` terisi. Untuk peserta yang belum punya absensi jenis itu di tanggal tersebut, misalnya lupa absen masuk padahal masuk atau lupa absen pulang; jam tidak diperiksa. Ditolak 422 `BUSINESS_RULE` dengan pesan sebabnya kalau: akun bukan peserta absensi (guru nonaktif, wali murid), tanggal setelah hari ini, tanggal sebelum `absensi.tanggal_mulai`, bukan hari kerja, tanggal libur, untuk jenis `pulang` belum ada absen masuk `hadir` atau `terlambat` di tanggal itu (termasuk kalau absen masuknya `tidak_hadir`, `izin`, atau `sakit`; untuk `tidak_hadir` pesannya mengarahkan untuk mencatat atau mengoreksi absen masuk dulu), atau absensi jenis itu di tanggal itu sudah ada (absen masuk diubah lewat `PATCH /absensi/{id}/koreksi`). Dicatat di log aktivitas seperti koreksi biasa (dengan jenis, status sebelum `null`), dan peserta mendapat notifikasi `absensi_dikoreksi` kecuali Kepala Sekolah mencatat absensinya sendiri. Scheduler tidak menandai peserta yang absen masuknya dicatat di sini sebagai tidak hadir, dan baris ini tidak dihapus kalau tanggalnya kemudian ditambahkan ke tanggal libur. Setelah absensi hari ini dicatat di sini, peserta tidak bisa absen jenis itu sendiri hari itu; setelah absen masuk dicatat, peserta tetap bisa absen pulang di jam pulang. Hari dengan absen pulang yang dicatat di sini tidak dihitung `tidak_absen_pulang` di rekap
- `GET /absensi/harian?tanggal=YYYY-MM-DD` — Izin(laporan_absensi, lihat) — absensi semua peserta di satu tanggal (default hari ini; tanggal setelah hari ini → 422 `VALIDATION_ERROR`) → `{ tanggal, hari_kerja, tanggal_libur, tanggal_mulai, bisa_beri_susulan, peserta: [{ user: { id, nama, jabatan }, masuk: Absensi | null, pulang: Absensi | null, akses_susulan: AksesSusulan[] }] }`, urut nama. `hari_kerja`, `tanggal_libur`, dan `tanggal_mulai` sama artinya dengan di `GET /absensi/hari-ini`. `bisa_beri_susulan` true kalau tanggal itu bisa diberi akses absen susulan (hari ini atau hari kerja terakhir sebelumnya, hari absensi yang sah). `akses_susulan` = semua akses peserta untuk tanggal itu, termasuk yang sudah dipakai atau kedaluwarsa. Peserta sama dengan rekap: guru dan Kepala Sekolah yang aktif, ditambah akun nonaktif yang punya absensi di tanggal itu
- `GET /absensi/rekap?bulan=YYYY-MM&jumlah_bulan=1|2|3` — Izin(laporan_absensi, lihat) — rentang `jumlah_bulan` bulan (bawaan 1) yang berakhir di `bulan` (default bulan berjalan), misalnya `bulan=2026-10&jumlah_bulan=3` = Agustus sampai Oktober 2026; `jumlah_bulan` lain → 422 `VALIDATION_ERROR` → `[{ user: { id, nama, jabatan }, hadir, terlambat, izin, sakit, tidak_hadir, tidak_absen_pulang }]` untuk guru dan Kepala Sekolah yang aktif, ditambah akun nonaktif yang punya absensi di rentang itu. `tidak_absen_pulang` = hari dengan absen masuk `hadir`/`terlambat` tanpa absen pulang, dihitung setelah jam pulang hari itu tutup (jam per tanggal, jam khusus, atau jam bawaan hari itu)
- `GET /absensi/rekap/export?bulan=YYYY-MM&jumlah_bulan=1|2|3&format=xlsx|pdf` — Izin(laporan_absensi, lihat) — rekap yang sama ditambah absensi harian, sebagai file Excel (`format=xlsx`, bawaan) atau PDF A4 landscape berkop sekolah (`format=pdf`). Excel: sheet Rekap Absensi (kolom Nama, Jabatan, Hadir, Terlambat, Izin, Sakit, Tidak Hadir, Tidak Absen Pulang, satu sel per nilai, angka 0 tertulis 0) dan sheet Harian (satu baris per peserta per hari di rentang itu, urut tanggal lalu nama; kolom Tanggal berupa sel tanggal Excel yang tampil `DD/MM/YYYY`, Hari, Nama, Jabatan, Jam Masuk, Jam Pulang, Status, Keterangan). PDF: tabel ringkasan, lalu bagian harian per peserta dengan isi yang sama (nama sebagai judul, lalu tabel tanggal, jam masuk, jam pulang, status, keterangan), tiap peserta mulai halaman baru dengan kop sekolah; nama panjang dan bergelar terbungkus. Hari yang ditulis: semua hari kerja di rentang itu yang bukan tanggal libur dan tidak sebelum `absensi.tanggal_mulai` (menurut pengaturan sekarang), termasuk yang belum datang, ditambah tanggal lain yang punya absensi peserta itu dengan Keterangan diawali sebabnya ("Tanggal libur", "Bukan hari kerja", atau "Sebelum tanggal mulai absensi"), supaya isinya selalu cocok dengan ringkasan. Sel jam: jam server saat absen `HH:MM`, "Tanpa jam" untuk absensi yang dicatat lewat koreksi, "-" kalau absensinya tidak ada (tidak hadir, izin atau sakit tanpa absen pulang, belum absen pulang, hari yang belum datang). Status: label status absen masuk, "-" kalau belum ada. Keterangan: alasan dari peserta (izin, sakit, "Pulang lebih awal: <alasan>"), tanda susulan, dan catatan koreksi. Nama file `rekap-absensi-YYYY-MM.<format>` untuk satu bulan atau `rekap-absensi-YYYY-MM-sampai-YYYY-MM.<format>` untuk beberapa bulan; format lain → 422 `VALIDATION_ERROR`
- `POST /absensi/susulan` — SA — `{ user_id, tanggal, jenis: masuk|pulang, catatan }` (catatan wajib, maks 500) → 201, akses susulan. Peserta mendapat notifikasi `absensi_susulan_diberikan`; dicatat di log aktivitas `absensi` (event `susulan_diberikan`). Ditolak 422 `BUSINESS_RULE` dengan pesan sebabnya kalau: untuk Kepala Sekolah sendiri, akun bukan peserta absensi, tanggal bukan hari ini atau hari kerja terakhir sebelumnya, tanggal setelah hari ini atau sebelum `absensi.tanggal_mulai`, bukan hari kerja, tanggal libur, absensi jenis itu di tanggal itu sudah ada (kecuali absen masuk `tidak_hadir` buatan scheduler yang belum dikoreksi), untuk jenis `pulang` absen masuk tanggal itu `izin` atau `sakit`, atau masih ada akses aktif yang sama
- `DELETE /absensi/susulan/{id}` — SA — mencabut akses yang belum dipakai (termasuk yang kedaluwarsa); log aktivitas `absensi` event `susulan_dicabut`. Akses yang sudah dipakai → 422 `BUSINESS_RULE`
- `POST /absensi/susulan/{id}/absen` — SA, G (pemilik akses; akses milik orang lain → 404 `NOT_FOUND`) — multipart `{ foto }` (jpeg/png/webp maks 2 MB) → 201, data absensi dengan `susulan` true, `waktu` jam server, koordinat, akurasi, dan jarak null; absen masuk berstatus `hadir` dan mengganti baris `tidak_hadir` buatan scheduler di tanggal itu; absen pulang tanpa status dan `pulang_awal` false. Lokasi dan jam tidak diperiksa. Ditolak 422 `BUSINESS_RULE` kalau akses sudah dipakai, kedaluwarsa, tanggalnya kini tanggal libur atau bukan hari kerja, absensi jenis itu sudah tercatat, atau untuk jenis `pulang` absen masuk tanggal itu belum `hadir`/`terlambat`. Peserta mendapat notifikasi `absensi_tercatat`. Rate limit sama dengan `POST /absensi`
- **Bentuk akses susulan:** `{ id, user_id, tanggal, jenis, catatan, berlaku_sampai, dipakai_at, diberikan_oleh: { id, nama } }`
- Pengaturan absensi dibaca dan diubah SA lewat `GET /pengaturan?grup=absensi` dan `PUT /pengaturan`. Tanggal yang baru ditambahkan ke `absensi.tanggal_libur` menghapus absensi `tidak_hadir` buatan scheduler yang belum dikoreksi pada tanggal itu (jumlahnya dicatat di log aktivitas)

**Bentuk absensi:** `{ id, user_id, tanggal, jenis, status, waktu, latitude, longitude, akurasi_meter, jarak_meter, ada_foto, keterangan, pulang_awal, susulan, lampiran: { jenis: pdf|gambar, url } | null, catatan_koreksi, dikoreksi_oleh: { id, nama } | null, dikoreksi_at }`. `susulan` true untuk absen lewat akses absen susulan. `lampiran.url` = signed URL 30 menit. `status` null untuk absen pulang; `waktu`, koordinat, akurasi, dan jarak null untuk `tidak_hadir` dari scheduler dan absensi (masuk atau pulang) yang dicatat lewat `POST /absensi/koreksi`; izin dan sakit punya `waktu` dan foto, tetapi koordinat, akurasi, dan jarak null. `keterangan` = alasan dari peserta, null kalau tidak diisi. `pulang_awal` true hanya untuk absen pulang sebelum jam pulang buka. Foto diambil lewat `GET /absensi/{id}/foto` kalau `ada_foto`.

### Absensi murid
- Akses semua endpoint: SA (kelas mana pun), G (wali kelas atau guru pendamping kelas itu di TA aktif; guru lain, termasuk Izin(data_murid), → 404 `NOT_FOUND`), W → 403 `FORBIDDEN`. Mengubah hari sekolah dan libur hanya SA dan wali kelas; guru pendamping → 403 `FORBIDDEN`.
- `GET /kelas/{id}/absensi-murid?tanggal=YYYY-MM-DD` — (bawaan hari ini) → `{ tanggal, bisa_dicatat, alasan, murid: [{ murid: { id, nis, nama_lengkap }, status: StatusAbsensiMurid | null, keterangan }] }`. Murid = penempatan aktif di kelas itu ditambah murid yang sudah punya absensi di kelas itu pada tanggal tersebut, urut nama, tanpa murid yang absensinya di tanggal itu sudah dicatat kelas lain; `status` null kalau belum dicatat. `bisa_dicatat` false dengan `alasan` untuk tanggal setelah hari ini, bukan hari sekolah kelas itu, libur kelas itu (alasan menyebut keterangannya), atau di luar tahun ajaran kelas
- `PUT /kelas/{id}/absensi-murid` — `{ tanggal, absensi: [{ murid_id, status, keterangan? }] }` (maks 50 baris, keterangan maks 255, `murid_id` tidak boleh dobel) → bentuk sama dengan `GET`. Semua murid aktif kelas itu wajib ada dan tidak boleh ada murid lain; absensi yang di tanggal itu sudah dicatat kelas lain tidak ditimpa; disimpan dalam satu transaksi (dibuat atau diperbarui). Ditolak 422 `BUSINESS_RULE` dengan pesan sebabnya untuk tanggal yang tidak bisa dicatat, murid aktif yang terlewat, murid yang bukan murid aktif kelas itu, atau penyimpanan bersamaan untuk tanggal yang sama
- `GET /kelas/{id}/absensi-murid/rekap?bulan=YYYY-MM` — (bawaan bulan berjalan) → `{ bulan, hari_tercatat, murid: [{ murid: { id, nis, nama_lengkap }, hadir, izin, sakit, alpa }] }`; murid = penempatan aktif ditambah murid yang punya absensi di kelas itu pada bulan itu. Hanya baris pada tanggal yang menurut aturan kelas sekarang adalah hari sekolah dan bukan libur yang dihitung (termasuk `hari_tercatat`); baris lain tetap tersimpan dan dihitung lagi kalau aturannya dikembalikan
- `GET /kelas/{id}/absensi-murid/rekap/export?bulan=YYYY-MM&format=xlsx|pdf` — file Excel (bawaan; kolom NIS, Nama, Hadir, Izin, Sakit, Alpa) atau PDF A4 berkop sekolah dengan kelas, bulan, tahun ajaran, wali kelas, dan jumlah hari tercatat; nama file `absensi-murid-<nama-kelas>-YYYY-MM.<format>`; isi mengikuti rekap
- `GET /kelas/{id}/hari-sekolah` → `{ hari_sekolah: int[], libur: [{ id, tanggal_mulai, tanggal_selesai, keterangan }], bisa_diatur }`. `libur` urut tanggal mulai; `bisa_diatur` true untuk SA dan wali kelas
- `PUT /kelas/{id}/hari-sekolah` — SA, wali kelas — `{ hari_sekolah: int[] }` (1–7 nomor hari ISO, minimal satu, tidak dobel) → bentuk sama dengan `GET`
- `POST /kelas/{id}/libur` — SA, wali kelas — `{ tanggal_mulai, tanggal_selesai?, keterangan }` (`tanggal_selesai` kosong = satu hari, tidak sebelum `tanggal_mulai`; keterangan maks 100) → 201, bentuk sama dengan `GET`; pesannya menyebut kalau di rentang itu sudah ada absensi tercatat (tetap tersimpan, tidak dihitung rekap). Ditolak 422 `BUSINESS_RULE` kalau di luar tahun ajaran kelas atau bertumpuk dengan libur kelas itu
- `DELETE /kelas/{id}/libur/{libur_id}` — SA, wali kelas → bentuk sama dengan `GET`; libur milik kelas lain → 404 `NOT_FOUND`

### PPDB
- `POST /pendaftaran` — W — JSON (formulir data murid lengkap A2.16 + `hubungan` + `pernyataan: true`, tanpa unggahan), untuk kakak/adik dari wali yang sudah punya akun. Tahun ajaran diambil dari `ppdb.tahun_ajaran_id`. Tolak jika PPDB tutup / kuota penuh / NIK anak sudah punya pendaftaran selain `ditolak` dan `mengundurkan_diri` atau sudah menjadi murid (pendaftar yang pernah ditolak atau mundur boleh daftar ulang), atau akun itu sudah punya 3 pendaftaran berjalan atau diterima di tahun ajaran itu. Rate limit 3/jam per user, formulir yang isiannya salah tidak dihitung
- `GET /pendaftaran` — SA (semua), W (miliknya). Tanpa `filter[status]`, daftar SA tidak memuat `mengundurkan_diri`. Bentuk daftar tanpa `nik`
- `GET /pendaftaran/{id}` — SA, W(miliknya). `wali: { id, nama, username, no_hp } | null` (null untuk pendaftaran tanpa login yang belum diterima), `nik`, isian formulir, `orang_tua`, `berkas`, `status_sebelum_mundur`
- `PATCH /pendaftaran/{id}/berkas` — SA — bentuk sama dengan `PATCH /murid/{id}/berkas`, hanya saat `diajukan` atau `diverifikasi`
- `POST /pendaftaran/{id}/verifikasi` — SA — menandai data formulir pendaftar sudah dicek sekolah
- `POST /pendaftaran/{id}/terima` — SA — `{ kelas_id? }`. Murid dibuat tanpa foto dan tanpa NIS dari isian formulir, orang tua, dan centang berkas pendaftaran; berkas yang belum lengkap tidak menahan penerimaan. Pendaftaran tanpa login tetap tanpa wali sampai Kepala Sekolah mengisi NIS murid itu; saat itu akun wali otomatis dibuat (nama, hubungan, dan nomor HP kontak utama formulir), dicatat sebagai wali pendaftar, dan menerima notifikasi `pendaftaran_diproses`
- Notifikasi `pendaftaran_diproses` hanya dikirim kalau pendaftaran sudah punya akun wali (pendaftar tanpa login baru menerima notifikasi diterima saat NIS anaknya diisi)
- `POST /pendaftaran/{id}/tolak` — SA — `{ alasan }`
- `POST /pendaftaran/{id}/mengundurkan-diri` — SA — `{ alasan? }`, dari `diajukan`, `diverifikasi`, atau `diterima` (A2.3; murid yang sudah punya tagihan, rapor, atau absensi → 422 `BUSINESS_RULE`). Tanpa notifikasi
- `POST /pendaftaran/{id}/batalkan-mundur` — SA — kembali ke `status_sebelum_mundur` (`diajukan` atau `diverifikasi`); 422 `BUSINESS_RULE` kalau mundur setelah diterima, kuota penuh, atau NIK sudah dipakai

### CMS & pengaturan
- `GET /pengaturan?grup=` — SA; grup `profil`, `landing`, `beranda`: Izin(konten_website, lihat); grup `keuangan`: Izin(keuangan, lihat); tanpa `grup`, grup `ppdb` dan `absensi`: hanya SA (guru → 403 `FORBIDDEN`). `grup`: `profil` | `landing` | `keuangan` | `ppdb` | `beranda` | `absensi`
- `PUT /pengaturan` — SA; guru dengan Izin(konten_website, kelola) hanya untuk kunci grup `profil`, `landing`, `beranda` (satu kunci grup lain menolak seluruh permintaan dengan 403 `FORBIDDEN`; respons untuk guru hanya berisi grup yang dikirim, untuk SA semua grup) — `{ items: { "profil.visi": "…", "landing.program": [ … ] } }` (validasi per kunci, termasuk `beranda.info_wali` dan grup `absensi`: jam masuk harus berurutan buka, batas terlambat, tutup, dan jam pulang tutup setelah buka, berlaku juga untuk setiap jam khusus dan jam per tanggal; `hari` jam khusus harus ada di `absensi.hari_kerja`, juga saat hari kerja diubah; rentang jam per tanggal tidak boleh bertumpuk dan selesai tidak sebelum mulai). `ppdb.dibuka = true` ditolak kalau `ppdb.tahun_ajaran_id` kosong atau tahun ajarannya tidak ada. `profil.maps_embed_url` hanya menerima alamat sematan Google Maps
- `POST /pengaturan/upload` — Izin(konten_website, kelola) — gambar → `{ path, url }`
- Field gambar di pengaturan disimpan sebagai path. Di respons `GET /pengaturan` dan `GET /public/profil`, setiap field gambar mendapat pasangan `*_url`: kunci `profil.logo` disertai kunci `profil.logo_url`; `landing.hero` → `{ judul, subjudul, gambar, gambar_url, cta_teks }`; `landing.fasilitas[]` → `{ nama, deskripsi, gambar, gambar_url }`. Saat `PUT /pengaturan`, field `*_url` diabaikan dan path gambar harus berbentuk `pengaturan/<nama>.jpg` hasil `POST /pengaturan/upload` (tanpa `..`, garis miring tambahan, atau backslash). Di respons, `landing.hero` dan item `landing.program`/`landing.fasilitas`/`landing.keunggulan` selalu memuat semua field-nya; field opsional yang belum diisi bernilai `null`.
- `GET|POST /galeri-album`, `PUT|DELETE /galeri-album/{id}` — Izin(konten_website, lihat) untuk GET, Izin(konten_website, kelola) untuk lainnya. `GET /galeri-album` berisi `cover_url` dan `jumlah_foto` tanpa daftar foto
- `GET /galeri-album/{id}` — Izin(konten_website, lihat) — album + semua foto (termasuk album yang belum publik)
- `POST /galeri-album/{id}/foto` — Izin(konten_website, kelola) — `foto[]`
- `PUT|DELETE /galeri-foto/{id}` — Izin(konten_website, kelola)
- `GET /log-aktivitas` — SA — filter user, jenis (`akun`, `guru`, `izin`, `wali`, `murid`, `jenis_tagihan`, `keringanan`, `tagihan`, `pembayaran`, `rapor`, `ppdb`, `pengaturan`, `absensi`), tanggal

---

# BAGIAN B — STANDAR TEKNIS BACKEND

## B1. Stack & paket

Pakai **versi stabil terbaru** saat pengerjaan dan cek kompatibilitas tiap paket dengan versi Laravel tersebut di Fase 0. Kalau ada paket yang belum kompatibel, usulkan alternatif sebelum memasang.

| Kebutuhan | Paket / pilihan |
|---|---|
| Framework | Laravel (terbaru), PHP 8.5+ (versi di laptop pengembangan dan semua pengecekan; `spatie/laravel-activitylog` v5 dan Pest v5 sendiri butuh minimal 8.4) |
| Database | MySQL 8 (utf8mb4). Test pakai SQLite in-memory atau MySQL test DB, pilih yang tidak bentrok dengan fitur yang dipakai |
| Auth token | `laravel/sanctum` (Bearer token, bukan cookie SPA, karena dipakai web + Flutter) |
| Verifikasi ID token Google | `firebase/php-jwt` (tanda tangan RS256 dengan kunci publik Google, di-cache sesuai `max-age`) |
| Dokumentasi API | `dedoc/scramble` — UI di `/docs/api`, export spec ke `storage/api-docs/api.json` |
| Filter/sort/include list | `spatie/laravel-query-builder` |
| Audit log | `spatie/laravel-activitylog` |
| PDF (rapor, kwitansi, rekap absensi) | `barryvdh/laravel-dompdf` |
| Export Excel | `maatwebsite/excel` (alternatif `openspout/openspout` jika belum kompatibel) |
| Kompres/resize gambar | `intervention/image` (v4) — foto maks lebar 1600px, kualitas 80, format jpg/webp |
| Sanitasi HTML (pengumuman, CMS) | `stevebauman/purify` atau `mews/purifier` |
| Testing | Pest |
| Kualitas kode | Laravel Pint, Larastan (level 6 minimal) |
| Queue | driver `database` (notifikasi & email lewat queue) |
| Mail dev | log driver atau Mailpit |

**Tidak pakai** `spatie/laravel-permission`: role cukup kolom enum + Policy, dan izin guru (A2.13) cukup tabel `izin_guru` dengan 5 modul × 2 level tetap. Paket itu membawa 5 tabel, konsep role yang bentrok dengan kolom `users.role`, dan cache izin yang harus di-reset setiap perubahan, padahal pencabutan izin harus berlaku di request berikutnya.

## B2. Arsitektur & struktur folder

```
app/
  Enums/                  # PHP backed enum untuk semua enum di A5 (dengan method label())
  Http/
    Controllers/Api/V1/   # controller tipis, dikelompokkan per modul
    Requests/             # FormRequest per aksi (validasi + authorize dasar)
    Resources/            # JsonResource per entitas (bentuk data konsisten)
    Middleware/           # EnsureAccountActive, EnsurePasswordDiganti, EnsureRole, EnsureIzin, ForceJsonResponse, BatasiPercobaan
  Models/
  Policies/               # otorisasi & scoping per model
  Services/               # logika bisnis, satu service per domain (misalnya TagihanService, PembayaranService, MuridService)
  Notifications/
  Console/Commands/       # tagihan:generate, tagihan:periksa-bulan-ini, tagihan:pengingat, tagihan:tandai-terlambat, absensi:tandai-tidak-hadir, absensi:hapus-foto-lama, pengaturan:bersihkan-gambar
  Support/ApiResponse.php # helper format respons A7
  Support/                # juga AturanAbsensi (aturan dari pengaturan grup absensi), Jarak (Haversine), FormulirMurid (aturan format formulir data murid), KelengkapanFormulir (field wajib), KolomImportMurid (kolom template import)
  Exports/                # export Excel, termasuk template import murid dan daftar murid menunggu NIS
resources/views/pdf/      # template rapor, kwitansi, rekap absensi guru dan murid (hijau, logo sekolah)
routes/api.php            # prefix v1, dikelompokkan per modul
```

Aturan:
- Controller hanya: terima FormRequest → panggil Service/Model → kembalikan Resource via `ApiResponse`. Tidak ada logika bisnis di controller.
- Operasi multi-tabel (terima pembayaran, terima PPDB, kenaikan kelas, generate tagihan) wajib di dalam `DB::transaction`.
- Hindari N+1: eager load di query list, aktifkan `Model::preventLazyLoading()` di non-production.
- Nama tabel bahasa Indonesia: set `protected $table` di model. Pivot pakai model `Pivot` bila punya kolom tambahan.
- Semua enum di-cast ke PHP enum di model.
- Index database untuk kolom yang sering difilter: `status`, `periode`, `jatuh_tempo`, FK, `published_at`.

## B3. Format respons & error

- Buat `ApiResponse::success($data, $message, $meta)`, `ApiResponse::paginated($paginator, ResourceClass)`, `ApiResponse::error($message, $code, $status, $errors)` sesuai A7.
- Tangani semua exception di `bootstrap/app.php` (`withExceptions`) supaya **semua** error (validasi, 401, 403, 404, 429, ModelNotFound, error bisnis) keluar dengan format A7. Buat `BusinessRuleException` untuk pelanggaran aturan bisnis → 422 `BUSINESS_RULE`.
- Pesan validasi Bahasa Indonesia: pasang file lang `id` (validation.php) dan set `APP_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`, timezone `Asia/Jakarta`.
- Pastikan Scramble tetap bisa membaca bentuk respons: pakai return type eksplisit dan Resource, tambahkan anotasi (`@response`, `@status`) di tempat yang inferensinya meleset. Cek manual di `/docs/api` tiap fase.

## B4. Otorisasi & scoping

- Middleware `EnsureAccountActive`: token milik user berstatus `nonaktif` → 403 `ACCOUNT_INACTIVE`. Menonaktifkan user wajib menghapus semua tokennya.
- Middleware `role:super_admin,guru` untuk pembatasan kasar per route; detail per data di Policy.
- Setiap route login dibatasi `role:` atau `izin:`, kecuali route bersama yang memang dipakai semua role dengan data yang di-scope (`/auth/me`, `/dashboard`, daftar dan detail murid, tagihan, pembayaran, kegiatan, pengumuman, agenda, notifikasi). Token wali murid di endpoint staff dan token staff di endpoint wali dibalas 403 `FORBIDDEN`. Daftar route bersama dijaga test supaya route baru tidak lupa dibatasi.
- Middleware `izin:modul,level` (`EnsureIzin`, A2.13): `super_admin` selalu lolos, guru butuh baris `izin_guru` modul itu dengan level yang sama atau `kelola`, wali murid ditolak; tanpa izin → 403 `FORBIDDEN` dengan pesan izin yang perlu diminta (`IzinKurangException`). `User::izinEfektif()` dan `User::punyaIzin()` membaca izin dari database setiap request tanpa cache. Petugas keuangan = `izin:keuangan,kelola`. `POST /tagihan/{id}/pembayaran` hanya dibatasi `role:super_admin,guru`; `TagihanPolicy::bayar` mengizinkan petugas keuangan dan wali kelas murid itu (penempatan aktif di kelas yang ia walikan pada TA aktif). `GET/PUT /pengaturan` memeriksa izin per grup di `PengaturanService` (grup `profil`, `landing`, `beranda` → `konten_website`; `keuangan` hanya dibaca dengan izin keuangan; grup lain khusus `super_admin`).
- **Scoping** (buat sebagai query scope, dipakai di semua endpoint terkait):
  - `Murid::scopeVisibleTo(User $user)`: SA semua; guru hanya murid di kelas yang dia ampu (wali kelas/pendamping) di TA aktif; wali hanya anaknya. `Murid::scopeDataMuridUntuk` (daftar dan detail murid) membuka semua murid untuk izin lihat `data_murid`; scope modul lain tetap memakai `visibleTo` supaya izin data murid tidak membuka tagihan, rapor, atau pengumuman.
  - Pengumuman dan kegiatan kelas untuk wali memakai `Kelas::diikutiAnak()`: kelas yang penempatan anaknya tidak berakhir karena lulus atau keluar.
  - `Tagihan`/`Pembayaran::visibleTo`: semua untuk izin lihat `keuangan`. `Pengumuman::visibleTo`: semua termasuk draft untuk izin lihat `pengumuman`; wali tanpa anak aktif tidak melihat target `semua`/`wali_murid`. `Absensi::visibleTo`: semua untuk izin lihat `laporan_absensi`.
  - Hal serupa untuk `Tagihan`, `Pembayaran`, `KegiatanKelas`, `Rapor`, `Pengumuman` (feed), `Pendaftaran`.
- Akses data milik orang lain → **404** (bukan 403) supaya tidak membocorkan keberadaan data.
- `catatan_khusus` murid hanya muncul di Resource untuk SA, guru pengampu, pemegang izin `data_murid`, dan wali anak tsb. `nik` murid tidak ada di bentuk daftar mana pun dan di `MuridDetailResource` hanya untuk SA, pemegang izin `data_murid`, dan wali anak itu (`$this->when`); NIK tidak ditulis ke PDF, ekspor, dan log aktivitas.
- Wali murid tidak membuka rapor: route rapor dibatasi `role:super_admin,guru` dan `Rapor::scopeVisibleTo` tidak mengembalikan apa pun untuk wali.
- Absensi murid, hari sekolah dan libur kelas, dan ekspor rapor kelas: route `role:super_admin,guru`; `Kelas::untukPengampu()` mencari kelas di antara `Kelas::scopeDiampuOleh` untuk guru (izin modul tidak membuka kelas lain), kelas lain → 404. Mengubah hari sekolah dan libur diperiksa `HariSekolahKelasService::pastikanBolehAtur()`: SA atau wali kelas, guru pendamping → 403 (`IzinKurangException::khususWaliKelas()`).
- Absensi: semua endpoint `role:super_admin,guru`; rekap, ekspor, dan absensi harian `izin:laporan_absensi,lihat`; koreksi (`PATCH /absensi/{id}/koreksi`, `POST /absensi/koreksi`) `izin:laporan_absensi,kelola`, dan guru tidak boleh mengoreksi absensinya sendiri (`BUSINESS_RULE`). Beri dan cabut akses susulan `role:super_admin`; `POST /absensi/susulan/{id}/absen` mencari akses di antara milik pengguna itu saja (milik orang lain → 404). `Absensi::scopeVisibleTo`: SA dan izin lihat laporan absensi semua, guru lain hanya miliknya; foto absensi guru lain → 404.

## B5. File & media

- Disk `public`: logo, aset landing, galeri, avatar, foto guru untuk landing.
- Disk `local` (private): foto kegiatan, bukti bayar, foto rapor, foto murid, foto absensi (folder `absensi/`), lampiran pengumuman (folder `pengumuman/`; lampiran pengumuman publik yang sudah terbit dibuka tanpa login lewat `GET /public/pengumuman/{slug}/lampiran`).
- Resource mengembalikan `*_url`. Untuk file private, URL berupa **signed temporary route** (`GET /api/v1/media/{token}`, berlaku 30 menit) yang dilayani `MediaService`. Hak akses dicek saat URL dibuat: Resource hanya membuat URL untuk pengguna yang berhak melihat file itu. Route media tidak memakai `auth:sanctum` karena URL dipakai langsung di `<img>` / `<a>` oleh browser tanpa header Authorization; route hanya memvalidasi signature, masa berlaku, dan token. Token berisi path terenkripsi, bukan path mentah.
- Validasi upload: gambar `jpg,jpeg,png,webp` maks 5 MB; lampiran pengumuman juga boleh `pdf` maks 5 MB; gambar juga dibatasi 24 megapiksel (`BatasPiksel`), dibaca dari kepala file sebelum gambarnya dibuka. Gambar di-resize/kompres sebelum disimpan. Nama file acak (UUID). File yang ditolak PHP sebelum validasi aplikasi (melebihi batas unggah server, terputus, atau gagal ditulis) mendapat pesan yang menyebut sebabnya, termasuk batas unggah server yang berlaku.
- Hapus file fisik saat record dihapus (observer / event). Gambar pengaturan yang diganti dihapus saat `PUT /pengaturan`; gambar hasil `POST /pengaturan/upload` yang tidak pernah disimpan dibersihkan `pengaturan:bersihkan-gambar` (B6.2).
- Foto absensi: `jpg,jpeg,png,webp` maks 2 MB, diproses seperti gambar lain, dan tidak memakai signed URL: dilayani `GET /absensi/{id}/foto` dengan `auth:sanctum` yang hanya mengizinkan pemilik, Kepala Sekolah, dan pemegang izin lihat `laporan_absensi`. Lampiran koreksi absensi (folder `absensi/lampiran/`, gambar atau PDF maks 5 MB) memakai signed URL seperti lampiran pengumuman.

## B6. Aturan bisnis kunci (wajib ada test-nya)

1. **Generate tagihan** (`TagihanService::generateBulanan(Carbon $periode)`): sesuai flowchart A6. Idempoten via unique index + pengecekan tagihan yang sudah ada, termasuk yang `dibatalkan` (dipulihkan lewat `POST /tagihan/{id}/aktifkan`, bukan dibuat ulang). Kode tagihan unik berurutan per bulan. Potongan keringanan dihitung: persen → `floor(nominal * nilai / 100)`, nominal → min(nilai, nominal). `total = nominal - potongan`. Jika total 0 → langsung `lunas`. Mengembalikan jumlah dibuat & dilewati. Tagihan sekali (`POST /tagihan`) hanya untuk jenis berperiode `sekali`; karena `periode` null tidak dijaga unique index, service melewati murid yang sudah punya tagihan jenis itu (selain `dibatalkan`) dan mengembalikan `{ dibuat, dilewati }`.
2. **Scheduler** (`routes/console.php`):
   - `tagihan:generate` tiap tanggal 1 pukul 00:10 WIB. Kalau bulan berjalan di luar tahun ajaran aktif (atau belum ada tahun ajaran aktif), tidak ada tagihan dibuat dan Kepala Sekolah mendapat notifikasi `tagihan_tertunda`
   - `tagihan:periksa-bulan-ini` harian 06:30 WIB: memberi tahu Kepala Sekolah sekali (`tagihan_tertunda`) kalau tagihan bulan berjalan belum dibuat, tanpa membuatnya
   - `tagihan:tandai-terlambat` harian 00:30 WIB (tagihan `belum_bayar` yang lewat jatuh tempo → `terlambat` + notifikasi)
   - `tagihan:pengingat` harian 07:00 WIB (H-`keuangan.hari_pengingat`)
   - `absensi:tandai-tidak-hadir` tiap 10 menit: jam masuk tutup diatur Kepala Sekolah, jadi command sendiri memeriksa hari kerja, tanggal libur, dan apakah jam masuk hari itu sudah tutup (jam per tanggal, jam khusus, atau jam bawaan); juga mengisi susulan hari kerja yang terlewat sampai 7 hari ke belakang; idempoten
   - `absensi:hapus-foto-lama` harian 01:00 WIB
   - `sanctum:prune-expired` harian 02:30 WIB dan penghapusan baris `cache` yang kedaluwarsa (kunci limiter) harian 02:40 WIB
   - `pengaturan:bersihkan-gambar` harian 02:00 WIB: menghapus file di folder `pengaturan/` (disk public) yang tidak dipakai kunci pengaturan mana pun dan terakhir diubah lebih dari sehari lalu. `POST /pengaturan/upload` menyimpan file sebelum tab CMS disimpan, jadi unggahan yang batal disimpan tertinggal; batas sehari menjaga unggahan di form yang masih terbuka. Jumlah file yang dihapus dicatat di log aplikasi
   - Semua command bisa dijalankan manual dengan opsi `--periode=YYYY-MM` / `--dry-run` untuk testing.
3. **Pembayaran** (`PembayaranService`): `catat()` mengunci baris tagihan, menolak tagihan `lunas` / `dibatalkan` dan jumlah di atas sisa, lalu menyimpan pembayaran `tunai` berstatus `diterima`; tagihan `lunas` + `lunas_at` saat sisa habis; wali diberi notifikasi yang menyebut sisa. Sisa selalu dihitung dari jumlah pembayaran `diterima` (`Tagihan::terbayar()` / `sisa()`, atau `denganTerbayar()` untuk daftar), tidak disimpan di kolom. `batalkan()` (Kepala Sekolah, alasan wajib) hanya untuk pembayaran `diterima`; tagihan `lunas` yang sisanya tidak lagi 0 kembali `terlambat` jika lewat jatuh tempo, selain itu `belum_bayar`; setelah transaksi, wali murid tagihan itu diberi `PembayaranDibatalkanNotification` (tagihan dibaca ulang supaya sisa di pesan sudah termasuk pembatalan). Tagihan yang sudah punya pembayaran `diterima` tidak bisa dibatalkan, dan potongan tidak boleh membuat total di bawah yang sudah dibayar. Kwitansi per pembayaran memuat total, yang sudah dibayar sebelumnya, dan sisa. Pencatatan dan pembatalan dicatat di activity log. Migration penambah kolom pembatalan berhenti kalau masih ada pembayaran `menunggu`.
4. **Tahun ajaran**: tepat 1 yang aktif. Tidak bisa menghapus TA yang sudah punya kelas/tagihan.
5. **Kelas**: 1 murid maksimal 1 kelas per TA; tolak penempatan jika melebihi kapasitas. Mengeluarkan murid dari kelas ditolak jika murid sudah punya rapor di kelas itu. Kenaikan kelas massal dalam 1 transaksi (update `kelas_murid.status` lama, buat penempatan baru; `lulus` → `murid.status = lulus`).
6. **Kode tautan**: tidak dipakai lagi. Wali menambahkan anak dengan NIS dan tanggal lahir (A2.2, butir 8).
7. **Guru**: akun hanya dibuat Kepala Sekolah (`POST /guru`, nama + email Google, tanpa password) dan langsung `aktif`; tidak ada pendaftaran mandiri. Login guru hanya lewat `POST /auth/staff/google`: ID token diverifikasi di BE (tanda tangan, `aud`, `iss`, `exp`, `email_verified`), email dicocokkan tanpa membedakan huruf besar, `google_sub` disimpan saat login pertama dan harus sama di login berikutnya, login tidak pernah membuat akun. Login pertama hanya diterima untuk `@gmail.com` atau akun Workspace (klaim `hd`), karena untuk email lain Google tidak menjamin pemiliknya masih sama. Guru nonaktif ditolak `ACCOUNT_INACTIVE`. Guru tidak dihapus. Mengganti email guru atau `POST /guru/{id}/reset-google` (dicatat di log aktivitas) mengosongkan `google_sub`. Profil guru milik Kepala Sekolah tidak muncul di `GET /guru`, tetapi bisa dibuka dan diubah lewat `GET/PUT /guru/{id}`; menonaktifkan profil itu atau mengubah izinnya (`PUT /guru/{id}/izin`, preset) ditolak dengan `BUSINESS_RULE`.
8. **Akun wali murid**: akun otomatis dibuat `NisMuridService::isi()` di dalam transaksi pengisian NIS, untuk murid aktif yang belum tertaut ke wali mana pun: username NIS, password awal `Murid::passwordAwalWali()` (diturunkan dari id murid dengan `APP_KEY`, tidak disimpan), `wajib_ganti_password = true`. Login wali (`POST /auth/wali/login`) hanya untuk role `wali_murid` dan login staff dengan password (`POST /auth/staff/login`) hanya untuk `super_admin`, login Google staff (`POST /auth/staff/google`) untuk `super_admin` dan `guru`; NIS salah dan password salah memberi pesan yang sama, status akun dicek setelah password benar. Middleware `password.diganti` menolak akun `wajib_ganti_password` dengan 403 `PASSWORD_WAJIB_DIGANTI` di semua route login kecuali `GET /auth/me`, `PUT /auth/password`, `POST /auth/logout`. Tambah anak: NIS + tanggal lahir cocok, murid aktif, belum tertaut ke akun ini, dan `murid.tautan_wali_dikunci` false (diperiksa setelah baris murid dikunci; menjadi true saat wali anak itu mengganti password awalnya, saat anak ditambahkan ke akun lain, dan saat Kepala Sekolah menautkan atau melepas wali); akun otomatis anak itu (username = NIS, `wajib_ganti_password = true`, hanya tertaut ke anak itu) dinonaktifkan, tokennya dicabut, dan tautannya dilepas. Reset password oleh Kepala Sekolah memakai password awal anak kontak utama dan mencabut semua token.
9. **Rapor**: `RaporPdfService::buatKelas()` memakai partial `pdf.bagian.gaya-rapor` dan `pdf.bagian.isi-rapor` yang sama dengan PDF per murid, dengan `page-break-before` untuk murid kedua dan seterusnya. Transisi status hanya sesuai flowchart; guru hanya bisa edit saat `draft`/`revisi`, Kepala Sekolah saat `diajukan`; rapor `terbit` bisa ditarik Kepala Sekolah ke `revisi` (notifikasi guru pembuat); `POST /rapor` otomatis membuat baris `rapor_detail` untuk semua elemen aktif. Terbit tidak mengirim notifikasi ke wali; rapor dicetak dan dibagikan sekolah.
10. **Pengumuman**: guru hanya boleh target `kelas` (kelas yang diampu) atau `murid` (murid di kelasnya). `is_publik` hanya untuk target `semua`. Saat terbit → notifikasi ke penerima sesuai target (via queue, chunk). Feed `GET /pengumuman` untuk user: target semua + target sesuai role + kelas anak/kelas diampu + murid anaknya. Lampiran opsional (satu file PDF atau gambar) disimpan sebelum transaksi dan dihapus lagi kalau penyimpanan gagal; mengganti atau menghapus lampiran dan menghapus pengumuman menghapus file lamanya setelah perubahan tersimpan.
11. **PPDB**: tolak jika `ppdb.dibuka = false`, di luar tanggal, kuota penuh (hitung pendaftaran selain `ditolak` untuk tahun ajaran `ppdb.tahun_ajaran_id`), atau NIK anak sudah punya pendaftaran selain `ditolak` atau sudah dipakai murid. `pendaftaran.tahun_ajaran_id` diisi dari `ppdb.tahun_ajaran_id`, `pendaftaran.hubungan` dari input pendaftar. Pendaftaran tanpa login (`wali_murid_id` null) memakai aturan yang sama. Terima → buat murid tanpa NIS dari isian formulir, baris `orang_tua`, dan centang berkas pendaftaran, tautkan wali pendaftar dengan `pendaftaran.hubungan`, masukkan kelas jika dipilih; satu transaksi. Kuota dan pemeriksaan NIK tidak menghitung `ditolak` dan `mengundurkan_diri`. `mengundurkanDiri()` mengunci pendaftaran, menyimpan `status_sebelum_mundur` dan alasan di `catatan`; untuk pendaftaran `diterima` memeriksa murid tidak punya tagihan, rapor, atau absensi murid lalu memanggil `MuridService::hapusData()`. `batalkanMundur()` hanya untuk `status_sebelum_mundur` `diajukan`/`diverifikasi`, memeriksa NIK dan kuota (mengunci baris tahun ajaran). Validasi PPDB: `BuatPendaftaranRequest` memakai aturan format `FormulirMurid` lalu `KelengkapanFormulir::kurang()` di `after()` (formulir wajib lengkap) dan `pernyataan` `accepted`. Pendaftar tanpa login dibuatkan akun wali saat NIS diisi (`NisMuridService`, B6.19), lalu `pendaftaran.wali_murid_id` diisi. Murid dari PPDB dibuat tanpa foto; formulir tidak menerima unggahan. `pendaftaran_diproses` hanya dikirim kalau akun wali sudah ada.
12. **Pengaturan**: `PengaturanService` dengan cache (invalidate saat update); validasi tipe per kunci (buat aturan validasi per kunci di satu tempat). `ppdb.dibuka = true` ditolak kalau `ppdb.tahun_ajaran_id` kosong atau tahun ajarannya tidak ada. Respons menambahkan pasangan `*_url` untuk field gambar (lihat A7 CMS & pengaturan).
13. **Dashboard**: `DashboardService` per role, sesuai payload di A7. Grafik pemasukan 12 bulan terakhir dari pembayaran `diterima`. `guru_aktif` tidak menghitung profil guru Kepala Sekolah; `total_belum_bayar` wali menjumlahkan sisa tagihan.
14. **Absensi** (`AbsensiService`, A2.12): peserta = `User::scopePesertaAbsensi` (role `guru` atau `super_admin`, status `aktif`). `absen()` memeriksa berurutan dengan jam server: lokasi sekolah sudah diatur, hari ini tidak sebelum `absensi.tanggal_mulai`, hari kerja, bukan tanggal libur, jam jenis itu terbuka, absen pulang butuh absen masuk selain `tidak_hadir`, belum absen jenis itu, akurasi ≤ batas, jarak Haversine ≤ radius; pelanggaran → `BUSINESS_RULE` dengan pesan sebabnya, tanpa menyimpan foto. Jam dibandingkan per menit sebagai `HH:MM` (batas "07:15" berlaku sampai 07:15:59). Jam per tanggal hanya dipilih `AturanAbsensi::jamMasuk($tanggal)` dan `jamPulang($tanggal)`: rentang `absensi.jam_tanggal` yang mencakup tanggal itu, lalu jam khusus hari itu dari `absensi.jam_khusus`, lalu jam bawaan; `jendela()`, `jendelaTerbuka()`, `belumBuka()`, `terlambat()`, dan `jendelaSudahTutup()` memakainya, begitu juga `GET /absensi/hari-ini`, jam tutup `tandaiTidakHadir()` untuk setiap tanggal susulan, dan `tidak_absen_pulang` rekap. `PengaturanService` memeriksa urutan jam khusus dan jam per tanggal seperti jam bawaan, menolak hari jam khusus yang tidak ada di hari kerja gabungan nilai tersimpan dan nilai baru, dan menolak rentang jam per tanggal yang bertumpuk (diperiksa setelah diurutkan per tanggal mulai). Unique (user_id, tanggal, jenis) menjadi penjaga terakhir permintaan bersamaan. Absen masuk berstatus `izin`/`sakit` melewati pemeriksaan lokasi, akurasi, dan jarak, butuh keterangan dan foto, dan membuat absen pulang hari itu ditolak; absen pulang sebelum jam pulang buka dengan keterangan disimpan `pulang_awal = true`. Setiap absen yang berhasil mengirim `AbsensiTercatatNotification`, dan setiap koreksi atau pencatatan oleh Kepala Sekolah untuk peserta lain mengirim `AbsensiDikoreksiNotification`. `tandaiTidakHadir()` memproses hari ini (setelah jam masuk tutup) dan 7 hari sebelumnya: untuk setiap hari kerja yang bukan tanggal libur, peserta aktif tanpa absen masuk hari itu yang akunnya dibuat sebelum jam tutup hari itu ditandai `tidak_hadir`; tanggal sebelum `absensi.tanggal_mulai` dilewati; idempoten. `PengaturanService::simpan()` menghapus baris `Absensi::scopeTidakHadirOtomatis` (masuk, `tidak_hadir`, tanpa waktu, foto, dan koreksi) pada tanggal libur yang baru ditambahkan dan mencatat jumlahnya di log aktivitas `absensi`/`tidak_hadir_dihapus`. `hapusFotoLama()` menghapus file foto dengan `tanggal` lebih lama dari `absensi.masa_simpan_foto_bulan` dan mengosongkan `foto_path`; baris absensi tetap. Koreksi hanya untuk absen masuk, catatan wajib, menyimpan `dikoreksi_oleh` dan `dikoreksi_at`. `koreksiBaru()` membuat absen masuk `hadir`/`terlambat` atau absen pulang tanpa status, tanpa waktu, lokasi, dan foto, untuk peserta aktif yang belum punya absensi jenis itu di tanggal itu (tidak setelah hari ini, tidak sebelum `absensi.tanggal_mulai`, hari kerja, bukan tanggal libur; absen pulang hanya kalau absen masuk tanggal itu `hadir`/`terlambat`), langsung dengan `dikoreksi_oleh`/`dikoreksi_at` dan log `absensi`/`dikoreksi` (dengan jenis, sebelum `null`); baris itu membuat `tandaiTidakHadir()` melewati peserta tersebut dan tidak termasuk `scopeTidakHadirOtomatis`, dan unique (user_id, tanggal, jenis) menolak baris yang dibuat bersamaan oleh scheduler atau absen peserta. Lampiran koreksi disimpan sebelum transaksi dan dihapus lagi kalau penyimpanan gagal; lampiran baru menghapus file lama setelah tersimpan; `hapusFotoLama()` juga menghapus lampiran. Rekap 1–3 bulan dan absensi harian (`RekapAbsensiService`) dihitung dari baris absensi rentang atau tanggal itu dengan aturan peserta yang sama; ekspor memakai `RekapAbsensiExport` (.xlsx dua sheet: `RekapAbsensiSheet` dengan `WithStrictNullComparison` supaya angka 0 tidak menjadi sel kosong, dan `HarianAbsensiSheet`) dan `pdf.rekap-absensi` (dompdf; bagian harian per peserta dengan `page-break-before`); baris harian dari `RekapAbsensiService::harianPerPeserta()`. **Akses absen susulan** (`AbsenSusulanService`): `beri()` memeriksa peserta, tanggal (hari absensi yang sah, dan hari ini atau hari kerja terakhir, dicari mundur paling jauh 31 hari), absensi yang sudah ada, dan akses aktif yang sama; `absen()` mengunci baris akses (`lockForUpdate`) supaya sekali pakai, menyimpan foto sebelum transaksi, lalu memperbarui baris `tidak_hadir` otomatis atau membuat baris baru; unique (user_id, tanggal, jenis) tetap penjaga terakhir.
15. **Izin guru** (`IzinGuruService`, A2.13): `atur()` mengganti seluruh baris `izin_guru` guru itu dalam transaksi dan mencatat log aktivitas `izin` (`sebelum`, `sesudah`, `preset`) hanya kalau ada perubahan; `terapkanPreset()` memakai isi `PresetIzin::izin()`. Profil guru milik Kepala Sekolah ditolak `BUSINESS_RULE`. Migration `pindahkan_izin_keuangan_ke_izin_guru` memindahkan `bisa_kelola_keuangan = true` (selain profil Kepala Sekolah) menjadi izin `keuangan` `kelola` lalu menghapus kolomnya.
16. **Status murid** (`StatusMuridService`, A2.14): `terapkan()` (di dalam transaksi pemanggil) memeriksa tanggal tidak sebelum tanggal masuk dan tahun lulus tidak sebelum tahun masuk, menyimpan `status`, `tanggal_keluar`, `tahun_lulus` (hanya lulus), `sekolah_tujuan` (hanya pindah), `keterangan_status` (hanya non-aktif), menulis `riwayat_status_murid`, dan menyesuaikan penempatan di TA aktif (lulus → `lulus`, pindah/keluar → `keluar`, aktif → `aktif` dengan cek kapasitas). `ubah()` menolak status yang sama; `ubahMassal()` melewati murid berstatus sama dan menjalankan semuanya dalam satu transaksi. Kenaikan kelas memanggil `terapkan()` untuk murid lulus (tahun lulus = tahun akhir TA aktif). Generate tagihan memakai `KelasMurid::berjalan()`: murid aktif dengan penempatan `aktif`, atau `naik`/`tinggal` di tahun ajaran yang masih aktif.
17. **Import murid** (`ImportMuridService`, A2.14): membaca sheet pertama lewat `maatwebsite/excel` (CSV dengan pemisah koma atau titik koma), maks 500 baris. File dibaca `LembarImport` (dipakai juga import NIS), yang menolak isi XML di atas 10 MB dan sel di bawah baris 1000 sebelum array dibentuk. Baris judul dicari di 10 baris pertama (`cariJudul`: baris pertama yang berisi `nama_lengkap` dan minimal tiga kolom dikenal; kalau tidak ada, baris pertama); judul kosong memakai sub-judul di bawahnya, alias di `KolomImportMurid::ALIAS_JUDUL`, dan `pekerjaan`/`perkerjaan` mengikuti kolom ayah, ibu, atau wali terakhir di kirinya (`petaKolom`). Baris yang isinya hanya judul dikenal atau label tahun ajaran (`\d{4}/\d{4}`) dan baris tanpa data dilewati; `nomor` adalah nomor baris di spreadsheet. Tanggal dari nomor seri Excel, `YYYY-MM-DD`, `DD/MM/YYYY`, `DD-MM-YYYY`, atau `j F Y` dengan nama bulan Indonesia dinormalkan ke `YYYY-MM-DD`. Sebelum validasi, `denganBawaan()` mengisi `nama_panggilan` (kata pertama nama lengkap) serta `agama` dan `tanggal_masuk` dari `ImportMuridRequest::bawaan()` kalau kosong; pekerjaan teks bebas dipetakan `KolomImportMurid::kodePekerjaan()` (label atau kode, `ALIAS_PEKERJAAN`, sisanya `lainnya` dengan teks asli di `*_pekerjaan_lainnya`). Aturan data diri sama dengan `POST /murid` (`SimpanMuridRequest::aturanDataDiri()`); duplikat lewat NISN (termasuk murid terhapus dan baris sebelumnya) atau nama lengkap + tanggal lahir untuk baris tanpa NISN; kelas dicocokkan nama di TA aktif dengan sisa kapasitas. Simpan memeriksa ulang, lalu menyimpan semua baris valid dalam satu `DB::transaction` (murid tanpa NIS dan penempatan kelas; tanpa akun wali). Pelanggaran unique saat menyimpan → `BUSINESS_RULE`, tidak ada yang tersimpan. Kolom template ada di `KolomImportMurid`: kolom formulir data murid opsional, judul kolom wajib diberi `*` (dibuang oleh slug judul; `KolomImportMurid::WAJIB` hanya lima kolom yang harus ada di file, sedangkan `BAWAAN` memuat tiga kolom wajib terisi yang boleh kosong karena punya nilai bawaan), kolom pilihan diberi data validation list yang merujuk sheet Petunjuk dan dinormalkan dari label atau kode (`KolomImportMurid::kode()`), kolom datar `ayah_nama` diubah menjadi `ayah.nama` lalu divalidasi dengan aturan `FormulirMurid` dan aturan kontak utama, dan NIK dobel dengan murid atau baris sebelumnya ditolak.
18. **Absensi murid** (`AbsensiMuridService`, A2.15): `alasanTanggalDitolak()` memakai `Kelas::hariSekolah()` dan `Kelas::liburPada()` (bukan `AturanAbsensi`). `simpan()` memeriksa tanggal dan kecocokan murid dengan penempatan aktif, lalu dalam satu `DB::transaction` mengunci baris yang sudah ada (`whereDate` + `lockForUpdate`) dan memperbarui atau membuat baris tiap murid; unique (murid_id, tanggal) yang terlanggar karena penyimpanan bersamaan → `BUSINESS_RULE`. Rekap dihitung dari baris `kelas_id` itu di bulan itu yang tanggalnya masih hari sekolah dan tidak termasuk libur kelas; baris lain tidak dihapus. Ekspor `RekapAbsensiMuridExport` (dengan `WithStrictNullComparison`) dan `pdf.rekap-absensi-murid`. `HariSekolahKelasService::tambahLibur()` memeriksa rentang di dalam tahun ajaran kelas, lalu dalam transaksi mengunci baris kelas (`lockForUpdate`) dan menolak rentang yang bertumpuk dengan libur kelas itu. Migration `tambah_hari_sekolah_ke_kelas_table` menyalin `absensi.hari_kerja` ke semua kelas yang ada; `KelasService::buat()` menyalinnya untuk kelas baru. Ekspor laporan keuangan (`TagihanSheet`, `PembayaranSheet`) juga memakai `WithStrictNullComparison`.
19. **NIS murid** (`NisMuridService`, A2.1): `periksa()` dipakai pengisian satu murid, tabel web, dan import Excel: NIS dinormalkan seperti username login wali (huruf besar, tanpa spasi), format `[A-Z0-9./-]` maks 20, dobel antarbaris (semua baris ditandai), dipakai murid lain (termasuk yang dihapus) atau username akun lain, murid tidak ada atau sudah punya NIS, dan nama di file tidak sama dengan nama murid (huruf kecil, spasi dirapikan). `isi()` mengunci baris murid, memeriksa ulang, menyimpan NIS, lalu membuat akun wali otomatis untuk murid aktif tanpa wali dengan nama, hubungan, dan nomor HP orang tua `murid.kontak_utama` (tanpa kontak utama: `Wali <panggilan>`, `wali`, tanpa HP); murid dari PPDB tanpa login juga mengisi `pendaftaran.wali_murid_id` dan mengirim `pendaftaran_diproses` atau, kalau NIS diubah, mengganti username akun yang memakai NIS lama dan mengirim `username_diubah` ke akun aktif. Notifikasi dikirim lewat `DB::afterCommit`. Simpan massal membuat hash password awal di luar transaksi per kelompok 50 baris (`set_time_limit` diulang setiap kelompok dan dikembalikan sesudahnya), lalu memanggil `isi()` untuk semua baris valid dalam satu `DB::transaction`; pelanggaran unique → `BUSINESS_RULE`, tidak ada yang tersimpan. `MuridService::hapus()` (lewat `hapusData()`) mengosongkan `nis`, `nisn`, dan `nik` murid dan username akun otomatisnya yang belum dipakai, supaya nomor yang salah input bisa dipakai lagi. Kolom `murid.nis` nullable `string(20)` lewat migration `nis_murid_diisi_kepala_sekolah`; NIS lama tidak diubah.
20. **Formulir data murid** (A2.16): `FormulirMurid` menyimpan kolom data anak bersama murid dan pendaftaran, aturan format (semua nullable), dan nama field. `KelengkapanFormulir::kurang()` satu-satunya sumber field wajib (dipakai validasi PPDB, `Murid::perbaruiKelengkapan()` untuk kolom `data_lengkap`, dan `data_kurang` di detail murid); `masalahKontakUtama()` juga dipakai `SimpanMuridRequest`, import, dan isian wali. `OrangTuaService::simpan()` mengganti baris per peran yang dikirim dan menghapus peran yang semua isiannya kosong. `MuridService::lengkapi()` (wali) mengunci murid, menggabungkan isian kosong lewat `IsianKosong`, menolak isian terisi yang dikirim dengan nilai lain, lalu menghitung ulang kelengkapan; log `murid`/`dilengkapi_wali` hanya menyimpan nama field. `BerkasFisikService::centang()` mencatat waktu dan pencentang dan log `berkas_diubah`. Migration `tambah_data_formulir_ke_murid_table` berhenti kalau ada NIK dobel di murid yang belum dihapus; `pindahkan_orang_tua_pendaftaran` memindahkan kolom orang tua lama pendaftaran ke `orang_tua`.

## B7. Keamanan

- Rate limit: login staff 3/menit per IP+email, 10/menit per IP, dan gagal 20/jam per email tanpa IP, login Google staff 10/menit per IP, login wali 5/menit per IP+username, 20/menit per IP, login gagal per username tanpa IP 10/jam dan 30/hari, dan login gagal 300/hari per IP untuk akun yang belum pernah masuk dari IP itu, lupa dan reset password 5/menit per IP dan 3 email/jam per alamat, password lama yang salah saat ganti password atau email Kepala Sekolah 10/jam dan 30/hari per user, tambah anak 5/menit per user, gagal 10/hari per NIS dan 20/hari per user, NIK anak yang ditolak 10/hari per user, pendaftaran PPDB 3/jam, 10/hari, dan 10 pengiriman/menit per IP atau per user yang login, cek status pendaftaran 10/menit per IP, gagal 20/hari per kode dan 50/hari per IP, absen 10/menit per user, unduh PDF dan ekspor rekap atau laporan 30/menit per user, unggah gambar (kegiatan, galeri, rapor, murid, pengaturan, pengumuman, avatar) 30/menit per user, API umum 120/menit per user. Batas gagal per akun atau kode dihitung terpisah untuk IP yang pernah berhasil (`IpDikenal`, 30 hari), dan jatahnya diambil sebelum permintaan diproses (`BatasiPercobaan`), jadi percobaan bersamaan tidak melewatinya. Semua limiter berbasis IP memakai IP klien asli dari proxy di `TRUSTED_PROXIES`; alamat IPv6 dihitung per blok /64.
- Daftar isian di request selalu punya `max`, dan aturan per isian tidak dijalankan kalau jumlahnya melewati batas itu (`MembatasiDaftarIsian`). Body selain unggahan multipart dibatasi 1 MB di `docker/Caddyfile`.
- Penolakan aturan bisnis dan izin dicatat di log aplikasi dengan level `info`, bukan `error`.
- CORS hanya `FRONTEND_URL` (env), izinkan header Authorization. Tidak pakai cookie.
- Password minimal 8 karakter, `Password::defaults()` dengan huruf + angka.
- Token Sanctum dengan nama perangkat dari field `perangkat` di login (`web` / `mobile`, default `web`), expired 30 hari. Token `web` juga ditolak kalau tidak dipakai lebih dari 1 hari, token `mobile` lebih dari 30 hari (`last_used_at`, atau `created_at` untuk token yang belum pernah dipakai), supaya perangkat yang ditinggal tanpa logout tidak tetap masuk; batas 30 hari sejak login tetap berlaku.
- Semua HTML dari user disanitasi sebelum disimpan, hanya elemen yang bisa dibuat editor FE (`config/purify.php`): tanpa gambar dan atribut gaya, tautan hanya `http`, `https`, `mailto`, dan `tel`.
- Activity log untuk: perubahan status akun, perubahan izin modul guru dan penerapan preset, perubahan status murid (satu dan massal), penambahan, perubahan (nama field saja), dan penghapusan murid, import murid, perubahan jenis tagihan dan keringanan, tagihan sekali bayar, reset tautan Google guru, penggantian email akun guru dan Kepala Sekolah, perubahan data wali oleh Kepala Sekolah, pencatatan dan pembatalan pembayaran, perubahan, pembatalan, dan pengaktifan kembali tagihan, generate tagihan, terbit/revisi/tarik rapor dan perbaikan rapor oleh Kepala Sekolah, keputusan PPDB, perubahan pengaturan, tautkan/ubah/lepas wali, pembuatan akun wali otomatis, pengisian dan perubahan NIS beserta penggantian username akun wali, penonaktifan akun otomatis yang belum dipakai, penyesuaian password awal saat tanggal lahir murid diubah, reset password wali oleh Kepala Sekolah, koreksi status absensi, penghapusan tanda tidak hadir otomatis saat tanggal libur ditambahkan, pemberian dan pencabutan akses absen susulan, centang berkas fisik pendaftaran dan murid, pendaftar mengundurkan diri dan pembatalannya, pelengkapan data anak oleh wali (nama field saja, tanpa nilai).

## B8. Seeder

- `SuperAdminSeeder`: dari env `SUPERADMIN_NAME`, `SUPERADMIN_EMAIL`, `SUPERADMIN_PASSWORD`. Sekaligus membuat profil `guru` milik Kepala Sekolah (jabatan "Kepala Sekolah").
- `ElemenPenilaianSeeder`, `PengaturanSeeder` (nilai default A4 termasuk grup `absensi`, isi profil & landing dengan konten contoh yang wajar untuk TK).
- `DemoSeeder` (hanya dijalankan manual/di local): 1 TA aktif 2026/2027, 4 kelas (TK A1, A2, B1, B2), 6 guru aktif tanpa password + 1 guru nonaktif (1 guru dengan preset Bendahara, 1 guru dengan preset Admin Website), 60 murid (empat dari lima dengan formulir data murid lengkap beserta ayah dan ibu, sisanya seperti data lama), akun wali dengan username NIS per murid (ada yang punya 2 anak, ada anak dengan ayah & ibu, minimal satu akun sudah ganti password dan satu masih wajib ganti), jenis tagihan SPP bulanan + uang kegiatan, tagihan 3 bulan terakhir dengan campuran status (lunas, lunas lewat dua cicilan, terlambat, terlambat yang baru dicicil; semua pembayaran tunai), kegiatan dengan foto placeholder, rapor berbagai status, pengumuman, agenda, 5 pendaftar PPDB dengan formulir lengkap, 2 album galeri, titik sekolah untuk absensi dan absensi guru aktif serta Kepala Sekolah 14 hari terakhir (termasuk izin, sakit, dan pulang lebih awal).
- Tulis akun demo di `dokumentasi.md`.

## B9. Integrasi dengan frontend

- Export spec OpenAPI: `php artisan scramble:export --path=storage/api-docs/api.json` setiap selesai fase yang mengubah API. FE akan generate type TypeScript dari file ini, jadi nama field harus sama dengan A7.
- Sediakan `GET /api/v1/health` → `{ status: "ok", time }`.

---

# BAGIAN C — ANTI AI-SLOP (WAJIB, DICEK TIAP AKHIR FASE)

"AI-slop" = hasil yang kelihatan jelas dibuat AI tanpa dipikir: generik, berlebihan, penuh basa-basi, atau mengarang. Proyek ini harus terlihat dan terbaca seperti dikerjakan developer yang paham konteks TK ini. Aturan di bawah bersifat **larangan konkret**, bukan saran.

## C1. Kode (berlaku untuk semua file)

- **Komentar hanya untuk "kenapa"**, bukan "apa". Dilarang komentar yang mengulang kode (`// ambil data murid` di atas `$murid = Murid::find()`), komentar banner/pembatas (`// ===== SECTION =====`), dan komentar penjelasan tutorial.
- **Dilarang** kode mati, kode yang di-comment, import tidak terpakai, `console.log` / `dd()` / `dump()` / `var_dump` tertinggal, `TODO` tanpa tiket/alasan.
- **Dilarang emoji** di kode, log, pesan commit, nama file, dan pesan error.
- **Jangan over-engineering (YAGNI):** tidak ada Repository pattern di atas Eloquent, tidak ada interface dengan satu implementasi, tidak ada `BaseService`/`BaseController` generik, tidak ada factory/strategy untuk satu kasus, tidak ada komponen wrapper yang cuma meneruskan props. Abstraksi baru boleh dibuat kalau pola yang sama sudah muncul **3 kali**.
- **Jangan menambah fitur, config, atau paket di luar desain** (dark mode, i18n multi-bahasa, feature flag, analytics, PWA, websocket, dsb). Kalau menurutmu perlu, usulkan dulu.
- **Jangan menelan error:** tidak ada `try/catch` kosong, tidak ada `catch` yang mengembalikan sukses palsu atau pesan generik tanpa log.
- **Jangan mengarang API/paket.** Sebelum memakai method atau opsi sebuah library, pastikan ada di versi yang terpasang (baca dokumentasi / source di `vendor` / `node_modules`). Kalau ragu, bilang.
- **Tidak ada data hardcode di komponen/controller** kalau datanya ada di API/database/pengaturan. Angka ajaib pindahkan ke konstanta/config dengan nama yang jelas.
- **Penamaan jelas dan konsisten dengan glosarium (C4).** Dilarang `data2`, `temp`, `handleClick2`, `newFunction`, `res`, `obj`, file keranjang sampah (`utils.ts` / `Helper.php` berisi puluhan fungsi campur aduk) — kelompokkan per domain.
- **Ukuran wajar:** komponen React > ±250 baris atau method > ±40 baris dipecah berdasarkan tanggung jawab, bukan dipotong asal.
- **Jangan membungkam checker:** dilarang `@ts-ignore`, `@ts-expect-error`, `eslint-disable`, `@phpstan-ignore`, non-null assertion `!` kecuali ada komentar alasan yang masuk akal.
- **Konsisten:** satu cara untuk satu hal (satu pola fetch data, satu pola form, satu pola response). Jangan campur gaya di file berbeda.

## C2. Test

- Test menguji **perilaku** (input → output/efek), bukan detail implementasi.
- Dilarang test kosong, `assertTrue(true)`, test yang me-mock hal yang sedang diuji, atau snapshot massal tanpa makna.
- Nama test menjelaskan skenario dalam kalimat (`wali tidak bisa melihat tagihan anak orang lain`).
- Test harus benar-benar dijalankan. Jangan melaporkan "semua test lulus" tanpa menjalankannya.

## C3. Teks UI, konten, dan pesan

- **Bahasa Indonesia yang wajar, spesifik, dan singkat.** Tulis seperti staf TU yang ramah, bukan brosur marketing.
- **Bahasa formal dan baku, kalimat tetap pendek** (permintaan Key 2026-12-28, sama dengan web dan aplikasi): "jika" bukan "kalau"; "dapat" bukan "bisa"; "memiliki" bukan "punya"; "gunakan", "digunakan", "menggunakan" bukan "pakai", "dipakai", "memakai"; "agar" bukan "supaya"; "melalui" bukan "lewat"; "melewati jatuh tempo"; "terlebih dahulu" bukan "dulu"; "sehingga" tanpa koma bukan ", jadi". Berlaku untuk semua pesan API, notifikasi, PDF, dan petunjuk Excel. `tests/Unit/BahasaFormalTest.php` gagal kalau kata lama muncul lagi.
- **Kata/frasa terlarang:** "seamless", "revolusioner", "solusi terdepan/terbaik", "era digital", "transformasi digital", "memberdayakan", "tingkatkan pengalaman Anda", "platform all-in-one", "mudah, cepat, dan aman", "#1", "canggih", "inovatif", "Selamat datang di masa depan…", "Mari bersama…". Juga hindari pola tiga kata sifat berjejer.
- **Dilarang emoji dan tanda seru berlebihan** di UI. Maksimal satu tanda seru untuk pesan sukses yang memang perlu.
- **Label tombol = kata kerja yang spesifik:** "Unggah Bukti Transfer", "Setujui Guru", "Terbitkan Rapor" — bukan "Submit", "Kirim Sekarang!", "Lanjutkan" di mana-mana.
- **Pesan error** menjelaskan apa yang terjadi + apa yang bisa dilakukan ("Kode tautan sudah kedaluwarsa. Minta kode baru ke pihak sekolah."), bukan "Terjadi kesalahan".
- **Empty state** memberi arah tindakan yang nyata ("Belum ada tagihan bulan ini."), bukan kalimat puitis.
- **Dilarang data palsu yang tampil ke publik:** tidak ada statistik karangan ("1000+ siswa bahagia"), testimoni fiktif, rating bintang, atau logo mitra palsu. Semua konten landing berasal dari CMS / API.
- **Data seed/mock realistis Indonesia:** nama anak & orang tua Indonesia yang wajar, alamat Semarang, nomor HP format `08xx`. Dilarang "John Doe", "Test User", "Lorem ipsum", "asdf".

## C4. Glosarium istilah (pakai persis, di kode dan UI)

| Istilah | Jangan diganti dengan |
|---|---|
| Kepala Sekolah | Admin utama, Principal, Kepsek (di UI) |
| Guru | Pengajar, Staff, Teacher |
| Wali Murid | Parent, User (di UI). "Orang Tua / Wali" hanya di tab login |
| Murid | Siswa, Peserta didik, Student (pilih satu: **Murid**) |
| Tagihan | Invoice, Bill |
| Pembayaran | Transaksi, Payment |
| Kegiatan Kelas | Aktivitas, Jurnal, Post |
| Rapor | Laporan perkembangan, Report card |
| Pengumuman | Info, Berita, Broadcast |
| Tahun Ajaran | Periode, Academic year |
| Password | Kata sandi |

## C5. Dokumentasi, commit, dan laporan fase

- `dokumentasi.md` & README **faktual dan padat**: tanpa kalimat pembuka basa-basi, tanpa emoji di heading ("🚀 Fitur Utama"), tanpa mengklaim fitur yang belum dibuat. Tulis yang benar-benar ada dan cara menjalankannya.
- **Commit** kecil per fitur, format Conventional Commits (`feat(tagihan): generate tagihan bulanan otomatis`), jelaskan apa & kenapa. Dilarang "update files", "fix", "wip", atau commit raksasa satu fase sekaligus.
- **Laporan akhir fase jujur:** sebutkan apa yang sudah diuji dan bagaimana, apa yang gagal, apa yang belum terverifikasi, dan asumsi yang kamu ambil. Dilarang "semua berjalan sempurna" / "production-ready" tanpa bukti.

## C6. Cek otomatis sebelum lapor fase

Jalankan pencarian ini dan bersihkan hasilnya (atau jelaskan kenapa sah):
- Emoji di source: cari karakter emoji di folder source.
- Sisa debug: `console.log`, `debugger`, `dd(`, `dump(`, `var_dump`, `ray(`.
- Placeholder: `TODO`, `FIXME`, `lorem`, `ipsum`, `John Doe`, `example.com` (kecuali di test).
- Pembungkam checker: `@ts-ignore`, `eslint-disable`, `@phpstan-ignore`, `as any`, `: any`.
- Kata terlarang C3 di file UI/konten/seed.

Buat perintah ini sebagai script (`npm run check:slop` di FE / `composer check:slop` di BE) supaya bisa dijalankan ulang.

## C7. Khusus backend

- Controller tipis (sesuai B2); jangan pindahkan semua logika ke satu `GodService` raksasa. Satu service per domain.
- Resource hanya mengeluarkan field yang ada di A7. Jangan menambah field "biar lengkap" dan jangan mengembalikan model mentah.
- Jangan membuat endpoint yang tidak ada di A7. Kalau butuh endpoint baru, usulkan dulu beserta alasannya.
- Migration rapi: satu migration per tabel (plus migration terpisah untuk perubahan), nama kolom persis desain, tidak ada kolom "jaga-jaga".
- Template PDF (rapor & kwitansi) sederhana dan resmi: kop sekolah dari pengaturan, tabel rapi, tanpa ornamen berlebihan.
- Pesan notifikasi & email singkat dan spesifik ("Tagihan SPP Oktober 2026 untuk Aisyah sebesar Rp 150.000 jatuh tempo 10 Oktober."), bukan template generik.

---

# BAGIAN D — FASE PENGERJAAN

| Fase | Isi | Selesai jika |
|---|---|---|
| **0. Analisis** | Baca semua, cek versi & kompatibilitas paket, susun rencana migration & folder, daftar pertanyaan. **Tanpa kode.** | Rencana disetujui |
| **1. Fondasi** | Install Laravel + paket, config (timezone, locale id, lang validasi), `ApiResponse`, exception handler, middleware, semua Enum, Scramble (`/docs/api` + auth Bearer), CORS, Pint/Larastan/Pest, `/health`, `dokumentasi.md` | `/docs/api` terbuka, test health lulus |
| **2. Database** | Semua migration, model + relasi + cast + scope, factory, seeder (termasuk DemoSeeder) | `migrate:fresh --seed` sukses, test relasi dasar lulus |
| **3. Auth & akun** | Login, Google, register guru, lupa/reset password, me, profil, password, manajemen guru (CRUD, approval, status, izin keuangan), onboarding wali, tautkan anak, manajemen wali murid, policies dasar | Test: semua jalur login & status akun, approval guru, tautkan anak (sukses, kode salah, kedaluwarsa, tanggal lahir salah, rate limit) |
| **4. Master akademik** | Tahun ajaran, kelas, penempatan murid, kenaikan massal, murid (CRUD, foto, kode tautan, lepas wali), media signed URL | Test scoping guru/wali, kapasitas kelas, 1 kelas per TA |
| **5. Keuangan** | Jenis tagihan, keringanan, generate (service + command + scheduler), tagihan sekali, pembayaran (upload, tunai, terima, tolak), bukti, kwitansi PDF, laporan, export Excel, tunggakan, pengingat & terlambat | Test: generate idempoten + keringanan, alur pembayaran lengkap, izin keuangan guru |
| **6. Akademik & komunikasi** | Kegiatan + foto, elemen penilaian, rapor (alur status + PDF), pengumuman + targeting + feed, agenda, notifikasi (endpoint + semua jenis A7) | Test alur rapor, feed pengumuman per role, guru tidak bisa target kelas lain |
| **7. PPDB, CMS, dashboard** | Pendaftaran (alur lengkap), pengaturan + upload, galeri, semua endpoint `/public/*`, `GET /dashboard` per role, log aktivitas | Test PPDB terima → murid + tautan, kuota, dashboard per role |
| **8. Hardening** | Rate limit, audit N+1, index, cek ulang semua bentuk respons di `/docs/api`, export `api.json`, lengkapi `dokumentasi.md` & README | Semua test, Pint, Larastan hijau; `api.json` ter-update |

Mulai dari **Fase 0** sekarang.
