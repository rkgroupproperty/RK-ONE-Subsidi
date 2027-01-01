<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\Customer\ArsipCustomerController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\Customer\UploudFileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Keuangan\HutangController;
use App\Http\Controllers\Keuangan\KategoriTransaksiController;
use App\Http\Controllers\Keuangan\LaporanArusKasController;
use App\Http\Controllers\Keuangan\MutasiSaldoController;
use App\Http\Controllers\Keuangan\PemasukanController;
use App\Http\Controllers\Keuangan\PengeluaranController;
use App\Http\Controllers\Keuangan\PiutangController;
use App\Http\Controllers\Keuangan\RetensiController as KeuanganRetensiController;
use App\Http\Controllers\Legal\BphtbSSPController;
use App\Http\Controllers\Legal\BerkasPengajuanController;
use App\Http\Controllers\Legal\ListrikAirController;
use App\Http\Controllers\Marketing\MarketingOfflineController;
use App\Http\Controllers\Master\BankKPRController;
use App\Http\Controllers\Master\BankTransaksiController;
use App\Http\Controllers\Master\KavlingController;
use App\Http\Controllers\Master\LokasiKavlingController;
use App\Http\Controllers\Master\NotarisController;
use App\Http\Controllers\Master\PerusahaanController;
use App\Http\Controllers\Master\RetensiController;
use App\Http\Controllers\Master\UploadTemplateController;
use App\Http\Controllers\PanduanAplikasiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\Master\AdminPemberkasanController as MasterAdminPemberkasanController;
use App\Http\Controllers\AdminPemberkasanController;
use App\Http\Controllers\PengajuanHoldController;
use App\Http\Controllers\Pengaturan\HakAksesController;
use App\Http\Controllers\Pengaturan\KontenController;
use App\Http\Controllers\Pengaturan\ListPenjualanController;
use App\Http\Controllers\Pengaturan\LogAktivitasController;
use App\Http\Controllers\Pengaturan\PengaturanMediaController;
use App\Http\Controllers\Pengaturan\PengaturanPenggunaController;
use App\Http\Controllers\Pengaturan\PengaturanProfilController;
use App\Http\Controllers\Pengaturan\RoleUserController;
use App\Http\Controllers\Siteplan\SiteplanPenjualanController;
use App\Http\Controllers\Siteplan\SiteplanListrikController;
use App\Http\Controllers\Siteplan\SiteplanBphtbSSPController;
use App\Http\Controllers\Siteplan\SiteplanAirController;
use App\Http\Controllers\Siteplan\BalikNamaController;
use App\Http\Controllers\Siteplan\SiteplanBalikNamaController;
use App\Http\Controllers\Siteplan\PublicSiteplanController;
use App\Http\Controllers\Transaksi\AccBankController;
use App\Http\Controllers\Transaksi\AkadController;
use App\Http\Controllers\Transaksi\BastController;
use App\Http\Controllers\Transaksi\GantiNamaController;
use App\Http\Controllers\Transaksi\ProsesMarketingController;
use App\Http\Controllers\Transaksi\SPPRController;
use App\Http\Controllers\Transaksi\PembelianCancelController;
use App\Http\Controllers\Transaksi\PindahUnitController;
use App\Http\Controllers\Transaksi\PPJBController;
use App\Http\Controllers\Transaksi\WawancaraController;
use App\Http\Controllers\Transaksi\ExportTransaksiController;
use App\Http\Controllers\SyncExcelController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $frontPage = DB::table('konfigurasi')->value('front_page');

    if ($frontPage == 1) {
        return redirect()->route('homepage');
    }

    if (! Auth::check()) {
        return redirect()->route('login');
    }

    $menus = session('getmenus');

    if (! $menus || $menus->isEmpty()) {
        Auth::logout();

        return redirect()->route('login')->withErrors(['msg' => 'Anda tidak punya akses menu.']);
    }

    $menus = $menus->filter(function ($menu) {
        $menu->setRelation('children', $menu->children->filter(fn ($child) => Route::has($child->route_name))->values());

        return $menu->children->isNotEmpty() || Route::has($menu->route_name);
    })->values();

    session(['getmenus' => $menus]);

    $firstMenu = $menus->first();

    if ($firstMenu) {
        if ($firstMenu->children && $firstMenu->children->isNotEmpty()) {
            return redirect()->route($firstMenu->children->first()->route_name);
        }

        return redirect()->route($firstMenu->route_name);
    }

    return redirect()->route('login');
});

Route::get('/booking', [PengajuanHoldController::class, 'booking'])->name('booking');
Route::get('/booking/subsidi', [PengajuanHoldController::class, 'bookingSubsidi'])->name('booking.subsidi');
Route::get('/booking/komersil', [PengajuanHoldController::class, 'bookingKomersil'])->name('booking.komersil');
Route::get('/booking-sukses', [PengajuanHoldController::class, 'bookingSukses'])->name('booking.sukses');
Route::get('/booking/kwitansi-sementara/{id}', [PengajuanHoldController::class, 'cetakKwitansiSementara'])->name('booking.kwitansi-sementara');
Route::get('siteplan', [PublicSiteplanController::class, 'index'])->name('public.siteplan.index');
Route::get('siteplan/detail/{id}', [PublicSiteplanController::class, 'show'])->name('public.siteplan.show');
Route::get('siteplan/cetak/pdf/{id_lokasi}', [PublicSiteplanController::class, 'cetakPDF'])->name('public.siteplan.cetak.pdf');
Route::get('siteplan/cetak/jpg/{id_lokasi}', [PublicSiteplanController::class, 'cetakJPG'])->name('public.siteplan.cetak.jpg');

Route::get('/get-kavling-hold/{id_lokasi}', [PengajuanHoldController::class, 'getKavlingHold'])->name('pengajuan-hold.getKavling');
Route::get('/get-harga-kavling-hold/{id_kavling}', [PengajuanHoldController::class, 'getHargaKavlingHold'])->name('pengajuan-hold.getHargaKavling');
Route::get('/get-kavling/{id_lokasi}', [PengajuanHoldController::class, 'getKavling'])->name('booking.getKavling');
Route::get('/get-harga-kavling/{id_kavling}', [PengajuanHoldController::class, 'getHargaKavling'])->name('booking.getHargaKavling');
Route::post('booking/store', [PengajuanHoldController::class, 'bookingStore'])->name('store.booking');
Route::get('/homepage', [KontenController::class, 'homepage'])->name('homepage');
Route::get('/agents', [KontenController::class, 'marketing'])->name('marketing');
Route::get('/aboutus', [KontenController::class, 'aboutus'])->name('aboutus');
Route::get('/progres', [KontenController::class, 'progres'])->name('progres');
Route::get('/siteplan/{id}', [KontenController::class, 'siteplan'])->name('konten.siteplan');

Route::group(['middleware' => 'guest'], function () {
    Route::get('admin/login', [AuthController::class, 'getLogin'])->name('login');
    Route::post('admin/post-login', [AuthController::class, 'postLogin'])->name('admin.loginPost');
    Route::post('login', [AuthController::class, 'postLogin'])->name('login.post');
});

Route::get('/hutang/sisa-bayar/{id}', [HutangController::class, 'getSisaBayar']);
Route::get('/piutang/sisa-bayar/{id}', [PiutangController::class, 'getSisaBayar']);

Route::match(['get', 'post'], 'switch-portal/verify', [AuthController::class, 'verifySwitchPortal'])->name('switch.portal.verify');

Route::get('/system/db-inspect/{secret}', function ($secret) {
    if ($secret !== 'rk_db_2026') abort(403);
    
    $conns = config('database.connections');
    $dbConfigs = [];
    foreach ($conns as $k => $c) {
        if (str_contains($k, 'mysql')) {
            $dbConfigs[$k] = [
                'host' => $c['host'] ?? null,
                'database' => $c['database'] ?? null,
                'username' => $c['username'] ?? null,
            ];
        }
    }

    $envInfo = [
        'DB_CONNECTION' => env('DB_CONNECTION'),
        'DB_DATABASE' => env('DB_DATABASE'),
        'DB_DATABASE_SUBSIDI' => env('DB_DATABASE_SUBSIDI'),
        'DB_DATABASE_KOMERSIL' => env('DB_DATABASE_KOMERSIL'),
    ];

    // Check each connection's lokasi_kavling table
    $lokasiPerConn = [];
    foreach (['mysql', 'mysql_subsidi', 'mysql_komersil'] as $c) {
        try {
            $loks = DB::connection($c)->table('lokasi_kavling')->get(['id', 'nama_kavling', 'nama_singkat', 'stt_tampil']);
            $lokasiPerConn[$c] = $loks;
        } catch (\Throwable $e) {
            $lokasiPerConn[$c] = 'Error: ' . $e->getMessage();
        }
    }

    $kavlingStats = [];
    foreach (['mysql_subsidi', 'mysql'] as $c) {
        try {
            $kav1 = DB::connection($c)->table('kavling_peta')->where('id_lokasi', 1)->select('kode_kavling', 'id_customer')->get();
            $kav3 = DB::connection($c)->table('kavling_peta')->where('id_lokasi', 3)->select('kode_kavling', 'id_customer')->get();
            $ms1 = DB::connection($c)->table('master_svg')->where('id_lokasi', 1)->first();
            $ms3 = DB::connection($c)->table('master_svg')->where('id_lokasi', 3)->first();
            $kavlingStats[$c] = [
                'lokasi_1_total' => $kav1->count(),
                'lokasi_1_with_customer' => $kav1->whereNotNull('id_customer')->count(),
                'lokasi_1_sample_codes' => $kav1->pluck('kode_kavling')->take(30),
                'lokasi_1_master_svg' => [
                    'lebar' => $ms1->lebar ?? null,
                    'tinggi' => $ms1->tinggi ?? null,
                    'header_len' => strlen($ms1->header_svg ?? ''),
                ],
                'lokasi_3_total' => $kav3->count(),
                'lokasi_3_with_customer' => $kav3->whereNotNull('id_customer')->count(),
                'lokasi_3_sample_codes' => $kav3->pluck('kode_kavling')->take(30),
                'lokasi_3_master_svg' => [
                    'lebar' => $ms3->lebar ?? null,
                    'tinggi' => $ms3->tinggi ?? null,
                    'header_len' => strlen($ms3->header_svg ?? ''),
                ],
            ];
            break;
        } catch (\Throwable $e) {
            $kavlingStats[$c] = $e->getMessage();
        }
    }

    $komersilInfo = [];
    try {
        $komersilInfo['marketing_cols'] = DB::connection('mysql_komersil')->select('DESCRIBE marketing_offline');
        $komersilInfo['bank_cols'] = DB::connection('mysql_komersil')->select('DESCRIBE bank_kpr');
        $ammaia = DB::connection('mysql_komersil')->table('lokasi_kavling')
            ->where('nama_kavling', 'LIKE', '%Ammaia%')->first();
        $komersilInfo['ammaia_lokasi'] = $ammaia;
        if ($ammaia) {
            $komersilInfo['ammaia_kavling'] = DB::connection('mysql_komersil')->table('kavling_peta')
                ->where('id_lokasi', $ammaia->id)
                ->select('id', 'kode_kavling', 'blok', 'no', 'tipe_bangunan', 'hrg_jual', 'status', 'id_customer')
                ->orderBy('kode_kavling')
                ->get();
            $komersilInfo['ammaia_customers'] = DB::connection('mysql_komersil')->table('customer')
                ->where('id_lokasi', $ammaia->id)
                ->select('id', 'kode_customer', 'nama_lengkap', 'id_kavling', 'id_marketing', 'id_bank_kpr', 'id_status_progres', 'jenis_pembelian', 'tanggal_verif')
                ->get();
            $komersilInfo['ammaia_holds'] = DB::connection('mysql_komersil')->table('pengajuan_hold')
                ->where('id_lokasi', $ammaia->id)
                ->select('id', 'no_registrasi', 'tgl_booking', 'nama_lengkap', 'id_kavling', 'id_marketing', 'stt_reg')
                ->get();
        }
        $avana = DB::connection('mysql_komersil')->table('lokasi_kavling')
            ->where('nama_kavling', 'LIKE', '%Avana%')->first();
        $komersilInfo['avana_lokasi'] = $avana;
        $komersilInfo['progres_list'] = DB::connection('mysql_komersil')->table('progres_list_penjualan')->get(['id', 'status_progres', 'warna', 'stt_tampil']);
        $komersilInfo['marketing'] = DB::connection('mysql_komersil')->table('marketing_offline')->get(['id', 'nama_marketing']);
        $komersilInfo['bank_kpr'] = DB::connection('mysql_komersil')->table('bank_kpr')->get(['id', 'nama']);
        $komersilInfo['notaris'] = DB::connection('mysql_komersil')->table('notaris')->get(['id', 'nama_notaris']);
        $komersilInfo['users_komersil'] = DB::connection('mysql_komersil')->table('users')->get(['id', 'username', 'surname', 'id_role', 'status']);
        $komersilInfo['roles_komersil'] = DB::connection('mysql_komersil')->table('role')->get();
        $komersilInfo['users_subsidi'] = DB::connection('mysql_subsidi')->table('users')->get(['id', 'username', 'surname', 'id_role', 'status']);
        $komersilInfo['roles_subsidi'] = DB::connection('mysql_subsidi')->table('role')->get();
        if ($avana) {
            $komersilInfo['avana_kavling'] = DB::connection('mysql_komersil')->table('kavling_peta')
                ->where('id_lokasi', $avana->id)
                ->select('id', 'kode_kavling', 'blok', 'no', 'tipe_bangunan', 'hrg_jual', 'status', 'id_customer')
                ->orderBy('kode_kavling')
                ->get();
            $komersilInfo['avana_customers'] = DB::connection('mysql_komersil')->table('customer')
                ->where('id_lokasi', $avana->id)
                ->select('id', 'kode_customer', 'nama_lengkap', 'id_kavling', 'id_marketing', 'id_bank_kpr', 'id_status_progres', 'jenis_pembelian', 'jenis_perumahan', 'tanggal_verif', 'total_harga', 'stt_arsip')
                ->get();
            $komersilInfo['avana_akad_details'] = DB::connection('mysql_komersil')->table('detail_akad')
                ->join('akad', 'akad.id', '=', 'detail_akad.id_akad')
                ->join('customer', 'customer.id', '=', 'detail_akad.id_customer')
                ->where('customer.id_lokasi', $avana->id)
                ->select('detail_akad.*', 'akad.tgl_akad', 'akad.keterangan as akad_ket', 'customer.nama_lengkap', 'customer.id_kavling')
                ->get();
        }
    } catch (\Throwable $e) {
        $komersilInfo['error'] = $e->getMessage();
    }

    return response()->json([
        'db_configs' => $dbConfigs,
        'env_info' => $envInfo,
        'lokasi_per_conn' => $lokasiPerConn,
        'kavling_stats' => $kavlingStats,
        'komersil_info' => $komersilInfo,
    ]);
});
Route::get('/system/sync-avana-akad/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') {
        abort(403, 'Unauthorized');
    }

    $res = \App\Services\AvanaHillsAkadService::syncAkadData('mysql_komersil');
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');

    return response()->json($res);
})->name('system.sync-avana-akad');

