<?php

namespace App\Services;

use App\Enums\LevelIzin;
use App\Enums\ModulIzin;
use App\Enums\NadaInfo;
use App\Enums\Role;
use App\Exceptions\BusinessRuleException;
use App\Exceptions\IzinKurangException;
use App\Models\Absensi;
use App\Models\Pengaturan;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\AturanAbsensi;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Stevebauman\Purify\Facades\Purify;

/**
 * Pengaturan sekolah per kunci (A4 "Kunci pengaturan", B6.12). Semua kunci dibaca sekaligus dan disimpan di
 * cache; cache dibuang setiap kali baris pengaturan tersimpan (lihat `Pengaturan::booted()`). Aturan validasi
 * per kunci ada di `aturan()`, satu-satunya tempat daftar kunci yang boleh diubah.
 */
class PengaturanService
{
    public const KUNCI_CACHE = 'pengaturan.semua';

    /** Website memasang alamat ini di iframe, jadi hanya halaman Google Maps yang boleh. */
    private const POLA_SEMATAN_PETA = '#^https://(www\.google\.com|www\.google\.co\.id|maps\.google\.com)/maps[/?]#';

    public const FOLDER_GAMBAR = 'pengaturan';

    /** Gambar yang belum dipakai pengaturan dibiarkan selama ini, karena form CMS yang mengunggahnya mungkin masih terbuka. */
    private const UMUR_GAMBAR_TAK_TERPAKAI_JAM = 24;

    /** Kunci yang isinya HTML dari editor dan harus disanitasi sebelum disimpan. */
    private const KUNCI_HTML = ['profil.sejarah', 'profil.sambutan_kepsek', 'ppdb.info'];

    /** Kunci angka disimpan sebagai integer walau dikirim sebagai string dari form multipart. */
    private const KUNCI_ANGKA = [
        'keuangan.tanggal_jatuh_tempo', 'keuangan.hari_pengingat', 'ppdb.tahun_ajaran_id', 'ppdb.kuota',
        'absensi.radius_meter', 'absensi.batas_akurasi_meter', 'absensi.masa_simpan_foto_bulan',
    ];

    private const MAKSIMAL_TANGGAL_LIBUR = 366;

    private const MAKSIMAL_JAM_TANGGAL = 50;

    private const MAKSIMAL_ITEM_DAFTAR = 20;

    /**
     * Field item objek di pengaturan landing. Field opsional yang tidak dikirim saat `PUT /pengaturan` tetap
     * muncul di respons sebagai null, supaya bentuk respons selalu sama.
     */
    private const FIELD_ITEM = [
        'landing.hero' => ['judul', 'subjudul', 'gambar', 'cta_teks'],
        'landing.program' => ['judul', 'deskripsi', 'ikon'],
        'landing.fasilitas' => ['nama', 'deskripsi', 'gambar'],
        'landing.keunggulan' => ['judul', 'deskripsi', 'ikon'],
    ];

    public function nilai(string $kunci, mixed $bawaan = null): mixed
    {
        return $this->semua()[$kunci] ?? $bawaan;
    }

    /**
     * Pengaturan satu grup (atau semua grup kalau null) sebagai objek datar berkunci lengkap, dengan pasangan
     * `*_url` untuk setiap field gambar (A7 CMS & pengaturan).
     *
     * @param  list<string>|null  $grup
     * @return array<string, mixed>
     */
    public function untukRespons(?array $grup = null): array
    {
        $hasil = [];

        foreach ($this->semua() as $kunci => $nilai) {
            if ($grup !== null && ! in_array(strstr($kunci, '.', true), $grup, true)) {
                continue;
            }

            $hasil[$kunci] = $this->denganUrlGambar($kunci, $this->lengkapiFieldItem($kunci, $nilai));

            if ($kunci === 'profil.logo') {
                $hasil['profil.logo_url'] = $this->urlGambar($nilai);
            }
        }

        return $hasil;
    }

    /**
     * Grup `profil`, `landing`, `beranda` butuh izin lihat konten website dan grup `keuangan` izin lihat keuangan;
     * grup lain dan semua grup sekaligus (`$grup` null) khusus Kepala Sekolah.
     *
     * @throws IzinKurangException
     */
    public function pastikanBolehBaca(User $user, ?string $grup): void
    {
        $modul = $grup === null ? null : ModulIzin::untukBacaPengaturan($grup);
        $this->pastikanIzin($user, $modul, LevelIzin::Lihat);
    }

