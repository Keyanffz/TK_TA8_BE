<?php

use App\Http\Controllers\Api\V1\Absensi\AbsensiController;
use App\Http\Controllers\Api\V1\Absensi\AbsenSusulanController;
use App\Http\Controllers\Api\V1\AbsensiMurid\AbsensiMuridController;
use App\Http\Controllers\Api\V1\AbsensiMurid\HariSekolahKelasController;
use App\Http\Controllers\Api\V1\Agenda\AgendaController;
use App\Http\Controllers\Api\V1\Auth\AuthController;
use App\Http\Controllers\Api\V1\Auth\PerangkatController;
use App\Http\Controllers\Api\V1\Auth\ProfilController;
use App\Http\Controllers\Api\V1\Auth\ResetPasswordController;
use App\Http\Controllers\Api\V1\Dashboard\DashboardController;
use App\Http\Controllers\Api\V1\Galeri\GaleriController;
use App\Http\Controllers\Api\V1\Guru\GuruController;
use App\Http\Controllers\Api\V1\Guru\IzinGuruController;
use App\Http\Controllers\Api\V1\HealthController;
use App\Http\Controllers\Api\V1\Kegiatan\KegiatanKelasController;
use App\Http\Controllers\Api\V1\Kelas\KelasController;
use App\Http\Controllers\Api\V1\Kelas\PenempatanMuridController;
use App\Http\Controllers\Api\V1\Keuangan\JenisTagihanController;
use App\Http\Controllers\Api\V1\Keuangan\KeringananController;
use App\Http\Controllers\Api\V1\Keuangan\LaporanController;
use App\Http\Controllers\Api\V1\Keuangan\PembayaranController;
use App\Http\Controllers\Api\V1\Keuangan\TagihanController;
use App\Http\Controllers\Api\V1\LogAktivitas\LogAktivitasController;
use App\Http\Controllers\Api\V1\MediaController;
use App\Http\Controllers\Api\V1\Murid\ImportMuridController;
use App\Http\Controllers\Api\V1\Murid\MuridController;
use App\Http\Controllers\Api\V1\Murid\NisMuridController;
use App\Http\Controllers\Api\V1\Murid\StatusMuridController;
use App\Http\Controllers\Api\V1\Notifikasi\NotifikasiController;
use App\Http\Controllers\Api\V1\Pengaturan\PengaturanController;
use App\Http\Controllers\Api\V1\Pengumuman\PengumumanController;
use App\Http\Controllers\Api\V1\Ppdb\PendaftaranController;
use App\Http\Controllers\Api\V1\Publik\PublikController;
use App\Http\Controllers\Api\V1\Rapor\ElemenPenilaianController;
use App\Http\Controllers\Api\V1\Rapor\RaporController;
use App\Http\Controllers\Api\V1\TahunAjaran\TahunAjaranController;
use App\Http\Controllers\Api\V1\Wali\AnakController;
use App\Http\Controllers\Api\V1\Wali\ProfilWaliController;
use App\Http\Controllers\Api\V1\WaliMurid\WaliMuridController;
use Illuminate\Support\Facades\Route;

// Paling banyak 18 digit: angka yang lebih panjang tidak muat di integer 64 bit.
foreach (['id', 'murid_id', 'wali_murid_id', 'detail_id', 'libur_id'] as $parameter) {
    Route::pattern($parameter, '[0-9]{1,18}');
}

// Health check dan file private tidak memakai limiter api: health dipanggil pemantau, dan satu halaman
// kegiatan bisa memuat puluhan foto lewat signed URL dari satu IP sekolah.
Route::get('/health', HealthController::class)->name('health');
Route::get('/media/{token}', MediaController::class)->middleware('signed:relative')->name('media');

Route::prefix('auth')->middleware('throttle:api')->group(function () {
    Route::post('/staff/login', [AuthController::class, 'loginStaff'])->middleware('throttle:login-staff');
    Route::post('/staff/google', [AuthController::class, 'loginGoogle'])->middleware('throttle:login-google');
    Route::post('/wali/login', [AuthController::class, 'loginWali'])->middleware('throttle:login-wali');
    Route::post('/forgot-password', [ResetPasswordController::class, 'kirimTautan'])->middleware('throttle:reset-password');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->middleware('throttle:reset-password');
});