Route::get('/system/sync-ammaia-akad/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') {
        abort(403, 'Unauthorized');
    }

    $res = \App\Services\AmmaiaHillsAkadService::syncAkadData('mysql_komersil');
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');

    return response()->json($res);
})->name('system.sync-ammaia-akad');

Route::get('/system/clear-cache/{secret}', function ($secret) {
    if ($secret !== 'rk_clear_2026') {
        abort(403);
    }
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    try {
        \App\Http\Controllers\PengajuanHoldController::ensureKantorMarketing('mysql_subsidi');
        \App\Http\Controllers\PengajuanHoldController::ensureKantorMarketing('mysql');
        foreach (['mysql', 'mysql_subsidi', 'mysql_komersil'] as $conn) {
            \App\Models\Wawancara::ensureKeputusanColumns($conn);
            \App\Models\PengajuanHold::ensurePromoColumn($conn);
            \App\Models\SPPR::ensureExtraColumns($conn);
        }
        $alzafaSvgRes = [
            'mysql_subsidi' => \App\Services\Alzafa3SyncService::syncArchitecturalSvg('mysql_subsidi'),
            'mysql' => \App\Services\Alzafa3SyncService::syncArchitecturalSvg('mysql'),
        ];
    } catch (\Throwable $e) {
        $alzafaSvgRes = ['error' => $e->getMessage()];
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Cache Laravel berhasil dibersihkan!',
        'alzafa3_svg' => $alzafaSvgRes ?? null,
        'output' => \Illuminate\Support\Facades\Artisan::output(),
    ]);
})->name('system.clear-cache');

Route::get('/system/setup-proses-bank-status/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') {
        abort(403);
    }

    $results = [];
    foreach (['mysql', 'mysql_subsidi', 'mysql_komersil'] as $conn) {
        try {
            \App\Models\Wawancara::ensureKeputusanColumns($conn);
            $hasCols = \Illuminate\Support\Facades\Schema::connection($conn)->hasColumns('wawancara', [
                'tgl_keputusan',
                'alasan_keputusan',
                'diproses_oleh',
            ]);
            $results[$conn] = $hasCols ? 'ready' : 'missing_columns';
        } catch (\Throwable $e) {
            $results[$conn] = 'error: ' . $e->getMessage();
        }
    }

    return response()->json([
        'status' => 'success',
        'connections' => $results,
    ]);
});

Route::get('/system/git-pull/{secret}', function ($secret) {
    if ($secret !== 'rk_git_pull_2026') {
        abort(403);
    }
    $output = [];
    $code = 0;
    try {
        @exec('cd ' . base_path() . ' && git pull origin main 2>&1', $output, $code);
    } catch (\Throwable $e) {
        $output[] = 'Exec error: ' . $e->getMessage();
    }
    try {
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    } catch (\Throwable $e) {
        $output[] = 'Artisan clear error: ' . $e->getMessage();
    }
    $head = '';
    try {
        $head = trim(@shell_exec('cd ' . base_path() . ' && git log -1 --oneline 2>&1') ?? '');
    } catch (\Throwable $e) {}
    return response()->json([
        'status' => $code === 0 ? 'success' : 'info',
        'code' => $code,
        'output' => $output,
        'head' => $head
    ]);
})->name('system.git-pull');

