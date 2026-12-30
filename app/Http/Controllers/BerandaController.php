<?php

namespace App\Http\Controllers;

use App\Models\AdminPemberkasan;
use App\Models\Akad;
use App\Models\AkadDetail;
use App\Models\BAST;
use App\Models\BankKPR;
use App\Models\KavlingPeta;
use App\Models\LokasiKavling;
use App\Models\Customer;
use App\Models\MarketingOffline;
use App\Models\PengajuanHold;
use App\Models\PengaturanPengguna;
use App\Models\PPJB;
use App\Models\SPPR;
use App\Models\Wawancara;
use App\Models\WawancaraSp3k;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Yajra\DataTables\Facades\DataTables;

class BerandaController extends Controller
{
    private function resolvePeriodeFilter(Request $request): array
    {
        Carbon::setLocale('id');
        $now = Carbon::now('Asia/Jakarta');

        $periodeFilter = $request->input('periode', 'bulan_ini');
        $filterBulan = (int) $request->input('bulan', $now->month);
        $filterTahun = (int) $request->input('tahun', $now->year);
        $customStart = $request->input('start_date');
        $customEnd = $request->input('end_date');

        $isFilteredByDate = true;

        switch ($periodeFilter) {
            case 'bulan_kemarin':
                $startCarbon = $now->copy()->subMonth()->startOfMonth();
                $endCarbon = $now->copy()->subMonth()->endOfMonth();
                $labelPeriode = 'Bulan Kemarin (' . $startCarbon->translatedFormat('F Y') . ')';
                break;
            case 'pilih_bulan':
                $startCarbon = Carbon::create($filterTahun, max(1, min(12, $filterBulan)), 1, 0, 0, 0, 'Asia/Jakarta')->startOfMonth();
                $endCarbon = $startCarbon->copy()->endOfMonth();
                $labelPeriode = $startCarbon->translatedFormat('F Y');
                break;
            case 'custom':
                if ($customStart && $customEnd) {
                    $startCarbon = Carbon::parse($customStart, 'Asia/Jakarta')->startOfDay();
                    $endCarbon = Carbon::parse($customEnd, 'Asia/Jakarta')->endOfDay();
                    $labelPeriode = $startCarbon->translatedFormat('d M Y') . ' - ' . $endCarbon->translatedFormat('d M Y');
                } else {
                    $startCarbon = $now->copy()->startOfMonth();
                    $endCarbon = $now->copy()->endOfMonth();
                    $labelPeriode = 'Bulan Ini (' . $startCarbon->translatedFormat('F Y') . ')';
                }
                break;
            case 'semua':
                $isFilteredByDate = false;
                $startCarbon = null;
                $endCarbon = null;
                $labelPeriode = 'Semua Waktu';
                break;
            case 'bulan_ini':
            default:
                $periodeFilter = 'bulan_ini';
                $startCarbon = $now->copy()->startOfMonth();
                $endCarbon = $now->copy()->endOfMonth();
                $labelPeriode = 'Bulan Ini (' . $startCarbon->translatedFormat('F Y') . ')';
                break;
        }

        return compact(
            'now',
            'periodeFilter',
            'filterBulan',
            'filterTahun',
            'customStart',
            'customEnd',
            'isFilteredByDate',
            'startCarbon',
            'endCarbon',
            'labelPeriode'
        );
    }

    public static function resolveAuthScope(): ?array
    {
        $user = Auth::user();
        if (!$user) {
            return null;
        }
        $roleModel = $user->role;
        $roleName = strtolower(trim($roleModel ? (string) $roleModel->role : ''));

        // 1. Role Marketing
        if (((int) ($user->id_role ?? 0) === 2) || ($roleName === 'marketing')) {
            $mktId = (int) ($user->id_marketing ?? 0);
            if ($mktId <= 0) {
                $searchName = trim((string) ($user->surname ?: $user->username ?: ''));
                if ($searchName !== '') {
                    $matched = MarketingOffline::whereRaw('LOWER(nama_marketing) LIKE ?', ['%' . strtolower($searchName) . '%'])->first();
                    if ($matched) {
                        $mktId = (int) $matched->id;
                    }
                }
            }
            if ($mktId <= 0) {
                // Safe guard: never expose other marketings' consumers when profile link is unset
                $mktId = -1;
            }
            $profile = $mktId > 0 ? MarketingOffline::find($mktId) : null;

            return [
                'mode' => 'marketing',
                'is_marketing' => true,
                'column' => 'id_marketing',
                'id' => $mktId,
                'id_marketing' => $mktId,
                'nama' => $profile ? $profile->nama_marketing : ($user->surname ?: $user->username),
                'kode' => $profile ? ($profile->kode_marketing ?: '-') : '-',
                'badge' => 'MARKETING PERSONAL',
            ];
        }

        // 2. Role Admin Berkas
        if ($roleName === 'admin berkas' || $roleName === 'admin_berkas') {
            $admId = (int) ($user->id_admin_pemberkasan ?? 0);
            if ($admId <= 0) {
                $candidates = array_values(array_unique(array_filter([
                    strtolower(trim((string) ($user->surname ?? ''))),
                    strtolower(trim((string) ($user->username ?? ''))),
                ])));
                if (!empty($candidates)) {
                    $allAdmins = AdminPemberkasan::orderByDesc('status')->orderBy('id')->get();
                    foreach ($candidates as $cand) {
                        foreach ($allAdmins as $adm) {
                            $nm = strtolower(trim((string) $adm->nama_lengkap));
                            if ($nm === $cand || str_contains($nm, $cand) || str_contains($cand, $nm)) {
                                $admId = (int) $adm->id;
                                break 2;
                            }
                        }
                    }
                }
            }
            if ($admId <= 0) {
                $admId = -1;
            }
            $profile = $admId > 0 ? AdminPemberkasan::find($admId) : null;

            return [
                'mode' => 'admin_berkas',
                'is_marketing' => false,
                'is_admin_berkas' => true,
                'column' => 'id_admin_pemberkasan',
                'id' => $admId,
                'id_admin_pemberkasan' => $admId,
                'nama' => $profile ? $profile->nama_lengkap : ($user->surname ?: $user->username),
                'kode' => 'ADM',
                'badge' => 'ADMIN BERKAS PERSONAL',
            ];
        }

        return null;
    }

    private function queryBookingTerverifikasi(bool $isFilteredByDate, ?Carbon $startCarbon, ?Carbon $endCarbon, array $targetLokasiIds, ?array $scope = null)
    {
        $query = Customer::with(['marketing', 'lokasi', 'kavling', 'progres', 'adminPemberkasan'])
            ->whereIn('id_lokasi', $targetLokasiIds)
            ->where('stt_arsip', 0);

        if ($scope !== null) {
            $query->where($scope['column'], (int) $scope['id']);
        }

        if ($isFilteredByDate && $startCarbon && $endCarbon) {
            $query->whereBetween('tanggal_verif', [
                $startCarbon->copy()->startOfDay(),
                $endCarbon->copy()->endOfDay(),
            ]);
        }

        return $query->orderByDesc('tanggal_verif')->orderByDesc('id');
    }

