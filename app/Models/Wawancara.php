<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Wawancara extends Model
{
    protected $table = 'wawancara';
    public $timestamps = false;

    public const STATUS_PROSES   = 1; // Sedang Proses / Analisa Bank
    public const STATUS_SP3K     = 2; // Sudah Terbit SP3K
    public const STATUS_DITOLAK  = 3; // Ditolak / Gagal Bank (Kembali ke Proses Admin)
    public const STATUS_DITERIMA = 4; // Diterima / ACC Bank (Siap Lanjut SP3K)

    protected $fillable = [
        'tgl_wawancara',
        'id_customer',
        'catatan_wawancara',
        'status',
        'id_bank_kpr',
        'tgl_keputusan',
        'alasan_keputusan',
        'diproses_oleh',
    ];

    protected static array $schemaChecked = [];

    /**
     * Pastikan kolom keputusan bank tersedia pada tabel wawancara
     * tanpa perlu menjalankan artisan migrate secara manual di server.
     */
    public static function ensureKeputusanColumns(?string $connection = null): void
    {
        $conn = $connection ?: DB::getDefaultConnection();

        if (!empty(static::$schemaChecked[$conn])) {
            return;
        }

        try {
            $schema = Schema::connection($conn);
            if (!$schema->hasTable('wawancara')) {
                return;
            }

            $missingTgl      = !$schema->hasColumn('wawancara', 'tgl_keputusan');
            $missingAlasan   = !$schema->hasColumn('wawancara', 'alasan_keputusan');
            $missingDiproses = !$schema->hasColumn('wawancara', 'diproses_oleh');

            if ($missingTgl || $missingAlasan || $missingDiproses) {
                $schema->table('wawancara', function ($table) use ($missingTgl, $missingAlasan, $missingDiproses) {
                    if ($missingTgl) {
                        $table->date('tgl_keputusan')->nullable()->after('status');
                    }
                    if ($missingAlasan) {
                        $table->text('alasan_keputusan')->nullable()->after('tgl_keputusan');
                    }
                    if ($missingDiproses) {
                        $table->string('diproses_oleh', 150)->nullable()->after('alasan_keputusan');
                    }
                });
            }

            static::$schemaChecked[$conn] = true;
        } catch (\Throwable $e) {
            // Biarkan silent agar tidak mengganggu request jika permission DDL terbatas
        }
    }

    public function getStatusMeta(): array
    {
        return match ((int) $this->status) {
            self::STATUS_DITERIMA => [
                'code'        => self::STATUS_DITERIMA,
                'label'       => 'Diterima Bank',
                'short'       => 'Diterima Bank',
                'sublabel'    => 'Siap Lanjut SP3K',
                'bg'          => '#059669',
                'color'       => '#ffffff',
                'icon'        => 'fas fa-check-circle',
                'badge_class' => 'badge-success',
            ],
            self::STATUS_DITOLAK => [
                'code'        => self::STATUS_DITOLAK,
                'label'       => 'Ditolak Bank',
                'short'       => 'Ditolak Bank',
                'sublabel'    => 'Kembali ke Proses Admin',
                'bg'          => '#dc2626',
                'color'       => '#ffffff',
                'icon'        => 'fas fa-times-circle',
                'badge_class' => 'badge-danger',
            ],
            self::STATUS_SP3K => [
                'code'        => self::STATUS_SP3K,
                'label'       => 'SP3K Terbit',
                'short'       => 'Lanjut SP3K',
                'sublabel'    => 'Masuk Menu SP3K',
                'bg'          => '#4f46e5',
                'color'       => '#ffffff',
                'icon'        => 'fas fa-file-contract',
                'badge_class' => 'badge-primary',
            ],
            default => [
                'code'        => self::STATUS_PROSES,
                'label'       => 'Sedang Proses Bank',
                'short'       => 'Proses Bank',
                'sublabel'    => 'Menunggu Keputusan Bank',
                'bg'          => '#0284c7',
                'color'       => '#ffffff',
                'icon'        => 'fas fa-clock',
                'badge_class' => 'badge-info',
            ],
        };
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'id_customer');
    }

    public function bankKPR()
    {
        return $this->belongsTo(BankKPR::class, 'id_bank_kpr');
    }

    public function wawancaraSp3k()
    {
        return $this->hasMany(WawancaraSp3k::class, 'id_wawancara');
    }
}