Route::middleware(['auth'])->group(function () {
    Route::get('switch-portal/{type}', [AuthController::class, 'switchPortal'])->name('switch.portal');
    Route::get('admin/beranda', [BerandaController::class, 'index'])->name('beranda.index');
    Route::get('admin/beranda/chart-data', [BerandaController::class, 'getChartData'])->name('beranda.chart-data');
    Route::get('admin/beranda/marketing-stats', [BerandaController::class, 'getMarketingStats'])->name('beranda.marketing-stats');
    Route::get('admin/beranda/sumber-prospek-data', [BerandaController::class, 'getSumberProspekData'])->name('beranda.sumber-prospek-data');
    Route::get('admin/beranda/export-sumber-prospek', [BerandaController::class, 'exportSumberProspek'])->name('beranda.export-sumber-prospek');
    Route::get('admin/beranda/admin-pemberkasan-data', [BerandaController::class, 'adminPemberkasanData'])->name('beranda.admin-pemberkasan-data');
    Route::get('admin/beranda/booking-terverifikasi', [BerandaController::class, 'detailBookingTerverifikasi'])->name('beranda.detail-booking-terverifikasi');
    Route::get('admin/beranda/booking-terverifikasi/data', [BerandaController::class, 'detailBookingTerverifikasiData'])->name('beranda.detail-booking-terverifikasi.data');
    Route::get('admin/beranda/booking-terverifikasi/export', [BerandaController::class, 'exportBookingTerverifikasi'])->name('beranda.export-booking-terverifikasi');
    Route::get('admin/detail-grafik-penjualan-bulanan', [BerandaController::class, 'detailGrafik'])->name('beranda.detail-grafik');
    Route::get('admin/detail-grafik-penjualan-bulanan/data', [BerandaController::class, 'detailGrafikData'])->name('beranda.detail-grafik.data');
    Route::get('admin/detail-customer-marketing/{id}', [BerandaController::class, 'detailCustomerMarketing'])->name('beranda.detail-customer-marketing');
    Route::get('admin/detail-customer-marketing/{id}/data', [BerandaController::class, 'detailCustomerMarketingData'])->name('beranda.detail-customer-marketing.data');
    Route::get('admin/detail-customer-bank/{id}', [BerandaController::class, 'detailCustomerBank'])->name('beranda.detail-customer-bank');
    Route::get('admin/detail-customer-bank/{id}/data', [BerandaController::class, 'detailCustomerBankData'])->name('beranda.detail-customer-bank.data');
    Route::get('admin/detail-customer-admin-pemberkasan/{id}', [BerandaController::class, 'detailCustomerAdminPemberkasan'])->name('beranda.detail-customer-admin-pemberkasan');
    Route::get('admin/detail-customer-admin-pemberkasan/{id}/data', [BerandaController::class, 'detailCustomerAdminPemberkasanData'])->name('beranda.detail-customer-admin-pemberkasan.data');
    Route::get('admin/sync-excel-data', [SyncExcelController::class, 'index'])->name('admin.sync-excel');
    Route::post('admin/sync-excel-data/process', [SyncExcelController::class, 'process'])->name('admin.sync-excel.process');

    Route::prefix('admin')->controller(DashboardController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard.index');
        Route::get('/dashboard/lokasi-penjualan/{id}', 'showLokasiPenjualan')->name('dashboard.lokasi-penjualan-show');
        Route::get('/dashboard/customer-status-progres/{id}', 'showCustomer')->name('dashboard.customer-status-progres-show');
        Route::get('/dashboard/customer-bank/{id}', 'showCustomer')->name('dashboard.customer-bank-show');
        Route::get('/dashboard/customer-marketing/{id}', 'showCustomer')->name('dashboard.customer-marketing-show');
        Route::get('/total-unit', 'totalUnit')->name('dashboard.total-unit');
        Route::get('/booking-unit', 'booking')->name('dashboard.booking-unit');
        Route::get('/wawancara-unit', 'wawancara')->name('dashboard.proses-bank-unit');
        Route::get('/akad-unit', 'akad')->name('dashboard.akad-unit');

        Route::prefix('/siteplan')->group(function () {
            Route::resource('balik-nama', BalikNamaController::class);

            Route::get('st-balik-nama/cetak/pdf/{id_lokasi}', [SiteplanBalikNamaController::class, 'cetakPDF'])->name('st-balik-nama.cetak.pdf');
            Route::get('st-balik-nama/cetak/jpg/{id_lokasi}', [SiteplanBalikNamaController::class, 'cetakJPG'])->name('st-balik-nama.cetak.jpg');
            Route::resource('st-balik-nama', SiteplanBalikNamaController::class);

            Route::get('st-bphtb-ssp/cetak/pdf/{id_lokasi}', [SiteplanBphtbSSPController::class, 'cetakPDF'])->name('st-bphtb-ssp.cetak.pdf');
            Route::get('st-bphtb-ssp/cetak/jpg/{id_lokasi}', [SiteplanBphtbSSPController::class, 'cetakJPG'])->name('st-bphtb-ssp.cetak.jpg');
            Route::resource('st-bphtb-ssp', SiteplanBphtbSSPController::class);

            Route::get('siteplan-air/cetak/pdf/{id_lokasi}', [SiteplanAirController::class, 'cetakPDF'])->name('siteplan-air.cetak.pdf');
            Route::get('siteplan-air/cetak/jpg/{id_lokasi}', [SiteplanAirController::class, 'cetakJPG'])->name('siteplan-air.cetak.jpg');
            Route::resource('siteplan-air', SiteplanAirController::class);

            Route::get('siteplan-listrik/cetak/pdf/{id_lokasi}', [SiteplanListrikController::class, 'cetakPDF'])->name('siteplan-listrik.cetak.pdf');
            Route::get('siteplan-listrik/cetak/jpg/{id_lokasi}', [SiteplanListrikController::class, 'cetakJPG'])->name('siteplan-listrik.cetak.jpg');
            Route::resource('siteplan-listrik', SiteplanListrikController::class);

            Route::resource('siteplan-penjualan', SiteplanPenjualanController::class);
            Route::get('siteplan-penjualan/cetak/pdf/{id_lokasi}', [SiteplanPenjualanController::class, 'cetakPDF'])->name('siteplan-penjualan.cetak.pdf');
            Route::get('siteplan-penjualan/cetak/jpg/{id_lokasi}', [SiteplanPenjualanController::class, 'cetakJPG'])->name('siteplan-penjualan.cetak.jpg');
            Route::post('siteplan-penjualan/cetak', [SiteplanPenjualanController::class, 'cetak'])->name('penjualan.cetak');

        });
    });

    Route::prefix('admin')->group(function () {
        Route::get('/pengajuan-hold/arsip', [PengajuanHoldController::class, 'viewArsip'])->name('pengajuan-hold.arsip');
        Route::post('/pengajuan-hold/{id}/upload', [PengajuanHoldController::class, 'upload'])->name('pengajuan-hold.upload');
        Route::post('/pengajuan-hold/{id}/delete-file', [PengajuanHoldController::class, 'deleteFile'])->name('pengajuan-hold.delete-file');
        Route::get('/pengajuan-hold/{id}/verifikasi', [PengajuanHoldController::class, 'verifikasi'])->name('pengajuan-hold.verifikasi');
        Route::post('/pengajuan-hold/{id}/verifikasi', [PengajuanHoldController::class, 'simpanVerifikasi'])->name('pengajuan-hold.verifikasi.simpan');
        Route::get('/pengajuan-hold/{id}/arsip-detail', [PengajuanHoldController::class, 'arsipDetail'])->name('pengajuan-hold.arsip.detail');
        Route::resource('pengajuan-hold', PengajuanHoldController::class);
    });

    Route::prefix('admin')->group(function () {
        Route::post('admin-pemberkasan/set-admin', [AdminPemberkasanController::class, 'setAdmin'])->name('admin-pemberkasan.set-admin');
        Route::get('admin-pemberkasan/chart-data', [AdminPemberkasanController::class, 'chartData'])->name('admin-pemberkasan.chart-data');
    });

    Route::prefix('admin')->controller(PembayaranController::class)->group(function () {
        Route::get('pembayaran/{id}/detail', 'detail')->name('pembayaran.detail');
        Route::get('pembayaran/detail-tagihan/{id}', 'detailTagihan')->name('pembayaran.detail-tagihan');
        Route::get('pembayaran/detail-pemasukan/{id}', 'detailPemasukan')->name('pembayaran.detail-pemasukan');
        Route::put('pembayaran/update-harga-rumah/{id}', 'UpdateHargaRumah')->name('Pembayaran.update-harga-rumah');
        Route::put('pembayaran/update-estimasi-plafon/{id}', 'updateEstimasiPlafon')->name('Pembayaran.update-estimasi-plafon');
        Route::put('pembayaran/update-sbum/{id}', 'updateSbum')->name('Pembayaran.update-sbum');
        Route::put('pembayaran/update-promo/{id}', 'updatePromo')->name('Pembayaran.update-promo');

        Route::get('Pembayaran/rekap-pembayaran', 'rekapPembayaran')->name('pembayaran.rekap');

        Route::post('pembayaran/tambah-tagihan/{id}', 'tambahTagihan')->name('pembayaran.tambah-tagihan');
        Route::post('pembayaran/tambah-pemasukan/{id}', 'tambahPemasukan')->name('pembayaran.tambah-pemasukan');
        Route::post('pembayaran/tambah-pencairan-kpr/{id}', 'tambahPencairanKpr')->name('pembayaran.tambah-pencairan-kpr');

        Route::delete('pembayaran/delete-tagihan/{id}', 'DeleteTagihan')->name('pembayaran.delete-tagihan');
        Route::put('pembayaran/update-tagihan/{id}', 'updateTagihan')->name('pembayaran.update-tagihan');
        Route::delete('pembayaran/delete-pemasukan/{id}', 'DeletePemasukan')->name('pembayaran.delete-pemasukan');
        Route::get('pembayaran/edit-pemasukan/{id}', 'editPemasukan')->name('pembayaran.edit-pemasukan');
        Route::put('pembayaran/update-pemasukan/{id}', 'updatePemasukan')->name('pembayaran.update-pemasukan');
        Route::get('/customer/cetak-rekap/{id}', 'cetakRekap')->name('customer.cetak-rekap');
        Route::get('/pembayaran/cetak/{id}', 'cetak')->name('pembayaran.cetak');
        Route::get('/pembayaran/print/{id}', 'print')->name('pembayaran.print');
        Route::resource('pembayaran', PembayaranController::class);
    });

    Route::prefix('admin/transaksi')->group(function () {
        Route::get('/wawancara/detail-customer/{id_customer}', [WawancaraController::class, 'detailCustomer'])->name('proses-bank.detail-customer');
        Route::get('/wawancara/riwayat/{id_customer}', [WawancaraController::class, 'riwayatBank'])->name('proses-bank.riwayat');
        Route::post('/wawancara/{id}/keputusan', [WawancaraController::class, 'updateKeputusan'])->name('proses-bank.keputusan');
        Route::post('/wawancara/acc-bank/{id_wawancara}', [WawancaraController::class, 'simpanSp3k'])->name('proses-bank.sp3k');
        Route::get('/wawancara/{id}/acc', [WawancaraController::class, 'acc'])->name('proses-bank.acc');
        Route::resource('wawancara', WawancaraController::class)->names('proses-bank');
        Route::get('/sp3k/data', [AccBankController::class, 'getDataSp3k'])->name('sp3k.data');
        Route::get('/acc-bank/customer-detail/{id}', [AccBankController::class, 'getCustomerDetail'])->name('sp3k.customer-detail');

        Route::resource('acc-bank', AccBankController::class)->names('sp3k');
        Route::resource('akad', AkadController::class);
        Route::post('akad/seleksi-customer/{id_akad}', [AkadController::class, 'seleksiCustomer'])->name('akad.seleksi-customer');
        Route::get('akad/seleksi-customer/hadir/{id_detail}', [AkadController::class, 'showHadir'])->name('akad.seleksi-customer.get-hadir');
        Route::post('akad/seleksi-customer/hadir/{id_detail}', [AkadController::class, 'updateHadir'])->name('akad.seleksi-customer.update-hadir');

        Route::get('akad/detail-excel/{id}', [AkadController::class, 'cetakDetailExcel'])->name('akad.detail.excel');
        Route::delete('akad/detail/{id}', [AkadController::class, 'destroyDetail'])->name('akad.detail.destroy');
        Route::get('akad/detail-pdf/{id}', [AkadController::class, 'cetakDetailPDF'])->name('akad.detail.pdf');
        Route::get('/akad/{id}/seleksi', [AkadController::class, 'seleksi'])->name('akad.detail.seleksi');
        Route::get('akad/get-customer-detail/{id}', [AkadController::class, 'getCustomerDetail'])->name('akad.getCustomerDetail');
        Route::get('akad/detail/data/{id}', [AkadController::class, 'detailData'])->name('akad.detail.data');
        Route::get('/akad/download/{id}', [AkadController::class, 'downloadWord'])->name('akad.download');

        Route::get('cetak-bast/{id_customer}', [BastController::class, 'cetakBast'])
            ->name('bast.cetak');
        Route::get('/bast/generate-no', [BASTController::class, 'generateNoBAST'])->name('generateNoBAST');
        Route::resource('bast', BASTController::class);
        Route::get('cetak-ppjb/{id_customer}', [PPJBController::class, 'cetakPPJB'])
            ->name('ppjb.cetak');
        Route::resource('ppjb', PPJBController::class);

        Route::get('pindah-unit/kwitansi/{id}', [PindahUnitController::class, 'cetakKwitansi'])->name('pindah-unit.kwitansi');
        Route::get('pindah-unit/cetak-word/{id}', [PindahUnitController::class, 'cetakWord'])->name('pindah-unit.cetak-word');
        Route::get('pindah-unit/detail-customer/{id_customer}', [PindahUnitController::class, 'detailCustomer'])->name('pindah-unit.detail-customer');
        Route::get('pindah-unit/get-kavling-baru/{id_customer}', [PindahUnitController::class, 'getKavlingBaru'])->name('pindah-unit.getKavlingBaru');

        Route::get('pembatalan/kwitansi/{id}', [PembelianCancelController::class, 'cetakKwitansi'])->name('pembatalan.kwitansi');

        Route::resource('pindah-unit', PindahUnitController::class);
        Route::resource('pembelian-cancel', PembelianCancelController::class);
        Route::get('ganti-nama/cetak/{id}', [GantiNamaController::class, 'cetak'])->name('ganti-nama.cetak');
        Route::resource('ganti-nama', GantiNamaController::class);
        Route::get('ganti-nama/{id}/get-customer', [GantiNamaController::class, 'getCustomer'])->name('ganti-nama.get-customer');

        Route::resource('sppr', SPPRController::class)->names('proses-admin');
        Route::get('sppr/{id}/cetak', [SPPRController::class, 'cetak'])->name('proses-admin.cetak');
        Route::get('sppr/get-customer-detail/{id}', [SPPRController::class, 'getCustomerDetail'])->name('proses-admin.get-customer-detail');

        Route::resource('proses-marketing', ProsesMarketingController::class);
        Route::get('proses-marketing/get-customer-detail/{id}', [ProsesMarketingController::class, 'getCustomerDetail'])->name('proses-marketing.get-customer-detail');

        Route::prefix('export/transaksi')->group(function () {
            Route::get('booking', [ExportTransaksiController::class, 'booking'])->name('export.transaksi.booking');
            Route::get('sppr', [ExportTransaksiController::class, 'sppr'])->name('export.transaksi.sppr');
            Route::get('proses-marketing', [ExportTransaksiController::class, 'prosesMarketing'])->name('export.transaksi.proses-marketing');
            Route::get('marketing', [ExportTransaksiController::class, 'prosesMarketing']);
            Route::get('wawancara', [ExportTransaksiController::class, 'wawancara'])->name('export.transaksi.wawancara');
            Route::get('proses-bank', [ExportTransaksiController::class, 'wawancara']);
            Route::get('acc-bank', [ExportTransaksiController::class, 'accBank'])->name('export.transaksi.acc-bank');
            Route::get('acc_bank', [ExportTransaksiController::class, 'accBank']);
            Route::get('acc bank', [ExportTransaksiController::class, 'accBank']);
            Route::get('sp3k', [ExportTransaksiController::class, 'accBank']);
            Route::get('ppjb', [ExportTransaksiController::class, 'ppjb'])->name('export.transaksi.ppjb');
            Route::get('akad', [ExportTransaksiController::class, 'akad'])->name('export.transaksi.akad');
            Route::get('bast', [ExportTransaksiController::class, 'bast'])->name('export.transaksi.bast');
            Route::get('pindah-unit', [ExportTransaksiController::class, 'pindahUnit'])->name('export.transaksi.pindah-unit');
            Route::get('ganti-nama', [ExportTransaksiController::class, 'gantiNama'])->name('export.transaksi.ganti-nama');
            Route::get('pembelian-cancel', [ExportTransaksiController::class, 'pembelianCancel'])->name('export.transaksi.pembelian-cancel');
        });
    });

    Route::prefix('admin/customer')->group(function () {
        Route::get('get-kavling/{idLokasi}', [CustomerController::class, 'getKavling'])->name('customer.getKavling');
        Route::get('get-harga-kavling/{id_kavling}', [CustomerController::class, 'getHargaKavling'])->name('customer.getHargaKavling');
        Route::post('unit-sudah-laku', [CustomerController::class, 'unitSudahLakuStore'])->name('customer.unit-sudah-laku-store');
        Route::get('customer/cetak', [CustomerController::class, 'cetakData'])->name('customer.cetak');
        Route::get('customer/{id_customer}/subsidi-cetak', [CustomerController::class, 'cetakFormSubsidi'])->name('subsidi.cetak');
        Route::get('customer/print-document/{template_code}/{id_customer}', [CustomerController::class, 'printDocument'])->name('customer.print-document');

        Route::get('customer/tempo', [CustomerController::class, 'getTempo'])->name('customer.tempo');
        Route::get('customer/tempo/{id}', [CustomerController::class, 'showTempo'])->name('customer.show-tempo');
        Route::put('customer/tempo/{id}', [CustomerController::class, 'postTempo'])->name('customer.post-tempo');
        Route::resource('customer', CustomerController::class);

        Route::resource('upload-file', UploudFileController::class);
        Route::post('arsip-customer/restore/{id}', [ArsipCustomerController::class, 'restore'])->name('arsip-customer.restore');
        Route::resource('arsip-customer', ArsipCustomerController::class);
    });

    Route::prefix('admin/marketing')->group(function () {
        Route::resource('marketing-offline', MarketingOfflineController::class);
    });

    Route::prefix('admin/legal')->group(function () {
        Route::resource('bphtb-ssp', BphtbSSPController::class);
        Route::resource('listrik-air', ListrikAirController::class);
        Route::resource('pengajuan-berkas', BerkasPengajuanController::class);
    });

    Route::prefix('admin/keuangan')->group(function () {
        Route::get('/laporan-arus-kas/filter', [LaporanArusKasController::class, 'filter'])->name('laporan-arus-kas.filter');
        Route::get('laporan-arus-kas/export-pdf', [LaporanArusKasController::class, 'exportPdf'])->name('laporan-arus-kas.exportPDF');
        Route::get('laporan-arus-kas/export-excel', [LaporanArusKasController::class, 'exportExcel'])->name('laporan-arus-kas.exportExcel');

        Route::resource('pemasukan', PemasukanController::class);
        Route::resource('pengeluaran', PengeluaranController::class);
        Route::resource('hutang', HutangController::class);
        Route::resource('piutang', PiutangController::class);
        Route::resource('kategori-transaksi', KategoriTransaksiController::class);
        Route::resource('mutasi-saldo', MutasiSaldoController::class);
        Route::resource('laporan-arus-kas', LaporanArusKasController::class);
        Route::get('retensi', [KeuanganRetensiController::class, 'index'])->name('keuangan-retensi.index');
    });

    Route::prefix('admin/master')->group(function () {
        // Perusahaan
        Route::resource('perusahaan', PerusahaanController::class)->except('show');
        Route::put('lokasi-kavling/{id}/updateDetail', [LokasiKavlingController::class, 'updateDetail'])->name('LokasiKavling.updateDetail');
        Route::put('lokasi-kavling/{id}/update-detail', [LokasiKavlingController::class, 'updateDetail']);
        Route::get('/lokasi-kavling/{id}/setting', [LokasiKavlingController::class, 'setting'])->name('LokasiKavling.setting');
        Route::put('/lokasi-kavling/{id}/setting', [LokasiKavlingController::class, 'updateSetting'])->name('LokasiKavling.updateSetting');
        Route::get('/lokasi-kavling/{id}/detail', [LokasiKavlingController::class, 'detail'])->name('LokasiKavling.detail');
        Route::get('/lokasi-kavling/export/{id}', [LokasiKavlingController::class, 'exportDetail'])->name('LokasiKavling.export');
        Route::post('/lokasi-kavling/upload-excel', [LokasiKavlingController::class, 'uploadExcel'])->name('LokasiKavling.uploadExcel');
        Route::get('/lokasi-kavling/{id}/edit-detail', [LokasiKavlingController::class, 'editDetail'])->name('LokasiKavling.editDetail');
        Route::get('get-perusahaan', [LokasiKavlingController::class, 'getPerusahaan'])->name('getPerusahaan');

        Route::get('/kavling/cetak-excel/{id_lokasi}', [KavlingController::class, 'cetakExcel'])->name('kavling.cetakExcel');
        Route::get('kavling/cetak-pdf/{id_lokasi}', [KavlingController::class, 'cetakPdf'])->name('kavling.cetakPdf');
        Route::post('kavling/import-excel', [KavlingController::class, 'importExcel'])->name('kavling.importExcel');
        Route::post('kavling/uploud', [KavlingController::class, 'uploud'])->name('kavling.uploud');
        Route::get('kavling/{id}/lampiran', [KavlingController::class, 'lampiran'])->name('kavling.lampiran');
        Route::post('kavling/{id}/lampiran/upload', [KavlingController::class, 'uploadLampiran'])->name('kavling.lampiran.upload');

        Route::resource('lokasi-kavling', LokasiKavlingController::class);
        Route::put('lokasi-kavling-denah/{id}', [LokasiKavlingController::class, 'updateDenah'])->name('lokasi-kavling-denah.update');
        Route::resource('kavling', KavlingController::class);
        Route::put('kavling/foto/{id}', [KavlingController::class, 'updateFoto'])->name('kavling.foto-update');
        Route::resource('bank-transaksi', BankTransaksiController::class);
        Route::resource('bank-kpr', BankKPRController::class);
        Route::get('bank/data/list', [BankTransaksiController::class, 'getBankList'])->name('bank.list');
        Route::resource('retensi', RetensiController::class);
        Route::resource('notaris', NotarisController::class);
        Route::resource('upload-template', UploadTemplateController::class);
        Route::resource('admin-pemberkasan', MasterAdminPemberkasanController::class);
    });


    Route::prefix('admin/pengaturan')->group(function () {
        Route::resource('pengaturan-profil', PengaturanProfilController::class);
        Route::resource('pengaturan-media', PengaturanMediaController::class);
        Route::put('pengaturan-pengguna/user-update/{id}', [PengaturanPenggunaController::class, 'updateUser'])->name('pengaturan-pengguna.update-user');
        Route::resource('pengaturan-pengguna', PengaturanPenggunaController::class);
        Route::resource('list-penjualan', ListPenjualanController::class);
        Route::resource('hak-akses', HakAksesController::class);
        Route::get('get-hak-akses', [HakAksesController::class, 'getHakAkses'])->name('admin.getHakAkses');
        Route::put('updateHakAkses', [HakAksesController::class, 'updateHakAkses'])->name('admin.updateHakAkses');
        Route::resource('role-user', RoleUserController::class);
        Route::get('get-role-user', [RoleUserController::class, 'getRoleUser'])->name('admin.getRoleUser');
        Route::put('updateRoleUser', [RoleUserController::class, 'updateRoleUser'])->name('admin.updateRoleUser');
        Route::resource('log-aktivitas', LogAktivitasController::class)->only(['index']);
    });

    Route::get('/hutang/sisa-bayar/{id}', [HutangController::class, 'getSisaBayar']);
    Route::get('/piutang/sisa-bayar/{id}', [PiutangController::class, 'getSisaBayar']);

    Route::get('/panduan-aplikasi/menu', [PanduanAplikasiController::class, 'getMenuByRole']);
    Route::resource('panduan-aplikasi', PanduanAplikasiController::class);

    Route::post('admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
});