    private function buildExecutiveCharts(
        string $conn,
        array $targetLokasiIds,
        $lokasisList,
        Carbon $now,
        bool $isFilteredByDate,
        ?Carbon $startCarbon,
        ?Carbon $endCarbon,
        array $pipelineCounts,
        array $projectResumes,
        int $totalUnit,
        int $unitTerjual,
        int $unitOnProses,
        int $unitReady,
        int $bookingCustomerBulanIni,
        ?array $scope = null
    ): array {
        Carbon::setLocale('id');

        $scopeCol = $scope ? $scope['column'] : null;
        $scopeId = $scope ? (int) $scope['id'] : null;

        // 1. Anchor 6-month window to active filter end date (or current month)
        $anchorMonth = ($isFilteredByDate && $endCarbon)
            ? $endCarbon->copy()->startOfMonth()
            : $now->copy()->startOfMonth();

        $labels6 = [];
        $booking6 = [];
        $akad6 = [];

        $rangeStart6 = $anchorMonth->copy()->subMonths(5)->startOfMonth();
        $rangeEnd6 = $anchorMonth->copy()->endOfMonth();

        // Bulk aggregate verified bookings in 6-month window
        $bookingMonthlyQuery = Customer::whereIn('id_lokasi', $targetLokasiIds)
            ->where('stt_arsip', 0)
            ->whereBetween('tanggal_verif', [$rangeStart6->copy()->startOfDay(), $rangeEnd6->copy()->endOfDay()]);
        if ($scopeCol !== null) {
            $bookingMonthlyQuery->where($scopeCol, $scopeId);
        }
        $bookingMonthlyMap = $bookingMonthlyQuery
            ->selectRaw("DATE_FORMAT(tanggal_verif, '%Y-%m') as ym, COUNT(*) as total")
            ->groupBy('ym')
            ->pluck('total', 'ym')
            ->toArray();

        // Bulk aggregate Akad Kredit in 6-month window (matches pipeline Akad rules)
        $akadMonthlyMap = [];
        try {
            $akadMonthlyQuery = DB::connection($conn)
                ->table('detail_akad as da')
                ->join('akad as a', 'da.id_akad', '=', 'a.id')
                ->join('customer as c', 'da.id_customer', '=', 'c.id')
                ->where('da.status', 2)
                ->where('c.stt_arsip', 0)
                ->whereIn('c.id_lokasi', $targetLokasiIds)
                ->whereBetween('a.tgl_akad', [$rangeStart6->toDateString(), $rangeEnd6->toDateString()]);
            if ($scopeCol !== null) {
                $akadMonthlyQuery->where('c.' . $scopeCol, $scopeId);
            }
            $akadMonthlyMap = $akadMonthlyQuery
                ->selectRaw("DATE_FORMAT(a.tgl_akad, '%Y-%m') as ym, COUNT(DISTINCT c.id) as total")
                ->groupBy('ym')
                ->pluck('total', 'ym')
                ->toArray();
        } catch (\Throwable $e) {
            $akadMonthlyMap = [];
        }

        for ($i = 5; $i >= 0; $i--) {
            $m = $anchorMonth->copy()->subMonths($i);
            $ym = $m->format('Y-m');
            $labels6[] = $m->translatedFormat('M y');
            $booking6[] = (int) ($bookingMonthlyMap[$ym] ?? 0);
            $akad6[] = (int) ($akadMonthlyMap[$ym] ?? 0);
        }

        $totalBooking6 = array_sum($booking6);
        $totalAkad6 = array_sum($akad6);
        $latestBooking = end($booking6) ?: 0;
        $prevBooking = $booking6[4] ?? 0;
        $bookingGrowthPct = $prevBooking > 0
            ? round((($latestBooking - $prevBooking) / $prevBooking) * 100, 1)
            : ($latestBooking > 0 ? 100 : 0);

        $bookingVsAkadChart = [
            'labels' => $labels6,
            'booking' => $booking6,
            'akad' => $akad6,
            'total_booking' => $totalBooking6,
            'total_akad' => $totalAkad6,
            'conversion_pct' => $totalBooking6 > 0 ? round(($totalAkad6 / $totalBooking6) * 100, 1) : 0,
            'growth_pct' => $bookingGrowthPct,
        ];

        // 2. Multi-Project Glowing Wave Trend Chart (12 months of selected/current year)
        $trendYear = ($isFilteredByDate && $startCarbon) ? (int) $startCarbon->year : (int) $now->year;
        $projectRowsQuery = Customer::whereIn('id_lokasi', $targetLokasiIds)
            ->where('stt_arsip', 0)
            ->whereYear('tanggal_verif', $trendYear);
        if ($scopeCol !== null) {
            $projectRowsQuery->where($scopeCol, $scopeId);
        }
        $projectRows = $projectRowsQuery
            ->selectRaw('id_lokasi, MONTH(tanggal_verif) as bln, COUNT(*) as total')
            ->groupBy('id_lokasi', 'bln')
            ->get();

        $projectMonthMatrix = [];
        foreach ($projectRows as $r) {
            $projectMonthMatrix[(int) $r->id_lokasi][(int) $r->bln] = (int) $r->total;
        }

        $wavePalette = [
            ['line' => '#06b6d4', 'glow' => 'rgba(6, 182, 212, 0.35)', 'fillTop' => 'rgba(6, 182, 212, 0.28)'],
            ['line' => '#f43f5e', 'glow' => 'rgba(244, 63, 94, 0.35)', 'fillTop' => 'rgba(244, 63, 94, 0.26)'],
            ['line' => '#a855f7', 'glow' => 'rgba(168, 85, 247, 0.35)', 'fillTop' => 'rgba(168, 85, 247, 0.26)'],
            ['line' => '#10b981', 'glow' => 'rgba(16, 185, 129, 0.35)', 'fillTop' => 'rgba(16, 185, 129, 0.25)'],
            ['line' => '#f59e0b', 'glow' => 'rgba(245, 158, 11, 0.35)', 'fillTop' => 'rgba(245, 158, 11, 0.25)'],
        ];

        $projectSeries = [];
        $idx = 0;
        foreach ($lokasisList as $lok) {
            $monthlyData = [];
            for ($m = 1; $m <= 12; $m++) {
                $monthlyData[] = (int) ($projectMonthMatrix[(int) $lok->id][$m] ?? 0);
            }
            $pal = $wavePalette[$idx % count($wavePalette)];
            $shortName = !empty($lok->nama_singkat) ? $lok->nama_singkat : $lok->nama_kavling;
            $projectSeries[] = [
                'name' => $lok->nama_kavling,
                'short_name' => $shortName,
                'data' => $monthlyData,
                'total' => array_sum($monthlyData),
                'color' => $pal['line'],
                'glow' => $pal['glow'],
                'fillTop' => $pal['fillTop'],
            ];
            $idx++;
        }

        // Also add Akad Kredit curve on the 12-month trend chart for Booking vs Akad trajectory
        $akadYearMap = [];
        try {
            $akadYearQuery = DB::connection($conn)
                ->table('detail_akad as da')
                ->join('akad as a', 'da.id_akad', '=', 'a.id')
                ->join('customer as c', 'da.id_customer', '=', 'c.id')
                ->where('da.status', 2)
                ->where('c.stt_arsip', 0)
                ->whereIn('c.id_lokasi', $targetLokasiIds)
                ->whereYear('a.tgl_akad', $trendYear);
            if ($scopeCol !== null) {
                $akadYearQuery->where('c.' . $scopeCol, $scopeId);
            }
            $akadYearMap = $akadYearQuery
                ->selectRaw('MONTH(a.tgl_akad) as bln, COUNT(DISTINCT c.id) as total')
                ->groupBy('bln')
                ->pluck('total', 'bln')
                ->toArray();
        } catch (\Throwable $e) {
            $akadYearMap = [];
        }
        $akadSeries12 = [];
        for ($m = 1; $m <= 12; $m++) {
            $akadSeries12[] = (int) ($akadYearMap[$m] ?? 0);
        }

        $projectTrendChart = [
            'year' => $trendYear,
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'series' => $projectSeries,
            'akad_series' => $akadSeries12,
        ];

        // 3. Unit Progress Summary & Per-Project Stock Breakdown (Ref 2 Strip & Ready Card)
        $pctTerjual = $totalUnit > 0 ? round(($unitTerjual / $totalUnit) * 100, 1) : 0;
        $pctProses = $totalUnit > 0 ? round(($unitOnProses / $totalUnit) * 100, 1) : 0;
        $pctReady = $totalUnit > 0 ? max(0, round(100 - $pctTerjual - $pctProses, 1)) : 0;

        $projectStockList = [];
        foreach ($projectResumes as $key => $res) {
            if ($key === 'all') {
                continue;
            }
            $projectStockList[] = [
                'nama' => $res['short_name'] ?? $res['nama'],
                'ready' => (int) ($res['sisa_unit'] ?? 0),
                'proses' => (int) ($res['on_proses'] ?? 0),
                'terjual' => (int) ($res['total_terjual'] ?? 0),
                'total' => (int) ($res['total_unit'] ?? 0),
                'persentase_terjual' => (float) ($res['persentase_terjual'] ?? 0),
            ];
        }

        $unitProgressSummary = [
            'total_unit' => $totalUnit,
            'terjual' => $unitTerjual,
            'proses' => $unitOnProses,
            'ready' => $unitReady,
            'pct_terjual' => $pctTerjual,
            'pct_proses' => $pctProses,
            'pct_ready' => $pctReady,
            'project_stocks' => $projectStockList,
            'booking_periode' => $bookingCustomerBulanIni,
        ];

        // 4. Tindak Lanjut Action Items (Ref 2 Menunggu Keputusan Anda)
        $tindakLanjutItems = [
            [
                'title' => 'Booking Belum di Verifikasi',
                'sub' => 'Perlu pengecekan berkas & konfirmasi admin',
                'count' => (int) ($pipelineCounts['booking'] ?? 0),
                'badge_color' => 'rose',
                'icon' => 'fa-clock-rotate-left',
                'btn' => $scopeCol !== null ? 'Lihat' : 'Verifikasi',
                'url' => $scopeCol !== null
                    ? route('customer.index', [$scopeCol => $scopeId, 'id_status_progres' => 2])
                    : route('pengajuan-hold.index'),
            ],
            [
                'title' => 'Pemberkasan Marketing',
                'sub' => 'Kelengkapan dokumen konsumen aktif',
                'count' => (int) ($pipelineCounts['marketing'] ?? 0),
                'badge_color' => 'blue',
                'icon' => 'fa-folder-open',
                'btn' => 'Pantau',
                'url' => $scopeCol !== null
                    ? route('customer.index', [$scopeCol => $scopeId, 'id_status_progres' => 11])
                    : route('customer.index', ['id_status_progres' => 11]),
            ],
            [
                'title' => 'Proses Admin (SPPR)',
                'sub' => 'Menunggu pengajuan & verifikasi admin berkas',
                'count' => (int) ($pipelineCounts['sppr'] ?? 0),
                'badge_color' => 'cyan',
                'icon' => 'fa-file-signature',
                'btn' => ($scope && $scope['mode'] === 'marketing') ? 'Lihat' : 'Proses',
                'url' => $scopeCol !== null
                    ? route('customer.index', [$scopeCol => $scopeId, 'id_status_progres' => 10])
                    : route('proses-admin.index'),
            ],
            [
                'title' => 'Proses Bank / Wawancara',
                'sub' => 'Monitoring SLIK, wawancara & keputusan bank',
                'count' => (int) ($pipelineCounts['wawancara'] ?? 0),
                'badge_color' => 'emerald',
                'icon' => 'fa-building-columns',
                'btn' => ($scope && $scope['mode'] === 'marketing') ? 'Lihat' : 'Periksa',
                'url' => $scopeCol !== null
                    ? route('customer.index', [$scopeCol => $scopeId, 'id_status_progres' => 7])
                    : route('proses-bank.index'),
            ],
            [
                'title' => 'SP3K Terbit (Siap Akad)',
                'sub' => 'Konsumen lolos persetujuan kredit bank',
                'count' => (int) ($pipelineCounts['acc_bank'] ?? 0),
                'badge_color' => 'amber',
                'icon' => 'fa-file-circle-check',
                'btn' => ($scope && $scope['mode'] === 'marketing') ? 'Lihat' : 'Jadwalkan',
                'url' => $scopeCol !== null
                    ? route('customer.index', [$scopeCol => $scopeId, 'id_status_progres' => 4])
                    : route('sp3k.index'),
            ],
        ];

        // 5. Pipeline Doughnut composition
        $pipelineDonutChart = [
            'labels' => ['Booking', 'Marketing', 'Proses Admin', 'Proses Bank', 'SP3K', 'PPJB', 'Akad', 'BAST'],
            'data' => [
                (int) ($pipelineCounts['booking'] ?? 0),
                (int) ($pipelineCounts['marketing'] ?? 0),
                (int) ($pipelineCounts['sppr'] ?? 0),
                (int) ($pipelineCounts['wawancara'] ?? 0),
                (int) ($pipelineCounts['acc_bank'] ?? 0),
                (int) ($pipelineCounts['ppjb'] ?? 0),
                (int) ($pipelineCounts['akad'] ?? 0),
                (int) ($pipelineCounts['bast'] ?? 0),
            ],
        ];

        return compact(
            'bookingVsAkadChart',
            'projectTrendChart',
            'unitProgressSummary',
            'tindakLanjutItems',
            'pipelineDonutChart'
        );
    }

