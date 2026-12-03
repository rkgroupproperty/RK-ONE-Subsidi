<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PengajuanHold extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_hold';

    protected $fillable = [
        'no_registrasi',
        'tgl_booking',
        'nama_lengkap',
        'nik',
        'no_telp',
        'email',
        'alamat_ktp',
        'alamat_domisili',
        'jenis_kelamin',
        'tempat_lahir',
        'tgl_lahir',
        'npwp',
        'pekerjaan',
        'status_pernikahan',
        'nama_p',
        'nik_p',
        'no_bpjs_kes',
        'nama_saudara',
        'no_telp_saudara',
        'foto_ktp',
        'foto_npwp',
        'foto_kk',
        'foto_bpjs',
        'foto_pemohon',
        'foto_ktp_p',
        'booking_fee',
        'file_bukti',
        'file_sppr',
        'id_marketing',
        'id_lokasi',
        'id_kavling',
        'total_harga',
        'jenis_perumahan',
        'jenis_pembelian',
        'sumber_prospek',
        'pembayaran_cash',
        'an_surat_cash',
        'dp_cash_b',
        'termin_x_cash_b',
        'dp_kpr',
        'lama_cicilan_kpr',
        'cicilan_kpr',
        'tgl_tempo_cicilan_1',
        'an_surat_kpr',
        'stt_reg',
        'id_admin_pemberkasan',
        'promo',
    ];

    public $timestamps = false;

    protected static array $promoSchemaChecked = [];

    public static function ensurePromoColumn(?string $connection = null): void
    {
        $conn = $connection ?: DB::getDefaultConnection();
        if (!empty(static::$promoSchemaChecked[$conn])) {
            return;
        }

        try {
            $schema = Schema::connection($conn);
            if ($schema->hasTable('pengajuan_hold') && !$schema->hasColumn('pengajuan_hold', 'promo')) {
                $schema->table('pengajuan_hold', function ($table) {
                    $table->string('promo', 255)->nullable();
                });
            }
            static::$promoSchemaChecked[$conn] = true;
        } catch (\Throwable $e) {
            // Silent fallback jika permission DDL terbatas
        }
    }

    public function getRincianBiayaAttribute()
    {
        return $this->kavling->rincian_biaya ?? [];
    }

    public function marketing()
    {
        return $this->belongsTo(MarketingOffline::class, 'id_marketing');
    }

    public function lokasi()
    {
        return $this->belongsTo(LokasiKavling::class, 'id_lokasi');
    }

    public function kavling()
    {
        return $this->belongsTo(KavlingPeta::class, 'id_kavling');
    }

    public function adminPemberkasan()
    {
        return $this->belongsTo(\App\Models\AdminPemberkasan::class, 'id_admin_pemberkasan');
    }
}
