<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AmmaiaHillsAkadService
{
    /**
     * Aktifkan siteplan 59 unit The Ammaia Hills (jika belum ada di kavling_peta)
     * dan inputkan seluruh data konsumen Akad khusus pada koneksi mysql_komersil.
     * Tidak menyentuh Avana Hills maupun database Subsidi.
     */
    public static function syncAkadData(string $conn = 'mysql_komersil'): array
    {
        if ($conn !== 'mysql_komersil') {
            throw new \InvalidArgumentException('AmmaiaHillsAkadService hanya boleh berjalan pada koneksi mysql_komersil.');
        }

        $db = DB::connection($conn);

        $lokasi = $db->table('lokasi_kavling')
            ->where('nama_kavling', 'LIKE', '%Ammaia%')
            ->first();

        if (! $lokasi) {
            return ['status' => 'error', 'message' => 'Lokasi The Ammaia Hills tidak ditemukan di mysql_komersil.'];
        }

        // 1. Pastikan master_svg & 59 kavling The Ammaia Hills tersedia (tanpa mereset Avana Hills)
        $ammaiaSvgPath = public_path('svg/the_ammaia_hills.svg');
        if (! file_exists($ammaiaSvgPath)) {
            $ammaiaSvgPath = base_path('public/svg/the_ammaia_hills.svg');
        }
        if (file_exists($ammaiaSvgPath)) {
            $svgRaw = file_get_contents($ammaiaSvgPath);
            $svgClean = trim(preg_replace(['/<\?xml[^>]*\?>/i', '/<!DOCTYPE[^>]*>/i'], '', $svgRaw));
            $svgHeader = preg_replace(
                '/(<svg[^>]*?)\s+width="[^"]*"\s+height="[^"]*"/i',
                '$1 width="[[lebar]]" height="[[tinggi]]"',
                $svgClean,
                1
            );
            $closingPos = strrpos($svgHeader, '</svg>');
            $svgHeaderOnly = ($closingPos !== false) ? substr($svgHeader, 0, $closingPos) : $svgHeader;

            $db->table('master_svg')->updateOrInsert(
                ['id_lokasi' => $lokasi->id],
                [
                    'header_xml'       => '<?xml version="1.0" encoding="UTF-8"?>',
                    'header_svg'       => $svgHeaderOnly,
                    'polygon_svg'      => '<polygon points="[[1]]" class="kavling-poly" data-kode="[[4]]" style="fill:[[2]];cursor:pointer;"><title>[[4]]</title></polygon>',
                    'path_svg'         => '<path d="[[1]]" class="kavling-poly" data-kode="[[4]]" style="fill:[[2]];cursor:pointer;"><title>[[4]]</title></path>',
                    'footer_svg'       => '</svg>',
                    'body_svg'         => '',
                    'lebar'            => 1180,
                    'tinggi'           => 2000,
                    'ukuran_dashboard' => 100,
                ]
            );
        }

        $lotsSeed = (new KomersilDatabaseService())->getAmmaiaLotsData();
        $lotsInserted = 0;
        $lotsMapUpdated = 0;
        foreach ($lotsSeed as $lot) {
            $lot['id_lokasi'] = $lokasi->id;
            $exists = $db->table('kavling_peta')
                ->where('id_lokasi', $lokasi->id)
                ->where('kode_kavling', $lot['kode_kavling'])
                ->exists();
            if (! $exists) {
                $db->table('kavling_peta')->insert($lot);
                $lotsInserted++;
            } else {
                // Perbarui hanya koordinat polygon/jenis_map tanpa menyentuh status atau id_customer
                $db->table('kavling_peta')
                    ->where('id_lokasi', $lokasi->id)
                    ->where('kode_kavling', $lot['kode_kavling'])
                    ->update([
                        'jenis_map' => $lot['jenis_map'] ?? 'polygon',
                        'map'       => $lot['map'],
                    ]);
                $lotsMapUpdated++;
            }
        }

        // 2. Pastikan Marketing WAHYU & Bank CIMB tersedia di mysql_komersil
        if (! $db->table('marketing_offline')->whereRaw('UPPER(nama_marketing) = ?', ['WAHYU'])->exists()) {
            $db->table('marketing_offline')->insert([
                'kode_marketing' => 'MKT-WAHYU',
                'nama_marketing' => 'WAHYU',
                'jenis_kelamin'  => 1,
                'alamat'         => '-',
                'email'          => null,
                'no_telp'        => '-',
                'pekerjaan'      => 'Marketing',
                'sosmed'         => null,
                'nama_bank'      => '-',
                'no_rekening'    => '-',
                'atas_nama'      => 'WAHYU',
                'status'         => 1,
                'foto'           => '',
            ]);
        }

        if (! $db->table('bank_kpr')->whereRaw('UPPER(nama) = ?', ['CIMB'])->exists()) {
            $db->table('bank_kpr')->insert(['nama' => 'CIMB']);
        }

        // 24 record unik dari daftar konsumen sudah Akad The Ammaia Hills (baris 25 duplikat baris 23 Zora 17)
        $records = [
            ['kode_kavling' => 'Zora 24',  'tgl_akad' => '2024-12-28', 'nama_lengkap' => 'Irmi Suryanti',               'marketing' => 'ILHAM', 'jenis_pembelian' => 'KPR',           'bank' => 'BRI',         'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BRI (Selesai)'],
            ['kode_kavling' => 'Luna 1',   'tgl_akad' => '2025-02-03', 'nama_lengkap' => 'Fitra',                       'marketing' => 'WAHYU', 'jenis_pembelian' => 'Cash Bertahap', 'bank' => 'CASH',        'jenis_akad' => 'Cash Bertahap', 'keterangan' => 'Cash Bertahap (Selesai)'],
            ['kode_kavling' => 'Luna 6',   'tgl_akad' => '2025-03-04', 'nama_lengkap' => 'Nia Fivianti',                'marketing' => 'WAHYU', 'jenis_pembelian' => 'KPR',           'bank' => 'BTN SYARIAH', 'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BTN Syariah (Selesai)'],
            ['kode_kavling' => 'Zora 14',  'tgl_akad' => '2025-03-29', 'nama_lengkap' => 'Fernanda',                    'marketing' => 'ADIT',  'jenis_pembelian' => 'KPR',           'bank' => 'BNI',         'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BNI Palembang (Selesai)'],
            ['kode_kavling' => 'Luna 9',   'tgl_akad' => '2025-05-30', 'nama_lengkap' => 'Adel',                        'marketing' => 'WAHYU', 'jenis_pembelian' => 'Cash',          'bank' => 'CASH',        'jenis_akad' => 'Cash Keras',    'keterangan' => 'Cash Keras (Selesai)'],
            ['kode_kavling' => 'Luna 7',   'tgl_akad' => '2025-05-30', 'nama_lengkap' => 'Ari Nala',                    'marketing' => 'WAHYU', 'jenis_pembelian' => 'Cash Bertahap', 'bank' => 'CASH',        'jenis_akad' => 'Cash Bertahap', 'keterangan' => 'Cash Bertahap (Selesai)'],
            ['kode_kavling' => 'Ivy 18',   'tgl_akad' => '2025-06-21', 'nama_lengkap' => 'Sandri Wardi',                'marketing' => 'ADIT',  'jenis_pembelian' => 'KPR',           'bank' => 'BTN SYARIAH', 'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BTN Syariah (Selesai)'],
            ['kode_kavling' => 'Zora 4',   'tgl_akad' => '2025-10-20', 'nama_lengkap' => 'Haikal Permana',              'marketing' => 'ILHAM', 'jenis_pembelian' => 'Cash',          'bank' => 'CASH',        'jenis_akad' => 'Cash Keras',    'keterangan' => 'Cash Keras (Selesai)'],
            ['kode_kavling' => 'Zora 25',  'tgl_akad' => '2025-09-10', 'nama_lengkap' => 'Lestina',                     'marketing' => 'WAHYU', 'jenis_pembelian' => 'KPR',           'bank' => 'BRI',         'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BRI (Selesai)'],
            ['kode_kavling' => 'Zora 5',   'tgl_akad' => '2025-12-29', 'nama_lengkap' => 'Joni Hendra',                 'marketing' => 'ADIT',  'jenis_pembelian' => 'KPR',           'bank' => 'BNI',         'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BNI (Selesai)'],
            ['kode_kavling' => 'Ivy 16',   'tgl_akad' => '2025-12-30', 'nama_lengkap' => 'Pandi /oktaviana',            'marketing' => 'NICO',  'jenis_pembelian' => 'KPR',           'bank' => 'BSN',         'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BSN (Selesai)'],
            ['kode_kavling' => 'Ivy 17',   'tgl_akad' => '2026-02-28', 'nama_lengkap' => 'Muhammad Iqbal',              'marketing' => 'JODY',  'jenis_pembelian' => 'Cash',          'bank' => 'CASH',        'jenis_akad' => 'Cash Keras',    'keterangan' => 'Cash Keras (Selesai)'],
            ['kode_kavling' => 'Luna 8',   'tgl_akad' => '2025-12-10', 'nama_lengkap' => 'Peggi Pindia',                'marketing' => 'NICO',  'jenis_pembelian' => 'KPR',           'bank' => 'BSN',         'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BSN (Selesai)'],
            ['kode_kavling' => 'Ivy 19',   'tgl_akad' => '2025-10-19', 'nama_lengkap' => 'Meylani',                     'marketing' => 'ILHAM', 'jenis_pembelian' => 'KPR',           'bank' => 'BNI',         'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BNI (Selesai)'],
            ['kode_kavling' => 'Luna 5',   'tgl_akad' => '2026-02-03', 'nama_lengkap' => 'Rahmat',                      'marketing' => 'ADIT',  'jenis_pembelian' => 'KPR',           'bank' => 'BNI',         'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BNI (Selesai)'],
            ['kode_kavling' => 'Zora 18',  'tgl_akad' => '2026-04-09', 'nama_lengkap' => 'Digo / Mewa rosita',          'marketing' => 'WAHYU', 'jenis_pembelian' => 'KPR',           'bank' => 'BNI',         'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BNI (Selesai)'],
            ['kode_kavling' => 'Luna 10',  'tgl_akad' => '2026-03-31', 'nama_lengkap' => 'Erza',                        'marketing' => 'NICO',  'jenis_pembelian' => 'KPR',           'bank' => 'BNI',         'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BNI (Selesai)'],
            ['kode_kavling' => 'Zora 19',  'tgl_akad' => '2025-11-29', 'nama_lengkap' => 'Rian Ardehie',                'marketing' => 'ILHAM', 'jenis_pembelian' => 'KPR',           'bank' => 'CIMB',        'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR CIMB (Selesai)'],
            ['kode_kavling' => 'Ivy 15',   'tgl_akad' => '2026-06-03', 'nama_lengkap' => 'Budi',                        'marketing' => 'ADIT',  'jenis_pembelian' => 'KPR',           'bank' => 'CASH',        'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR / Cash Bertahap (Selesai)'],
            ['kode_kavling' => 'Zora 12A', 'tgl_akad' => '2026-04-30', 'nama_lengkap' => 'Ati Amira',                   'marketing' => 'JODY',  'jenis_pembelian' => 'KPR',           'bank' => 'CIMB',        'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR CIMB (Selesai)'],
            ['kode_kavling' => 'Ivy 12',   'tgl_akad' => '2026-06-26', 'nama_lengkap' => 'Carolina / Vina',             'marketing' => 'ADIT',  'jenis_pembelian' => 'KPR',           'bank' => 'CIMB',        'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR CIMB (Selesai)'],
            ['kode_kavling' => 'Ivy 14',   'tgl_akad' => '2026-07-25', 'nama_lengkap' => 'Noor Anisah / Eko Febrianto', 'marketing' => 'ILHAM', 'jenis_pembelian' => 'KPR',           'bank' => 'BRI',         'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BRI (Selesai)'],
            ['kode_kavling' => 'Zora 17',  'tgl_akad' => '2026-08-17', 'nama_lengkap' => 'M. Nur Bagus',                'marketing' => 'ILHAM', 'jenis_pembelian' => 'KPR',           'bank' => 'MANDIRI',     'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR Mandiri (Selesai)'],
            ['kode_kavling' => 'Ivy 12A',  'tgl_akad' => '2026-07-31', 'nama_lengkap' => 'Sang Gumilang',               'marketing' => 'NICO',  'jenis_pembelian' => 'KPR',           'bank' => 'CIMB',        'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR CIMB (Selesai)'],
            ['kode_kavling' => 'Zora 8',   'tgl_akad' => '2026-12-28', 'nama_lengkap' => 'Siti Zahara',                 'marketing' => '',      'jenis_pembelian' => 'KPR',           'bank' => 'BSI',         'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BSI (Selesai)'],
            ['kode_kavling' => 'Ivy 7',    'tgl_akad' => '2026-09-25', 'nama_lengkap' => 'Andhika Eka',                 'marketing' => '',      'jenis_pembelian' => 'KPR',           'bank' => 'BNI',         'jenis_akad' => 'Akad KPR',      'keterangan' => 'KPR BNI (Selesai)'],
        ];

        $bookingRecords = [
            ['kode_kavling' => 'Ivy 8',   'tgl_booking' => '2026-12-08', 'nama_lengkap' => 'Rahmat Setiawan', 'marketing' => 'JODY', 'sumber_prospek' => 'Iklan Kantor'],
            ['kode_kavling' => 'Zora 12', 'tgl_booking' => '2026-12-23', 'nama_lengkap' => 'Ferdian Ciputra', 'marketing' => 'ADIT', 'sumber_prospek' => 'Iklan Kantor'],
        ];

        $customerCols = array_flip(Schema::connection($conn)->getColumnListing('customer'));
        $legalCols    = array_flip(Schema::connection($conn)->getColumnListing('persyaratan_legal'));
        $holdCols     = array_flip(Schema::connection($conn)->getColumnListing('pengajuan_hold'));
        $hasCreatedAt = isset($customerCols['created_at']);
        $hasUpdatedAt = isset($customerCols['updated_at']);

        $mktNullable = true;
        try {
            $mktColInfo = $db->selectOne("SHOW COLUMNS FROM customer LIKE 'id_marketing'");
            if ($mktColInfo && strtoupper((string) ($mktColInfo->Null ?? 'YES')) === 'NO') {
                $mktNullable = false;
            }
        } catch (\Throwable $e) {}

        $marketings = $db->table('marketing_offline')->get();
        $banks      = $db->table('bank_kpr')->get();

        $results = [];
        $bookingResults = [];

        $db->transaction(function () use (
            $db,
            $lokasi,
            $records,
            $bookingRecords,
            $customerCols,
            $legalCols,
            $holdCols,
            $hasCreatedAt,
            $hasUpdatedAt,
            $mktNullable,
            $marketings,
            $banks,
            &$results,
            &$bookingResults
        ) {
            $nowStr = now('Asia/Jakarta')->toDateTimeString();

            $resolveMarketing = function (string $name) use ($marketings) {
                $clean = strtoupper(trim($name));
                if ($clean === '') {
                    return null;
                }
                if ($clean === 'JODI') {
                    $clean = 'JODY';
                }
                return $marketings->first(fn($m) => strtoupper(trim($m->nama_marketing)) === $clean)
                    ?? $marketings->first(fn($m) => stripos($m->nama_marketing, $clean) !== false);
            };

            foreach ($records as $idx => $rec) {
                $kavling = $db->table('kavling_peta')
                    ->where('id_lokasi', $lokasi->id)
                    ->where('kode_kavling', $rec['kode_kavling'])
                    ->first();

                if (! $kavling) {
                    $results[] = [
                        'kode_kavling' => $rec['kode_kavling'],
                        'status'       => 'skipped_missing_kavling',
                    ];
                    continue;
                }

                $mkt = $resolveMarketing((string) ($rec['marketing'] ?? ''));

                $bank = null;
                if (! empty($rec['bank'])) {
                    $bank = $banks->first(fn($b) => strcasecmp(trim($b->nama), $rec['bank']) === 0)
                        ?? $banks->first(fn($b) => stripos($b->nama, $rec['bank']) !== false);
                }

                $existingCust = null;
                if (! empty($kavling->id_customer)) {
                    $existingCust = $db->table('customer')->where('id', $kavling->id_customer)->first();
                }
                if (! $existingCust) {
                    $existingCust = $db->table('customer')
                        ->where('id_lokasi', $lokasi->id)
                        ->where('id_kavling', $kavling->id)
                        ->where('stt_arsip', 0)
                        ->first();
                }

                $hrgJual = (int) ($kavling->hrg_jual ?: 1550000000);

                $basePayload = [
                    'nama_lengkap'      => $rec['nama_lengkap'],
                    'id_lokasi'         => $lokasi->id,
                    'id_kavling'        => $kavling->id,
                    'id_marketing'      => $mkt ? $mkt->id : ($mktNullable ? null : 0),
                    'id_bank_kpr'       => $bank ? $bank->id : null,
                    'id_status_progres' => 3, // Akad
                    'jenis_pembelian'   => $rec['jenis_pembelian'],
                    'jenis_perumahan'   => 'Komersil',
                    'sumber_prospek'    => 'Iklan Kantor',
                    'tanggal_verif'     => $rec['tgl_akad'],
                    'hrg_jual'          => $hrgJual,
                    'total_harga'       => $hrgJual,
                    'stt_arsip'         => 0,
                ];

                if ($hasUpdatedAt) {
                    $basePayload['updated_at'] = $nowStr;
                }

                $filteredPayload = array_intersect_key($basePayload, $customerCols);

                if ($existingCust) {
                    $db->table('customer')->where('id', $existingCust->id)->update($filteredPayload);
                    $customerId = (int) $existingCust->id;
                } else {
                    $insertExtras = [
                        'kode_customer'     => 'AMH-' . sprintf('%04d', $idx + 1),
                        'nik'               => '167100000000' . sprintf('%04d', $idx + 201),
                        'jenis_kelamin'     => 'Laki-Laki',
                        'tempat_lahir'      => 'Palembang',
                        'tgl_lahir'         => '1990-01-01',
                        'alamat_ktp'        => 'Palembang',
                        'alamat_domisili'   => 'Palembang',
                        'status_pernikahan' => 'Menikah',
                        'pekerjaan'         => 'Karyawan Swasta',
                        'no_telp'           => '08120000' . sprintf('%04d', $idx + 201),
                    ];
                    if ($hasCreatedAt) {
                        $insertExtras['created_at'] = $nowStr;
                    }
                    $insertPayload = array_merge($filteredPayload, array_intersect_key($insertExtras, $customerCols));
                    $customerId = (int) $db->table('customer')->insertGetId($insertPayload);
                }

                $db->table('kavling_peta')
                    ->where('id', $kavling->id)
                    ->update([
                        'status'      => 2,
                        'id_customer' => $customerId,
                    ]);

                $persyaratan = $db->table('persyaratan_legal')->where('id_customer', $customerId)->first();
                if ($persyaratan) {
                    $persyaratanId = (int) $persyaratan->id;
                } else {
                    $legalInsert = array_intersect_key(['id_customer' => $customerId], $legalCols);
                    $persyaratanId = (int) $db->table('persyaratan_legal')->insertGetId($legalInsert);
                }

                $akad = $db->table('akad')->where('tgl_akad', $rec['tgl_akad'])->first();
                if ($akad) {
                    $akadId = (int) $akad->id;
                } else {
                    $akadId = (int) $db->table('akad')->insertGetId([
                        'tgl_akad'   => $rec['tgl_akad'],
                        'keterangan' => 'Akad The Ammaia Hills',
                    ]);
                }

                $existingDetail = $db->table('detail_akad')->where('id_customer', $customerId)->first();
                $detailPayload = [
                    'id_akad'        => $akadId,
                    'id_customer'    => $customerId,
                    'id_persyaratan' => $persyaratanId,
                    'status'         => 2,
                    'jenis_akad'     => $rec['jenis_akad'],
                    'keterangan'     => $rec['keterangan'],
                ];
                if ($existingDetail) {
                    $db->table('detail_akad')->where('id', $existingDetail->id)->update($detailPayload);
                } else {
                    $db->table('detail_akad')->insert($detailPayload);
                }

                $results[] = [
                    'kode_kavling'    => $rec['kode_kavling'],
                    'id_kavling'      => $kavling->id,
                    'id_customer'     => $customerId,
                    'nama_lengkap'    => $rec['nama_lengkap'],
                    'tgl_akad'        => $rec['tgl_akad'],
                    'marketing'       => $mkt ? $mkt->nama_marketing : null,
                    'bank'            => $bank ? $bank->nama : null,
                    'jenis_pembelian' => $rec['jenis_pembelian'],
                    'status'          => 'synced_akad',
                ];
            }

            // 3. Sinkronkan blok berstatus Booking (Ivy 8 & Zora 12 -> pengajuan_hold stt_reg=1 & kavling_peta status=1)
            foreach ($bookingRecords as $bRec) {
                $kavling = $db->table('kavling_peta')
                    ->where('id_lokasi', $lokasi->id)
                    ->where('kode_kavling', $bRec['kode_kavling'])
                    ->first();

                if (! $kavling) {
                    $bookingResults[] = [
                        'kode_kavling' => $bRec['kode_kavling'],
                        'status'       => 'skipped_missing_kavling',
                    ];
                    continue;
                }

                $mkt = $resolveMarketing((string) ($bRec['marketing'] ?? ''));
                $hrgJual = (int) ($kavling->hrg_jual ?: 1250000000);

                $existingHold = $db->table('pengajuan_hold')
                    ->where('id_lokasi', $lokasi->id)
                    ->where('id_kavling', $kavling->id)
                    ->where('stt_reg', '!=', 2)
                    ->orderByDesc('id')
                    ->first();

                if ($existingHold) {
                    $noReg = $existingHold->no_registrasi;
                } else {
                    $latestHold = $db->table('pengajuan_hold')->orderByDesc('no_registrasi')->first();
                    $nextNum = ($latestHold && preg_match('/^\d{3}$/', (string) $latestHold->no_registrasi))
                        ? (int) $latestHold->no_registrasi + 1
                        : 1;
                    $noReg = str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
                }

                $holdPayload = [
                    'no_registrasi'     => $noReg,
                    'tgl_booking'       => $bRec['tgl_booking'],
                    'nama_lengkap'      => $bRec['nama_lengkap'],
                    'nik'               => '',
                    'no_telp'           => '',
                    'email'             => '',
                    'alamat_ktp'        => '',
                    'alamat_domisili'   => '',
                    'jenis_kelamin'     => '',
                    'tempat_lahir'      => '',
                    'tgl_lahir'         => null,
                    'npwp'              => '',
                    'pekerjaan'         => '',
                    'status_pernikahan' => '',
                    'nama_p'            => '',
                    'nik_p'             => '',
                    'nama_saudara'      => '',
                    'no_telp_saudara'   => '',
                    'no_bpjs_kes'       => '',
                    'id_lokasi'         => $lokasi->id,
                    'id_kavling'        => $kavling->id,
                    'total_harga'       => $hrgJual,
                    'booking_fee'       => 0,
                    'id_marketing'      => $mkt ? $mkt->id : 0,
                    'jenis_perumahan'   => 'Komersil',
                    'jenis_pembelian'   => 'KPR',
                    'sumber_prospek'    => $bRec['sumber_prospek'] ?? 'Iklan Kantor',
                    'stt_reg'           => 1,
                ];
                $filteredHold = array_intersect_key($holdPayload, $holdCols);

                if ($existingHold) {
                    $db->table('pengajuan_hold')->where('id', $existingHold->id)->update($filteredHold);
                    $holdId = (int) $existingHold->id;
                } else {
                    $holdId = (int) $db->table('pengajuan_hold')->insertGetId($filteredHold);
                }

                $db->table('kavling_peta')
                    ->where('id', $kavling->id)
                    ->update([
                        'status'      => 1,
                        'id_customer' => null,
                    ]);

                $bookingResults[] = [
                    'kode_kavling'  => $bRec['kode_kavling'],
                    'id_kavling'    => $kavling->id,
                    'id_hold'       => $holdId,
                    'no_registrasi' => $noReg,
                    'nama_lengkap'  => $bRec['nama_lengkap'],
                    'tgl_booking'   => $bRec['tgl_booking'],
                    'marketing'     => $mkt ? $mkt->nama_marketing : null,
                    'status'        => 'synced_booking',
                ];
            }
        });

        return [
            'status'           => 'success',
            'connection'       => $conn,
            'id_lokasi'        => $lokasi->id,
            'nama_lokasi'      => $lokasi->nama_kavling,
            'lots_inserted'    => $lotsInserted,
            'lots_map_updated' => $lotsMapUpdated,
            'total_synced'     => count($results),
            'total_bookings'   => count($bookingResults),
            'records'          => $results,
            'bookings'         => $bookingResults,
        ];
    }
}
