<?php
namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Pengaturan\HakAksesController;
use App\Models\BankKPR;
use App\Models\Customer;
use App\Models\LokasiKavling;
use App\Models\MarketingOffline;
use App\Models\Notaris;
use App\Models\SPPR;
use App\Models\Wawancara;
use App\Models\WawancaraSp3k;
use App\Traits\LogAktivitasTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

Carbon::setLocale('id');

class WawancaraController extends Controller
{
    use LogAktivitasTrait;

    /**
     * Terapkan filter Proyek, Marketing, dan Bank KPR secara seragam.
     */
    private function applyBaseFilters($query, Request $request): void
    {
        $query->whereHas('customer', function ($q) use ($request) {
            $q->where('stt_arsip', 0);
            if ($request->filled('id_lokasi')) {
                $q->where('id_lokasi', $request->id_lokasi);
            }
            if ($request->filled('id_marketing')) {
                $q->where('id_marketing', $request->id_marketing);
            }
        });

        if ($request->filled('id_bank_kpr')) {
            $query->where('id_bank_kpr', $request->id_bank_kpr);
        }
    }

    /**
     * Hitung ringkasan KPI status Proses Bank sesuai filter aktif.
     */
    private function getStatsCounts(Request $request): array
    {
        $baseQuery = Wawancara::query();
        $this->applyBaseFilters($baseQuery, $request);

        $proses = (clone $baseQuery)
            ->where('status', Wawancara::STATUS_PROSES)
            ->whereHas('customer', fn($q) => $q->where('id_status_progres', 7))
            ->count();

        $diterima = (clone $baseQuery)
            ->where('status', Wawancara::STATUS_DITERIMA)
            ->whereHas('customer', fn($q) => $q->where('id_status_progres', 7))
            ->count();

        $ditolak = (clone $baseQuery)
            ->where('status', Wawancara::STATUS_DITOLAK)
            ->count();

        return [
            'aktif'    => $proses + $diterima,
            'proses'   => $proses,
            'diterima' => $diterima,
            'ditolak'  => $ditolak,
        ];
    }

