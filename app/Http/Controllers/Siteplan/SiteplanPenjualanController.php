<?php

namespace App\Http\Controllers\Siteplan;

use App\Http\Controllers\Controller;
use App\Models\KavlingPeta;
use App\Models\LokasiKavling;
use App\Models\Pemasukan;
use App\Models\Piutang;
use App\Models\ProgresListPenjualan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use TCPDF;
use App\Models\ListrikAir;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\PengaturanMedia;

class SiteplanPenjualanController extends Controller
{
    public function index()
    {
        $isKomersil = (str_contains(request()->getHost(), 'komersil') || (session('app_type') === 'komersil' && !str_contains(request()->getHost(), 'subsidi')));
        $conn = $isKomersil ? 'mysql_komersil' : 'mysql_subsidi';

        if ($isKomersil) {
            try {
                if (KavlingPeta::on('mysql_komersil')->whereIn('id_lokasi', [1, 2])->count() < 105 || \App\Models\MasterSVG::on('mysql_komersil')->whereIn('id_lokasi', [1, 2])->count() < 2) {
                    app(\App\Services\KomersilDatabaseService::class)->seedAvanaHillsSiteplan();
                }
            } catch (\Throwable $ignored) {}
        }

        $lokasiKavling = LokasiKavling::on($conn)->with([
            'masterSvg',
            'kavlingPeta.customer.progres',
            'kavlingPeta.pengajuanHold',
            'kavlingPeta.progres'
        ])->orderBy('urutan', 'asc')->get();

        $legend = ProgresListPenjualan::on($conn)->whereNotNull('warna')
            ->where('warna', '!=', '')
            ->where('stt_tampil', 1)
            ->where('status_progres', 'NOT LIKE', '%Unit Sudah Laku%')
            ->orderBy('urutan', 'asc')
            ->get();

        // Pastikan Booking ada dan tidak duplikat
        if (!$legend->contains(function ($item) { return strtolower(trim($item->status_progres)) === 'booking'; })) {
            $legend->prepend((object) [
                'status_progres' => 'Booking',
                'warna'          => '#42f202',
            ]);
        }

        $legend = $legend->unique(function ($item) {
            return strtolower(trim($item->status_progres));
        })->values();

        return view('admin.siteplan.siteplan_penjualan.index', compact('lokasiKavling', 'legend'));
    }


    public function show($id)
    {
        $isKomersil = (str_contains(request()->getHost(), 'komersil') || (session('app_type') === 'komersil' && !str_contains(request()->getHost(), 'subsidi')));
        $conn = $isKomersil ? 'mysql_komersil' : 'mysql_subsidi';

        $data = KavlingPeta::on($conn)->with(['lokasi', 'customer.marketing', 'customer.progres', 'pengajuanHold.marketing', 'listrikAir'])->findOrFail($id);

        $tagihanList   = Piutang::on($conn)->where('id_customer', $data->id_customer)->orderBy('id')->get();
        $pemasukanList = Pemasukan::on($conn)->with('kategori')->where('id_customer', $data->id_customer)->get();

        return response()->json([
            'success'         => true,
            'data'            => $data,
            'tagihan'         => $tagihanList,
            'listrik_air'     => $data->listrikAir,
            'pemasukan'       => $pemasukanList,
            'total_tagihan'   => $tagihanList->sum('nominal'),
            'total_pemasukan' => $pemasukanList->sum('nominal'),
        ]);
    }