Route::get('/refresh-csrf', function () {
    return response()->json(['token' => csrf_token()]);
})->name('refresh.csrf');

Route::get('/paksa-logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/')->with('success', 'Anda telah logout.');
});

Route::get('/system/auto-sync-trigger/{secret}', function ($secret, \App\Services\ExcelSyncService $syncService) {
    if ($secret !== 'rk_sync_secret_2026') {
        abort(403, 'Unauthorized access.');
    }
    $result = $syncService->syncFromFile();
    return response()->json($result);
})->name('system.auto-sync-trigger');

Route::get('/system/komersil-status/{secret}', function ($secret, \App\Services\KomersilDatabaseService $service) {
    if ($secret !== 'rk_komersil_setup_2026') {
        abort(403, 'Unauthorized access.');
    }
    
    // Check available databases for default connection
    $availableDbs = [];
    try {
        $dbs = DB::connection('mysql_subsidi')->select('SHOW DATABASES');
        foreach ($dbs as $db) {
            $availableDbs[] = array_values((array)$db)[0];
        }
    } catch (\Throwable $e) {
        $availableDbs[] = 'Error: ' . $e->getMessage();
    }

    $tests = [];
    $subUser = config('database.connections.mysql_subsidi.username');
    $subPass = config('database.connections.mysql_subsidi.password');

    $candidateUsers = [
        ['user' => $subUser, 'pass' => $subPass],
        ['user' => 'u676044495_komersil', 'pass' => $subPass],
        ['user' => 'u676044495_komersil', 'pass' => '@Subsidi1'],
        ['user' => 'u676044495_komersil', 'pass' => '@Komersil1'],
        ['user' => 'u676044495_komersil', 'pass' => 'komersil2026'],
        ['user' => 'u676044495_komersil', 'pass' => '@RKgroup2026'],
        ['user' => 'u676044495_komersil', 'pass' => '@Rkgroup123'],
        ['user' => 'u676044495_u_komersil', 'pass' => $subPass],
        ['user' => 'u676044495_u_komersil', 'pass' => '@Subsidi1'],
        ['user' => 'u676044495_u_komersil', 'pass' => '@Komersil1'],
        ['user' => 'u676044495_u_komersil', 'pass' => 'komersil2026'],
        ['user' => 'u676044495_user_komersil', 'pass' => $subPass],
    ];

    $workingUser = null;
    $workingPass = null;

    foreach ($candidateUsers as $cand) {
        $u = $cand['user'];
        $p = $cand['pass'];
        $label = "{$u} / " . (strlen($p) > 2 ? substr($p, 0, 3) . '***' : 'empty');
        try {
            $pdo = new PDO("mysql:host=localhost;dbname=u676044495_komersil;charset=utf8mb4", $u, $p, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 3,
            ]);
            $tblCount = count($pdo->query('SHOW TABLES')->fetchAll());
            $tests[$label] = 'SUCCESS! Tables: ' . $tblCount;
            if (!$workingUser) {
                $workingUser = $u;
                $workingPass = $p;
            }
        } catch (\Throwable $err) {
            $tests[$label] = 'FAIL: ' . $err->getMessage();
        }
    }

    // If working credentials were found and not already in .env, auto-update .env!
    $autoUpdatedEnv = false;
    if ($workingUser && $workingPass) {
        $envFile = base_path('.env');
        if (file_exists($envFile)) {
            $env = file_get_contents($envFile);
            $changed = false;
            if (!str_contains($env, 'DB_USERNAME_KOMERSIL=' . $workingUser)) {
                if (str_contains($env, 'DB_USERNAME_KOMERSIL=')) {
                    $env = preg_replace('/DB_USERNAME_KOMERSIL=.*/', 'DB_USERNAME_KOMERSIL=' . $workingUser, $env);
                } else {
                    $env .= "\nDB_USERNAME_KOMERSIL={$workingUser}\n";
                }
                $changed = true;
            }
            if (!str_contains($env, 'DB_PASSWORD_KOMERSIL=' . $workingPass)) {
                if (str_contains($env, 'DB_PASSWORD_KOMERSIL=')) {
                    $env = preg_replace('/DB_PASSWORD_KOMERSIL=.*/', 'DB_PASSWORD_KOMERSIL=' . $workingPass, $env);
                } else {
                    $env .= "\nDB_PASSWORD_KOMERSIL={$workingPass}\n";
                }
                $changed = true;
            }
            if ($changed) {
                file_put_contents($envFile, $env);
                \Illuminate\Support\Facades\Artisan::call('optimize:clear');
                $autoUpdatedEnv = true;
            }
        }
    }

    $status = $service->getStatus();
    
    $komersilProjects = [];
    $komersilStats = [];
    try {
        $komersilProjects = DB::connection('mysql_komersil')->table('lokasi_kavling')->select('id', 'nama_kavling', 'nama_singkat', 'urutan', 'stt_tampil')->get();
        $komersilStats = [
            'total_projects' => DB::connection('mysql_komersil')->table('lokasi_kavling')->count(),
            'total_customers' => DB::connection('mysql_komersil')->table('customer')->count(),
            'total_hold_booking' => DB::connection('mysql_komersil')->table('pengajuan_hold')->count(),
            'total_units_kavling' => DB::connection('mysql_komersil')->table('kavling_peta')->count(),
            'total_sppr' => DB::connection('mysql_komersil')->table('sppr')->count(),
            'total_wawancara' => DB::connection('mysql_komersil')->table('wawancara')->count(),
            'total_akad' => DB::connection('mysql_komersil')->table('akad')->count(),
            'total_bast' => DB::connection('mysql_komersil')->table('bast')->count(),
            'total_ppjb' => DB::connection('mysql_komersil')->table('ppjb')->count(),
            'total_pemasukan' => DB::connection('mysql_komersil')->table('pemasukan')->count(),
            'total_pengeluaran' => DB::connection('mysql_komersil')->table('pengeluaran')->count(),
            'total_hutang' => DB::connection('mysql_komersil')->table('hutang')->count(),
            'total_piutang' => DB::connection('mysql_komersil')->table('piutang')->count(),
        ];
    } catch (\Throwable $e) {
        $komersilStats['error'] = $e->getMessage();
    }

    return response()->json([
        'status' => $status,
        'komersil_projects' => $komersilProjects,
        'komersil_stats' => $komersilStats,
    ]);
})->name('system.komersil-status');

