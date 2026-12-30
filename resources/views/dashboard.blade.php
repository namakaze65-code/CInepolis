@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('breadcrumb')
  <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@push('styles')
<style>
  .kpi-card {
    border: 1px solid #E5EAF3;
    border-radius: 14px;
    background: #FFFFFF;
    transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
  }
  .kpi-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(10, 26, 74, 0.09) !important;
    border-color: #D0DAEC;
  }
  .kpi-card .card-body {
    padding: 1.2rem 1.25rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 14px;
  }
  .kpi-label {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: #64748B;
    margin-bottom: 6px;
  }
  .kpi-value {
    font-size: 1.42rem;
    font-weight: 800;
    letter-spacing: -0.025em;
    color: #0F172A;
    line-height: 1.15;
    font-variant-numeric: tabular-nums;
  }
  .kpi-icon-box {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease;
  }
  .kpi-card:hover .kpi-icon-box {
    transform: scale(1.07) rotate(-2deg);
  }
  .kpi-icon-navy {
    background: linear-gradient(145deg, #EEF2FF 0%, #E0E7FF 100%);
    border: 1px solid rgba(18, 43, 112, 0.12);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.85), 0 4px 10px rgba(18, 43, 112, 0.08);
    color: #122B70;
  }
  .kpi-icon-emerald {
    background: linear-gradient(145deg, #ECFDF5 0%, #D1FAE5 100%);
    border: 1px solid rgba(5, 150, 105, 0.14);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.85), 0 4px 10px rgba(5, 150, 105, 0.08);
    color: #059669;
  }
  .kpi-icon-sapphire {
    background: linear-gradient(145deg, #EFF6FF 0%, #DBEAFE 100%);
    border: 1px solid rgba(29, 78, 216, 0.14);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.85), 0 4px 10px rgba(29, 78, 216, 0.08);
    color: #1D4ED8;
  }
  .kpi-icon-gold {
    background: linear-gradient(145deg, #FFFBEB 0%, #FEF3C7 100%);
    border: 1px solid rgba(217, 119, 6, 0.22);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.9), 0 4px 10px rgba(217, 119, 6, 0.10);
    color: #B45309;
  }
  .kpi-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.76rem;
    color: #64748B;
    padding-top: 10px;
    border-top: 1px dashed #EDF1F7;
  }
  .kpi-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 2px 8px;
    border-radius: 999px;
    font-size: 0.71rem;
    font-weight: 700;
    line-height: 1.4;
  }
  .kpi-pill-emerald { background: #ECFDF5; color: #047857; }
  .kpi-pill-gold { background: #FEF3C7; color: #92400E; }
  .kpi-pill-blue { background: #EFF6FF; color: #1E40AF; }
  .kpi-dot {
    width: 6px; height: 6px; border-radius: 999px; display: inline-block; background: currentColor;
  }
  .kpi-link {
    font-weight: 700;
    color: #B45309 !important;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    transition: gap 0.2s ease, color 0.2s ease;
  }
  .kpi-link:hover { color: #92400E !important; gap: 7px; text-decoration: none; }
</style>
@endpush

@section('content')
<div class="row mb-2">
  <!-- KPI 1: Pendapatan Lunas -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card kpi-card h-100">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="pr-2">
            <div class="kpi-label">Pendapatan Lunas</div>
            <div class="kpi-value">Rp {{ number_format($pendapatanLunas, 0, ',', '.') }}</div>
          </div>
          <div class="kpi-icon-box kpi-icon-navy" aria-hidden="true">
            <!-- Bespoke Duotone Revenue / Wallet Stack -->
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
              <rect x="2.5" y="6.5" width="19" height="13" rx="3.5" fill="currentColor" fill-opacity="0.16"/>
              <path d="M5.5 4.5H16.5C17.88 4.5 19 5.62 19 7V7.5H5.5C4.12 7.5 3 8.62 3 10V7C3 5.62 4.12 4.5 5.5 4.5Z" fill="currentColor" fill-opacity="0.45"/>
              <rect x="2.5" y="7" width="19" height="12.5" rx="3.2" stroke="currentColor" stroke-width="1.7"/>
              <path d="M15.5 11.25H21.5V15.25H15.5C14.4 15.25 13.5 14.35 13.5 13.25C13.5 12.15 14.4 11.25 15.5 11.25Z" fill="#F5B700" stroke="currentColor" stroke-width="1.5"/>
              <circle cx="15.8" cy="13.25" r="1" fill="currentColor"/>
            </svg>
          </div>
        </div>
        <div class="kpi-meta">
          <span class="kpi-pill kpi-pill-emerald"><span class="kpi-dot"></span>Terkonfirmasi</span>
          <span>Reguler &amp; VIP</span>
        </div>
      </div>
    </div>
  </div>

  <!-- KPI 2: Tiket Terjual -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card kpi-card h-100">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="pr-2">
            <div class="kpi-label">Tiket Terjual</div>
            <div class="kpi-value">{{ $tiketTerjual }} <span style="font-size:0.95rem;font-weight:600;color:#64748B;">Kursi</span></div>
          </div>
          <div class="kpi-icon-box kpi-icon-emerald" aria-hidden="true">
            <!-- Bespoke Duotone Perforated Cinema Ticket -->
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
              <path d="M3 8.5C3 7.12 4.12 6 5.5 6H18.5C19.88 6 21 7.12 21 8.5V10.1C19.95 10.32 19.15 11.24 19.15 12.35C19.15 13.46 19.95 14.38 21 14.6V15.5C21 16.88 19.88 18 18.5 18H5.5C4.12 18 3 16.88 3 15.5V14.6C4.05 14.38 4.85 13.46 4.85 12.35C4.85 11.24 4.05 10.32 3 10.1V8.5Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
              <path d="M14.5 6.5V17.5" stroke="currentColor" stroke-width="1.5" stroke-dasharray="2.2 2.2" stroke-linecap="round"/>
              <path d="M9.2 9.4L9.82 10.66L11.2 10.86L10.2 11.83L10.44 13.2L9.2 12.55L7.96 13.2L8.2 11.83L7.2 10.86L8.58 10.66L9.2 9.4Z" fill="currentColor"/>
            </svg>
          </div>
        </div>
        <div class="kpi-meta">
          <span class="kpi-pill kpi-pill-gold">{{ $transaksiVip }} VIP/Luxe</span>
          <span>Booking aktif</span>
        </div>
      </div>
    </div>
  </div>

  <!-- KPI 3: Bioskop & Studio -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card kpi-card h-100">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="pr-2">
            <div class="kpi-label">Bioskop &amp; Studio</div>
            <div class="kpi-value">{{ $totalBioskop }} <span style="font-size:0.9rem;font-weight:600;color:#64748B;">Cabang</span> &middot; {{ $totalStudio }} <span style="font-size:0.9rem;font-weight:600;color:#64748B;">Studio</span></div>
          </div>
          <div class="kpi-icon-box kpi-icon-sapphire" aria-hidden="true">
            <!-- Bespoke Duotone Cinema Auditorium & Screen -->
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
              <path d="M3.5 6.5C7.5 4.9 16.5 4.9 20.5 6.5V12.5C16.5 11.1 7.5 11.1 3.5 12.5V6.5Z" fill="currentColor" fill-opacity="0.18" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
              <path d="M10.5 7.4L14 9.2L10.5 11V7.4Z" fill="currentColor"/>
              <rect x="4.5" y="15" width="4" height="3.8" rx="1.2" fill="currentColor" fill-opacity="0.85"/>
              <rect x="10" y="14.6" width="4" height="4.2" rx="1.2" fill="currentColor"/>
              <rect x="15.5" y="15" width="4" height="3.8" rx="1.2" fill="currentColor" fill-opacity="0.85"/>
            </svg>
          </div>
        </div>
        <div class="kpi-meta">
          <span class="kpi-pill kpi-pill-blue">{{ $totalFilm }} Film</span>
          <span>{{ $totalJadwal }} Jadwal tayang</span>
        </div>
      </div>
    </div>
  </div>

  <!-- KPI 4: Pending Transaksi -->
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card kpi-card h-100">
      <div class="card-body">
        <div class="d-flex align-items-start justify-content-between">
          <div class="pr-2">
            <div class="kpi-label">Transaksi Pending</div>
            <div class="kpi-value">{{ $transaksiPending }} <span style="font-size:0.95rem;font-weight:600;color:#64748B;">Antrean</span></div>
          </div>
          <div class="kpi-icon-box kpi-icon-gold" aria-hidden="true">
            <!-- Bespoke Duotone Queue / Pending Receipt -->
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none">
              <path d="M5 4.5C5 3.67 5.67 3 6.5 3H15.5C16.33 3 17 3.67 17 4.5V19.5L14.8 18L12.6 19.5L11 18.2L9.4 19.5L7.2 18L5 19.5V4.5Z" fill="currentColor" fill-opacity="0.16" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
              <path d="M8.5 7.5H13.5M8.5 11H11.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
              <circle cx="17" cy="15.5" r="4.2" fill="#FFFBEB" stroke="currentColor" stroke-width="1.6"/>
              <path d="M17 13.6V15.6L18.3 16.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
        </div>
        <div class="kpi-meta">
          <a href="{{ route('transaksi.index', ['status' => 'Pending']) }}" class="kpi-link">
            <span>Lihat antrean bayar</span>
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3.5 8H12.5M9 4.5L12.5 8L9 11.5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Area Chart (7 Hari Terakhir) -->
  <div class="col-xl-8 col-lg-7">
    <div class="card mb-4">
      <div class="card-header py-3 d-flex flex-wrap flex-row align-items-center justify-content-between" style="gap:8px;">
        <h6 class="m-0 font-weight-bold text-primary">Grafik Pendapatan Tiket (7 Hari Terakhir)</h6>
        <div class="d-flex align-items-center" style="gap:8px;">
          <a href="{{ route('transaksi.reguler') }}" class="btn btn-sm btn-primary d-inline-flex align-items-center" style="gap:6px;">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M8 3.2V12.8M3.2 8H12.8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            Booking Reguler
          </a>
          <a href="{{ route('transaksi.vip') }}" class="btn btn-sm btn-warning d-inline-flex align-items-center" style="gap:6px;">
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M2.2 11.8L3.4 5.2L6.2 7.6L8 4.2L9.8 7.6L12.6 5.2L13.8 11.8H2.2Z" fill="currentColor"/></svg>
            Booking VIP
          </a>
        </div>
      </div>
      <div class="card-body">
        <div class="chart-area">
          <canvas id="cinemaAreaChart"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Okupansi Studio -->
  <div class="col-xl-4 col-lg-5">
    <div class="card mb-4">
      <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Okupansi Jadwal &amp; Studio</h6>
      </div>
      <div class="card-body">
        @forelse($topJadwals as $j)
          @php
            $kap = max(1, (int) $j->studio->kapasitas);
            $pct = min(100, (int) round(($j->terisi_count / $kap) * 100));
            $barColor = $j->studio->jenis_studio === 'VIP/Luxe' ? 'bg-warning' : 'bg-primary';
          @endphp
          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-baseline small mb-1" style="gap:8px;">
              <span class="text-gray-700 text-truncate" title="{{ $j->film->judul_film }} — {{ $j->studio->nama_studio }} ({{ $j->studio->bioskop->kota }})">
                {{ $j->film->judul_film }} &mdash; <strong>{{ $j->studio->nama_studio }}</strong> <span class="text-muted">({{ $j->studio->bioskop->kota }})</span>
              </span>
              <span class="font-weight-bold text-gray-800 text-nowrap">{{ $j->terisi_count }}/{{ $kap }} Kursi</span>
            </div>
            <div class="progress" style="height: 10px; border-radius: 999px;">
              <div class="progress-bar {{ $barColor }}" role="progressbar" style="width: {{ max(4, $pct) }}%; border-radius: 999px;" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
          </div>
        @empty
          <p class="text-muted small mb-0">Belum ada jadwal tayang.</p>
        @endforelse
      </div>
      <div class="card-footer text-center">
        <a class="m-0 small text-primary card-link" href="{{ route('master.jadwal.index') }}">Kelola Jadwal <i class="fas fa-chevron-right"></i></a>
      </div>
    </div>
  </div>

  <!-- Tabel Transaksi Terbaru -->
  <div class="col-xl-12 col-lg-12 mb-4">
    <div class="card">
      <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Transaksi Tiket Terbaru</h6>
        <a class="m-0 float-right btn btn-danger btn-sm" href="{{ route('transaksi.index') }}">Lihat Semua <i class="fas fa-chevron-right"></i></a>
      </div>
      <div class="table-responsive">
        <table class="table align-items-center table-flush">
          <thead class="thead-light">
            <tr>
              <th>Kode</th>
              <th>Pelanggan</th>
              <th>Film &amp; Studio</th>
              <th>Jenis</th>
              <th>Total Bayar</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentTransaksis as $t)
              @php $firstDetail = $t->detailTikets->first(); @endphp
              <tr>
                <td><a href="{{ route('transaksi.struk', $t) }}">{{ $t->kode_transaksi }}</a></td>
                <td>{{ $t->nama_pelanggan }}</td>
                <td>
                  @if($firstDetail)
                    <strong>{{ $firstDetail->jadwal->film->judul_film }}</strong><br>
                    <small class="text-muted">{{ $firstDetail->jadwal->studio->bioskop->nama_bioskop }} — {{ $firstDetail->jadwal->studio->nama_studio }}</small>
                  @else
                    -
                  @endif
                </td>
                <td>
                  <span class="badge {{ $t->jenis_booking === 'VIP/Luxe' ? 'badge-warning' : 'badge-info' }}">{{ $t->jenis_booking }}</span>
                </td>
                <td>Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
                <td>
                  @if($t->status === 'Lunas')
                    <span class="badge badge-success">Lunas</span>
                  @elseif($t->status === 'Pending')
                    <span class="badge badge-warning">Pending</span>
                  @else
                    <span class="badge badge-danger">Batal</span>
                  @endif
                </td>
                <td><a href="{{ route('transaksi.struk', $t) }}" class="btn btn-sm btn-primary">Struk</a></td>
              </tr>
            @empty
              <tr><td colspan="7" class="text-center text-muted">Belum ada transaksi.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="card-footer"></div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('ruangadmin/vendor/chart.js/Chart.min.js') }}"></script>
<script>
  var ctx = document.getElementById("cinemaAreaChart");
  if (ctx) {
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: @json($chartLabels),
        datasets: [{
          label: "Pendapatan (Rp)",
          lineTension: 0.3,
          backgroundColor: "rgba(18, 43, 112, 0.14)",
          borderColor: "#122B70",
          pointRadius: 4,
          pointBackgroundColor: "#122B70",
          pointBorderColor: "#122B70",
          data: @json($chartData),
        }],
      },
      options: {
        maintainAspectRatio: false,
        legend: { display: false },
        scales: {
          xAxes: [{ gridLines: { display: false } }],
          yAxes: [{
            ticks: {
              beginAtZero: true,
              callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); }
            }
          }]
        }
      }
    });
  }
</script>
@endpush