    private function generateSVG($id_lokasi, $width = '100%', $height = '100%')
    {
        $isKomersil = (str_contains(request()->getHost(), 'komersil') || (session('app_type') === 'komersil' && !str_contains(request()->getHost(), 'subsidi')));
        $conn = $isKomersil ? 'mysql_komersil' : 'mysql_subsidi';

        $lokasi = LokasiKavling::on($conn)->with(['masterSvg', 'kavlingPeta.customer.progres', 'kavlingPeta.pengajuanHold'])
            ->findOrFail($id_lokasi);

        if (! $lokasi->masterSvg) {
            abort(404, "Data master_svg tidak ditemukan");
        }

        ob_start();

        echo str_replace(['[[lebar]]', '[[tinggi]]'], [$width, $height], $lokasi->masterSvg->header_svg);

        foreach ($lokasi->kavlingPeta as $pt) {
            if (empty($pt->map)) {
                continue;
            }
            $warna = '#ffffff';

            if ($pt->customer) {
                $warna = $pt->customer->progres->warna ?? '#ffffff';
            } elseif ($pt->status == 1 || $pt->status == 2 || $pt->pengajuanHold) {
                $warna = '#42f202';
            }

            $replacements = [$pt->map, $warna, $pt->matrik, $pt->kode_kavling];

            if ($pt->jenis_map === 'polygon') {
                echo str_replace(['[[1]]', '[[2]]', '[[3]]', '[[4]]'], $replacements, $lokasi->masterSvg->polygon_svg);
            } elseif ($pt->jenis_map === 'path') {
                echo str_replace(['[[1]]', '[[2]]', '[[3]]', '[[4]]'], $replacements, $lokasi->masterSvg->path_svg);
            }
        }

        echo $lokasi->masterSvg->footer_svg;

        return ob_get_clean();
    }

    public function cetakJPG($id_lokasi)
    {
        $svgContent = $this->generateSVG($id_lokasi);

        $svgFilename = "siteplan_{$id_lokasi}.svg";

        $svgPath = public_path("svg/{$svgFilename}");
        if (! file_exists(dirname($svgPath))) {
            mkdir(dirname($svgPath), 0755, true);
        }
        file_put_contents($svgPath, $svgContent);

        $endpoint   = 'https://aplikasikavling.com/convert/proses.php';
        $clientName = 'rhabayu_marketing';

        $response = Http::attach(
            'svg_file',
            file_get_contents($svgPath),
            $svgFilename
        )->post($endpoint, [
            'client' => $clientName,
        ]);

        if (! $response->successful()) {
            abort(500, "Gagal upload ke server convert: " . $response->body());
        }

        $data = $response->json();
        if (! isset($data['jpg_url'])) {
            abort(500, "Gagal convert ke JPG: " . json_encode($data));
        }

        $jpgUrl = $data['jpg_url'];

        $jpgContent  = Http::get($jpgUrl)->body();
        $jpgFilename = basename(parse_url($jpgUrl, PHP_URL_PATH));

        $jpgPath = public_path("hasil/{$jpgFilename}");
        if (! file_exists(dirname($jpgPath))) {
            mkdir(dirname($jpgPath), 0755, true);
        }
        file_put_contents($jpgPath, $jpgContent);

        $this->attachLegendToJPG($jpgPath);

        return response()->download($jpgPath);
    }

    public function cetakPDF($id_lokasi)
    {
        $namaPerusahaan = DB::table('konfigurasi')->value('nama_perusahaan') ?? 'RK GROUP Property';
        $lokasi         = DB::table('lokasi_kavling')->where('id', $id_lokasi)->first();
        $namaKavling    = $lokasi->nama_kavling ?? '-';
        $periodeCetak   = now()->translatedFormat('d F Y H:i') . ' WIB';

        $svgContent  = $this->generateSVG($id_lokasi);
        $svgFilename = "siteplan_{$id_lokasi}.svg";
        $svgPath     = public_path("svg/{$svgFilename}");
        if (! file_exists(dirname($svgPath))) {
            mkdir(dirname($svgPath), 0755, true);
        }

        file_put_contents($svgPath, $svgContent);

        $endpoint   = 'https://aplikasikavling.com/convert/proses.php';
        $clientName = 'rhabayu_marketing';
        $response   = Http::attach('svg_file', file_get_contents($svgPath), $svgFilename)
            ->post($endpoint, ['client' => $clientName]);
        if (! $response->successful()) {
            abort(500, "Gagal upload ke server convert: " . $response->body());
        }

        $data = $response->json();
        if (! isset($data['jpg_url'])) {
            abort(500, "Gagal convert ke JPG: " . json_encode($data));
        }

        $jpgUrl      = $data['jpg_url'];
        $jpgContent  = Http::get($jpgUrl)->body();
        $jpgFilename = basename(parse_url($jpgUrl, PHP_URL_PATH));
        $jpgPath     = public_path("hasil/{$jpgFilename}");
        if (! file_exists(dirname($jpgPath))) {
            mkdir(dirname($jpgPath), 0755, true);
        }

        file_put_contents($jpgPath, $jpgContent);

        $this->attachLegendToJPG($jpgPath);

        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor($namaPerusahaan);
        $pdf->SetTitle("Site Plan Penjualan - {$namaKavling}");
        $pdf->SetMargins(10, 10, 10);
        $pdf->AddPage();

        $pdf->SetFont('helvetica', 'B', 14);
        $pdf->Cell(0, 7, strtoupper($namaPerusahaan), 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 12);
        $pdf->Cell(0, 6, 'SITE PLAN PENJUALAN ' . strtoupper($namaKavling), 0, 1, 'C');
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(0, 6, 'Tanggal & Jam Unduh : ' . $periodeCetak, 0, 1, 'C');

        $pdf->SetDrawColor(0, 0, 0);
        $pdf->SetLineWidth(0.7);
        $pdf->Line(10, $pdf->GetY() + 2, 200, $pdf->GetY() + 2);
        $pdf->SetLineWidth(0.3);
        $pdf->Line(10, $pdf->GetY() + 3, 200, $pdf->GetY() + 3);

        $pdf->Ln(6);

        $pdf->Image($jpgPath, 15, $pdf->GetY(), 180, 0, 'JPG');

        $pdf->Output("siteplan_{$namaKavling}.pdf", 'I');
    }

