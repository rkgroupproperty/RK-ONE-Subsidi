@extends('admin.layout_admin')
@section('content')
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid"></div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card shadow-sm" style="border-radius:14px;border:1px solid #e2e8f0">
              <div class="card-header bg-white p-3" style="border-bottom:1px solid #e2e8f0;border-radius:14px 14px 0 0">
                <div class="d-flex flex-wrap align-items-center justify-content-between" style="gap:12px">
                  <div>
                    <h3 class="font-weight-bold mb-1" style="font-size:18px;color:#0f172a">
                      <i class="fa-solid fa-receipt text-warning mr-2"></i>Data Booking Terverifikasi
                    </h3>
                    <div class="d-flex flex-wrap align-items-center" style="gap:8px">
                      <span class="badge badge-warning text-dark px-2 py-1" style="font-size:12px;border-radius:999px">
                        Periode: {{ $labelPeriode }}
                      </span>
                      <span class="badge badge-primary px-2 py-1" style="font-size:12px;border-radius:999px">
                        Total: {{ $totalCustomer }} Customer
                      </span>
                    </div>
                  </div>

                  @php
                    $exportParams = ['periode' => $periodeFilter];
                    if ($periodeFilter === 'pilih_bulan') {
                        $exportParams['bulan'] = $filterBulan;
                        $exportParams['tahun'] = $filterTahun;
                    } elseif ($periodeFilter === 'custom') {
                        $exportParams['start_date'] = $customStart;
                        $exportParams['end_date'] = $customEnd;
                    }
                  @endphp
                  <div class="d-flex flex-wrap align-items-center" style="gap:8px">
                    <a href="{{ route('beranda.export-booking-terverifikasi', array_merge($exportParams, ['format' => 'excel'])) }}" class="btn btn-sm btn-success font-weight-bold" style="border-radius:8px">
                      <i class="fa-solid fa-file-excel mr-1"></i> Download Excel
                    </a>
                    <a href="{{ route('beranda.export-booking-terverifikasi', array_merge($exportParams, ['format' => 'pdf'])) }}" class="btn btn-sm btn-danger font-weight-bold" style="border-radius:8px">
                      <i class="fa-solid fa-file-pdf mr-1"></i> Download PDF
                    </a>
                    <a href="{{ route('beranda.index', $exportParams) }}" class="btn btn-sm btn-secondary font-weight-bold" style="border-radius:8px">
                      <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Beranda
                    </a>
                  </div>
                </div>

                <!-- Filter Periode Cepat di Halaman Detail -->
                <div class="mt-3 pt-3 d-flex flex-wrap align-items-center" style="border-top:1px dashed #e2e8f0;gap:8px">
                  <span class="small font-weight-bold text-muted mr-1"><i class="fa-solid fa-filter mr-1"></i> Filter Bulan/Periode:</span>
                  <a href="{{ route('beranda.detail-booking-terverifikasi', ['periode' => 'bulan_ini']) }}" class="btn btn-xs {{ $periodeFilter === 'bulan_ini' ? 'btn-primary' : 'btn-outline-secondary' }}">Bulan Ini</a>
                  <a href="{{ route('beranda.detail-booking-terverifikasi', ['periode' => 'bulan_kemarin']) }}" class="btn btn-xs {{ $periodeFilter === 'bulan_kemarin' ? 'btn-primary' : 'btn-outline-secondary' }}">Bulan Kemarin</a>
                  <a href="{{ route('beranda.detail-booking-terverifikasi', ['periode' => 'semua']) }}" class="btn btn-xs {{ $periodeFilter === 'semua' ? 'btn-primary' : 'btn-outline-secondary' }}">Semua Waktu</a>

                  <form method="GET" action="{{ route('beranda.detail-booking-terverifikasi') }}" class="d-inline-flex align-items-center ml-md-2" style="gap:6px">
                    <input type="hidden" name="periode" value="pilih_bulan">
                    <select name="bulan" class="form-control form-control-sm" style="height:28px;font-size:12px">
                      @foreach ($availableMonths as $mNum => $mName)
                        <option value="{{ $mNum }}" {{ $filterBulan == $mNum ? 'selected' : '' }}>{{ $mName }}</option>
                      @endforeach
                    </select>
                    <select name="tahun" class="form-control form-control-sm" style="height:28px;font-size:12px">
                      @foreach ($availableYears as $yr)
                        <option value="{{ $yr }}" {{ $filterTahun == $yr ? 'selected' : '' }}>{{ $yr }}</option>
                      @endforeach
                    </select>
                    <button type="submit" class="btn btn-xs btn-dark font-weight-bold">Tampilkan</button>
                  </form>
                </div>
              </div>

              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered table-striped table-hover w-100 data-table">
                    <thead class="thead-light">
                      <tr>
                        <th width="4%">No</th>
                        <th>Tgl Booking / Verif</th>
                        <th>Nama Konsumen</th>
                        <th>Perumahan & Blok</th>
                        <th>Pembelian & Harga</th>
                        <th>Marketing & Sumber</th>
                        <th>Admin & Status</th>
                      </tr>
                    </thead>
                    <tbody></tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  @push('scripts')
  <script>
    $(document).ready(function() {
      $('.data-table').DataTable({
        processing: true,
        serverSide: false,
        ordering: false,
        responsive: true,
        pageLength: 25,
        ajax: {
          url: "{{ route('beranda.detail-booking-terverifikasi.data') }}",
          data: {
            periode: @json($periodeFilter),
            bulan: @json($filterBulan),
            tahun: @json($filterTahun),
            start_date: @json($customStart),
            end_date: @json($customEnd)
          }
        },
        columns: [
          { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center', orderable: false, searchable: false },
          { data: 'tgl_terima', name: 'tgl_terima' },
          { data: 'nama_lengkap', name: 'nama_lengkap' },
          { data: 'id_lokasi', name: 'id_lokasi' },
          { data: 'pembelian_harga', name: 'pembelian_harga' },
          { data: 'id_marketing', name: 'id_marketing' },
          { data: 'id_status_progres', name: 'id_status_progres' }
        ]
      });
    });
  </script>
  @endpush
@endsection
