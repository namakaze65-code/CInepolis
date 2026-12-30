@extends('layouts.admin')
@section('title', 'Data Laporan Penjualan')
@section('page_title', 'Data Laporan Penjualan Tiket Bioskop')
@section('breadcrumb')
  <li class="breadcrumb-item active">Data Laporan</li>
@endsection

@section('content')
<!-- Filter Laporan -->
<div class="card mb-4 no-print">
  <div class="card-header py-3 d-flex justify-content-between align-items-center">
    <h6 class="m-0 font-weight-bold text-primary"><i data-lucide="sliders-horizontal" class="mr-1"></i> Filter Periode &amp; Kategori Laporan</h6>
    <button type="button" onclick="window.print()" class="btn btn-sm btn-success"><i data-lucide="printer" class="mr-1"></i> Cetak Laporan (Print A4)</button>
  </div>
  <div class="card-body">
    <form method="GET" action="{{ route('laporan.index') }}">
      <div class="form-row align-items-end">
        <div class="form-group col-md-2">
          <label class="small font-weight-bold">Tanggal Mulai</label>
          <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="form-control form-control-sm">
        </div>
        <div class="form-group col-md-2">
          <label class="small font-weight-bold">Tanggal Selesai</label>
          <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" class="form-control form-control-sm">
        </div>
        <div class="form-group col-md-3">
          <label class="small font-weight-bold">Bioskop</label>
          <select name="id_bioskop" class="form-control form-control-sm">
            <option value="">-- Semua Bioskop --</option>
            @foreach($bioskops as $b)
              <option value="{{ $b->id_bioskop }}" @selected($idBioskop == $b->id_bioskop)>{{ $b->nama_bioskop }} ({{ $b->kota }})</option>
            @endforeach
          </select>
        </div>
        <div class="form-group col-md-2">
          <label class="small font-weight-bold">Jenis Booking</label>
          <select name="jenis_booking" class="form-control form-control-sm">
            <option value="">Semua (Reguler &amp; VIP)</option>
            <option value="Regular" @selected($jenisBooking === 'Regular')>Regular</option>
            <option value="Macro XE" @selected($jenisBooking === 'Macro XE')>Macro XE</option>
            <option value="VIP/Luxe" @selected($jenisBooking === 'VIP/Luxe')>VIP/Luxe</option>
          </select>
        </div>
        <div class="form-group col-md-2">
          <label class="small font-weight-bold">Status</label>
          <select name="status" class="form-control form-control-sm">
            <option value="Semua" @selected($status === 'Semua')>Semua Status</option>
            <option value="Lunas" @selected($status === 'Lunas')>Lunas</option>
            <option value="Pending" @selected($status === 'Pending')>Pending</option>
            <option value="Batal" @selected($status === 'Batal')>Batal</option>
          </select>
        </div>
        <div class="form-group col-md-1">
          <button type="submit" class="btn btn-sm btn-primary btn-block"><i data-lucide="search"></i></button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- Header Print -->
