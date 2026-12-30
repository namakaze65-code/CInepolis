@extends('layouts.admin')
@section('title', 'Daftar Transaksi')
@section('page_title', 'Daftar Transaksi Tiket & Pembayaran')
@section('breadcrumb')
  <li class="breadcrumb-item">Data Transaksi</li>
  <li class="breadcrumb-item active">Daftar Transaksi</li>
@endsection

@push('styles')
<style>
  .trx-code {
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 11.5px;
    font-weight: 700;
    color: #0A1A4A;
    background: #EEF2FF;
    border: 1px solid #DBEAFE;
    padding: 2px 6px;
    border-radius: 6px;
    display: inline-block;
    white-space: nowrap;
  }
  .trx-pill {
    display: inline-flex; align-items: center; gap: 5px; padding: 3px 9px;
    border-radius: 999px; font-size: 11.5px; font-weight: 700; white-space: nowrap;
  }
  .trx-pill-dot { width: 6px; height: 6px; border-radius: 999px; background: currentColor; }
  .trx-pill-lunas { background: #ECFDF5; color: #047857; }
  .trx-pill-pending { background: #FEF3C7; color: #92400E; }
  .trx-pill-batal { background: #FEE2E2; color: #B91C1C; }
  .trx-table th, .trx-table td { padding: 0.65rem 0.55rem !important; font-size: 0.84rem; }
</style>
@endpush

@section('content')
<div class="card mb-4">
  <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between" style="gap:10px;">
    <h6 class="m-0 font-weight-bold text-primary">Riwayat Transaksi (Reguler &amp; VIP)</h6>
    <div class="d-flex flex-wrap align-items-center" style="gap:8px;">
      <form method="GET" action="{{ route('transaksi.index') }}" class="d-flex flex-wrap align-items-center" style="gap:6px;">
        <select name="jenis" onchange="this.form.submit()" class="form-control form-control-sm" style="width:auto;">
          <option value="">Semua Kelas</option>
          <option value="Regular" @selected($jenis === 'Regular')>Regular</option>
          <option value="Macro XE" @selected($jenis === 'Macro XE')>Macro XE</option>
          <option value="VIP/Luxe" @selected($jenis === 'VIP/Luxe')>VIP/Luxe</option>
        </select>
        <select name="status" onchange="this.form.submit()" class="form-control form-control-sm" style="width:auto;">
          <option value="">Semua Status</option>
          <option value="Lunas" @selected($status === 'Lunas')>Lunas</option>
          <option value="Pending" @selected($status === 'Pending')>Pending</option>
          <option value="Batal" @selected($status === 'Batal')>Batal</option>
        </select>
      </form>
      <a href="{{ route('transaksi.reguler') }}" class="btn btn-sm btn-primary d-inline-flex align-items-center" style="gap:5px;">
        <svg width="13" height="13" viewBox="0 0 16 16" fill="none"><path d="M8 3.2V12.8M3.2 8H12.8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        Reguler
      </a>
      <a href="{{ route('transaksi.vip') }}" class="btn btn-sm btn-warning d-inline-flex align-items-center" style="gap:5px;">
        <svg width="13" height="13" viewBox="0 0 16 16" fill="none"><path d="M2.2 11.8L3.4 5.2L6.2 7.6L8 4.2L9.8 7.6L12.6 5.2L13.8 11.8H2.2Z" fill="currentColor"/></svg>
        VIP
      </a>
    </div>
  </div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover trx-table" id="dataTable">
      <thead class="thead-light">
        <tr>
          <th>Kode &amp; Waktu</th>
          <th>Pelanggan</th>
          <th>Film, Studio &amp; Jadwal</th>
          <th>Kursi</th>
          <th>Total &amp; Bayar</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($transaksis as $t)
          @php $first = $t->detailTikets->first(); @endphp
          <tr>
            <td class="text-nowrap">
              <span class="trx-code">{{ $t->kode_transaksi }}</span>
              <div class="small text-muted mt-1">{{ $t->tanggal_transaksi->format('d M Y · H:i') }}</div>
            </td>
            <td class="text-nowrap">
              <div class="font-weight-bold text-gray-900">{{ $t->nama_pelanggan }}</div>
              <div class="small text-muted">{{ $t->no_hp_pelanggan ?: '-' }}</div>
            </td>
            <td>
              @if($first)
                <div class="d-flex align-items-center flex-wrap" style="gap:5px;">
                  <strong class="text-gray-900">{{ $first->jadwal->film->judul_film }}</strong>
                  <span class="badge {{ $t->jenis_booking === 'VIP/Luxe' ? 'badge-warning' : ($t->jenis_booking === 'Macro XE' ? 'badge-info' : 'badge-primary') }}" style="font-size:10px;">{{ $t->jenis_booking }}</span>
                </div>
                <div class="small text-muted">
                  {{ $first->jadwal->studio->bioskop->nama_bioskop }} &middot; <strong>{{ $first->jadwal->studio->nama_studio }}</strong> &middot; <span class="text-primary">{{ $first->jadwal->tanggal->format('d M') }} {{ substr($first->jadwal->jam_tayang, 0, 5) }}</span>
                </div>
              @else
                <span class="text-muted">-</span>
              @endif
            </td>
            <td class="text-nowrap">
              <span class="badge badge-light border font-weight-bold">{{ $t->detailTikets->map(fn($d) => $d->kursi->nomor_kursi)->implode(', ') }}</span>
              <div class="small text-muted mt-1">
                {{ $t->detailTikets->count() }} tiket
                @if($t->detailFnbs->isNotEmpty())
                  &middot; <span class="text-info font-weight-bold">+{{ $t->detailFnbs->sum('qty') }} F&amp;B</span>
                @endif
              </div>
            </td>
            <td class="text-nowrap">
              <div class="font-weight-bold text-gray-900" style="font-variant-numeric:tabular-nums;">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</div>
              <div class="small text-muted">
                {{ $t->pembayaran?->metode?->nama_metode ?? '-' }}
                @if($t->persen_diskon > 0)
                  &middot; <span class="text-success font-weight-bold">-{{ $t->persen_diskon }}%</span>
                @endif
              </div>
            </td>
            <td class="text-nowrap">
              @if($t->status === 'Lunas')
                <span class="trx-pill trx-pill-lunas"><span class="trx-pill-dot"></span>Lunas</span>
              @elseif($t->status === 'Pending')
                <span class="trx-pill trx-pill-pending"><span class="trx-pill-dot"></span>Pending</span>
              @else
                <span class="trx-pill trx-pill-batal"><span class="trx-pill-dot"></span>Batal</span>
              @endif
            </td>
            <td class="text-nowrap">
              <div class="action-group">
                <a href="{{ route('transaksi.struk', $t) }}" class="btn btn-sm btn-info" title="Cetak Struk"><i data-lucide="printer"></i></a>
                <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEditTrx{{ $t->id_transaksi }}" title="Update Transaksi"><i data-lucide="pencil"></i></button>
                <form method="POST" action="{{ route('transaksi.destroy', $t) }}" class="d-inline" data-confirm="Hapus transaksi {{ $t->kode_transaksi }}? Kursi & stok F&B akan dikembalikan.">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i data-lucide="trash-2"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@foreach($transaksis as $t)
  <div class="modal fade" id="modalEditTrx{{ $t->id_transaksi }}" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <form method="POST" action="{{ route('transaksi.update', $t) }}" class="modal-content">
        @csrf @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title">Update Transaksi {{ $t->kode_transaksi }}</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" value="{{ $t->nama_pelanggan }}" class="form-control" required>
          </div>
          <div class="form-group">
            <label>No. HP Pelanggan</label>
            <input type="text" name="no_hp_pelanggan" value="{{ $t->no_hp_pelanggan }}" class="form-control">
          </div>
          <div class="form-group">
            <label>Metode Pembayaran</label>
            <select name="id_pembayaran" class="form-control" required>
              @foreach($metodes as $m)
                <option value="{{ $m->id_pembayaran }}" @selected($t->pembayaran?->id_pembayaran == $m->id_pembayaran)>{{ $m->nama_metode }}</option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label>Referensi Pembayaran</label>
            <input type="text" name="referensi_bayar" value="{{ $t->pembayaran?->referensi_bayar }}" class="form-control">
          </div>
          <div class="form-group">
            <label>Status Pembayaran</label>
            <select name="status" class="form-control" required>
              @foreach(['Pending', 'Lunas', 'Batal'] as $st)
                <option value="{{ $st }}" @selected($t->status === $st)>{{ $st }}</option>
              @endforeach
            </select>
            <small class="text-muted">Jika diubah ke <strong>Batal</strong>, kursi &amp; stok F&amp;B otomatis dikembalikan.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Tutup</button>
          <button type="submit" class="btn btn-primary">Simpan Update</button>
        </div>
      </form>
    </div>
  </div>
@endforeach
@endsection