    public function index(Request $request)
    {
        $username = Auth::user()?->username ?? 'admin';

        $resolved = $this->resolvePeriodeFilter($request);
        $now = $resolved['now'];
        $periodeFilter = $resolved['periodeFilter'];
        $filterBulan = $resolved['filterBulan'];
        $filterTahun = $resolved['filterTahun'];
        $customStart = $resolved['customStart'];
        $customEnd = $resolved['customEnd'];
        $isFilteredByDate = $resolved['isFilteredByDate'];
        $startCarbon = $resolved['startCarbon'];
        $endCarbon = $resolved['endCarbon'];
        $labelPeriode = $resolved['labelPeriode'];

        $isKomersil = session('app_type') === 'komersil';
        $conn = $isKomersil ? 'mysql_komersil' : 'mysql_subsidi';
        $lokasiQuery = DB::connection($conn)->table('lokasi_kavling')->whereIn('stt_tampil', [1, 3]);
        if ($isKomersil) {
            $lokasiQuery->whereIn('id', [1, 2]);
        } else {
            $lokasiQuery->whereNotIn('nama_kavling', ['The Ammaia Hills', 'Avana Hills']);
        }
        $targetLokasiIds = (clone $lokasiQuery)->pluck('id')->toArray();

        $marketingScope = self::resolveAuthScope();
        $scopeCol = $marketingScope ? $marketingScope['column'] : null;
        $scopeId = $marketingScope ? (int) $marketingScope['id'] : null;

        // Hitung total customer booking yang SUDAH DIVERIFIKASI (aktif di tabel customer) pada periode terpilih
        // Disinkronkan 1:1 dengan Penjualan Marketing dan Sumber Prospek berdasarkan tanggal_verif
        $bookingCustomerBulanIni = $this->queryBookingTerverifikasi(
            $isFilteredByDate,
            $startCarbon,
            $endCarbon,
            $targetLokasiIds,
            $marketingScope
        )->count();

        // Auto-reconciliation: Pastikan alur status progres konsumen selalu ngeflow sinkron dengan transaksi riil
        try {
            \App\Http\Controllers\PengajuanHoldController::ensureKantorMarketing();

            $bastCustIds = BAST::pluck('id_customer')->filter()->toArray();
            if (!empty($bastCustIds)) {
                Customer::whereIn('id', $bastCustIds)->where('id_status_progres', '!=', 5)->update(['id_status_progres' => 5]);
            }

            $akadCustIds = AkadDetail::where('status', 2)->pluck('id_customer')->filter()->toArray();
            if (!empty($akadCustIds)) {
                Customer::whereIn('id', $akadCustIds)
                    ->whereNotIn('id', $bastCustIds)
                    ->where('id_status_progres', '!=', 3)
                    ->update(['id_status_progres' => 3]);
            }

            $ppjbCustIds = PPJB::pluck('id_customer')->filter()->toArray();
            if (!empty($ppjbCustIds)) {
                Customer::whereIn('id', $ppjbCustIds)
                    ->whereNotIn('id', $bastCustIds)
                    ->whereNotIn('id', $akadCustIds)
                    ->where('id_status_progres', '!=', 6)
                    ->update(['id_status_progres' => 6]);
            }

            $sp3kCustIds = WawancaraSp3k::where('status', 1)
                ->join('wawancara', 'wawancara_sp3k.id_wawancara', '=', 'wawancara.id')
                ->pluck('wawancara.id_customer')
                ->filter()
                ->toArray();
            if (!empty($sp3kCustIds)) {
                Customer::whereIn('id', $sp3kCustIds)
                    ->whereNotIn('id', $bastCustIds)
                    ->whereNotIn('id', $akadCustIds)
                    ->whereNotIn('id', $ppjbCustIds)
                    ->where('id_status_progres', '!=', 4)
                    ->update(['id_status_progres' => 4]);
            }

            $wawancaraCustIds = Wawancara::where('status', 1)->pluck('id_customer')->filter()->toArray();
            if (!empty($wawancaraCustIds)) {
                Customer::whereIn('id', $wawancaraCustIds)
                    ->whereNotIn('id', $bastCustIds)
                    ->whereNotIn('id', $akadCustIds)
                    ->whereNotIn('id', $ppjbCustIds)
                    ->whereNotIn('id', $sp3kCustIds)
                    ->where('id_status_progres', '!=', 7)
                    ->update(['id_status_progres' => 7]);
            }

            $spprCustIds = SPPR::pluck('id_customer')->filter()->toArray();
            if (!empty($spprCustIds)) {
                Customer::whereIn('id', $spprCustIds)
                    ->whereNotIn('id', $bastCustIds)
                    ->whereNotIn('id', $akadCustIds)
                    ->whereNotIn('id', $ppjbCustIds)
                    ->whereNotIn('id', $sp3kCustIds)
                    ->whereNotIn('id', $wawancaraCustIds)
                    ->where('id_status_progres', '!=', 10)
                    ->update(['id_status_progres' => 10]);
            }
        } catch (\Throwable $e) {
            // Fallback aman
        }

        if ($isKomersil) {
            if (KavlingPeta::whereIn('id_lokasi', [1, 2])->count() < 105 || \App\Models\MasterSVG::whereIn('id_lokasi', [1, 2])->count() < 2) {
                app(\App\Services\KomersilDatabaseService::class)->seedAvanaHillsSiteplan();
            }
        }

        // Pipeline Akad: data akad di bulan yang berjalan (atau sesuai filter periode terpilih)
        // Gunakan id_status_progres = 3 & status detail_akad = 2 agar sinkron dengan menu Transaksi -> Akad Kredit
        if ($isFilteredByDate && $startCarbon && $endCarbon) {
            $startDateStr = $startCarbon->toDateString();
            $endDateStr = $endCarbon->toDateString();
            $akadPipelineCount = Customer::whereIn('id_lokasi', $targetLokasiIds)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('id_status_progres', 3)
                ->where('stt_arsip', 0)
                ->whereHas('akadDetail', function ($qd) use ($startDateStr, $endDateStr) {
                    $qd->where('status', 2)
                        ->whereHas('akad', function ($qa) use ($startDateStr, $endDateStr) {
                            $qa->whereBetween('tgl_akad', [$startDateStr, $endDateStr]);
                        });
                })
                ->count();
        } else {
            // Semua Waktu
            $akadPipelineCount = Customer::whereIn('id_lokasi', $targetLokasiIds)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('id_status_progres', 3)
                ->where('stt_arsip', 0)
                ->count();
        }

        $pendingHoldCount = PengajuanHold::whereIn('id_lokasi', $targetLokasiIds)
            ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
            ->where('stt_reg', '!=', 2)
            ->count();

        $pipelineCounts = [
            'booking' => $pendingHoldCount
                + Customer::whereIn('id_lokasi', $targetLokasiIds)
                    ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                    ->where('id_status_progres', 2)->where('stt_arsip', 0)->count(),
            'marketing' => Customer::whereIn('id_lokasi', $targetLokasiIds)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('id_status_progres', 11)->where('stt_arsip', 0)->count(),
            'sppr' => Customer::whereIn('id_lokasi', $targetLokasiIds)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('id_status_progres', 10)->where('stt_arsip', 0)->count(),
            'wawancara' => Customer::whereIn('id_lokasi', $targetLokasiIds)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('id_status_progres', 7)->where('stt_arsip', 0)->count(),
            'acc_bank' => Customer::whereIn('id_lokasi', $targetLokasiIds)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('id_status_progres', 4)->where('stt_arsip', 0)->count(),
            'ppjb' => Customer::whereIn('id_lokasi', $targetLokasiIds)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('id_status_progres', 6)->where('stt_arsip', 0)->count(),
            'akad' => $akadPipelineCount,
            'bast' => Customer::whereIn('id_lokasi', $targetLokasiIds)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('id_status_progres', 5)->where('stt_arsip', 0)->count(),
        ];

        $lokasisList = (clone $lokasiQuery)->orderBy('urutan')->orderBy('id')->get();
        $unifiedData = $this->getUnifiedProjectData($lokasisList, $conn, $isKomersil, $marketingScope);

        $totalUnit = $unifiedData['total_units'];
        $unitTerjual = $unifiedData['total_terjual'];
        $unitOnProses = $unifiedData['total_proses'];
        $unitReady = $unifiedData['total_sisa'];
        $projectStats = $unifiedData['stats'];
        $projectTotals = $unifiedData['totals'];
        $projectResumes = $unifiedData['resumes'];

        $piutangTotal = (int) DB::connection($conn)->table('piutang')->sum('sisa_bayar');
        $piutangCustomer = DB::connection($conn)->table('piutang')->where('sisa_bayar', '>', 0)->distinct('id_customer')->count('id_customer');
        $tagihanTempoCust = DB::connection($conn)->table('customer_tempo')->count();
        $tagihanTempoTotal = (int) DB::connection($conn)->table('customer_tempo')->sum('total_harga');

        $summaryMetrics = [
            'jumlah_project' => (clone $lokasiQuery)->count(),
            'total_unit' => $totalUnit,
            'unit_terjual' => $unitTerjual,
            'unit_ready' => $unitReady,
            'booking_customer_bulan_ini' => $bookingCustomerBulanIni,
            'nama_bulan_ini' => $now->translatedFormat('F Y'),
            'label_periode' => $labelPeriode,
            'periode_filter' => $periodeFilter,
            'filter_bulan' => $filterBulan,
            'filter_tahun' => $filterTahun,
            'custom_start' => $customStart,
            'custom_end' => $customEnd,
            'piutang' => $piutangTotal,
            'piutang_customer' => $piutangCustomer,
            'tagihan_tempo_customer' => $tagihanTempoCust,
            'tagihan_tempo_total' => $tagihanTempoTotal,
        ];

        // Marketing Stats: sinkron 1:1 dengan Booking Terverifikasi berdasarkan periode terpilih dan targetLokasiIds
        $marketingStatsBulan = $this->buildMarketingStats(
            $isFilteredByDate ? $startCarbon : null,
            $isFilteredByDate ? $endCarbon : null,
            $targetLokasiIds
        );

        $marketingStatsAll = $this->buildMarketingStats(null, null, $targetLokasiIds);

        $marketingStats = $marketingStatsBulan;

        $bankStats = BankKPR::orderBy('nama')
            ->get()
            ->map(function (BankKPR $bank) use ($scopeCol, $scopeId, $targetLokasiIds) {
                $custBankQuery = Customer::whereIn('id_lokasi', $targetLokasiIds)
                    ->where('id_bank_kpr', $bank->id)
                    ->where('stt_arsip', 0);
                if ($scopeCol !== null) {
                    $custBankQuery->where($scopeCol, $scopeId);
                }
                $custBankCount = $custBankQuery->count();

                if ($scopeCol !== null) {
                    $jumlah = $custBankCount;
                } else {
                    $wawancaraCount = WawancaraSp3k::where('status', 1)
                        ->where('id_bank_kpr', $bank->id)
                        ->count()
                        + Wawancara::where('id_bank_kpr', $bank->id)->count();

                    $jumlah = $custBankCount > 0 ? $custBankCount : $wawancaraCount;
                }

                return [
                    'id' => $bank->id,
                    'nama' => $bank->nama,
                    'jumlah' => $jumlah,
                    'persentase' => 0,
                ];
            })
            ->filter(function ($bank) {
                return $bank['jumlah'] > 0;
            });

        $totalBankUsage = $bankStats->sum('jumlah');

        $bankStats = $bankStats->map(function ($bank) use ($totalBankUsage) {
            $bank['persentase'] = $totalBankUsage > 0 ? round(($bank['jumlah'] / $totalBankUsage) * 100) : 0;
            return $bank;
        })
        ->sortByDesc('jumlah')
        ->values();

        $availableYears = Customer::whereNotNull('tanggal_verif')
            ->selectRaw('YEAR(tanggal_verif) as tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->map(fn ($y) => (int) $y)
            ->filter(fn ($y) => $y > 2000)
            ->values();

        if ($availableYears->isEmpty()) {
            $availableYears = collect([2026, 2025, 2024]);
        }

        $availableMonths = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $currentYear = Carbon::now('Asia/Jakarta')->year;

        // Sinkronkan default Tahun, Tahun Pembanding, dan Bulan Sumber Prospek dengan Filter Periode atas
        $sumberTahun = (int) $now->year;
        $sumberBulan = 'semua';
        if ($periodeFilter === 'bulan_ini') {
            $sumberTahun = (int) $now->year;
            $sumberBulan = (string) $now->month;
        } elseif ($periodeFilter === 'bulan_kemarin') {
            $sub = $now->copy()->subMonth();
            $sumberTahun = (int) $sub->year;
            $sumberBulan = (string) $sub->month;
        } elseif ($periodeFilter === 'pilih_bulan') {
            $sumberTahun = (int) $filterTahun;
            $sumberBulan = (string) $filterBulan;
        } elseif ($periodeFilter === 'custom' && $startCarbon && $endCarbon) {
            $sumberTahun = (int) $startCarbon->year;
            if ($startCarbon->year === $endCarbon->year && $startCarbon->month === $endCarbon->month) {
                $sumberBulan = (string) $startCarbon->month;
            }
        }
        $sumberCompareTahun = $sumberTahun - 1;

        $availableSumberYears = $availableYears
            ->merge([$sumberTahun, $sumberCompareTahun])
            ->unique()
            ->sortDesc()
            ->values();

        $sumberReport = $this->buildSumberProspekReport($sumberTahun, $sumberCompareTahun, $marketingScope);
        $sumberMatrix = $sumberReport['sumberMatrix'];
        $monthlyTotals = $sumberReport['monthlyTotals'];
        $yoySummary = $sumberReport['yoySummary'];

        $execCharts = $this->buildExecutiveCharts(
            $conn,
            $targetLokasiIds,
            $lokasisList,
            $now,
            $isFilteredByDate,
            $startCarbon,
            $endCarbon,
            $pipelineCounts,
            $projectResumes,
            (int) $totalUnit,
            (int) $unitTerjual,
            (int) $unitOnProses,
            (int) $unitReady,
            (int) $bookingCustomerBulanIni,
            $marketingScope
        );
        $bookingVsAkadChart = $execCharts['bookingVsAkadChart'];
        $projectTrendChart = $execCharts['projectTrendChart'];
        $unitProgressSummary = $execCharts['unitProgressSummary'];
        $tindakLanjutItems = $execCharts['tindakLanjutItems'];
        $pipelineDonutChart = $execCharts['pipelineDonutChart'];

        $marketingPerformance = null;
        if ($marketingScope !== null) {
            $totalVerifAll = Customer::whereIn('id_lokasi', $targetLokasiIds)
                ->where('stt_arsip', 0)
                ->where($scopeCol, $scopeId)
                ->count();
            $totalKonsumenAll = $totalVerifAll + $pendingHoldCount;

            $prosesStatuses = [1, 2, 4, 6, 7, 8, 10, 11];
            $sedangProsesAll = $pendingHoldCount + Customer::whereIn('id_lokasi', $targetLokasiIds)
                ->where('stt_arsip', 0)
                ->where($scopeCol, $scopeId)
                ->whereIn('id_status_progres', $prosesStatuses)
                ->count();

            $sedangProsesPeriodeQ = Customer::whereIn('id_lokasi', $targetLokasiIds)
                ->where('stt_arsip', 0)
                ->where($scopeCol, $scopeId)
                ->whereIn('id_status_progres', $prosesStatuses);
            $holdPeriodeQ = PengajuanHold::whereIn('id_lokasi', $targetLokasiIds)
                ->where('stt_reg', '!=', 2)
                ->where($scopeCol, $scopeId);
            if ($isFilteredByDate && $startCarbon && $endCarbon) {
                $sedangProsesPeriodeQ->whereBetween('tanggal_verif', [$startCarbon->copy()->startOfDay(), $endCarbon->copy()->endOfDay()]);
                $holdPeriodeQ->whereBetween('tgl_booking', [$startCarbon->toDateString(), $endCarbon->toDateString()]);
            }
            $sedangProsesPeriode = $holdPeriodeQ->count() + $sedangProsesPeriodeQ->count();

            $sudahAkadAll = Customer::whereIn('id_lokasi', $targetLokasiIds)
                ->where('stt_arsip', 0)
                ->where($scopeCol, $scopeId)
                ->whereIn('id_status_progres', [3, 5])
                ->count();
            $sudahAkadPeriode = $akadPipelineCount;

            $belumVerifAll = (int) ($pipelineCounts['booking'] ?? 0);
            $pctAkadAll = $totalKonsumenAll > 0 ? round(($sudahAkadAll / $totalKonsumenAll) * 100, 1) : 0;
            $pctProsesAll = $totalKonsumenAll > 0 ? round(($sedangProsesAll / $totalKonsumenAll) * 100, 1) : 0;
            $pctBelumVerifAll = $totalKonsumenAll > 0 ? max(0, round(100 - $pctAkadAll - $pctProsesAll, 1)) : 0;

            $custListQ = Customer::with(['lokasi', 'kavling', 'progres'])
                ->whereIn('id_lokasi', $targetLokasiIds)
                ->where('stt_arsip', 0)
                ->where($scopeCol, $scopeId);
            if ($isFilteredByDate && $startCarbon && $endCarbon) {
                $custListQ->whereBetween('tanggal_verif', [$startCarbon->copy()->startOfDay(), $endCarbon->copy()->endOfDay()]);
            }
            $custRows = $custListQ->orderByDesc('tanggal_verif')->orderByDesc('id')->limit(50)->get()->map(function ($c) {
                $progId = (int) ($c->id_status_progres ?? 0);
                $group = in_array($progId, [3, 5]) ? 'akad' : ($progId === 2 ? 'belum_verif' : 'proses');
                return [
                    'nama' => $c->nama_lengkap,
                    'no_telp' => $c->no_telp ?: '-',
                    'lokasi' => $c->lokasi->nama_singkat ?: ($c->lokasi->nama_kavling ?? '-'),
                    'blok' => $c->kavling->kode_kavling ?? '-',
                    'jenis' => strtoupper((string) ($c->jenis_pembelian ?: '-')),
                    'tanggal' => $c->tanggal_verif ? Carbon::parse($c->tanggal_verif)->translatedFormat('d M Y') : '-',
                    'status_label' => $c->progres->status_progres ?? 'PROSES',
                    'status_group' => $group,
                    'sumber' => $c->sumber_prospek ?: '-',
                ];
            });

            $holdRowsQ = PengajuanHold::with(['lokasi', 'kavling'])
                ->whereIn('id_lokasi', $targetLokasiIds)
                ->where('stt_reg', '!=', 2)
                ->where($scopeCol, $scopeId);
            if ($isFilteredByDate && $startCarbon && $endCarbon) {
                $holdRowsQ->whereBetween('tgl_booking', [$startCarbon->toDateString(), $endCarbon->toDateString()]);
            }
            $holdRows = $holdRowsQ->orderByDesc('tgl_booking')->orderByDesc('id')->limit(20)->get()->map(function ($h) {
                return [
                    'nama' => $h->nama_lengkap ?: ($h->nama_customer ?? '-'),
                    'no_telp' => $h->no_telp ?: '-',
                    'lokasi' => $h->lokasi->nama_singkat ?: ($h->lokasi->nama_kavling ?? '-'),
                    'blok' => $h->kavling->kode_kavling ?? '-',
                    'jenis' => strtoupper((string) ($h->jenis_pembelian ?: 'KPR')),
                    'tanggal' => $h->tgl_booking ? Carbon::parse($h->tgl_booking)->translatedFormat('d M Y') : '-',
                    'status_label' => 'BELUM VERIFIKASI',
                    'status_group' => 'belum_verif',
                    'sumber' => $h->sumber_prospek ?: '-',
                ];
            });

            $konsumenList = $holdRows->concat($custRows)->values();

            $marketingPerformance = [
                'total_konsumen_all' => $totalKonsumenAll,
                'total_verif_all' => $totalVerifAll,
                'total_verif_periode' => $bookingCustomerBulanIni,
                'sedang_proses_all' => $sedangProsesAll,
                'sedang_proses_periode' => $sedangProsesPeriode,
                'sudah_akad_all' => $sudahAkadAll,
                'sudah_akad_periode' => $sudahAkadPeriode,
                'belum_verif_all' => $belumVerifAll,
                'pct_akad_all' => $pctAkadAll,
                'pct_proses_all' => $pctProsesAll,
                'pct_belum_verif_all' => $pctBelumVerifAll,
                'konsumen_list' => $konsumenList,
            ];
        }

        return view('admin.beranda.index', compact(
            'username',
            'pipelineCounts',
            'summaryMetrics',
            'projectStats',
            'projectTotals',
            'marketingStats',
            'marketingStatsBulan',
            'marketingStatsAll',
            'bankStats',
            'availableYears',
            'availableMonths',
            'currentYear',
            'projectResumes',
            'sumberMatrix',
            'monthlyTotals',
            'yoySummary',
            'sumberTahun',
            'sumberCompareTahun',
            'sumberBulan',
            'availableSumberYears',
            'bookingVsAkadChart',
            'projectTrendChart',
            'unitProgressSummary',
            'tindakLanjutItems',
            'pipelineDonutChart',
            'marketingScope',
            'marketingPerformance'
        ));
    }

    public function getChartData(Request $request)
    {
        $tahun = (int) $request->input('tahun', Carbon::now('Asia/Jakarta')->year);
        $status = $request->input('status', 'semua');
        $scope = self::resolveAuthScope();
        $scopeCol = $scope ? $scope['column'] : null;
        $scopeId = $scope ? (int) $scope['id'] : null;
        $targetLokasiIds = $this->getTargetLokasiIds();

        $months = collect(range(1, 12))->map(function ($month) use ($tahun, $status, $scopeCol, $scopeId, $targetLokasiIds) {
            $monthName = Carbon::create($tahun, $month, 1)->translatedFormat('M');

            if ($status === 'semua' || $status === 'booking') {
                if ($scopeCol !== null) {
                    $count = Customer::whereIn('id_lokasi', $targetLokasiIds)
                        ->where('stt_arsip', 0)
                        ->where($scopeCol, $scopeId)
                        ->whereYear('tanggal_verif', $tahun)
                        ->whereMonth('tanggal_verif', $month)
                        ->count();
                } else {
                    // Diambil dari Form Booking (pengajuan_hold) berdasarkan tgl_booking
                    $count = PengajuanHold::where('stt_reg', '!=', 2)
                        ->whereYear('tgl_booking', $tahun)
                        ->whereMonth('tgl_booking', $month)
                        ->count();
                }
            } else {
                $statusMap = [
                    'marketing' => 11,
                    'sppr' => 10,
                    'wawancara' => 7,
                    'sp3k' => 4,
                    'akad' => 3,
                    'bast' => 5,
                ];
                $count = Customer::whereIn('id_lokasi', $targetLokasiIds)
                    ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                    ->whereYear('tanggal_verif', $tahun)
                    ->whereMonth('tanggal_verif', $month)
                    ->where('stt_arsip', 0)
                    ->where('id_status_progres', $statusMap[$status] ?? 0)
                    ->count();
            }

            return [
                'month' => $monthName,
                'count' => $count,
            ];
        });

        return response()->json([
            'labels' => $months->pluck('month')->toArray(),
            'data' => $months->pluck('count')->toArray(),
        ]);
    }

    public function detailGrafik(Request $request)
    {
        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');
        $status = $request->input('status', 'semua');

        $statusMap = [
            'marketing' => 11,
            'sppr' => 10,
            'wawancara' => 7,
            'sp3k' => 4,
            'akad' => 3,
            'bast' => 5,
        ];

        $namaBulan = Carbon::create($tahun, $bulan, 1)->translatedFormat('F');
        $namaStatus = $status === 'semua' ? 'Semua Status' : ucfirst($status);

        $judul = "Data Penjualan Bulan $namaBulan Tahun $tahun Status $namaStatus";

        return view('admin.beranda.detail_grafik', compact('judul', 'tahun', 'bulan', 'status', 'statusMap'));
    }

    public function detailGrafikData(Request $request)
    {
        $tahun = $request->input('tahun');
        $bulan = $request->input('bulan');
        $status = $request->input('status', 'semua');
        $scope = self::resolveAuthScope();
        $scopeCol = $scope ? $scope['column'] : null;
        $scopeId = $scope ? (int) $scope['id'] : null;

        $data = Customer::with(['marketing', 'lokasi', 'kavling', 'progres'])
            ->where('stt_arsip', 0)
            ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
            ->whereYear('tanggal_verif', $tahun)
            ->whereMonth('tanggal_verif', $bulan);

        if ($status !== 'semua') {
            $statusMap = [
                'marketing' => 11,
                'sppr' => 10,
                'wawancara' => 7,
                'sp3k' => 4,
                'akad' => 3,
                'bast' => 5,
            ];
            $data->where('id_status_progres', $statusMap[$status] ?? 0);
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('tgl_terima', function ($row) {
                $tgl = $row->tanggal_verif ? Carbon::parse($row->tanggal_verif)->translatedFormat('d F Y') : '-';
                $kode = $row->kode_customer ? '<strong>' . $row->kode_customer . '</strong>' : '';
                $jenisPembelian = $row->jenis_pembelian
                    ? '<div><small><strong>' . strtoupper($row->jenis_pembelian) . '</strong></small></div>'
                    : '';
                return "$tgl<br>$kode<br>$jenisPembelian";
            })
            ->editColumn('id_marketing', function ($row) {
                return $row->marketing->nama_marketing ?? '-';
            })
            ->editColumn('id_lokasi', function ($row) {
                $namaLokasi = $row->lokasi->nama_kavling ?? '-';
                $kodeKavling = $row->kavling->kode_kavling ?? '-';
                return '<strong>' . $namaLokasi . '</strong><br> ' . $kodeKavling;
            })
            ->editColumn('id_status_progres', function ($row) {
                $status = $row->progres->status_progres ?? '-';
                $badgeColors = [
                    'BOOKING FEE' => 'warning',
                    'PROSES BANK' => 'secondary',
                    'SP3K' => 'success',
                    'AKAD' => 'info',
                    'SERAH TERIMA' => 'dark',
                ];
                if (array_key_exists($status, $badgeColors)) {
                    $statusDisplay = '<span class="badge bg-' . $badgeColors[$status] . '">' . $status . '</span>';
                } else {
                    $statusDisplay = $status;
                }
                return $statusDisplay;
            })
            ->editColumn('nama_lengkap', function ($row) {
                $nama = '<strong>' . $row->nama_lengkap . '</strong>';
                $wa = $row->no_telp ?? '-';
                $ktp = $row->nik ? '<span class="badge bg-info">NIK: ' . $row->nik . '</span>' : '';
                return "$nama<br>$wa<br>$ktp";
            })
            ->rawColumns(['tgl_terima', 'id_marketing', 'id_lokasi', 'id_status_progres', 'nama_lengkap'])
            ->make(true);
    }

    public function getSumberProspekData(Request $request)
    {
        $nowYear = (int) Carbon::now('Asia/Jakarta')->year;
        $tahun = (int) $request->input('tahun', $nowYear);
        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = $nowYear;
        }
        $compareTahun = (int) $request->input('compare_tahun', $tahun - 1);
        if ($compareTahun < 2000 || $compareTahun > 2100) {
            $compareTahun = $tahun - 1;
        }
        $filterBulan = $request->input('bulan', 'semua');
        $scope = self::resolveAuthScope();

        $report = $this->buildSumberProspekReport($tahun, $compareTahun, $scope);
        $sumberMatrix = $report['sumberMatrix'];

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $monthKeys = [
            1 => 'jan', 2 => 'feb', 3 => 'mar', 4 => 'apr',
            5 => 'mei', 6 => 'jun', 7 => 'jul', 8 => 'aug',
            9 => 'sep', 10 => 'okt', 11 => 'nov', 12 => 'des',
        ];

        $labels = [];
        $values = [];

        if ($filterBulan !== 'semua' && isset($monthKeys[(int)$filterBulan])) {
            $mKey = $monthKeys[(int)$filterBulan];
            $monthName = $monthNames[(int)$filterBulan];
            $periodeLabel = "Bulan $monthName $tahun";

            $temp = [];
            foreach ($sumberMatrix as $src => $data) {
                $temp[$src] = $data[$mKey] ?? 0;
            }
            arsort($temp);
            $labels = array_keys($temp);
            $values = array_values($temp);
        } else {
            $periodeLabel = "Tahun $tahun (Semua Bulan)";
            $temp = [];
            foreach ($sumberMatrix as $src => $data) {
                $temp[$src] = $data['y_main'] ?? 0;
            }
            arsort($temp);
            $labels = array_keys($temp);
            $values = array_values($temp);
        }

        $total = array_sum($values);
        $topSource = '-';
        if ($total > 0 && count($labels) > 0 && $values[0] > 0) {
            $topSource = $labels[0] . ' (' . $values[0] . ' unit)';
        }

        return response()->json([
            'labels'         => $labels,
            'data'           => $values,
            'combined'       => $values,
            'total'          => $total,
            'top_source'     => $topSource,
            'periode_label'  => $periodeLabel,
            'filter_bln'     => $filterBulan,
            'tahun'          => $tahun,
            'compare_tahun'  => $compareTahun,
            'matrix'         => $sumberMatrix,
            'monthly_totals' => $report['monthlyTotals'],
            'yoy_summary'    => $report['yoySummary'],
        ]);
    }

    private function buildSumberProspekReport(int $tahun, int $compareTahun, ?array $scope = null): array
    {
        $sumberMatrix = $this->getSumberProspekMatrix($tahun, $compareTahun, $scope);

        $monthKeys = [
            1 => 'jan', 2 => 'feb', 3 => 'mar', 4 => 'apr',
            5 => 'mei', 6 => 'jun', 7 => 'jul', 8 => 'aug',
            9 => 'sep', 10 => 'okt', 11 => 'nov', 12 => 'des',
        ];

        $monthlyTotals = [];
        foreach ($monthKeys as $mNum => $mKey) {
            $sum = 0;
            foreach ($sumberMatrix as $item) {
                $sum += ($item[$mKey] ?? 0);
            }
            $monthlyTotals[$mNum] = $sum;
        }

        $totalCompare = 0;
        $totalMain = 0;
        foreach ($sumberMatrix as $item) {
            $totalCompare += ($item['y_compare'] ?? 0);
            $totalMain += ($item['y_main'] ?? 0);
        }

        $growth = $totalMain - $totalCompare;
        $growthPct = $totalCompare > 0
            ? round(($growth / $totalCompare) * 100, 1)
            : ($totalMain > 0 ? 100.0 : 0.0);
        $growthRata = round($growth / 12, 1);

        $yoySummary = [
            'tahun'         => $tahun,
            'compare_tahun' => $compareTahun,
            'total_main'    => $totalMain,
            'total_compare' => $totalCompare,
            'rata_main'     => round($totalMain / 12, 1),
            'total_2025'    => $totalCompare,
            'total_2026'    => $totalMain,
            'growth'        => $growth,
            'growth_pct'    => $growthPct,
            'growth_rata'   => $growthRata,
            'rata_2026'     => round($totalMain / 12, 1),
        ];

        return compact('tahun', 'compareTahun', 'sumberMatrix', 'monthlyTotals', 'yoySummary');
    }

    private function getSumberProspekMatrix(?int $tahun = null, ?int $compareTahun = null, ?array $scope = null)
    {
        $tahun = $tahun ?? (int) Carbon::now('Asia/Jakarta')->year;
        $compareTahun = $compareTahun ?? ($tahun - 1);

        $channels = ['Iklan Kantor', 'Market Place FB', 'Freelance', 'Kanvasing', 'Sosmed Pribadi', 'Sosmed Kantor', 'Referensi', 'WIC'];
        $base = [];
        $monthKeys = [
            1 => 'jan', 2 => 'feb', 3 => 'mar', 4 => 'apr',
            5 => 'mei', 6 => 'jun', 7 => 'jul', 8 => 'aug',
            9 => 'sep', 10 => 'okt', 11 => 'nov', 12 => 'des',
        ];

        foreach ($channels as $ch) {
            $base[$ch] = [
                'jan' => 0, 'feb' => 0, 'mar' => 0, 'apr' => 0,
                'mei' => 0, 'jun' => 0, 'jul' => 0, 'aug' => 0,
                'sep' => 0, 'okt' => 0, 'nov' => 0, 'des' => 0,
                'y_compare' => 0, 'y_main' => 0,
                'y2025' => 0, 'y2026' => 0, 'rata_rata' => 0.0, 'growth' => 0, 'growth_rata' => 0.0
            ];
        }

        $normalizeChannel = function ($raw) use ($channels) {
            if (empty($raw)) return 'Referensi';
            $c = strtolower(trim($raw));

            if (str_contains($c, 'iklan kantor') || $c === 'iklan') return 'Iklan Kantor';
            if (str_contains($c, 'market place') || str_contains($c, 'marketplace') || str_contains($c, 'fb') || str_contains($c, 'face')) return 'Market Place FB';
            if (str_contains($c, 'freelan') || str_contains($c, 'freelac') || str_contains($c, 'agen')) return 'Freelance';
            if (str_contains($c, 'kanvas') || str_contains($c, 'canvas') || str_contains($c, 'flyer') || str_contains($c, 'sebar')) return 'Kanvasing';
            if (str_contains($c, 'sosmed kantor') || str_contains($c, 'ig kantor') || str_contains($c, 'tiktok kantor')) return 'Sosmed Kantor';
            if (str_contains($c, 'sosmed') || str_contains($c, 'instagram') || str_contains($c, 'ig') || str_contains($c, 'tiktok') || str_contains($c, 'wa')) return 'Sosmed Pribadi';
            if (str_contains($c, 'wic') || str_contains($c, 'walk') || str_contains($c, 'grand opening') || str_contains($c, 'lokasi')) return 'WIC';
            if (str_contains($c, 'refer') || str_contains($c, 'refr') || str_contains($c, 'teman') || str_contains($c, 'keluarga') || str_contains($c, 'konsumen')) return 'Referensi';

            foreach ($channels as $ch) {
                if (strcasecmp($ch, $raw) === 0) return $ch;
            }

            return 'Referensi';
        };

        try {
            $targetLokasiIds = $this->getTargetLokasiIds();

            // 1. Data Customer Terverifikasi Tahun Utama ($tahun)
            $customersMain = Customer::whereIn('id_lokasi', $targetLokasiIds)
                ->where('stt_arsip', 0)
                ->when($scope !== null, fn ($q) => $q->where($scope['column'], (int) $scope['id']))
                ->whereYear('tanggal_verif', $tahun)
                ->get(['sumber_prospek', 'tanggal_verif', 'id']);

            foreach ($customersMain as $row) {
                $matchedKey = $normalizeChannel($row->sumber_prospek ?? '');
                $bln = $row->tanggal_verif ? (int) Carbon::parse($row->tanggal_verif)->month : (int) Carbon::now('Asia/Jakarta')->month;
                $mKey = $monthKeys[$bln] ?? null;
                if ($mKey && isset($base[$matchedKey])) {
                    $base[$matchedKey][$mKey]++;
                }
            }

            // 2. Data Tahun Pembanding ($compareTahun)
            $customersCompare = Customer::whereIn('id_lokasi', $targetLokasiIds)
                ->where('stt_arsip', 0)
                ->when($scope !== null, fn ($q) => $q->where($scope['column'], (int) $scope['id']))
                ->whereYear('tanggal_verif', $compareTahun)
                ->get(['sumber_prospek']);

            foreach ($customersCompare as $row) {
                $matchedKey = $normalizeChannel($row->sumber_prospek ?? '');
                if (isset($base[$matchedKey])) {
                    $base[$matchedKey]['y_compare']++;
                }
            }

            // 3. Kalkulasi Total Tahun Utama, Rata-rata, dan Growth YoY
            foreach ($base as $k => &$item) {
                $sumMain = 0;
                for ($m = 1; $m <= 12; $m++) {
                    $sumMain += $item[$monthKeys[$m]];
                }
                $item['y_main'] = $sumMain;
                $item['y2026'] = $sumMain;
                $item['y2025'] = $item['y_compare'];
                $item['rata_rata'] = round($sumMain / 12, 1);
                $item['growth'] = $sumMain - $item['y_compare'];
                $item['growth_rata'] = round($item['growth'] / 12, 1);
            }
            unset($item);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error getSumberProspekMatrix: ' . $e->getMessage());
        }

        return $base;
    }

    private function getTargetLokasiIds(): array
    {
        $isKomersil = session('app_type') === 'komersil';
        $conn = $isKomersil ? 'mysql_komersil' : 'mysql_subsidi';
        $lokasiQuery = DB::connection($conn)->table('lokasi_kavling')->whereIn('stt_tampil', [1, 3]);
        if ($isKomersil) {
            $lokasiQuery->whereIn('id', [1, 2]);
        } else {
            $lokasiQuery->whereNotIn('nama_kavling', ['The Ammaia Hills', 'Avana Hills']);
        }

        return $lokasiQuery->pluck('id')->toArray();
    }

    private function buildMarketingStats(?Carbon $startCarbon, ?Carbon $endCarbon, array $targetLokasiIds)
    {
        $baseQuery = Customer::whereIn('id_lokasi', $targetLokasiIds)
            ->where('stt_arsip', 0);

        if ($startCarbon && $endCarbon) {
            $baseQuery->whereBetween('tanggal_verif', [
                $startCarbon->copy()->startOfDay(),
                $endCarbon->copy()->endOfDay(),
            ]);
        }

        $countsByMarketing = (clone $baseQuery)
            ->selectRaw('COALESCE(id_marketing, 0) as mkt_id, COUNT(*) as total')
            ->groupBy('mkt_id')
            ->pluck('total', 'mkt_id')
            ->toArray();

        $activeIds = MarketingOffline::where('status', 1)->pluck('id')->toArray();
        $usedIds = array_filter(array_keys($countsByMarketing), fn ($id) => (int) $id > 0);
        $allIds = array_values(array_unique(array_merge($activeIds, $usedIds)));

        $marketings = MarketingOffline::whereIn('id', $allIds)
            ->orderBy('nama_marketing')
            ->get();

        $stats = $marketings->map(function (MarketingOffline $marketing) use ($countsByMarketing) {
            return [
                'id' => $marketing->id,
                'nama' => $marketing->nama_marketing,
                'kode' => $marketing->kode_marketing ?: '-',
                'inisial' => mb_substr($marketing->nama_marketing, 0, 1),
                'jumlah' => (int) ($countsByMarketing[$marketing->id] ?? 0),
                'url' => route('beranda.detail-customer-marketing', $marketing->id),
            ];
        });

        $nonMktCount = (int) ($countsByMarketing[0] ?? 0);
        if ($nonMktCount > 0) {
            $stats->push([
                'id' => 0,
                'nama' => 'Non Marketing / Kantor',
                'kode' => 'KTR',
                'inisial' => 'K',
                'jumlah' => $nonMktCount,
                'url' => route('customer.index'),
            ]);
        }

        return $stats->sortByDesc('jumlah')->values();
    }

    public function getMarketingStats(Request $request)
    {
        $filterType = $request->input('filter_type', 'bulan'); // 'bulan', 'semua', 'custom_date', 'custom_month'
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $startMonth = (int) $request->input('start_month');
        $startYear = (int) $request->input('start_year');
        $endMonth = (int) $request->input('end_month');
        $endYear = (int) $request->input('end_year');

        $now = Carbon::now('Asia/Jakarta');
        $start = null;
        $end = null;

        if ($filterType === 'bulan') {
            $start = $now->copy()->startOfMonth();
            $end = $now->copy()->endOfMonth();
        } elseif ($filterType === 'custom_date' && $startDate && $endDate) {
            $start = Carbon::parse($startDate, 'Asia/Jakarta')->startOfDay();
            $end = Carbon::parse($endDate, 'Asia/Jakarta')->endOfDay();
        } elseif ($filterType === 'custom_month' && $startMonth && $startYear && $endMonth && $endYear) {
            $start = Carbon::create($startYear, $startMonth, 1, 0, 0, 0, 'Asia/Jakarta')->startOfMonth();
            $end = Carbon::create($endYear, $endMonth, 1, 23, 59, 59, 'Asia/Jakarta')->endOfMonth();
        }

        $stats = $this->buildMarketingStats($start, $end, $this->getTargetLokasiIds());

        return response()->json([
            'status' => 'success',
            'filter_type' => $filterType,
            'data' => $stats,
        ]);
    }

    private function getUnifiedProjectData($lokasis, $conn, $isKomersil, ?array $scope = null)
    {
        $resumes = [];
        $stats = collect();
        $totalAllUnits = 0;
        $totalAllTerjual = 0;
        $totalAllAkad = 0;
        $totalAllCash = 0;
        $totalAllProses = 0;
        $totalAllFisik = 0;
        $totalAllSisa = 0;

        $allProsesItems = [
            'SP3K' => ['unit' => 0, 'fisik' => 0, 'icon' => 'fa-file-invoice', 'color' => '#8b5cf6'],
            'Proses Bank' => ['unit' => 0, 'fisik' => 0, 'icon' => 'fa-building-columns', 'color' => '#f97316'],
            'Admin' => ['unit' => 0, 'fisik' => 0, 'icon' => 'fa-user-tie', 'color' => '#06b6d4'],
            'Marketing' => ['unit' => 0, 'fisik' => 0, 'icon' => 'fa-bullhorn', 'color' => '#3b82f6'],
            'Belum Terjual (Rumah Dibangun)' => ['unit' => 0, 'fisik' => 0, 'icon' => 'fa-home', 'color' => '#ec4899'],
        ];

        foreach ($lokasis as $lokasi) {
            $lokasiId = $lokasi->id;
            $totalUnit = DB::connection($conn)->table('kavling_peta')->where('id_lokasi', $lokasiId)->count();

            $scopeCol = $scope ? $scope['column'] : null;
            $scopeId = $scope ? (int) $scope['id'] : null;

            // 1. Realisasi Terjual: Akad Kredit (id_status_progres = 3) dan Cash Lunas
            $akad = DB::connection($conn)->table('customer')
                ->where('id_lokasi', $lokasiId)
                ->where('stt_arsip', 0)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('id_status_progres', 3)
                ->count();

            $cash = DB::connection($conn)->table('customer')
                ->where('id_lokasi', $lokasiId)
                ->where('stt_arsip', 0)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('jenis_pembelian', 'Cash')
                ->where('id_status_progres', '!=', 3)
                ->count();

            $terjual = $akad + $cash;

            // 2. Alur Proses
            $booking = DB::connection($conn)->table('pengajuan_hold')
                ->where('id_lokasi', $lokasiId)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('stt_reg', '!=', 2)
                ->count()
                + DB::connection($conn)->table('customer')
                ->where('id_lokasi', $lokasiId)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('id_status_progres', 2)
                ->where('stt_arsip', 0)
                ->count();

            $marketing = DB::connection($conn)->table('customer')
                ->where('id_lokasi', $lokasiId)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('id_status_progres', 11)
                ->where('stt_arsip', 0)
                ->count();

            $sppr = DB::connection($conn)->table('customer')
                ->where('id_lokasi', $lokasiId)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('stt_arsip', 0)
                ->whereIn('id_status_progres', [1, 10])
                ->count();

            $wawancara = DB::connection($conn)->table('customer')
                ->where('id_lokasi', $lokasiId)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('stt_arsip', 0)
                ->whereIn('id_status_progres', [7, 8])
                ->count();

            $accBank = DB::connection($conn)->table('customer')
                ->where('id_lokasi', $lokasiId)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('stt_arsip', 0)
                ->where('id_status_progres', 4)
                ->count();

            $ppjb = DB::connection($conn)->table('customer')
                ->where('id_lokasi', $lokasiId)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('stt_arsip', 0)
                ->where('id_status_progres', 6)
                ->count();

            $bast = DB::connection($conn)->table('customer')
                ->where('id_lokasi', $lokasiId)
                ->when($scopeCol !== null, fn ($q) => $q->where($scopeCol, $scopeId))
                ->where('stt_arsip', 0)
                ->where('id_status_progres', 5)
                ->count();

            $onProses = $accBank + $wawancara + $sppr + $marketing + $booking + $ppjb;

            // 3. Sisa Unit Ready
            $sisaUnit = max(0, $totalUnit - $terjual - $onProses);

            $pctTerjual = $totalUnit > 0 ? round(($terjual / $totalUnit) * 100, 1) : 0;
            $pctProses = $totalUnit > 0 ? round(($onProses / $totalUnit) * 100, 1) : 0;
            $pctSisa = $totalUnit > 0 ? max(0, round(100 - $pctTerjual - $pctProses, 1)) : 0;

            // 4. Kesiapan Fisik (80% - 100%)
            $fSP3K = $accBank;
            $fBank = $wawancara;
            $fAdmin = 0;
            $fMkt = 0;
            $fBelum = 0;
            $totalFisik = $fSP3K + $fBank + $fAdmin + $fMkt + $fBelum;

            $prosesItems = [
                ['label' => 'SP3K', 'unit' => $accBank, 'fisik' => $fSP3K, 'icon' => 'fa-file-invoice', 'color' => '#8b5cf6'],
                ['label' => 'Proses Bank', 'unit' => $wawancara, 'fisik' => $fBank, 'icon' => 'fa-building-columns', 'color' => '#f97316'],
                ['label' => 'Admin', 'unit' => $sppr, 'fisik' => $fAdmin, 'icon' => 'fa-user-tie', 'color' => '#06b6d4'],
                ['label' => 'Marketing', 'unit' => ($marketing + $booking), 'fisik' => $fMkt, 'icon' => 'fa-bullhorn', 'color' => '#3b82f6'],
                ['label' => 'Belum Terjual (Rumah Dibangun)', 'unit' => $fBelum, 'fisik' => $fBelum, 'icon' => 'fa-home', 'color' => '#ec4899'],
            ];

            $resumes['lok_' . $lokasiId] = [
                'id' => $lokasiId,
                'nama' => $lokasi->nama_kavling,
                'short_name' => $lokasi->nama_singkat ?: $lokasi->nama_kavling,
                'badge' => $lokasi->nama_singkat ?: ($isKomersil ? 'Komersil' : 'Subsidi'),
                'total_unit' => $totalUnit,
                'total_terjual' => $terjual,
                'persentase_terjual' => $pctTerjual,
                'kpr_akad' => $akad,
                'terjual_cash' => $cash,
                'on_proses' => $onProses,
                'persentase_proses' => $pctProses,
                'sisa_unit' => $sisaUnit,
                'persentase_sisa' => $pctSisa,
                'proses_items' => $prosesItems,
                'total_unit_proses' => $onProses,
                'total_fisik_proses' => $totalFisik,
                'catatan' => 'Unit siap dipasarkan / booking',
            ];

            $stats->push([
                'id' => $lokasiId,
                'nama' => $lokasi->nama_kavling,
                'kode' => $lokasi->nama_singkat,
                'total_unit' => $totalUnit,
                'booking' => $booking,
                'marketing' => $marketing,
                'sppr' => $sppr,
                'wawancara' => $wawancara,
                'acc_bank' => $accBank,
                'ppjb' => $ppjb,
                'akad' => $akad,
                'bast' => $bast,
                'terjual' => $terjual,
            ]);

            $totalAllUnits += $totalUnit;
            $totalAllTerjual += $terjual;
            $totalAllAkad += $akad;
            $totalAllCash += $cash;
            $totalAllProses += $onProses;
            $totalAllFisik += $totalFisik;
            $totalAllSisa += $sisaUnit;

            $allProsesItems['SP3K']['unit'] += $accBank;
            $allProsesItems['SP3K']['fisik'] += $fSP3K;
            $allProsesItems['Proses Bank']['unit'] += $wawancara;
            $allProsesItems['Proses Bank']['fisik'] += $fBank;
            $allProsesItems['Admin']['unit'] += $sppr;
            $allProsesItems['Admin']['fisik'] += $fAdmin;
            $allProsesItems['Marketing']['unit'] += ($marketing + $booking);
            $allProsesItems['Marketing']['fisik'] += $fMkt;
            $allProsesItems['Belum Terjual (Rumah Dibangun)']['unit'] += $fBelum;
            $allProsesItems['Belum Terjual (Rumah Dibangun)']['fisik'] += $fBelum;
        }

        $allProsesList = [];
        foreach ($allProsesItems as $lbl => $item) {
            $allProsesList[] = [
                'label' => $lbl,
                'unit' => $item['unit'],
                'fisik' => $item['fisik'],
                'icon' => $item['icon'],
                'color' => $item['color'],
            ];
        }

        $allPctTerjual = $totalAllUnits > 0 ? round(($totalAllTerjual / $totalAllUnits) * 100, 1) : 0;
        $allPctProses = $totalAllUnits > 0 ? round(($totalAllProses / $totalAllUnits) * 100, 1) : 0;
        $allPctSisa = $totalAllUnits > 0 ? max(0, round(100 - $allPctTerjual - $allPctProses, 1)) : 0;

        $resumes['all'] = [
            'id' => 'all',
            'nama' => $isKomersil ? 'Total Keseluruhan Proyek Komersil' : 'Total Keseluruhan Proyek Subsidi',
            'short_name' => 'Semua Proyek',
            'badge' => 'Konsolidasi',
            'total_unit' => $totalAllUnits,
            'total_terjual' => $totalAllTerjual,
            'persentase_terjual' => $allPctTerjual,
            'kpr_akad' => $totalAllAkad,
            'terjual_cash' => $totalAllCash,
            'on_proses' => $totalAllProses,
            'persentase_proses' => $allPctProses,
            'sisa_unit' => $totalAllSisa,
            'persentase_sisa' => $allPctSisa,
            'proses_items' => $allProsesList,
            'total_unit_proses' => $totalAllProses,
            'total_fisik_proses' => $totalAllFisik,
            'catatan' => $isKomersil ? 'Total konsolidasi seluruh Perumahan Komersil (sinkron otomatis dari database)' : 'Total konsolidasi seluruh Perumahan Subsidi (sinkron otomatis dari database)',
        ];

        $totals = [
            'booking' => $stats->sum('booking'),
            'marketing' => $stats->sum('marketing'),
            'sppr' => $stats->sum('sppr'),
            'wawancara' => $stats->sum('wawancara'),
            'acc_bank' => $stats->sum('acc_bank'),
            'ppjb' => $stats->sum('ppjb'),
            'akad' => $stats->sum('akad'),
            'bast' => $stats->sum('bast'),
            'terjual' => $stats->sum('terjual'),
        ];

        return [
            'stats' => $stats,
            'totals' => $totals,
            'resumes' => $resumes,
            'total_units' => $totalAllUnits,
            'total_terjual' => $totalAllTerjual,
            'total_proses' => $totalAllProses,
            'total_sisa' => $totalAllSisa,
        ];
    }

    public function adminPemberkasanData(Request $request)
    {
        $tahun = $request->input('tahun', Carbon::now('Asia/Jakarta')->year);
        $status = $request->input('status', 'semua');

        $statusMap = [
            'marketing' => 11,
            'sppr'      => 10,
            'wawancara' => 7,
            'sp3k'      => 4,
            'akad'      => 3,
        ];

        $allAdmins = \App\Models\AdminPemberkasan::where('status', 1)->orderBy('nama_lengkap')->get();

        $query = Customer::where('stt_arsip', 0)
            ->whereNotNull('id_admin_pemberkasan');

        if ($tahun !== 'semua') {
            $query->where(function ($q) use ($tahun) {
                $q->whereYear('tanggal_verif', $tahun)
                  ->orWhereNull('tanggal_verif');
            });
        }

        if ($status !== 'semua') {
            $query->where('id_status_progres', $statusMap[$status] ?? 0);
        }

        $adminCounts = $query->select('id_admin_pemberkasan', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('id_admin_pemberkasan')
            ->pluck('jumlah', 'id_admin_pemberkasan')
            ->toArray();

        $labels = [];
        $values = [];
        $ids = [];

        foreach ($allAdmins as $admin) {
            $labels[] = $admin->nama_lengkap;
            $values[] = $adminCounts[$admin->id] ?? 0;
            $ids[] = $admin->id;
        }

        return response()->json([
            'labels' => $labels,
            'data'   => $values,
            'ids'    => $ids,
        ]);
    }

    public function detailCustomerMarketing($id)
    {
        $marketing = MarketingOffline::findOrFail($id);
        return view('admin.beranda.detail_customer_marketing', compact('marketing'));
    }

    public function detailCustomerMarketingData(Request $request, $id)
    {
        $data = Customer::with(['marketing', 'lokasi', 'kavling', 'progres'])
            ->where('stt_arsip', 0)
            ->where('id_marketing', $id);

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('tgl_terima', function ($row) {
                $tgl = $row->tanggal_verif ? Carbon::parse($row->tanggal_verif)->translatedFormat('d F Y') : '-';
                $kode = $row->kode_customer ? '<strong>' . $row->kode_customer . '</strong>' : '';
                $jenisPembelian = $row->jenis_pembelian
                    ? '<div><small><strong>' . strtoupper($row->jenis_pembelian) . '</strong></small></div>'
                    : '';
                return "$tgl<br>$kode<br>$jenisPembelian";
            })
            ->editColumn('id_marketing', function ($row) {
                return $row->marketing->nama_marketing ?? '-';
            })
            ->editColumn('id_lokasi', function ($row) {
                $namaLokasi = $row->lokasi->nama_kavling ?? '-';
                $kodeKavling = $row->kavling->kode_kavling ?? '-';
                return '<strong>' . $namaLokasi . '</strong><br> ' . $kodeKavling;
            })
            ->editColumn('id_status_progres', function ($row) {
                $status = $row->progres->status_progres ?? '-';
                $badgeColors = [
                    'BOOKING FEE' => 'warning',
                    'PROSES BANK' => 'secondary',
                    'SP3K' => 'success',
                    'AKAD' => 'info',
                    'SERAH TERIMA' => 'dark',
                ];
                if (array_key_exists($status, $badgeColors)) {
                    return '<span class="badge bg-' . $badgeColors[$status] . '">' . $status . '</span>';
                }
                return $status;
            })
            ->editColumn('nama_lengkap', function ($row) {
                $nama = '<strong>' . $row->nama_lengkap . '</strong>';
                $wa = $row->no_telp ?? '-';
                $ktp = $row->nik ? '<span class="badge bg-info">NIK: ' . $row->nik . '</span>' : '';
                return "$nama<br>$wa<br>$ktp";
            })
            ->rawColumns(['tgl_terima', 'id_marketing', 'id_lokasi', 'id_status_progres', 'nama_lengkap'])
            ->make(true);
    }

    public function detailCustomerAdminPemberkasan($id)
    {
        $admin = \App\Models\AdminPemberkasan::findOrFail($id);
        return view('admin.beranda.detail_customer_admin_pemberkasan', compact('admin'));
    }

    public function detailCustomerAdminPemberkasanData(Request $request, $id)
    {
        $data = Customer::with(['marketing', 'lokasi', 'kavling', 'progres'])
            ->where('stt_arsip', 0)
            ->where('id_admin_pemberkasan', $id);

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('tgl_terima', function ($row) {
                $tgl = $row->tanggal_verif ? Carbon::parse($row->tanggal_verif)->translatedFormat('d F Y') : '-';
                $kode = $row->kode_customer ? '<strong>' . $row->kode_customer . '</strong>' : '';
                $jenisPembelian = $row->jenis_pembelian
                    ? '<div><small><strong>' . strtoupper($row->jenis_pembelian) . '</strong></small></div>'
                    : '';
                return "$tgl<br>$kode<br>$jenisPembelian";
            })
            ->editColumn('id_marketing', function ($row) {
                return $row->marketing->nama_marketing ?? '-';
            })
            ->editColumn('id_lokasi', function ($row) {
                $namaLokasi = $row->lokasi->nama_kavling ?? '-';
                $kodeKavling = $row->kavling->kode_kavling ?? '-';
                return '<strong>' . $namaLokasi . '</strong><br> ' . $kodeKavling;
            })
            ->editColumn('id_status_progres', function ($row) {
                $status = $row->progres->status_progres ?? '-';
                $badgeColors = [
                    'BOOKING FEE' => 'warning',
                    'PROSES BANK' => 'secondary',
                    'SP3K' => 'success',
                    'AKAD' => 'info',
                    'SERAH TERIMA' => 'dark',
                ];
                if (array_key_exists($status, $badgeColors)) {
                    return '<span class="badge bg-' . $badgeColors[$status] . '">' . $status . '</span>';
                }
                return $status;
            })
            ->editColumn('nama_lengkap', function ($row) {
                $nama = '<strong>' . $row->nama_lengkap . '</strong>';
                $wa = $row->no_telp ?? '-';
                $ktp = $row->nik ? '<span class="badge bg-info">NIK: ' . $row->nik . '</span>' : '';
                return "$nama<br>$wa<br>$ktp";
            })
            ->rawColumns(['tgl_terima', 'id_marketing', 'id_lokasi', 'id_status_progres', 'nama_lengkap'])
            ->make(true);
    }

    public function detailCustomerBank($id)
    {
        $bank = BankKPR::findOrFail($id);
        return view('admin.beranda.detail_customer_bank', compact('bank'));
    }

    public function detailCustomerBankData(Request $request, $id)
    {
        $data = Customer::with(['marketing', 'lokasi', 'kavling', 'progres', 'bank'])
            ->where('stt_arsip', 0)
            ->where(function ($q) use ($id) {
                $q->where('id_bank_kpr', $id)
                  ->orWhereHas('wawancara', fn ($wq) => $wq->where('id_bank_kpr', $id))
                  ->orWhereHas('wawancara.wawancaraSp3k', fn ($sq) => $sq->where('id_bank_kpr', $id));
            });

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('tgl_terima', function ($row) {
                $tgl = $row->tanggal_verif ? Carbon::parse($row->tanggal_verif)->translatedFormat('d F Y') : '-';
                $kode = $row->kode_customer ? '<strong>' . $row->kode_customer . '</strong>' : '';
                $jenisPembelian = $row->jenis_pembelian
                    ? '<div><small><strong>' . strtoupper($row->jenis_pembelian) . '</strong></small></div>'
                    : '';
                return "$tgl<br>$kode<br>$jenisPembelian";
            })
            ->editColumn('id_marketing', function ($row) {
                return $row->marketing->nama_marketing ?? '-';
            })
            ->editColumn('id_lokasi', function ($row) {
                $namaLokasi = $row->lokasi->nama_kavling ?? '-';
                $kodeKavling = $row->kavling->kode_kavling ?? '-';
                return '<strong>' . $namaLokasi . '</strong><br> ' . $kodeKavling;
            })
            ->editColumn('id_status_progres', function ($row) {
                $status = $row->progres->status_progres ?? '-';
                $badgeColors = [
                    'BOOKING FEE' => 'warning',
                    'PROSES BANK' => 'secondary',
                    'SP3K' => 'success',
                    'AKAD' => 'info',
                    'SERAH TERIMA' => 'dark',
                ];
                if (array_key_exists($status, $badgeColors)) {
                    return '<span class="badge bg-' . $badgeColors[$status] . '">' . $status . '</span>';
                }
                return $status;
            })
            ->editColumn('nama_lengkap', function ($row) {
                $nama = '<strong>' . $row->nama_lengkap . '</strong>';
                $wa = $row->no_telp ?? '-';
                $ktp = $row->nik ? '<span class="badge bg-info">NIK: ' . $row->nik . '</span>' : '';
                return "$nama<br>$wa<br>$ktp";
            })
            ->rawColumns(['tgl_terima', 'id_marketing', 'id_lokasi', 'id_status_progres', 'nama_lengkap'])
            ->make(true);
    }

    public function detailBookingTerverifikasi(Request $request)
    {
        $resolved = $this->resolvePeriodeFilter($request);
        $targetLokasiIds = $this->getTargetLokasiIds();
        $scope = self::resolveAuthScope();

        $totalCustomer = $this->queryBookingTerverifikasi(
            $resolved['isFilteredByDate'],
            $resolved['startCarbon'],
            $resolved['endCarbon'],
            $targetLokasiIds,
            $scope
        )->count();

        $availableYears = Customer::whereNotNull('tanggal_verif')
            ->selectRaw('YEAR(tanggal_verif) as tahun')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun');
        if ($availableYears->isEmpty()) {
            $availableYears = collect([2026, 2025, 2024]);
        }

        $availableMonths = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return view('admin.beranda.detail_booking_terverifikasi', [
            'periodeFilter' => $resolved['periodeFilter'],
            'filterBulan' => $resolved['filterBulan'],
            'filterTahun' => $resolved['filterTahun'],
            'customStart' => $resolved['customStart'],
            'customEnd' => $resolved['customEnd'],
            'labelPeriode' => $resolved['labelPeriode'],
            'totalCustomer' => $totalCustomer,
            'availableYears' => $availableYears,
            'availableMonths' => $availableMonths,
        ]);
    }

    public function detailBookingTerverifikasiData(Request $request)
    {
        $resolved = $this->resolvePeriodeFilter($request);
        $targetLokasiIds = $this->getTargetLokasiIds();
        $scope = self::resolveAuthScope();

        $data = $this->queryBookingTerverifikasi(
            $resolved['isFilteredByDate'],
            $resolved['startCarbon'],
            $resolved['endCarbon'],
            $targetLokasiIds,
            $scope
        );

        return DataTables::of($data)
            ->addIndexColumn()
            ->editColumn('tgl_terima', function ($row) {
                $tgl = $row->tanggal_verif ? Carbon::parse($row->tanggal_verif)->translatedFormat('d F Y') : '-';
                $kode = $row->kode_customer ? '<div><span class="badge badge-light border">' . e($row->kode_customer) . '</span></div>' : '';
                return '<strong>' . e($tgl) . '</strong>' . $kode;
            })
            ->editColumn('nama_lengkap', function ($row) {
                $nama = '<strong>' . e($row->nama_lengkap) . '</strong>';
                $telp = '<div class="text-muted small"><i class="fa-solid fa-phone mr-1"></i>' . e($row->no_telp ?? '-') . '</div>';
                $nik = $row->nik ? '<div class="small"><span class="badge badge-info">NIK: ' . e($row->nik) . '</span></div>' : '';
                return $nama . $telp . $nik;
            })
            ->editColumn('id_lokasi', function ($row) {
                $lokasi = '<strong>' . e($row->lokasi->nama_kavling ?? '-') . '</strong>';
                $kavling = $row->kavling->kode_kavling ? '<div class="text-primary font-weight-bold small">Blok ' . e($row->kavling->kode_kavling) . '</div>' : '';
                return $lokasi . $kavling;
            })
            ->addColumn('pembelian_harga', function ($row) {
                $jenis = e(strtoupper($row->jenis_pembelian ?? '-'));
                $harga = $row->total_harga ?: $row->hrg_jual ?: 0;
                return '<span class="badge badge-secondary">' . $jenis . '</span>'
                    . '<div class="small font-weight-bold text-dark mt-1">Rp ' . number_format((float) $harga, 0, ',', '.') . '</div>';
            })
            ->editColumn('id_marketing', function ($row) {
                $mkt = ((int) $row->id_marketing > 0 && $row->marketing)
                    ? e($row->marketing->nama_marketing)
                    : 'Non Marketing / Kantor';
                $sumber = $row->sumber_prospek ? '<div class="text-muted small">' . e($row->sumber_prospek) . '</div>' : '';
                return '<strong>' . $mkt . '</strong>' . $sumber;
            })
            ->editColumn('id_status_progres', function ($row) {
                $status = $row->progres->status_progres ?? '-';
                $badgeColors = [
                    'BOOKING FEE' => 'warning',
                    'PEMBERKASAN MARKETING' => 'primary',
                    'PROSES ADMIN' => 'info',
                    'PROSES BANK' => 'secondary',
                    'SP3K' => 'success',
                    'PPJB' => 'dark',
                    'AKAD' => 'info',
                    'SERAH TERIMA' => 'dark',
                ];
                $color = $badgeColors[strtoupper($status)] ?? 'primary';
                $adminName = $row->adminPemberkasan ? '<div class="text-muted small mt-1">Admin: ' . e($row->adminPemberkasan->nama_lengkap) . '</div>' : '';
                return '<span class="badge badge-' . $color . '">' . e($status) . '</span>' . $adminName;
            })
            ->rawColumns(['tgl_terima', 'nama_lengkap', 'id_lokasi', 'pembelian_harga', 'id_marketing', 'id_status_progres'])
            ->make(true);
    }

    public function exportBookingTerverifikasi(Request $request)
    {
        $resolved = $this->resolvePeriodeFilter($request);
        $targetLokasiIds = $this->getTargetLokasiIds();
        $scope = self::resolveAuthScope();

        $customers = $this->queryBookingTerverifikasi(
            $resolved['isFilteredByDate'],
            $resolved['startCarbon'],
            $resolved['endCarbon'],
            $targetLokasiIds,
            $scope
        )->get();

        $portalLabel = session('app_type') === 'komersil' ? 'Perumahan Komersil' : 'Perumahan Subsidi';
        $safeSlug = preg_replace('/[^A-Za-z0-9_-]+/', '_', $resolved['labelPeriode']);
        $safeSlug = trim($safeSlug, '_');
        $format = strtolower((string) $request->input('format', 'excel'));

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.beranda.pdf_booking_terverifikasi', [
                'customers' => $customers,
                'labelPeriode' => $resolved['labelPeriode'],
                'portalLabel' => $portalLabel,
                'printedAt' => Carbon::now('Asia/Jakarta')->translatedFormat('d F Y H:i'),
            ])->setPaper('a4', 'landscape');

            return $pdf->download('Booking_Terverifikasi_' . $safeSlug . '.pdf');
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Booking Terverifikasi');

        $sheet->setCellValue('A1', 'DATA BOOKING TERVERIFIKASI - ' . strtoupper($portalLabel));
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);

