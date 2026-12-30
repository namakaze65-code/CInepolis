@extends('layouts.admin')
@section('title', 'Struk Tiket ' . $transaksi->kode_transaksi)
@section('page_title', 'Struk & Tiket Bioskop Cinépolis')
@section('breadcrumb')
  <li class="breadcrumb-item"><a href="{{ route('transaksi.index') }}">Data Transaksi</a></li>
  <li class="breadcrumb-item active">{{ $transaksi->kode_transaksi }}</li>
@endsection

@section('content')
@php
  $first = $transaksi->detailTikets->first();
  $kursiList = $transaksi->detailTikets->map(fn($d) => $d->kursi->nomor_kursi)->implode(', ');
  $isVip = $transaksi->jenis_booking === 'VIP/Luxe';
@endphp
<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="mb-3 d-flex flex-wrap justify-content-between no-print" style="gap:8px;">
      <div>
        <a href="{{ route('transaksi.reguler') }}" class="btn btn-sm btn-outline-primary mr-1"><i data-lucide="plus"></i> Transaksi Baru</a>
        <a href="{{ route('transaksi.index') }}" class="btn btn-sm btn-outline-secondary"><i data-lucide="arrow-left"></i> Daftar Transaksi</a>
      </div>
      <button onclick="window.print()" class="btn btn-sm btn-primary"><i data-lucide="printer" class="mr-1"></i> Cetak Tiket / Struk</button>
    </div>

    <div class="card shadow-sm">
      <div class="card-header py-3 d-flex justify-content-between align-items-center {{ $isVip ? 'bg-warning text-dark' : 'bg-primary text-white' }}">
        <div>
          <h5 class="m-0 font-weight-bold">
            @if($isVip)
              <i data-lucide="award" class="mr-1"></i> CIN&Eacute;POLIS VIP/LUXE TICKET
            @else
              <i data-lucide="ticket" class="mr-1"></i> CIN&Eacute;POLIS {{ strtoupper($transaksi->jenis_booking) }} TICKET
            @endif
          </h5>
          <small>Kode Booking: <strong>{{ $transaksi->kode_transaksi }}</strong></small>
        </div>
        <span class="badge badge-light px-3 py-2 text-uppercase">{{ $transaksi->status }}</span>
      </div>

      <div class="card-body">
        <div class="row align-items-center mb-3">
          @if($first)
            <div class="col-md-8 d-flex align-items-center">
              @if($first->jadwal->film->posterSrc())
                <img src="{{ $first->jadwal->film->posterSrc() }}" alt="{{ $first->jadwal->film->judul_film }}" class="rounded shadow-sm mr-3" style="width:76px;height:110px;object-fit:cover;">
              @endif
              <div>
                <p class="mb-1 text-muted small">FILM &amp; LOKASI STUDIO</p>
                <h4 class="font-weight-bold text-gray-900 mb-1">{{ $first->jadwal->film->judul_film }}</h4>
                <p class="small text-muted mb-1">{{ $first->jadwal->film->genre->nama_genre }} &bull; {{ $first->jadwal->film->durasi }} Menit &bull; Rating {{ $first->jadwal->film->rating_usia }}</p>
                <p class="font-weight-bold text-primary mb-0">{{ $first->jadwal->studio->bioskop->nama_bioskop }} &mdash; {{ $first->jadwal->studio->nama_studio }} ({{ $first->jadwal->studio->jenis_studio }})</p>
              </div>
            </div>
          @endif
          <div class="col-md-4 text-center mt-3 mt-md-0">
            <div id="strukQr" class="d-inline-block p-2 bg-white border rounded"></div>
            <div class="small font-weight-bold mt-1">{{ $transaksi->kode_transaksi }}</div>
            <div class="text-muted" style="font-size:10px;">Tunjukkan di pintu masuk studio</div>
          </div>
        </div>

        @if($first)
          <hr>
          <div class="row text-center mb-3">
            <div class="col-4 border-right">
              <small class="text-muted d-block">TANGGAL TAYANG</small>
              <strong>{{ $first->jadwal->tanggal->format('d M Y') }}</strong>
            </div>
            <div class="col-4 border-right">
              <small class="text-muted d-block">JAM TAYANG</small>
              <strong>{{ substr($first->jadwal->jam_tayang, 0, 5) }} WIB</strong>
            </div>
            <div class="col-4">
              <small class="text-muted d-block">NOMOR KURSI ({{ $transaksi->detailTikets->count() }})</small>
              <strong class="text-primary" style="font-size:16px;">{{ $kursiList }}</strong>
            </div>
          </div>
        @endif

        @if($isVip)
          <div class="alert alert-warning small">
            <strong><i data-lucide="award" class="mr-1"></i> Layanan VIP/Luxe ({{ $transaksi->tipe_vip ?? 'Per Kursi VIP/Luxe' }}):</strong>
            {{ $transaksi->layanan_vip ?: 'Akses Studio VIP/Luxe Recliner' }}
          </div>
        @endif

        @if($transaksi->detailFnbs->isNotEmpty())
          <div class="alert alert-info small">
            <strong><i data-lucide="cup-soda" class="mr-1"></i> Voucher F&amp;B / Concession (Tukar di Konter Snack):</strong>
            <ul class="mb-0 mt-1 pl-3">
              @foreach($transaksi->detailFnbs as $df)
                <li><strong>{{ $df->fnb->nama_item }}</strong> x{{ $df->qty }} &mdash; Rp {{ number_format($df->subtotal, 0, ',', '.') }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <table class="table table-sm table-bordered mt-3 mb-0">
          <tr>
            <th width="40%">Nama Pelanggan</th>
            <td>{{ $transaksi->nama_pelanggan }} {{ $transaksi->no_hp_pelanggan ? '(' . $transaksi->no_hp_pelanggan . ')' : '' }}</td>
          </tr>
          <tr>
            <th>Kasir / Waktu Transaksi</th>
            <td>{{ $transaksi->user->nama }} &bull; {{ $transaksi->tanggal_transaksi->format('d M Y H:i') }}</td>
          </tr>
          <tr>
            <th>Metode Pembayaran</th>
            <td>{{ $transaksi->pembayaran?->metode?->nama_metode ?? '-' }} &bull; Ref: <code>{{ $transaksi->pembayaran?->referensi_bayar ?? '-' }}</code></td>
          </tr>
          <tr>
            <th>Subtotal Tiket ({{ $transaksi->detailTikets->count() }} Kursi)</th>
            <td>Rp {{ number_format($transaksi->subtotal_tiket, 0, ',', '.') }}</td>
          </tr>
          @if($transaksi->subtotal_fnb > 0)
            <tr>
              <th>Subtotal F&amp;B / Concession</th>
              <td>Rp {{ number_format($transaksi->subtotal_fnb, 0, ',', '.') }}</td>
            </tr>
          @endif
          <tr>
            <th>Promo / Diskon</th>
            <td>
              @if($transaksi->persen_diskon > 0)
                {{ $transaksi->promo?->kode_promo }} ({{ $transaksi->persen_diskon }}%) &mdash; <span class="text-danger">- Rp {{ number_format($transaksi->nominal_diskon, 0, ',', '.') }}</span>
              @else
                0% (Tanpa promo)
              @endif
            </td>
          </tr>
          <tr class="table-active">
            <th>TOTAL BAYAR</th>
            <th class="h5 text-success mb-0">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</th>
          </tr>
          @if($transaksi->uang_bayar > 0)
            <tr>
              <th>Uang Diterima / Kembalian</th>
              <td>Rp {{ number_format($transaksi->uang_bayar, 0, ',', '.') }} &nbsp;|&nbsp; Kembalian: <strong>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</strong></td>
            </tr>
          @endif
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('ruangadmin/vendor/qrcode/qrcode.min.js') }}"></script>
<script>
  if (typeof QRCode !== 'undefined') {
    new QRCode(document.getElementById('strukQr'), {
      text: @json($transaksi->kode_transaksi . '|' . $kursiList),
      width: 96,
      height: 96,
      colorDark: '#0A1A4A',
      colorLight: '#ffffff'
    });
  }
</script>
@endpush