    /**
     * Grup dari kunci yang dikirim, misalnya `profil.visi` → `profil`.
     *
     * @param  array<string, mixed>  $items
     * @return list<string>
     */
    public function grupDari(array $items): array
    {
        return array_values(array_unique(array_map(fn (string $kunci): string => (string) strstr($kunci.'.', '.', true), array_keys($items))));
    }

    /**
     * Setiap kunci diperiksa menurut grupnya; satu kunci yang tidak diizinkan menolak seluruh permintaan.
     *
     * @param  array<string, mixed>  $items
     *
     * @throws IzinKurangException
     */
    public function pastikanBolehUbah(User $user, array $items): void
    {
        foreach ($this->grupDari($items) as $grup) {
            $this->pastikanIzin($user, ModulIzin::untukUbahPengaturan($grup), LevelIzin::Kelola);
        }
    }

    /**
     * Menyimpan sebagian kunci. Field `*_url` diabaikan, HTML disanitasi, dan gambar yang tidak dipakai lagi
     * dihapus dari disk.
     *
     * @param  array<string, mixed>  $items
     *
     * @throws ValidationException
     * @throws BusinessRuleException
     */
    public function simpan(array $items, User $pelaku): void
    {
        unset($items['profil.logo_url']);
        $items = $this->buangUrlGambar($items);
        $this->validasi($items);
        $items = $this->rapikan($items);

        $sesudah = [...$this->semua(), ...$items];
        $buka = $sesudah['ppdb.tanggal_buka'] ?? null;
        $tutup = $sesudah['ppdb.tanggal_tutup'] ?? null;
        if (is_string($buka) && is_string($tutup) && $tutup < $buka) {
            throw ValidationException::withMessages(['ppdb.tanggal_tutup' => 'Tanggal tutup PPDB tidak boleh sebelum tanggal buka.']);
        }
        $this->pastikanJamAbsensiUrut($sesudah);
        if (($sesudah['ppdb.dibuka'] ?? false) === true && ! $this->tahunAjaranPpdbAda($sesudah['ppdb.tahun_ajaran_id'] ?? null)) {
            throw new BusinessRuleException('PPDB tidak dapat dibuka sebelum tahun ajaran tujuan PPDB dipilih.');
        }

        $gambarLama = $this->semuaGambar($this->semua());
        $liburLama = $this->semua()['absensi.tanggal_libur'] ?? [];

        DB::transaction(function () use ($items): void {
            foreach ($items as $kunci => $nilai) {
                Pengaturan::query()->updateOrCreate(
                    ['kunci' => $kunci],
                    ['nilai' => $nilai, 'grup' => strstr($kunci, '.', true)],
                );
            }
        });

        foreach (array_diff($gambarLama, $this->semuaGambar($this->semua())) as $path) {
            Storage::disk(MediaService::DISK_PUBLIK)->delete($path);
        }

        if (array_key_exists('absensi.tanggal_libur', $items)) {
            $this->hapusTidakHadirPadaLiburBaru(array_values(array_diff($items['absensi.tanggal_libur'], is_array($liburLama) ? $liburLama : [])), $pelaku);
        }

        activity('pengaturan')->causedBy($pelaku)->event('diubah')
            ->withProperties(['kunci' => array_keys($items)])
            ->log('Mengubah pengaturan: '.implode(', ', array_keys($items)));
    }

    /**
     * Banner info sekolah untuk beranda wali murid, atau null kalau tidak aktif atau sudah lewat
     * `berlaku_sampai` (tanggal itu sendiri masih tampil).
     *
     * @return array{judul: string, isi: string, nada: NadaInfo, berlaku_sampai: string|null}|null
     */
    public function infoWali(): ?array
    {
        $info = $this->nilai('beranda.info_wali');

        if (! is_array($info) || ($info['aktif'] ?? false) !== true) {
            return null;
        }

        $berlakuSampai = $info['berlaku_sampai'] ?? null;
        if (is_string($berlakuSampai) && $berlakuSampai < today()->toDateString()) {
            return null;
        }

        return [
            'judul' => (string) ($info['judul'] ?? ''),
            'isi' => (string) ($info['isi'] ?? ''),
            /** @var NadaInfo */
            'nada' => NadaInfo::tryFrom((string) ($info['nada'] ?? '')) ?? NadaInfo::Info,
            'berlaku_sampai' => is_string($berlakuSampai) ? $berlakuSampai : null,
        ];
    }