<div class="d-none d-print-block text-center mb-4">
  <h4 class="font-weight-bold mb-1">LAPORAN PENJUALAN TIKET CINÉPOLIS INDONESIA (REGULER &amp; VIP)</h4>
  <p class="mb-0">Periode: {{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d M Y') }} | Status: {{ $status ?: 'Semua' }}</p>
  <hr>
</div>

<!-- Summary Cards -->
<div class="row mb-3">
  <div class="col-xl-3 col-md-6 mb-3">
    <div class="card h-100">
      <div class="card-body">
        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Transaksi</div>
        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $rekap['total_transaksi'] }} Transaksi</div>
        <small class="text-muted">Reguler: {{ $rekap['total_reguler'] }} | VIP: {{ $rekap['total_vip'] }}</small>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6 mb-3">
    <div class="card h-100">
      <div class="card-body">
        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Tiket Terjual</div>
        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $rekap['total_tiket'] }} Kursi</div>
        <small class="text-muted">F&amp;B: Rp {{ number_format($rekap['total_fnb'], 0, ',', '.') }}</small>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6 mb-3">
    <div class="card h-100">
      <div class="card-body">
        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Diskon Promo</div>
        <div class="h5 mb-0 font-weight-bold text-danger">Rp {{ number_format($rekap['total_diskon'], 0, ',', '.') }}</div>
        <small class="text-muted">Subtotal: Rp {{ number_format($rekap['total_subtotal'], 0, ',', '.') }}</small>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6 mb-3">
    <div class="card h-100">
      <div class="card-body">
        <div class="text-xs font-weight-bold text-uppercase mb-1">Total Pendapatan Bersih</div>
        <div class="h5 mb-0 font-weight-bold text-success">Rp {{ number_format($rekap['total_pendapatan'], 0, ',', '.') }}</div>
        <small class="text-muted">Setelah potongan promo</small>
      </div>
    </div>
  </div>
</div>

<!-- Tabel Rekap Laporan -->
<div class="card mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Rincian Laporan Penjualan ({{ \Carbon\Carbon::parse($tanggalMulai)->format('d M Y') }} – {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d M Y') }})</h6>
  </div>
  <div class="table-responsive p-3">
    <table class="table table-bordered table-hover table-sm">
      <thead class="thead-light">
        <tr>
          <th>No</th>
          <th>Tanggal</th>
          <th>Kode</th>
          <th>Pelanggan</th>
          <th>Bioskop &amp; Studio</th>
          <th>Film</th>
          <th>Kursi</th>
          <th>Jenis</th>
          <th>Metode</th>
          <th>Diskon</th>
          <th>Total Bayar</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse($transaksis as $idx => $t)
          @php $first = $t->detailTikets->first(); @endphp
          <tr>
            <td>{{ $idx + 1 }}</td>
            <td>{{ $t->tanggal_transaksi->format('d/m/Y H:i') }}</td>
            <td>{{ $t->kode_transaksi }}</td>
            <td>{{ $t->nama_pelanggan }}</td>
            <td>
              @if($first)
                {{ $first->jadwal->studio->bioskop->nama_bioskop }} — <strong>{{ $first->jadwal->studio->nama_studio }}</strong>
              @else - @endif
            </td>
            <td>{{ $first?->jadwal?->film?->judul_film ?? '-' }}</td>
            <td>{{ $t->detailTikets->map(fn($d) => $d->kursi->nomor_kursi)->implode(', ') }} ({{ $t->detailTikets->count() }})</td>
            <td><span class="badge {{ $t->jenis_booking === 'VIP/Luxe' ? 'badge-warning' : 'badge-info' }}">{{ $t->jenis_booking }}</span></td>
            <td>{{ $t->pembayaran?->metode?->nama_metode ?? '-' }}</td>
            <td>{{ $t->persen_diskon }}% (Rp {{ number_format($t->nominal_diskon, 0, ',', '.') }})</td>
            <td class="text-right font-weight-bold">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</td>
            <td>{{ $t->status }}</td>
          </tr>
        @empty
          <tr><td colspan="12" class="text-center text-muted py-4">Tidak ada data transaksi pada periode ini.</td></tr>
        @endforelse
      </tbody>
      @if($transaksis->isNotEmpty())
        <tfoot class="thead-light font-weight-bold">
          <tr>
            <td colspan="9" class="text-right">GRAND TOTAL</td>
            <td>Rp {{ number_format($rekap['total_diskon'], 0, ',', '.') }}</td>
            <td class="text-right text-success">Rp {{ number_format($rekap['total_pendapatan'], 0, ',', '.') }}</td>
            <td>{{ $rekap['total_tiket'] }} Tiket</td>
          </tr>
        </tfoot>
      @endif
    </table>
  </div>
</div>
@endsection