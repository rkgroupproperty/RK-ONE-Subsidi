@extends('admin.layout_admin')
@section('content')
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
            </div><!-- /.container-fluid -->
        </section>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header p-3">
                                <div class="d-flex align-content-center justify-content-between">
                                    <h3 class="font-weight-bold text-lg">Data Proses Bank</h3>
                                    <div class="d-flex align-items-center" style="gap: 3px">
                                        <a href="{{ route('export.transaksi.wawancara') }}" target="_blank" id="btn-export-excel" class="btn btn-sm btn-success mr-2"><i class="fas fa-file-excel mr-1"></i> Excel</a>
                                        <button class="btn btn-primary btn-sm" data-toggle="modal"
                                            data-target="#modalForm"><i class="fas fa-plus" id="btnTambah"></i>
                                            Tambah Data Proses Bank</button>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                {{-- KPI Ringkasan Status Proses Bank --}}
                                <div class="row mb-3" id="proses-bank-kpi">
                                    <div class="col-6 col-md-3 mb-2">
                                        <div class="pb-kpi-card pb-kpi-aktif active" data-status="aktif" role="button">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <div class="pb-kpi-label">Aktif di Bank</div>
                                                    <div class="pb-kpi-value" id="stat-aktif">{{ $stats['aktif'] ?? 0 }}</div>
                                                    <div class="pb-kpi-sub">Proses &amp; Diterima</div>
                                                </div>
                                                <div class="pb-kpi-icon bg-primary-soft text-primary">
                                                    <i class="fas fa-university"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3 mb-2">
                                        <div class="pb-kpi-card pb-kpi-proses" data-status="proses" role="button">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <div class="pb-kpi-label">Sedang Diproses</div>
                                                    <div class="pb-kpi-value" id="stat-proses">{{ $stats['proses'] ?? 0 }}</div>
                                                    <div class="pb-kpi-sub">Menunggu Analisa Bank</div>
                                                </div>
                                                <div class="pb-kpi-icon bg-info-soft text-info">
                                                    <i class="fas fa-clock"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3 mb-2">
                                        <div class="pb-kpi-card pb-kpi-diterima" data-status="diterima" role="button">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <div class="pb-kpi-label">Diterima Bank</div>
                                                    <div class="pb-kpi-value text-success" id="stat-diterima">{{ $stats['diterima'] ?? 0 }}</div>
                                                    <div class="pb-kpi-sub">Siap Lanjut SP3K</div>
                                                </div>
                                                <div class="pb-kpi-icon bg-success-soft text-success">
                                                    <i class="fas fa-check-circle"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-3 mb-2">
                                        <div class="pb-kpi-card pb-kpi-ditolak" data-status="ditolak" role="button">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <div class="pb-kpi-label">Ditolak Bank</div>
                                                    <div class="pb-kpi-value text-danger" id="stat-ditolak">{{ $stats['ditolak'] ?? 0 }}</div>
                                                    <div class="pb-kpi-sub">Kembali ke Proses Admin</div>
                                                </div>
                                                <div class="pb-kpi-icon bg-danger-soft text-danger">
                                                    <i class="fas fa-undo-alt"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-3 p-2 rounded pb-filter-box">
                                    <div class="col-md-3 mb-2">
                                        <label class="small font-weight-bold mb-1"><i class="fas fa-tasks mr-1"></i> Status Keputusan Bank:</label>
                                        <select id="filter_status" class="form-control form-control-sm select2-filter">
                                            <option value="aktif" selected>Aktif (Proses &amp; Diterima)</option>
                                            <option value="proses">Sedang Proses Bank</option>
                                            <option value="diterima">Diterima Bank (Siap SP3K)</option>
                                            <option value="ditolak">Ditolak Bank (Ke Proses Admin)</option>
                                            <option value="semua">Semua Riwayat (Termasuk SP3K)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="small font-weight-bold mb-1"><i class="fas fa-city mr-1"></i> Filter Proyek:</label>
                                        <select id="filter_lokasi" class="form-control form-control-sm select2-filter">
                                            <option value="">-- Semua Proyek --</option>
                                            @foreach ($lokasiList as $lok)
                                                <option value="{{ $lok->id }}">{{ $lok->nama_kavling }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-2">
                                        <label class="small font-weight-bold mb-1"><i class="fas fa-user-tie mr-1"></i> Filter Marketing:</label>
                                        <select id="filter_marketing" class="form-control form-control-sm select2-filter">
                                            <option value="">-- Semua Marketing --</option>
                                            @foreach ($marketingList as $mkt)
                                                <option value="{{ $mkt->id }}">{{ $mkt->nama_marketing }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2">
                                        <label class="small font-weight-bold mb-1"><i class="fas fa-university mr-1"></i> Filter Bank:</label>
                                        <select id="filter_bank" class="form-control form-control-sm select2-filter">
                                            <option value="">-- Semua Bank --</option>
                                            @foreach ($bankKPRList as $bank)
                                                <option value="{{ $bank->id }}">{{ $bank->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 mb-2 d-flex align-items-end">
                                        <button type="button" id="btn-reset-filter" class="btn btn-sm btn-secondary btn-block">
                                            <i class="fas fa-undo mr-1"></i> Reset Filter
                                        </button>
                                    </div>
                                </div>
                                <table class="table table-bordered small w-100 table-striped data-table">
                                    <thead>
                                        <tr>
                                            <th width="5%" class="text-center">No</th>
                                            <th>Tanggal</th>
                                            <th>Nama Nasabah</th>
                                            <th>Marketing</th>
                                            <th>Perumahan</th>
                                            <th>Bank KPR</th>
                                            <th class="text-center">Status Keputusan</th>
                                            <th>Catatan / Alasan</th>
                                            <th class="text-center" width="16%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>

    <!-- Modal -->
    <div class="modal fade" id="modalForm" tabindex="-1" role="dialog" data-focus="false" aria-labelledby="modalFormLabel"
        aria-hidden="true" data-backdrop="static" data-keyboard="false" data-modal-type="">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-indigo">
                    <h5 class="modal-title text-white font-weight-bold" id="modalFormLabel">Form Proses Bank</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formData">
                    @csrf
                    <input type="hidden" id="primary_id" name="primary_id">
                    <div class="modal-body">

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Hari</label>
                            <div class="col-sm-4">
                                <input type="text" name="hari_wawancara" id="hari_wawancara" class="form-control"
                                    readonly value="{{ $hari }}">
                            </div>
                            <label class="col-sm-2 col-form-label">Tanggal</label>
                            <div class="col-sm-4">
                                <input type="date" name="tgl_wawancara" id="tgl_wawancara" class="form-control"
                                    value="{{ now()->toDateString() }}">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Customer</label>
                            <div class="col-sm-8">
                                <select name="id_customer" id="id_customer" class="form-control select-customer">
                                    <option value=""></option>
                                    @foreach ($customerList as $m)
                                        @php
                                            $lastTolak = $m->wawancara->first();
                                            $suffix = $lastTolak ? ' — [Pindahan: Ditolak ' . ($lastTolak->bankKPR->nama ?? 'Bank') . ']' : '';
                                        @endphp
                                        <option value="{{ $m->id }}">{{ $m->nama_lengkap }} ({{ $m->kode_customer }}){{ $suffix }}</option>
                                    @endforeach
                                </select>
                                <div id="rejectionHistoryAlert" class="alert alert-warning mt-2 mb-0 d-none" style="font-size: 0.85rem;"></div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">NIK</label>
                            <div class="col-sm-8">
                                <input type="text" name="nik" id="nik" class="form-control" disabled>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Alamat KTP</label>
                            <div class="col-sm-8">
                                <textarea id="alamat_ktp" name="alamat_ktp" class="form-control" disabled rows="3"></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Lokasi Rumah</label>
                            <div class="col-sm-4">
                                <input type="text" name="lokasi_rumah" id="lokasi_rumah" class="form-control" disabled>
                            </div>
                            <label class="col-sm-2 col-form-label">Tipe Bangunan</label>
                            <div class="col-sm-4">
                                <input type="text" name="tipe_bangunan" id="tipe_bangunan" class="form-control" disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Luas Tanah</label>
                            <div class="col-sm-4">
                                <input type="text" name="luas_tanah" id="luas_tanah" class="form-control" disabled>
                            </div>
                            <label class="col-sm-2 col-form-label">Luas Bangunan</label>
                            <div class="col-sm-4">
                                <input type="text" name="luas_bangunan" id="luas_bangunan" class="form-control"
                                    disabled>
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Marketing</label>
                            <div class="col-sm-8">
                                <input type="text" id="nama_marketing" name="nama_marketing" class="form-control"
                                    disabled>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Bank</label>
                            <div class="col-sm-8">
                                <select name="id_bank_kpr" id="id_bank_kpr" class="form-control select-bank-kpr">
                                    <option value=""></option>
                                    @foreach ($bankKPRList as $m)
                                        <option value="{{ $m->id }}">{{ $m->nama }}</option>
                                    @endforeach
                                </select>
                                <div id="sameBankWarning" class="text-danger small mt-1 d-none">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Nasabah ini sebelumnya pernah ditolak di Bank yang sama. Pertimbangkan memilih Bank lain.
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Catatan Wawancara</label>
                            <div class="col-sm-8">
                                <textarea id="catatan_wawancara" name="catatan_wawancara" class="form-control summernote"></textarea>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary " id="submitBtn">
                            <span class="spinner-border spinner-border-sm me-2 d-none" role="status"
                                aria-hidden="true"></span>
                            <span class="button-text">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Keputusan Bank (Diterima / Ditolak) --}}
    <div class="modal fade" id="modalKeputusanBank" tabindex="-1" role="dialog" aria-labelledby="modalKeputusanLabel"
        aria-hidden="true" data-backdrop="static" data-keyboard="false">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title font-weight-bold" id="modalKeputusanLabel">
                        <i class="fas fa-clipboard-check mr-2"></i>Keputusan Hasil Proses Bank
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formKeputusanBank">
                    @csrf
                    <input type="hidden" id="keputusan_wawancara_id">
                    <div class="modal-body">
                        <div class="pb-customer-banner mb-3 p-3 rounded">
                            <div class="row align-items-center">
                                <div class="col-md-7">
                                    <div class="small text-muted">Nasabah &amp; Unit</div>
                                    <div class="font-weight-bold text-md" id="kp_customer_nama">-</div>
                                    <div class="small text-muted" id="kp_customer_kavling">-</div>
                                </div>
                                <div class="col-md-5 text-md-right mt-2 mt-md-0">
                                    <div class="small text-muted">Bank Tujuan</div>
                                    <span class="badge badge-primary px-2 py-1" style="font-size: 0.88rem;" id="kp_bank_nama">-</span>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold mb-2">Pilih Keputusan Bank <span class="text-danger">*</span></label>
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <label class="pb-decision-card pb-dec-diterima mb-0 w-100" for="kp_diterima">
                                        <input type="radio" name="keputusan" id="kp_diterima" value="diterima" class="d-none">
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="fas fa-check-circle text-success fa-lg mr-2"></i>
                                            <span class="font-weight-bold">Diterima Bank</span>
                                        </div>
                                        <small class="text-muted d-block">Pengajuan disetujui &amp; siap lanjut input SP3K.</small>
                                    </label>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="pb-decision-card pb-dec-ditolak mb-0 w-100" for="kp_ditolak">
                                        <input type="radio" name="keputusan" id="kp_ditolak" value="ditolak" class="d-none">
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="fas fa-times-circle text-danger fa-lg mr-2"></i>
                                            <span class="font-weight-bold">Ditolak / Gagal Bank</span>
                                        </div>
                                        <small class="text-muted d-block">Otomatis kembali ke Proses Admin untuk pindah Bank lain.</small>
                                    </label>
                                </div>
                                <div class="col-md-4 mb-2">
                                    <label class="pb-decision-card pb-dec-proses mb-0 w-100" for="kp_proses">
                                        <input type="radio" name="keputusan" id="kp_proses" value="proses" class="d-none">
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="fas fa-clock text-info fa-lg mr-2"></i>
                                            <span class="font-weight-bold">Sedang Proses</span>
                                        </div>
                                        <small class="text-muted d-block">Menunggu hasil wawancara / analisa Bank.</small>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label font-weight-bold">Tanggal Keputusan <span class="text-danger">*</span></label>
                            <div class="col-sm-5">
                                <input type="date" name="tgl_keputusan" id="kp_tgl_keputusan" class="form-control" value="{{ now()->toDateString() }}">
                            </div>
                        </div>

                        <div id="kp_rejection_presets" class="mb-2 d-none">
                            <label class="small font-weight-bold text-muted mb-1">Alasan Cepat Penolakan:</label>
                            <div class="d-flex flex-wrap" style="gap: 6px;">
                                <button type="button" class="btn btn-outline-danger btn-xs preset-reason-btn">SLIK / BI Checking Bermasalah</button>
                                <button type="button" class="btn btn-outline-danger btn-xs preset-reason-btn">Kapasitas Angsuran / RPC Tidak Cukup</button>
                                <button type="button" class="btn btn-outline-danger btn-xs preset-reason-btn">Pekerjaan / Masa Kerja Tidak Memenuhi Syarat</button>
                                <button type="button" class="btn btn-outline-danger btn-xs preset-reason-btn">Dokumen / Berkas Kurang Lengkap</button>
                                <button type="button" class="btn btn-outline-danger btn-xs preset-reason-btn">Nilai Apraisal / Agunan Tidak Sesuai</button>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold" id="kp_alasan_label">Catatan Keputusan</label>
                            <textarea name="alasan_keputusan" id="kp_alasan_keputusan" class="form-control" rows="3"
                                placeholder="Tulis keterangan hasil wawancara, atau alasan penolakan dari pihak Bank..."></textarea>
                        </div>

                        <div class="alert alert-success py-2 px-3 d-none" id="kp_lanjut_sp3k_box">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="lanjutSp3kSetelahSimpan" checked>
                                <label class="custom-control-label font-weight-bold" for="lanjutSp3kSetelahSimpan">
                                    Langsung buka Form Input SP3K setelah menyimpan status Diterima Bank
                                </label>
                            </div>
                        </div>

                        <div class="alert alert-danger py-2 px-3 d-none mb-0" id="kp_return_admin_notice" style="font-size: 0.85rem;">
                            <i class="fas fa-info-circle mr-1"></i>
                            Jika disimpan sebagai <strong>Ditolak Bank</strong>, status nasabah akan otomatis kembali ke menu <strong>Proses Admin</strong> agar Admin dapat memindahkan berkas ke Bank KPR lain. Riwayat penolakan Bank ini tetap tercatat.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary" id="btnSimpanKeputusan">
                            <span class="spinner-border spinner-border-sm mr-1 d-none" role="status" aria-hidden="true"></span>
                            <span class="button-text"><i class="fas fa-save mr-1"></i>Simpan Keputusan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Riwayat Pengajuan Bank --}}
    <div class="modal fade" id="modalRiwayatBank" tabindex="-1" role="dialog" aria-labelledby="modalRiwayatLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title font-weight-bold" id="modalRiwayatLabel">
                        <i class="fas fa-history mr-2"></i>Riwayat Pengajuan &amp; Keputusan Bank
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="riwayatBankBody">
                    <div class="text-center py-4 text-muted">
                        <span class="spinner-border spinner-border-sm mr-2"></span>Memuat riwayat...
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalAcc" tabindex="-1" role="dialog" data-focus="false"
        aria-labelledby="modalAccLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false"
        data-modal-type="">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-indigo">
                    <h5 class="modal-title text-white font-weight-bold" id="modalAccLabel">Form SP3K</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="formAcc" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="id_wawancara" name="id_wawancara">
                    <div class="modal-body">

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Customer</label>
                            <div class="col-sm-10">
                                <select name="id_customer_acc" id="id_customer_acc" class="form-control select-customer"
                                    disabled>
                                    <option value=""></option>
                                    @foreach ($customerList as $m)
                                        <option value="{{ $m->id }}">{{ $m->nama_lengkap }}
                                            ({{ $m->kode_customer }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Acc Plafon</label>
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Rp.</span>
                                    </div>
                                    <input type="text" name="acc_plafon" id="acc_plafon"
                                        class="form-control format-number">
                                </div>
                            </div>
                            <label class="col-sm-2 col-form-label">Tenor</label>
                            <div class="col-sm-4">
                                <div class="input-group">
                                    <input type="text" name="tenor" id="tenor"
                                        class="form-control format-number">
                                    <div class="input-group-append">
                                        <span class="input-group-text">Tahun</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Lampiran</label>
                            <div class="col-sm-8">
                                <div id="dropzoneLampiran" class="dropzone-wrapper">
                                    <input type="file" name="lampiran" id="lampiran" accept=".jpg, .jpeg, .png, .pdf" hidden>
                                    <div id="previewLampiran" class="dropzone-content">
                                        <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                        <p class="text-muted font-weight-bold mb-1">Upload Lampiran</p>
                                        <p class="text-muted small mb-0">Klik atau seret file ke sini</p>
                                    </div>
                                </div>
                                <div class="dropzone-error" id="dropzoneError-lampiran"></div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Tanggal SP3K</label>
                            <div class="col-sm-4">
                                <input type="date" name="tgl_terbit_sp3k" id="tgl_terbit_sp3k" class="form-control"
                                    value="{{ now()->toDateString() }}">
                            </div>
                            <label class="col-sm-2 col-form-label">No. SP3K</label>
                            <div class="col-sm-4">
                                <input type="text" name="no_sp3k" id="no_sp3k" class="form-control">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Bank</label>
                            <div class="col-sm-4">
                                <select name="id_bank_kpr_acc" id="id_bank_kpr_acc" class="form-control select-bank-kpr"
                                    disabled>
                                    <option value=""></option>
                                    @foreach ($bankKPRList as $m)
                                        <option value="{{ $m->id }}">{{ $m->nama }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <label class="col-sm-2 col-form-label">Notaris</label>
                            <div class="col-sm-4">
                                <select name="id_notaris" id="id_notaris" class="form-control select-notaris">
                                    <option value=""></option>
                                    @foreach ($notarisList as $m)
                                        <option value="{{ $m->id }}">{{ $m->nama_notaris }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <label class="col-sm-2 col-form-label">Catatan ACC</label>
                            <div class="col-sm-10">
                                <textarea id="catatan_wawancara" name="catatan_wawancara" class="form-control summernote"></textarea>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary " id="accBtn">
                            <span class="spinner-border spinner-border-sm me-2 d-none" role="status"
                                aria-hidden="true"></span>
                            <span class="button-text">Simpan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('css')
    <style>
        .dropzone-wrapper {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            background-color: #f8f9fa;
            cursor: pointer;
            transition: all 0.3s ease;
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .dropzone-wrapper:hover,
        .dropzone-wrapper.dragover {
            border-color: #6610f2;
            background-color: #f3f0ff;
        }
        .dropzone-content {
            text-align: center;
            pointer-events: none;
        }
        .dropzone-content img {
            max-width: 100%;
            max-height: 200px;
            object-fit: contain;
        }
        .dropzone-wrapper.is-invalid,
        .dropzone-wrapper.is-invalid:hover {
            border-color: #dc3545;
            background-color: #fff5f5;
        }
        .dropzone-error .invalid-feedback {
            display: block;
        }

        /* KPI Summary Cards */
        .pb-kpi-card {
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: 10px;
            padding: 12px 14px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }
        .pb-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
        .pb-kpi-card.active {
            border-color: #4f46e5;
            box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.18);
        }
        .pb-kpi-label {
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #64748b;
        }
        .pb-kpi-value {
            font-size: 1.55rem;
            font-weight: 800;
            line-height: 1.2;
            margin: 2px 0;
            color: #0f172a;
        }
        .pb-kpi-sub {
            font-size: 0.74rem;
            color: #64748b;
        }
        .pb-kpi-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }
        .bg-primary-soft { background: rgba(79, 70, 229, 0.12); }
        .bg-info-soft { background: rgba(2, 132, 199, 0.12); }
        .bg-success-soft { background: rgba(5, 150, 105, 0.12); }
        .bg-danger-soft { background: rgba(220, 38, 38, 0.12); }

        .pb-filter-box {
            background: rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.06);
        }
        .pb-customer-banner {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        /* Decision Radio Cards */
        .pb-decision-card {
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #ffffff;
            height: 100%;
        }
        .pb-decision-card:hover {
            border-color: #cbd5e1;
        }
        .pb-decision-card.selected.pb-dec-diterima {
            border-color: #059669;
            background: rgba(5, 150, 105, 0.07);
        }
        .pb-decision-card.selected.pb-dec-ditolak {
            border-color: #dc2626;
            background: rgba(220, 38, 38, 0.07);
        }
        .pb-decision-card.selected.pb-dec-proses {
            border-color: #0284c7;
            background: rgba(2, 132, 199, 0.07);
        }

        /* Riwayat Bank Timeline */
        .pb-timeline {
            position: relative;
            padding-left: 24px;
            margin-top: 8px;
        }
        .pb-timeline::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 4px;
            bottom: 4px;
            width: 2px;
            background: #cbd5e1;
        }
        .pb-timeline-item {
            position: relative;
            margin-bottom: 14px;
            padding: 12px 14px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
        }
        .pb-timeline-dot {
            position: absolute;
            left: -21px;
            top: 16px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid #ffffff;
            box-shadow: 0 0 0 2px #cbd5e1;
        }

        /* Dark mode support */
        body.dark-mode .pb-kpi-card,
        body.dark-mode .pb-decision-card,
        body.dark-mode .pb-timeline-item {
            background: #2b3035;
            border-color: rgba(255, 255, 255, 0.12);
        }
        body.dark-mode .pb-kpi-card.active {
            border-color: #818cf8;
            box-shadow: 0 0 0 2px rgba(129, 140, 248, 0.25);
        }
        body.dark-mode .pb-kpi-value {
            color: #f8fafc;
        }
        body.dark-mode .pb-kpi-label,
        body.dark-mode .pb-kpi-sub {
            color: #94a3b8;
        }
        body.dark-mode .pb-filter-box,
        body.dark-mode .pb-customer-banner {
            background: rgba(255, 255, 255, 0.04);
            border-color: rgba(255, 255, 255, 0.1);
        }
    </style>
@endpush
@push('scripts')
    <script>
        var currentCustomerRejectBankIds = [];
        var preselectCustomerId = @json($preselectCustomerId ?? null);

        function ensureCustomerOption(selector, id, label) {
            if (!id) return;
            var $sel = $(selector);
            if ($sel.find('option[value="' + id + '"]').length === 0) {
                var opt = new Option(label || ('Customer #' + id), id, true, true);
                $(opt).attr('data-temp-option', '1');
                $sel.append(opt);
            }
            $sel.val(id).trigger('change');
        }

        function syncBankRejectionWarning() {
            var selectedBank = String($('#id_bank_kpr').val() || '');
            if (selectedBank && currentCustomerRejectBankIds.map(String).includes(selectedBank)) {
                $('#sameBankWarning').removeClass('d-none');
            } else {
                $('#sameBankWarning').addClass('d-none');
            }
        }

        $(document).ready(function() {
            $('.select-customer').select2({
                theme: "bootstrap4",
                placeholder: "Pilih Customer",
            });
            $('.select-bank-kpr').select2({
                theme: "bootstrap4",
                placeholder: "Pilih Bank KPR",
            });
            $('.select-notaris').select2({
                theme: "bootstrap4",
                placeholder: "Pilih Notaris",
            });

            $('.summernote').summernote({
                height: 180,
                placeholder: 'Tulis catatan di sini...',
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['codeview']]
                ]
            });

            if (preselectCustomerId) {
                setTimeout(function() {
                    if ($('#id_customer').find('option[value="' + preselectCustomerId + '"]').length > 0) {
                        $('#modalFormLabel').text('Ajukan Proses Bank');
                        $('#id_customer').prop('disabled', false).val(preselectCustomerId).trigger('change');
                        $('#modalForm').modal('show');
                    }
                }, 250);
            }
        });

        $(document).on('change', '#tgl_wawancara', function() {
            var val = $(this).val();
            if (!val) return;
            var days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            var d = new Date(val + 'T00:00:00');
            if (!isNaN(d.getTime())) {
                $('#hari_wawancara').val(days[d.getDay()]);
            }
        });

        $(document).on('change', '#id_bank_kpr', function() {
            syncBankRejectionWarning();
        });

        $(document).on('change', '#id_customer', function() {
            let id = $(this).val();
            currentCustomerRejectBankIds = [];
            $('#rejectionHistoryAlert').addClass('d-none').html('');
            $('#sameBankWarning').addClass('d-none');

            if (!id) {
                $('#nik, #alamat_ktp, #lokasi_rumah, #tipe_bangunan, #luas_tanah, #luas_bangunan, #nama_marketing')
                    .val('');
                return;
            }

            const detailCustomerUrl = "{{ route('proses-bank.detail-customer', ':id') }}";
            let url = detailCustomerUrl.replace(':id', id);

            $.get(url, function(res) {
                $('#nik').val(res.nik);
                $('#alamat_ktp').val(res.alamat_ktp);
                $('#lokasi_rumah').val(res.lokasi_rumah);
                $('#tipe_bangunan').val(res.tipe_bangunan);
                $('#luas_tanah').val(res.luas_tanah);
                $('#luas_bangunan').val(res.luas_bangunan);
                $('#nama_marketing').val(res.nama_marketing);

                if (res.rejection_history && res.rejection_history.length > 0) {
                    currentCustomerRejectBankIds = res.rejection_history.map(function(item) {
                        return item.id_bank_kpr;
                    });
                    let listHtml = res.rejection_history.map(function(item) {
                        return '<li><strong>' + $('<div>').text(item.bank_nama).html() + '</strong> (' +
                            $('<div>').text(item.tgl_keputusan !== '-' ? item.tgl_keputusan : item.tgl_wawancara).html() +
                            ') — ' + $('<div>').text(item.alasan || '-').html() + '</li>';
                    }).join('');
                    $('#rejectionHistoryAlert').html(
                        '<strong><i class="fas fa-exclamation-circle mr-1"></i>Riwayat Penolakan Bank Sebelumnya:</strong>' +
                        '<ul class="mb-0 pl-3 mt-1">' + listHtml + '</ul>'
                    ).removeClass('d-none');
                    syncBankRejectionWarning();
                }
            });
        });

        $(function() {
            $('.select2-filter').select2({
                theme: "bootstrap4",
                width: '100%',
            });

            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ordering: false,
                responsive: true,
                ajax: {
                    url: "{{ route('proses-bank.index') }}",
                    data: function(d) {
                        d.status_keputusan = $('#filter_status').val();
                        d.id_lokasi = $('#filter_lokasi').val();
                        d.id_marketing = $('#filter_marketing').val();
                        d.id_bank_kpr = $('#filter_bank').val();
                    },
                    dataSrc: function(json) {
                        if (json.stats) {
                            $('#stat-aktif').text(json.stats.aktif ?? 0);
                            $('#stat-proses').text(json.stats.proses ?? 0);
                            $('#stat-diterima').text(json.stats.diterima ?? 0);
                            $('#stat-ditolak').text(json.stats.ditolak ?? 0);
                        }
                        return json.data;
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    },
                    {
                        data: 'tgl_wawancara',
                        name: 'tgl_wawancara',
                        searchable: true
                    },
                    {
                        data: 'id_customer',
                        name: 'customer.nama_lengkap',
                        searchable: true
                    },
                    {
                        data: 'marketing',
                        name: 'customer.marketing.nama_marketing',
                        searchable: true
                    },
                    {
                        data: 'lokasi_rumah',
                        name: 'customer.lokasi.nama_kavling',
                        searchable: true
                    },
                    {
                        data: 'id_bank_kpr',
                        name: 'bankKPR.nama',
                        searchable: true
                    },
                    {
                        data: 'status_progres',
                        name: 'status_progres',
                        searchable: false,
                        className: 'text-center'
                    },
                    {
                        data: 'catatan_wawancara',
                        name: 'catatan_wawancara',
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        className: 'text-center'
                    }
                ],
                columnDefs: [{
                    targets: 0,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                }]
            });

            function updateExportLink() {
                var url = "{{ route('export.transaksi.wawancara') }}";
                var params = [];
                var stt = $('#filter_status').val();
                var lok = $('#filter_lokasi').val();
                var mkt = $('#filter_marketing').val();
                var bnk = $('#filter_bank').val();
                if (stt) params.push('status_keputusan=' + encodeURIComponent(stt));
                if (lok) params.push('id_lokasi=' + encodeURIComponent(lok));
                if (mkt) params.push('id_marketing=' + encodeURIComponent(mkt));
                if (bnk) params.push('id_bank_kpr=' + encodeURIComponent(bnk));
                if (params.length > 0) {
                    url += '?' + params.join('&');
                }
                $('#btn-export-excel').attr('href', url);
            }

            function syncKpiActiveState() {
                var val = $('#filter_status').val();
                $('.pb-kpi-card').removeClass('active');
                $('.pb-kpi-card[data-status="' + val + '"]').addClass('active');
            }

            $('.pb-kpi-card').on('click', function() {
                var st = $(this).data('status');
                $('#filter_status').val(st).trigger('change');
            });

            $('#filter_status, #filter_lokasi, #filter_marketing, #filter_bank').on('change', function() {
                syncKpiActiveState();
                table.ajax.reload();
                updateExportLink();
            });

            $('#btn-reset-filter').on('click', function() {
                $('#filter_status').val('aktif').trigger('change.select2');
                $('#filter_lokasi').val('').trigger('change.select2');
                $('#filter_marketing').val('').trigger('change.select2');
                $('#filter_bank').val('').trigger('change.select2');
                syncKpiActiveState();
                table.ajax.reload();
                updateExportLink();
            });

            updateExportLink();
        });

        // Klik tombol Edit Proses Bank
        $(document).on('click', '.edit-button', function() {
            var url = $(this).data('url');

            $.get(url, function(response) {
                if (response.status === 'success') {
                    var d = response.data;
                    $('#modalFormLabel').text('Edit Proses Bank');
                    $('#primary_id').val(d.id);
                    $('#tgl_wawancara').val(d.tgl_wawancara);
                    $('#hari_wawancara').val(d.hari_wawancara);
                    ensureCustomerOption('#id_customer', d.id_customer, d.customer_nama + (d.customer_kode ? ' (' + d.customer_kode + ')' : ''));
                    $('#id_customer').prop('disabled', true);
                    $('#id_bank_kpr').val(d.id_bank_kpr).trigger('change');
                    $('#catatan_wawancara').summernote('code', d.catatan_wawancara || '');

                    $('#modalForm').modal('show');
                }
            });
        });

        // Klik tombol Pindah Bank dari baris yang Ditolak
        $(document).on('click', '.reapply-button', function() {
            var custId = $(this).data('customer-id');
            var custNama = $(this).data('customer-nama');
            var custKode = $(this).data('customer-kode');

            $('#modalFormLabel').text('Ajukan Ulang ke Bank Lain');
            $('#primary_id').val('');
            ensureCustomerOption('#id_customer', custId, custNama + (custKode ? ' (' + custKode + ')' : ''));
            $('#id_customer').prop('disabled', false);
            $('#id_bank_kpr').val('').trigger('change');
            $('#catatan_wawancara').summernote('code', '');

            $('#modalForm').modal('show');
        });

        // Klik tombol Lanjut SP3K / SP3K
        $(document).on('click', '.acc-bank-button', function() {
            var url = $(this).data('url');

            $.get(url, function(response) {
                if (response.status === 'success') {
                    var d = response.data;
                    $('#id_wawancara').val(d.id);
                    ensureCustomerOption('#id_customer_acc', d.id_customer, d.customer_nama + (d.customer_kode ? ' (' + d.customer_kode + ')' : ''));
                    $('#id_bank_kpr_acc').val(d.id_bank_kpr).trigger('change');

                    $('#modalAcc').modal('show');
                }
            });
        });

        // Helper tampilan UI pilihan Keputusan Bank
        function refreshDecisionCardUI(val) {
            $('.pb-decision-card').removeClass('selected');
            $('input[name="keputusan"][value="' + val + '"]').prop('checked', true)
                .closest('.pb-decision-card').addClass('selected');

            if (val === 'ditolak') {
                $('#kp_rejection_presets, #kp_return_admin_notice').removeClass('d-none');
                $('#kp_lanjut_sp3k_box').addClass('d-none');
                $('#kp_alasan_label').html('Alasan Penolakan Bank <span class="text-danger">*</span>');
                $('#btnSimpanKeputusan').removeClass('btn-primary btn-success').addClass('btn-danger')
                    .find('.button-text').html('<i class="fas fa-undo mr-1"></i>Tolak &amp; Kembalikan ke Proses Admin');
            } else if (val === 'diterima') {
                $('#kp_rejection_presets, #kp_return_admin_notice').addClass('d-none');
                $('#kp_lanjut_sp3k_box').removeClass('d-none');
                $('#kp_alasan_label').text('Catatan Persetujuan Bank (Opsional)');
                $('#btnSimpanKeputusan').removeClass('btn-primary btn-danger').addClass('btn-success')
                    .find('.button-text').html('<i class="fas fa-check-circle mr-1"></i>Simpan Diterima Bank');
            } else {
                $('#kp_rejection_presets, #kp_return_admin_notice, #kp_lanjut_sp3k_box').addClass('d-none');
                $('#kp_alasan_label').text('Catatan Keputusan');
                $('#btnSimpanKeputusan').removeClass('btn-danger btn-success').addClass('btn-primary')
                    .find('.button-text').html('<i class="fas fa-save mr-1"></i>Simpan Keputusan');
            }
        }

        $(document).on('change', 'input[name="keputusan"]', function() {
            refreshDecisionCardUI($(this).val());
        });

        $(document).on('click', '.preset-reason-btn', function() {
            var reason = $(this).text().trim();
            var $ta = $('#kp_alasan_keputusan');
            var cur = $ta.val().trim();
            if (!cur) {
                $ta.val(reason);
            } else if (!cur.includes(reason)) {
                $ta.val(cur + '; ' + reason);
            }
            $ta.focus();
        });

        // Klik tombol Keputusan Bank pada baris tabel
        $(document).on('click', '.keputusan-button', function() {
            var url = $(this).data('url');

            $.get(url, function(response) {
                if (response.status === 'success') {
                    var d = response.data;
                    $('#keputusan_wawancara_id').val(d.id);
                    $('#kp_customer_nama').text(d.customer_nama + (d.customer_kode ? ' (' + d.customer_kode + ')' : ''));
                    $('#kp_customer_kavling').text(d.customer_kavling || '-');
                    $('#kp_bank_nama').text(d.bank_nama || '-');
                    $('#kp_tgl_keputusan').val(d.tgl_keputusan || '{{ now()->toDateString() }}');
                    $('#kp_alasan_keputusan').val(d.alasan_keputusan || '');
                    $('#lanjutSp3kSetelahSimpan').prop('checked', true);

                    var defaultKeputusan = (parseInt(d.status) === 4) ? 'diterima' : 'diterima';
                    if (parseInt(d.status) === 4) defaultKeputusan = 'diterima';
                    else if (parseInt(d.status) === 3) defaultKeputusan = 'ditolak';
                    refreshDecisionCardUI(defaultKeputusan);

                    $('#modalKeputusanBank').modal('show');
                }
            });
        });

        // Submit Form Keputusan Bank
        $('#formKeputusanBank').on('submit', function(e) {
            e.preventDefault();
            var id = $('#keputusan_wawancara_id').val();
            var keputusan = $('input[name="keputusan"]:checked').val();
            var openSp3kAfter = (keputusan === 'diterima' && $('#lanjutSp3kSetelahSimpan').is(':checked'));

            var $btn = $('#btnSimpanKeputusan');
            $btn.prop('disabled', true).find('.spinner-border').removeClass('d-none');

            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();

            $.ajax({
                url: "{{ route('proses-bank.keputusan', ':id') }}".replace(':id', id),
                method: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    $btn.prop('disabled', false).find('.spinner-border').addClass('d-none');
                    $('#modalKeputusanBank').modal('hide');
                    audio.play();
                    toastr.success(res.message || 'Keputusan Bank berhasil disimpan.', 'BERHASIL', {
                        progressBar: true,
                        timeOut: 4000,
                        positionClass: 'toast-bottom-right'
                    });
                    $('.data-table').DataTable().ajax.reload(null, false);

                    if (openSp3kAfter) {
                        var editUrl = "{{ route('proses-bank.edit', ':id') }}".replace(':id', id);
                        setTimeout(function() {
                            $.get(editUrl, function(editRes) {
                                if (editRes.status === 'success') {
                                    var d = editRes.data;
                                    $('#id_wawancara').val(d.id);
                                    ensureCustomerOption('#id_customer_acc', d.id_customer, d.customer_nama + (d.customer_kode ? ' (' + d.customer_kode + ')' : ''));
                                    $('#id_bank_kpr_acc').val(d.id_bank_kpr).trigger('change');
                                    $('#modalAcc').modal('show');
                                }
                            });
                        }, 300);
                    }
                },
                error: function(xhr) {
                    $btn.prop('disabled', false).find('.spinner-border').addClass('d-none');
                    audio.play();
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        $.each(xhr.responseJSON.errors, function(key, val) {
                            var input = $('#kp_' + key);
                            input.addClass('is-invalid');
                            input.parent().append('<span class="invalid-feedback d-block"><strong>' + val[0] + '</strong></span>');
                        });
                        toastr.error('Periksa kembali isian keputusan Bank.', 'GAGAL!');
                    } else {
                        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan keputusan Bank.';
                        toastr.error(msg, 'GAGAL!');
                    }
                }
            });
        });

        // Klik tombol Riwayat Bank
        $(document).on('click', '.history-button', function() {
            var url = $(this).data('url');
            $('#riwayatBankBody').html('<div class="text-center py-4 text-muted"><span class="spinner-border spinner-border-sm mr-2"></span>Memuat riwayat pengajuan Bank...</div>');
            $('#modalRiwayatBank').modal('show');

            $.get(url, function(res) {
                if (res.status !== 'success') return;
                var c = res.customer;
                var html = '<div class="pb-customer-banner p-3 rounded mb-3">' +
                    '<div class="d-flex justify-content-between align-items-center flex-wrap">' +
                    '<div><div class="font-weight-bold text-md">' + $('<div>').text(c.nama).html() + ' <small class="text-muted">(' + $('<div>').text(c.kode).html() + ')</small></div>' +
                    '<div class="small text-muted">' + $('<div>').text(c.proyek + ' — Blok ' + c.kavling).html() + '</div></div>' +
                    '<span class="badge badge-info mt-1 mt-md-0">Progres Saat Ini: ' + $('<div>').text(c.progres).html() + '</span>' +
                    '</div></div>';

                if (!res.riwayat || res.riwayat.length === 0) {
                    html += '<p class="text-center text-muted my-3">Belum ada riwayat pengajuan Bank.</p>';
                } else {
                    html += '<div class="pb-timeline">';
                    res.riwayat.forEach(function(item, idx) {
                        var alasanHtml = item.alasan_keputusan
                            ? '<div class="mt-2 p-2 rounded small ' + (item.status_code === 3 ? 'bg-danger-soft text-danger' : 'bg-success-soft text-success') + '">' +
                              '<strong>' + (item.status_code === 3 ? 'Alasan Penolakan:' : 'Catatan Keputusan:') + '</strong> ' +
                              $('<div>').text(item.alasan_keputusan).html() + '</div>'
                            : '';
                        var sp3kHtml = item.no_sp3k
                            ? '<div class="small text-primary mt-1"><i class="fas fa-file-contract mr-1"></i>No. SP3K: <strong>' + $('<div>').text(item.no_sp3k).html() + '</strong></div>'
                            : '';
                        var noteHtml = item.catatan
                            ? '<div class="small text-muted mt-1"><i class="fas fa-sticky-note mr-1"></i>' + $('<div>').text(item.catatan).html() + '</div>'
                            : '';
                        var tglKep = item.tgl_keputusan ? ' &bull; Keputusan: ' + $('<div>').text(item.tgl_keputusan).html() : '';
                        var pic = item.diproses_oleh ? ' &bull; Oleh: ' + $('<div>').text(item.diproses_oleh).html() : '';

                        html += '<div class="pb-timeline-item">' +
                            '<span class="pb-timeline-dot" style="background:' + item.status_bg + ';"></span>' +
                            '<div class="d-flex justify-content-between align-items-start flex-wrap">' +
                            '<div><strong><i class="fas fa-university mr-1"></i>' + $('<div>').text(item.bank).html() + '</strong> ' +
                            (idx === 0 ? '<span class="badge badge-light border ml-1">Terbaru</span>' : '') + '</div>' +
                            '<span class="badge" style="background:' + item.status_bg + '; color:#fff;"><i class="' + item.status_icon + ' mr-1"></i>' + $('<div>').text(item.status_label).html() + '</span>' +
                            '</div>' +
                            '<div class="small text-muted mt-1">Tgl Masuk Bank: ' + $('<div>').text(item.tgl_wawancara).html() + tglKep + pic + '</div>' +
                            sp3kHtml + noteHtml + alasanHtml +
                            '</div>';
                    });
                    html += '</div>';
                }

                $('#riwayatBankBody').html(html);
            }).fail(function() {
                $('#riwayatBankBody').html('<div class="alert alert-danger mb-0">Gagal memuat riwayat Bank.</div>');
            });
        });

        $('#modalForm').on('hidden.bs.modal', function() {
            $('#formData')[0].reset();
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();

            $('#modalFormLabel').text('Form Proses Bank');
            $('#primary_id').val('');
            $('#id_customer option[data-temp-option="1"]').remove();
            $('#id_customer').val('').trigger('change').prop('disabled', false);
            $('#id_bank_kpr').val('').trigger('change');
            $('#catatan_wawancara').summernote('reset');
            $('#rejectionHistoryAlert').addClass('d-none').html('');
            $('#sameBankWarning').addClass('d-none');
            currentCustomerRejectBankIds = [];

            let submitBtn = $('#submitBtn');
            let spinner = submitBtn.find('.spinner-border');
            let btnText = submitBtn.find('.button-text');

            spinner.addClass('d-none');
            btnText.text('Simpan');
            submitBtn.prop('disabled', false);
        });

        function resetDropzoneAcc() {
            $('#previewLampiran').html(`
                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                <p class="text-muted font-weight-bold mb-1">Upload Lampiran</p>
                <p class="text-muted small mb-0">Klik atau seret file ke sini</p>
            `);
        }

        function renderPreviewWithRemoveBtnAcc(html) {
            $('#previewLampiran').html(`
                ${html}
                <button type="button" class="btn btn-sm btn-danger btn-remove-lampiran"
                    style="position: absolute; top: 8px; right: 8px; border-radius: 50%; width: 28px; height: 28px; padding: 0; line-height: 1; z-index: 10; pointer-events: auto;">
                    <i class="fas fa-times"></i>
                </button>
            `);
        }

        $(document).on('click', '.btn-remove-lampiran', function(e) {
            e.stopPropagation();
            $('#lampiran').val('');
            resetDropzoneAcc();
        });

        $('#lampiran').on('change', function() {
            const file = this.files[0];
            const previewDiv = $('#previewLampiran');

            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    renderPreviewWithRemoveBtnAcc(`<img src="${e.target.result}" alt="Preview">`);
                };
                reader.readAsDataURL(file);
            } else if (file) {
                renderPreviewWithRemoveBtnAcc(`
                    <div class="text-muted">
                        <i class="fas fa-file fa-3x mb-2"></i>
                        <p class="font-weight-bold mb-0">${file.name}</p>
                    </div>
                `);
            } else {
                resetDropzoneAcc();
            }
        });

        const dropzoneAccEl = document.getElementById('dropzoneLampiran');
        const fileInputAcc = document.getElementById('lampiran');

        if (dropzoneAccEl) {
            dropzoneAccEl.addEventListener('click', function() {
                fileInputAcc.click();
            });

            dropzoneAccEl.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.classList.add('dragover');
            });

            dropzoneAccEl.addEventListener('dragleave', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
            });

            dropzoneAccEl.addEventListener('drop', function(e) {
                e.preventDefault();
                this.classList.remove('dragover');
                const files = e.dataTransfer.files;
                if (files.length) {
                    fileInputAcc.files = files;
                    $(fileInputAcc).trigger('change');
                }
            });
        }

        $('#modalAcc').on('hidden.bs.modal', function() {
            $('#formAcc')[0].reset();
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();
            $('.dropzone-error').html('');

            $('#id_wawancara').val('');
            $('#catatan_acc').summernote('reset');

            let submitBtn = $('#accBtn');
            let spinner = submitBtn.find('.spinner-border');
            let btnText = submitBtn.find('.button-text');

            spinner.addClass('d-none');
            btnText.text('Simpan');
            submitBtn.prop('disabled', false);

            resetDropzoneAcc();
        });

        $('#formData').on('submit', function(e) {
            e.preventDefault();

            let submitBtn = $('#submitBtn');
            let spinner = submitBtn.find('.spinner-border');
            let btnText = submitBtn.find('.button-text');

            spinner.removeClass('d-none');
            btnText.text('Menyimpan...');
            submitBtn.prop('disabled', true);

            let id = $('#primary_id').val();
            let submittedCustomerId = $('#id_customer').val();
            let url = id ? '{{ route('proses-bank.update', ['wawancara' => ':id']) }}'.replace(':id', id) :
                '{{ route('proses-bank.store') }}';
            let method = id ? 'PUT' : 'POST';

            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();

            let formData = new FormData(this);
            formData.append('_method', method);

            $.ajax({
                url: url,
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    if (!id && submittedCustomerId) {
                        $('#id_customer option[value="' + submittedCustomerId + '"]').remove();
                    }
                    $('#modalForm').modal('hide');
                    audio.play();
                    let msg = id ? "Proses Bank berhasil diupdate!" : "Proses Bank berhasil ditambahkan!";
                    toastr.success(msg, "BERHASIL", {
                        progressBar: true,
                        timeOut: 3500,
                        positionClass: "toast-bottom-right",
                    });
                    $('.data-table').DataTable().ajax.reload(null, false);
                },
                error: function(xhr) {
                    audio.play();
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        toastr.error("Ada inputan yang salah!", "GAGAL!", {
                            progressBar: true,
                            timeOut: 3500,
                            positionClass: "toast-bottom-right",
                        });

                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, val) {
                            let input = $('#' + key);
                            input.addClass('is-invalid');
                            input.parent().find('.invalid-feedback').remove();
                            input.parent().append(
                                '<span class="invalid-feedback" role="alert"><strong>' +
                                val[0] + '</strong></span>'
                            );
                        });
                    } else {
                        let msg = (xhr.responseJSON && (xhr.responseJSON.message || xhr.responseJSON.error))
                            ? (xhr.responseJSON.message || xhr.responseJSON.error)
                            : 'Terjadi kesalahan saat menyimpan data.';
                        toastr.error(msg, "GAGAL!", {
                            progressBar: true,
                            timeOut: 4000,
                            positionClass: "toast-bottom-right",
                        });
                    }

                    spinner.addClass('d-none');
                    btnText.text('Simpan');
                    submitBtn.prop('disabled', false);
                }
            });
        });

        $('#formAcc').on('submit', function(e) {
            e.preventDefault();

            let submitBtn = $('#accBtn');
            let spinner = submitBtn.find('.spinner-border');
            let btnText = submitBtn.find('.button-text');

            spinner.removeClass('d-none');
            btnText.text('Menyimpan...');
            submitBtn.prop('disabled', true);

            let id = $('#id_wawancara').val();
            let url = '{{ route('proses-bank.sp3k', ['id_wawancara' => ':id']) }}'.replace(':id', id);
            let method = 'POST';

            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();

            let formData = new FormData(this);
            formData.append('_method', method);

            $.ajax({
                url: url,
                method: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    $('#modalAcc').modal('hide');
                    audio.play();
                    let msg = "SP3K Berhasil disimpan!";
                    toastr.success(msg, "BERHASIL", {
                        progressBar: true,
                        timeOut: 3500,
                        positionClass: "toast-bottom-right",
                    });
                    $('.data-table').DataTable().ajax.reload(null, false);
                },
                error: function(xhr) {
                    audio.play();
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        toastr.error("Ada inputan yang salah!", "GAGAL!", {
                            progressBar: true,
                            timeOut: 3500,
                            positionClass: "toast-bottom-right",
                        });

                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, val) {
                            let input = $('#' + key);
                            if (input.is('[type="file"]') && input.parent().hasClass('dropzone-wrapper')) {
                                input.parent().addClass('is-invalid');
                                $('#dropzoneError-' + key).html(
                                    '<span class="invalid-feedback" role="alert"><strong>' +
                                    val[0] + '</strong></span>'
                                );
                            } else {
                                input.addClass('is-invalid');
                                input.parent().find('.invalid-feedback').remove();
                                input.parent().append(
                                    '<span class="invalid-feedback" role="alert"><strong>' +
                                    val[0] + '</strong></span>'
                                );
                            }
                        });
                    } else {
                        let msg = (xhr.responseJSON && xhr.responseJSON.message)
                            ? xhr.responseJSON.message
                            : 'Terjadi kesalahan saat menyimpan data SP3K.';
                        toastr.error(msg, "GAGAL!", {
                            progressBar: true,
                            timeOut: 4000,
                            positionClass: "toast-bottom-right",
                        });
                    }

                    spinner.addClass('d-none');
                    btnText.text('Simpan');
                    submitBtn.prop('disabled', false);
                }
            });
        });

        $(document).on('click', '.delete-button', function(e) {
            e.preventDefault();

            const form = $(this).closest('form');

            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: 'Data ini akan dihapus secara permanen!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: '<span class="swal-btn-text">Ya, Hapus</span>',
                cancelButtonText: 'Batal',
                showLoaderOnConfirm: false,
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn btn-danger mx-2',
                    cancelButton: 'btn btn-secondary'
                },
                preConfirm: () => {
                    return new Promise((resolve) => {
                        const confirmBtn = Swal.getConfirmButton();
                        const btnText = confirmBtn.querySelector('.swal-btn-text');

                        btnText.innerHTML =
                            `<span class="spinner-border spinner-border-sm mx-2" role="status" aria-hidden="true"></span> Menghapus...`;
                        confirmBtn.disabled = true;

                        $.ajax({
                            url: form.attr('action'),
                            method: 'POST',
                            data: form.serialize(),
                            success: function() {
                                audio.play();
                                toastr.success("Data telah dihapus!", "BERHASIL", {
                                    progressBar: true,
                                    timeOut: 3500,
                                    positionClass: "toast-bottom-right"
                                });

                                $('.data-table').DataTable().ajax.reload(null,
                                    false);
                                Swal.close();
                            },
                            error: function() {
                                audio.play();
                                toastr.error("Gagal menghapus data.", "GAGAL!", {
                                    progressBar: true,
                                    timeOut: 3500,
                                    positionClass: "toast-bottom-right"
                                });

                                btnText.innerHTML = `Ya, Hapus`;
                                confirmBtn.disabled = false;
                            }
                        });
                    });
                }
            });
        });
    </script>
@endpush
