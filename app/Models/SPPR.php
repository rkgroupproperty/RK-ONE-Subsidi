<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SPPR extends Model
{
    protected $table = 'sppr';
    protected $primaryKey = 'id';

    protected static array $extraSchemaChecked = [];

    protected $fillable = [
        'id_customer',
        'no_sppr',
        'nama',
        'alamat',
        'nik',
        'no_telp',
        'luas_bangunan',
        'luas_tanah',
        'blok',
        'no',
        'harga_jual',
        'asumsi_plafon_kpr',
        'biaya_surat_surat',
        'peningkatan_mutu',
        'biaya_kelebihan_tanah',
        'biaya_sudut',
        'biaya_lain_lain',
        'total_yang_harus_dibayar',
        'jumlah_booking_fee',
        'cicilan_per_bulan',
        'id_marketing',
        'penandatangan',
        'keterangan',
        'agama',
        'pekerjaan',
        'promo',
        'perubahan_posisi',
        'keterangan_booking',
        'nominal_dp',
        'keterangan_dp',
        'nominal_biaya_posisi_unit',
        'keterangan_posisi_unit',
        'nominal_biaya_kpr',
        'keterangan_kpr',
        'nominal_blokir_angsuran',
        'keterangan_blokir_angsuran',
        'nominal_biaya_materai',
        'keterangan_materai',
        'nominal_biaya_buka_tabungan',
        'keterangan_tabungan',
        'keterangan_shm',
    ];

    protected $casts = [
        'luas_bangunan' => 'integer',
        'luas_tanah' => 'integer',
        'harga_jual' => 'integer',
        'asumsi_plafon_kpr' => 'integer',
        'biaya_surat_surat' => 'integer',
        'peningkatan_mutu' => 'integer',
        'biaya_kelebihan_tanah' => 'integer',
        'biaya_sudut' => 'integer',
        'biaya_lain_lain' => 'integer',
        'total_yang_harus_dibayar' => 'integer',
        'jumlah_booking_fee' => 'integer',
        'cicilan_per_bulan' => 'integer',
        'id_marketing' => 'integer',
        'nominal_dp' => 'integer',
        'nominal_biaya_posisi_unit' => 'integer',
        'nominal_biaya_kpr' => 'integer',
        'nominal_blokir_angsuran' => 'integer',
        'nominal_biaya_materai' => 'integer',
        'nominal_biaya_buka_tabungan' => 'integer',
    ];

    public static function ensureExtraColumns(?string $connection = null): void
    {
        $conn = $connection ?: DB::getDefaultConnection();
        if (!empty(static::$extraSchemaChecked[$conn])) {
            return;
        }

        try {
            $schema = Schema::connection($conn);
            if (!$schema->hasTable('sppr')) {
                return;
            }

            $columns = [
                'agama'                       => fn($t) => $t->string('agama', 50)->nullable(),
                'pekerjaan'                   => fn($t) => $t->string('pekerjaan', 100)->nullable(),
                'promo'                       => fn($t) => $t->text('promo')->nullable(),
                'perubahan_posisi'            => fn($t) => $t->text('perubahan_posisi')->nullable(),
                'keterangan_booking'          => fn($t) => $t->string('keterangan_booking', 100)->nullable(),
                'nominal_dp'                  => fn($t) => $t->bigInteger('nominal_dp')->nullable(),
                'keterangan_dp'               => fn($t) => $t->string('keterangan_dp', 255)->nullable(),
                'nominal_biaya_posisi_unit'   => fn($t) => $t->bigInteger('nominal_biaya_posisi_unit')->nullable(),
                'keterangan_posisi_unit'      => fn($t) => $t->string('keterangan_posisi_unit', 100)->nullable(),
                'nominal_biaya_kpr'           => fn($t) => $t->bigInteger('nominal_biaya_kpr')->nullable(),
                'keterangan_kpr'              => fn($t) => $t->string('keterangan_kpr', 100)->nullable(),
                'nominal_blokir_angsuran'     => fn($t) => $t->bigInteger('nominal_blokir_angsuran')->nullable(),
                'keterangan_blokir_angsuran'  => fn($t) => $t->string('keterangan_blokir_angsuran', 100)->nullable(),
                'nominal_biaya_materai'       => fn($t) => $t->bigInteger('nominal_biaya_materai')->nullable(),
                'keterangan_materai'          => fn($t) => $t->string('keterangan_materai', 100)->nullable(),
                'nominal_biaya_buka_tabungan' => fn($t) => $t->bigInteger('nominal_biaya_buka_tabungan')->nullable(),
                'keterangan_tabungan'         => fn($t) => $t->string('keterangan_tabungan', 100)->nullable(),
                'keterangan_shm'              => fn($t) => $t->string('keterangan_shm', 100)->nullable(),
            ];

            $missing = array_filter(array_keys($columns), fn($col) => !$schema->hasColumn('sppr', $col));
            if (!empty($missing)) {
                $schema->table('sppr', function ($table) use ($missing, $columns) {
                    foreach ($missing as $col) {
                        $columns[$col]($table);
                    }
                });
            }

            static::$extraSchemaChecked[$conn] = true;
        } catch (\Throwable $e) {
            // Silent fallback jika permission DDL terbatas
        }
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'id_customer');
    }

    public function marketing()
    {
        return $this->belongsTo(MarketingOffline::class, 'id_marketing');
    }
}