    private function attachLegendToJPG($jpgPath)
    {
        if (! function_exists('imagecreatefromjpeg') || ! file_exists($jpgPath)) {
            return;
        }

        $srcImg = @imagecreatefromjpeg($jpgPath);
        if (! $srcImg) {
            return;
        }

        $srcW = imagesx($srcImg);
        $srcH = imagesy($srcImg);

        $legends = DB::table('progres_list_penjualan')
            ->whereNotNull('warna')
            ->where('warna', '!=', '')
            ->where('stt_tampil', 1)
            ->where('status_progres', 'NOT LIKE', '%Unit Sudah Laku%')
            ->orderBy('urutan', 'asc')
            ->get();

        if (!$legends->contains(function ($item) { return strtolower(trim($item->status_progres)) === 'booking'; })) {
            $legends->prepend((object) [
                'status_progres' => 'Booking',
                'warna'          => '#42f202',
            ]);
        }

        $legends = $legends->unique(function ($item) {
            return strtolower(trim($item->status_progres));
        })->values();

        $legendH = 140;
        $destImg = imagecreatetruecolor($srcW, $srcH + $legendH);

        $white = imagecolorallocate($destImg, 255, 255, 255);
        $textColor = imagecolorallocate($destImg, 30, 41, 59);
        $borderColor = imagecolorallocate($destImg, 203, 213, 225);
        $grayText = imagecolorallocate($destImg, 100, 116, 139);

        imagefilledrectangle($destImg, 0, 0, $srcW, $srcH + $legendH, $white);
        imagecopy($destImg, $srcImg, 0, 0, 0, 0, $srcW, $srcH);

        imageline($destImg, 0, $srcH, $srcW, $srcH, $borderColor);

        imagestring($destImg, 5, 25, $srcH + 12, "KETERANGAN STATUS UNIT KAVLING:", $textColor);

        $colCount = 5;
        $colW = (int)(($srcW - 50) / $colCount);
        $rowH = 26;
        $startX = 25;
        $startY = $srcH + 38;

        $idx = 0;
        foreach ($legends as $leg) {
            $cCol = $idx % $colCount;
            $cRow = (int)($idx / $colCount);
            $x = $startX + ($cCol * $colW);
            $y = $startY + ($cRow * $rowH);

            $hex = ltrim($leg->warna, '#');
            if (strlen($hex) == 6) {
                $r = hexdec(substr($hex, 0, 2));
                $g = hexdec(substr($hex, 2, 2));
                $b = hexdec(substr($hex, 4, 2));
            } else {
                $r = 255; $g = 255; $b = 255;
            }
            $legColor = imagecolorallocate($destImg, $r, $g, $b);

            imagefilledrectangle($destImg, $x, $y, $x + 18, $y + 14, $legColor);
            imagerectangle($destImg, $x, $y, $x + 18, $y + 14, $borderColor);

            $label = $leg->status_progres;
            imagestring($destImg, 3, $x + 24, $y + 1, substr($label, 0, 22), $textColor);

            $idx++;
        }

        $copyText = "Copyright (c) 2026 di Kelola Tim Marcom RK GROUP Property";
        imagestring($destImg, 3, 25, $srcH + $legendH - 22, $copyText, $grayText);

        $tglUnduh = "Tanggal Unduh: " . now()->translatedFormat('d F Y H:i') . " WIB";
        $textX = max(25, $srcW - 350);
        imagestring($destImg, 3, $textX, $srcH + $legendH - 22, $tglUnduh, $grayText);

        imagejpeg($destImg, $jpgPath, 95);
        imagedestroy($srcImg);
        imagedestroy($destImg);
    }

