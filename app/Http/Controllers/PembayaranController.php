<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Pengaturan\HakAksesController;
use App\Models\Bank;
use App\Models\Customer;
use App\Models\KategoriTransaksi;
use App\Models\KavlingPeta;
use App\Models\LokasiKavling;
use App\Models\MetodeBayar;
use App\Models\Pemasukan;
use App\Models\PengaturanMedia;
use App\Models\PengaturanProfil;
use App\Models\Perusahaan;
use App\Models\Piutang;
use App\Models\PemasukanRetensi;
use App\Models\Retensi;
use App\Models\ProgresListPenjualan;
use App\Models\SPPR;
use App\Traits\LogAktivitasTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use setasign\Fpdi\Tcpdf\Fpdi;
use TCPDF;
use Yajra\DataTables\Facades\DataTables;

Carbon::setLocale('id');
class PembayaranController extends Controller
{
    use LogAktivitasTrait;

    protected GenerateNumberController $generator;

    public function __construct(GenerateNumberController $generator)
    {
        $this->generator = $generator;
    }

    public function index(Request $request)
    {
        $permissions = HakAksesController::getUserPermissions();

        if ($request->ajax()) {
            $data = Customer::with(['piutangs.kategori', 'pemasukans.kategori',  'progres', 'marketing', 'lokasi', 'kavling'])
                ->with(['pemasukans' => function ($q) {
                    $q->where('keterangan', 'NOT LIKE', 'Biaya ganti nama%');
                }])
                ->whereHas('lokasi')
                ->where('stt_arsip', 0)
                ->orderBy('id', 'desc');

            if ($request->status) {
                if ($request->status == 'Lunas') {
                    $data->whereHas('piutangs', function ($q) {
                        $q->select('id_customer') // jangan pakai *
                            ->groupBy('id_customer')
                            ->havingRaw('SUM(sisa_bayar) = 0');
                    });
                } elseif ($request->status == 'Terhutang') {
                    $data->whereHas('piutangs', function ($q) {
                        $q->select('id_customer')
                            ->groupBy('id_customer')
                            ->havingRaw('SUM(sisa_bayar) > 0');
                    });
                }
            }

            if ($request->progres) {
                $data->where('id_status_progres', $request->progres);
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('customer', function ($row) {
                    $badge = '';
                    if ($row->jenis_pembelian == 'Pembelian Cash') {
                        $badge = '<span class="badge badge-success">' . $row->jenis_pembelian . '</span>';
                    } elseif ($row->jenis_pembelian == 'Cash Bertahap') {
                        $badge = '<span class="badge badge-primary">' . $row->jenis_pembelian . '</span>';
                    } elseif ($row->jenis_pembelian == 'KPR') {
                        $badge = '<span class="badge badge-danger">' . $row->jenis_pembelian . '</span>';
                    }
                    return '<div><strong>' . e($row->nama_lengkap) . '</strong><br>' . e($row->no_telp) . '<br>' . $badge . '</div>';
                })
                ->filterColumn('customer', function ($query, $keyword) {
                    $query->where(function ($q) use ($keyword) {
                        $q->where('nama_lengkap', 'like', "%{$keyword}%")
                            ->orWhere('no_telp', 'like', "%{$keyword}%");
                    });
                })
                ->addColumn('lokasi_unit', function ($row) {
                    $lokasi  = $row->lokasi->nama_kavling ?? '-';
                    $kavling = $row->kavling->kode_kavling ?? '-';
                    return '<strong>' . $lokasi . '</strong><br>' . $kavling;
                })
                ->addColumn('status', function ($row) {
                    $status = $row->progres ? $row->progres->status_progres : '';

                    if ($row->id_marketing == 0) {
                        $marketing = '<span class="badge badge-info">Non Marketing</span>';
                    } else {
                        $marketing = $row->marketing
                            ? '<span class="badge badge-info">' . $row->marketing->nama_marketing . '</span>'
                            : '';
                    }

                    return '<div>' . e($status) . '<br>' . $marketing . '</div>';
                })
                ->addColumn('jumlah_tagihan', function ($row) {
                    $totalTagihan = $row->piutangs->sum('nominal');
                    $totalBayar   = $row->pemasukans->sum('nominal');
                    $sisa         = max($totalTagihan - $totalBayar, 0);

                    if ($sisa == 0 && $totalTagihan > 0) {
                        return '<img src="' . asset('assets/img/lunas.jpg') . '" width="100px">';
                    }

                    $html  = '<span class="badge badge-warning">Tagihan : Rp. ' . number_format($totalTagihan, 0, ',', '.') . '</span><br>';
                    $html .= '<span class="badge badge-success">Sudah Bayar : Rp. ' . number_format($totalBayar, 0, ',', '.') . '</span><br>';
                    $html .= '<span class="badge badge-danger">Sisa Bayar : Rp. ' . number_format($sisa, 0, ',', '.') . '</span>';
                    return $html;
                })
                ->addColumn('action', function ($row) {
                    $editUrl  = route('pembayaran.show', $row->id);
                    $btn      = '<div class="d-flex justify-content-center">';
                    $btn     .= '<a class="btn btn-success btn-sm" href="' . e($editUrl) . '">Detail</a>';
                    $btn     .= '</div>';
                    return $btn;
                })
                ->rawColumns(['customer', 'lokasi_unit', 'status', 'jumlah_tagihan', 'action'])
                ->make(true);
        }

        $progreslists = ProgresListPenjualan::all(['id', 'status_progres']);

        return view('admin.pembayaran.index', compact('permissions', 'progreslists'));
    }

    public function cetakRekap($id)
    {
        Carbon::setLocale('id');

        $customer = Customer::with([
            'piutangs',
            'pemasukans' => function ($q) {
                $q->where('keterangan', 'NOT LIKE', 'Biaya ganti nama%');
            }
        ])->findOrFail($id);

        $lokasi          = null;
        $kavling         = null;
        $perusahaan      = null;
        try {
            $lokasi          = LokasiKavling::find($customer->id_lokasi);
            $kavling         = KavlingPeta::find($customer->id_kavling);
            if ($kavling && $kavling->id_perusahaan) {
                $perusahaan = Perusahaan::find($kavling->id_perusahaan);
            }
            if (! $perusahaan && $lokasi) {
                $perusahaan = $lokasi->perusahaan ? $lokasi->perusahaan->first() : null;
            }
            if (! $perusahaan) {
                $perusahaan = Perusahaan::first();
            }
        } catch (\Throwable $e) {}

        if (! $perusahaan) {
            $perusahaan = (object) [
                'nama_perusahaan' => 'PT UNGGUL PERKASA SRIWIJAYA',
                'alamat_perusahaan' => 'Jl. Sultan M. Mansyur No. 1181 Bukit Lama Palembang',
                'telp_perusahaan' => '0711 441139',
                'kota_penandatangan' => 'Palembang',
                'nama_penandatangan' => 'Admin Keuangan',
                'nama_mengetahui' => 'Pimpinan',
            ];
        }

        $namaPerusahaan   = $lokasi->nama_kavling ?? 'Nama Perusahaan Belum diisi';
        $alamatPerusahaan = $perusahaan->alamat_perusahaan ?? 'Jl. Sultan M. Mansyur No. 1181 Bukit Lama Palembang';
        $telpPerusahaan   = $perusahaan->telp_perusahaan ?? '0711 441139';
        $profilPerusahaan = PengaturanProfil::first();
        $namaProfil       = $profilPerusahaan->nama_perusahaan ?? 'PT. ALAM INDAH SELALU';
        $telpProfil       = $profilPerusahaan->telp ?? '0778-4173387';
        $kopPath         = public_path('assets/img/kop-kwitansi.jpg');
        $pengaturanMedia = PengaturanMedia::where('jenis_data', 'Logo Rekap')->first();
        $logoPath        = null;
        if ($pengaturanMedia && $pengaturanMedia->nama_file) {
            $logoPath = public_path('config_media/' . $pengaturanMedia->nama_file);
        }

        $pdf = new TCPDF('P', 'mm', 'A4');
        $pdf->SetTitle('Rekap Pembayaran' . ' - ' . $customer->nama_lengkap);
        $pdf->AddPage();

        if (file_exists($kopPath)) {
            $pdf->Image($kopPath, 5, 5, 200, 0, 'JPG', '', '', false, 100);

            $pdf->SetFont('helvetica', 'B', 18);
            $pdf->SetTextColor(0, 0, 0);
            $pdf->SetXY(60, 16);
            $pdf->Cell(140, 5, strtoupper($namaPerusahaan), 0, 1, 'C');

            $pdf->SetFont('helvetica', '', 9);
            $pdf->SetX(60);
            $pdf->Cell(140, 4, $alamatPerusahaan, 0, 1, 'C');
            $pdf->SetX(60);
            $pdf->Cell(140, 4, 'Telp: ' . $telpPerusahaan, 0, 1, 'C');

            $lineY1 = 33.5;
            $pdf->SetLineWidth(0.3);
            $pdf->SetDrawColor(0, 0, 0);
            $pdf->Line(9, $lineY1, 200, $lineY1);

            $pdf->SetY(48);
        } else {
            if ($logoPath && file_exists($logoPath)) {
                $pdf->Image($logoPath, 15, 15, 25);
            }

            $pdf->SetXY(57, 14);

            $pdf->SetFont('helvetica', 'B', 20);
            $pdf->SetTextColor(0, 0, 0);
            $pdf->Cell(0, 7, strtoupper($namaPerusahaan), 0, 1, 'L');

            $pdf->SetFont('Times', '', 9);
            $pdf->SetTextColor(0, 0, 0);
            $pdf->Cell(0, 5, $alamatPerusahaan, 0, 1, 'C');
            $pdf->Cell(0, 5, 'Telp: ' . $telpPerusahaan, 0, 1, 'C');

            $pdf->SetXY(0, 32);
            $pdf->SetDrawColor(0, 0, 0);
            $pdf->SetLineWidth(0.7);
            $pdf->Line(10, 42, 200, 42);

            $pdf->SetLineWidth(0.3);
            $pdf->Line(10, 41, 200, 41);

            $pdf->Ln(10);
        }

        $pdf->SetFont('Times', 'B', 10);
        $pdf->SetTextColor(218, 0, 0);
        $pdf->Cell(190, 8, 'TABEL REKAP PEMBAYARAN', 0, 1, 'C');
        $pdf->Ln(3);

        $pdf->SetFont('Times', '', 9);
        $pdf->SetTextColor(0, 0, 0);

        $startY = $pdf->GetY();

        $pdf->SetXY(10, $startY);
        $pdf->Cell(20, 6, 'Nama', 0, 0);
        $pdf->Cell(3, 6, ':', 0, 0);
        $pdf->Cell(60, 6, strtoupper($customer->nama_lengkap), 0, 1);

        $pdf->SetX(10);
        $pdf->Cell(20, 6, 'No. KTP', 0, 0);
        $pdf->Cell(3, 6, ':', 0, 0);
        $pdf->Cell(60, 6, $customer->nik ?? '-', 0, 1);

        $alamatY = $pdf->GetY();
        $pdf->SetXY(10, $alamatY);
        $pdf->Cell(20, 6, 'Alamat', 0, 0);
        $pdf->Cell(3, 6, ':', 0, 0);
        $pdf->MultiCell(55, 6, $customer->alamat_domisili ?? '-', 0, 'L', false, 1);

        $leftSectionBottomY = $pdf->GetY();

        $pdf->SetXY(90, $startY);
        $pdf->Cell(25, 6, 'Blok/Kav', 0, 0);
        $pdf->Cell(3, 6, ':', 0, 0);
        $pdf->Cell(40, 6, $kavling->kode_kavling ?? '-', 0, 1);

        $pdf->SetX(90);
        $pdf->Cell(25, 6, 'Luas Tanah', 0, 0);
        $pdf->Cell(3, 6, ':', 0, 0);
        $pdf->Cell(40, 6, ($kavling->luas_tanah ?? '-') . ' m²', 0, 1);
        $pdf->SetX(90);
        $pdf->Cell(25, 6, 'Luas Bangunan', 0, 0);
        $pdf->Cell(3, 6, ':', 0, 0);
        $pdf->Cell(40, 6, ($kavling->luas_bangunan ?? '-') . ' m²', 0, 1);

        $totalTagihan = $customer->piutangs->sum('nominal');
        $jumlahBayar  = $customer->pemasukans->sum('nominal');
        $sisaRingkas  = max($totalTagihan - ($customer->estimasi_plafon ?? 0) - ($customer->sbum ?? 0) - $jumlahBayar, 0);

        $pdf->SetX(90);
        $pdf->Cell(25, 6, 'Harga Rumah', 0, 0);
        $pdf->Cell(3, 6, ':', 0, 0);
        $pdf->Cell(42, 6, 'Rp. ' . number_format($kavling->hrg_jual ?? 0, 0, ',', '.'), 0, 1);

        $pdf->SetX(90);
        $pdf->Cell(25, 6, 'Jenis Pembelian', 0, 0);
        $pdf->Cell(3, 6, ':', 0, 0);
        $pdf->Cell(42, 6, ': ' . ($customer->jenis_pembelian ?? '-'), 0, 1);

        $detailSectionBottomY = max($leftSectionBottomY, $pdf->GetY());
        $pdf->SetY($detailSectionBottomY);

        $labelX = 138;
        $labelW = 28;
        $valueW = 28;

        $pdf->SetXY($labelX +5, $startY);
        $pdf->Cell($labelW, 6, 'Total Tagihan', 0, 0);
        $pdf->Cell(3, 6, ': Rp.', 0, 0);
        $pdf->Cell($valueW, 6, number_format($totalTagihan, 0, ',', '.'), 0, 1, 'R');

        $pdf->SetX($labelX+5);
        $pdf->Cell($labelW, 6, 'Sudah Dibayar', 0, 0);
        $pdf->Cell(3, 6, ': Rp.', 0, 0);
        $pdf->Cell($valueW, 6, number_format($jumlahBayar, 0, ',', '.'), 0, 1, 'R');

        $pdf->SetX($labelX+5);
        $pdf->Cell($labelW, 6, 'Estimasi Plafon', 0, 0);
        $pdf->Cell(3, 6, ': Rp.', 0, 0);
        $pdf->Cell($valueW, 6, number_format($customer->estimasi_plafon ?? 0, 0, ',', '.'), 0, 1, 'R');

        $pdf->SetX($labelX+5);
        $pdf->Cell($labelW, 6, 'SBUM', 0, 0);
        $pdf->Cell(3, 6, ': Rp.', 0, 0);
        $pdf->Cell($valueW, 6, number_format($customer->sbum ?? 0, 0, ',', '.'), 0, 1, 'R');

        $pdf->SetX($labelX+5);
        $pdf->Cell($labelW, 6, 'Sisa Bayar', 0, 0);
        $pdf->Cell(3, 6, ': Rp.', 0, 0);
        $pdf->Cell($valueW, 6, number_format($sisaRingkas, 0, ',', '.'), 0, 1, 'R');

        $colNo  = 8;
        $colTgl = 30;
        $colKet = 75;
        $colBay = 33;
        $colSis = 34;
        $tableX = 10;

        $pdf->Ln(10);
        $pdf->SetFont('Times', 'B', 9);
        $pdf->SetFillColor(211, 236, 230);
        $pdf->SetXY($tableX, $pdf->GetY());
        $pdf->Cell($colNo, 7, 'No', 1, 0, 'C', true);
        $pdf->Cell($colTgl, 7, 'Tanggal', 1, 0, 'C', true);
        $pdf->Cell($colKet, 7, 'Keterangan', 1, 0, 'L', true);
        $pdf->Cell($colBay, 7, 'Pembayaran', 1, 0, 'C', true);
        $pdf->Cell($colSis, 7, 'Sisa Pembayaran', 1, 1, 'C', true);

        $pdf->SetFont('Times', '', 9);
        $no   = 1;
        $sisa = $totalTagihan - ($customer->estimasi_plafon ?? 0) - ($customer->sbum ?? 0);

        foreach ($customer->pemasukans->sortBy('id') as $byr) {

            $sisa -= $byr->nominal;

            $keterangan = explode('#', $byr->keterangan)[0] ?? '';
            $keteranganText = ($sisa <= 0) ? 'LUNAS' : $keterangan;

            $fill = ($no % 2 == 0)
                ? [255, 243, 243]
                : [255, 255, 255];

            $pdf->SetFillColor(...$fill);

            $startY = $pdf->GetY();
            $startX = $tableX;

            $xKet = $startX + $colNo + $colTgl;
            $pdf->SetXY($xKet, $startY);
            $pdf->MultiCell($colKet, 7, $keteranganText, 1, 'L', true);
            $rowH = max($pdf->GetY() - $startY, 7);

            $pdf->SetXY($startX, $startY);
            $pdf->Cell($colNo, $rowH, $no++, 1, 0, 'C', true);
            $pdf->Cell($colTgl, $rowH, Carbon::parse($byr->tanggal)->translatedFormat('j F Y'), 1, 0, 'C', true);

            $pdf->SetXY($startX + $colNo + $colTgl + $colKet, $startY);
            $pdf->Cell($colBay, $rowH, 'Rp. ' . number_format($byr->nominal, 0, ',', '.'), 1, 0, 'R', true);
            $pdf->Cell($colSis, $rowH, 'Rp. ' . number_format(max($sisa, 0), 0, ',', '.'), 1, 1, 'R', true);

            $pdf->SetY($startY + $rowH);
        }

        $pdf->Ln(10);
        $pdf->SetFont('', '', 8);
        $pdf->SetTextColor(0, 0, 0);
        $catatan = "Catatan:\n"
            . "- Bukti pembayaran dinyatakan sah apabila disertai kwitansi dari tangan pemilik kavling.\n"
            . "- Apabila ada yang mengaku-ngaku petugas kami \"" . $namaProfil . "\" meminta/menagih pembayaran angsuran, harap waspada. HATI-HATI PENIPUAN.\n"
            . "- Konsumen dapat menanyakan atau menghubungi informasi resmi \"" . $namaProfil . "\" di nomor " . $telpProfil . ".";
        $pdf->MultiCell(0, 0, $catatan, 0, 'L');

        $pdf->Ln(15);
        $tanggal = Carbon::now()->translatedFormat('j F Y');
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(60, 6, 'Mengetahui,', 0, 0, 'C');
        $pdf->Cell(70, 6, '', 0, 0);
        $pdf->Cell(60, 6, 'Jambi, ' . $tanggal, 0, 1, 'C');
        $pdf->Cell(60, 6, 'Direktur', 0, 0, 'C');
        $pdf->Cell(70, 6, '', 0, 0);
        $pdf->Cell(60, 6, 'Admin', 0, 1, 'C');
        $pdf->Ln(20);
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(60, 6, $perusahaan->nama_mengetahui ?? '....................', 'B', 0, 'C');
        $pdf->Cell(70, 6, '', 0, 0);
        $pdf->Cell(60, 6, $perusahaan->nama_penandatangan ?? 'ADMIN', 'B', 1, 'C');

        $pdf->Output();
        exit;
    }

    public function cetak($id)
    {
        $pembayaran = Pemasukan::with(['customer.lokasi', 'customer.kavling', 'customer.piutangs.kategori', 'metode', 'kategori'])
            ->where('id', $id)
            ->where('keterangan', 'NOT LIKE', 'Biaya ganti nama%')
            ->firstOrFail();

        $nasabah    = $pembayaran->customer;
        $lokasi     = null;
        $kavling    = null;
        try {
            $lokasi     = $nasabah->lokasi ?? LokasiKavling::find($nasabah->id_lokasi);
            $kavling    = $nasabah->kavling ?? KavlingPeta::find($nasabah->id_kavling);
        } catch (\Throwable $e) {}

        $namaLokasi = strtoupper(($lokasi->nama_kavling ?? '') . ' ' . ($lokasi->nama_singkat ?? ''));

        // Penentuan Perusahaan otomatis sesuai perumahan:
        // 1. Bukit Intan Residence Tahap 4 -> PT Unggul Perkasa Propertindo
        // 2. Alzafa Residence -> PT Alzafa Perkasa Sriwijaya
        // 3. The Ammaia Hills, Avana Hills, Bukit Intan Residence 2 Tahap 2 -> PT Unggul Perkasa Sriwijaya
        $perusahaan = null;
        try {
            if (str_contains($namaLokasi, 'TAHAP 4') || str_contains($namaLokasi, 'BIR4') || str_contains($namaLokasi, 'BIR 4')) {
                $perusahaan = Perusahaan::where('nama_perusahaan', 'LIKE', '%PROPERTINDO%')->first();
            } elseif (str_contains($namaLokasi, 'ALZAFA')) {
                $perusahaan = Perusahaan::where('nama_perusahaan', 'LIKE', '%ALZAFA%')->first();
            } else {
                $perusahaan = Perusahaan::where(function ($q) {
                    $q->where('nama_perusahaan', 'LIKE', '%UNGGUL PERKASA SRIWIJAYA%')
                      ->orWhere(function ($sub) {
                          $sub->where('nama_perusahaan', 'LIKE', '%SRIWIJAYA%')
                              ->where('nama_perusahaan', 'NOT LIKE', '%ALZAFA%');
                      });
                })->first();
            }
        } catch (\Throwable $e) {}

        if (!$perusahaan) {
            try {
                if ($kavling && $kavling->id_perusahaan) {
                    $perusahaan = Perusahaan::find($kavling->id_perusahaan);
                }
                if (!$perusahaan && $lokasi) {
                    $perusahaan = $lokasi->perusahaan ? $lokasi->perusahaan->first() : null;
                }
                if (!$perusahaan) {
                    $perusahaan = Perusahaan::first();
                }
            } catch (\Throwable $e) {}
        }

        if (!$perusahaan) {
            $defaultNama = 'PT UNGGUL PERKASA SRIWIJAYA';
            if (str_contains($namaLokasi, 'TAHAP 4') || str_contains($namaLokasi, 'BIR4') || str_contains($namaLokasi, 'BIR 4')) {
                $defaultNama = 'PT UNGGUL PERKASA PROPERTINDO';
            } elseif (str_contains($namaLokasi, 'ALZAFA')) {
                $defaultNama = 'PT ALZAFA PERKASA SRIWIJAYA';
            }

            $perusahaan = (object) [
                'nama_perusahaan'       => $defaultNama,
                'alamat_perusahaan'     => 'Jl. Sultan M. Mansyur No. 1181 Bukit Lama Palembang',
                'telp_perusahaan'       => '0881-0805-03515',
                'kota_penandatangan'    => 'Palembang',
                'nama_penandatangan'    => 'Admin Keuangan',
                'jabatan_penandatangan' => 'Kasir / Keuangan',
                'nama_mengetahui'       => 'Pimpinan',
            ];
        }

        $blokNomor = '-';
        if ($kavling) {
            if (!empty($kavling->blok) && !empty($kavling->no)) {
                $blokNomor = 'Blok ' . $kavling->blok . ' No. ' . $kavling->no;
            } elseif (!empty($kavling->kode_kavling)) {
                $blokNomor = $kavling->kode_kavling;
            }
        }

        SPPR::ensureExtraColumns();

        // Data Rincian Pembayaran
        $sppr = SPPR::where('id_customer', $nasabah->id)->orderByDesc('id')->first();
        $hargaDasar = $sppr->harga_jual ?? ($nasabah->hrg_jual ?: ($kavling->hrg_jual ?: 0));
        
        $klt = $sppr->biaya_kelebihan_tanah ?? 0;
        if ($klt <= 0 && $nasabah->piutangs) {
            $klt = $nasabah->piutangs->filter(function ($p) {
                $str = strtoupper(($p->kategori->kategori ?? '') . ' ' . ($p->deskripsi ?? ''));
                return str_contains($str, 'KLT') || str_contains($str, 'KELEBIHAN TANAH');
            })->sum('nominal');
        }

        $potongan = $sppr->biaya_lain_lain ?? 0;
        if ($potongan <= 0 && $nasabah->piutangs) {
            $potongan = $nasabah->piutangs->filter(function ($p) {
                $str = strtoupper(($p->kategori->kategori ?? '') . ' ' . ($p->deskripsi ?? ''));
                return str_contains($str, 'POTONGAN') || str_contains($str, 'DISKON');
            })->sum('nominal');
        }

        $isKomersilConn = (DB::getDefaultConnection() === 'mysql_komersil');

        if (! $isKomersilConn) {
            $bookingTerbayar = (int) Pemasukan::where('id_customer', $nasabah->id)
                ->where('keterangan', 'NOT LIKE', 'Biaya ganti nama%')
                ->where('keterangan', 'NOT LIKE', '%PENCAIRAN KPR%')
                ->where(function ($q) {
                    $q->where('id_kategori_transaksi', 1)
                        ->orWhere(function ($subQ) {
                            $subQ->where('id_kategori_transaksi', '!=', 4)
                                ->whereHas('kategori', function ($sub) {
                                    $sub->where('kategori', 'LIKE', '%BOOKING%')->orWhere('kategori', 'LIKE', '%TANDA JADI%');
                                });
                        })
                        ->orWhere('keterangan', 'LIKE', '%BOOKING%')
                        ->orWhere('keterangan', 'LIKE', '%TANDA JADI%');
                })->sum('nominal');

            $dpTerbayar = (int) Pemasukan::where('id_customer', $nasabah->id)
                ->where('id_kategori_transaksi', '!=', 1)
                ->where('keterangan', 'NOT LIKE', 'Biaya ganti nama%')
                ->where('keterangan', 'NOT LIKE', '%PENCAIRAN KPR%')
                ->where(function ($q) {
                    $q->whereHas('kategori', function ($sub) {
                        $sub->where('kategori', 'LIKE', '%DP%')
                            ->orWhere('kategori', 'LIKE', '%UANG MUKA%')
                            ->orWhere('kategori', 'LIKE', '%DOWN PAYMENT%');
                    })
                    ->orWhere(function ($sub) {
                        $sub->where('keterangan', 'LIKE', '%DP%')->orWhere('keterangan', 'LIKE', '%UANG MUKA%');
                    });
                })
                ->where('keterangan', 'NOT LIKE', '%BOOKING%')
                ->sum('nominal');

            $piutangDp = 0;
            if ($nasabah->piutangs) {
                $piutangDp = (int) $nasabah->piutangs->filter(function ($p) {
                    $str = strtoupper(($p->kategori->kategori ?? '') . ' ' . ($p->deskripsi ?? ''));
                    return str_contains($str, 'DP') || str_contains($str, 'UANG MUKA') || str_contains($str, 'DOWN PAYMENT');
                })->sum('nominal');
            }

            $ketDpUpper = strtoupper((string) ($sppr->keterangan_dp ?? ''));
            $isSpprDeducted = $sppr
                && ((int) ($sppr->jumlah_booking_fee ?? 0) > 0)
                && (
                    str_contains($ketDpUpper, 'POTONG BOOKING FEE')
                    || (str_contains($ketDpUpper, 'TOTAL DP') && str_contains($ketDpUpper, 'BOOKING FEE'))
                );

            if ($piutangDp > 0) {
                $totalDp = $piutangDp;
                $bookingRef = $bookingTerbayar > 0
                    ? $bookingTerbayar
                    : ($isSpprDeducted ? (int) ($sppr->jumlah_booking_fee ?? 0) : 0);
                $sisaDp = max(0, $totalDp - $bookingRef - $dpTerbayar);
            } elseif ($isSpprDeducted) {
                $bookingRef = max((int) ($sppr->jumlah_booking_fee ?? 0), $bookingTerbayar);
                $totalDp = (int) ($sppr->nominal_dp ?? 0) + (int) ($sppr->jumlah_booking_fee ?? 0);
                $sisaDp = max(0, $totalDp - $bookingRef - $dpTerbayar);
            } else {
                $totalDp = (int) ($sppr->nominal_dp ?? 0);
                $sisaDp = max(0, $totalDp - $dpTerbayar - $bookingTerbayar);
            }
        } else {
            $bookingTerbayar = (int) Pemasukan::where('id_customer', $nasabah->id)
                ->where(function ($q) {
                    $q->where('id_kategori_transaksi', 1)
                        ->orWhereHas('kategori', function ($sub) {
                            $sub->where('kategori', 'LIKE', '%BOOKING%')->orWhere('kategori', 'LIKE', '%TANDA JADI%');
                        })
                        ->orWhere('keterangan', 'LIKE', '%BOOKING%')
                        ->orWhere('keterangan', 'LIKE', '%TANDA JADI%');
                })->sum('nominal');

            $dpTerbayar = (int) Pemasukan::where('id_customer', $nasabah->id)
                ->where('id_kategori_transaksi', '!=', 1)
                ->where(function ($q) {
                    $q->whereHas('kategori', function ($sub) {
                        $sub->where('kategori', 'LIKE', '%DP%')
                            ->orWhere('kategori', 'LIKE', '%UANG MUKA%')
                            ->orWhere('kategori', 'LIKE', '%DOWN PAYMENT%');
                    })
                    ->orWhere(function ($sub) {
                        $sub->where('keterangan', 'LIKE', '%DP%')->orWhere('keterangan', 'LIKE', '%UANG MUKA%');
                    });
                })
                ->where('keterangan', 'NOT LIKE', '%BOOKING%')
                ->sum('nominal');

            $isSpprDeducted = $sppr
                && ((int) ($sppr->jumlah_booking_fee ?? 0) > 0)
                && str_contains(strtoupper((string) ($sppr->keterangan_dp ?? '')), 'POTONG BOOKING FEE');

            if ($isSpprDeducted) {
                $bookingRef = max((int) ($sppr->jumlah_booking_fee ?? 0), $bookingTerbayar);
                $totalDp = (int) ($sppr->nominal_dp ?? 0) + (int) ($sppr->jumlah_booking_fee ?? 0);
                $sisaDp = max(0, $totalDp - $bookingRef - $dpTerbayar);
            } else {
                $totalDp = (int) ($sppr->nominal_dp ?? 0);
                if ($totalDp <= 0 && $nasabah->piutangs) {
                    $totalDp = (int) $nasabah->piutangs->filter(function ($p) {
                        $str = strtoupper(($p->kategori->kategori ?? '') . ' ' . ($p->deskripsi ?? ''));
                        return str_contains($str, 'DP') || str_contains($str, 'UANG MUKA') || str_contains($str, 'DOWN PAYMENT');
                    })->sum('nominal');
                }
                $sisaDp = max(0, $totalDp - $dpTerbayar - $bookingTerbayar);
            }
        }

        $promo = trim((string) ($sppr->promo ?? ''));
        if ($promo === '') {
            try {
                \App\Models\PengajuanHold::ensurePromoColumn();
                if ($nasabah->id_kavling) {
                    $holdPromo = \App\Models\PengajuanHold::where('stt_reg', 2)
                        ->where('id_kavling', $nasabah->id_kavling)
                        ->orderByDesc('id')
                        ->value('promo');
                    $promo = trim((string) ($holdPromo ?? ''));
                }
                if ($promo === '' && !empty($nasabah->nik)) {
                    $holdPromoNik = \App\Models\PengajuanHold::where('stt_reg', 2)
                        ->where('nik', $nasabah->nik)
                        ->orderByDesc('id')
                        ->value('promo');
                    $promo = trim((string) ($holdPromoNik ?? ''));
                }
            } catch (\Throwable $e) {}
        }
        $promo = $promo !== '' ? $promo : '-';

        $pageFormat = [140, 210];
        $pdf = new TCPDF('L', 'mm', $pageFormat, true, 'UTF-8', false);
        $pdf->SetTitle('Kwitansi - ' . ($pembayaran->no_kwitansi ?? '-'));
        $pdf->SetAuthor('RK Group Property');
        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(false, 0);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage('L', $pageFormat);

        $bgPath = file_exists(public_path('assets/img/bg-kwitansi.png'))
            ? public_path('assets/img/bg-kwitansi.png')
            : (file_exists(public_path('assets/img/bg-kwitansi.jpg')) ? public_path('assets/img/bg-kwitansi.jpg') : public_path('assets/img/kop-kwitansi.jpg'));

        if (file_exists($bgPath)) {
            $pdf->Image($bgPath, 0, 0, 210, 140, '', '', '', false, 300);
        }

        $drawCheck = function ($x, $y, $size = 3) use ($pdf) {
            $pdf->SetFont('zapfdingbats', '', 8.5);
            $pdf->SetTextColor(0, 51, 153);
            $pdf->SetXY($x, $y);
            $pdf->Cell($size, $size, '4', 0, 0, 'C');
            $pdf->SetTextColor(20, 20, 20);
        };

        // 1. Checkbox Perusahaan (Header Atas)
        // Aturan perumahan:
        // - The Ammaia Hills, Avana Hills, Bukit Intan Residence 2 Tahap 2 -> PT Unggul Perkasa Sriwijaya (Y = 4.8)
        // - Alzafa Residence -> PT Alzafa Perkasa Sriwijaya (Y = 9.5)
        // - Bukit Intan Residence Tahap 4 -> PT Unggul Perkasa Propertindo (Y = 14.1)
        if (str_contains($namaLokasi, 'TAHAP 4') || str_contains($namaLokasi, 'BIR4') || str_contains($namaLokasi, 'BIR 4')) {
            $drawCheck(72.3, 14.1);
        } elseif (str_contains($namaLokasi, 'ALZAFA')) {
            $drawCheck(72.3, 9.5);
        } else {
            $drawCheck(72.3, 4.8);
        }

        // 2. Nomor Kwitansi (Font size dibuat lebih kecil agar pas dan rapi di dalam kolom)
        $pdf->SetFont('helvetica', 'B', 7.8);
        $pdf->SetTextColor(20, 20, 20);
        $pdf->SetXY(16.7, 35.8);
        $pdf->Cell(65, 4.2, $pembayaran->no_kwitansi ?? '-', 0, 0, 'L');

        // 3. Nominal Rp
        $pdf->SetFont('helvetica', 'B', 11);
        $pdf->SetTextColor(20, 20, 20);
        $pdf->SetXY(136.0, 35.5);
        $pdf->Cell(56, 5, number_format($pembayaran->nominal, 0, ',', '.') . '', 0, 0, 'L');

        // 4. Telah Terima dari
        $pdf->SetFont('helvetica', '', 9);
        $pdf->SetXY(51, 44.1);
        $pdf->Cell(147, 4.5, strtoupper($nasabah->nama_lengkap ?? '-'), 0, 0, 'L');

        // 5. Uang Sejumlah (terbilang)
        $pdf->SetFont('helvetica', '', 9);
        $pdf->SetXY(51, 50.3);
        $pdf->Cell(147, 4.5, '' . ucwords(trim($this->terbilang($pembayaran->nominal))) . ' Rupiah', 0, 0, 'L');

        // 6. Untuk Pembayaran (Checkbox & Label)
        $kategoriStr = strtoupper(($pembayaran->kategori->kategori ?? '') . ' ' . ($pembayaran->keterangan ?? '') . ' ' . ($pembayaran->keterangan_kategori ?? ''));
        if (str_contains($kategoriStr, 'BOOKING') || str_contains($kategoriStr, 'TANDA JADI')) {
            $drawCheck(51.8, 55.8);
        } elseif (str_contains($kategoriStr, 'DP') || str_contains($kategoriStr, 'UANG MUKA') || str_contains($kategoriStr, 'DOWN PAYMENT')) {
            $drawCheck(76.2, 55.8);
        } elseif (str_contains($kategoriStr, 'KLT') || str_contains($kategoriStr, 'KELEBIHAN TANAH')) {
            $drawCheck(92.2, 55.8);
        } else {
            $drawCheck(109.2, 55.8);
            $labelLain = !empty($pembayaran->keterangan_kategori)
                ? $pembayaran->keterangan_kategori
                : ($pembayaran->kategori->kategori ?? $pembayaran->keterangan ?? '-');
            $pdf->SetFont('helvetica', '', 8.5);
            $pdf->SetXY(127.0, 55.8);
            $pdf->Cell(73, 4.5, $labelLain, 0, 0, 'L');
        }

        // 7. Perumahan / Project
        $pdf->SetFont('helvetica', '', 9);
        $pdf->SetXY(51, 61.5);
        $pdf->Cell(147, 4.5, $lokasi->nama_kavling ?? '-', 0, 0, 'L');

        // 8. Blok / No
        $pdf->SetFont('helvetica', '', 9);
        $pdf->SetXY(51, 67.5);
        $pdf->Cell(147, 4.5, $blokNomor, 0, 0, 'L');

        // 9. Rincian Pembayaran (Kotak Kiri)
        $pdf->SetFont('helvetica', '', 8.5);
        $pdf->SetXY(60, 79.3);
        $pdf->Cell(57, 4.2, $hargaDasar > 0 ? number_format($hargaDasar, 0, ',', '.') : '-', 0, 0, 'L');

        $pdf->SetXY(60, 83.7);
        $pdf->Cell(57, 4.2, $klt > 0 ? number_format($klt, 0, ',', '.') : '-', 0, 0, 'L');

        $pdf->SetXY(60, 88.1);
        $pdf->Cell(57, 4.2, $totalDp > 0 ? number_format($totalDp, 0, ',', '.') : '-', 0, 0, 'L');

        $pdf->SetXY(60, 92.5);
        $pdf->Cell(57, 4.2, $potongan > 0 ? number_format($potongan, 0, ',', '.') : '-', 0, 0, 'L');

        $pdf->SetXY(60, 96.9);
        $pdf->Cell(57, 4.2, $sisaDp > 0 ? number_format($sisaDp, 0, ',', '.') : ($totalDp > 0 ? '0' : '-'), 0, 0, 'L');

        $pdf->SetXY(56.0, 101.3);
        $pdf->Cell(68, 4.2, $promo ?: '-', 0, 0, 'L');

        // 10. Rincian Lainnya (Kotak Kanan)
        $pdf->SetFont('helvetica', '', 8);
        $pdf->setCellHeightRatio(1.5);
        $currentY = 79.4;

        $pdf->SetXY(132.0, $currentY);
        $pdf->MultiCell(66, 4.3, "Metode Pembayaran : " . strtoupper($pembayaran->metode->jenis_bayar ?? 'CASH'), 0, 'L');

        if (!empty($pembayaran->keterangan)) {
            $currentY = $pdf->GetY() + 0.5;
            $pdf->SetXY(132.0, $currentY);
            $pdf->MultiCell(70, 4.3, "Keterangan : " . $pembayaran->keterangan, 0, 'L');
        }

        if (!empty($pembayaran->keterangan_kategori)) {
            $currentY = $pdf->GetY() + 0.5;
            $pdf->SetXY(132.0, $currentY);
            $pdf->MultiCell(70, 4.3, "Keterangan Kategori : " . $pembayaran->keterangan_kategori, 0, 'L');
        }
        $pdf->setCellHeightRatio(1.25);

        // 11. Kota & Tanggal
        $kota = !empty($perusahaan->kota_penandatangan) ? $perusahaan->kota_penandatangan : 'Palembang';
        $tglCarbon = Carbon::parse($pembayaran->tanggal)->locale('id');
        $pdf->SetFont('helvetica', '', 7.5);
        $pdf->SetXY(145.0, 110.0);
        $pdf->Cell(55, 4.5, $kota . ', ' . $tglCarbon->isoFormat('D MMMM Y'), 0, 0, 'C');

        // 12. Nama Penerima (Dikosongkan sesuai permintaan user, tidak menampilkan nama direktur)
        $pdf->SetFont('helvetica', '', 8);
        $pdf->SetXY(145.0, 122.5);
        $pdf->Cell(55, 4.5, '(                                )', 0, 0, 'C');

        $filename = 'Kwitansi-' . ($pembayaran->no_kwitansi ?? 'draft') . '.pdf';
        $pdf->Output($filename, 'I');
        exit;
    }

    private function terbilang($angka)
    {
        $angka = abs($angka);
        $baca  = ["", "Satu", "Dua", "Tiga", "Empat", "Lima", "Enam", "Tujuh", "Delapan", "Sembilan", "Sepuluh", "Sebelas"];
        $hasil = "";

        if ($angka < 12) {
            $hasil = " " . $baca[$angka];
        } elseif ($angka < 20) {
            $hasil = $this->terbilang($angka - 10) . " Belas";
        } elseif ($angka < 100) {
            $hasil = $this->terbilang($angka / 10) . " Puluh" . $this->terbilang($angka % 10);
        } elseif ($angka < 200) {
            $hasil = " Seratus" . $this->terbilang($angka - 100);
        } elseif ($angka < 1000) {
            $hasil = $this->terbilang($angka / 100) . " Ratus" . $this->terbilang($angka % 100);
        } elseif ($angka < 2000) {
            $hasil = " Seribu" . $this->terbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            $hasil = $this->terbilang($angka / 1000) . " Ribu" . $this->terbilang($angka % 1000);
        } elseif ($angka < 1000000000) {
            $hasil = $this->terbilang($angka / 1000000) . " Juta" . $this->terbilang($angka % 1000000);
        }

        return trim($hasil);
    }

    public function show($id)
    {
        $customer = Customer::with([
            'piutangs',
            'lokasi',
            'kavlingPeta',
            'pemasukans' => function ($q) {
                $q->where('keterangan', 'NOT LIKE', 'Biaya ganti nama%');
            }
        ])->findOrFail($id);

        $metodeBayar                = MetodeBayar::all();
        $bankList                   = Bank::all();
        $kategoriTransaksiPemasukan = KategoriTransaksi::where('jenis_kategori', 'PEMASUKAN')
            ->get();

        $kategoriTransaksiTagihan = KategoriTransaksi::orderBy('kategori')->get();

        $piutang = Piutang::where('id_customer', $id)
            ->where('id_kategori_transaksi', '!=', 0)
            ->get();

        $piutang = Piutang::with('kategori')
            ->where('id_customer', $id)
            ->where('id_kategori_transaksi', '!=', 0)
            ->get();

        $retensis = Retensi::orderBy('id')->get();

        $defaultNoKwitansi = '';
        try {
            $defaultNoKwitansi = $this->generator->generateNomorDokumen(
                $customer->lokasi,
                'no_kwitansi',
                Pemasukan::class
            );
        } catch (\Exception $e) {
            $defaultNoKwitansi = '';
        }

        SPPR::ensureExtraColumns();
        $promoCustomer = trim((string) (SPPR::where('id_customer', $id)->orderByDesc('id')->value('promo') ?? ''));
        if ($promoCustomer === '') {
            try {
                \App\Models\PengajuanHold::ensurePromoColumn();
                if ($customer->id_kavling) {
                    $promoCustomer = trim((string) (\App\Models\PengajuanHold::where('stt_reg', 2)
                        ->where('id_kavling', $customer->id_kavling)
                        ->orderByDesc('id')
                        ->value('promo') ?? ''));
                }
                if ($promoCustomer === '' && !empty($customer->nik)) {
                    $promoCustomer = trim((string) (\App\Models\PengajuanHold::where('stt_reg', 2)
                        ->where('nik', $customer->nik)
                        ->orderByDesc('id')
                        ->value('promo') ?? ''));
                }
            } catch (\Throwable $e) {}
        }

        return view('admin.pembayaran.detail', compact(
            'customer',
            'metodeBayar',
            'bankList',
            'kategoriTransaksiPemasukan',
            'kategoriTransaksiTagihan',
            'piutang',
            'retensis',
            'defaultNoKwitansi',
            'promoCustomer'
        ));
    }

    private function getTotalTagihanCustomer($customerId)
    {
        return Piutang::where('id_customer', $customerId)->sum('nominal');
    }

    private function getJumlahBayarCustomer($customerId)
    {
        return Pemasukan::where('id_customer', $customerId)
            ->where('keterangan', 'NOT LIKE', 'Biaya ganti nama%')
            ->where('id_kategori_transaksi', '!=', 4)
            ->sum('nominal');
    }

    private function getSisaBayarCustomer($customerId)
    {
        $customer = Customer::findOrFail($customerId);
        $totalTagihan = $this->getTotalTagihanCustomer($customerId);
        $jumlahBayar = $this->getJumlahBayarCustomer($customerId);

        return max($totalTagihan - ($customer->estimasi_plafon ?? 0) - ($customer->sbum ?? 0) - $jumlahBayar, 0);
    }

    public function detailTagihan(Request $request, $id)
    {
        if ($request->ajax()) {
            $tagihanList  = Piutang::where('id_customer', $id)->orderBy('id')->get();
            $totalTagihan = $tagihanList->sum('nominal');

            return DataTables::of($tagihanList)
                ->addIndexColumn()
                ->addColumn('jumlah_tagihan', function ($row) {
                    return '<div class="input-group input-group-sm" style="max-width:200px; margin-left:auto;">
                        <div class="input-group-prepend"><span class="input-group-text">Rp.</span></div>
                        <input type="text" class="form-control format-number edit-nominal text-right" value="' . number_format($row->nominal, 0, ',', '.') . '" data-id="' . $row->id . '">
                        <div class="input-group-append">
                            <button type="button" class="btn btn-success btn-sm save-nominal" data-id="' . $row->id . '"><i class="fa fa-check"></i></button>
                        </div>
                    </div>';
                })
                ->addColumn('action', function ($row) {
                    if (str_contains($row->deskripsi, 'Harga Rumah')) {
                        return '';
                    }
                    $deleteUrl = route('pembayaran.delete-tagihan', $row->id);
                    return '<form action="' . e($deleteUrl) . '" method="POST" style="display:inline;">' . csrf_field() . method_field('DELETE') . '<button type="submit" class="delete-tagihan btn btn-danger btn-xs">Hapus</button></form>';
                })
                ->rawColumns(['action', 'jumlah_tagihan'])
                ->with('total_tagihan', $totalTagihan)
                ->with('total_tagihan_formatted', number_format($totalTagihan, 0, ',', '.'))
                ->make(true);
        }
    }

    public function tambahTagihan(Request $request, $id)
    {
        $rules = [
            'id_kategori' => 'required',
            'deskripsi'   => 'required',
            'nominal'     => 'required',
        ];

        $messages = [
            'id_kategori.required' => 'Kategori Transaksi wajib dipilih.',
            'deskripsi.required'   => 'Deskripsi tagihan wajib diisi.',
            'nominal.required'     => 'Nominal wajib diisi.',
        ];

        $request->validate($rules, $messages);

        DB::beginTransaction();
        try {
            $cust    = Customer::find($id);
            $piutang = Piutang::create([
                'id_customer'           => $id,
                'id_bank'               => 0,
                'tanggal_piutang'       => Carbon::now(),
                'deskripsi'             => $request->deskripsi,
                'id_kategori_transaksi' => $request->id_kategori,
                'nominal'               => (int) str_replace(['.', ','], '', $request->nominal),
                'lampiran'              => '',
                'status'                => 1,
                'terbayar'              => 0,
                'sisa_bayar'            => (int) str_replace(['.', ','], '', $request->nominal),
            ]);

            $totalTagihan = Piutang::where('id_customer', $id)->sum('nominal');
            $sisaBayar    = Piutang::where('id_customer', $id)->sum('sisa_bayar');

            $this->logCreate('Detail Pembayaran', $piutang->id);

            DB::commit();
            return response()->json([
                'success'                 => true,
                'total_tagihan_formatted' => number_format($totalTagihan, 0, ',', '.'),
                'sisa_bayar_formatted'    => number_format($sisaBayar, 0, ',', '.'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan tagihan',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function UpdateHargaRumah($id)
    {
        DB::beginTransaction();
        try {
            $tagihan = Piutang::where('id_customer', $id)->first();
            if (! $tagihan) {
                throw new \Exception('Tagihan tidak ditemukan.');
            }

            $cust         = Customer::find($id);
            $kav          = KavlingPeta::find($cust->id_kavling);
            $nominal_baru = $kav->hrg_jual;

            $terbayar_lama = $tagihan->terbayar;

            $sisa_bayar_baru = $nominal_baru - $terbayar_lama;

            $tagihan->update([
                'nominal'    => $nominal_baru,
                'sisa_bayar' => $sisa_bayar_baru,
            ]);

            $totalTagihan = Piutang::where('id_customer', $id)->sum('nominal');
            $sisaBayar    = Piutang::where('id_customer', $id)->sum('sisa_bayar');

            DB::commit();
            return response()->json([
                'status'                  => 'success',
                'total_tagihan_formatted' => number_format($totalTagihan, 0, ',', '.'),
                'sisa_bayar_formatted'    => number_format($sisaBayar, 0, ',', '.'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'error'  => $e->getMessage(),
            ], 500);
        }
    }

    public function updateEstimasiPlafon(Request $request, $id)
    {
        try {
            $request->validate([
                'estimasi_plafon' => 'required',
            ]);

            $customer = Customer::findOrFail($id);
            $estimasiPlafon = (int) str_replace(['.', ','], '', $request->estimasi_plafon);

            $customer->update(['estimasi_plafon' => $estimasiPlafon]);

            $totalTagihan = $this->getTotalTagihanCustomer($id);
            $jumlahBayar  = $this->getJumlahBayarCustomer($id);
            $sisaBayar    = max($totalTagihan - $estimasiPlafon - ($customer->sbum ?? 0) - $jumlahBayar, 0);

            return response()->json([
                'status'                    => 'success',
                'estimasi_plafon_formatted' => number_format($estimasiPlafon, 0, ',', '.'),
                'total_tagihan_formatted'   => number_format($totalTagihan, 0, ',', '.'),
                'jumlah_bayar_formatted'    => number_format($jumlahBayar, 0, ',', '.'),
                'sisa_bayar_formatted'      => number_format($sisaBayar, 0, ',', '.'),
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengupdate estimasi plafon.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateSbum(Request $request, $id)
    {
        try {
            $request->validate([
                'sbum' => 'required',
            ]);

            $customer = Customer::findOrFail($id);
            $sbum = (int) str_replace(['.', ','], '', $request->sbum);

            $customer->update(['sbum' => $sbum]);

            $totalTagihan = $this->getTotalTagihanCustomer($id);
            $jumlahBayar  = $this->getJumlahBayarCustomer($id);
            $sisaBayar    = max($totalTagihan - ($customer->estimasi_plafon ?? 0) - $sbum - $jumlahBayar, 0);

            return response()->json([
                'status'                  => 'success',
                'sbum_formatted'          => number_format($sbum, 0, ',', '.'),
                'total_tagihan_formatted' => number_format($totalTagihan, 0, ',', '.'),
                'jumlah_bayar_formatted'  => number_format($jumlahBayar, 0, ',', '.'),
                'sisa_bayar_formatted'    => number_format($sisaBayar, 0, ',', '.'),
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengupdate SBUM.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    private function syncPromoCustomer(Customer $customer, ?string $promoVal): void
    {
        SPPR::ensureExtraColumns();
        $updated = SPPR::where('id_customer', $customer->id)->update(['promo' => $promoVal]);
        if ($updated === 0) {
            SPPR::create([
                'id_customer'              => $customer->id,
                'no_sppr'                  => str_pad(((int) (SPPR::max('id') ?? 0)) + 1, 3, '0', STR_PAD_LEFT),
                'nama'                     => $customer->nama_lengkap ?? '-',
                'alamat'                   => $customer->alamat_domisili ?: ($customer->alamat_ktp ?? '-'),
                'nik'                      => $customer->nik ?? '-',
                'no_telp'                  => $customer->no_telp ?? '-',
                'luas_bangunan'            => (int) ($customer->kavlingPeta->luas_bangunan ?? 0),
                'luas_tanah'               => (int) ($customer->kavlingPeta->luas_tanah ?? 0),
                'blok'                     => $customer->kavlingPeta->kode_kavling ?? '-',
                'no'                       => '-',
                'harga_jual'               => (int) ($customer->hrg_jual ?? 0),
                'asumsi_plafon_kpr'        => (int) ($customer->estimasi_plafon ?? 0),
                'biaya_surat_surat'        => (int) ($customer->biaya_surat ?? 0),
                'peningkatan_mutu'         => (int) ($customer->peningkatan_mutu ?? 0),
                'total_yang_harus_dibayar' => (int) ($customer->total_harga ?? 0),
                'jumlah_booking_fee'       => 0,
                'cicilan_per_bulan'        => 0,
                'id_marketing'             => $customer->id_marketing,
                'promo'                    => $promoVal,
            ]);
        }

        try {
            \App\Models\PengajuanHold::ensurePromoColumn();
            if ($customer->id_kavling) {
                \App\Models\PengajuanHold::where('stt_reg', 2)
                    ->where('id_kavling', $customer->id_kavling)
                    ->orderByDesc('id')
                    ->limit(1)
                    ->update(['promo' => $promoVal]);
            }
            if (!empty($customer->nik)) {
                \App\Models\PengajuanHold::where('stt_reg', 2)
                    ->where('nik', $customer->nik)
                    ->orderByDesc('id')
                    ->limit(1)
                    ->update(['promo' => $promoVal]);
            }
        } catch (\Throwable $e) {}
    }

    public function updatePromo(Request $request, $id)
    {
        try {
            $request->validate([
                'promo' => 'nullable|string|max:255',
            ]);

            $customer = Customer::with('kavlingPeta')->findOrFail($id);
            $promoVal = trim((string) ($request->promo ?? '')) ?: null;

            $this->syncPromoCustomer($customer, $promoVal);

            $this->logEdit('Promo Customer Pembayaran', $customer->id);

            return response()->json([
                'status' => 'success',
                'promo'  => $promoVal ?? '',
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal mengupdate Promo.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function DeleteTagihan($id)
    {
        $tagihan     = Piutang::findOrFail($id);
        $id_customer = $tagihan->id_customer;
        $tagihan->delete();

        Pemasukan::where('id_piutang', $id)
            ->where('keterangan', 'NOT LIKE', 'Biaya ganti nama%')
            ->delete();

        $totalTagihan = Piutang::where('id_customer', $id_customer)->sum('nominal');
        $jumlahBayar  = Pemasukan::where('id_customer', $id_customer)
            ->where('keterangan', 'NOT LIKE', 'Biaya ganti nama%')
            ->sum('nominal');
        $sisaBayar    = $totalTagihan - $jumlahBayar;

        return response()->json([
            'status'                  => 'success',
            'total_tagihan_formatted' => number_format($totalTagihan, 0, ',', '.'),
            'jumlah_bayar_formatted'  => number_format($jumlahBayar, 0, ',', '.'),
            'sisa_bayar_formatted'    => number_format($sisaBayar, 0, ',', '.'),
        ]);
    }

    public function updateTagihan(Request $request, $id)
    {
        $request->validate([
            'nominal' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $tagihan = Piutang::findOrFail($id);
            $id_customer = $tagihan->id_customer;
            $nominalBaru = (int) str_replace(['.', ','], '', $request->nominal);

            $tagihan->update([
                'nominal'    => $nominalBaru,
                'sisa_bayar' => $nominalBaru - $tagihan->terbayar,
            ]);

            $cust = Customer::find($id_customer);
            if ($cust && $cust->id_kavling) {
                $kavling = KavlingPeta::find($cust->id_kavling);
                if ($kavling) {
                    $deskripsi = $tagihan->deskripsi;
                    $updateKav = [];
                    if (str_contains($deskripsi, 'Harga Rumah')) {
                        $updateKav['hrg_jual'] = $nominalBaru;
                    }
                    if (str_contains($deskripsi, 'Biaya Surat')) {
                        $updateKav['biaya_surat'] = $nominalBaru;
                    }
                    if (str_contains($deskripsi, 'Peningkatan Mutu')) {
                        $updateKav['peningkatan_mutu'] = $nominalBaru;
                    }
                    if (!empty($updateKav)) {
                        $kavling->update($updateKav);
                    }
                }
            }

            $totalTagihan = Piutang::where('id_customer', $id_customer)->sum('nominal');
            $sisaBayar    = Piutang::where('id_customer', $id_customer)->sum('sisa_bayar');

            DB::commit();
            return response()->json([
                'success'                 => true,
                'total_tagihan_formatted' => number_format($totalTagihan, 0, ',', '.'),
                'sisa_bayar_formatted'    => number_format($sisaBayar, 0, ',', '.'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate tagihan',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function detailPemasukan(Request $request, $id)
    {
        Carbon::setLocale('id');

        if ($request->ajax()) {
            $data = Pemasukan::with('kategori')
                ->where('id_customer', $id)
                ->where('keterangan', 'NOT LIKE', 'Biaya ganti nama%')
                ->get();

            foreach ($data as $item) {
                $deleteUrl              = route('pembayaran.delete-pemasukan', $item->id);
                $editUrl                = route('pembayaran.edit-pemasukan', $item->id);
                $item->tanggal          = '<div>' . Carbon::parse($item->tanggal)->translatedFormat('d F Y') . '</div>'
                    . '<div class="text-muted" style="font-size:11px;">' . ($item->no_kwitansi ?? '-') . '</div>';
                $item->kategori         = $item->kategori->kategori ?? '-';
                $item->jumlah_formatted = '
                    <div class="d-flex justify-content-between">
                        <span>Rp.</span>
                        <span>' . number_format($item->nominal, 0, ',', '.') . '</span>
                    </div>';

                $action = '<form action="' . e($deleteUrl) . '" method="POST" style="display:inline;">'
                    . csrf_field()
                    . method_field('DELETE')
                    . '<button type="submit" class="delete-pemasukan btn btn-danger btn-xs">Hapus</button></form>';

                $action = '<button type="button" class="btn btn-xs btn-info edit-pemasukan-button" data-url="' . e($editUrl) . '">Edit</button> '
                    . $action;

                $action = '
                <a class="btn btn-xs btn-primary" href="' . route('pembayaran.cetak', $item->id) . '" target="_blank">Cetak</a>
            ' . $action;

                $item->action = $action;
            }

            $total = $data->sum('nominal');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('tanggal', fn($item) => $item->tanggal)
                ->addColumn('keterangan', fn($item) => $item->keterangan ?? '-')
                ->addColumn('kategori', fn($item) => $item->kategori)
                ->addColumn('jumlah', fn($item) => $item->jumlah_formatted)
                ->addColumn('action', fn($item) => $item->action)
                ->with('total_pemasukan_formatted', number_format($total, 0, ',', '.'))
                ->rawColumns(['action', 'jumlah', 'tanggal'])
                ->make(true);
        }
    }

    public function tambahPemasukan(Request $request, $id)
    {
        $rules = [
            'tanggal_pembayaran'    => 'required|date',
            'id_kategori_transaksi' => 'required',
            'id_bank'               => 'required',
            'id_metode_bayar'       => 'required',
            'id_tagihan'            => 'required_if:id_kategori_transaksi,17',
            'nominal_bayar'         => 'required',
            'keterangan_pembayaran' => 'required',
            'file'                  => 'required_if:id_metode_bayar,2|file|mimes:jpeg,png,jpg,webp,pdf|max:2048',
        ];

        $messages = [
            'tanggal_pembayaran.required'    => 'Tanggal Pembayaran wajib diisi.',
            'id_kategori_transaksi.required' => 'Kategori Transaksi wajib diisi.',
            'id_bank.required'               => 'Bank wajib dipilih.',
            'id_metode_bayar.required'       => 'Metode Pembayaran wajib dipilih.',
            'id_tagihan.required_if'         => 'Tagihan wajib dipilih.',
            'nominal_bayar.required'         => 'Nominal wajib diisi.',
            'keterangan_pembayaran.required' => 'Keterangan wajib diisi.',
            'file.required_if'               => 'Lampiran wajib diunggah.',
        ];

        $request->validate($rules, $messages);

        DB::beginTransaction();
        try {
            if ($request->hasFile('file')) {
                $file     = $request->file('file');
                $ext      = $file->getClientOriginalExtension();
                $filename = Str::random(25) . '.' . $ext;
                $file->move(public_path('assets/keuangan/pemasukan/'), $filename);
            }

            $cust = Customer::with('lokasi')->lockForUpdate()->findOrFail($id);

            $no_kwitansi = $request->no_kwitansi ?? '';

            if (empty($no_kwitansi) && $request->id_kategori_transaksi != 4 && $request->id_kategori_transaksi != 21) {
                $no_kwitansi = $this->generator->generateNomorDokumen(
                    $cust->lokasi,
                    'no_kwitansi',
                    Pemasukan::class
                );
            }

            $pemasukan = Pemasukan::create([
                'tanggal'               => $request->tanggal_pembayaran,
                'id_customer'           => $id,
                'id_bank'               => $request->id_bank,
                'id_piutang'            => $request->id_tagihan ?? 0,
                'id_kategori_transaksi' => $request->id_kategori_transaksi,
                'no_kwitansi'           => $no_kwitansi,
                'nominal'               => str_replace('.', '', $request->nominal_bayar),
                'keterangan'            => $request->keterangan_pembayaran,
                'keterangan_kategori'   => $request->keterangan_kategori ?? '',
                'id_metode_bayar'       => $request->id_metode_bayar,
                'lampiran'              => $filename ?? '',
            ]);

            $this->logCreate('Detail Pembayaran', $pemasukan->id);

            if ($request->id_kategori_transaksi == 17) {
                $piutang = Piutang::find($request->id_tagihan);
                if ($piutang) {
                    $piutang->update([
                        'terbayar'   => $piutang->terbayar + str_replace('.', '', $request->nominal_bayar),
                        'sisa_bayar' => $piutang->sisa_bayar - str_replace('.', '', $request->nominal_bayar),
                    ]);
                }
            } else {
                $sisaBayar = str_replace('.', '', $request->nominal_bayar);

                $piutangs = Piutang::where('id_customer', $id)
                    ->where('status', 1)
                    ->orderBy('id')
                    ->get();

                foreach ($piutangs as $piutang) {
                    if ($sisaBayar <= 0) {
                        break;
                    }

                    if ($sisaBayar >= $piutang->sisa_bayar) {
                        $sisaBayar -= $piutang->sisa_bayar;

                        $piutang->update([
                            'terbayar'      => $piutang->terbayar + $piutang->sisa_bayar,
                            'sisa_bayar'    => 0,
                            'status'        => 2,
                            'tgl_pelunasan' => $request->tanggal_pembayaran,
                        ]);
                    } else {
                        $piutang->update([
                            'terbayar'   => $piutang->terbayar + $sisaBayar,
                            'sisa_bayar' => $piutang->sisa_bayar - $sisaBayar,
                        ]);

                        $sisaBayar = 0;
                    }
                }

                $masihAdaPiutang = Piutang::where('id_customer', $id)
                    ->where('status', 1)
                    ->exists();

                if (
                    ! $masihAdaPiutang &&
                    $request->id_kategori_transaksi == 5
                ) {
                    $cust->update(['id_status_progres' => 8]);
                }
            }

            $totalTagihan = $this->getTotalTagihanCustomer($id);
            $jumlahBayar  = $this->getJumlahBayarCustomer($id);
            $sisaBayar    = $this->getSisaBayarCustomer($id);

            $promoSaved = null;
            if (DB::getDefaultConnection() !== 'mysql_komersil' && $request->has('promo')) {
                $promoVal = trim((string) ($request->promo ?? '')) ?: null;
                $this->syncPromoCustomer($cust, $promoVal);
                $promoSaved = $promoVal ?? '';
            }

            DB::commit();

            return response()->json([
                'success'       => true,
                'jumlah_bayar'  => number_format($jumlahBayar, 0, ',', '.'),
                'total_tagihan' => number_format($totalTagihan, 0, ',', '.'),
                'sisa_bayar'    => number_format($sisaBayar, 0, ',', '.'),
                'promo'         => $promoSaved,
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan pemasukan',
            ], 500);
        }
    }

    public function tambahPencairanKpr(Request $request, $id)
    {
        $request->validate([
            'tanggal_pencairan' => 'required|date',
            'jumlah_plafon' => 'required',
            'jumlah_pencairan' => 'required',
        ], [
            'tanggal_pencairan.required' => 'Tanggal pencairan wajib diisi.',
            'jumlah_plafon.required' => 'Jumlah plafon wajib diisi.',
            'jumlah_pencairan.required' => 'Jumlah pencairan wajib diisi.',
        ]);

        $customer = Customer::findOrFail($id);
        $estimasiPlafon = (int) ($customer->estimasi_plafon ?? 0);

        if ($estimasiPlafon <= 0) {
            return response()->json([
                'message' => 'Estimasi plafon belum diisi. Silakan isi terlebih dahulu.',
            ], 422);
        }

        $jumlahPlafon = (int) str_replace('.', '', $request->jumlah_plafon);
        $jumlahPencairan = (int) str_replace('.', '', $request->jumlah_pencairan);
        $retensiInput = $request->input('retensi', []);
        $totalRetensi = 0;

        foreach ($retensiInput as $nominal) {
            $totalRetensi += (int) str_replace('.', '', $nominal ?? 0);
        }

        if ($jumlahPlafon !== ($jumlahPencairan + $totalRetensi)) {
            return response()->json([
                'message' => 'Jumlah plafon harus sama dengan jumlah pencairan ditambah total retensi.',
            ], 422);
        }

        if ($jumlahPlafon !== $estimasiPlafon) {
            return response()->json([
                'message' => 'Jumlah plafon harus sama dengan nilai estimasi plafon pada halaman pembayaran.',
            ], 422);
        }

        DB::beginTransaction();
        try {
            $pemasukan = Pemasukan::create([
                'tanggal' => $request->tanggal_pencairan,
                'id_customer' => $id,
                'id_bank' => 0,
                'id_piutang' => 0,
                'id_kategori_transaksi' => 4,
                'no_kwitansi' => '',
                'nominal' => $jumlahPencairan,
                'keterangan' => 'Pencairan KPR',
                'keterangan_kategori' => 'Pencairan KPR',
                'id_metode_bayar' => 2,
                'lampiran' => '',
            ]);

            foreach ($retensiInput as $retensiId => $nominal) {
                $nilaiRetensi = (int) str_replace('.', '', $nominal ?? 0);
                if ($nilaiRetensi <= 0) {
                    continue;
                }

                PemasukanRetensi::create([
                    'id_pemasukan' => $pemasukan->id,
                    'id_retensi' => $retensiId,
                    'nominal' => $nilaiRetensi,
                ]);
            }

            $this->logCreate('Pencairan KPR', $pemasukan->id);

            DB::commit();

            return response()->json([
                'success' => true,
                'jumlah_bayar' => number_format($this->getJumlahBayarCustomer($id), 0, ',', '.'),
                'total_tagihan' => number_format($this->getTotalTagihanCustomer($id), 0, ',', '.'),
                'sisa_bayar' => number_format($this->getSisaBayarCustomer($id), 0, ',', '.'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal menambahkan pencairan KPR',
            ], 500);
        }
    }

    public function DeletePemasukan($id)
    {
        DB::beginTransaction();
        try {
            $pemasukan   = Pemasukan::findOrFail($id);
            $id_customer = $pemasukan->id_customer; // simpan dulu sebelum delete

            if (!empty($pemasukan->lampiran) && file_exists(public_path('assets/keuangan/pemasukan/' . $pemasukan->lampiran))) {
                unlink(public_path('assets/keuangan/pemasukan/' . $pemasukan->lampiran));
            }

            if ($pemasukan->id_kategori_transaksi != 4) {
                $nominal = $pemasukan->nominal;

                $piutangs = Piutang::where('id_customer', $id_customer)
                    ->where('terbayar', '>', 0)
                    ->orderByDesc('id')
                    ->lockForUpdate()
                    ->get();

                foreach ($piutangs as $piutang) {
                    if ($nominal <= 0) {
                        break;
                    }

                    if ($nominal >= $piutang->terbayar) {
                        $nominal -= $piutang->terbayar;

                        $piutang->update([
                            'sisa_bayar'    => $piutang->sisa_bayar + $piutang->terbayar,
                            'terbayar'      => 0,
                            'tgl_pelunasan' => null,
                        ]);
                    } else {
                        $piutang->update([
                            'sisa_bayar' => $piutang->sisa_bayar + $nominal,
                            'terbayar'   => $piutang->terbayar - $nominal,
                        ]);

                        $nominal = 0;
                    }

                    $piutang->update([
                        'status' => $piutang->terbayar == $piutang->nominal ? 2 : 1,
                    ]);
                }
            }

            PemasukanRetensi::where('id_pemasukan', $pemasukan->id)->delete();

            // delete dulu, baru hitung ulang dari tabel pemasukan
            $pemasukan->delete();
            $this->logDelete('Detail Pembayaran', $id);

            $totalTagihan = $this->getTotalTagihanCustomer($id_customer);
            $jumlahBayar  = $this->getJumlahBayarCustomer($id_customer);
            $sisaBayar    = $this->getSisaBayarCustomer($id_customer);

            DB::commit();

            return response()->json([
                'status'        => 'success',
                'jumlah_bayar'  => number_format($jumlahBayar, 0, ',', '.'),
                'total_tagihan' => number_format($totalTagihan, 0, ',', '.'),
                'sisa_bayar'    => number_format($sisaBayar, 0, ',', '.'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menghapus pemasukan',
            ], 500);
        }
    }

    public function editPemasukan($id)
    {
        $pemasukan = Pemasukan::with(['kategori', 'bank'])->findOrFail($id);
        $promo = '';
        if (DB::getDefaultConnection() !== 'mysql_komersil' && $pemasukan->id_customer) {
            try {
                SPPR::ensureExtraColumns();
                $promo = trim((string) (SPPR::where('id_customer', $pemasukan->id_customer)->orderByDesc('id')->value('promo') ?? ''));
            } catch (\Throwable $e) {}
        }

        return response()->json([
            'status' => 'success',
            'data'   => $pemasukan,
            'promo'  => $promo,
        ]);
    }

    public function updatePemasukan(Request $request, $id)
    {
        $request->validate([
            'tanggal_pembayaran'    => 'required|date',
            'id_kategori_transaksi' => 'required',
            'id_bank'               => 'required',
            'id_metode_bayar'       => 'required',
            'nominal_bayar'         => 'required',
            'keterangan_pembayaran' => 'required',
        ]);

        DB::beginTransaction();
        try {
            $pemasukan = Pemasukan::findOrFail($id);

            if ($request->hasFile('file')) {
                if (!empty($pemasukan->lampiran) && file_exists(public_path('assets/keuangan/pemasukan/' . $pemasukan->lampiran))) {
                    unlink(public_path('assets/keuangan/pemasukan/' . $pemasukan->lampiran));
                }
                $file     = $request->file('file');
                $ext      = $file->getClientOriginalExtension();
                $filename = Str::random(25) . '.' . $ext;
                $file->move(public_path('assets/keuangan/pemasukan/'), $filename);
            }

            $updateData = [
                'tanggal'               => $request->tanggal_pembayaran,
                'id_bank'               => $request->id_bank,
                'id_kategori_transaksi' => $request->id_kategori_transaksi,
                'nominal'               => str_replace('.', '', $request->nominal_bayar),
                'keterangan'            => $request->keterangan_pembayaran,
                'keterangan_kategori'   => $request->keterangan_kategori ?? '',
                'id_metode_bayar'       => $request->id_metode_bayar,
                'lampiran'              => $filename ?? $pemasukan->lampiran,
            ];

            if ($request->filled('no_kwitansi')) {
                $updateData['no_kwitansi'] = $request->no_kwitansi;
            }

            $pemasukan->update($updateData);

            $promoSaved = null;
            if (DB::getDefaultConnection() !== 'mysql_komersil' && $request->has('promo') && $pemasukan->id_customer) {
                $cust = Customer::with('kavlingPeta')->find($pemasukan->id_customer);
                if ($cust) {
                    $promoVal = trim((string) ($request->promo ?? '')) ?: null;
                    $this->syncPromoCustomer($cust, $promoVal);
                    $promoSaved = $promoVal ?? '';
                }
            }

            DB::commit();
            return response()->json([
                'status' => 'success',
                'promo'  => $promoSaved,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal mengupdate pemasukan',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    public function print($id)
    {
        $pembayaran = Pemasukan::with(['customer', 'metode', 'kategori'])->where('id', $id)
            ->where('keterangan', 'NOT LIKE', 'Biaya ganti nama%')->firstOrFail();
        $nasabah = $pembayaran->customer;
        $lokasi  = LokasiKavling::find($nasabah->id_lokasi ?? null)->first();
        $kavling = KavlingPeta::find($nasabah->id_kavling ?? null)->first();

        $noKwitansi  = $pembayaran->no_kwitansi ?? '-';
        $nama        = $nasabah->nama_lengkap ?? '-';
        $alamat      = $nasabah->alamat_ktp ?? $nasabah->alamat_domisili ?? '-';
        $jumlah      = $pembayaran->nominal ?? 0;
        $terbilang   = '#' . strtoupper($this->terbilang($jumlah)) . ' Rupiah#';
        $namaKavling = $lokasi->nama_kavling ?? '-';
        $tipe        = $kavling->tipe_bangunan ?? '-';
        $blokNomor   = '-';
        if ($lokasi) {
            if ($lokasi->is_cluster) {
                $blokNomor = ($kavling->cluster ?? '-') . '-' . ($kavling->no ?? '-');
            } else {
                $blokNomor = $kavling->kode_kavling ?? '-';
            }
        }
        $rumahId         = $kavling->id_rumah_sikumbang ?? '-';
        $hargaJual       = $kavling->hrg_jual ?? 0;
        $kotaTtd         = $lokasi->kota_penandatangan ?? '-';
        $tanggal         = $pembayaran->tanggal ? Carbon::parse($pembayaran->tanggal)->translatedFormat('d F Y') : '-';
        $jenisPembayaran = $pembayaran->kategori->kategori ?? 'Cicilan Pribadi';
        $keteranganKategori = $pembayaran->keterangan_kategori ?? '';
        if ($keteranganKategori !== '') {
            $jenisPembayaran .= ': ' . $keteranganKategori;
        }
        $metodeBayar     = $pembayaran->metode->jenis_bayar ?? 'CASH';

        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetTitle('Kwitansi');
        $pdf->SetPrintHeader(false);
        $pdf->SetPrintFooter(false);
        $pdf->SetMargins(20, 0, 0);    // Mengatur margin seperti dot matrix
        $pdf->SetAutoPageBreak(false); // Nonaktifkan auto page break
        $pdf->AddPage();
        $pdf->SetTextColor(0, 0, 0);

        // Tambahkan space atas seperti dot matrix
        $pdf->Ln(40);

        // Header - TANDA TERIMA dengan underline
        $pdf->SetFont('Helvetica', 'BU', 16);
        $pdf->Cell(170, 6, 'TANDA TERIMA', 0, 1, 'C');

        // Nomor kwitansi
        $pdf->SetFont('Helvetica', 'I', 12);
        $pdf->Cell(170, 6, $noKwitansi, 0, 1, 'C');

        // Detail penerima
        $pdf->SetFont('Helvetica', '', 10);
        $pdf->Cell(100, 5, 'Sudah diterima dari : ', 0, 1, 'L');

        $pdf->Cell(20, 5, '', 0, 0, 'L');
        $pdf->Cell(25, 5, 'Nama', 0, 0, 'L');
        $pdf->Cell(60, 5, ' : ' . $nama, 0, 1, 'L');

        $pdf->Cell(20, 5, '', 0, 0, 'L');
        $pdf->Cell(25, 5, 'Alamat', 0, 0, 'L');
        $pdf->Cell(100, 5, ' : ' . $alamat, 0, 1, 'L');

        // Jumlah uang
        $pdf->Ln(3);
        $pdf->Cell(20, 5, 'Uang sejumlah Rp. ' . number_format($jumlah, 0, ',', '.') . ' (' . $terbilang . ')', 0, 1, 'L');
        $pdf->Cell(20, 5, 'Untuk pembayaran ' . $jenisPembayaran . ' atas pembelian rumah di ' . $namaKavling . ' : ', 0, 1, 'L');

        // Detail properti
        $pdf->Ln(1);
        $pdf->Cell(20, 4, '', 0, 0, 'L');
        $pdf->Cell(25, 4, 'Perumahan', 0, 0, 'L');
        $pdf->Cell(60, 4, ' : ' . $namaKavling, 0, 1, 'L');

        $pdf->Cell(20, 4, '', 0, 0, 'L');
        $pdf->Cell(25, 4, 'Type', 0, 0, 'L');
        $pdf->Cell(60, 4, ' : ' . $tipe, 0, 1, 'L');

        $pdf->Cell(20, 4, '', 0, 0, 'L');
        $labelBlok = $lokasi->is_cluster ? 'Cluster / Nomor' : 'Blok / Nomor';
        $pdf->Cell(25, 4, $labelBlok, 0, 0, 'L');
        $pdf->Cell(60, 4, ' : ' . $blokNomor, 0, 1, 'L');

        $pdf->Cell(20, 4, '', 0, 0, 'L');
        $pdf->Cell(25, 4, 'Rumah ID', 0, 0, 'L');
        $pdf->Cell(60, 4, ' : ' . $rumahId, 0, 1, 'L');

        $pdf->Cell(20, 4, '', 0, 0, 'L');
        $pdf->Cell(25, 4, 'Harga Jual', 0, 0, 'L');
        $pdf->Cell(60, 4, ' : Rp. ' . number_format($hargaJual, 0, ',', '.'), 0, 1, 'L');

        // Tanggal dan keterangan
        $pdf->SetFont('Helvetica', 'B', 8.5);
        $pdf->Cell(20, 4, '', 0, 1, 'L');
        $pdf->Cell(20, 4, '', 0, 0, 'L');
        $pdf->Cell(100, 4, '', 0, 0, 'L');
        $pdf->Cell(55, 4, $kotaTtd . ', ' . $tanggal, 0, 1, 'C');

        $pdf->Ln(2);

        // Footer dengan tanda tangan
        $pdf->SetFont('Helvetica', '', 8.5);
        $pdf->Cell(35, 5, 'Keterangan : ', 0, 0, 'L');
        $pdf->Cell(45, 5, 'Kasir', 0, 0, 'C');
        $pdf->Cell(45, 5, 'Penyetor', 0, 0, 'C');
        $pdf->Cell(45, 5, 'Customer Service', 0, 1, 'C');

        $pdf->Cell(35, 5, $metodeBayar, 0, 0, 'L');
        $pdf->Cell(100, 5, '', 0, 0, 'L');
        $pdf->Ln(20);

        // Garis untuk tanda tangan
        $pdf->SetLineWidth(0.2);
        $pdf->Line(60, 135, 95, 135);
        $pdf->Line(105, 135, 140, 135);
        $pdf->Line(150, 135, 185, 135);

        // Catatan kaki
        $pdf->SetFont('Helvetica', 'I', 8.5);
        $pdf->Cell(20, 5, 'NB : Kwitansi ini sah, apabila ada cap perusahaan dan tanda tangan kasir.', 0, 1, 'L');

        return response($pdf->Output('kwitansi.pdf', 'I'), 200)
            ->header('Content-Type', 'application/pdf');
    }

    private function bulanRomawi($bulan)
    {
        $romawi = [
            1  => 'I',
            2  => 'II',
            3  => 'III',
            4  => 'IV',
            5  => 'V',
            6  => 'VI',
            7  => 'VII',
            8  => 'VIII',
            9  => 'IX',
            10 => 'X',
            11 => 'XI',
            12 => 'XII',
        ];

        return $romawi[(int) $bulan] ?? '';
    }

    public function rekapPembayaran(Request $request)
    {
        $pembayaran = KategoriTransaksi::whereIn('id', [4, 21])->get();
        $lokasi     = LokasiKavling::orderBy('id', 'asc')->get();

        $metodeBayar = MetodeBayar::all();
        $bankList    = Bank::all();

        if ($request->ajax()) {
            $data = KavlingPeta::with(['customer', 'lokasi'])

                ->whereHas('lokasi', function ($q) use ($request) {
                    if ($request->lokasi_id) {
                        $q->where('id', $request->lokasi_id);
                    }
                })

                ->when($request->blok, function ($q) use ($request) {
                    $q->where('kode_kavling', 'like', $request->blok . '-%');
                })

                ->when($request->status == 1, function ($q) {
                    $q->whereHas('customer');
                })

                ->orderBy('kode_kavling', 'asc');

            return DataTables::of($data)
                ->addIndexColumn()

                ->addColumn('customer', function ($row) {
                    return optional($row->customer)->nama_lengkap ?? '';
                })

                ->addColumn('lokasi', function ($row) {
                    $namaLokasi = optional($row->lokasi)->nama_kavling ?? '-';

                    if (optional($row->lokasi)->is_cluster == 1) {
                        $kodeKavling = $row->cluster . '-' . $row->no ?? '-';
                    } else {
                        $kodeKavling = $row->kode_kavling ?? '-';
                    }

                    return '<strong>' . $namaLokasi . '</strong><br>' . $kodeKavling;
                })

                ->editColumn('hrg_jual', function ($row) {
                    return '
                    <div class="d-flex justify-content-between w-100">
                        <span>Rp.</span>
                        <span>' . number_format($row->hrg_jual, 0, ',', '.') . '</span>
                    </div>
                ';
                })

                ->addColumn('pembayaran', function ($row) {
                    $customerId = optional($row->customer)->id;

                    if (! $customerId) {
                        return '
                        <div class="d-flex justify-content-between w-100">
                            <span>Rp.</span>
                            <span>0</span>
                        </div>
                    ';
                    }

                    $jumlahBayar = Pemasukan::where('id_customer', $customerId)
                        ->where('keterangan', 'NOT LIKE', 'Biaya ganti nama%')
                        ->where('id_kategori_transaksi', '!=', 4)
                        ->sum('nominal');

                    return '
                    <div class="d-flex justify-content-between w-100">
                        <span>Rp.</span>
                        <span>' . number_format($jumlahBayar, 0, ',', '.') . '</span>
                    </div>
                ';
                })

                ->addColumn('pencairan', function ($row) {
                    $customerId = optional($row->customer)->id;

                    if (! $customerId) {
                        return '
                        <div class="d-flex justify-content-between w-100">
                            <span>Rp.</span>
                            <span>0</span>
                        </div>
                    ';
                    }

                    $pencairan = Pemasukan::where('id_customer', $customerId)
                        ->where('keterangan', 'NOT LIKE', 'GANTI NAMA%')
                        ->where('id_kategori_transaksi', 4)
                        ->sum('nominal');

                    return '
                    <div class="d-flex justify-content-between w-100">
                        <span>Rp.</span>
                        <span>' . number_format($pencairan, 0, ',', '.') . '</span>
                    </div>
                ';
                })

                ->addColumn('sbum', function ($row) {
                    $customerId = optional($row->customer)->id;

                    if (! $customerId) {
                        return '
                        <div class="d-flex justify-content-between w-100">
                            <span>Rp.</span>
                            <span>0</span>
                        </div>
                    ';
                    }

                    $sbum = Pemasukan::where('id_customer', $customerId)
                        ->where('keterangan', 'NOT LIKE', 'GANTI NAMA%')
                        ->where('id_kategori_transaksi', 21)
                        ->sum('nominal');

                    return '
                    <div class="d-flex justify-content-between w-100">
                        <span>Rp.</span>
                        <span>' . number_format($sbum, 0, ',', '.') . '</span>
                    </div>
                ';
                })

                ->addColumn('sisa', function ($row) {
                    $customerId = optional($row->customer)->id;

                    if (! $customerId) {
                        return '
                        <div class="d-flex justify-content-between w-100">
                            <span>Rp.</span>
                            <span>0</span>
                        </div>
                    ';
                    }

                    $totalTagihan = Piutang::where('id_customer', $customerId)->sum('nominal');
                    $jumlahBayar  = Pemasukan::where('id_customer', $customerId)
                        ->where('keterangan', 'NOT LIKE', 'Biaya ganti nama%')
                        ->sum('nominal');

                    $sisaBayar = $totalTagihan - $jumlahBayar;

                    return '
                    <div class="d-flex justify-content-between w-100">
                        <span>Rp.</span>
                        <span>' . number_format($sisaBayar, 0, ',', '.') . '</span>
                    </div>
                ';
                })

                ->addColumn('action', function ($row) {
                    $customerId = optional($row->customer)->id;

                    $detailUrl = $customerId
                        ? route('pembayaran.show', $customerId)
                        : null;

                    $btn = '<div class="d-flex justify-content-center">';

                    if (! empty($customerId)) {
                        $btn .= '
                        <button class="btn btn-primary btn-sm mx-1 bayar-button"
                            data-id="' . e($customerId) . '"
                            data-toggle="modal"
                            data-target="#modalForm">
                            Bayar
                        </button>
                    ';
                    } else {
                        $btn .= '<button class="btn btn-secondary btn-sm mx-1" disabled>Bayar</button>';
                    }

                    if (! empty($customerId)) {
                        $btn .= '<a href="' . $detailUrl . '" class="btn btn-success btn-sm mx-1">Detail</a>';
                    } else {
                        $btn .= '<button class="btn btn-secondary btn-sm mx-1" disabled>Detail</button>';
                    }

                    $btn .= '</div>';

                    return $btn;
                })

                ->rawColumns([
                    'lokasi',
                    'hrg_jual',
                    'pembayaran',
                    'pencairan',
                    'sbum',
                    'sisa',
                    'action',
                ])
                ->make(true);
        }

        $bloks = KavlingPeta::selectRaw("DISTINCT SUBSTRING_INDEX(kode_kavling, '-', 1) as blok")
            ->orderBy('blok')
            ->pluck('blok');

        return view('admin.pembayaran.rekap', compact('pembayaran', 'lokasi', 'bankList', 'metodeBayar', 'bloks'));
    }
}
