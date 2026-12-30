@extends('layouts.admin')
@section('title', $isVipOnly ? 'Booking Tiket VIP/Luxe' : 'Loket Booking Tiket & F&B')
@section('page_title', $isVipOnly ? 'Loket Booking VIP/Luxe' : 'Loket Booking Tiket & F&B')
@section('breadcrumb')
  <li class="breadcrumb-item">Data Transaksi</li>
  <li class="breadcrumb-item active">{{ $isVipOnly ? 'Booking VIP/Luxe' : 'Booking Tiket' }}</li>
@endsection

@push('styles')
<style>
  .pos-steps { display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; }
  @media (max-width: 767px) { .pos-steps { grid-template-columns: repeat(2, 1fr); } }
  .pos-step-pill {
    display: flex; align-items: center; gap: 8px; padding: 10px 13px; border-radius: 11px;
    background: #fff; border: 1.5px solid #e2e8f0; font-size: 12.5px; font-weight: 600; color: #64748b;
    cursor: pointer; transition: all 0.22s ease; text-align: left; width: 100%;
  }
  .pos-step-pill:hover:not(:disabled) { border-color: #122B70; color: #0A1A4A; transform: translateY(-1px); }
  .pos-step-pill:disabled { cursor: not-allowed; opacity: 0.58; }
  .pos-step-pill .step-num {
    width: 23px; height: 23px; border-radius: 999px; background: #e2e8f0; color: #475569;
    font-size: 11px; font-weight: 800; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
  }
  .pos-step-pill.is-active { border-color: #0A1A4A; background: #0A1A4A; color: #fff; box-shadow: 0 8px 18px rgba(10,26,74,0.18); }
  .pos-step-pill.is-active .step-num { background: #F5B700; color: #0A1A4A; }
  .pos-step-pill.is-done { border-color: #A7F3D0; color: #065F46; background: #ECFDF5; }
  .pos-step-pill.is-done .step-num { background: #059669; color: #fff; }

  @keyframes wizardFade { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
  .wizard-pane { display: none; }
  .wizard-pane.is-visible { display: block; animation: wizardFade 0.22s ease-out; }

  .film-pick-card {
    cursor: pointer; border: 2px solid #e4e9f2; border-radius: 12px; overflow: hidden; background: #fff;
    transition: transform 0.22s cubic-bezier(0.22,1,0.36,1), border-color 0.2s ease, box-shadow 0.22s ease;
  }
  .film-pick-card:hover { transform: translateY(-4px); border-color: #122B70; box-shadow: 0 12px 24px rgba(10,26,74,0.12); }
  .film-pick-card.is-selected { border-color: #F5B700; box-shadow: 0 0 0 3px rgba(245,183,0,0.32), 0 12px 24px rgba(10,26,74,0.15); }
  .film-pick-poster { width: 100%; aspect-ratio: 2 / 3; object-fit: cover; display: block; }

  .slot-btn {
    text-align: left; border: 1.5px solid #dce3f0; border-radius: 11px; background: #fff;
    padding: 11px 14px; min-width: 178px; cursor: pointer; transition: all 0.2s ease;
  }
  .slot-btn:hover:not(:disabled) { border-color: #122B70; background: #f8faff; transform: translateY(-2px); }
  .slot-btn.is-selected { border-color: #0A1A4A; background: #0A1A4A; color: #fff; box-shadow: 0 8px 18px rgba(10,26,74,0.22); }
  .slot-btn.is-selected .text-muted { color: rgba(255,255,255,0.74) !important; }
  .slot-btn.is-vip { border-color: #f0c954; }
  .slot-btn.is-vip.is-selected { background: linear-gradient(135deg,#0A1A4A,#163A96); border-color: #F5B700; box-shadow: 0 0 0 2px rgba(245,183,0,0.45); }

  .screen-bar { height: 9px; border-radius: 50px; background: linear-gradient(90deg,#e3e6f0,#122B70,#F5B700,#122B70,#e3e6f0); }
  .seat-btn { width: 46px; height: 38px; font-size: 12px; font-weight: 700; margin: 3px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; }
  .seat-btn.vip-seat { width: 60px; height: 44px; }

  .fnb-item-card { border: 1.5px solid #e4e9f2; border-radius: 11px; padding: 12px 14px; background: #fafcff; transition: border-color 0.2s ease, background-color 0.2s ease; }
  .fnb-item-card.has-qty { border-color: #122B70; background: #eef3ff; }

  .summary-card { border-radius: 14px; overflow: hidden; border: 1px solid #dce3f0; }
  .summary-head { background: linear-gradient(135deg, #0A1A4A 0%, #122B70 100%); color: #fff; padding: 14px 18px; border-bottom: 2px solid #F5B700; }
  .seat-chip { display: inline-block; padding: 2px 8px; border-radius: 6px; font-size: 11.5px; font-weight: 700; background: #EEF2FF; color: #122B70; border: 1px solid #C7D2FE; margin: 2px 3px 2px 0; }
  .quick-cash-btn { font-size: 11.5px; padding: 3px 9px; border-radius: 999px; }
</style>
@endpush

@section('content')
@php
  $jadwalsJson = $jadwals->map(function ($j) {
    $kap = max(1, (int) ($j->studio->kursis_count ?: $j->studio->kapasitas));
    $sisa = max(0, $kap - (int) $j->terisi_count);
    return [
      'id_jadwal' => $j->id_jadwal,
      'id_film' => $j->id_film,
      'id_bioskop' => $j->studio->id_bioskop,
      'bioskop_nama' => $j->studio->bioskop->nama_bioskop,
      'bioskop_kota' => $j->studio->bioskop->kota,
      'studio_nama' => $j->studio->nama_studio,
      'jenis_studio' => $j->studio->jenis_studio,
      'tanggal' => $j->tanggal->format('d M Y'),
      'jam' => substr($j->jam_tayang, 0, 5),
      'harga' => (int) $j->hargaTiket->harga,
      'jenis_hari' => $j->hargaTiket->jenis_hari,
      'kapasitas' => $kap,
      'sisa' => $sisa,
    ];
  })->values();
@endphp

<!-- Interactive 5-Step Wizard Navigation -->
<div class="pos-steps mb-4">
  <button type="button" class="pos-step-pill is-active" id="stepPill1" data-goto-step="1"><span class="step-num">1</span> Pilih Film</button>
  <button type="button" class="pos-step-pill" id="stepPill2" data-goto-step="2" disabled><span class="step-num">2</span> Studio &amp; Jam</button>
  <button type="button" class="pos-step-pill" id="stepPill3" data-goto-step="3" disabled><span class="step-num">3</span> Pilih Kursi</button>
  <button type="button" class="pos-step-pill" id="stepPill4" data-goto-step="4" disabled><span class="step-num">4</span> Tambah F&amp;B</button>
  <button type="button" class="pos-step-pill" id="stepPill5" data-goto-step="5" disabled><span class="step-num">5</span> Bayar &amp; Tiket</button>
</div>

<form method="POST" action="{{ route('transaksi.store') }}" id="formBooking">
  @csrf
  <input type="hidden" name="id_jadwal" id="hiddenJadwalId" value="">
  <div id="selectedSeatInputs"></div>

  <div class="row align-items-start">
    <!-- KOLOM KIRI: 1 LANGKAH FOKUS PER LAYAR -->
    <div class="col-lg-8">

      <!-- PANE 1: PILIH FILM -->
      <div class="wizard-pane is-visible" id="wizardStep1">
        <div class="card mb-4">
          <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center" style="gap:8px;">
            <div>
              <h6 class="m-0 font-weight-bold text-primary">Langkah 1 &mdash; Pilih Film Sedang Tayang</h6>
              <small class="text-muted">Klik poster film untuk langsung melihat jam tayang &amp; studio tersedia</small>
            </div>
            <div>
              @if($isVipOnly)
                <a href="{{ route('transaksi.reguler') }}" class="btn btn-sm btn-outline-primary">Semua Kelas Studio</a>
              @else
                <a href="{{ route('transaksi.vip') }}" class="btn btn-sm btn-warning d-inline-flex align-items-center" style="gap:5px;">
                  <svg width="13" height="13" viewBox="0 0 16 16" fill="none"><path d="M2.2 11.8L3.4 5.2L6.2 7.6L8 4.2L9.8 7.6L12.6 5.2L13.8 11.8H2.2Z" fill="currentColor"/></svg>
                  Khusus VIP/Luxe
                </a>
              @endif
            </div>
          </div>
          <div class="card-body">
            @if($films->isEmpty())
              <p class="text-muted text-center py-4 mb-0">Belum ada film yang memiliki jadwal tayang.</p>
            @else
              <div class="row">
                @foreach($films as $film)
                  @php $countJadwalFilm = $jadwals->where('id_film', $film->id_film)->count(); @endphp
                  <div class="col-6 col-sm-4 col-md-3 mb-3">
                    <div class="film-pick-card h-100" role="button" tabindex="0"
                         data-film-id="{{ $film->id_film }}"
                         data-film-title="{{ $film->judul_film }}"
                         data-film-meta="{{ $film->genre->nama_genre }} • {{ $film->durasi }}m • {{ $film->rating_usia }}"
                         data-film-poster="{{ $film->posterSrc() }}">
                      <div class="position-relative">
                        @if($film->posterSrc())
                          <img src="{{ $film->posterSrc() }}" alt="{{ $film->judul_film }}" class="film-pick-poster">
                        @else
                          <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="aspect-ratio:2/3;">No Poster</div>
                        @endif
                        <span class="badge badge-primary position-absolute" style="top:8px;right:8px;">{{ $film->rating_usia }}</span>
                        <span class="badge badge-dark position-absolute" style="bottom:8px;left:8px;opacity:0.88;">{{ $film->durasi }}m</span>
                      </div>
                      <div class="p-2">
                        <div class="font-weight-bold text-gray-900 small text-truncate" title="{{ $film->judul_film }}">{{ $film->judul_film }}</div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                          <small class="text-muted">{{ $film->genre->nama_genre }}</small>
                          <small class="font-weight-bold text-primary">{{ $countJadwalFilm }} sesi</small>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @endif
          </div>
        </div>
      </div>

      <!-- PANE 2: STUDIO & JAM TAYANG -->
      <div class="wizard-pane" id="wizardStep2">
        <div class="card mb-4">
          <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center" style="gap:8px;">
            <div>
              <h6 class="m-0 font-weight-bold text-primary">
                Langkah 2 &mdash; Pilih Studio &amp; Jam Tayang
                <span id="chosenFilmBadge" class="badge badge-warning ml-1 d-none"></span>
              </h6>
              <small class="text-muted">Pilih sesi jam tayang yang diinginkan pelanggan</small>
            </div>
            <div class="d-flex flex-wrap align-items-center" style="gap:6px;">
              <select id="filterBioskop" class="form-control form-control-sm" style="width:auto;">
                <option value="">Semua Bioskop</option>
                @foreach($bioskops as $b)
                  <option value="{{ $b->id_bioskop }}">{{ $b->nama_bioskop }} ({{ $b->kota }})</option>
                @endforeach
              </select>
              @if(!$isVipOnly)
                <select id="filterKelas" class="form-control form-control-sm" style="width:auto;">
                  <option value="">Semua Kelas</option>
                  <option value="Regular">Regular</option>
                  <option value="Macro XE">Macro XE</option>
                  <option value="VIP/Luxe">VIP/Luxe</option>
                </select>
              @endif
            </div>
          </div>
          <div class="card-body">
            <div id="scheduleListContainer"></div>
          </div>
          <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-goto-step="1">&larr; Ganti Film</button>
            <small class="text-muted">Klik salah satu jam tayang di atas untuk memilih kursi</small>
          </div>
        </div>
      </div>

      <!-- PANE 3: DENAH KURSI STUDIO -->
      <div class="wizard-pane" id="wizardStep3">
        <div class="card mb-4">
          <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center" style="gap:8px;">
            <div>
              <h6 class="m-0 font-weight-bold text-primary">
                Langkah 3 &mdash; Pilih Kursi di Denah Studio
                <span id="studioTitleBadge" class="badge badge-info ml-1">Belum dipilih</span>
              </h6>
              <small class="text-muted" id="selectedFilmScheduleLine">Klik kursi yang tersedia untuk memilih</small>
            </div>
            <div class="small">
              <span class="badge badge-light border">Available</span>
              <span class="badge badge-primary">Dipilih</span>
              <span class="badge badge-secondary">Booked</span>
            </div>
          </div>
          <div class="card-body">
            <div id="vipOptionsBox" class="alert alert-warning d-none mb-4">
              <div class="font-weight-bold mb-2">Pengaturan Booking VIP/Luxe</div>
              <div class="form-row">
                <div class="form-group col-md-5 mb-2 mb-md-0">
                  <label class="small font-weight-bold mb-1">Tipe Booking VIP</label>
                  <select name="tipe_vip" id="tipeVip" class="form-control form-control-sm">
                    <option value="Per Kursi VIP/Luxe">Per Kursi VIP/Luxe (Recliner)</option>
                    <option value="Private Studio VIP">Private Studio VIP (1 Studio Penuh)</option>
                  </select>
                </div>
                <div class="form-group col-md-7 mb-0">
                  <label class="small font-weight-bold mb-1">Fasilitas Layanan VIP</label>
                  <div>
                    @foreach(['Welcome Drink', 'Priority Lounge', 'Selimut & Bantal Recliner', 'Butler Service'] as $idx => $lay)
                      <div class="custom-control custom-checkbox custom-control-inline">
                        <input type="checkbox" class="custom-control-input" id="vipLay{{ $idx }}" name="layanan_vip[]" value="{{ $lay }}" @checked($idx < 2)>
                        <label class="custom-control-label small" for="vipLay{{ $idx }}">{{ $lay }}</label>
                      </div>
                    @endforeach
                  </div>
                </div>
              </div>
            </div>

            <div class="text-center mb-4">
              <div class="screen-bar w-75 mx-auto mb-1"></div>
              <small class="text-muted text-uppercase" style="letter-spacing: 3px;">LAYAR STUDIO</small>
            </div>
            <div id="seatGridContainer" class="text-center"></div>
          </div>
          <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center" style="gap:8px;">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-goto-step="2">&larr; Ganti Jam Tayang</button>
            <div class="d-flex align-items-center" style="gap:8px;">
              <button type="button" class="btn btn-sm btn-outline-primary btn-step3-next" data-goto-step="5" disabled>Langsung Bayar</button>
              <button type="button" class="btn btn-sm btn-primary btn-step3-next" data-goto-step="4" disabled>Tambah F&amp;B (Opsional) &rarr;</button>
            </div>
          </div>
        </div>
      </div>

      <!-- PANE 4: TAMBAH F&B (OPSIONAL) -->
      <div class="wizard-pane" id="wizardStep4">
        <div class="card mb-4">
          <div class="card-header py-3 d-flex flex-wrap justify-content-between align-items-center" style="gap:8px;">
            <div>
              <h6 class="m-0 font-weight-bold text-primary">Langkah 4 &mdash; Tambah F&amp;B / Concession (Opsional)</h6>
              <small class="text-muted">Tambahkan popcorn, minuman, atau paket combo &mdash; atau lewati langsung ke pembayaran</small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-primary" data-goto-step="5">Lewati F&amp;B &rarr;</button>
          </div>
          <div class="card-body">
            <div class="row">
              @forelse($fnbs as $item)
                <div class="col-md-6 mb-3">
                  <div class="fnb-item-card d-flex justify-content-between align-items-center" id="fnbCard{{ $item->id_fnb }}">
                    <div class="pr-2">
                      <span class="badge badge-info mb-1" style="font-size:10px;">{{ $item->kategori }}</span>
                      <div class="font-weight-bold text-gray-900 small">{{ $item->nama_item }}</div>
                      <div class="small text-muted" style="font-size:11px;">{{ $item->deskripsi }}</div>
                      <div class="font-weight-bold text-primary small mt-1">Rp {{ number_format($item->harga, 0, ',', '.') }} <span class="text-muted font-weight-normal">(Stok: {{ $item->stok }})</span></div>
                    </div>
                    <div class="d-flex align-items-center" style="gap:6px; flex-shrink:0;">
                      <button type="button" class="btn btn-sm btn-outline-secondary px-2" onclick="adjustFnb({{ $item->id_fnb }}, -1, {{ $item->stok }})">&minus;</button>
                      <input type="number" id="fnbQty{{ $item->id_fnb }}" name="fnb[{{ $item->id_fnb }}]" value="0" min="0" max="{{ $item->stok }}" readonly
                             data-price="{{ $item->harga }}" data-name="{{ $item->nama_item }}"
                             class="fnb-qty-input form-control form-control-sm text-center font-weight-bold p-0" style="width:36px;">
                      <button type="button" class="btn btn-sm btn-primary px-2" onclick="adjustFnb({{ $item->id_fnb }}, 1, {{ $item->stok }})">+</button>
                    </div>
                  </div>
                </div>
              @empty
                <div class="col-12 text-center text-muted small py-3">Belum ada menu F&amp;B yang tersedia / stok habis.</div>
              @endforelse
            </div>
          </div>
          <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-goto-step="3">&larr; Ubah Kursi</button>
            <button type="button" class="btn btn-sm btn-primary" data-goto-step="5">Lanjut ke Pembayaran &rarr;</button>
          </div>
        </div>
      </div>

      <!-- PANE 5: DATA PELANGGAN & PEMBAYARAN -->
      <div class="wizard-pane" id="wizardStep5">
        <div class="card mb-4">
          <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Langkah 5 &mdash; Data Pelanggan &amp; Pembayaran Loket</h6>
            <small class="text-muted">Lengkapi data pembeli dan konfirmasi metode pembayaran untuk menerbitkan tiket</small>
          </div>
          <div class="card-body">
            <div class="form-row">
              <div class="form-group col-md-6">
                <label class="small font-weight-bold">Nama Pelanggan <span class="text-danger">*</span></label>
                <input type="text" name="nama_pelanggan" id="inputNamaPelanggan" value="{{ old('nama_pelanggan') }}" class="form-control" placeholder="Nama pembeli di loket" required>
              </div>
              <div class="form-group col-md-6">
                <label class="small font-weight-bold">No. HP / WhatsApp</label>
                <input type="text" name="no_hp_pelanggan" value="{{ old('no_hp_pelanggan') }}" class="form-control" placeholder="0812xxxxxxxx (opsional)">
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-6">
                <label class="small font-weight-bold">Kode Promo / Voucher (%)</label>
                <select name="id_promo" id="selectPromo" class="form-control">
                  <option value="" data-diskon="0">-- Tanpa Promo --</option>
                  @foreach($promos as $p)
                    <option value="{{ $p->id_promo }}" data-diskon="{{ $p->diskon }}">{{ $p->kode_promo }} &mdash; Diskon {{ $p->diskon }}%</option>
                  @endforeach
                </select>
              </div>
              <div class="form-group col-md-6">
                <label class="small font-weight-bold">Metode Pembayaran <span class="text-danger">*</span></label>
                <select name="id_pembayaran" id="selectMetode" class="form-control" required>
                  @foreach($metodes as $m)
                    <option value="{{ $m->id_pembayaran }}">{{ $m->nama_metode }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="form-row">
              <div class="form-group col-md-4">
                <label class="small font-weight-bold">Status Pembayaran</label>
                <select name="status" id="selectStatus" class="form-control" required>
                  <option value="Lunas" selected>Lunas</option>
                  <option value="Pending">Pending</option>
                </select>
              </div>
              <div class="form-group col-md-4">
                <label class="small font-weight-bold">Uang Diterima (Rp)</label>
                <input type="number" name="uang_bayar" id="inputUangBayar" min="0" step="1000" class="form-control" placeholder="Kosongkan jika pas">
                <div class="mt-1 d-flex flex-wrap" style="gap:4px;">
                  <button type="button" class="btn btn-outline-secondary quick-cash-btn" id="btnCashExact">Uang Pas</button>
                  <button type="button" class="btn btn-outline-secondary quick-cash-btn" data-cash-add="50000">+50rb</button>
                  <button type="button" class="btn btn-outline-secondary quick-cash-btn" data-cash-add="100000">+100rb</button>
                </div>
              </div>
              <div class="form-group col-md-4">
                <label class="small font-weight-bold">Ref. Bayar (QRIS / EDC)</label>
                <input type="text" name="referensi_bayar" class="form-control" placeholder="Otomatis jika kosong">
              </div>
            </div>

            <div id="cashChangeBanner" class="alert alert-light border d-none mt-2 mb-0 py-2 px-3 d-flex justify-content-between align-items-center">
              <span class="small font-weight-bold text-muted">Status Uang Tunai</span>
              <span class="font-weight-bold" id="cashChangeText">Rp 0</span>
            </div>
          </div>
          <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center" style="gap:8px;">
            <button type="button" class="btn btn-sm btn-outline-secondary" data-goto-step="4">&larr; Kembali ke F&amp;B</button>
            <button type="submit" id="btnSubmitBooking" class="btn btn-primary font-weight-bold px-4">
              <i data-lucide="check-circle-2" class="mr-1"></i> Proses &amp; Terbitkan Tiket
            </button>
          </div>
        </div>
      </div>

    </div>

    <!-- KOLOM KANAN: RINGKASAN PESANAN RINGKAS (100% MUAT TANPA TERPOTONG) -->
    <div class="col-lg-4">
      <div class="card summary-card mb-4 sticky-top" style="top: 1rem;">
        <div class="summary-head d-flex justify-content-between align-items-center">
          <div>
            <div class="small text-uppercase font-weight-bold" style="color:#F5B700;letter-spacing:0.08em;font-size:10.5px;">Cin&eacute;polis Loket</div>
            <h6 class="m-0 font-weight-bold text-white">Ringkasan Pesanan</h6>
          </div>
          <span class="badge badge-warning" id="sumStepBadge">Langkah 1/5</span>
        </div>
        <div class="card-body p-3">
          <!-- Film & Jadwal Mini Preview -->
          <div class="d-flex align-items-center bg-light border rounded p-2 mb-3">
            <img id="sumPoster" src="" alt="Poster" class="rounded mr-2 d-none" style="width:46px;height:66px;object-fit:cover;flex-shrink:0;">
            <div style="min-width:0;">
              <div class="font-weight-bold text-gray-900 small text-truncate" id="sumFilmTitle">Belum ada film dipilih</div>
              <div class="text-muted" style="font-size:11.5px;" id="sumStudioInfo">Pilih film di Langkah 1</div>
              <div class="font-weight-bold text-primary" style="font-size:11.5px;" id="sumScheduleInfo"></div>
            </div>
          </div>

          <!-- Kursi Chips -->
          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="small text-muted font-weight-bold">Kursi Dipilih (<span id="sumQty">0</span>)</span>
              <button type="button" class="btn btn-link btn-sm p-0 d-none" id="btnEditSeatsLink" data-goto-step="3" style="font-size:11.5px;color:#122B70 !important;font-weight:700;">Ubah</button>
            </div>
            <div id="sumKursiChips"><span class="small text-muted">Belum dipilih</span></div>
          </div>

          <!-- F&B Summary (muncul hanya jika ada) -->
          <div id="sumFnbSection" class="mb-3 d-none">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <span class="small text-muted font-weight-bold">F&amp;B / Concession</span>
              <button type="button" class="btn btn-link btn-sm p-0" data-goto-step="4" style="font-size:11.5px;color:#122B70 !important;font-weight:700;">Ubah</button>
            </div>
            <div id="sumFnbList" class="small text-gray-700"></div>
          </div>

          <hr class="my-2">
          <table class="table table-sm table-borderless mb-2 small">
            <tr><td class="text-muted pl-0 py-1">Subtotal Tiket</td><td class="text-right pr-0 py-1" id="sumTiketSub">Rp 0</td></tr>
            <tr><td class="text-muted pl-0 py-1">Subtotal F&amp;B</td><td class="text-right pr-0 py-1" id="sumFnbSub">Rp 0</td></tr>
            <tr><td class="text-muted pl-0 py-1">Diskon Promo (<span id="sumPersen">0</span>%)</td><td class="text-right pr-0 py-1 text-danger" id="sumDiskon">- Rp 0</td></tr>
            <tr class="border-top">
              <td class="font-weight-bold pl-0 pt-2">Total Bayar</td>
              <td class="text-right font-weight-bold h5 text-success pr-0 pt-2 mb-0" id="sumTotal" style="font-variant-numeric:tabular-nums;">Rp 0</td>
            </tr>
            <tr id="rowKembalian" class="d-none">
              <td class="text-muted pl-0 py-1">Kembalian</td>
              <td class="text-right font-weight-bold pr-0 py-1" id="sumKembalian">Rp 0</td>
            </tr>
          </table>

          <button type="button" id="btnSideAction" class="btn btn-primary btn-block font-weight-bold py-2 mt-2" disabled>
            Pilih Film Terlebih Dahulu
          </button>
        </div>
      </div>
    </div>
  </div>
</form>
@endsection
@push('scripts')
<script>
  const allJadwals = @json($jadwalsJson);
  const isVipOnly = @json($isVipOnly);
  const kursiApiBase = @json(url('/transaksi/jadwal'));

  let currentStep = 1;
  let selectedFilmId = null;
  let selectedJadwalId = null;
  let currentStudioClass = 'Regular';
  let currentHarga = 0;
  let currentTotalBayar = 0;
  let currentKursis = [];
  let selectedSeatMap = new Map();

  const rupiah = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

  function canGoToStep(step) {
    if (step === 1) return true;
    if (step === 2) return !!selectedFilmId;
    if (step === 3) return !!selectedFilmId && !!selectedJadwalId;
    if (step === 4 || step === 5) return !!selectedFilmId && !!selectedJadwalId && selectedSeatMap.size > 0;
    return false;
  }

  function goToStep(step) {
    if (!canGoToStep(step)) return;
    currentStep = step;
    for (let i = 1; i <= 5; i++) {
      document.getElementById('wizardStep' + i).classList.toggle('is-visible', i === step);
    }
    document.getElementById('sumStepBadge').textContent = `Langkah ${step}/5`;
    updateStepPills();
    updateSideActionButton();
    if (step === 5) {
      setTimeout(() => document.getElementById('inputNamaPelanggan')?.focus(), 120);
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
  }

  function updateStepPills() {
    for (let i = 1; i <= 5; i++) {
      const pill = document.getElementById('stepPill' + i);
      const allowed = canGoToStep(i);
      pill.disabled = !allowed;
      pill.classList.remove('is-active', 'is-done');
      if (i === currentStep) {
        pill.classList.add('is-active');
      } else if (
        (i === 1 && selectedFilmId) ||
        (i === 2 && selectedJadwalId) ||
        (i === 3 && selectedSeatMap.size > 0) ||
        (i === 4 && selectedSeatMap.size > 0 && currentStep > 4)
      ) {
        pill.classList.add('is-done');
      }
    }
  }

  function updateSideActionButton() {
    const btn = document.getElementById('btnSideAction');
    const hasSeats = selectedSeatMap.size > 0;
    if (currentStep === 1) {
      btn.disabled = !selectedFilmId;
      btn.textContent = selectedFilmId ? 'Lanjut Pilih Studio & Jam →' : 'Pilih Film di Kiri';
      btn.onclick = () => goToStep(2);
    } else if (currentStep === 2) {
      btn.disabled = !selectedJadwalId;
      btn.textContent = selectedJadwalId ? 'Lanjut Pilih Kursi →' : 'Pilih Jam Tayang di Kiri';
      btn.onclick = () => goToStep(3);
    } else if (currentStep === 3) {
      btn.disabled = !hasSeats;
      btn.textContent = hasSeats ? 'Lanjut ke F&B / Bayar →' : 'Pilih Minimal 1 Kursi';
      btn.onclick = () => goToStep(4);
    } else if (currentStep === 4) {
      btn.disabled = !hasSeats;
      btn.textContent = 'Lanjut ke Pembayaran →';
      btn.onclick = () => goToStep(5);
    } else {
      btn.disabled = !hasSeats;
      btn.textContent = 'Proses & Terbitkan Tiket';
      btn.onclick = () => document.getElementById('formBooking').requestSubmit();
    }
  }

  function selectFilm(filmId, filmTitle, filmMeta, filmPoster) {
    selectedFilmId = filmId;
    selectedJadwalId = null;
    document.getElementById('hiddenJadwalId').value = '';
    document.querySelectorAll('.film-pick-card').forEach(el => {
      el.classList.toggle('is-selected', Number(el.dataset.filmId) === Number(filmId));
    });

    const badge = document.getElementById('chosenFilmBadge');
    badge.textContent = filmTitle;
    badge.classList.remove('d-none');

    document.getElementById('sumFilmTitle').textContent = filmTitle;
    document.getElementById('sumStudioInfo').textContent = filmMeta || 'Pilih bioskop & jam tayang';
    document.getElementById('sumScheduleInfo').textContent = '';
    const sumPoster = document.getElementById('sumPoster');
    if (filmPoster) { sumPoster.src = filmPoster; sumPoster.classList.remove('d-none'); }
    else { sumPoster.classList.add('d-none'); }

    resetSeats();
    renderSchedulesForFilm();
    goToStep(2);
  }

  function renderSchedulesForFilm() {
    const container = document.getElementById('scheduleListContainer');
    if (!selectedFilmId) { container.innerHTML = ''; return; }

    const bioskopFilter = document.getElementById('filterBioskop').value;
    const kelasEl = document.getElementById('filterKelas');
    const kelasFilter = kelasEl ? kelasEl.value : (isVipOnly ? 'VIP/Luxe' : '');

    const filtered = allJadwals.filter(j =>
      Number(j.id_film) === Number(selectedFilmId) &&
      (!bioskopFilter || String(j.id_bioskop) === String(bioskopFilter)) &&
      (!kelasFilter || j.jenis_studio === kelasFilter)
    );

    container.innerHTML = '';
    if (!filtered.length) {
      container.innerHTML = '<div class="alert alert-light border text-center small text-muted mb-0">Tidak ada jam tayang untuk filter ini. Coba pilih Semua Bioskop atau Semua Kelas.</div>';
      return;
    }

    const byBioskop = {};
    filtered.forEach(j => {
      const key = `${j.bioskop_nama} (${j.bioskop_kota})`;
      if (!byBioskop[key]) byBioskop[key] = [];
      byBioskop[key].push(j);
    });

    Object.keys(byBioskop).forEach(bioskopLabel => {
      const groupDiv = document.createElement('div');
      groupDiv.className = 'mb-3 pb-3 border-bottom';
      const header = document.createElement('div');
      header.className = 'font-weight-bold text-gray-800 small mb-2';
      header.textContent = bioskopLabel;
      groupDiv.appendChild(header);

      const slotsWrap = document.createElement('div');
      slotsWrap.className = 'd-flex flex-wrap';
      slotsWrap.style.gap = '10px';

      byBioskop[bioskopLabel].forEach(j => {
        const isVipSlot = j.jenis_studio === 'VIP/Luxe';
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'slot-btn' + (isVipSlot ? ' is-vip' : '') + (Number(selectedJadwalId) === Number(j.id_jadwal) ? ' is-selected' : '');
        btn.disabled = j.sisa <= 0;
        btn.innerHTML = `
          <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="font-weight-bold" style="font-size:15px;">${j.jam} WIB</span>
            <span class="badge ${isVipSlot ? 'badge-warning' : (j.jenis_studio === 'Macro XE' ? 'badge-info' : 'badge-primary')}">${j.jenis_studio}</span>
          </div>
          <div class="small font-weight-bold">${j.studio_nama}</div>
          <div class="small text-muted">${j.tanggal} &bull; ${rupiah(j.harga)}</div>
          <div class="small ${j.sisa > 0 ? 'text-success' : 'text-danger'} font-weight-bold mt-1">${j.sisa > 0 ? j.sisa + '/' + j.kapasitas + ' kursi kosong' : 'PENUH'}</div>
        `;
        btn.addEventListener('click', () => loadKursiForJadwal(j.id_jadwal));
        slotsWrap.appendChild(btn);
      });

      groupDiv.appendChild(slotsWrap);
      container.appendChild(groupDiv);
    });
  }

  function resetSeats() {
    currentHarga = 0; currentKursis = []; selectedSeatMap.clear();
    document.getElementById('vipOptionsBox').classList.add('d-none');
    document.getElementById('studioTitleBadge').textContent = 'Belum dipilih';
    updateSummary();
  }

  async function loadKursiForJadwal(jadwalId) {
    selectedJadwalId = jadwalId;
    document.getElementById('hiddenJadwalId').value = jadwalId;
    renderSchedulesForFilm();
    goToStep(3);

    const gridEl = document.getElementById('seatGridContainer');
    gridEl.innerHTML = '<div class="py-4 text-muted small">Memuat denah kursi studio...</div>';

    let data;
    try {
      const res = await fetch(`${kursiApiBase}/${jadwalId}/kursi`, {
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
      });
      if (!res.ok) throw new Error('HTTP ' + res.status);
      data = await res.json();
    } catch (err) {
      gridEl.innerHTML = '<div class="alert alert-danger small mb-0">Gagal memuat denah kursi. Muat ulang halaman atau cek sesi login Anda.</div>';
      return;
    }

    currentHarga = data.harga;
    currentKursis = data.kursis || [];
    currentStudioClass = data.jenis_studio;
    selectedSeatMap.clear();

    const isVip = currentStudioClass === 'VIP/Luxe';
    document.getElementById('studioTitleBadge').textContent = `${data.studio} (${data.jenis_studio})`;
    document.getElementById('selectedFilmScheduleLine').textContent = `${data.film} • ${data.bioskop} • ${data.tanggal} ${data.jam_tayang} WIB • ${rupiah(data.harga)}/kursi`;
    document.getElementById('sumStudioInfo').textContent = `${data.bioskop} — ${data.studio}`;
    document.getElementById('sumScheduleInfo').textContent = `${data.tanggal} • ${data.jam_tayang} WIB (${data.jenis_studio})`;

    document.getElementById('vipOptionsBox').classList.toggle('d-none', !isVip);
    renderSeatGrid();
    if (isVip && document.getElementById('tipeVip').value === 'Private Studio VIP') selectAllAvailableSeats();
    else updateSummary();
  }

  function renderSeatGrid() {
    const container = document.getElementById('seatGridContainer');
    container.innerHTML = '';
    if (!currentKursis.length) {
      container.innerHTML = '<div class="alert alert-warning small mb-0">Studio ini belum memiliki data kursi. Generate kursi terlebih dahulu di menu <strong>Kelola Data &rarr; Kursi</strong>.</div>';
      return;
    }
    const isVip = currentStudioClass === 'VIP/Luxe';
    const byRow = {};
    currentKursis.forEach(k => { if (!byRow[k.baris]) byRow[k.baris] = []; byRow[k.baris].push(k); });

    Object.keys(byRow).forEach(baris => {
      const rowDiv = document.createElement('div');
      rowDiv.className = 'mb-1 d-flex justify-content-center align-items-center flex-wrap';
      const lbl = document.createElement('span');
      lbl.className = 'font-weight-bold text-muted mr-2'; lbl.style.width = '20px'; lbl.textContent = baris;
      rowDiv.appendChild(lbl);

      byRow[baris].forEach(k => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn seat-btn ' + (isVip ? 'vip-seat ' : '');
        if (k.terisi) {
          btn.className += 'btn-secondary'; btn.disabled = true; btn.title = 'Booked'; btn.innerHTML = '&times;';
        } else {
          const isSelected = selectedSeatMap.has(k.id_kursi);
          if (isSelected) btn.className += (isVip ? 'btn-warning text-dark' : 'btn-primary') + ' seat-selected-pop';
          else btn.className += isVip ? 'btn-outline-warning text-dark' : 'btn-outline-primary';
          btn.textContent = k.nomor_kursi;
          btn.addEventListener('click', () => {
            if (selectedSeatMap.has(k.id_kursi)) selectedSeatMap.delete(k.id_kursi);
            else selectedSeatMap.set(k.id_kursi, k.nomor_kursi);
            renderSeatGrid(); updateSummary();
          });
        }
        rowDiv.appendChild(btn);
      });
      container.appendChild(rowDiv);
    });
  }

  function selectAllAvailableSeats() {
    selectedSeatMap.clear();
    currentKursis.filter(k => !k.terisi).forEach(k => selectedSeatMap.set(k.id_kursi, k.nomor_kursi));
    renderSeatGrid(); updateSummary();
  }

  function adjustFnb(id, delta, maxStok) {
    const inp = document.getElementById('fnbQty' + id);
    let v = Math.max(0, Math.min(maxStok, (parseInt(inp.value, 10) || 0) + delta));
    inp.value = v;
    document.getElementById('fnbCard' + id).classList.toggle('has-qty', v > 0);
    updateSummary();
  }

  function updateSummary() {
    const ids = Array.from(selectedSeatMap.keys());
    const labels = Array.from(selectedSeatMap.values());
    const qty = ids.length;
    const tiketSub = qty * currentHarga;

    let fnbSub = 0, fnbHtml = '';
    document.querySelectorAll('.fnb-qty-input').forEach(inp => {
      const q = parseInt(inp.value, 10) || 0, p = parseInt(inp.dataset.price, 10) || 0;
      if (q > 0) {
        fnbSub += q * p;
        fnbHtml += `<div class="d-flex justify-content-between mb-1"><span>${inp.dataset.name} &times;${q}</span><span class="font-weight-semibold">${rupiah(q * p)}</span></div>`;
      }
    });

    const subtotal = tiketSub + fnbSub;
    const persen = parseInt(document.getElementById('selectPromo').selectedOptions[0]?.dataset.diskon || '0', 10);
    const diskon = Math.round(subtotal * (persen / 100));
    const total = Math.max(0, subtotal - diskon);
    currentTotalBayar = total;

    document.getElementById('sumQty').textContent = qty;
    const chipsEl = document.getElementById('sumKursiChips');
    chipsEl.innerHTML = qty
      ? labels.map(l => `<span class="seat-chip">${l}</span>`).join('')
      : '<span class="small text-muted">Belum dipilih</span>';
    document.getElementById('btnEditSeatsLink').classList.toggle('d-none', !qty);

    document.getElementById('sumFnbSection').classList.toggle('d-none', fnbSub === 0);
    document.getElementById('sumFnbList').innerHTML = fnbHtml;

    document.getElementById('sumTiketSub').textContent = rupiah(tiketSub);
    document.getElementById('sumFnbSub').textContent = rupiah(fnbSub);
    document.getElementById('sumPersen').textContent = persen;
    document.getElementById('sumDiskon').textContent = '- ' + rupiah(diskon);
    document.getElementById('sumTotal').textContent = rupiah(total);

    document.querySelectorAll('.btn-step3-next').forEach(b => { b.disabled = !(selectedJadwalId && qty > 0); });
    document.getElementById('btnSubmitBooking').disabled = !(selectedJadwalId && qty > 0);

    const uangBayar = parseInt(document.getElementById('inputUangBayar').value || '0', 10);
    const rowKemb = document.getElementById('rowKembalian');
    const banner = document.getElementById('cashChangeBanner');
    if (uangBayar > 0 && total > 0) {
      const kemb = uangBayar - total;
      const msg = kemb >= 0 ? 'Kembalian ' + rupiah(kemb) : 'Kurang ' + rupiah(Math.abs(kemb));
      rowKemb.classList.remove('d-none');
      document.getElementById('sumKembalian').textContent = kemb >= 0 ? rupiah(kemb) : 'Kurang ' + rupiah(Math.abs(kemb));
      document.getElementById('sumKembalian').className = 'text-right font-weight-bold pr-0 py-1 ' + (kemb >= 0 ? 'text-success' : 'text-danger');
      banner.classList.remove('d-none');
      document.getElementById('cashChangeText').textContent = msg;
      document.getElementById('cashChangeText').className = 'font-weight-bold ' + (kemb >= 0 ? 'text-success' : 'text-danger');
    } else {
      rowKemb.classList.add('d-none');
      banner.classList.add('d-none');
    }

    const holder = document.getElementById('selectedSeatInputs');
    holder.innerHTML = '';
    ids.forEach(id => {
      const inp = document.createElement('input'); inp.type = 'hidden'; inp.name = 'kursi_ids[]'; inp.value = id;
      holder.appendChild(inp);
    });

    updateStepPills();
    updateSideActionButton();
  }

  document.querySelectorAll('[data-goto-step]').forEach(el => {
    el.addEventListener('click', () => goToStep(Number(el.dataset.gotoStep)));
  });

  document.querySelectorAll('.film-pick-card').forEach(card => {
    const trigger = () => selectFilm(
      Number(card.dataset.filmId),
      card.dataset.filmTitle || '',
      card.dataset.filmMeta || '',
      card.dataset.filmPoster || ''
    );
    card.addEventListener('click', trigger);
    card.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); trigger(); } });
  });

  document.getElementById('filterBioskop').addEventListener('change', renderSchedulesForFilm);
  const fk = document.getElementById('filterKelas');
  if (fk) fk.addEventListener('change', renderSchedulesForFilm);
  document.getElementById('selectPromo').addEventListener('change', updateSummary);
  document.getElementById('inputUangBayar').addEventListener('input', updateSummary);

  document.getElementById('btnCashExact').addEventListener('click', () => {
    document.getElementById('inputUangBayar').value = currentTotalBayar;
    updateSummary();
  });
  document.querySelectorAll('[data-cash-add]').forEach(btn => {
    btn.addEventListener('click', () => {
      const inp = document.getElementById('inputUangBayar');
      inp.value = (parseInt(inp.value || '0', 10) || 0) + parseInt(btn.dataset.cashAdd, 10);
      updateSummary();
    });
  });

  document.getElementById('tipeVip').addEventListener('change', (e) => {
    if (!currentKursis.length) return;
    if (e.target.value === 'Private Studio VIP') selectAllAvailableSeats();
    else { selectedSeatMap.clear(); renderSeatGrid(); updateSummary(); }
  });

  document.getElementById('formBooking').addEventListener('submit', (e) => {
    if (!selectedJadwalId || selectedSeatMap.size === 0) {
      e.preventDefault();
      goToStep(selectedJadwalId ? 3 : (selectedFilmId ? 2 : 1));
      return;
    }
    if (currentStep !== 5) {
      e.preventDefault();
      goToStep(5);
      return;
    }
    const statusVal = document.getElementById('selectStatus').value;
    const uang = parseInt(document.getElementById('inputUangBayar').value || '0', 10);
    if (statusVal === 'Lunas' && uang > 0 && uang < currentTotalBayar) {
      e.preventDefault();
      alert('Uang diterima (' + rupiah(uang) + ') kurang dari Total Bayar (' + rupiah(currentTotalBayar) + '). Kosongkan jika bayar non-tunai/pas.');
      document.getElementById('inputUangBayar').focus();
    }
  });

  updateStepPills();
  updateSideActionButton();
</script>
@endpush