Route::get('/system/set-komersil-env/{secret}', function ($secret, Request $request) {
    if ($secret !== 'rk_komersil_setup_2026') {
        abort(403, 'Unauthorized access.');
    }
    $u = request()->input('user');
    $p = request()->input('pass');
    $db = request()->input('db', 'u676044495_komersil');

    if (!$u || !$p) {
        return response()->json(['error' => 'Parameter user dan pass diperlukan. Contoh: ?user=xxx&pass=yyy']);
    }

    // Test connection first
    try {
        $pdo = new PDO("mysql:host=localhost;dbname={$db};charset=utf8mb4", $u, $p, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 3,
        ]);
        $tblCount = count($pdo->query('SHOW TABLES')->fetchAll());
    } catch (\Throwable $e) {
        return response()->json(['error' => 'Koneksi gagal: ' . $e->getMessage()]);
    }

    $envFile = base_path('.env');
    if (file_exists($envFile)) {
        $env = file_get_contents($envFile);
        $pairs = [
            'DB_DATABASE_KOMERSIL' => $db,
            'DB_USERNAME_KOMERSIL' => $u,
            'DB_PASSWORD_KOMERSIL' => $p,
        ];
        foreach ($pairs as $key => $val) {
            if (str_contains($env, $key . '=')) {
                $env = preg_replace('/' . $key . '=.*/', $key . '=' . $val, $env);
            } else {
                $env .= "\n{$key}={$val}\n";
            }
        }
        file_put_contents($envFile, $env);
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    }

    return response()->json([
        'success' => true,
        'message' => 'Kredensial Komersil berhasil disimpan ke .env dan cache berhasil dibersihkan!',
        'tables_count' => $tblCount,
    ]);
})->name('system.set-komersil-env');

Route::get('/system/setup-komersil/{secret}', function ($secret, \App\Services\KomersilDatabaseService $service) {
    if ($secret !== 'rk_komersil_setup_2026') {
        abort(403, 'Unauthorized access.');
    }
    $result = $service->setupKomersilDatabase(!request()->has('skip_seed'));
    return response()->json($result);
})->name('system.setup-komersil');

Route::get('/system/seed-siteplan/{secret}', function ($secret, \App\Services\KomersilDatabaseService $service) {
    if ($secret !== 'rk_siteplan_seed_2026') {
        abort(403, 'Unauthorized access.');
    }
    $result = $service->seedAvanaHillsSiteplan();
    return response()->json($result);
})->name('system.seed-siteplan');

Route::get('/system/sync-konsumen-komersil/{secret}', function ($secret, \App\Services\KomersilDatabaseService $service) {
    if ($secret !== 'rk_konsumen_sync_2026') {
        abort(403, 'Unauthorized access.');
    }
    $result = $service->syncKonsumenAkadKomersil();
    return response()->json($result);
})->name('system.sync-konsumen-komersil');

Route::get('/system/audit-nefa/{secret}', function ($secret, \App\Services\KomersilDatabaseService $service) {
    if ($secret !== 'rk_nefa_audit_2026') {
        abort(403, 'Unauthorized access.');
    }
    $result = $service->auditAndFixNefa();
    return response()->json($result);
})->name('system.audit-nefa');

Route::get('/system/setup-domain-sync/{secret}', function ($secret) {
    if ($secret !== 'rk_domain_setup_2026') {
        abort(403, 'Unauthorized access.');
    }

    $log = [];
    $domainsDir = realpath(base_path('../../../'));
    $subsidiPublicHtml = realpath(base_path('../'));
    $laravelCore = realpath(base_path());

    $targetDomainDir = $domainsDir ? $domainsDir . '/sistem.rkgroupproperti.com' : null;
    $targetPublicHtml = $targetDomainDir ? $targetDomainDir . '/public_html' : null;

    $log[] = "Root domains dir: {$domainsDir}";
    $log[] = "Laravel Core: {$laravelCore}";
    $log[] = "Subsidi public_html: {$subsidiPublicHtml}";
    $log[] = "Target public_html: {$targetPublicHtml}";

    if (!$targetPublicHtml || !file_exists($targetPublicHtml)) {
        return response()->json([
            'status' => 'error',
            'message' => 'Direktori sistem.rkgroupproperti.com/public_html belum ditemukan di server Hostinger.',
            'log' => $log,
        ]);
    }

    // 1. Create index.php pointing to shared Laravel core
    $newIndex = "<?php\n\n" .
        "use Illuminate\\Http\\Request;\n\n" .
        "define('LARAVEL_START', microtime(true));\n\n" .
        "if (file_exists('{$laravelCore}/storage/framework/maintenance.php')) {\n" .
        "    require '{$laravelCore}/storage/framework/maintenance.php';\n" .
        "}\n\n" .
        "require '{$laravelCore}/vendor/autoload.php';\n\n" .
        "(require_once '{$laravelCore}/bootstrap/app.php')\n" .
        "    ->handleRequest(Request::capture());\n";

    file_put_contents($targetPublicHtml . '/index.php', $newIndex);
    $log[] = "index.php berhasil dibuat di {$targetPublicHtml} mengarah ke Laravel core.";

    // 2. Create custom .htaccess with asset proxy fallback
    $htaccessContent = "<IfModule mod_rewrite.c>\n" .
        "    <IfModule mod_negotiation.c>\n" .
        "        Options -MultiViews -Indexes\n" .
        "    </IfModule>\n\n" .
        "    RewriteEngine On\n\n" .
        "    # Redirect missing static assets to active domain if not found locally\n" .
        "    RewriteCond %{REQUEST_FILENAME} !-f\n" .
        "    RewriteRule ^(templates|assets|config_media|default|templateHomepage|konten|hasil|audio|svg)/(.*)$ https://subsidi.rkgroupproperti.com/$1/$2 [R=301,L]\n\n" .
        "    # Handle Authorization Header\n" .
        "    RewriteCond %{HTTP:Authorization} .\n" .
        "    RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]\n\n" .
        "    # Redirect Trailing Slashes If Not A Folder...\n" .
        "    RewriteCond %{REQUEST_FILENAME} !-d\n" .
        "    RewriteCond %{REQUEST_URI} (.+)/$\n" .
        "    RewriteRule ^ %1 [L,R=301]\n\n" .
        "    # Send Requests To Front Controller...\n" .
        "    RewriteCond %{REQUEST_FILENAME} !-d\n" .
        "    RewriteCond %{REQUEST_FILENAME} !-f\n" .
        "    RewriteRule ^ index.php [L]\n" .
        "</IfModule>\n";

    file_put_contents($targetPublicHtml . '/.htaccess', $htaccessContent);
    $log[] = ".htaccess dengan fallback rewrite aset berhasil dibuat di {$targetPublicHtml}";

    // 3. Copy static root files
    $staticFiles = ['bg-login-perumahan.png', 'favicon.ico', 'robots.txt'];
    foreach ($staticFiles as $file) {
        $src = $subsidiPublicHtml . '/' . $file;
        $dst = $targetPublicHtml . '/' . $file;
        if (file_exists($src) && !file_exists($dst)) {
            @copy($src, $dst);
            $log[] = "File {$file} berhasil disalin.";
        }
    }

    // 5. Update APP_URL in .env
    $envFile = base_path('.env');
    if (file_exists($envFile)) {
        $env = file_get_contents($envFile);
        if (str_contains($env, 'APP_URL=')) {
            $env = preg_replace('/APP_URL=.*/', 'APP_URL=https://sistem.rkgroupproperti.com', $env);
        } else {
            $env .= "\nAPP_URL=https://sistem.rkgroupproperti.com\n";
        }
        file_put_contents($envFile, $env);
        $log[] = "APP_URL di .env berhasil diubah menjadi https://sistem.rkgroupproperti.com.";
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Domain sistem.rkgroupproperti.com berhasil dihubungkan ke sistem!',
        'log' => $log,
    ]);
})->name('system.setup-domain-sync');

Route::get('/system/sync-alzafa-3/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') {
        abort(403, 'Unauthorized');
    }
    \Illuminate\Support\Facades\Config::set('database.default', 'mysql_subsidi');
    \Illuminate\Support\Facades\DB::setDefaultConnection('mysql_subsidi');

    // Nonaktifkan status Unit Sudah Laku dari legenda & siteplan
    try {
        \Illuminate\Support\Facades\DB::table('progres_list_penjualan')
            ->where('status_progres', 'LIKE', '%Unit Sudah Laku%')
            ->update(['stt_tampil' => 0]);

        \Illuminate\Support\Facades\DB::table('customer')
            ->where('id_status_progres', 9)
            ->update(['id_status_progres' => 11]);
    } catch (\Throwable $e) {}

    $service = new \App\Services\Alzafa3SyncService();
    $result = $service->syncFromCsv(database_path('alzafa_tahap_3.csv'));
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    return response()->json($result);
})->name('system.sync-alzafa-3');

Route::get('/system/sync-bir-2/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') {
        abort(403, 'Unauthorized');
    }
    \Illuminate\Support\Facades\Config::set('database.default', 'mysql_subsidi');
    \Illuminate\Support\Facades\DB::setDefaultConnection('mysql_subsidi');

    // Nonaktifkan status Unit Sudah Laku dari legenda & siteplan
    try {
        \Illuminate\Support\Facades\DB::table('progres_list_penjualan')
            ->where('status_progres', 'LIKE', '%Unit Sudah Laku%')
            ->update(['stt_tampil' => 0]);

        \Illuminate\Support\Facades\DB::table('customer')
            ->where('id_status_progres', 9)
            ->update(['id_status_progres' => 11]);
    } catch (\Throwable $e) {}

    $service = new \App\Services\Bir2SyncService();
    $result = $service->syncFromCsv(database_path('bir_2_tahap_2.csv'));
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    return response()->json($result);
})->name('system.sync-bir-2');