        $sheet->setCellValue('A2', 'Periode: ' . $resolved['labelPeriode'] . ' | Total: ' . $customers->count() . ' Customer');
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(10);

        $headers = [
            'No',
            'Tgl Booking / Verif',
            'Kode Customer',
            'Nama Konsumen',
            'NIK',
            'No. Telp / WA',
            'Perumahan / Project',
            'Blok / Kavling',
            'Jenis Pembelian',
            'Harga Total (Rp)',
            'Marketing',
            'Sumber Prospek',
            'Admin Pemberkasan',
            'Status Progres',
        ];

        $lastCol = Coordinate::stringFromColumnIndex(count($headers));
        $sheet->mergeCells('A1:' . $lastCol . '1');
        $sheet->mergeCells('A2:' . $lastCol . '2');

        $headerRow = 4;
        foreach ($headers as $idx => $hText) {
            $col = Coordinate::stringFromColumnIndex($idx + 1);
            $sheet->setCellValue($col . $headerRow, $hText);
        }

        $sheet->getStyle('A' . $headerRow . ':' . $lastCol . $headerRow)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1E3A8A']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']]],
        ]);

        $rowNum = $headerRow + 1;
        foreach ($customers as $i => $row) {
            $mkt = ((int) $row->id_marketing > 0 && $row->marketing)
                ? $row->marketing->nama_marketing
                : 'Non Marketing / Kantor';
            $harga = (float) ($row->total_harga ?: $row->hrg_jual ?: 0);

            $values = [
                $i + 1,
                $row->tanggal_verif ? Carbon::parse($row->tanggal_verif)->format('d/m/Y') : '-',
                $row->kode_customer ?: '-',
                $row->nama_lengkap ?: '-',
                $row->nik ? "'" . $row->nik : '-',
                $row->no_telp ? "'" . $row->no_telp : '-',
                $row->lokasi->nama_kavling ?? '-',
                $row->kavling->kode_kavling ?? '-',
                $row->jenis_pembelian ?: '-',
                $harga,
                $mkt,
                $row->sumber_prospek ?: '-',
                $row->adminPemberkasan->nama_lengkap ?? '-',
                $row->progres->status_progres ?? '-',
            ];

            foreach ($values as $cIdx => $val) {
                $col = Coordinate::stringFromColumnIndex($cIdx + 1);
                $sheet->setCellValue($col . $rowNum, $val);
            }
            $sheet->getStyle('J' . $rowNum)->getNumberFormat()->setFormatCode('#,##0');
            $sheet->getStyle('A' . $rowNum . ':' . $lastCol . $rowNum)->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E2E8F0']]],
            ]);
            $rowNum++;
        }

        foreach (range(1, count($headers)) as $colIdx) {
            $sheet->getColumnDimension(Coordinate::stringFromColumnIndex($colIdx))->setAutoSize(true);
        }

        $filename = 'Booking_Terverifikasi_' . $safeSlug . '.xlsx';
        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