    public function index(Request $request)
    {
        Wawancara::ensureKeputusanColumns();
        $permissions = HakAksesController::getUserPermissions();
        app(AkadController::class)->refreshDeadlineAkad();

        if ($request->ajax()) {
            $statusFilter = $request->input('status_keputusan', 'aktif');

            $data = Wawancara::with([
                'customer.lokasi',
                'customer.kavling',
                'customer.marketing',
                'customer.progres',
                'customer.wawancara.bankKPR',
                'bankKPR',
            ]);

            $this->applyBaseFilters($data, $request);

            switch ($statusFilter) {
                case 'proses':
                    $data->where('status', Wawancara::STATUS_PROSES)
                        ->whereHas('customer', fn($q) => $q->where('id_status_progres', 7));
                    break;
                case 'diterima':
                    $data->where('status', Wawancara::STATUS_DITERIMA)
                        ->whereHas('customer', fn($q) => $q->where('id_status_progres', 7));
                    break;
                case 'ditolak':
                    $data->where('status', Wawancara::STATUS_DITOLAK);
                    break;
                case 'semua':
                    $data->whereIn('status', [
                        Wawancara::STATUS_PROSES,
                        Wawancara::STATUS_DITERIMA,
                        Wawancara::STATUS_DITOLAK,
                        Wawancara::STATUS_SP3K,
                    ]);
                    break;
                case 'aktif':
                default:
                    $data->whereIn('status', [Wawancara::STATUS_PROSES, Wawancara::STATUS_DITERIMA])
                        ->whereHas('customer', fn($q) => $q->where('id_status_progres', 7));
                    break;
            }

            $data->orderByDesc('id');
            $stats = $this->getStatsCounts($request);

            return DataTables::of($data)
                ->with('stats', $stats)
                ->addIndexColumn()
                ->addColumn('tgl_wawancara', function ($row) {
                    $tgl = $row->tgl_wawancara
                        ? Carbon::parse($row->tgl_wawancara)->locale('id')->translatedFormat('d F Y')
                        : '-';
                    if ($row->tgl_keputusan && in_array((int) $row->status, [Wawancara::STATUS_DITERIMA, Wawancara::STATUS_DITOLAK])) {
                        $labelKeputusan = (int) $row->status === Wawancara::STATUS_DITERIMA ? 'Diterima' : 'Ditolak';
                        $tglKeputusan = Carbon::parse($row->tgl_keputusan)->locale('id')->translatedFormat('d M Y');
                        $tgl .= '<br><small class="text-muted">' . $labelKeputusan . ': ' . e($tglKeputusan) . '</small>';
                    }
                    return $tgl;
                })
                ->addColumn('id_customer', function ($row) {
                    $nama = '<strong>' . e($row->customer->nama_lengkap ?? '-') . '</strong>';
                    $telp = ($row->customer && $row->customer->no_telp)
                        ? '<br><small class="text-muted"><i class="fas fa-phone-alt mr-1"></i>' . e($row->customer->no_telp) . '</small>'
                        : '';

                    // Hitung riwayat penolakan sebelumnya jika pengajuan ulang
                    $tolakCount = $row->customer?->wawancara
                        ? $row->customer->wawancara->where('status', Wawancara::STATUS_DITOLAK)->where('id', '!=', $row->id)->count()
                        : 0;
                    $badgeUlang = '';
                    if ($tolakCount > 0 && in_array((int) $row->status, [Wawancara::STATUS_PROSES, Wawancara::STATUS_DITERIMA])) {
                        $badgeUlang = '<br><span class="badge badge-light border text-warning mt-1"><i class="fas fa-redo-alt mr-1"></i>Pengajuan Ulang (' . $tolakCount . 'x ditolak)</span>';
                    }

                    return $nama . $telp . $badgeUlang;
                })
                ->addColumn('marketing', function ($row) {
                    $mkt = $row->customer->marketing->nama_marketing ?? 'Non Marketing';
                    return '<span class="badge bg-secondary">' . e($mkt) . '</span>';
                })
                ->addColumn('lokasi_rumah', function ($row) {
                    $nama = '<strong>' . e($row->customer->lokasi->nama_kavling ?? '-') . '</strong>';
                    $kode = ($row->customer->kavling && $row->customer->kavling->kode_kavling)
                        ? '<br><span class="badge bg-primary text-white">' . e($row->customer->kavling->kode_kavling) . '</span>'
                        : '';
                    return $nama . $kode;
                })
                ->addColumn('id_bank_kpr', function ($row) {
                    $bankNama = $row->bankKPR?->nama ?? '-';
                    $badgeColor = (int) $row->status === Wawancara::STATUS_DITOLAK ? 'badge-danger' : 'badge-success';
                    return '<span class="badge ' . $badgeColor . '"><i class="fas fa-university mr-1"></i>' . e($bankNama) . '</span>';
                })
                ->addColumn('status_progres', function ($row) {
                    $meta = $row->getStatusMeta();
                    $html = '<span class="badge px-2 py-1" style="background-color: ' . $meta['bg'] . '; color: ' . $meta['color'] . '; font-size: 0.78rem;">'
                        . '<i class="' . $meta['icon'] . ' mr-1"></i>' . e($meta['label']) . '</span>';

                    if ((int) $row->status === Wawancara::STATUS_DITERIMA) {
                        $html .= '<div class="mt-1"><small class="text-success font-weight-bold"><i class="fas fa-arrow-right mr-1"></i>Siap Lanjut SP3K</small></div>';
                    } elseif ((int) $row->status === Wawancara::STATUS_DITOLAK) {
                        $custProgres = (int) ($row->customer->id_status_progres ?? 0);
                        if ($custProgres === 10) {
                            $html .= '<div class="mt-1"><small class="text-danger font-weight-bold"><i class="fas fa-undo mr-1"></i>Di Proses Admin (Siap Pindah Bank)</small></div>';
                        } else {
                            $progresNama = $row->customer?->progres?->status_progres ?? 'Dipindahkan';
                            $html .= '<div class="mt-1"><small class="text-muted"><i class="fas fa-exchange-alt mr-1"></i>Status Saat Ini: ' . e($progresNama) . '</small></div>';
                        }
                    } elseif ((int) $row->status === Wawancara::STATUS_SP3K) {
                        $html .= '<div class="mt-1"><small class="text-indigo font-weight-bold"><i class="fas fa-check-double mr-1"></i>Lanjut Menu SP3K</small></div>';
                    } else {
                        $html .= '<div class="mt-1"><small class="text-muted">Menunggu Keputusan Bank</small></div>';
                    }

                    return $html;
                })
                ->addColumn('catatan_wawancara', function ($row) {
                    $parts = [];
                    $catatan = trim(strip_tags($row->catatan_wawancara ?? ''));
                    if ($catatan !== '' && $catatan !== '-') {
                        $parts[] = '<div>' . e(Str::limit($catatan, 120)) . '</div>';
                    }
                    if (!empty($row->alasan_keputusan)) {
                        $isTolak = (int) $row->status === Wawancara::STATUS_DITOLAK;
                        $cls = $isTolak ? 'text-danger' : 'text-success';
                        $lbl = $isTolak ? 'Alasan Ditolak' : 'Catatan Bank';
                        $parts[] = '<div class="' . $cls . ' small mt-1"><strong>' . $lbl . ':</strong> ' . e($row->alasan_keputusan) . '</div>';
                    }
                    return $parts ? implode('', $parts) : '-';
                })
                ->addColumn('action', function ($row) use ($permissions) {
                    $editUrl   = route('proses-bank.edit', $row->id);
                    $deleteUrl = route('proses-bank.destroy', $row->id);
                    $historyUrl = route('proses-bank.riwayat', $row->id_customer);
                    $totalRiwayat = $row->customer?->wawancara ? $row->customer->wawancara->count() : 1;

                    $btn = '<div class="d-flex flex-wrap justify-content-center align-items-center" style="gap: 4px;">';

                    $btn .= '<button type="button" class="btn btn-outline-secondary btn-xs history-button" '
                        . 'data-customer-id="' . e($row->id_customer) . '" '
                        . 'data-url="' . e($historyUrl) . '" '
                        . 'title="Lihat Riwayat Bank">'
                        . '<i class="fas fa-history"></i>' . ($totalRiwayat > 1 ? ' <span class="badge badge-secondary">' . $totalRiwayat . '</span>' : '')
                        . '</button>';

                    if ($permissions['edit']) {
                        $st = (int) $row->status;
                        $custProgres = (int) ($row->customer->id_status_progres ?? 0);

                        if (in_array($st, [Wawancara::STATUS_PROSES, Wawancara::STATUS_DITERIMA]) && $custProgres === 7) {
                            $btn .= '<button type="button" class="btn btn-info btn-xs keputusan-button" '
                                . 'data-id="' . e($row->id) . '" '
                                . 'data-url="' . e($editUrl) . '" '
                                . 'title="Input Keputusan Bank (Terima / Tolak)">'
                                . '<i class="fas fa-clipboard-check mr-1"></i>Keputusan</button>';

                            $sp3kClass = $st === Wawancara::STATUS_DITERIMA
                                ? 'btn btn-success text-white btn-xs font-weight-bold acc-bank-button'
                                : 'btn btn-warning text-white btn-xs acc-bank-button';
                            $sp3kLabel = $st === Wawancara::STATUS_DITERIMA
                                ? '<i class="fas fa-arrow-right mr-1"></i>Lanjut SP3K'
                                : 'SP3K';

                            $btn .= '<button type="button" class="' . $sp3kClass . '" '
                                . 'data-id="' . e($row->id) . '" '
                                . 'data-url="' . e($editUrl) . '">' . $sp3kLabel . '</button>';

                            $btn .= '<button type="button" class="btn btn-primary btn-xs edit-button" '
                                . 'data-id="' . e($row->id) . '" '
                                . 'data-url="' . e($editUrl) . '">Edit</button>';
                        } elseif ($st === Wawancara::STATUS_DITOLAK && $custProgres === 10) {
                            $btn .= '<button type="button" class="btn btn-info btn-xs reapply-button" '
                                . 'data-customer-id="' . e($row->id_customer) . '" '
                                . 'data-customer-nama="' . e($row->customer->nama_lengkap ?? '') . '" '
                                . 'data-customer-kode="' . e($row->customer->kode_customer ?? '') . '" '
                                . 'title="Ajukan Ulang ke Bank Lain">'
                                . '<i class="fas fa-exchange-alt mr-1"></i>Pindah Bank</button>';
                        }
                    }

                    if ($permissions['hapus'] && (int) $row->status !== Wawancara::STATUS_SP3K) {
                        $btn .= '<form action="' . e($deleteUrl) . '" method="POST" style="display:inline;">'
                            . csrf_field()
                            . method_field('DELETE')
                            . '<button type="submit" class="delete-button btn btn-danger btn-xs">Hapus</button></form>';
                    }

                    return $btn . '</div>';
                })
                ->rawColumns(['action', 'tgl_wawancara', 'id_customer', 'marketing', 'lokasi_rumah', 'id_bank_kpr', 'status_progres', 'catatan_wawancara'])
                ->make(true);
        }

        $customerList = Customer::with(['wawancara' => function ($q) {
            $q->where('status', Wawancara::STATUS_DITOLAK)->with('bankKPR')->orderByDesc('id');
        }])
            ->where('stt_arsip', 0)
            ->where('id_status_progres', 10)
            ->orderBy('nama_lengkap')
            ->get();

        $bankKPRList   = BankKPR::orderBy('nama')->get();
        $hari          = Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l');
        $notarisList   = Notaris::all();
        $lokasiList    = LokasiKavling::whereIn('stt_tampil', [1, 3])->orderBy('nama_kavling')->get();
        $marketingList = MarketingOffline::orderBy('nama_marketing')->get();
        $stats         = $this->getStatsCounts($request);
        $preselectCustomerId = $request->query('ajukan_customer');

        return view('admin.transaksi.wawancara.index', compact(
            'permissions',
            'customerList',
            'bankKPRList',
            'hari',
            'notarisList',
            'lokasiList',
            'marketingList',
            'stats',
            'preselectCustomerId'
        ));
    }

