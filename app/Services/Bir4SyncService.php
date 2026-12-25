<?php

namespace App\Services;

use App\Models\AdminPemberkasan;
use App\Models\Akad;
use App\Models\AkadDetail;
use App\Models\BankKPR;
use App\Models\Customer;
use App\Models\KavlingPeta;
use App\Models\LokasiKavling;
use App\Models\MarketingOffline;
use App\Models\Notaris;
use App\Models\PersyaratanLegal;
use App\Models\ProgresListPenjualan;
use App\Models\SPPR;
use App\Models\Wawancara;
use App\Models\WawancaraSp3k;
use Carbon\Carbon;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Bir4SyncService
{
    protected array $stats = [
        'total_rows'       => 0,
        'belum_terjual'    => 0,
        'customer_synced'  => 0,
        'akad_synced'      => 0,
        'cash_synced'      => 0,
        'sp3k_synced'      => 0,
        'bank_synced'      => 0,
        'admin_synced'     => 0,
        'marketing_synced' => 0,
        'errors'           => 0,
    ];

    protected array $logs = [];

    protected function addLog(string $msg): void
    {
        $this->logs[] = "[" . date('H:i:s') . "] " . $msg;
        Log::info("Bir4Sync: " . $msg);
    }

    public function syncFromCsv(string $csvPath): array
    {
        Config::set('database.default', 'mysql_subsidi');
        DB::setDefaultConnection('mysql_subsidi');

        // Pastikan status "Unit Sudah Laku" tidak tampil di legenda
        ProgresListPenjualan::where('status_progres', 'LIKE', '%Unit Sudah Laku%')
            ->update(['stt_tampil' => 0]);

        $mktProgres = ProgresListPenjualan::where(function ($q) {
            $q->where('status_progres', 'LIKE', '%Pemberkasan%')
              ->orWhere('status_progres', 'LIKE', '%Marketing%');
        })->first();
        $idMarketingProgres = $mktProgres ? $mktProgres->id : 11;

        DB::beginTransaction();
        try {
            $this->addLog("=== MEMULAI SINKRONISASI BUKIT INTAN RESIDENCE TAHAP 4 ===");

            if (!file_exists($csvPath)) {
                throw new \Exception("File CSV tidak ditemukan di: " . $csvPath);
            }

            // 1. Tentukan Lokasi BIR Tahap 4 (ID: 2)
            $lokasi = LokasiKavling::where(function ($q) {
                $q->where('id', 2)
                  ->orWhere('nama_singkat', 'LIKE', '%BIR%4%')
                  ->orWhere('nama_kavling', 'LIKE', '%Tahap 4%');
            })->first();

            if (!$lokasi) {
                $lokasi = LokasiKavling::find(2);
            }

            if (!$lokasi) {
                throw new \Exception("Lokasi Bukit Intan Residence Tahap 4 tidak ditemukan di database!");
            }

            $this->addLog("Lokasi ditemukan: {$lokasi->nama_kavling} (ID: {$lokasi->id})");

            // Hapus kavling tanpa koordinat map (sisa tes/data sampah jika ada)
            KavlingPeta::where('id_lokasi', $lokasi->id)
                ->where(function ($q) {
                    $q->whereNull('map')->orWhere('map', '');
                })
                ->delete();

            // Cache data master
            $marketings = MarketingOffline::all();
            $banks = BankKPR::all();
            $admins = AdminPemberkasan::all();
            $defaultNotaris = Notaris::first();

            // Default Akad Event
            $defaultAkad = Akad::firstOrCreate(
                ['keterangan' => 'Akad Massal Bukit Intan Residence Tahap 4'],
                ['tgl_akad' => '2026-10-27']
            );

            // Buka dan baca CSV
            $handle = fopen($csvPath, 'r');
            if ($handle === false) {
                throw new \Exception("Gagal membuka berkas CSV.");
            }

            $rowNum = 0;
            $syncedKavlingIds = [];

            // Alias mapping untuk penyesuaian nomor blok 13 vs 12A
            $aliasMap = [
                'F02-13'  => 'F2-12A',
                'F2-13'   => 'F2-12A',
                'F03-13'  => 'F3-12A',
                'F3-13'   => 'F3-12A',
                'F12-13'  => 'F12-12A',
                'F14-13'  => 'F14-12A',
                'F15-12A' => 'F15-13',
            ];

            while (($data = fgetcsv($handle, 2000, ",")) !== false) {
                $rowNum++;
                // Skip header lines (baris 1, 2, 3)
                if ($rowNum <= 3) {
                    continue;
                }

                if (empty($data) || count($data) < 4) {
                    continue;
                }

                $this->stats['total_rows']++;

                $no            = trim($data[0] ?? '');
                $namaKonsumen  = trim($data[1] ?? '');
                $perumahan     = trim($data[2] ?? '');
                $blok          = strtoupper(trim($data[3] ?? ''));
                $marketingName = trim($data[4] ?? '');
                $tglBooking    = trim($data[5] ?? '');
                $tglAdmin      = trim($data[6] ?? '');
                $namaAdmin     = trim($data[7] ?? '');
                $tglBank       = trim($data[8] ?? '');
                $namaBank      = trim($data[9] ?? '');
                $tglSp3k       = trim($data[10] ?? '');
                $jadwalAkad    = trim($data[11] ?? '');
                $progresPersen = trim($data[12] ?? '');
                $keterangan    = strtoupper(trim($data[13] ?? ''));

                if (empty($blok) || $blok === 'BLOK') {
                    continue;
                }

                // Terapkan mapping alias
                if (isset($aliasMap[$blok])) {
                    $blok = $aliasMap[$blok];
                }

                // Cari atau buat Kavling
                $kavling = $this->resolveKavling($lokasi->id, $blok);
                $syncedKavlingIds[] = $kavling->id;

                // Cek apakah BELUM TERJUAL
                $isBelumTerjual = empty($namaKonsumen) || 
                                  str_contains($keterangan, 'BELUM TERJUAL') || 
                                  str_contains($namaKonsumen, 'RUMAH CONTOH');

                if ($isBelumTerjual) {
                    $this->stats['belum_terjual']++;

                    // Unlink customer lama jika ada
                    if ($kavling->id_customer) {
                        $oldCust = Customer::find($kavling->id_customer);
                        if ($oldCust) {
                            $oldCust->update(['id_kavling' => null, 'stt_arsip' => 1]);
                        }
                    }

                    $kavling->update([
                        'status'      => 0,
                        'id_customer' => null,
                    ]);
                    continue;
                }

                // Normalisasi nama konsumen jika tertulis 'SUDAH' atau 'CASH'
                $displayNamaKonsumen = $namaKonsumen;
                if (in_array(strtoupper($namaKonsumen), ['SUDAH', 'CASH', 'KANTOR'])) {
                    $displayNamaKonsumen = 'Konsumen ' . $blok;
                }

                // Resolusi Marketing
                $mkt = null;
                if (!empty($marketingName) && !in_array(strtoupper($marketingName), ['SUDAH', '-'])) {
                    $mkt = $marketings->first(function ($m) use ($marketingName) {
                        return stripos($m->nama_marketing, $marketingName) !== false;
                    });
                }
                if (!$mkt) {
                    $mkt = $marketings->first(function ($m) {
                        return stripos($m->nama_marketing, 'Kantor') !== false;
                    });
                }

                // Resolusi Bank
                $bank = null;
                if (!empty($namaBank) && !in_array(strtoupper($namaBank), ['CASH', 'SUDAH', 'KANTOR', '-'])) {
                    $searchBank = $namaBank;
                    if (strtoupper($namaBank) === 'BSN') {
                        $searchBank = 'BSB';
                    }
                    $bank = $banks->first(function ($b) use ($searchBank) {
                        return stripos($b->nama, $searchBank) !== false;
                    });
                    if (!$bank && strtoupper($namaBank) === 'BSN') {
                        $bank = $banks->first(function ($b) {
                            return stripos($b->nama, 'BSI') !== false;
                        });
                    }
                }

                // Resolusi Admin Pemberkasan
                $admin = null;
                if (!empty($namaAdmin) && !in_array(strtoupper($namaAdmin), ['CASH', 'SUDAH', 'KANTOR', '-'])) {
                    $admin = $admins->first(function ($a) use ($namaAdmin) {
                        return stripos($a->nama_lengkap, $namaAdmin) !== false;
                    });
                }

                // Tentukan Tanggal Verifikasi
                $tglVerif = $this->parseDate($tglBooking) ?: ($this->parseDate($tglAdmin) ?: Carbon::now('Asia/Jakarta')->toDateString());

                // Tentukan Status Progres & Alur Pipeline
                $idStatusProgres = $idMarketingProgres; // Default: Pemberkasan Marketing (ID 11)
                $jenisPembelian = 'KPR';

                if (str_contains($keterangan, 'CASH') || str_contains(strtoupper($namaKonsumen), 'CASH') || str_contains(strtoupper($namaBank), 'CASH')) {
                    $jenisPembelian = 'Cash';
                    $idStatusProgres = 3; // Akad / Cash Selesai
                    $this->stats['cash_synced']++;
                } elseif (str_contains($keterangan, 'AKAD DONE') || str_contains($keterangan, 'AKAD') || !empty($jadwalAkad)) {
                    $idStatusProgres = 3; // Akad
                } elseif (str_contains($keterangan, 'SP3K') || !empty($tglSp3k)) {
                    $idStatusProgres = 4; // SP3K
                } elseif (str_contains($keterangan, 'PROSES BANK') || str_contains($keterangan, 'ON PROSES BANK') || !empty($tglBank)) {
                    $idStatusProgres = 7; // Wawancara / Proses Bank
                } elseif (str_contains($keterangan, 'PROSES ADMIN') || str_contains($keterangan, 'ON PROSES ADMIN') || !empty($tglAdmin)) {
                    $idStatusProgres = 10; // SPPR / Proses Admin
                } elseif (str_contains($keterangan, 'PEMBERKASAN MARKETING')) {
                    $idStatusProgres = $idMarketingProgres;
                }

                // Khusus kasus duplikat F13-10:
                // Baris 243 ALVA HASANAH (Pemberkasan Marketing) & Baris 244 INTAN PERMATA SARI (Akad Done).
                // Jika baris saat ini adalah ALVA HASANAH pada F13-10, arsipkan Alva karena unit F13-10 sudah Akad Done oleh INTAN PERMATA SARI.
                if ($blok === 'F13-10' && stripos($namaKonsumen, 'ALVA') !== false) {
                    $alva = Customer::where('id_lokasi', $lokasi->id)
                        ->where('nama_lengkap', 'LIKE', '%ALVA HASANAH%')
                        ->first();
                    if ($alva) {
                        $alva->update(['id_kavling' => null, 'stt_arsip' => 1]);
                    }
                    $this->addLog("Catatan: ALVA HASANAH pada F13-10 diarsipkan karena unit telah Akad Done oleh INTAN PERMATA SARI.");
                    continue;
                }

                // Cari atau buat Customer untuk kavling ini
                $customer = null;
                if ($kavling->id_customer) {
                    $customer = Customer::find($kavling->id_customer);
                }
                if (!$customer) {
                    $customer = Customer::where('id_lokasi', $lokasi->id)
                        ->where('id_kavling', $kavling->id)
                        ->where('stt_arsip', 0)
                        ->first();
                }
                if (!$customer && !in_array(strtoupper($namaKonsumen), ['SUDAH', 'CASH', 'KANTOR'])) {
                    $customer = Customer::where('id_lokasi', $lokasi->id)
                        ->where('nama_lengkap', 'LIKE', '%' . $namaKonsumen . '%')
                        ->where('stt_arsip', 0)
                        ->first();
                }

                $custPayload = [
                    'nama_lengkap'          => $displayNamaKonsumen,
                    'id_lokasi'             => $lokasi->id,
                    'id_kavling'            => $kavling->id,
                    'id_marketing'          => $mkt ? $mkt->id : null,
                    'id_bank_kpr'           => $bank ? $bank->id : null,
                    'id_admin_pemberkasan'  => $admin ? $admin->id : null,
                    'id_status_progres'     => $idStatusProgres,
                    'jenis_pembelian'       => $jenisPembelian,
                    'sumber_prospek'        => 'Iklan Kantor',
                    'tanggal_verif'         => $tglVerif,
                    'stt_arsip'             => 0,
                ];

                if ($customer) {
                    if (!empty($customer->sumber_prospek)) {
                        unset($custPayload['sumber_prospek']);
                    }
                    $customer->update($custPayload);
                } else {
                    $custPayload['kode_customer'] = 'BIR4-' . sprintf('%04d', $this->stats['customer_synced'] + 1);
                    $custPayload['total_harga']   = (int) ($kavling->hrg_jual ?: 168000000);
                    $custPayload['nik']           = '1671' . rand(100000000000, 999999999999);
                    $custPayload['jenis_kelamin'] = 'Laki-Laki';
                    $custPayload['tempat_lahir']  = 'Palembang';
                    $custPayload['tgl_lahir']     = '1990-01-01';
                    $custPayload['alamat_ktp']    = 'Palembang';
                    $custPayload['alamat_domisili'] = 'Palembang';
                    $custPayload['status_pernikahan'] = 'Belum Menikah';
                    $custPayload['pekerjaan']     = 'Karyawan Swasta';
                    $custPayload['jenis_perumahan'] = 'Subsidi';
                    $custPayload['no_telp']       = '0812' . rand(10000000, 99999999);

                    $customer = Customer::create($custPayload);
                }

                // Update kavling
                $kavling->update([
                    'status'      => 2,
                    'id_customer' => $customer->id,
                ]);

                $this->stats['customer_synced']++;

                // Sinkronkan relasi alur pipeline transaksi sesuai status
                switch ($idStatusProgres) {
                    case 3: // AKAD / CASH
                        $this->stats['akad_synced']++;
                        $tglAkadParsed = $this->parseDate($jadwalAkad) ?: '2026-10-27';

                        $akadEvent = Akad::firstOrCreate(
                            ['tgl_akad' => $tglAkadParsed],
                            ['keterangan' => 'Akad Massal Bukit Intan Residence Tahap 4']
                        );

                        $persyaratan = PersyaratanLegal::firstOrCreate(
                            ['id_customer' => $customer->id]
                        );

                        AkadDetail::updateOrCreate(
                            [
                                'id_customer' => $customer->id,
                            ],
                            [
                                'id_akad'        => $akadEvent->id,
                                'id_persyaratan' => $persyaratan->id,
                                'status'         => 2, // Hadir / Selesai
                                'jenis_akad'     => $jenisPembelian === 'Cash' ? 'Cash Keras' : 'Akad KPR',
                                'keterangan'     => 'Akad Done Spreadsheet',
                            ]
                        );
                        break;

                    case 4: // SP3K
                        $this->stats['sp3k_synced']++;
                        $tglSp3kParsed = $this->parseDate($tglSp3k) ?: Carbon::now('Asia/Jakarta')->toDateString();

                        $wawancara = Wawancara::updateOrCreate(
                            ['id_customer' => $customer->id],
                            [
                                'id_bank_kpr'       => $bank ? $bank->id : 1,
                                'tgl_wawancara'     => $this->parseDate($tglBank) ?: $tglSp3kParsed,
                                'catatan_wawancara' => 'Lolos verifikasi bank',
                                'status'            => 2, // Selesai / ACC
                            ]
                        );

                        WawancaraSp3k::updateOrCreate(
                            ['id_wawancara' => $wawancara->id],
                            [
                                'id_bank_kpr'     => $bank ? $bank->id : 1,
                                'acc_plafon'      => (int) ($customer->total_harga ?: 168000000),
                                'tenor'           => 20,
                                'id_notaris'      => $defaultNotaris ? $defaultNotaris->id : 1,
                                'tgl_terbit_sp3k' => $tglSp3kParsed,
                                'tgl_expired'     => Carbon::parse($tglSp3kParsed)->addDays(90)->toDateString(),
                                'no_sp3k'         => 'SP3K/BIR4/' . sprintf('%03d', $customer->id) . '/' . date('Y'),
                                'catatan_acc'     => 'ACC Bank Spreadsheet',
                                'lampiran'        => '-',
                                'status'          => 1, // Aktif
                            ]
                        );
                        break;

                    case 7: // PROSES BANK (Wawancara)
                        $this->stats['bank_synced']++;
                        $tglBankParsed = $this->parseDate($tglBank) ?: Carbon::now('Asia/Jakarta')->toDateString();

                        Wawancara::updateOrCreate(
                            ['id_customer' => $customer->id],
                            [
                                'id_bank_kpr'       => $bank ? $bank->id : 1,
                                'tgl_wawancara'     => $tglBankParsed,
                                'catatan_wawancara' => 'Sedang Proses Bank / Wawancara',
                                'status'            => 1, // Proses
                            ]
                        );

                        // Hapus status lanjutan jika ada sisa data lama
                        WawancaraSp3k::whereHas('wawancara', fn($q) => $q->where('id_customer', $customer->id))->delete();
                        AkadDetail::where('id_customer', $customer->id)->delete();
                        break;

                    case 10: // PROSES ADMIN / SPPR
                        $this->stats['admin_synced']++;
                        $tglAdminParsed = $this->parseDate($tglAdmin) ?: Carbon::now('Asia/Jakarta')->toDateString();

                        SPPR::updateOrCreate(
                            ['id_customer' => $customer->id],
                            [
                                'nama'                     => $customer->nama_lengkap,
                                'nik'                      => $customer->nik ?: '1671000000000000',
                                'alamat'                   => $customer->alamat_ktp ?: 'Palembang',
                                'no_telp'                  => $customer->no_telp ?: '0812' . rand(10000000, 99999999),
                                'luas_bangunan'            => 36,
                                'luas_tanah'               => 72,
                                'blok'                     => $blok,
                                'no'                       => $blok,
                                'harga_jual'               => (int) ($customer->total_harga ?: 168000000),
                                'asumsi_plafon_kpr'        => (int) ($customer->total_harga ?: 168000000),
                                'biaya_surat_surat'        => 0,
                                'peningkatan_mutu'         => 0,
                                'biaya_kelebihan_tanah'    => 0,
                                'biaya_sudut'              => 0,
                                'biaya_lain_lain'          => 0,
                                'total_yang_harus_dibayar' => (int) ($customer->total_harga ?: 168000000),
                                'jumlah_booking_fee'       => 1000000,
                                'cicilan_per_bulan'        => 1000000,
                                'no_sppr'                  => 'SPPR/BIR4/' . sprintf('%04d', $customer->id) . '/' . date('Y'),
                                'keterangan'               => 'SPPR BIR 4 Spreadsheet',
                                'id_marketing'             => $customer->id_marketing,
                                'penandatangan'            => $namaAdmin ?: 'Admin',
                            ]
                        );

                        // Hapus status lanjutan
                        Wawancara::where('id_customer', $customer->id)->delete();
                        AkadDetail::where('id_customer', $customer->id)->delete();
                        break;

                    case 11:
                    case 9:
                    default: // PEMBERKASAN MARKETING
                        $this->stats['marketing_synced']++;
                        // Bersihkan sisa transaksi lanjutan lama agar murni di tahap pemberkasan
                        SPPR::where('id_customer', $customer->id)->delete();
                        Wawancara::where('id_customer', $customer->id)->delete();
                        AkadDetail::where('id_customer', $customer->id)->delete();
                        break;
                }
            }

            fclose($handle);

            // Pastikan unit yang ada di siteplan tapi tidak ada di CSV tetap berstatus Belum Terjual (status = 0)
            $unmappedUnits = KavlingPeta::where('id_lokasi', $lokasi->id)
                ->whereNotIn('id', $syncedKavlingIds)
                ->get();

            foreach ($unmappedUnits as $unmapped) {
                if ($unmapped->id_customer) {
                    $oldCust = Customer::find($unmapped->id_customer);
                    if ($oldCust) {
                        $oldCust->update(['id_kavling' => null, 'stt_arsip' => 1]);
                    }
                }
                $unmapped->update([
                    'status'      => 0,
                    'id_customer' => null,
                ]);
                $this->stats['belum_terjual']++;
            }

            DB::commit();
            $this->addLog("=== SINKRONISASI BUKIT INTAN RESIDENCE TAHAP 4 SELESAI ===");

            return [
                'status' => 'success',
                'stats'  => $this->stats,
                'logs'   => $this->logs,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            $this->stats['errors']++;
            $this->addLog("ERROR SINKRONISASI: " . $e->getMessage() . " (" . $e->getFile() . ":" . $e->getLine() . ")");

            return [
                'status'  => 'error',
                'message' => $e->getMessage(),
                'stats'   => $this->stats,
                'logs'    => $this->logs,
            ];
        }
    }

    protected function resolveKavling(int $idLokasi, string $blok): KavlingPeta
    {
        $clean = strtoupper(trim(preg_replace('/\s+/', ' ', $blok)));
        $candidates = [$clean, $blok];

        // Format alternatif: F01-01, F1-01, F1-1, F01-1, F1 NO 01, F1/01
        if (preg_match('/^([A-Z]+)\s*0*([0-9]+)\s*(?:NO|\/|-)?\s*0*([0-9]+[A-Z]?)$/i', $clean, $m)) {
            $prefix = strtoupper($m[1]);
            $bNum   = (int)$m[2];
            $uNum   = (int)$m[3];
            $suffix = preg_replace('/^[0-9]+/', '', $m[3]);

            $bShort = $prefix . $bNum;
            $bLong  = $prefix . sprintf('%02d', $bNum);
            $uShort = $uNum . $suffix;
            $uLong  = sprintf('%02d', $uNum) . $suffix;

            $candidates[] = "$bShort-$uLong";
            $candidates[] = "$bShort-$uShort";
            $candidates[] = "$bLong-$uLong";
            $candidates[] = "$bLong-$uShort";
            $candidates[] = "$bShort NO $uLong";
            $candidates[] = "$bShort NO $uShort";
            $candidates[] = "$bShort/$uLong";
            $candidates[] = "$bShort/$uShort";
        }

        $candidates = array_unique($candidates);

        // Cari kavling yang ada di siteplan map terlebih dahulu
        $kavling = KavlingPeta::where('id_lokasi', $idLokasi)
            ->whereNotNull('map')
            ->where('map', '!=', '')
            ->where(function ($q) use ($candidates) {
                foreach ($candidates as $c) {
                    $q->orWhere('kode_kavling', $c);
                }
            })
            ->first();

        if (!$kavling) {
            $kavling = KavlingPeta::where('id_lokasi', $idLokasi)
                ->where(function ($q) use ($candidates) {
                    foreach ($candidates as $c) {
                        $q->orWhere('kode_kavling', $c);
                    }
                })
                ->first();
        }

        if (!$kavling) {
            $parts = explode('-', $clean);
            $b = $parts[0] ?? $clean;
            $n = $parts[1] ?? '01';

            $kavling = KavlingPeta::create([
                'id_lokasi'     => $idLokasi,
                'kode_kavling'  => $clean,
                'blok'          => $b,
                'no'            => $n,
                'tipe_bangunan' => 36,
                'luas_bangunan' => 36,
                'luas_tanah'    => 72,
                'hrg_jual'      => 168000000,
                'status'        => 0,
            ]);
        }

        return $kavling;
    }

    protected function parseDate(?string $val): ?string
    {
        if (empty($val)) {
            return null;
        }

        $v = trim($val);
        if (in_array(strtoupper($v), ['CASH', 'SUDAH', 'KANTOR', '-', 'BELUM', 'NULL'])) {
            return null;
        }

        $v = str_replace('.', '/', $v);

        try {
            if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $v, $m)) {
                return Carbon::createFromDate((int)$m[3], (int)$m[2], (int)$m[1])->toDateString();
            }
            return Carbon::parse($v)->toDateString();
        } catch (\Exception $e) {
            return null;
        }
    }
}
