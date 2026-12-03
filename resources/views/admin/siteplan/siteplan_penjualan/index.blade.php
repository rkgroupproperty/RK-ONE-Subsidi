<!-- resources/views/admin/bank/index.blade.php -->
@extends('admin.layout_admin')
@section('content')
    <style>
        .legend {
            position: fixed;
            top: 80px;
            right: 30px;
            padding: 10px;
            font-size: 14px;
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.4);
            transition: right 0.3s ease;
            width: 200px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }

        .legend-color {
            width: 20px;
            height: 20px;
            margin-right: 5px;
            border-radius: 50%;
            border: 2px solid #000;
        }

        .toggle-btn {
            width: 100%;
            padding: 5px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
            margin-top: 10px;
        }

        .show-btn {
            position: fixed;
            top: 100px;
            right: 30px;
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            box-shadow: 0 1px 5px rgba(0, 0, 0, 0.4);
            cursor: pointer;
            display: none;
        }

        .svg-container {
            width: 100%;
            height: 72vh;
            min-height: 560px;
            max-height: 820px;
            overflow: hidden;
            background: #ffffff;
            border: 2px solid #cbd5e1;
            border-radius: 10px;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: inset 0 2px 6px rgba(0,0,0,0.03);
        }

        @php
            $isKomersil = (str_contains(request()->getHost(), 'komersil') || (session('app_type') === 'komersil' && !str_contains(request()->getHost(), 'subsidi')));
        @endphp

        @if ($isKomersil)
        /* Styling Komersil - Opacity & Multiply KHUSUS pada overlay kavling interaktif (a.detail-button), BUKAN denah background */
        a.detail-button polygon,
        a.detail-button path,
        a.detail-button polyline,
        polygon.kavling-poly,
        path.kavling-poly,
        polyline.kavling-poly {
            transition: fill 0.2s ease, stroke 0.2s ease, filter 0.2s ease, fill-opacity 0.2s ease;
            vector-effect: non-scaling-stroke;
            fill-opacity: 0.78 !important;
            mix-blend-mode: multiply !important;
            stroke: rgba(0, 0, 0, 0.55) !important;
            stroke-width: 1px !important;
            cursor: pointer !important;
        }
        /* Unit belum terjual (putih #ffffff) dibuat transparan agar gambar denah & nomor lot terlihat jelas tanpa bertumpuk */
        a.detail-button polygon[style*="#ffffff"],
        a.detail-button polygon[style*="#FFFFFF"],
        a.detail-button polygon[style*="fill:#ffffff"],
        a.detail-button polygon[style*="fill: #ffffff"],
        a.detail-button path[style*="#ffffff"],
        a.detail-button path[style*="#FFFFFF"],
        a.detail-button path[style*="fill:#ffffff"],
        a.detail-button path[style*="fill: #ffffff"],
        a.detail-button polyline[style*="#ffffff"],
        a.detail-button polyline[style*="#FFFFFF"],
        a.detail-button polyline[style*="fill:#ffffff"],
        a.detail-button polyline[style*="fill: #ffffff"],
        polygon.kavling-poly[style*="#ffffff"],
        polygon.kavling-poly[style*="#FFFFFF"],
        polygon.kavling-poly[style*="fill:#ffffff"],
        polygon.kavling-poly[style*="fill: #ffffff"],
        path.kavling-poly[style*="#ffffff"],
        path.kavling-poly[style*="#FFFFFF"],
        path.kavling-poly[style*="fill:#ffffff"],
        path.kavling-poly[style*="fill: #ffffff"],
        polyline.kavling-poly[style*="#ffffff"],
        polyline.kavling-poly[style*="#FFFFFF"],
        polyline.kavling-poly[style*="fill:#ffffff"],
        polyline.kavling-poly[style*="fill: #ffffff"] {
            fill: transparent !important;
            fill-opacity: 0 !important;
            stroke: rgba(37, 99, 235, 0.35) !important;
            stroke-width: 1px !important;
            mix-blend-mode: normal !important;
        }
        /* Efek hover interaktif */
        a.detail-button polygon:hover,
        a.detail-button path:hover,
        a.detail-button polyline:hover,
        polygon.kavling-poly:hover,
        path.kavling-poly:hover,
        polyline.kavling-poly:hover {
            fill-opacity: 0.25 !important;
            stroke: #1d4ed8 !important;
            stroke-width: 2.5px !important;
            filter: drop-shadow(0 0 6px rgba(37, 99, 235, 0.7));
            cursor: pointer !important;
        }
        @else
        /* Styling Subsidi (Asli 100% Cerah, Rapi, & Jelas) */
        polygon.kavling-poly,
        path.kavling-poly,
        polyline.kavling-poly,
        a.detail-button polygon,
        a.detail-button path,
        a.detail-button polyline {
            transition: fill 0.2s ease, stroke 0.2s ease, filter 0.2s ease;
            vector-effect: non-scaling-stroke !important;
            cursor: pointer !important;
            stroke: #334155 !important;
            stroke-width: 1.2px !important;
            stroke-linejoin: round !important;
        }

        /* Blok unit Ready (putih #ffffff) di Subsidi berlatar putih bersih dengan garis batas kavling tegas rapi */
        polygon.kavling-poly[style*="#ffffff"],
        polygon.kavling-poly[style*="#FFFFFF"],
        polygon.kavling-poly[style*="fill:#ffffff"],
        polygon.kavling-poly[style*="fill: #ffffff"],
        path.kavling-poly[style*="#ffffff"],
        path.kavling-poly[style*="#FFFFFF"],
        path.kavling-poly[style*="fill:#ffffff"],
        path.kavling-poly[style*="fill: #ffffff"],
        polyline.kavling-poly[style*="#ffffff"],
        polyline.kavling-poly[style*="#FFFFFF"],
        polyline.kavling-poly[style*="fill:#ffffff"],
        polyline.kavling-poly[style*="fill: #ffffff"],
        a.detail-button polygon[style*="#ffffff"],
        a.detail-button polygon[style*="#FFFFFF"],
        a.detail-button polygon[style*="fill:#ffffff"],
        a.detail-button polygon[style*="fill: #ffffff"],
        a.detail-button path[style*="#ffffff"],
        a.detail-button path[style*="#FFFFFF"],
        a.detail-button path[style*="fill:#ffffff"],
        a.detail-button path[style*="fill: #ffffff"],
        a.detail-button polyline[style*="#ffffff"],
        a.detail-button polyline[style*="#FFFFFF"],
        a.detail-button polyline[style*="fill:#ffffff"],
        a.detail-button polyline[style*="fill: #ffffff"] {
            fill: #ffffff !important;
            fill-opacity: 1 !important;
            stroke: #475569 !important;
            stroke-width: 1.2px !important;
        }

        /* Efek hover interaktif */
        polygon.kavling-poly:hover,
        path.kavling-poly:hover,
        polyline.kavling-poly:hover,
        a.detail-button polygon:hover,
        a.detail-button path:hover,
        a.detail-button polyline:hover {
            fill: #93c5fd !important;
            fill-opacity: 0.8 !important;
            stroke: #1d4ed8 !important;
            stroke-width: 2.5px !important;
            filter: drop-shadow(0 0 6px rgba(37, 99, 235, 0.7));
            cursor: pointer !important;
        }

        /* Pastikan label teks nomor kavling di Subsidi tegas dan mudah dibaca */
        a.detail-button text {
            font-family: 'Bahnschrift', 'Segoe UI', Arial, sans-serif !important;
            font-weight: 600 !important;
            letter-spacing: 0.4px !important;
        }
        @endif

        .svg-container svg {
            width: 100%;
            height: 100%;
            max-width: 100%;
            max-height: 100%;
            cursor: grab;
            transition: transform 0.1s ease-out;
        }
    </style>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0 font-weight-bold text-lg text-dark">Siteplan</h1>
                    </div>
                </div>
            </div>
        </div>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-12">

                        <!-- ================================================================================================== -->

                        <div class="card card-primary card-outline card-outline-tabs">
                            @php
                                $activeLokasiId = request('id_lokasi') ?? ($lokasiKavling->first()->id ?? 1);
                            @endphp
                            <div class="card-header p-0 border-bottom-0">
                                <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                                    @foreach ($lokasiKavling as $index => $kav)
                                        <li class="nav-item">
                                            <a class="nav-link {{ $kav->id == $activeLokasiId ? 'active' : '' }}"
                                                id="custom-tabs-four-{{ $kav->id }}-tab" data-toggle="pill"
                                                href="#custom-tabs-four-{{ $kav->id }}" role="tab">
                                                {{ $kav->nama_kavling }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="card-body">
                                <div class="tab-content" id="custom-tabs-four-tabContent">
                                    @foreach ($lokasiKavling as $index => $kav)
                                        <div class="tab-pane fade {{ $kav->id == $activeLokasiId ? 'show active' : '' }}"
                                            id="custom-tabs-four-{{ $kav->id }}" role="tabpanel">

                                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                                <div>
                                                    <a href="{{ route('siteplan-penjualan.cetak.pdf', $kav->id) }}" target="_blank"
                                                        class="btn btn-danger btn-sm mr-1">
                                                        <i class="fas fa-file-pdf mr-1"></i> Cetak Denah PDF
                                                    </a>
                                                    <a href="{{ route('siteplan-penjualan.cetak.jpg', $kav->id) }}" target="_blank"
                                                        class="btn btn-primary btn-sm">
                                                        <i class="fas fa-file-image mr-1"></i> Download Denah JPG
                                                    </a>
                                                </div>
                                                <div class="d-flex align-items-center flex-wrap" style="gap: 8px;">
                                                    <div class="btn-group btn-group-sm mr-2">
                                                        <button type="button" class="btn btn-outline-secondary btn-zoom-in" title="Perbesar Denah">
                                                            <i class="fas fa-search-plus"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-outline-secondary btn-zoom-out" title="Perkecil Denah">
                                                            <i class="fas fa-search-minus"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-outline-secondary zoom-level-badge" style="min-width: 52px; font-weight: 600;" disabled>
                                                            100%
                                                        </button>
                                                    </div>
                                                    <button type="button" class="btn btn-success btn-sm reset-button btn-zoom-reset">
                                                        <i class="fas fa-sync-alt mr-1"></i> Reset Siteplan
                                                    </button>
                                                </div>
                                            </div>

                                            {{-- SVG Container khusus lokasi ini --}}
                                            <div class="svg-container mt-2">
                                                {{-- SVG Header --}}
                                                @if ($kav->masterSvg)
                                                    {!! str_replace(['[[lebar]]', '[[tinggi]]'], ['100%', '100%'], $kav->masterSvg->header_svg) !!}
                                                @endif

                                                {{-- Loop kavling --}}
                                                @foreach ($kav->kavlingPeta as $pt)
                                                    @if (empty($pt->map))
                                                        @continue
                                                    @endif
                                                    @php
                                                        $warna = '#ffffff';

                                                        if ($pt->customer) {
                                                            $warna = $pt->customer->progres->warna ?? '#ffffff';
                                                        } elseif ($pt->status == 1 || $pt->status == 2 || $pt->pengajuanHold) {
                                                            $warna = '#42f202';
                                                        }
                                                    @endphp


                                                    @if ($pt->jenis_map == 'polygon')
                                                        <a href="javascript:void(0);" class="detail-button"
                                                            data-id="{{ $pt->id }}"
                                                            data-kavling="{{ $pt->kode_kavling }}"
                                                            title="{{ $pt->kode_kavling }}"
                                                            data-url="{{ route('siteplan-penjualan.show', $pt->id) }}">
                                                            {!! str_replace(
                                                                ['[[1]]', '[[2]]', '[[3]]', '[[4]]'],
                                                                [$pt->map, $warna, $pt->matrik, $pt->kode_kavling],
                                                                $kav->masterSvg->polygon_svg,
                                                            ) !!}
                                                        </a>
                                                    @elseif ($pt->jenis_map == 'polyline')
                                                        <a href="javascript:void(0);" class="detail-button"
                                                            data-id="{{ $pt->id }}"
                                                            data-kavling="{{ $pt->kode_kavling }}"
                                                            title="{{ $pt->kode_kavling }}"
                                                            data-url="{{ route('siteplan-penjualan.show', $pt->id) }}">
                                                            {!! str_replace(
                                                                ['[[1]]', '[[2]]', '[[3]]', '[[4]]'],
                                                                [$pt->map, $warna, $pt->matrik, $pt->kode_kavling],
                                                                $kav->masterSvg->polyline_svg ?? $kav->masterSvg->polygon_svg,
                                                            ) !!}
                                                        </a>
                                                    @elseif ($pt->jenis_map == 'path')
                                                        <a href="javascript:void(0);" class="detail-button"
                                                            data-id="{{ $pt->id }}"
                                                            data-kavling="{{ $pt->kode_kavling }}"
                                                            title="{{ $pt->kode_kavling }}"
                                                            data-url="{{ route('siteplan-penjualan.show', $pt->id) }}">
                                                            {!! str_replace(
                                                                ['[[1]]', '[[2]]', '[[3]]', '[[4]]'],
                                                                [$pt->map, $warna, $pt->matrik, $pt->kode_kavling],
                                                                $kav->masterSvg->path_svg,
                                                            ) !!}
                                                        </a>
                                                    @endif
                                                @endforeach

                                                {{-- SVG Footer --}}
                                                @if ($kav->masterSvg)
                                                    {!! $kav->masterSvg->footer_svg !!}
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- /.card -->
                        </div>
                    </div>

                    <!-- ========================================================================================== -->

                    <!-- Tombol show di luar legenda -->
                    <button class="show-btn btn-xs" id="show-btn" onclick="toggleLegend()">Show</button>

                    <!-- Tambahkan legenda -->
                    <div class="legend" id="legend">
                        @foreach ($legend as $item)
                            <div class="legend-item">
                                <div class="legend-color" style="background-color: {{ $item->warna }}"></div>
                                {{ $item->status_progres }}
                            </div>
                        @endforeach

                        <!-- Tombol hide -->
                        <button class="toggle-btn" onclick="toggleLegend()">Hide</button>
                    </div>
                    <!-- ========================================================================================== -->

                </div>
            </div>
        </section>
    </div><!-- /.container-fluid -->
    <!-- /.content-wrapper -->

    <div class="modal fade" id="modalDetail" data-focus="false" tabindex="-1" role="dialog"
        aria-labelledby="modalDetailLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="modal-header bg-indigo">
                    <h5 class="modal-title text-white font-weight-bold" id="modalDetailLabel">Detail Data Kavling</h5>
                    <div class="ml-auto d-flex align-items-center">
                        <button type="button" class="btn btn-primary btn-sm mr-2" id="btn-cetak">
                            <i class="fas fa-print"></i> Cetak Data
                        </button>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                </div>
                <div class="modal-body">
                    <div class="card card-primary card-outline card-outline-tabs">
                        <div class="card-header p-0 border-bottom-0">
                            <ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="custom-tabs-four-101-tab" data-toggle="pill"
                                        href="#custom-tabs-four-101">Data Unit Rumah</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="custom-tabs-four-102-tab" data-toggle="pill"
                                        href="#custom-tabs-four-102">Data Customer</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="custom-tabs-four-104-tab" data-toggle="pill"
                                        href="#custom-tabs-four-104">Tagihan & Pembayaran</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="custom-tabs-four-105-tab" data-toggle="pill"
                                        href="#custom-tabs-four-105">Listrik & Air</a>
                                </li>
                            </ul>
                        </div>

                        <div class="card-body">
                            <div class="tab-content" id="custom-tabs-four-tabContent">
                                <div class="tab-pane fade show active" id="custom-tabs-four-101">
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Perumahan</label>
                                        <div class="col-sm-3">
                                            <input type="text" name="nama_kavling" id="nama_kavling"
                                                class="form-control" readonly>
                                        </div>
                                        <label class="col-sm-2 col-form-label">Kode Kavling</label>
                                        <div class="col-sm-2">
                                            <input type="text" name="kode_kavling" id="kode_kavling"
                                                class="form-control" readonly>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Panjang Kanan</label>
                                        <div class="col-sm-3">
                                            <div class="input-group">
                                                <input type="text" name="panjang_kanan" id="panjang_kanan"
                                                    class="form-control format-decimal" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">m</span>
                                                </div>
                                            </div>
                                        </div>
                                        <label class="col-sm-2 col-form-label">Panjang Kiri</label>
                                        <div class="col-sm-3">
                                            <div class="input-group">
                                                <input type="text" name="panjang_kiri" id="panjang_kiri"
                                                    class="form-control format-decimal" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">m</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Lebar Depan</label>
                                        <div class="col-sm-3">
                                            <div class="input-group">
                                                <input type="text" name="lebar_depan" id="lebar_depan"
                                                    class="form-control format-decimal" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">m</span>
                                                </div>
                                            </div>
                                        </div>
                                        <label class="col-sm-2 col-form-label">Lebar Belakang</label>
                                        <div class="col-sm-3">
                                            <div class="input-group">
                                                <input type="text" name="lebar_belakang" id="lebar_belakang"
                                                    class="form-control format-decimal" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">m</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Luas Tanah</label>
                                        <div class="col-sm-3">
                                            <div class="input-group">
                                                <input type="text" name="luas_tanah" id="luas_tanah"
                                                    class="form-control format-decimal" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">m²</span>
                                                </div>
                                            </div>
                                        </div>
                                        <label class="col-sm-2 col-form-label">Luas Bangunan</label>
                                        <div class="col-sm-3">
                                            <div class="input-group">
                                                <input type="text" name="luas_bangunan" id="luas_bangunan"
                                                    class="form-control format-decimal" readonly>
                                                <div class="input-group-append">
                                                    <span class="input-group-text">m²</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Harga Jual -->
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Harga Jual</label>
                                        <div class="col-sm-3">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Rp.</span>
                                                </div>
                                                <input type="text" name="hrg_jual" id="hrg_jual"
                                                    class="form-control format-number" readonly>
                                            </div>
                                        </div>
                                        <label class="col-sm-2 col-form-label">Daya Listrik</label>
                                        <div class="col-sm-3">
                                            <input type="text" name="daya_listrik" id="daya_listrik"
                                                class="form-control format-number" readonly>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Keterangan</label>
                                        <div class="col-sm-3">
                                            <textarea name="keterangan" id="keterangan" class="form-control" rows="3" readonly></textarea>
                                        </div>
                                        <label class="col-sm-2 col-form-label">No. Sertif</label>
                                        <div class="col-sm-3">
                                            <input type="text" name="no_sertifikat" id="no_sertifikat"
                                                class="form-control" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="custom-tabs-four-102">
                                    <!-- Nama Lengkap -->
                                    <div class="form-group row">
                                        <label for="nama_lengkap" class="col-sm-2 col-form-label">Nama
                                            Lengkap</label>
                                        <div class="col-sm-4">
                                            <input type="text" class="form-control" id="nama_lengkap"
                                                name="nama_lengkap" readonly>
                                        </div>
                                    </div>

                                    <!-- No. KTP -->
                                    <div class="form-group row">
                                        <label for="nik" class="col-sm-2 col-form-label">No. KTP</label>
                                        <div class="col-sm-3">
                                            <input name="nik" id="nik" class="form-control" type="text"
                                                readonly>
                                        </div>
                                        <label for="no_telp" class="col-sm-2 col-form-label">No. Telp / WA</label>
                                        <div class="col-sm-3">
                                            <input name="no_telp" id="no_telp" class="form-control" type="text"
                                                readonly>
                                        </div>
                                    </div>

                                    <!-- Tempat Lahir -->
                                    <div class="form-group row">
                                        <label for="tempat_lahir" class="col-sm-2 col-form-label">Tempat
                                            Lahir</label>
                                        <div class="col-sm-3">
                                            <input name="tempat_lahir" id="tempat_lahir" class="form-control"
                                                type="text" readonly>
                                        </div>
                                        <label for="tgl_lahir_id" class="col-sm-2 col-form-label">Tanggal
                                            Lahir</label>
                                        <div class="col-sm-3">
                                            <input name="text" id="tgl_lahir" class="form-control" type="date"
                                                readonly>
                                        </div>
                                    </div>

                                    <!-- Jenis Kelamin -->
                                    <div class="form-group row">
                                        <label for="jenis_kelamin_id" class="col-sm-2 col-form-label">Jenis
                                            Kelamin</label>
                                        <div class="col-sm-3">
                                            <input type="text" class="form-control" id="jenis_kelamin"
                                                name="jenis_kelamin" readonly>
                                        </div>
                                    </div>

                                    <!-- Alamat KTP -->
                                    <div class="form-group row">
                                        <label for="alamat_ktp" class="col-sm-2 col-form-label">Alamat KTP</label>
                                        <div class="col-sm-3">
                                            <textarea name="alamat_ktp" id="alamat_ktp" class="form-control" rows="2" readonly></textarea>
                                        </div>
                                        <label for="alamat_domisili" class="col-sm-2 col-form-label">Alamat
                                            Domisili</label>
                                        <div class="col-sm-3">
                                            <textarea name="alamat_domisili" id="alamat_domisili" class="form-control" rows="2" readonly></textarea>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="npwp" class="col-sm-2 col-form-label">NPWP</label>
                                        <div class="col-sm-3">
                                            <input name="npwp" id="npwp" class="form-control" type="text"
                                                readonly>
                                        </div>
                                        <label for="jenis_pembelian" class="col-sm-2 col-form-label">Jenis
                                            Pembelian</label>
                                        <div class="col-sm-3">
                                            <input name="jenis_pembelian" id="jenis_pembelian" class="form-control"
                                                type="text" readonly>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="custom-tabs-four-104">
                                    <h5>- Tagihan - </h5>
                                    <table class="table table-bordered table-tagihan">
                                        <thead>
                                            <tr class="table-primary">
                                                <th width="30px">No</th>
                                                <th>Deskripsi Tagihan</th>
                                                <th>Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="2" align="right"><b>Total Tagihan</b></td>
                                                <td align="right" id="total-tagihan"><b>Rp. 0</b></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <h5>- Pemasukan - </h5>
                                    <table class="table table-bordered table-pemasukan">
                                        <thead>
                                            <tr class="table-success">
                                                <th width="30px">No</th>
                                                <th>Tanggal</th>
                                                <th>Kategori</th>
                                                <th>Deskripsi</th>
                                                <th>Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="4" align="right"><b>Total Pemasukan</b></td>
                                                <td align="right" id="total-pemasukan"><b>Rp. 0</b></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                             <div class="tab-pane fade" id="custom-tabs-four-105">
                                    <div class="row">
                                        <div class="col-md-6">

                                            <div class="form-group row">
                                                <label for="norek_listrik" class="col-sm-4 col-form-label">No. Rekening Listrik</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" id="norek_listrik" name="norek_listrik" readonly>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label>Foto Listrik 1</label>
                                                <div class="img-thumbnail mb-2 d-flex align-items-center justify-content-center mx-auto"
                                                    id="previewFotoListrik1"
                                                    style="max-width: 100%; height: 250px; background-color: #f8f9fa; border: 1px solid #dee2e6; overflow: hidden;">
                                                    <span style="color: #6c757d;">Tidak ada foto</span>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label>Foto Listrik 2</label>
                                                <div class="img-thumbnail mb-2 d-flex align-items-center justify-content-center mx-auto"
                                                    id="previewFotoListrik2"
                                                    style="max-width: 100%; height: 250px; background-color: #f8f9fa; border: 1px solid #dee2e6; overflow: hidden;">
                                                    <span style="color: #6c757d;">Tidak ada foto</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">

                                            <div class="form-group row">
                                                <label for="norek_air" class="col-sm-4 col-form-label">No. Rekening Air</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" id="norek_air" name="norek_air" readonly>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label>Foto Air 1</label>
                                                <div class="img-thumbnail mb-2 d-flex align-items-center justify-content-center mx-auto"
                                                    id="previewFotoAir1"
                                                    style="max-width: 100%; height: 250px; background-color: #f8f9fa; border: 1px solid #dee2e6; overflow: hidden;">
                                                    <span style="color: #6c757d;">Tidak ada foto</span>
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label>Foto Air 2</label>
                                                <div class="img-thumbnail mb-2 d-flex align-items-center justify-content-center mx-auto"
                                                    id="previewFotoAir2"
                                                    style="max-width: 100%; height: 250px; background-color: #f8f9fa; border: 1px solid #dee2e6; overflow: hidden;">
                                                    <span style="color: #6c757d;">Tidak ada foto</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Keluar</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
      $(document).on('click', '#btn-cetak', function () {
            const data = {
                _token: $('meta[name="csrf-token"]').attr('content'),

                kode_kavling: $('#kode_kavling').val(),
                status: 'Terjual',
                lokasi: $('#nama_kavling').val(),
                blok: $('#kode_kavling').val(),
                luas_tanah: $('#luas_tanah').val(),
                luas_bangunan: $('#luas_bangunan').val(),
                daya_listrik: $('#daya_listrik').val(),
                harga: $('#hrg_jual').val()?.replace(/[^0-9]/g, ''),
                no_sertifikat: $('#no_sertifikat').val(),

                nama_customer: $('#nama_lengkap').val(),
                no_ktp: $('#nik').val(),
                tempat_lahir: $('#tempat_lahir').val(),
                tgl_lahir: $('#tgl_lahir').val(),
                alamat: $('#alamat_ktp').val(),
                no_hp: $('#no_telp').val(),
                pekerjaan: $('#pekerjaan').val(),

                no_rek_listrik: '',
                no_rek_air: '',
                marketing: '-',
                foto: '',
            };

            if (!data.kode_kavling || !data.nama_customer) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Data tidak lengkap. Pastikan detail kavling sudah dimuat.',
                });
                return;
            }

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route('penjualan.cetak') }}';
            form.target = '_blank';

            for (const key in data) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = data[key] ?? '';
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
        });


        function toggleLegend() {
            var legend = document.getElementById('legend');
            var showBtn = document.getElementById('show-btn');

            if (legend.style.right === '30px' || legend.style.right === '') {
                legend.style.right = '-300px';
                showBtn.style.display = 'block';
            } else {
                legend.style.right = '30px';
                showBtn.style.display = 'none';
            }
        }

        $(document).on('click', '.detail-button', function() {
            var url = $(this).data('url');

            $.get(url, function(response) {
                if (response.success) {

                    const formatNumber = (number) => {
                        let num = parseFloat(number);
                        return isNaN(num) ? 0 : num.toLocaleString('id-ID');
                    };

                    $('#nama_kavling').val(response.data.lokasi.nama_kavling);
                    $('#kode_kavling').val(response.data.kode_kavling);
                    $('#panjang_kanan').val(response.data.panjang_kanan);
                    $('#panjang_kiri').val(response.data.panjang_kiri);
                    $('#lebar_depan').val(response.data.lebar_depan);
                    $('#lebar_belakang').val(response.data.lebar_belakang);
                    $('#luas_tanah').val(response.data.luas_tanah);
                    $('#luas_bangunan').val(response.data.luas_bangunan);
                    $('#hrg_meter').val(formatNumber(response.data.hrg_meter));
                    $('#tipe_bangunan').val(response.data.tipe_bangunan);
                    $('#hrg_jual').val(formatNumber(response.data.hrg_jual));
                    $('#daya_listrik').val(formatNumber(response.data.daya_listrik));
                    $('#keterangan').val(response.data.keterangan);
                    $('#no_sertifikat').val(response.data.no_sertifikat);

                    if (response.data.customer) {
                        $('#nama_lengkap').val(response.data.customer.nama_lengkap);
                        $('#nik').val(response.data.customer.nik);
                        $('#no_telp').val(response.data.customer.no_telp);
                        $('#tempat_lahir').val(response.data.customer.tempat_lahir);
                        $('#tgl_lahir').val(response.data.customer.tgl_lahir);
                        $('#jenis_kelamin').val(response.data.customer.jenis_kelamin);
                        $('#alamat_ktp').val(response.data.customer.alamat_ktp);
                        $('#alamat_domisili').val(response.data.customer.alamat_domisili);
                        $('#npwp').val(response.data.customer.npwp);
                        $('#jenis_pembelian').val(response.data.customer.jenis_pembelian);
                    } else if (response.data.pengajuan_hold) {
                        $('#nama_lengkap').val(response.data.pengajuan_hold.nama_lengkap + ' (Sedang Booking)');
                        $('#nik').val(response.data.pengajuan_hold.nik);
                        $('#no_telp').val(response.data.pengajuan_hold.no_telp);
                        $('#tempat_lahir').val(response.data.pengajuan_hold.tempat_lahir);
                        $('#tgl_lahir').val(response.data.pengajuan_hold.tgl_lahir);
                        $('#jenis_kelamin').val(response.data.pengajuan_hold.jenis_kelamin);
                        $('#alamat_ktp').val(response.data.pengajuan_hold.alamat_ktp);
                        $('#alamat_domisili').val(response.data.pengajuan_hold.alamat_domisili);
                        $('#npwp').val(response.data.pengajuan_hold.npwp);
                        $('#jenis_pembelian').val(response.data.pengajuan_hold.jenis_pembelian || 'KPR');
                    } else {
                        $('#nama_lengkap, #nik, #no_telp, #tempat_lahir, #tgl_lahir, #jenis_kelamin, #alamat_ktp, #alamat_domisili, #npwp, #jenis_pembelian')
                            .val('');
                    }

                    if (response.data.listrik_air) {
                        $('#norek_listrik').val(response.data.listrik_air.norek_listrik || '-');
                        $('#norek_air').val(response.data.listrik_air.norek_air || '-');

                        let fotoListrik1 = response.data.listrik_air.foto_listrik;
                        let previewListrik1 = $('#previewFotoListrik1');
                        if (fotoListrik1) {
                            let imageUrl1 = '/assets/legal/listrik_air/listrik_1/' + fotoListrik1;
                            previewListrik1.html(
                                `<img src="${imageUrl1}" alt="Foto Listrik 1" style="max-height: 100%; max-width: 100%;">`
                            );
                        } else {
                            previewListrik1.html(`<span style="color: #6c757d;">Tidak ada foto</span>`);
                        }

                        let fotoListrik2 = response.data.listrik_air.foto_listrik_2;
                        let previewListrik2 = $('#previewFotoListrik2');
                        if (fotoListrik2) {
                            let imageUrl2 = '/assets/legal/listrik_air/listrik_2/' + fotoListrik2;
                            previewListrik2.html(
                                `<img src="${imageUrl2}" alt="Foto Listrik 2" style="max-height: 100%; max-width: 100%;">`
                            );
                        } else {
                            previewListrik2.html(`<span style="color: #6c757d;">Tidak ada foto</span>`);
                        }

                        let fotoAir1 = response.data.listrik_air.foto_air;
                        let previewAir1 = $('#previewFotoAir1');
                        if (fotoAir1) {
                            let imageUrl3 = '/assets/legal/listrik_air/air_1/' + fotoAir1;
                            previewAir1.html(
                                `<img src="${imageUrl3}" alt="Foto Air 1" style="max-height: 100%; max-width: 100%;">`
                            );
                        } else {
                            previewAir1.html(`<span style="color: #6c757d;">Tidak ada foto</span>`);
                        }

                        let fotoAir2 = response.data.listrik_air.foto_air_2;
                        let previewAir2 = $('#previewFotoAir2');
                        if (fotoAir2) {
                            let imageUrl4 = '/assets/legal/listrik_air/air_2/' + fotoAir2;
                            previewAir2.html(
                                `<img src="${imageUrl4}" alt="Foto Air 2" style="max-height: 100%; max-width: 100%;">`
                            );
                        } else {
                            previewAir2.html(`<span style="color: #6c757d;">Tidak ada foto</span>`);
                        }
                    } else {
                        $('#norek_listrik, #norek_air').val('-');
                        $('#previewFotoListrik1, #previewFotoListrik2, #previewFotoAir1, #previewFotoAir2')
                            .html(`<span style="color: #6c757d;">Tidak ada foto</span>`);
                    }

                    let tbodyTagihan = $('.table-tagihan tbody');
                    tbodyTagihan.empty();
                    response.tagihan.forEach((row, index) => {
                        tbodyTagihan.append(`
                            <tr>
                                <td>${index + 1}</td>
                                <td>${row.deskripsi ?? '-'}</td>
                                <td class="text-end">Rp. ${formatNumber(row.nominal)}</td>
                            </tr>
                        `);
                    });
                    $('#total-tagihan').html(`<b>Rp. ${formatNumber(response.total_tagihan)}</b>`);

                    let tbodyPemasukan = $('.table-pemasukan tbody');
                    tbodyPemasukan.empty();
                    response.pemasukan.forEach((row, index) => {
                        let kategori = row.kategori ? row.kategori.kategori : '-';
                        tbodyPemasukan.append(`
                            <tr>
                                <td>${index + 1}</td>
                                <td>${formatTanggalIndo(row.tanggal)}</td>
                                <td>${kategori}</td>
                                <td>${row.keterangan ?? '-'}</td>
                                <td class="text-end">Rp. ${formatNumber(row.nominal)}</td>
                            </tr>
                        `);
                    });
                    $('#total-pemasukan').html(`<b>Rp. ${formatNumber(response.total_pemasukan)}</b>`);

                    $('#modalDetail').modal('show');
                }
            });
        });

        $('#modalForm').on('hidden.bs.modal', function() {
            $('#formData')[0].reset();
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();
            $('#jenis_kelamin').val('').trigger('change');
            $('#status').val('').trigger('change');

            let submitBtn = $('#submitBtn');
            let spinner = submitBtn.find('.spinner-border');
            let btnText = submitBtn.find('.button-text');

            spinner.addClass('d-none');
            btnText.text('Simpan');
            submitBtn.prop('disabled', false);

        });

        function formatTanggalIndo(tanggal) {
            if (!tanggal) return '-';
            const bulanIndo = [
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
            ];
            let d = new Date(tanggal);
            let tgl = d.getDate();
            let bln = bulanIndo[d.getMonth()];
            let thn = d.getFullYear();
            return `${tgl} ${bln} ${thn}`;
        }
    </script>
    <script src={{ asset('assets/svg_1.js') }}></script>
@endpush