    public function detailCustomer($id_customer)
    {
        Wawancara::ensureKeputusanColumns();
        try {
            $data = Customer::with([
                'lokasi',
                'kavling',
                'marketing',
                'piutangs',
                'wawancara.bankKPR',
                'wawancara.wawancaraSp3k' => function ($query) {
                    $query->where('status', 1)->orderByDesc('id');
                },
            ])->find($id_customer);

            if ($data) {
                $sp3k = null;

                foreach ($data->wawancara as $waw) {
                    $sp = $waw->wawancaraSp3k->first();
                    if ($sp) {
                        $sp3k = $sp;
                        break;
                    }
                }

                $rejectionHistory = $data->wawancara
                    ->where('status', Wawancara::STATUS_DITOLAK)
                    ->sortByDesc('id')
                    ->values()
                    ->map(function ($w) {
                        return [
                            'id'            => $w->id,
                            'id_bank_kpr'   => $w->id_bank_kpr,
                            'bank_nama'     => $w->bankKPR->nama ?? '-',
                            'tgl_wawancara' => $w->tgl_wawancara ? Carbon::parse($w->tgl_wawancara)->translatedFormat('d M Y') : '-',
                            'tgl_keputusan' => $w->tgl_keputusan ? Carbon::parse($w->tgl_keputusan)->translatedFormat('d M Y') : '-',
                            'alasan'        => $w->alasan_keputusan ?: strip_tags($w->catatan_wawancara ?? '-'),
                        ];
                    });

                $sisa_bayar = $data->piutangs->sum('sisa_bayar') - ($sp3k->acc_plafon ?? 0);

                return response()->json([
                    'nik'                   => $data->nik,
                    'alamat_ktp'            => $data->alamat_ktp,
                    'lokasi_rumah'          => ($data->kavling->kode_kavling ?? '-') . ' - ' . ($data->lokasi->nama_kavling ?? '-'),
                    'tipe_bangunan'         => $data->kavling->tipe_bangunan ?? '-',
                    'luas_tanah'            => $data->kavling->luas_tanah ?? '-',
                    'luas_bangunan'         => $data->kavling->luas_bangunan ?? '-',
                    'nama_marketing'        => $data->marketing->nama_marketing ?? 'Non Marketing',
                    'wawancara_sp3k_id'     => $sp3k ? $sp3k->id : null,
                    'wawancara_sp3k_status' => $sp3k ? $sp3k->status : null,
                    'wawancara_acc_plafon'  => $sp3k ? $sp3k->acc_plafon : null,
                    'sisa_bayar'            => $sisa_bayar,
                    'rejection_history'     => $rejectionHistory,
                ]);
            }

            return response()->json([], 404);

        } catch (\Exception $e) {
            Log::error('Error detailCustomer: ' . $e->getMessage(), [
                'id_customer' => $id_customer,
                'trace'       => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan saat mengambil data customer.',
            ], 500);
        }
    }

