<?php

namespace App\Enums;

/**
 * Nilai `jenis` pada notifikasi (A7 "Bentuk notifikasi"). FE memakainya untuk ikon dan pengelompokan.
 */
enum JenisNotifikasi: string
{
    case TagihanBaru = 'tagihan_baru';
    case TagihanTertunda = 'tagihan_tertunda';
    case PengingatTagihan = 'pengingat_tagihan';
    case TagihanTerlambat = 'tagihan_terlambat';
    case PembayaranMasuk = 'pembayaran_masuk';
    case PembayaranDiterima = 'pembayaran_diterima';
    case PembayaranDitolak = 'pembayaran_ditolak';
    case PembayaranDibatalkan = 'pembayaran_dibatalkan';
    case RaporDiajukan = 'rapor_diajukan';
    case RaporRevisi = 'rapor_revisi';
    /** Hanya ada di notifikasi lama; sejak wali murid tidak membuka rapor di aplikasi, jenis ini tidak dibuat lagi. */
    case RaporTerbit = 'rapor_terbit';
    case PengumumanBaru = 'pengumuman_baru';
    case PendaftaranBaru = 'pendaftaran_baru';
    case PendaftaranDiproses = 'pendaftaran_diproses';
    case AnakTertaut = 'anak_tertaut';
    case UsernameDiubah = 'username_diubah';
    case AbsensiTercatat = 'absensi_tercatat';
    case AbsensiDikoreksi = 'absensi_dikoreksi';
    case AbsensiSusulanDiberikan = 'absensi_susulan_diberikan';

    public function label(): string
    {
        return match ($this) {
            self::TagihanBaru => 'Tagihan baru',
            self::TagihanTertunda => 'Tagihan belum dibuat',
            self::PengingatTagihan => 'Pengingat tagihan',
            self::TagihanTerlambat => 'Tagihan terlambat',
            self::PembayaranMasuk => 'Pembayaran masuk',
            self::PembayaranDiterima => 'Pembayaran diterima',
            self::PembayaranDitolak => 'Pembayaran ditolak',
            self::PembayaranDibatalkan => 'Pembayaran dibatalkan',
            self::RaporDiajukan => 'Rapor diajukan',
            self::RaporRevisi => 'Rapor perlu revisi',
            self::RaporTerbit => 'Rapor terbit',
            self::PengumumanBaru => 'Pengumuman baru',
            self::PendaftaranBaru => 'Pendaftaran PPDB baru',
            self::PendaftaranDiproses => 'Pendaftaran PPDB diproses',
            self::AnakTertaut => 'Wali murid tertaut',
            self::UsernameDiubah => 'Username diubah',
            self::AbsensiTercatat => 'Absensi tercatat',
            self::AbsensiDikoreksi => 'Absensi dikoreksi',
            self::AbsensiSusulanDiberikan => 'Akses absen susulan',
        };
    }

    /**
     * Yang tidak dikirim ke HP: absen yang baru saja dikirim penerimanya sendiri, dan rapor yang diajukan satu per anak,
     * jadi satu kelas bisa membunyikan HP Kepala Sekolah puluhan kali. Keduanya tetap ada di daftar notifikasi.
     */
    public function lewatPush(): bool
    {
        return ! in_array($this, [self::AbsensiTercatat, self::RaporDiajukan], true);
    }
}