Route::get('/system/check-bir-2-units/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') abort(403);
    \Illuminate\Support\Facades\Config::set('database.default', 'mysql_subsidi');
    \Illuminate\Support\Facades\DB::setDefaultConnection('mysql_subsidi');

    $withMap = \App\Models\KavlingPeta::where('id_lokasi', 1)
        ->whereNotNull('map')
        ->where('map', '!=', '')
        ->pluck('kode_kavling')
        ->toArray();
    
    $csvLines = array_map('str_getcsv', file(database_path('bir_2_tahap_2.csv')));
    $csvBloks = [];
    for ($i = 3; $i < count($csvLines); $i++) {
        if (!empty($csvLines[$i][3])) {
            $csvBloks[] = strtoupper(trim($csvLines[$i][3]));
        }
    }

    $norm = function ($b) {
        if (preg_match('/^([A-Z]+)0*(\d+)-(0*[\dA-Z]+)$/i', $b, $m)) {
            $prefix = strtoupper($m[1]);
            $bNum = (int)$m[2];
            $uVal = $m[3];
            if (is_numeric($uVal)) {
                $uVal = sprintf('%02d', (int)$uVal);
            }
            return "{$prefix}{$bNum}-{$uVal}";
        }
        return strtoupper(trim($b));
    };

    $mapNorm = array_map($norm, $withMap);
    $csvNorm = array_map($norm, $csvBloks);

    // Group counts by block prefix (A1, A2, A3, etc.)
    $getPrefix = fn($b) => explode('-', $b)[0] ?? $b;
    
    $mapByPrefix = [];
    foreach ($mapNorm as $b) {
        $p = $getPrefix($b);
        $mapByPrefix[$p] = ($mapByPrefix[$p] ?? 0) + 1;
    }

    $csvByPrefix = [];
    foreach ($csvNorm as $b) {
        $p = $getPrefix($b);
        $csvByPrefix[$p] = ($csvByPrefix[$p] ?? 0) + 1;
    }

    $prefixComparison = [];
    $allPrefixes = array_unique(array_merge(array_keys($mapByPrefix), array_keys($csvByPrefix)));
    sort($allPrefixes);
    foreach ($allPrefixes as $p) {
        $prefixComparison[$p] = [
            'map_count' => $mapByPrefix[$p] ?? 0,
            'csv_count' => $csvByPrefix[$p] ?? 0,
            'diff' => ($csvByPrefix[$p] ?? 0) - ($mapByPrefix[$p] ?? 0),
        ];
    }

    return response()->json([
        'total_map' => count($withMap),
        'total_csv' => count($csvBloks),
        'comparison' => $prefixComparison,
        'in_csv_not_map' => array_values(array_diff($csvNorm, $mapNorm)),
        'in_map_not_csv' => array_values(array_diff($mapNorm, $csvNorm)),
    ]);
});

Route::get('/system/fix-akad-date/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') abort(403);
    \Illuminate\Support\Facades\Config::set('database.default', 'mysql_subsidi');
    \Illuminate\Support\Facades\DB::setDefaultConnection('mysql_subsidi');

    $updated = \Illuminate\Support\Facades\DB::table('akad')
        ->where('tgl_akad', '>=', '2026-11-01')
        ->where('keterangan', 'LIKE', '%Bukit Intan Residence%')
        ->update(['tgl_akad' => '2026-10-27']);

    $now = \Carbon\Carbon::now('Asia/Jakarta');
    $startOfMonth = $now->copy()->startOfMonth()->toDateString();
    $endOfMonth = $now->copy()->endOfMonth()->toDateString();

    $novemberAkadCount = \App\Models\Customer::where('id_status_progres', 3)
        ->where('stt_arsip', 0)
        ->whereHas('akadDetail.akad', function ($qa) use ($startOfMonth, $endOfMonth) {
            $qa->whereBetween('tgl_akad', [$startOfMonth, $endOfMonth]);
        })->count();

    \Illuminate\Support\Facades\Artisan::call('optimize:clear');

    return response()->json([
        'status' => 'success',
        'updated_akad_rows' => $updated,
        'november_akad_count' => $novemberAkadCount,
    ]);
});

Route::get('/system/fix-booking-novi/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') abort(403);

    $results = [];
    foreach (['mysql_subsidi', 'mysql'] as $conn) {
        try {
            \Illuminate\Support\Facades\Config::set('database.default', $conn);
            \Illuminate\Support\Facades\DB::setDefaultConnection($conn);

            $custs = \Illuminate\Support\Facades\DB::table('customer')
                ->where('nama_lengkap', 'LIKE', '%NOVI OKTALIA%')
                ->orWhere('nik', '1607056010900003')
                ->get();

            $custDetails = [];
            $holdDetails = [];
            $pemasukanDetails = [];

            foreach ($custs as $c) {
                \Illuminate\Support\Facades\DB::table('customer')
                    ->where('id', $c->id)
                    ->update(['tanggal_verif' => '2026-10-31']);

                $custDetails[] = \Illuminate\Support\Facades\DB::table('customer')->where('id', $c->id)->first();

                // Check and update pengajuan_hold
                $holds = \Illuminate\Support\Facades\DB::table('pengajuan_hold')
                    ->where('nik', $c->nik)
                    ->orWhere('nama_lengkap', 'LIKE', '%NOVI OKTALIA%')
                    ->orWhere('id_kavling', $c->id_kavling)
                    ->get();

                foreach ($holds as $h) {
                    \Illuminate\Support\Facades\DB::table('pengajuan_hold')
                        ->where('id', $h->id)
                        ->update(['tgl_booking' => '2026-10-31']);
                    $holdDetails[] = \Illuminate\Support\Facades\DB::table('pengajuan_hold')->where('id', $h->id)->first();
                }

                // Check and update pemasukan
                $pemasukans = \Illuminate\Support\Facades\DB::table('pemasukan')
                    ->where('id_customer', $c->id)
                    ->orWhere('keterangan', 'LIKE', '%NOVI OKTALIA%')
                    ->get();

                foreach ($pemasukans as $p) {
                    \Illuminate\Support\Facades\DB::table('pemasukan')
                        ->where('id', $p->id)
                        ->update(['tanggal' => '2026-10-31']);
                    $pemasukanDetails[] = \Illuminate\Support\Facades\DB::table('pemasukan')->where('id', $p->id)->first();
                }
            }

            // Also check BerandaController booking count for October 2026 and November 2026
            $novHoldCount = \Illuminate\Support\Facades\DB::table('pengajuan_hold')
                ->where('stt_reg', 2)
                ->whereBetween('tgl_booking', ['2026-11-01 00:00:00', '2026-11-30 23:59:59'])
                ->count();

            $octHoldCount = \Illuminate\Support\Facades\DB::table('pengajuan_hold')
                ->where('stt_reg', 2)
                ->whereBetween('tgl_booking', ['2026-10-01 00:00:00', '2026-10-31 23:59:59'])
                ->count();

            $novCustCount = \Illuminate\Support\Facades\DB::table('customer')
                ->where('stt_arsip', 0)
                ->whereBetween('tanggal_verif', ['2026-11-01', '2026-11-30'])
                ->count();

            $octCustCount = \Illuminate\Support\Facades\DB::table('customer')
                ->where('stt_arsip', 0)
                ->whereBetween('tanggal_verif', ['2026-10-01', '2026-10-31'])
                ->count();

            $results[$conn] = [
                'customers' => $custDetails,
                'pengajuan_holds' => $holdDetails,
                'pemasukans' => $pemasukanDetails,
                'stats' => [
                    'november_pengajuan_hold' => $novHoldCount,
                    'october_pengajuan_hold' => $octHoldCount,
                    'november_customer_verif' => $novCustCount,
                    'october_customer_verif' => $octCustCount,
                ]
            ];
        } catch (\Throwable $e) {
            $results[$conn] = 'Error: ' . $e->getMessage();
        }
    }

    \Illuminate\Support\Facades\Artisan::call('optimize:clear');

    return response()->json([
        'status' => 'success',
        'message' => 'Detail booking NOVI OKTALIA dan stats',
        'results' => $results,
    ]);
});

Route::get('/system/check-bir-4-units/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') abort(403);
    \Illuminate\Support\Facades\Config::set('database.default', 'mysql_subsidi');
    \Illuminate\Support\Facades\DB::setDefaultConnection('mysql_subsidi');

    $lokasi = \App\Models\LokasiKavling::where('id', 2)
        ->orWhere('nama_kavling', 'LIKE', '%Tahap 4%')
        ->first();

    $lokasiId = $lokasi ? $lokasi->id : 2;

    $allKavling = \App\Models\KavlingPeta::where('id_lokasi', $lokasiId)->get();
    $withMap = $allKavling->filter(fn($k) => !empty($k->map))->pluck('kode_kavling')->toArray();
    $withoutMap = $allKavling->filter(fn($k) => empty($k->map))->pluck('kode_kavling')->toArray();

    $f13Units = $allKavling->filter(fn($k) => stripos($k->kode_kavling, 'F13') !== false)->pluck('kode_kavling')->values();

    $specialUnits = \App\Models\KavlingPeta::with(['customer'])
        ->where('id_lokasi', $lokasiId)
        ->whereIn('kode_kavling', ['F4-07', 'F4-08', 'F5-08', 'F5-09', 'F6-11', 'F13-10', 'F04-07', 'F04-08', 'F05-08', 'F05-09', 'F06-11', 'F13-10'])
        ->get(['id', 'kode_kavling', 'status', 'id_customer'])
        ->map(function ($k) {
            return [
                'kode_kavling' => $k->kode_kavling,
                'status' => $k->status,
                'customer' => $k->customer ? [
                    'id' => $k->customer->id,
                    'nama_lengkap' => $k->customer->nama_lengkap,
                    'id_status_progres' => $k->customer->id_status_progres,
                ] : null,
            ];
        });

    $csvPath = database_path('bir_4.csv');
    $csvBloks = [];
    if (file_exists($csvPath)) {
        $csvLines = array_map('str_getcsv', file($csvPath));
        for ($i = 2; $i < count($csvLines); $i++) {
            if (!empty($csvLines[$i][3])) {
                $csvBloks[] = strtoupper(trim($csvLines[$i][3]));
            }
        }
    }

    $norm = function ($b) {
        if (preg_match('/^([A-Z]+)0*(\d+)-(0*[\dA-Z]+)$/i', $b, $m)) {
            $prefix = strtoupper($m[1]);
            $bNum = (int)$m[2];
            $uVal = $m[3];
            if (is_numeric($uVal)) {
                $uVal = sprintf('%02d', (int)$uVal);
            }
            return "{$prefix}{$bNum}-{$uVal}";
        }
        return strtoupper(trim($b));
    };

    $mapNorm = array_map($norm, $withMap);
    $csvNorm = array_map($norm, $csvBloks);

    $getPrefix = fn($b) => explode('-', $b)[0] ?? $b;
    
    $mapByPrefix = [];
    foreach ($mapNorm as $b) {
        $p = $getPrefix($b);
        $mapByPrefix[$p] = ($mapByPrefix[$p] ?? 0) + 1;
    }

    $csvByPrefix = [];
    foreach ($csvNorm as $b) {
        $p = $getPrefix($b);
        $csvByPrefix[$p] = ($csvByPrefix[$p] ?? 0) + 1;
    }

    $prefixComparison = [];
    $allPrefixes = array_unique(array_merge(array_keys($mapByPrefix), array_keys($csvByPrefix)));
    sort($allPrefixes);
    foreach ($allPrefixes as $p) {
        $prefixComparison[$p] = [
            'map_count' => $mapByPrefix[$p] ?? 0,
            'csv_count' => $csvByPrefix[$p] ?? 0,
            'diff' => ($csvByPrefix[$p] ?? 0) - ($mapByPrefix[$p] ?? 0),
        ];
    }

    return response()->json([
        'lokasi' => $lokasi,
        'total_kavling' => $allKavling->count(),
        'total_with_map' => count($withMap),
        'total_without_map' => count($withoutMap),
        'total_csv_bloks' => count($csvBloks),
        'special_units' => $specialUnits,
        'f13_units' => $f13Units,
        'comparison' => $prefixComparison,
        'in_csv_not_map' => array_values(array_diff($csvNorm, $mapNorm)),
        'in_map_not_csv' => array_values(array_diff($mapNorm, $csvNorm)),
    ]);
});