// Tiga route ini tetap terbuka untuk wali yang masih wajib mengganti password awalnya.
Route::middleware(['auth:sanctum', 'akun.aktif', 'throttle:api'])->prefix('auth')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/password', [ProfilController::class, 'gantiPassword'])->middleware(['role:super_admin,wali_murid', 'throttle:ganti-password']);
});

Route::middleware(['auth:sanctum', 'akun.aktif', 'password.diganti', 'throttle:api'])->group(function () {
    Route::put('/auth/profil', [ProfilController::class, 'perbarui'])->middleware('throttle:unggah-foto');
    Route::put('/perangkat', PerangkatController::class);

    // Tidak bisa didelegasikan ke guru (A2.13), atau tidak termasuk modul izin mana pun.
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/guru', [GuruController::class, 'index']);
        Route::post('/guru', [GuruController::class, 'store']);
        Route::get('/guru/{id}', [GuruController::class, 'show']);
        Route::put('/guru/{id}', [GuruController::class, 'update'])->middleware('throttle:ganti-password');
        Route::patch('/guru/{id}/status', [GuruController::class, 'ubahStatus']);
        Route::post('/guru/{id}/reset-google', [GuruController::class, 'resetGoogle']);

        Route::get('/izin', [IzinGuruController::class, 'index']);
        Route::put('/guru/{id}/izin', [IzinGuruController::class, 'update']);
        Route::post('/guru/{id}/izin/preset', [IzinGuruController::class, 'preset']);

        Route::get('/wali-murid', [WaliMuridController::class, 'index']);
        Route::get('/wali-murid/{id}', [WaliMuridController::class, 'show']);
        Route::put('/wali-murid/{id}', [WaliMuridController::class, 'update']);
        Route::patch('/wali-murid/{id}/status', [WaliMuridController::class, 'ubahStatus']);
        Route::post('/wali-murid/{id}/reset-password', [WaliMuridController::class, 'resetPassword']);

        Route::post('/tahun-ajaran', [TahunAjaranController::class, 'store']);
        Route::put('/tahun-ajaran/{id}', [TahunAjaranController::class, 'update']);
        Route::delete('/tahun-ajaran/{id}', [TahunAjaranController::class, 'destroy']);
        Route::post('/tahun-ajaran/{id}/aktifkan', [TahunAjaranController::class, 'aktifkan']);

        Route::post('/kelas', [KelasController::class, 'store']);
        Route::put('/kelas/{id}', [KelasController::class, 'update']);
        Route::delete('/kelas/{id}', [KelasController::class, 'destroy']);
        Route::post('/kelas/{id}/murid', [PenempatanMuridController::class, 'tempatkan']);
        Route::delete('/kelas/{id}/murid/{murid_id}', [PenempatanMuridController::class, 'keluarkan']);
        Route::post('/kelas/kenaikan', [PenempatanMuridController::class, 'kenaikan']);

        Route::post('/murid/{id}/wali', [MuridController::class, 'tautkanWali']);
        Route::patch('/murid/{id}/wali/{wali_murid_id}', [MuridController::class, 'ubahWali']);
        Route::delete('/murid/{id}/wali/{wali_murid_id}', [MuridController::class, 'lepasWali']);

        Route::patch('/murid/{id}/nis', [NisMuridController::class, 'isi']);
        Route::get('/murid/nis/template', [NisMuridController::class, 'template']);
        Route::post('/murid/nis/import/pratinjau', [NisMuridController::class, 'pratinjauImport']);
        Route::post('/murid/nis/import', [NisMuridController::class, 'simpanImport']);
        Route::post('/murid/nis/batch/pratinjau', [NisMuridController::class, 'pratinjauBatch']);
        Route::post('/murid/nis/batch', [NisMuridController::class, 'simpanBatch']);

        Route::post('/jenis-tagihan', [JenisTagihanController::class, 'store']);
        Route::put('/jenis-tagihan/{id}', [JenisTagihanController::class, 'update']);
        Route::delete('/jenis-tagihan/{id}', [JenisTagihanController::class, 'destroy']);
        Route::post('/tagihan/generate', [TagihanController::class, 'generate']);
        Route::patch('/tagihan/{id}/batalkan', [TagihanController::class, 'batalkan']);
        Route::post('/tagihan/{id}/aktifkan', [TagihanController::class, 'aktifkan']);
        Route::post('/pembayaran/{id}/batalkan', [PembayaranController::class, 'batalkan']);

        Route::post('/rapor/{id}/terbitkan', [RaporController::class, 'terbitkan']);
        Route::post('/rapor/{id}/revisi', [RaporController::class, 'revisi']);
        Route::post('/rapor/{id}/tarik', [RaporController::class, 'tarik']);

        Route::post('/elemen-penilaian', [ElemenPenilaianController::class, 'store']);
        Route::put('/elemen-penilaian/{id}', [ElemenPenilaianController::class, 'update']);
        Route::delete('/elemen-penilaian/{id}', [ElemenPenilaianController::class, 'destroy']);

        Route::post('/pendaftaran/{id}/verifikasi', [PendaftaranController::class, 'verifikasi']);
        Route::post('/pendaftaran/{id}/terima', [PendaftaranController::class, 'terima']);
        Route::post('/pendaftaran/{id}/tolak', [PendaftaranController::class, 'tolak']);
        Route::post('/pendaftaran/{id}/mengundurkan-diri', [PendaftaranController::class, 'mengundurkanDiri']);
        Route::post('/pendaftaran/{id}/batalkan-mundur', [PendaftaranController::class, 'batalkanMundur']);
        Route::patch('/pendaftaran/{id}/berkas', [PendaftaranController::class, 'berkas']);

        Route::get('/log-aktivitas', LogAktivitasController::class);

        Route::post('/agenda', [AgendaController::class, 'store']);
        Route::put('/agenda/{id}', [AgendaController::class, 'update']);
        Route::delete('/agenda/{id}', [AgendaController::class, 'destroy']);

        Route::post('/absensi/susulan', [AbsenSusulanController::class, 'store']);
        Route::delete('/absensi/susulan/{id}', [AbsenSusulanController::class, 'destroy']);
    });

    Route::middleware('izin:keuangan,lihat')->group(function () {
        Route::get('/jenis-tagihan', [JenisTagihanController::class, 'index']);
        Route::get('/keringanan', [KeringananController::class, 'index']);

        Route::get('/laporan/keuangan', [LaporanController::class, 'keuangan']);
        Route::get('/laporan/keuangan/export', [LaporanController::class, 'export'])->middleware('throttle:pdf');
        Route::get('/laporan/tunggakan', [LaporanController::class, 'tunggakan']);
    });

    Route::middleware('izin:keuangan,kelola')->group(function () {
        Route::post('/keringanan', [KeringananController::class, 'store']);
        Route::put('/keringanan/{id}', [KeringananController::class, 'update']);
        Route::delete('/keringanan/{id}', [KeringananController::class, 'destroy']);

        Route::post('/tagihan', [TagihanController::class, 'store']);
        Route::put('/tagihan/{id}', [TagihanController::class, 'update']);
    });

    Route::middleware('izin:konten_website,lihat')->group(function () {
        Route::get('/galeri-album', [GaleriController::class, 'index']);
        Route::get('/galeri-album/{id}', [GaleriController::class, 'show']);
    });

    Route::middleware('izin:konten_website,kelola')->group(function () {
        Route::post('/pengaturan/upload', [PengaturanController::class, 'upload'])->middleware('throttle:unggah-foto');

        Route::post('/galeri-album', [GaleriController::class, 'store'])->middleware('throttle:unggah-foto');
        Route::put('/galeri-album/{id}', [GaleriController::class, 'update'])->middleware('throttle:unggah-foto');
        Route::delete('/galeri-album/{id}', [GaleriController::class, 'destroy']);
        Route::post('/galeri-album/{id}/foto', [GaleriController::class, 'tambahFoto'])->middleware('throttle:unggah-foto');
        Route::put('/galeri-foto/{id}', [GaleriController::class, 'perbaruiFoto']);
        Route::delete('/galeri-foto/{id}', [GaleriController::class, 'hapusFoto']);
    });

    Route::middleware('izin:laporan_absensi,lihat')->group(function () {
        Route::get('/absensi/rekap', [AbsensiController::class, 'rekap']);
        Route::get('/absensi/rekap/export', [AbsensiController::class, 'export'])->middleware('throttle:pdf');
        Route::get('/absensi/harian', [AbsensiController::class, 'harian']);
    });

    Route::middleware('izin:laporan_absensi,kelola')->group(function () {
        Route::post('/absensi/koreksi', [AbsensiController::class, 'koreksiBaru']);
        Route::patch('/absensi/{id}/koreksi', [AbsensiController::class, 'koreksi']);
    });

    Route::get('/murid/tahun-lulus', [StatusMuridController::class, 'tahunLulus'])->middleware('izin:data_murid,lihat');

    Route::middleware('izin:data_murid,kelola')->group(function () {
        Route::post('/murid', [MuridController::class, 'store'])->middleware('throttle:unggah-foto');
        Route::put('/murid/{id}', [MuridController::class, 'update'])->middleware('throttle:unggah-foto');
        Route::delete('/murid/{id}', [MuridController::class, 'destroy']);
        Route::get('/murid/{id}/kartu-akun', [MuridController::class, 'kartuAkun'])->middleware('throttle:pdf');
        Route::patch('/murid/{id}/berkas', [MuridController::class, 'berkas']);

        Route::patch('/murid/{id}/status', [StatusMuridController::class, 'ubah']);
        Route::post('/murid/status-massal', [StatusMuridController::class, 'massal']);

        Route::get('/murid/import/template', [ImportMuridController::class, 'template']);
        Route::post('/murid/import/pratinjau', [ImportMuridController::class, 'pratinjau']);
        Route::post('/murid/import', [ImportMuridController::class, 'simpan']);
    });

    Route::middleware('role:super_admin,guru')->group(function () {
        Route::get('/tahun-ajaran', [TahunAjaranController::class, 'index']);
        Route::get('/kelas', [KelasController::class, 'index']);
        Route::get('/kelas/{id}', [KelasController::class, 'show']);
        Route::get('/kelas/{id}/absensi-murid', [AbsensiMuridController::class, 'index']);
        Route::put('/kelas/{id}/absensi-murid', [AbsensiMuridController::class, 'update']);
        Route::get('/kelas/{id}/absensi-murid/rekap', [AbsensiMuridController::class, 'rekap']);
        Route::get('/kelas/{id}/absensi-murid/rekap/export', [AbsensiMuridController::class, 'export'])->middleware('throttle:pdf');
        Route::get('/kelas/{id}/hari-sekolah', [HariSekolahKelasController::class, 'show']);
        Route::put('/kelas/{id}/hari-sekolah', [HariSekolahKelasController::class, 'ubahHari']);
        Route::post('/kelas/{id}/libur', [HariSekolahKelasController::class, 'tambahLibur']);
        Route::delete('/kelas/{id}/libur/{libur_id}', [HariSekolahKelasController::class, 'hapusLibur']);
        Route::get('/kelas/{id}/rapor/pdf', [RaporController::class, 'pdfKelas'])->middleware('throttle:pdf');
        Route::get('/elemen-penilaian', [ElemenPenilaianController::class, 'index']);

        // Izin per grup diperiksa di controller: grup pengaturan diatur modul yang berbeda-beda.
        Route::get('/pengaturan', [PengaturanController::class, 'index']);
        Route::put('/pengaturan', [PengaturanController::class, 'update']);

        Route::post('/kegiatan', [KegiatanKelasController::class, 'store'])->middleware('throttle:unggah-foto');
        Route::put('/kegiatan/{id}', [KegiatanKelasController::class, 'update']);
        Route::delete('/kegiatan/{id}', [KegiatanKelasController::class, 'destroy']);
        Route::post('/kegiatan/{id}/foto', [KegiatanKelasController::class, 'tambahFoto'])->middleware('throttle:unggah-foto');
        Route::put('/kegiatan-foto/{id}', [KegiatanKelasController::class, 'perbaruiFoto']);
        Route::delete('/kegiatan-foto/{id}', [KegiatanKelasController::class, 'hapusFoto']);

        Route::get('/rapor', [RaporController::class, 'index']);
        Route::get('/rapor/{id}', [RaporController::class, 'show']);
        Route::get('/rapor/{id}/pdf', [RaporController::class, 'pdf'])->middleware('throttle:pdf');
        Route::post('/rapor', [RaporController::class, 'store']);
        Route::put('/rapor/{id}', [RaporController::class, 'update']);
        Route::post('/rapor/{id}/detail/{detail_id}/foto', [RaporController::class, 'foto'])->middleware('throttle:unggah-foto');
        Route::post('/rapor/{id}/ajukan', [RaporController::class, 'ajukan']);

        // Petugas keuangan atau wali kelas murid itu; diperiksa TagihanPolicy.
        Route::post('/tagihan/{id}/pembayaran', [PembayaranController::class, 'bayar']);

        Route::post('/pengumuman', [PengumumanController::class, 'store'])->middleware('throttle:unggah-foto');
        Route::put('/pengumuman/{id}', [PengumumanController::class, 'update'])->middleware('throttle:unggah-foto');
        Route::delete('/pengumuman/{id}', [PengumumanController::class, 'destroy']);

        Route::get('/absensi/hari-ini', [AbsensiController::class, 'hariIni']);
        Route::get('/absensi', [AbsensiController::class, 'index']);
        Route::post('/absensi', [AbsensiController::class, 'store'])->middleware('throttle:absen');
        Route::post('/absensi/susulan/{id}/absen', [AbsenSusulanController::class, 'absen'])->middleware('throttle:absen');
        Route::get('/absensi/{id}/foto', [AbsensiController::class, 'foto']);
    });

    Route::get('/murid', [MuridController::class, 'index']);
    Route::get('/murid/{id}', [MuridController::class, 'show']);

    Route::get('/tagihan', [TagihanController::class, 'index']);
    Route::get('/tagihan/{id}', [TagihanController::class, 'show']);

    Route::get('/pembayaran', [PembayaranController::class, 'index']);
    Route::get('/pembayaran/{id}', [PembayaranController::class, 'show']);
    Route::get('/pembayaran/{id}/bukti', [PembayaranController::class, 'bukti']);
    Route::get('/pembayaran/{id}/kwitansi', [PembayaranController::class, 'kwitansi'])->middleware('throttle:pdf');

    Route::get('/dashboard', DashboardController::class);

    Route::get('/kegiatan', [KegiatanKelasController::class, 'index']);
    Route::get('/kegiatan/{id}', [KegiatanKelasController::class, 'show']);

    Route::get('/pengumuman', [PengumumanController::class, 'index']);
    Route::get('/pengumuman/{id}', [PengumumanController::class, 'show']);

    Route::get('/agenda', [AgendaController::class, 'index']);

    Route::get('/notifikasi', [NotifikasiController::class, 'index']);
    Route::get('/notifikasi/belum-dibaca', [NotifikasiController::class, 'belumDibaca']);
    Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua']);
    Route::post('/notifikasi/{id}/baca', [NotifikasiController::class, 'baca'])->whereUuid('id');

    Route::middleware('role:super_admin,wali_murid')->group(function () {
        Route::get('/pendaftaran', [PendaftaranController::class, 'index']);
        Route::get('/pendaftaran/{id}', [PendaftaranController::class, 'show']);
    });
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->middleware(['role:wali_murid', 'throttle:pendaftaran']);

    Route::middleware('role:wali_murid')->prefix('wali')->group(function () {
        Route::put('/profil', ProfilWaliController::class);
        Route::put('/perangkat', PerangkatController::class);
        Route::post('/tambah-anak', [AnakController::class, 'tambah'])->middleware('throttle:tambah-anak');
        Route::get('/anak', [AnakController::class, 'index']);
        Route::patch('/anak/{id}', [AnakController::class, 'lengkapi'])->middleware('throttle:lengkapi-anak');
    });
});

