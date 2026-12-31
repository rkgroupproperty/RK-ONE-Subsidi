<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AvanaHillsAkadService
{
    /**
     * Input data konsumen Akad Avana Hills khusus koneksi Portal Komersil (mysql_komersil).
     * Tidak menyentuh database Subsidi.
     */
    public static function syncAkadData(string $conn = 'mysql_komersil'): array
    {
        if ($conn !== 'mysql_komersil') {
            throw new \InvalidArgumentException('AvanaHillsAkadService hanya boleh berjalan pada koneksi mysql_komersil.');
        }

        $db = DB::connection($conn);

        $lokasi = $db->table('lokasi_kavling')
            ->where('nama_kavling', 'LIKE', '%Avana%')
            ->first();

        if (! $lokasi) {
            return ['status' => 'error', 'message' => 'Lokasi Avana Hills tidak ditemukan di mysql_komersil.'];
        }

        $records = [
            [
                'kode_kavling'    => 'B4',
                'tgl_akad'        => '2026-01-20',
                'nama_lengkap'    => 'Rian Mitra',
                'marketing'       => 'ILHAM',
                'jenis_pembelian' => 'KPR',
                'bank'            => 'BRI',
                'jenis_akad'      => 'Akad KPR',
                'keterangan'      => 'KPR BRI (Selesai)',
            ],
            [
                'kode_kavling'    => 'B2',
                'tgl_akad'        => '2026-03-29',
                'nama_lengkap'    => 'Linggar / Lina',
                'marketing'       => 'NICO',
                'jenis_pembelian' => 'KPR',
                'bank'            => 'BRI',
                'jenis_akad'      => 'Akad KPR',
                'keterangan'      => 'KPR BRI (Selesai)',
            ],
            [
                'kode_kavling'    => 'A3',
                'tgl_akad'        => '2026-06-28',
                'nama_lengkap'    => 'Faisal Irawan',
                'marketing'       => 'ADIT',
                'jenis_pembelian' => 'KPR',
                'bank'            => 'BRI',
                'jenis_akad'      => 'Akad KPR',
                'keterangan'      => 'KPR BRI (Selesai)',
            ],
            [
                'kode_kavling'    => 'B3',
                'tgl_akad'        => '2026-09-11',
                'nama_lengkap'    => 'Athika',
                'marketing'       => 'ILHAM',
                'jenis_pembelian' => 'Cash Bertahap',
                'bank'            => 'CASH',
                'jenis_akad'      => 'Cash Bertahap',
                'keterangan'      => 'Cash Bertahap (Selesai)',
            ],
            [
                'kode_kavling'    => 'A5',
                'tgl_akad'        => '2026-09-26',
                'nama_lengkap'    => 'Nefa',
                'marketing'       => 'SISKA',
                'jenis_pembelian' => 'Cash Bertahap',
                'bank'            => 'CASH',
                'jenis_akad'      => 'Cash Bertahap',
                'keterangan'      => 'Cash Bertahap (DP Oktober)',
            ],
            [
                'kode_kavling'    => 'B1',
                'tgl_akad'        => '2026-12-02',
                'nama_lengkap'    => 'Prihatin Dino',
                'marketing'       => 'ILHAM',
                'jenis_pembelian' => 'Cash',
                'bank'            => 'CASH',
                'jenis_akad'      => 'Cash Keras',
                'keterangan'      => 'Cash (Selesai)',
            ],
            [
                'kode_kavling'    => 'B14',
                'tgl_akad'        => '2026-12-24',
                'nama_lengkap'    => 'Yenni Sofia',
                'marketing'       => 'NICO',
                'jenis_pembelian' => 'Cash',
                'bank'            => 'CASH',
                'jenis_akad'      => 'Cash Keras',
                'keterangan'      => 'Cash (Selesai)',
            ],
            [
                'kode_kavling'      => 'A1',
                'tgl_akad'          => '2026-01-20',
                'nama_lengkap'      => 'Hamba Allah',
                'marketing'         => 'ADIT',
                'jenis_pembelian'   => 'Cash',
                'bank'              => null,
                'id_status_progres' => 3,
                'jenis_akad'        => 'Akad',
                'keterangan'        => 'Sudah Akad',
            ],
            [
                'kode_kavling'      => 'B18',
                'tgl_akad'          => '2025-12-27',
                'nama_lengkap'      => 'Sukri / Heni Hafiza',
                'marketing'         => 'JODY',
                'jenis_pembelian'   => 'KPR',
                'bank'              => 'BNI',
                'id_status_progres' => 3,
                'jenis_akad'        => 'Akad KPR',
                'keterangan'        => 'KPR BNI (Selesai)',
            ],
            [
                'kode_kavling'      => 'A2',
                'tgl_akad'          => '2026-02-07',
                'nama_lengkap'      => 'Esi esanti',
                'marketing'         => 'JODY',
                'jenis_pembelian'   => 'Cash Bertahap',
                'bank'              => 'CASH',
                'id_status_progres' => 3,
                'jenis_akad'        => 'Cash Bertahap',
                'keterangan'        => 'Cash Bertahap (Selesai)',
            ],
            [
                'kode_kavling'      => 'B20',
                'tgl_akad'          => '2026-06-03',
                'nama_lengkap'      => 'Achmad Fahriansya',
                'marketing'         => 'ILHAM',
                'jenis_pembelian'   => 'KPR',
                'bank'              => 'BNI',
                'id_status_progres' => 7, // PROSES BANK
                'jenis_akad'        => null,
                'keterangan'        => 'Proses bank BNI',
            ],
        ];

        $customerCols = array_flip(Schema::connection($conn)->getColumnListing('customer'));
        $legalCols    = array_flip(Schema::connection($conn)->getColumnListing('persyaratan_legal'));
        $hasCreatedAt = isset($customerCols['created_at']);
        $hasUpdatedAt = isset($customerCols['updated_at']);

        $marketings = $db->table('marketing_offline')->get();
        $banks      = $db->table('bank_kpr')->get();

        $results = [];

        $db->transaction(function () use (
            $db,
            $lokasi,
            $records,
            $customerCols,
            $legalCols,
            $hasCreatedAt,
            $hasUpdatedAt,
            $marketings,
            $banks,
            &$results
        ) {
            $nowStr = now('Asia/Jakarta')->toDateTimeString();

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

                $mkt = $marketings->first(fn($m) => strcasecmp(trim($m->nama_marketing), $rec['marketing']) === 0)
                    ?? $marketings->first(fn($m) => stripos($m->nama_marketing, $rec['marketing']) !== false);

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

                $hrgJual = (int) ($kavling->hrg_jual ?: 985000000);
                $statusProgres = (int) ($rec['id_status_progres'] ?? 3);

                $basePayload = [
                    'nama_lengkap'      => $rec['nama_lengkap'],
                    'id_lokasi'         => $lokasi->id,
                    'id_kavling'        => $kavling->id,
                    'id_marketing'      => $mkt ? $mkt->id : null,
                    'id_bank_kpr'       => $bank ? $bank->id : null,
                    'id_status_progres' => $statusProgres,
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
                        'kode_customer'     => 'AVH-' . sprintf('%04d', $idx + 1),
                        'nik'               => '167100000000' . sprintf('%04d', $idx + 101),
                        'jenis_kelamin'     => 'Laki-Laki',
                        'tempat_lahir'      => 'Palembang',
                        'tgl_lahir'         => '1990-01-01',
                        'alamat_ktp'        => 'Palembang',
                        'alamat_domisili'   => 'Palembang',
                        'status_pernikahan' => 'Menikah',
                        'pekerjaan'         => 'Karyawan Swasta',
                        'no_telp'           => '08120000' . sprintf('%04d', $idx + 101),
                    ];
                    if ($hasCreatedAt) {
                        $insertExtras['created_at'] = $nowStr;
                    }
                    $insertPayload = array_merge($filteredPayload, array_intersect_key($insertExtras, $customerCols));
                    $customerId = (int) $db->table('customer')->insertGetId($insertPayload);
                }

                // Tandai blok/kavling sudah laku & terhubung ke customer
                $db->table('kavling_peta')
                    ->where('id', $kavling->id)
                    ->update([
                        'status'      => 2,
                        'id_customer' => $customerId,
                    ]);

                if ($statusProgres === 7) {
                    // PROSES BANK -> simpan di tabel wawancara (status = 1)
                    $existingWaw = $db->table('wawancara')->where('id_customer', $customerId)->first();
                    $wawPayload = [
                        'id_customer'       => $customerId,
                        'id_bank_kpr'       => $bank ? $bank->id : 1,
                        'tgl_wawancara'     => $rec['tgl_akad'],
                        'catatan_wawancara' => $rec['keterangan'],
                        'status'            => 1,
                    ];
                    if ($existingWaw) {
                        $db->table('wawancara')->where('id', $existingWaw->id)->update($wawPayload);
                        $wawId = (int) $existingWaw->id;
                    } else {
                        $wawId = (int) $db->table('wawancara')->insertGetId($wawPayload);
                    }
                    $db->table('detail_akad')->where('id_customer', $customerId)->delete();

                    $results[] = [
                        'kode_kavling'      => $rec['kode_kavling'],
                        'id_kavling'        => $kavling->id,
                        'id_customer'       => $customerId,
                        'id_wawancara'      => $wawId,
                        'nama_lengkap'      => $rec['nama_lengkap'],
                        'tgl_wawancara'     => $rec['tgl_akad'],
                        'marketing'         => $mkt ? $mkt->nama_marketing : null,
                        'bank'              => $bank ? $bank->nama : null,
                        'jenis_pembelian'   => $rec['jenis_pembelian'],
                        'id_status_progres' => 7,
                        'status'            => 'synced_proses_bank',
                    ];
                    continue;
                }

                // Pastikan persyaratan_legal ada untuk relasi detail_akad
                $persyaratan = $db->table('persyaratan_legal')->where('id_customer', $customerId)->first();
                if ($persyaratan) {
                    $persyaratanId = (int) $persyaratan->id;
                } else {
                    $legalInsert = array_intersect_key(['id_customer' => $customerId], $legalCols);
                    $persyaratanId = (int) $db->table('persyaratan_legal')->insertGetId($legalInsert);
                }

                // Jadwal/Header Akad sesuai tgl_akad
                $akad = $db->table('akad')->where('tgl_akad', $rec['tgl_akad'])->first();
                if ($akad) {
                    $akadId = (int) $akad->id;
                } else {
                    $akadId = (int) $db->table('akad')->insertGetId([
                        'tgl_akad'   => $rec['tgl_akad'],
                        'keterangan' => 'Akad Avana Hills',
                    ]);
                }

                // Detail Akad status 2 (Selesai Akad)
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
        });

        return [
            'status'      => 'success',
            'connection'  => $conn,
            'id_lokasi'   => $lokasi->id,
            'nama_lokasi' => $lokasi->nama_kavling,
            'total'       => count($results),
            'records'     => $results,
        ];
    }
}