    public function edit($id)
    {
        Wawancara::ensureKeputusanColumns();
        $list = Wawancara::with(['customer.kavling', 'customer.lokasi', 'bankKPR'])->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data'   => [
                ...$list->toArray(),
                'hari_wawancara'  => $list->tgl_wawancara ? Carbon::parse($list->tgl_wawancara)->locale('id')->translatedFormat('l') : '-',
                'customer_nama'   => $list->customer->nama_lengkap ?? '-',
                'customer_kode'   => $list->customer->kode_customer ?? '',
                'customer_kavling'=> ($list->customer->lokasi->nama_kavling ?? '-') . ' / ' . ($list->customer->kavling->kode_kavling ?? '-'),
                'bank_nama'       => $list->bankKPR->nama ?? '-',
                'status_meta'     => $list->getStatusMeta(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        Wawancara::ensureKeputusanColumns();

        $request->validate([
            'tgl_wawancara'     => 'required|date',
            'id_customer'       => 'required|integer|exists:customer,id',
            'catatan_wawancara' => 'nullable',
            'id_bank_kpr'       => 'required|integer|exists:bank_kpr,id',
        ], [
            'tgl_wawancara.required' => 'Tanggal wawancara wajib diisi.',
            'id_customer.required'   => 'Customer wajib dipilih.',
            'id_bank_kpr.required'   => 'Bank KPR wajib dipilih.',
        ]);

        // Cegah duplikasi proses bank aktif untuk customer yang sama
        $alreadyActive = Wawancara::where('id_customer', $request->id_customer)
            ->whereIn('status', [Wawancara::STATUS_PROSES, Wawancara::STATUS_DITERIMA])
            ->whereHas('customer', fn($q) => $q->where('id_status_progres', 7))
            ->exists();

        if ($alreadyActive) {
            return response()->json([
                'success' => false,
                'errors'  => ['id_customer' => ['Customer ini masih memiliki pengajuan aktif di Proses Bank.']],
            ], 422);
        }

        DB::beginTransaction();
        try {
            $wawancara = Wawancara::create([
                'tgl_wawancara'     => $request->tgl_wawancara,
                'id_bank_kpr'       => $request->id_bank_kpr,
                'id_customer'       => $request->id_customer,
                'catatan_wawancara' => $request->catatan_wawancara ?? '',
                'status'            => Wawancara::STATUS_PROSES,
            ]);

            $customer                    = Customer::findOrFail($request->id_customer);
            $customer->id_status_progres = 7;
            $customer->id_bank_kpr       = $request->id_bank_kpr;
            $customer->save();

            $this->logCreate('Proses Bank', $wawancara->id);

            DB::commit();

            try {
                $bankKpr = BankKPR::find($request->id_bank_kpr);
                $tglBank = Carbon::parse($request->tgl_wawancara)->format('d/m/Y');
                \App\Services\GoogleSheetProgressSyncService::syncCustomer($request->id_customer, [
                    'entriBank'  => $tglBank,
                    'bank'       => $bankKpr->nama ?? '',
                    'keterangan' => 'PROSES BANK',
                ]);
            } catch (\Throwable $e) {
                Log::error("GAS Sync Wawancara store: " . $e->getMessage());
            }

            return response()->json([
                'success' => true,
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack();
            Log::error('Error storing data: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        Wawancara::ensureKeputusanColumns();
        $wawancara = Wawancara::with('customer')->findOrFail($id);

        $request->validate([
            'tgl_wawancara'     => 'required|date',
            'catatan_wawancara' => 'nullable',
            'id_bank_kpr'       => 'required|integer|exists:bank_kpr,id',
        ], [
            'tgl_wawancara.required' => 'Tanggal wawancara wajib diisi.',
            'id_bank_kpr.required'   => 'Bank KPR wajib dipilih.',
        ]);

        DB::beginTransaction();
        try {
            $wawancara->update([
                'tgl_wawancara'     => $request->tgl_wawancara,
                'id_bank_kpr'       => $request->id_bank_kpr,
                'catatan_wawancara' => $request->catatan_wawancara ?? '',
            ]);

            if ($wawancara->customer && in_array((int) $wawancara->status, [Wawancara::STATUS_PROSES, Wawancara::STATUS_DITERIMA])) {
                $wawancara->customer->update([
                    'id_bank_kpr' => $request->id_bank_kpr,
                ]);
            }

            $this->logEdit('Proses Bank', $wawancara->id);

            DB::commit();

            try {
                $bankKpr = BankKPR::find($request->id_bank_kpr);
                $tglBank = Carbon::parse($request->tgl_wawancara)->format('d/m/Y');
                \App\Services\GoogleSheetProgressSyncService::syncCustomer($wawancara->id_customer, [
                    'entriBank'  => $tglBank,
                    'bank'       => $bankKpr->nama ?? '',
                    'keterangan' => (int) $wawancara->status === Wawancara::STATUS_DITERIMA ? 'DITERIMA BANK - SIAP SP3K' : 'PROSES BANK',
                ]);
            } catch (\Throwable $e) {
                Log::error("GAS Sync Wawancara update: " . $e->getMessage());
            }

            return response()->json([
                'success' => true,
            ], 200);
        } catch (\Exception $e) {

            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Input keputusan Bank (Diterima Bank / Ditolak Bank / Reset ke Sedang Proses).
     * Jika Ditolak Bank, status customer otomatis dikembalikan ke Proses Admin (10)
     * agar bisa dipindahkan / diajukan ulang ke Bank lain.
     */
    public function updateKeputusan(Request $request, $id)
    {
        Wawancara::ensureKeputusanColumns();

        $request->validate([
            'keputusan'        => 'required|in:proses,diterima,ditolak',
            'tgl_keputusan'    => 'required|date',
            'alasan_keputusan' => 'required_if:keputusan,ditolak|nullable|string|max:1000',
        ], [
            'keputusan.required'           => 'Keputusan Bank wajib dipilih.',
            'keputusan.in'                 => 'Status keputusan Bank tidak valid.',
            'tgl_keputusan.required'       => 'Tanggal keputusan Bank wajib diisi.',
            'alasan_keputusan.required_if' => 'Alasan penolakan Bank wajib diisi agar tercatat untuk pengajuan ulang.',
        ]);

        $wawancara = Wawancara::with(['customer.lokasi', 'customer.kavling', 'bankKPR'])->findOrFail($id);

        if ((int) $wawancara->status === Wawancara::STATUS_SP3K) {
            return response()->json([
                'success' => false,
                'message' => 'Data ini sudah terbit SP3K sehingga keputusan Bank tidak dapat diubah.',
            ], 422);
        }

        $diprosesOleh = Auth::user()->nama_lengkap ?? Auth::user()->username ?? 'Admin';
        $bankNama     = $wawancara->bankKPR->nama ?? 'Bank';
        $tglFormatted = Carbon::parse($request->tgl_keputusan)->format('d/m/Y');

        DB::beginTransaction();
        try {
            $customer = $wawancara->customer;

            if ($request->keputusan === 'diterima') {
                $wawancara->update([
                    'status'           => Wawancara::STATUS_DITERIMA,
                    'tgl_keputusan'    => $request->tgl_keputusan,
                    'alasan_keputusan' => $request->alasan_keputusan ?? '',
                    'diproses_oleh'    => $diprosesOleh,
                ]);

                if ($customer) {
                    $customer->update([
                        'id_status_progres' => 7,
                        'id_bank_kpr'       => $wawancara->id_bank_kpr,
                    ]);
                }

                $this->logEdit('Proses Bank - Diterima Bank (' . $bankNama . ')', $wawancara->id);
                $message = 'Status diperbarui: Diterima ' . $bankNama . '. Nasabah siap dilanjutkan ke SP3K.';
                $sheetNote = 'DITERIMA BANK (' . $bankNama . ') - SIAP SP3K';
            } elseif ($request->keputusan === 'ditolak') {
                $alasan = trim((string) $request->alasan_keputusan);

                $wawancara->update([
                    'status'           => Wawancara::STATUS_DITOLAK,
                    'tgl_keputusan'    => $request->tgl_keputusan,
                    'alasan_keputusan' => $alasan,
                    'diproses_oleh'    => $diprosesOleh,
                ]);

                if ($customer) {
                    $customer->update([
                        'id_status_progres' => 10, // Kembali ke Proses Admin agar bisa pindah ke Bank lain
                    ]);

                    // Pastikan customer muncul di daftar Proses Admin jika belum punya baris SPPR
                    if (SPPR::where('id_customer', $customer->id)->doesntExist()) {
                        $kodeKavling = $customer->kavling->kode_kavling ?? '-';
                        SPPR::create([
                            'id_customer'              => $customer->id,
                            'no_sppr'                  => str_pad(((int) (SPPR::max('id') ?? 0)) + 1, 3, '0', STR_PAD_LEFT),
                            'nama'                     => $customer->nama_lengkap ?? '-',
                            'alamat'                   => $customer->alamat_ktp ?? '-',
                            'nik'                      => $customer->nik ?? '-',
                            'no_telp'                  => $customer->no_telp ?? '-',
                            'luas_bangunan'            => (int) ($customer->kavling->luas_bangunan ?? 0),
                            'luas_tanah'               => (int) ($customer->kavling->luas_tanah ?? 0),
                            'blok'                     => $kodeKavling,
                            'no'                       => '-',
                            'harga_jual'               => (int) ($customer->hrg_jual ?? 0),
                            'asumsi_plafon_kpr'        => (int) ($customer->estimasi_plafon ?? 0),
                            'biaya_surat_surat'        => (int) ($customer->biaya_surat ?? 0),
                            'peningkatan_mutu'         => (int) ($customer->peningkatan_mutu ?? 0),
                            'total_yang_harus_dibayar' => (int) ($customer->total_harga ?? 0),
                            'jumlah_booking_fee'       => 0,
                            'cicilan_per_bulan'        => 0,
                            'id_marketing'             => $customer->id_marketing,
                            'keterangan'               => 'Pengembalian dari Proses Bank (Ditolak ' . $bankNama . ': ' . $alasan . ')',
                        ]);
                    }
                }

                $this->logEdit('Proses Bank - Ditolak ' . $bankNama . ' -> Kembali ke Proses Admin', $wawancara->id);
                $message = 'Nasabah ditandai Ditolak ' . $bankNama . ' dan dikembalikan ke Proses Admin agar dapat dipindahkan ke Bank lain.';
                $sheetNote = 'PROSES ADMIN (Ditolak ' . $bankNama . ')';
            } else {
                $wawancara->update([
                    'status'           => Wawancara::STATUS_PROSES,
                    'tgl_keputusan'    => $request->tgl_keputusan,
                    'alasan_keputusan' => $request->alasan_keputusan ?? '',
                    'diproses_oleh'    => $diprosesOleh,
                ]);

                if ($customer) {
                    $customer->update([
                        'id_status_progres' => 7,
                        'id_bank_kpr'       => $wawancara->id_bank_kpr,
                    ]);
                }

                $this->logEdit('Proses Bank - Kembalikan Status Sedang Diproses', $wawancara->id);
                $message = 'Status dikembalikan ke Sedang Proses Bank.';
                $sheetNote = 'PROSES BANK';
            }

            DB::commit();

            try {
                \App\Services\GoogleSheetProgressSyncService::syncCustomer($wawancara->id_customer, [
                    'entriBank'  => $wawancara->tgl_wawancara ? Carbon::parse($wawancara->tgl_wawancara)->format('d/m/Y') : $tglFormatted,
                    'bank'       => $bankNama,
                    'keterangan' => $sheetNote,
                ]);
            } catch (\Throwable $e) {
                Log::error("GAS Sync Keputusan Bank: " . $e->getMessage());
            }

            return response()->json([
                'success'     => true,
                'keputusan'   => $request->keputusan,
                'message'     => $message,
                'wawancara_id'=> $wawancara->id,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error updateKeputusan Bank: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan keputusan Bank: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Ambil seluruh riwayat pengajuan Bank untuk 1 customer.
     */
    public function riwayatBank($id_customer)
    {
        Wawancara::ensureKeputusanColumns();

        $customer = Customer::with([
            'lokasi',
            'kavling',
            'progres',
            'wawancara' => function ($q) {
                $q->with(['bankKPR', 'wawancaraSp3k'])->orderByDesc('id');
            },
        ])->findOrFail($id_customer);

        $riwayat = $customer->wawancara->map(function ($item) {
            $meta = $item->getStatusMeta();
            $sp3k = $item->wawancaraSp3k->first();

            return [
                'id'               => $item->id,
                'bank'             => $item->bankKPR->nama ?? '-',
                'tgl_wawancara'    => $item->tgl_wawancara ? Carbon::parse($item->tgl_wawancara)->translatedFormat('d F Y') : '-',
                'tgl_keputusan'    => $item->tgl_keputusan ? Carbon::parse($item->tgl_keputusan)->translatedFormat('d F Y') : null,
                'status_code'      => (int) $item->status,
                'status_label'     => $meta['label'],
                'status_bg'        => $meta['bg'],
                'status_icon'      => $meta['icon'],
                'alasan_keputusan' => $item->alasan_keputusan ?: null,
                'catatan'          => trim(strip_tags($item->catatan_wawancara ?? '')) ?: null,
                'diproses_oleh'    => $item->diproses_oleh ?: null,
                'no_sp3k'          => $sp3k->no_sp3k ?? null,
            ];
        })->values();

        return response()->json([
            'status'   => 'success',
            'customer' => [
                'id'      => $customer->id,
                'nama'    => $customer->nama_lengkap,
                'kode'    => $customer->kode_customer,
                'proyek'  => $customer->lokasi->nama_kavling ?? '-',
                'kavling' => $customer->kavling->kode_kavling ?? '-',
                'progres' => $customer->progres->status_progres ?? '-',
            ],
            'riwayat'  => $riwayat,
        ]);
    }

    public function simpanSp3k(Request $request, $id)
    {
        Wawancara::ensureKeputusanColumns();

        $request->validate([
            'acc_plafon'      => 'required',
            'tenor'           => 'required',
            'tgl_terbit_sp3k' => 'required',
            'no_sp3k'         => 'required',
            'id_notaris'      => 'required',
            'catatan_acc'     => 'nullable',
            'lampiran'        => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'acc_plafon.required'      => 'Acc Plafon wajib diisi.',
            'tenor.required'           => 'Tenor wajib diisi.',
            'tgl_terbit_sp3k.required' => 'Tanggal Terbit SP3K wajib diisi.',
            'no_sp3k.required'         => 'No SP3K wajib diisi.',
            'id_notaris.required'      => 'Notaris wajib diisi.',
            'lampiran.required'        => 'Lampiran wajib diisi.',
            'lampiran.file'            => 'Lampiran harus berupa file.',
            'lampiran.mimes'           => 'Lampiran harus berformat JPG, JPEG, PNG, atau PDF.',
            'lampiran.max'             => 'Ukuran lampiran maksimal 2 MB.',
        ]);

        DB::beginTransaction();
        try {
            $tglTerbit  = Carbon::parse($request->tgl_terbit_sp3k);
            $tglExpired = $tglTerbit->copy()->addDays(90);

            $wawancara = Wawancara::with('customer')->findOrFail($id);

            if ((int) $wawancara->status === Wawancara::STATUS_DITOLAK) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Pengajuan ini sudah berstatus Ditolak Bank. Silakan ajukan ulang ke Bank lain terlebih dahulu.',
                ], 422);
            }

            $filename = '';
            if ($request->hasFile('lampiran')) {
                $file = $request->file('lampiran');
                $ext  = $file->getClientOriginalExtension();

                $filename = Str::random(25) . '.' . $ext;
                $file->move(public_path('assets/SP3K/'), $filename);
            }

            WawancaraSp3k::create([
                'id_wawancara'    => $id,
                'id_bank_kpr'     => $wawancara->id_bank_kpr,
                'acc_plafon'      => str_replace('.', '', $request->acc_plafon),
                'tenor'           => str_replace('.', '', $request->tenor),
                'id_notaris'      => $request->id_notaris,
                'tgl_terbit_sp3k' => $tglTerbit,
                'lampiran'        => $filename,
                'no_sp3k'         => $request->no_sp3k,
                'tgl_expired'     => $tglExpired,
                'catatan_acc'     => $request->catatan_acc ?? '',
                'status'          => 1,
            ]);

            $wawancara->update([
                'status'        => Wawancara::STATUS_SP3K,
                'tgl_keputusan' => $wawancara->tgl_keputusan ?? $tglTerbit->toDateString(),
            ]);

            if ($wawancara->customer) {
                $wawancara->customer->update([
                    'id_status_progres' => 4,
                ]);
            }

            $this->logEdit('Proses Bank SP3K', $id);

            DB::commit();

            try {
                \App\Services\GoogleSheetProgressSyncService::syncCustomer($wawancara->id_customer, [
                    'sp3k'       => $tglTerbit->format('d/m/Y'),
                    'keterangan' => 'SP3K',
                ]);
            } catch (\Throwable $e) {
                Log::error("GAS Sync SP3K: " . $e->getMessage());
            }

            return response()->json([
                'success' => true,
                'message' => 'Data SP3K berhasil disimpan.',
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error saving SP3K data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($id)
    {
        $data = Wawancara::with('customer')->findOrFail($id);
        $wasActive = in_array((int) $data->status, [Wawancara::STATUS_PROSES, Wawancara::STATUS_DITERIMA]);

        if ($data->customer && $wasActive && (int) $data->customer->id_status_progres === 7) {
            $hasSppr = SPPR::where('id_customer', $data->id_customer)->exists();
            $data->customer->update([
                'id_status_progres' => $hasSppr ? 10 : 2,
            ]);
        }

        $this->logDelete('Proses Bank', $id);
        $data->delete();

        return response()->json(['status' => 'success']);
    }

}