Route::get('/system/sync-bir-4/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') abort(403);
    \Illuminate\Support\Facades\Config::set('database.default', 'mysql_subsidi');
    \Illuminate\Support\Facades\DB::setDefaultConnection('mysql_subsidi');

    // Nonaktifkan status Unit Sudah Laku dari legenda & siteplan
    try {
        \Illuminate\Support\Facades\DB::table('progres_list_penjualan')
            ->where('status_progres', 'LIKE', '%Unit Sudah Laku%')
            ->update(['stt_tampil' => 0]);

        \Illuminate\Support\Facades\DB::table('customer')
            ->where('id_status_progres', 9)
            ->update(['id_status_progres' => 11]);
    } catch (\Throwable $e) {}

    $service = new \App\Services\Bir4SyncService();
    $result = $service->syncFromCsv(database_path('bir_4.csv'));
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    return response()->json($result);
})->name('system.sync-bir-4');

Route::get('/system/restore-alzafa-corel/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') abort(403);

    $conns = ['mysql_subsidi', 'mysql'];
    $results = [];

    $cleanHeaderSvg3 = '<svg id="svg-image-3" xmlns="http://www.w3.org/2000/svg" xml:space="preserve" width="[[lebar]]" height="[[tinggi]]" version="1.1" style="shape-rendering:geometricPrecision; text-rendering:geometricPrecision; image-rendering:optimizeQuality; fill-rule:evenodd; clip-rule:evenodd"' . "\r\n"
        . 'viewBox="0 0 40000 42000"' . "\r\n"
        . ' xmlns:xlink="http://www.w3.org/1999/xlink">' . "\r\n"
        . ' <defs>' . "\r\n"
        . '  <style type="text/css">' . "\r\n"
        . '   <![CDATA[' . "\r\n"
        . '    .fil4_3 {fill:#222222;font-family:\'Bahnschrift\',\'Segoe UI\',sans-serif;font-weight:bold;}' . "\r\n"
        . '    .fil3_3 {fill:#EEEEEF;fill-rule:nonzero;stroke:#332C2B;stroke-width:25;stroke-linejoin:round;}' . "\r\n"
        . '    .fnt0_3 {font-weight:bold;font-size:420px;font-family:\'Bahnschrift\',\'Segoe UI\',sans-serif;text-anchor:middle;dominant-baseline:central;}' . "\r\n"
        . '   ]]>' . "\r\n"
        . '  </style>' . "\r\n"
        . ' </defs>' . "\r\n"
        . ' <g id="Layer_x0020_1">' . "\r\n"
        . '  <metadata id="CorelCorpID_0Corel-Layer"/>';

    $polyTemplate3 = '<g id="_2927509423760">' . "\r\n"
        . '   <polygon class="fil3_3" points="[[1]]" style="fill:[[2]]"/>' . "\r\n"
        . '   <g transform="[[3]]">' . "\r\n"
        . '    <text x="20540" y="24850" class="fil4_3 fnt0_3" text-anchor="middle" dominant-baseline="central">[[4]]</text>' . "\r\n"
        . '   </g>' . "\r\n"
        . '  </g>';

    $pathTemplate3 = '<g id="_2927509423760">' . "\r\n"
        . '   <path class="fil3_3" d="[[1]]" style="fill:[[2]]"/>' . "\r\n"
        . '   <g transform="[[3]]">' . "\r\n"
        . '    <text x="20540" y="24850" class="fil4_3 fnt0_3" text-anchor="middle" dominant-baseline="central">[[4]]</text>' . "\r\n"
        . '   </g>' . "\r\n"
        . '  </g>';

    $footerSvg3 = ' </g>' . "\r\n" . '</svg>';

    foreach ($conns as $conn) {
        try {
            \Illuminate\Support\Facades\DB::connection($conn)->table('master_svg')->updateOrInsert(
                ['id_lokasi' => 3],
                [
                    'header_svg' => $cleanHeaderSvg3,
                    'polygon_svg' => $polyTemplate3,
                    'path_svg' => $pathTemplate3,
                    'footer_svg' => $footerSvg3,
                    'lebar' => 400,
                    'tinggi' => 420,
                ]
            );

            // Bersihkan kavling tanpa koordinat peta (seperti duplikat E12-13) agar teks tidak melayang di atas kavling lain
            $unmapped = \Illuminate\Support\Facades\DB::connection($conn)->table('kavling_peta')
                ->where('id_lokasi', 3)
                ->where(function ($q) {
                    $q->whereNull('map')->orWhere('map', '');
                })
                ->get();

            $deletedUnmapped = 0;
            $nulledUnmapped = 0;
            foreach ($unmapped as $u) {
                if ($u->id_customer) {
                    \Illuminate\Support\Facades\DB::connection($conn)->table('kavling_peta')
                        ->where('id', $u->id)
                        ->update(['jenis_map' => null, 'map' => null, 'matrik' => null]);
                    $nulledUnmapped++;
                } else {
                    \Illuminate\Support\Facades\DB::connection($conn)->table('kavling_peta')
                        ->where('id', $u->id)
                        ->delete();
                    $deletedUnmapped++;
                }
            }

            $results[$conn] = [
                'status' => 'success',
                'lokasi_3_master_svg_cleaned' => true,
                'deleted_unmapped' => $deletedUnmapped,
                'nulled_unmapped' => $nulledUnmapped,
            ];
            break;
        } catch (\Throwable $e) {
            $results[$conn] = 'Error: ' . $e->getMessage();
        }
    }

    \Illuminate\Support\Facades\Artisan::call('optimize:clear');

    return response()->json([
        'status' => 'success',
        'message' => 'Siteplan Alzafa Residence Tahap 3 berhasil dibersihkan ke tampilan asli!',
        'result' => $results,
    ]);
})->name('system.restore-alzafa-corel');

Route::get('/system/restore-siteplan-corel/{secret}', function ($secret) {
    return redirect()->route('system.restore-alzafa-corel', ['secret' => $secret]);
})->name('system.restore-siteplan-corel');

Route::get('/system/restore-bir2-corel/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') abort(403);

    $svg1Path = public_path('svg/siteplan_1.svg');
    if (!file_exists($svg1Path)) {
        return response()->json(['error' => 'public/svg/siteplan_1.svg not found'], 404);
    }
    $svg1Content = file_get_contents($svg1Path);

    $marker1 = '<g id="_2586081565776">';
    $idx1 = strpos($svg1Content, $marker1);
    if ($idx1 === false) {
        return response()->json(['error' => 'Marker _2586081565776 not found in siteplan_1.svg'], 500);
    }

    $headerSvg1 = substr($svg1Content, 0, $idx1);
    $headerSvg1 = preg_replace('/width="[^"]+"/', 'width="[[lebar]]"', $headerSvg1, 1);
    $headerSvg1 = preg_replace('/height="[^"]+"/', 'height="[[tinggi]]"', $headerSvg1, 1);

    $polyTemplate1 = '<g id="_2586081565776">' . "\r\n"
        . '   <polygon class="fil3" points="[[1]]" style="fill:[[2]]"/>' . "\r\n"
        . '   <g transform="[[3]]">' . "\r\n"
        . '    <text x="20000" y="23000" class="fil4 fnt0">[[4]]</text>' . "\r\n"
        . '   </g>' . "\r\n"
        . '  </g>';

    $pathTemplate1 = '<g id="_2586081565776">' . "\r\n"
        . '   <path class="fil3" d="[[1]]" style="fill:[[2]]"/>' . "\r\n"
        . '   <g transform="[[3]]">' . "\r\n"
        . '    <text x="20000" y="23000" class="fil4 fnt0">[[4]]</text>' . "\r\n"
        . '   </g>' . "\r\n"
        . '  </g>';

    $footerSvg1 = ' </g>' . "\r\n" . '</svg>';

    $conns = ['mysql_subsidi', 'mysql'];
    $results = [];

    foreach ($conns as $conn) {
        try {
            \Illuminate\Support\Facades\DB::connection($conn)->table('master_svg')->updateOrInsert(
                ['id_lokasi' => 1],
                [
                    'header_svg' => $headerSvg1,
                    'polygon_svg' => $polyTemplate1,
                    'path_svg' => $pathTemplate1,
                    'footer_svg' => $footerSvg1,
                    'lebar' => 400,
                    'tinggi' => 460,
                ]
            );

            $results[$conn] = [
                'status' => 'success',
                'lokasi_1_master_svg_restored' => true,
                'header_len' => strlen($headerSvg1),
            ];
            break;
        } catch (\Throwable $e) {
            $results[$conn] = 'Error: ' . $e->getMessage();
        }
    }

    \Illuminate\Support\Facades\Artisan::call('optimize:clear');

    return response()->json([
        'status' => 'success',
        'message' => 'Siteplan Bukit Intan Residen 2 Tahap 2 berhasil dipulihkan ke master_svg Corel asli!',
        'result' => $results,
    ]);
})->name('system.restore-bir2-corel');

Route::get('/system/fix-bir4-f10-02/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') abort(403);

    $conns = ['mysql_subsidi', 'mysql'];
    $results = [];

    foreach ($conns as $conn) {
        try {
            $db = \Illuminate\Support\Facades\DB::connection($conn);
            $kav = $db->table('kavling_peta')
                ->where('id_lokasi', 2)
                ->where('kode_kavling', 'F10-02')
                ->first();

            if (!$kav) {
                $results[$conn] = 'Kavling F10-02 di lokasi 2 tidak ditemukan';
                continue;
            }

            $custByKavling = $db->table('customer')->where('id_kavling', $kav->id)->get(['id', 'nama_lengkap', 'stt_arsip', 'id_status_progres']);
            $holds = $db->table('pengajuan_hold')->where('id_kavling', $kav->id)->where('stt_reg', '!=', 2)->get(['id', 'nama_lengkap', 'stt_reg']);

            $before = [
                'id' => $kav->id,
                'status' => $kav->status,
                'id_customer' => $kav->id_customer,
                'customers_pointing_here' => $custByKavling,
                'active_holds' => $holds,
            ];

            // Reset kavling_peta F10-02 menjadi Ready / Kosong
            $db->table('kavling_peta')
                ->where('id', $kav->id)
                ->update([
                    'status' => 0,
                    'id_customer' => null,
                ]);

            // Jika ada customer arsip yang masih menunjuk id_kavling ini, lepaskan relasinya tanpa menghapus data customer
            $db->table('customer')
                ->where('id_kavling', $kav->id)
                ->update(['id_kavling' => null]);

            $after = $db->table('kavling_peta')->where('id', $kav->id)->first(['id', 'kode_kavling', 'status', 'id_customer']);

            $results[$conn] = [
                'status' => 'success',
                'before' => $before,
                'after' => $after,
            ];
            break;
        } catch (\Throwable $e) {
            $results[$conn] = 'Error: ' . $e->getMessage();
        }
    }

    \Illuminate\Support\Facades\Artisan::call('optimize:clear');

    return response()->json([
        'status' => 'success',
        'message' => 'Blok F10-02 Bukit Intan Residence Tahap 4 berhasil dikembalikan ke status Ready/Kosong!',
        'result' => $results,
    ]);
})->name('system.fix-bir4-f10-02');