    /**
     * Kop dokumen PDF (kwitansi, rapor) dari pengaturan profil sekolah. `logo` berupa path file lokal supaya
     * bisa dibaca dompdf tanpa akses jaringan; null kalau belum diunggah.
     *
     * @return array{nama: string, alamat: string, telepon: string, email: string, logo: string|null}
     */
    public function kopSekolah(): array
    {
        $logo = $this->nilai('profil.logo');
        $diskPublik = Storage::disk(MediaService::DISK_PUBLIK);

        return [
            'nama' => (string) $this->nilai('profil.nama_sekolah', ''),
            'alamat' => (string) $this->nilai('profil.alamat', ''),
            'telepon' => (string) $this->nilai('profil.telepon', ''),
            'email' => (string) $this->nilai('profil.email', ''),
            'logo' => is_string($logo) && $diskPublik->exists($logo) ? $diskPublik->path($logo) : null,
        ];
    }

    /**
     * Aturan validasi per kunci. Gambar berupa path hasil `POST /pengaturan/upload`.
     *
     * @return array<string, mixed>
     */
    public function aturan(): array
    {
        $gambar = ['nullable', 'string', $this->gambarAda(...)];
        $ikon = ['required', 'string', 'max:50', 'regex:/^[a-z0-9-]+$/'];
        $daftar = ['array', 'list', 'max:'.self::MAKSIMAL_ITEM_DAFTAR];

        return [
            'profil.nama_sekolah' => ['required', 'string', 'max:255'],
            'profil.npsn' => ['nullable', 'string', 'regex:/^[0-9]{8}$/'],
            'profil.alamat' => ['nullable', 'string', 'max:500'],
            'profil.telepon' => ['nullable', 'string', 'max:30'],
            'profil.email' => ['bail', 'nullable', 'string', 'max:254', 'email'],
            'profil.maps_embed_url' => ['nullable', 'url:https', 'max:2000', 'regex:'.self::POLA_SEMATAN_PETA],
            'profil.logo' => $gambar,
            'profil.visi' => ['nullable', 'string', 'max:1000'],
            'profil.misi' => $daftar,
            'profil.misi.*' => ['required', 'string', 'max:500'],
            'profil.sejarah' => ['nullable', 'string', 'max:50000'],
            'profil.sambutan_kepsek' => ['nullable', 'string', 'max:50000'],
            'landing.hero' => ['array:judul,subjudul,gambar,cta_teks'],
            'landing.hero.judul' => ['required', 'string', 'max:255'],
            'landing.hero.subjudul' => ['nullable', 'string', 'max:500'],
            'landing.hero.gambar' => $gambar,
            'landing.hero.cta_teks' => ['nullable', 'string', 'max:50'],
            'landing.program' => $daftar,
            'landing.program.*' => ['array:judul,deskripsi,ikon'],
            'landing.program.*.judul' => ['required', 'string', 'max:255'],
            'landing.program.*.deskripsi' => ['nullable', 'string', 'max:1000'],
            'landing.program.*.ikon' => $ikon,
            'landing.fasilitas' => $daftar,
            'landing.fasilitas.*' => ['array:nama,deskripsi,gambar'],
            'landing.fasilitas.*.nama' => ['required', 'string', 'max:255'],
            'landing.fasilitas.*.deskripsi' => ['nullable', 'string', 'max:1000'],
            'landing.fasilitas.*.gambar' => $gambar,
            'landing.keunggulan' => $daftar,
            'landing.keunggulan.*' => ['array:judul,deskripsi,ikon'],
            'landing.keunggulan.*.judul' => ['required', 'string', 'max:255'],
            'landing.keunggulan.*.deskripsi' => ['nullable', 'string', 'max:1000'],
            'landing.keunggulan.*.ikon' => $ikon,
            'keuangan.tanggal_jatuh_tempo' => ['integer', 'between:1,28'],
            'keuangan.hari_pengingat' => ['integer', 'between:1,14'],
            'ppdb.dibuka' => ['boolean:strict'],
            'ppdb.tanggal_buka' => ['nullable', 'date_format:Y-m-d'],
            'ppdb.tanggal_tutup' => ['nullable', 'date_format:Y-m-d'],
            'ppdb.tahun_ajaran_id' => ['nullable', 'integer', Rule::exists('tahun_ajaran', 'id')],
            'ppdb.kuota' => ['integer', 'between:0,1000'],
            'ppdb.info' => ['nullable', 'string', 'max:50000'],
            'beranda.info_wali' => ['array:aktif,judul,isi,nada,berlaku_sampai'],
            'beranda.info_wali.aktif' => ['required', 'boolean:strict'],
            'beranda.info_wali.judul' => ['nullable', 'required_if_accepted:beranda.info_wali.aktif', 'string', 'max:100'],
            'beranda.info_wali.isi' => ['nullable', 'required_if_accepted:beranda.info_wali.aktif', 'string', 'max:1000'],
            'beranda.info_wali.nada' => ['required', Rule::enum(NadaInfo::class)],
            'beranda.info_wali.berlaku_sampai' => ['nullable', 'date_format:Y-m-d'],
            'absensi.lokasi' => ['nullable', 'array:latitude,longitude', 'required_array_keys:latitude,longitude'],
            'absensi.lokasi.latitude' => ['numeric', 'between:-90,90'],
            'absensi.lokasi.longitude' => ['numeric', 'between:-180,180'],
            'absensi.radius_meter' => ['integer', 'between:10,5000'],
            'absensi.batas_akurasi_meter' => ['integer', 'between:5,1000'],
            'absensi.jam_masuk' => ['array:buka,batas_terlambat,tutup'],
            'absensi.jam_masuk.buka' => ['required', 'date_format:H:i'],
            'absensi.jam_masuk.batas_terlambat' => ['required', 'date_format:H:i'],
            'absensi.jam_masuk.tutup' => ['required', 'date_format:H:i'],
            'absensi.jam_pulang' => ['array:buka,tutup'],
            'absensi.jam_pulang.buka' => ['required', 'date_format:H:i'],
            'absensi.jam_pulang.tutup' => ['required', 'date_format:H:i'],
            'absensi.jam_khusus' => ['array', 'list', 'max:7'],
            'absensi.jam_khusus.*' => ['array:hari,jam_masuk,jam_pulang'],
            'absensi.jam_khusus.*.hari' => ['required', 'integer', 'between:1,7', 'distinct'],
            'absensi.jam_khusus.*.jam_masuk' => ['required', 'array:buka,batas_terlambat,tutup'],
            'absensi.jam_khusus.*.jam_masuk.buka' => ['required', 'date_format:H:i'],
            'absensi.jam_khusus.*.jam_masuk.batas_terlambat' => ['required', 'date_format:H:i'],
            'absensi.jam_khusus.*.jam_masuk.tutup' => ['required', 'date_format:H:i'],
            'absensi.jam_khusus.*.jam_pulang' => ['required', 'array:buka,tutup'],
            'absensi.jam_khusus.*.jam_pulang.buka' => ['required', 'date_format:H:i'],
            'absensi.jam_khusus.*.jam_pulang.tutup' => ['required', 'date_format:H:i'],
            'absensi.jam_tanggal' => ['array', 'list', 'max:'.self::MAKSIMAL_JAM_TANGGAL],
            'absensi.jam_tanggal.*' => ['array:mulai,selesai,keterangan,jam_masuk,jam_pulang'],
            'absensi.jam_tanggal.*.mulai' => ['required', 'date_format:Y-m-d'],
            'absensi.jam_tanggal.*.selesai' => ['required', 'date_format:Y-m-d'],
            'absensi.jam_tanggal.*.keterangan' => ['required', 'string', 'max:100'],
            'absensi.jam_tanggal.*.jam_masuk' => ['required', 'array:buka,batas_terlambat,tutup'],
            'absensi.jam_tanggal.*.jam_masuk.buka' => ['required', 'date_format:H:i'],
            'absensi.jam_tanggal.*.jam_masuk.batas_terlambat' => ['required', 'date_format:H:i'],
            'absensi.jam_tanggal.*.jam_masuk.tutup' => ['required', 'date_format:H:i'],
            'absensi.jam_tanggal.*.jam_pulang' => ['required', 'array:buka,tutup'],
            'absensi.jam_tanggal.*.jam_pulang.buka' => ['required', 'date_format:H:i'],
            'absensi.jam_tanggal.*.jam_pulang.tutup' => ['required', 'date_format:H:i'],
            'absensi.hari_kerja' => ['array', 'list', 'min:1', 'max:7'],
            'absensi.hari_kerja.*' => ['integer', 'between:1,7', 'distinct'],
            'absensi.tanggal_libur' => ['array', 'list', 'max:'.self::MAKSIMAL_TANGGAL_LIBUR],
            'absensi.tanggal_libur.*' => ['date_format:Y-m-d', 'distinct'],
            'absensi.masa_simpan_foto_bulan' => ['integer', 'between:1,60'],
            AturanAbsensi::KUNCI_TANGGAL_MULAI => ['required', 'date_format:Y-m-d'],
        ];
    }