// Grup publik sengaja ditulis paling akhir: kalau `GET /public/pengumuman` dianalisis Scramble lebih dulu,
// tipe item array bertingkat di Resource lain (misalnya `foto` kegiatan, `wali` murid) terbaca sebagai string.
Route::prefix('public')->middleware('throttle:api')->group(function () {
    Route::get('/profil', [PublikController::class, 'profil']);
    Route::get('/pengumuman', [PublikController::class, 'pengumuman']);
    Route::get('/pengumuman/{slug}', [PublikController::class, 'detailPengumuman']);
    Route::get('/pengumuman/{slug}/lampiran', [PublikController::class, 'lampiranPengumuman'])->name('publik.pengumuman.lampiran');
    Route::get('/agenda', [PublikController::class, 'agenda']);
    Route::get('/galeri', [PublikController::class, 'galeri']);
    Route::get('/galeri/{slug}', [PublikController::class, 'detailGaleri']);
    Route::get('/guru', [PublikController::class, 'guru']);
    Route::get('/ppdb', [PublikController::class, 'ppdb']);
    Route::post('/pendaftaran', [PendaftaranController::class, 'storePublik'])->middleware('throttle:pendaftaran');
    Route::get('/pendaftaran/status', [PendaftaranController::class, 'statusPublik'])->middleware('throttle:status-pendaftaran');
});