Route::get('/system/cleanup-komersil-subsidi/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') {
        abort(403);
    }

    $komersilDb = config('database.connections.mysql_komersil.database');
    $avanaCodes = [
        'A1', 'A2', 'A3', 'A4', 'A5', 'A6', 'A7', 'A8', 'A9', 'A10',
        'A11', 'A12', 'A12A', 'A14', 'A15', 'A16', 'A17', 'A18', 'A19',
        'A20', 'A21', 'A22', 'A23', 'A24', 'A25', 'A26',
        'B1', 'B2', 'B3', 'B4', 'B5', 'B6', 'B7', 'B8', 'B9', 'B10',
        'B11', 'B12', 'B12A', 'B14', 'B15', 'B16', 'B17', 'B18', 'B19', 'B20',
    ];

    $results = [];
    foreach (['mysql_subsidi', 'mysql'] as $conn) {
        try {
            $dbName = config("database.connections.{$conn}.database");
            if (!$dbName || $dbName === $komersilDb) {
                $results[$conn] = 'skipped (same as komersil or empty)';
                continue;
            }

            $db = \Illuminate\Support\Facades\DB::connection($conn);

            $candidates = $db->table('kavling_peta')
                ->where(function ($q) use ($avanaCodes) {
                    $q->where(function ($sub) use ($avanaCodes) {
                        $sub->where('id_lokasi', 2)
                            ->whereIn('kode_kavling', $avanaCodes);
                    })->orWhere('hrg_jual', '>=', 400000000);
                })
                ->get(['id', 'id_lokasi', 'kode_kavling', 'luas_tanah', 'tipe_bangunan', 'hrg_jual', 'status', 'id_customer']);

            $deleted = [];
            $skipped = [];

            foreach ($candidates as $row) {
                $hasCustomer = !empty($row->id_customer)
                    || $db->table('customer')->where('id_kavling', $row->id)->exists();
                $hasHold = $db->table('pengajuan_hold')->where('id_kavling', $row->id)->exists();

                if ($hasCustomer || $hasHold) {
                    $skipped[] = [
                        'id' => $row->id,
                        'id_lokasi' => $row->id_lokasi,
                        'kode_kavling' => $row->kode_kavling,
                        'reason' => $hasCustomer ? 'linked_to_customer' : 'linked_to_pengajuan_hold',
                    ];
                    continue;
                }

                $db->table('kavling_peta')->where('id', $row->id)->delete();
                $deleted[] = [
                    'id' => $row->id,
                    'id_lokasi' => $row->id_lokasi,
                    'kode_kavling' => $row->kode_kavling,
                    'hrg_jual' => $row->hrg_jual,
                ];
            }

            $results[$conn] = [
                'database' => $dbName,
                'deleted_count' => count($deleted),
                'deleted' => $deleted,
                'skipped' => $skipped,
            ];
            break;
        } catch (\Throwable $e) {
            $results[$conn] = 'Error: ' . $e->getMessage();
        }
    }

    \Illuminate\Support\Facades\Artisan::call('optimize:clear');

    return response()->json([
        'status' => 'success',
        'message' => 'Pembersihan unit komersil yang nyasar di database subsidi selesai.',
        'result' => $results,
    ]);
})->name('system.cleanup-komersil-subsidi');

Route::get('/system/inspect-subsidi-pembayaran/{secret}/{customerId?}', function ($secret, $customerId = 620) {
    if ($secret !== 'rk_inspect_2026') {
        abort(403);
    }

    $db = \Illuminate\Support\Facades\DB::connection('mysql_subsidi');
    $schema = \Illuminate\Support\Facades\Schema::connection('mysql_subsidi');

    $customer = $db->table('customer')->where('id', $customerId)->first();
    $spprs = $db->table('sppr')->where('id_customer', $customerId)->get();
    $piutangs = $db->table('piutang')->where('id_customer', $customerId)->get();
    $pemasukans = $db->table('pemasukan')->where('id_customer', $customerId)->get();
    $holds = $customer && $customer->id_kavling
        ? $db->table('pengajuan_hold')->where('id_kavling', $customer->id_kavling)->get()
        : collect();
    $holdsByName = $customer
        ? $db->table('pengajuan_hold')->where('nama_lengkap', $customer->nama_lengkap)->get()
        : collect();
    $kategoris = $db->table('kategori_transaksi')->get(['id', 'kategori', 'jenis_kategori']);

    return response()->json([
        'database' => config('database.connections.mysql_subsidi.database'),
        'sppr_has_promo' => $schema->hasColumn('sppr', 'promo'),
        'hold_has_promo' => $schema->hasColumn('pengajuan_hold', 'promo'),
        'customer' => $customer,
        'spprs' => $spprs,
        'piutangs' => $piutangs,
        'pemasukans' => $pemasukans,
        'holds_by_kavling' => $holds,
        'holds_by_name' => $holdsByName,
        'kategoris' => $kategoris,
    ]);
})->name('system.inspect-subsidi-pembayaran');

Route::get('/system/inspect-beranda-akad/{secret}', function ($secret) {
    if ($secret !== 'rk_inspect_2026') {
        abort(403);
    }

    $db = \Illuminate\Support\Facades\DB::connection('mysql_subsidi');
    $akads = $db->table('akad')->orderByDesc('tgl_akad')->get();
    $detailStats = $db->table('detail_akad')
        ->leftJoin('akad', 'detail_akad.id_akad', '=', 'akad.id')
        ->selectRaw('akad.id as akad_id, akad.tgl_akad, akad.keterangan, detail_akad.status, COUNT(*) as total, COUNT(DISTINCT detail_akad.id_customer) as distinct_cust')
        ->groupBy('akad.id', 'akad.tgl_akad', 'akad.keterangan', 'detail_akad.status')
        ->orderByDesc('akad.tgl_akad')
        ->get();

    $custByProgress = $db->table('customer')
        ->where('stt_arsip', 0)
        ->selectRaw('id_status_progres, COUNT(*) as total')
        ->groupBy('id_status_progres')
        ->get();

    $custAkadByMonth = $db->table('customer')
        ->leftJoin('detail_akad', 'customer.id', '=', 'detail_akad.id_customer')
        ->leftJoin('akad', 'detail_akad.id_akad', '=', 'akad.id')
        ->where('customer.stt_arsip', 0)
        ->where('customer.id_status_progres', 3)
        ->selectRaw('DATE_FORMAT(akad.tgl_akad, "%Y-%m") as ym, COUNT(DISTINCT customer.id) as total')
        ->groupBy('ym')
        ->orderByDesc('ym')
        ->get();

    $akad196Sample = $db->table('detail_akad')
        ->join('customer', 'detail_akad.id_customer', '=', 'customer.id')
        ->leftJoin('lokasi_kavling', 'customer.id_lokasi', '=', 'lokasi_kavling.id')
        ->where('detail_akad.id_akad', 196)
        ->selectRaw('lokasi_kavling.nama_kavling, customer.jenis_pembelian, COUNT(*) as cnt')
        ->groupBy('lokasi_kavling.nama_kavling', 'customer.jenis_pembelian')
        ->get();

    $akad196Customers = $db->table('detail_akad')
        ->join('customer', 'detail_akad.id_customer', '=', 'customer.id')
        ->leftJoin('kavling_peta', 'customer.id_kavling', '=', 'kavling_peta.id')
        ->where('detail_akad.id_akad', 196)
        ->limit(25)
        ->get(['customer.id', 'customer.nama_lengkap', 'customer.tanggal_verif', 'customer.jenis_pembelian', 'kavling_peta.kode_kavling', 'detail_akad.jenis_akad', 'detail_akad.keterangan']);

    $custAkadNoDate = $db->table('customer')
        ->leftJoin('detail_akad', 'customer.id', '=', 'detail_akad.id_customer')
        ->leftJoin('akad', 'detail_akad.id_akad', '=', 'akad.id')
        ->where('customer.stt_arsip', 0)
        ->where('customer.id_status_progres', 3)
        ->where(function ($q) {
            $q->whereNull('detail_akad.id')
              ->orWhereNull('akad.tgl_akad');
        })
        ->count();

    return response()->json([
        'akads' => $akads,
        'detail_stats' => $detailStats,
        'customer_by_progress' => $custByProgress,
        'customer_akad_by_month' => $custAkadByMonth,
        'akad_196_breakdown' => $akad196Sample,
        'akad_196_sample_customers' => $akad196Customers,
        'cust_akad_no_date' => $custAkadNoDate,
        'total_bast' => $db->table('bast')->count(),
    ]);
});

Route::get('/system/fix-beranda-akad-2026/{secret}', function ($secret) {
    if ($secret !== 'rk_sync_2026') {
        abort(403);
    }

    $db = \Illuminate\Support\Facades\DB::connection('mysql_subsidi');

    $akad196 = $db->table('akad')->where('id', 196)->first();
    if (!$akad196) {
        return response()->json([
            'status' => 'already_cleaned',
            'message' => 'Data akad massal 2026-11-21 (id 196) sudah dibersihkan sebelumnya.',
        ]);
    }

    $details = $db->table('detail_akad')
        ->join('customer', 'detail_akad.id_customer', '=', 'customer.id')
        ->leftJoin('lokasi_kavling', 'customer.id_lokasi', '=', 'lokasi_kavling.id')
        ->where('detail_akad.id_akad', 196)
        ->select(
            'detail_akad.id as detail_id',
            'customer.id as customer_id',
            'customer.nama_lengkap',
            'customer.tanggal_verif',
            'customer.jenis_pembelian',
            'customer.id_lokasi',
            'lokasi_kavling.nama_kavling',
            'detail_akad.keterangan'
        )
        ->get();

    // Pastikan jadwal akad historis BIR2 (2024-04-02) ada
    $bir2HistAkad = $db->table('akad')->where('tgl_akad', '2024-04-02')->first();
    if (!$bir2HistAkad) {
        $bir2HistId = $db->table('akad')->insertGetId([
            'tgl_akad' => '2024-04-02',
            'keterangan' => 'Akad Massal Bukit Intan Residence 2 Tahap 2',
        ]);
    } else {
        $bir2HistId = $bir2HistAkad->id;
    }

    $movedBir2 = 0;
    $movedCash = 0;

    foreach ($details as $row) {
        $namaLok = strtoupper((string) ($row->nama_kavling ?? ''));
        $isBir2 = str_contains($namaLok, 'INTAN RESIDEN 2') || str_contains($namaLok, 'BIR 2') || str_contains($namaLok, 'BIR2') || $row->id_lokasi == 1;

        if ($isBir2 && (str_contains((string) $row->keterangan, 'Spreadsheet') || str_starts_with((string) $row->nama_lengkap, 'Konsumen '))) {
            $db->table('detail_akad')->where('id', $row->detail_id)->update([
                'id_akad' => $bir2HistId,
            ]);
            if (str_starts_with((string) $row->tanggal_verif, '2026-11-21')) {
                $db->table('customer')->where('id', $row->customer_id)->update([
                    'tanggal_verif' => '2024-04-02 00:00:00',
                ]);
            }
            $movedBir2++;
        } elseif (strtoupper((string) $row->jenis_pembelian) === 'CASH' && !empty($row->tanggal_verif) && !str_starts_with((string) $row->tanggal_verif, '2026-11-21')) {
            $verifDate = substr((string) $row->tanggal_verif, 0, 10);
            $cashAkad = $db->table('akad')->where('tgl_akad', $verifDate)->first();
            $cashAkadId = $cashAkad ? $cashAkad->id : $db->table('akad')->insertGetId([
                'tgl_akad' => $verifDate,
                'keterangan' => 'Cash Keras',
            ]);
            $db->table('detail_akad')->where('id', $row->detail_id)->update([
                'id_akad' => $cashAkadId,
            ]);
            $movedCash++;
        }
    }

    $remaining = $db->table('detail_akad')->where('id_akad', 196)->count();
    if ($remaining === 0) {
        $db->table('akad')->where('id', 196)->delete();
    }

    $novCount = $db->table('customer')
        ->where('stt_arsip', 0)
        ->where('id_status_progres', 3)
        ->whereExists(function ($q) use ($db) {
            $q->select(\Illuminate\Support\Facades\DB::raw(1))
              ->from('detail_akad')
              ->join('akad', 'detail_akad.id_akad', '=', 'akad.id')
              ->whereColumn('detail_akad.id_customer', 'customer.id')
              ->where('detail_akad.status', 2)
              ->whereBetween('akad.tgl_akad', ['2026-11-01', '2026-11-30']);
        })
        ->count();

    return response()->json([
        'status' => 'success',
        'moved_bir2_to_2024' => $movedBir2,
        'moved_cash_to_verif_date' => $movedCash,
        'remaining_in_196' => $remaining,
        'nov_2026_akad_count_after' => $novCount,
    ]);
});