    /**
     * @throws IzinKurangException
     */
    private function pastikanIzin(User $user, ?ModulIzin $modul, LevelIzin $level): void
    {
        if ($modul !== null) {
            $user->pastikanIzin($modul, $level);
        } elseif ($user->role !== Role::SuperAdmin) {
            throw IzinKurangException::khususKepalaSekolah();
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function semua(): array
    {
        return Cache::rememberForever(self::KUNCI_CACHE, fn (): array => Pengaturan::query()
            ->orderBy('kunci')
            ->pluck('nilai', 'kunci')
            ->all());
    }

    /**
     * @param  array<string, mixed>  $items
     *
     * @throws ValidationException
     */
    private function validasi(array $items): void
    {
        $aturan = $this->aturan();
        $dikenal = array_filter(array_keys($aturan), fn (string $kunci): bool => substr_count($kunci, '.') === 1);
        $asing = array_diff(array_keys($items), $dikenal);

        if ($asing !== []) {
            throw ValidationException::withMessages(['items' => 'Kunci pengaturan tidak dikenal: '.implode(', ', $asing).'.']);
        }

        // Validator memakai titik sebagai pemisah bertingkat, sedangkan kunci pengaturan juga bertitik,
        // jadi setiap kunci dipecah menjadi array bertingkat dan aturannya diambil sesuai kunci yang dikirim.
        $data = [];
        $aturanDipakai = [];
        foreach ($items as $kunci => $nilai) {
            data_set($data, $kunci, $nilai);
            // Laravel menjalankan aturan per isian walau daftarnya sudah melebihi `max`.
            $berlebih = is_array($nilai) && count($nilai) > self::MAKSIMAL_TANGGAL_LIBUR;
            foreach ($aturan as $pola => $satu) {
                if ($pola === $kunci || (! $berlebih && str_starts_with($pola, $kunci.'.'))) {
                    $aturanDipakai[$pola] = $satu;
                }
            }
        }

        Validator::make($data, $aturanDipakai, $this->pesanFormat($aturanDipakai), $this->namaAtribut(array_keys($aturanDipakai)))->validate();
    }

    /**
     * Pesan bawaan `date_format` menyebut format mesin ("H:i", "Y-m-d"), jadi kolom jam dan tanggal diberi pesan
     * dengan contoh isian. Alamat peta diberi pesan cara mendapatkannya.
     *
     * @param  array<string, mixed>  $aturan
     * @return array<string, string>
     */
    private function pesanFormat(array $aturan): array
    {
        $pesan = ['profil.maps_embed_url.regex' => 'Gunakan alamat sematan dari Google Maps: Bagikan, Sematkan peta, lalu salin alamat di dalam src="…".'];
        foreach ($aturan as $pola => $satu) {
            if (is_array($satu) && in_array('date_format:H:i', $satu, true)) {
                $pesan["{$pola}.date_format"] = 'Isi jam dengan format JJ:MM, misalnya 07:15.';
            } elseif (is_array($satu) && in_array('date_format:Y-m-d', $satu, true)) {
                $pesan["{$pola}.date_format"] = 'Isi tanggal dengan format TTTT-BB-HH, misalnya 2026-10-01.';
            }
        }

        return $pesan;
    }

    /**
     * Nama field di pesan validasi: bagian terakhir kunci tanpa garis bawah, misalnya "nama sekolah" untuk
     * `profil.nama_sekolah` dan "judul" untuk `landing.program.*.judul`.
     *
     * @param  list<string>  $pola
     * @return array<string, string>
     */
    private function namaAtribut(array $pola): array
    {
        return collect($pola)->mapWithKeys(fn (string $satu): array => [
            $satu => str_replace('_', ' ', Str::afterLast(Str::replaceEnd('.*', '', $satu), '.')),
        ])->all();
    }

    /**
     * @param  array<string, mixed>  $items
     * @return array<string, mixed>
     */
    private function rapikan(array $items): array
    {
        foreach ($items as $kunci => $nilai) {
            if (in_array($kunci, self::KUNCI_HTML, true) && is_string($nilai)) {
                $items[$kunci] = Purify::clean($nilai);
            } elseif (in_array($kunci, self::KUNCI_ANGKA, true) && is_numeric($nilai)) {
                $items[$kunci] = (int) $nilai;
            } elseif ($kunci === 'absensi.lokasi' && is_array($nilai)) {
                $items[$kunci] = ['latitude' => (float) $nilai['latitude'], 'longitude' => (float) $nilai['longitude']];
            } elseif ($kunci === 'absensi.hari_kerja' && is_array($nilai)) {
                $items[$kunci] = collect($nilai)->map(fn (mixed $hari): int => (int) $hari)->sort()->values()->all();
            } elseif ($kunci === 'absensi.tanggal_libur' && is_array($nilai)) {
                $items[$kunci] = collect($nilai)->sort()->values()->all();
            } elseif ($kunci === 'absensi.jam_tanggal' && is_array($nilai)) {
                $items[$kunci] = collect($nilai)
                    ->map(fn (array $rentang): array => [
                        'mulai' => $rentang['mulai'], 'selesai' => $rentang['selesai'], 'keterangan' => trim($rentang['keterangan']),
                        'jam_masuk' => $rentang['jam_masuk'], 'jam_pulang' => $rentang['jam_pulang'],
                    ])
                    ->sortBy('mulai')->values()->all();
            } elseif ($kunci === 'absensi.jam_khusus' && is_array($nilai)) {
                $items[$kunci] = collect($nilai)
                    ->map(fn (array $hari): array => ['hari' => (int) $hari['hari'], 'jam_masuk' => $hari['jam_masuk'], 'jam_pulang' => $hari['jam_pulang']])
                    ->sortBy('hari')->values()->all();
            }
        }

        return $items;
    }

    /**
     * Tanggal libur yang baru ditambahkan bisa sudah lewat dan sudah ditandai scheduler. Baris tidak hadir
     * otomatis yang belum dikoreksi pada tanggal itu dihapus; absen sungguhan dan baris yang sudah dikoreksi
     * tetap. Jumlahnya dicatat di log aktivitas.
     *
     * @param  list<string>  $tanggalBaru
     */
    private function hapusTidakHadirPadaLiburBaru(array $tanggalBaru, User $pelaku): void
    {
        if ($tanggalBaru === []) {
            return;
        }

        $dihapus = Absensi::query()->tidakHadirOtomatis()
            ->where(fn (Builder $absensi) => collect($tanggalBaru)->each(fn (string $tanggal) => $absensi->orWhereDate('tanggal', $tanggal)))
            ->delete();

        if ($dihapus > 0) {
            activity('absensi')->causedBy($pelaku)->event('tidak_hadir_dihapus')
                ->withProperties(['tanggal_libur' => $tanggalBaru, 'jumlah' => $dihapus])
                ->log("Menghapus {$dihapus} tanda tidak hadir otomatis pada tanggal libur yang baru ditambahkan");
        }
    }

    /**
     * Jam absensi dibandingkan sebagai teks `HH:MM`. Diperiksa terhadap gabungan nilai tersimpan dan nilai
     * baru, karena jam bawaan, jam khusus, jam per tanggal, dan hari kerja bisa dikirim terpisah. Jam khusus dan jam
     * per tanggal memakai urutan yang sama dengan jam bawaan.
     *
     * @param  array<string, mixed>  $pengaturan
     *
     * @throws ValidationException
     */
    private function pastikanJamAbsensiUrut(array $pengaturan): void
    {
        $pesan = [
            ...$this->pesanUrutanJam(
                'absensi',
                $pengaturan['absensi.jam_masuk'] ?? AturanAbsensi::BAWAAN['absensi.jam_masuk'],
                $pengaturan['absensi.jam_pulang'] ?? AturanAbsensi::BAWAAN['absensi.jam_pulang'],
            ),
            ...$this->pesanJamKhusus($pengaturan['absensi.jam_khusus'] ?? [], $pengaturan['absensi.hari_kerja'] ?? AturanAbsensi::BAWAAN['absensi.hari_kerja']),
            ...$this->pesanJamTanggal($pengaturan['absensi.jam_tanggal'] ?? []),
        ];

        if ($pesan !== []) {
            throw ValidationException::withMessages($pesan);
        }
    }

    /**
     * Jam khusus hanya boleh untuk hari kerja, termasuk saat hari kerjanya yang diubah.
     *
     * @param  list<array{hari: int, jam_masuk: array{buka: string, batas_terlambat: string, tutup: string}, jam_pulang: array{buka: string, tutup: string}}>  $jamKhusus
     * @param  list<int>  $hariKerja
     * @return array<string, string>
     */
    private function pesanJamKhusus(array $jamKhusus, array $hariKerja): array
    {
        $pesan = [];
        foreach ($jamKhusus as $urutan => $khusus) {
            $namaHari = now()->isoWeekday($khusus['hari'])->translatedFormat('l');
            if (! in_array($khusus['hari'], $hariKerja, true)) {
                $pesan["absensi.jam_khusus.{$urutan}.hari"] = "{$namaHari} bukan hari kerja. Jam khusus hanya untuk hari kerja; tambahkan {$namaHari} ke hari kerja atau gunakan jam bawaan.";
            }
            $pesan += $this->pesanUrutanJam("absensi.jam_khusus.{$urutan}", $khusus['jam_masuk'], $khusus['jam_pulang'], $namaHari);
        }

        return $pesan;
    }

    /**
     * Rentang jam per tanggal sudah urut tanggal mulai (`rapikan()`), jadi rentang yang bertumpuk pasti bersebelahan.
     *
     * @param  list<array{mulai: string, selesai: string, keterangan: string, jam_masuk: array{buka: string, batas_terlambat: string, tutup: string}, jam_pulang: array{buka: string, tutup: string}}>  $jamTanggal
     * @return array<string, string>
     */
    private function pesanJamTanggal(array $jamTanggal): array
    {
        $pesan = [];
        foreach ($jamTanggal as $urutan => $rentang) {
            if ($rentang['selesai'] < $rentang['mulai']) {
                $pesan["absensi.jam_tanggal.{$urutan}.selesai"] = 'Tanggal selesai tidak boleh sebelum tanggal mulai.';
            }
            $sebelumnya = $jamTanggal[$urutan - 1] ?? null;
            if ($sebelumnya !== null && $rentang['mulai'] <= $sebelumnya['selesai']) {
                $pesan["absensi.jam_tanggal.{$urutan}.mulai"] = "Rentang {$rentang['keterangan']} bertumpuk dengan {$sebelumnya['keterangan']}. Satu tanggal hanya boleh memiliki satu jam.";
            }
            $pesan += $this->pesanUrutanJam("absensi.jam_tanggal.{$urutan}", $rentang['jam_masuk'], $rentang['jam_pulang'], $rentang['keterangan']);
        }

        return $pesan;
    }

    /**
     * @param  array{buka: string, batas_terlambat: string, tutup: string}  $masuk
     * @param  array{buka: string, tutup: string}  $pulang
     * @param  string|null  $namaHari  hari jam khusus atau keterangan jam per tanggal, null untuk jam bawaan
     * @return array<string, string>
     */
    private function pesanUrutanJam(string $awalan, array $masuk, array $pulang, ?string $namaHari = null): array
    {
        $hari = $namaHari === null ? '' : " {$namaHari}";
        $pesan = [];

        if ($masuk['batas_terlambat'] < $masuk['buka'] || $masuk['tutup'] < $masuk['batas_terlambat'] || $masuk['tutup'] <= $masuk['buka']) {
            $pesan["{$awalan}.jam_masuk"] = "Jam masuk{$hari} harus berurutan: jam buka, batas terlambat, lalu jam tutup.";
        }
        if ($pulang['tutup'] <= $pulang['buka']) {
            $pesan["{$awalan}.jam_pulang"] = "Jam tutup absen pulang{$hari} harus setelah jam bukanya.";
        }

        return $pesan;
    }

    private function tahunAjaranPpdbAda(mixed $tahunAjaranId): bool
    {
        return is_numeric($tahunAjaranId) && TahunAjaran::query()->whereKey((int) $tahunAjaranId)->exists();
    }

    private function gambarAda(string $attribute, mixed $value, Closure $fail): void
    {
        // Satu nama file langsung di folder pengaturan, tanpa `..`, garis miring, atau backslash: Flysystem menormalkan
        // `pengaturan/../guru/x.jpg` menjadi `guru/x.jpg`, dan gambar lama yang diganti nanti dihapus dari disk.
        if (is_string($value) && (preg_match('#\A'.self::FOLDER_GAMBAR.'/[A-Za-z0-9_-]+\.jpg\z#', $value) !== 1 || ! Storage::disk(MediaService::DISK_PUBLIK)->exists($value))) {
            $fail('Gambar tidak ditemukan. Unggah gambar melalui POST /pengaturan/upload lalu kirim path-nya.');
        }
    }

    private function urlGambar(mixed $path): ?string
    {
        return is_string($path) ? app(MediaService::class)->urlPublik($path) : null;
    }

    private function lengkapiFieldItem(string $kunci, mixed $nilai): mixed
    {
        if (! isset(self::FIELD_ITEM[$kunci]) || ! is_array($nilai)) {
            return $nilai;
        }

        $kosong = array_fill_keys(self::FIELD_ITEM[$kunci], null);
        $lengkapi = fn (mixed $item): mixed => is_array($item) ? [...$kosong, ...$item] : $item;

        return $kunci === 'landing.hero' ? $lengkapi($nilai) : array_map($lengkapi, $nilai);
    }

    /**
     * `landing.hero.gambar` dan `landing.fasilitas[].gambar` mendapat pasangan `gambar_url`.
     */
    private function denganUrlGambar(string $kunci, mixed $nilai): mixed
    {
        return match ($kunci) {
            'landing.hero' => is_array($nilai) ? [...$nilai, 'gambar_url' => $this->urlGambar($nilai['gambar'] ?? null)] : $nilai,
            'landing.fasilitas' => is_array($nilai)
                ? array_map(fn (mixed $satu): mixed => is_array($satu) ? [...$satu, 'gambar_url' => $this->urlGambar($satu['gambar'] ?? null)] : $satu, $nilai)
                : $nilai,
            default => $nilai,
        };
    }

    /**
     * @param  array<string, mixed>  $items
     * @return array<string, mixed>
     */
    private function buangUrlGambar(array $items): array
    {
        if (is_array($items['landing.hero'] ?? null)) {
            unset($items['landing.hero']['gambar_url']);
        }
        if (is_array($items['landing.fasilitas'] ?? null)) {
            $items['landing.fasilitas'] = array_map(function (mixed $satu): mixed {
                if (is_array($satu)) {
                    unset($satu['gambar_url']);
                }

                return $satu;
            }, $items['landing.fasilitas']);
        }

        return $items;
    }

    /**
     * Menghapus file di folder gambar pengaturan (disk public) yang tidak dipakai kunci pengaturan mana pun dan
     * terakhir diubah lebih dari `UMUR_GAMBAR_TAK_TERPAKAI_JAM` jam lalu. `POST /pengaturan/upload` menyimpan file
     * sebelum tab CMS disimpan, jadi unggahan yang batal disimpan tertinggal di folder itu.
     *
     * @return int jumlah file yang dihapus (atau akan dihapus, saat simulasi)
     */
    public function bersihkanGambar(Carbon $sekarang, bool $simulasi = false): int
    {
        $disk = Storage::disk(MediaService::DISK_PUBLIK);
        $dipakai = $this->semuaGambar($this->semua());
        $batas = $sekarang->copy()->subHours(self::UMUR_GAMBAR_TAK_TERPAKAI_JAM)->getTimestamp();
        $tidakDipakai = array_values(array_filter(
            $disk->files(self::FOLDER_GAMBAR),
            fn (string $path): bool => ! in_array($path, $dipakai, true) && $disk->lastModified($path) < $batas,
        ));

        if ($simulasi) {
            return count($tidakDipakai);
        }

        $disk->delete($tidakDipakai);
        Log::info('Gambar pengaturan yang tidak digunakan dihapus.', ['jumlah' => count($tidakDipakai), 'path' => $tidakDipakai]);

        return count($tidakDipakai);
    }

    /**
     * @param  array<string, mixed>  $pengaturan
     * @return list<string>
     */
    private function semuaGambar(array $pengaturan): array
    {
        $hero = $pengaturan['landing.hero'] ?? null;
        $fasilitas = $pengaturan['landing.fasilitas'] ?? null;

        return array_values(array_filter([
            $pengaturan['profil.logo'] ?? null,
            is_array($hero) ? ($hero['gambar'] ?? null) : null,
            ...(is_array($fasilitas) ? array_map(fn (mixed $satu): mixed => is_array($satu) ? ($satu['gambar'] ?? null) : null, $fasilitas) : []),
        ], is_string(...)));
    }
}