    public function cetak(Request $request)
    {
         $request->validate([
        'kode_kavling' => 'required',
        'no_ktp'       => 'nullable',
        ]);

        $kavling = KavlingPeta::with(['lokasi', 'listrikAir', 'customer.marketing'])
            ->where('kode_kavling', $request->kode_kavling)
            ->first();

        if (!$kavling) {
            return back()->with('error', 'Kavling tidak ditemukan');
        }

        $cust = $kavling->customer;

        $listrikAir = $kavling->listrikAir;

        $namaLokasi = $kavling->lokasi->nama_kavling ?? '-';

        $kavlingData = [
            'status'        => $kavling->status ?? 'Terjual',
            'marketing'     => optional($cust?->marketing)->nama_marketing ?? '-',
            'lokasi'        => $namaLokasi,
            'blok'          => $kavling->blok ?? $kavling->kode_kavling ?? '-',
            'luas_tanah'    => $kavling->luas_tanah ?? '-',
            'luas_bangunan' => $kavling->luas_bangunan ?? '-',
            'daya_listrik'  => $kavling->daya_listrik ?? '-',
            'harga'         => (int) ($kavling->hrg_jual ?? 0),
            'no_sertifikat' => $kavling->no_sertifikat ?? '-',
            'foto'          => null,
        ];

        $customerData = [
            'nama'          => $cust->nama_lengkap ?? '-',
            'no_ktp'        => $cust->nik ?? '-',
            'tempat_lahir'  => $cust->tempat_lahir ?? '-',
            'tanggal_lahir' => $cust->tgl_lahir ?? '-',
            'alamat'        => $cust->alamat_ktp ?? '-',
            'no_hp'         => $cust->no_telp ?? '-',
            'pekerjaan'     => $cust->pekerjaan ?? '-',
        ];

        $listrikAirData = [
            'daya_listrik'   => $kavling->daya_listrik ?? '-',
            'no_sertifikat'  => $kavling->no_sertifikat ?? '-',
            'no_rek_listrik' => $listrikAir->norek_listrik ?? '-',
            'no_rek_air'     => $listrikAir->norek_air ?? '-',
        ];

        $kavlingData = [
            'status'        => $request->status ?? 'Terjual',
            'marketing'     => $cust->marketing->nama_marketing ?? '-',
            'lokasi'        => $namaLokasi,
            'blok'          => $request->blok ?? $request->kode_kavling ?? '-',
            'luas_tanah'    => $request->luas_tanah ?? '-',
            'luas_bangunan' => $request->luas_bangunan ?? '-',
            'daya_listrik'  => $request->daya_listrik ?? '-',
            'harga'         => $request->harga ? (int) $request->harga : 0,
            'no_sertifikat' => $request->no_sertifikat ?? '-',
            'foto'          => null,
        ];

        $customerData = [
            'nama'          => $request->nama_customer ?? '-',
            'no_ktp'        => $request->no_ktp ?? '-',
            'tempat_lahir'  => $request->tempat_lahir ?? '-',
            'tanggal_lahir' => $request->tgl_lahir ?? '-',
            'alamat'        => $request->alamat ?? '-',
            'no_hp'         => $request->no_hp ?? '-',
            'pekerjaan'     => $request->pekerjaan ?? '-',
        ];

        $listrikAirData = [
            'daya_listrik'   => $kavling->daya_listrik ?? '-',
            'no_sertifikat'  => $kavling->no_sertifikat ?? '-',
            'no_rek_listrik' => $listrikAir->norek_listrik ?? '-',
            'no_rek_air'     => $listrikAir->norek_air ?? '-',
        ];

        $pengaturanMedia = PengaturanMedia::where('jenis_data', 'kop surat')->first();
        $logoPath        = null;
        if ($pengaturanMedia && $pengaturanMedia->nama_file) {
            $logoPath = public_path('config_media/' . $pengaturanMedia->nama_file);
        }

        $pdf = new \TCPDF('P', 'mm', 'A4');
        $pdf->SetCreator('Sistem Kavling');
        $pdf->SetAuthor('Sistem Kavling');
        $pdf->SetTitle('Data Unit');
        $pdf->SetMargins(15, 45, 15);
        $pdf->AddPage();

        $tanggalCetak = \Carbon\Carbon::now()->translatedFormat('d F Y');

        if ($logoPath && file_exists($logoPath)) {
            $pdf->Image($logoPath, 0, 5, 210);
        }

        $pdf->SetY(35);

        $pdf->SetFont('times', '', 10);
        $pdf->Cell(0, 8, 'Tanggal Cetak : ' . $tanggalCetak, 0, 1, 'R');
        $pdf->Ln(3);

        $pdf->SetTextColor(255, 0, 0);
        $pdf->SetFont('times', 'BU', 14);
        $pdf->Cell(0, 4, 'DATA UNIT RUMAH', 0, 1, 'C');
        $pdf->SetTextColor(0, 0, 0);

        $pdf->SetFont('times', '', 8);
        $pdf->Cell(0, 2, 'Status Rumah : ' . $kavlingData['status'], 0, 1, 'C');
        $pdf->Cell(0, 2, 'Marketing : ' . $kavlingData['marketing'], 0, 1, 'C');
        $pdf->Ln(3);

        $pdf->SetFont('times', 'BU', 12);
        $pdf->Cell(0, 8, 'DATA UNIT RUMAH', 0, 1, 'L');
        $pdf->SetFont('times', '', 10);
        $this->rowData($pdf, 'Lokasi Perumahan', $namaLokasi);
        $this->rowData($pdf, 'No. Blok / Kav', $kavlingData['blok']);
        $this->rowData($pdf, 'Luas Tanah', $kavlingData['luas_tanah']);
        $this->rowData($pdf, 'Luas / Tipe Bangunan', $kavlingData['luas_bangunan']);
        $this->rowData($pdf, 'Daya Listrik', $listrikAirData['daya_listrik']);
        $this->rowData($pdf, 'Harga Jual', 'Rp ' . number_format($kavlingData['harga'], 0, ',', '.'));
        $pdf->Ln(2);

        $pdf->SetFont('times', 'BU', 12);
        $pdf->Cell(0, 8, 'DATA LEGAL', 0, 1, 'L');
        $pdf->SetFont('times', '', 10);
        $this->rowData($pdf, 'ID Rumah', $kavling->id_rumah_sikumbang ?? '-');
        $this->rowData($pdf, 'No. Sertipikat', $listrikAirData['no_sertifikat']);
        $this->rowData($pdf, 'No. Rekening Listrik', $listrikAirData['no_rek_listrik']);
        $this->rowData($pdf, 'No. Rekening Air', $listrikAirData['no_rek_air']);
        $pdf->Ln(2);

        $pdf->SetFont('times', 'BU', 12);
        $pdf->Cell(0, 8, 'DATA CUSTOMER', 0, 1, 'L');
        $pdf->SetFont('times', '', 10);
        $this->rowData($pdf, 'Nama Lengkap', $customerData['nama']);
        $this->rowData($pdf, 'No. KTP', $customerData['no_ktp']);
        $this->rowData($pdf, 'Tempat / Tgl Lahir', ($customerData['tempat_lahir'] ?? '-') . ', ' . ($customerData['tanggal_lahir'] ?? '-'));
        $this->rowData($pdf, 'Alamat KTP', $customerData['alamat']);
        $this->rowData($pdf, 'No. Telp / WA', $customerData['no_hp']);
        $this->rowData($pdf, 'Pekerjaan', $customerData['pekerjaan']);
        $pdf->Ln(2);


        $pdf->Output('Data_Unit_' . ($kavlingData['blok'] ?? 'unknown') . '.pdf', 'I');
    }

     private function rowData($pdf, $label, $value)
    {
        $pdf->SetFont('times', 'B', 10);
        $pdf->Cell(60, 7, $label, 0, 0, 'L');
        $pdf->SetFont('times', '', 10);
        $pdf->MultiCell(0, 7, ': ' . $value, 0, 'L', false, 1);
    }
}
