<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="{{ asset('ruangadmin/img/logo/logo.png') }}" rel="icon">
  <title>@yield('title', 'Dashboard') — Cinépolis Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="{{ asset('ruangadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
  <link href="{{ asset('ruangadmin/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
  <link href="{{ asset('ruangadmin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
  <link href="{{ asset('ruangadmin/css/ruang-admin.min.css') }}" rel="stylesheet">
  <style>
    :root {
      --cp-navy: #0A1A4A;
      --cp-navy-mid: #122B70;
      --cp-blue: #1B42A8;
      --cp-gold: #F5B700;
      --cp-gold-dark: #D99B00;
      --cp-surface: #F4F6FB;
    }
    body {
      font-family: 'Plus Jakarta Sans', 'Nunito', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: var(--cp-surface);
    }
    #content-wrapper { background-color: var(--cp-surface) !important; }
    .sidebar-light .sidebar-brand {
      background: linear-gradient(135deg, #071338 0%, #0E2769 100%) !important;
      border-bottom: 2px solid var(--cp-gold);
    }
    .bg-navbar {
      background: linear-gradient(90deg, #0A1A4A 0%, #122B70 60%, #1A3C96 100%) !important;
      box-shadow: 0 4px 18px rgba(10, 26, 74, 0.16);
    }
    .sidebar-light .nav-item.active .nav-link,
    .sidebar-light .nav-item.active .nav-link svg { color: var(--cp-navy-mid) !important; font-weight: 700; }
    .sidebar-light .nav-item.active > .nav-link { background: rgba(18, 43, 112, 0.07); border-left: 3px solid var(--cp-gold); }
    .sidebar-light .nav-item .collapse .collapse-inner .collapse-item.active {
      color: var(--cp-navy-mid) !important; font-weight: 700; background-color: rgba(18, 43, 112, 0.08);
    }
    .text-primary { color: var(--cp-navy-mid) !important; }
    .bg-primary { background-color: var(--cp-navy-mid) !important; }
    .btn-primary { background-color: var(--cp-navy-mid) !important; border-color: var(--cp-navy-mid) !important; }
    .btn-primary:hover, .btn-primary:focus { background-color: var(--cp-blue) !important; border-color: var(--cp-blue) !important; }
    .btn-outline-primary { color: var(--cp-navy-mid) !important; border-color: var(--cp-navy-mid) !important; }
    .btn-outline-primary:hover { background-color: var(--cp-navy-mid) !important; color: #fff !important; }
    .btn-warning { background-color: var(--cp-gold) !important; border-color: var(--cp-gold) !important; color: #0A1A4A !important; font-weight: 600; }
    .btn-warning:hover { background-color: var(--cp-gold-dark) !important; border-color: var(--cp-gold-dark) !important; color: #0A1A4A !important; }
    .badge-primary { background-color: var(--cp-navy-mid) !important; }
    .badge-warning { background-color: var(--cp-gold) !important; color: #0A1A4A !important; }
    .nav-pills .nav-link.active, .page-item.active .page-link { background-color: var(--cp-navy-mid) !important; border-color: var(--cp-navy-mid) !important; }
    .page-link, a { color: var(--cp-navy-mid); }
    a:hover { color: var(--cp-blue); }
    .card {
      border: 1px solid #E4E9F2; border-radius: 0.65rem;
      box-shadow: 0 2px 10px rgba(10, 26, 74, 0.04) !important;
      transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease;
    }
    .card-header { background-color: #fff; border-bottom: 1px solid #EDF1F7; border-top-left-radius: 0.65rem !important; border-top-right-radius: 0.65rem !important; }
    .sidebar .nav-link { display: flex; align-items: center; gap: 10px; transition: background-color 0.2s ease, padding-left 0.2s ease, color 0.2s ease; }
    .sidebar .nav-link:hover { padding-left: 1.2rem; }
    .sidebar .nav-link svg.lucide { width: 16px; height: 16px; flex-shrink: 0; opacity: 0.85; }
    .action-group { display: inline-flex; align-items: center; gap: 8px; white-space: nowrap; }
    .action-group form { margin: 0; display: inline-flex; }
    .action-group .btn { display: inline-flex; align-items: center; justify-content: center; gap: 5px; padding: 0.32rem 0.68rem; font-size: 0.78rem; line-height: 1.25; border-radius: 0.35rem; }
    .btn svg.lucide, .card-header svg.lucide, .badge svg.lucide { width: 14px; height: 14px; vertical-align: -2px; }
    .table td, .table th { vertical-align: middle !important; }
    @keyframes fadeSlideUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
    @keyframes seatPop { 0% { transform: scale(0.92); } 55% { transform: scale(1.08); } 100% { transform: scale(1); } }
    #container-wrapper { animation: fadeSlideUp 0.28s ease-out; }
    .modal-backdrop { z-index: 1045 !important; }
    .modal { z-index: 1055 !important; }
    .alert-success { background-color: #ECFDF5 !important; border: 1px solid #A7F3D0 !important; border-left: 4px solid #059669 !important; color: #065F46 !important; border-radius: 10px; }
    .alert-success .close { color: #065F46 !important; opacity: 0.7; }
    .alert-danger { background-color: #FEF2F2 !important; border: 1px solid #FECACA !important; border-left: 4px solid #DC2626 !important; color: #991B1B !important; border-radius: 10px; }
    .alert-danger .close { color: #991B1B !important; opacity: 0.7; }
    .row > [class*="col-"] > .card.h-100:hover { transform: translateY(-4px); box-shadow: 0 12px 26px rgba(10, 26, 74, 0.12) !important; }
    .btn { transition: transform 0.18s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.18s ease, background-color 0.18s ease, border-color 0.18s ease; }
    .btn:hover:not(:disabled) { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(10, 26, 74, 0.14); }
    .btn:active:not(:disabled) { transform: translateY(0) scale(0.98); }
    .table-hover tbody tr { transition: background-color 0.16s ease; }
    .modal.fade .modal-dialog { transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1); transform: translateY(16px) scale(0.97); }
    .modal.show .modal-dialog { transform: translateY(0) scale(1); }
    .poster-thumb { width: 96px; height: 138px; object-fit: cover; border-radius: 8px; box-shadow: 0 6px 16px rgba(10, 26, 74, 0.18); transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease; cursor: pointer; }
    .poster-thumb:hover { transform: scale(1.06) translateY(-2px); box-shadow: 0 12px 24px rgba(10, 26, 74, 0.26); }
    .poster-card-img { width: 100%; aspect-ratio: 2 / 3; object-fit: cover; transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1); }
    .film-gallery-card { overflow: hidden; transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.26s ease; }
    .film-gallery-card:hover { transform: translateY(-5px); box-shadow: 0 14px 28px rgba(10, 26, 74, 0.15) !important; }
    .film-gallery-card:hover .poster-card-img { transform: scale(1.06); }
    .seat-selected-pop { animation: seatPop 0.24s cubic-bezier(0.22, 1, 0.36, 1); }
    footer.ruang-footer { background: #0A1A4A; border-top: 3px solid var(--cp-gold); padding: 1.75rem 1.75rem 1.4rem; margin-top: 2.5rem; color: rgba(255, 255, 255, 0.72); font-size: 0.82rem; }
    footer.ruang-footer a { color: rgba(255, 255, 255, 0.78); text-decoration: none; transition: color 0.18s ease; }
    footer.ruang-footer a:hover { color: var(--cp-gold); }
    @media print {
      .no-print, #accordionSidebar, nav.topbar, footer.ruang-footer, .scroll-to-top { display: none !important; }
      #content-wrapper { margin: 0 !important; width: 100% !important; background: #fff !important; }
      .card { border: 1px solid #ddd !important; box-shadow: none !important; }
    }
  </style>
  @stack('styles')
</head>

<body id="page-top">
  @php
    $isMasterBioskop = request()->routeIs('master.bioskop.*', 'master.studio.*', 'master.kursi.*');
    $isMasterFilm = request()->routeIs('master.genre.*', 'master.film.*', 'master.harga.*', 'master.jadwal.*');
    $isMasterOps = request()->routeIs('master.metode.*', 'master.promo.*', 'master.user.*', 'master.fnb.*');
    $isTransaksi = request()->routeIs('transaksi.*');
    $pendingCount = \App\Models\TransaksiTiket::where('status', 'Pending')->count();
  @endphp

  <div id="wrapper">
    <!-- Sidebar (100% RuangAdmin Layout Structure, Cinépolis Brand) -->
    <ul class="navbar-nav sidebar sidebar-light accordion no-print" id="accordionSidebar">
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <x-cinepolis-logo size="md" />
      </a>
      <hr class="sidebar-divider my-0">

      <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
          <i data-lucide="layout-dashboard"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <hr class="sidebar-divider">
      <div class="sidebar-heading">Kelola Data</div>

      <li class="nav-item {{ $isMasterBioskop ? 'active' : '' }}">
        <a class="nav-link {{ $isMasterBioskop ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseBioskop"
          aria-expanded="{{ $isMasterBioskop ? 'true' : 'false' }}" aria-controls="collapseBioskop">
          <i data-lucide="building-2"></i>
          <span>Bioskop &amp; Studio</span>
        </a>
        <div id="collapseBioskop" class="collapse {{ $isMasterBioskop ? 'show' : '' }}" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Lokasi &amp; Ruangan</h6>
            <a class="collapse-item {{ request()->routeIs('master.bioskop.*') ? 'active' : '' }}" href="{{ route('master.bioskop.index') }}">Bioskop</a>
            <a class="collapse-item {{ request()->routeIs('master.studio.*') ? 'active' : '' }}" href="{{ route('master.studio.index') }}">Studio</a>
            <a class="collapse-item {{ request()->routeIs('master.kursi.*') ? 'active' : '' }}" href="{{ route('master.kursi.index') }}">Kursi</a>
          </div>
        </div>
      </li>

      <li class="nav-item {{ $isMasterFilm ? 'active' : '' }}">
        <a class="nav-link {{ $isMasterFilm ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseFilm"
          aria-expanded="{{ $isMasterFilm ? 'true' : 'false' }}" aria-controls="collapseFilm">
          <i data-lucide="film"></i>
          <span>Film &amp; Jadwal</span>
        </a>
        <div id="collapseFilm" class="collapse {{ $isMasterFilm ? 'show' : '' }}" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Penayangan</h6>
            <a class="collapse-item {{ request()->routeIs('master.genre.*') ? 'active' : '' }}" href="{{ route('master.genre.index') }}">Genre</a>
            <a class="collapse-item {{ request()->routeIs('master.film.*') ? 'active' : '' }}" href="{{ route('master.film.index') }}">Film</a>
            <a class="collapse-item {{ request()->routeIs('master.harga.*') ? 'active' : '' }}" href="{{ route('master.harga.index') }}">Harga Tiket</a>
            <a class="collapse-item {{ request()->routeIs('master.jadwal.*') ? 'active' : '' }}" href="{{ route('master.jadwal.index') }}">Jadwal Tayang</a>
          </div>
        </div>
      </li>

      <li class="nav-item {{ $isMasterOps ? 'active' : '' }}">
        <a class="nav-link {{ $isMasterOps ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseOps"
          aria-expanded="{{ $isMasterOps ? 'true' : 'false' }}" aria-controls="collapseOps">
          <i data-lucide="sliders-horizontal"></i>
          <span>Operasional</span>
        </a>
        <div id="collapseOps" class="collapse {{ $isMasterOps ? 'show' : '' }}" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Pendukung</h6>
            <a class="collapse-item {{ request()->routeIs('master.metode.*') ? 'active' : '' }}" href="{{ route('master.metode.index') }}">Metode Pembayaran</a>
            <a class="collapse-item {{ request()->routeIs('master.promo.*') ? 'active' : '' }}" href="{{ route('master.promo.index') }}">Promo (%)</a>
            <a class="collapse-item {{ request()->routeIs('master.fnb.*') ? 'active' : '' }}" href="{{ route('master.fnb.index') }}">F&amp;B / Concession</a>
            <a class="collapse-item {{ request()->routeIs('master.user.*') ? 'active' : '' }}" href="{{ route('master.user.index') }}">User</a>
          </div>
        </div>
      </li>

      <hr class="sidebar-divider">
      <div class="sidebar-heading">Transaksi &amp; Laporan</div>

      <li class="nav-item {{ $isTransaksi ? 'active' : '' }}">
        <a class="nav-link {{ $isTransaksi ? '' : 'collapsed' }}" href="#" data-toggle="collapse" data-target="#collapseTransaksi"
          aria-expanded="{{ $isTransaksi ? 'true' : 'false' }}" aria-controls="collapseTransaksi">
          <i data-lucide="ticket"></i>
          <span>Data Transaksi</span>
        </a>
        <div id="collapseTransaksi" class="collapse {{ $isTransaksi ? 'show' : '' }}" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Booking Tiket</h6>
            <a class="collapse-item {{ request()->routeIs('transaksi.reguler') ? 'active' : '' }}" href="{{ route('transaksi.reguler') }}">Loket Booking Tiket</a>
            <a class="collapse-item {{ request()->routeIs('transaksi.vip') ? 'active' : '' }}" href="{{ route('transaksi.vip') }}">Booking VIP/Luxe</a>
            <a class="collapse-item {{ request()->routeIs('transaksi.index', 'transaksi.struk') ? 'active' : '' }}" href="{{ route('transaksi.index') }}">Daftar Transaksi</a>
          </div>
        </div>
      </li>

      <li class="nav-item {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('laporan.index') }}">
          <i data-lucide="file-bar-chart-2"></i>
          <span>Data Laporan</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link" href="javascript:void(0);" data-toggle="modal" data-target="#logoutModal">
          <i data-lucide="log-out"></i>
          <span>Logout</span>
        </a>
      </li>

      <hr class="sidebar-divider">
      <div class="px-3 pb-3 text-center small text-muted">Cin&eacute;polis Indonesia<span id="version-ruangadmin" class="d-none"></span></div>
    </ul>

    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        <!-- TopBar -->
        <nav class="navbar navbar-expand navbar-light bg-navbar topbar mb-4 static-top no-print">
          <button id="sidebarToggleTop" class="btn btn-link rounded-circle mr-3 text-white">
            <i class="fa fa-bars"></i>
          </button>
          <span class="d-none d-md-inline text-white-50 small font-weight-semibold">
            Cin&eacute;polis Indonesia &mdash; Management Console
          </span>
          <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown no-arrow mx-1">
              <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                <i data-lucide="bell" style="width:17px;height:17px;"></i>
                @if($pendingCount > 0)
                  <span class="badge badge-warning badge-counter">{{ $pendingCount }}</span>
                @endif
              </a>
              <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
                <h6 class="dropdown-header" style="background:#0A1A4A; border-color:#0A1A4A;">Notifikasi Transaksi</h6>
                @if($pendingCount > 0)
                  <a class="dropdown-item d-flex align-items-center" href="{{ route('transaksi.index', ['status' => 'Pending']) }}">
                    <div class="mr-3">
                      <div class="icon-circle bg-warning">
                        <i data-lucide="clock" style="width:15px;height:15px;color:#0A1A4A;"></i>
                      </div>
                    </div>
                    <div>
                      <div class="small text-gray-500">Status Pending</div>
                      <span class="font-weight-bold">Ada {{ $pendingCount }} transaksi menunggu pelunasan.</span>
                    </div>
                  </a>
                @else
                  <a class="dropdown-item text-center small text-gray-500" href="{{ route('transaksi.index') }}">Semua transaksi sudah diproses.</a>
                @endif
              </div>
            </li>

            <div class="topbar-divider d-none d-sm-block"></div>
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">
                @php
                  $initials = collect(explode(' ', trim(auth()->user()->nama)))
                    ->filter()->take(2)->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('');
                @endphp
                <span class="position-relative d-inline-flex align-items-center justify-content-center rounded-circle text-white font-weight-bold shadow-sm"
                      style="width:34px;height:34px;font-size:12px;letter-spacing:0.5px;background:rgba(245,183,0,0.2);border:1.5px solid rgba(245,183,0,0.65);">
                  {{ $initials ?: 'AD' }}
                  <span class="position-absolute rounded-circle" style="width:9px;height:9px;right:-1px;bottom:-1px;background:#22c55e;border:1.5px solid #0A1A4A;"></span>
                </span>
                <span class="ml-2 mr-1 d-none d-lg-inline text-white small font-weight-bold">{{ auth()->user()->nama }}</span>
                <span class="d-none d-xl-inline badge badge-warning ml-1" style="font-size:10px;">{{ auth()->user()->role }}</span>
              </a>
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <a class="dropdown-item d-flex align-items-center" href="{{ route('master.user.index') }}">
                  <i data-lucide="user" class="mr-2 text-gray-400" style="width:14px;height:14px;"></i>
                  Kelola User
                </a>
                <a class="dropdown-item d-flex align-items-center" href="{{ route('laporan.index') }}">
                  <i data-lucide="file-text" class="mr-2 text-gray-400" style="width:14px;height:14px;"></i>
                  Laporan Penjualan
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item d-flex align-items-center" href="javascript:void(0);" data-toggle="modal" data-target="#logoutModal">
                  <i data-lucide="log-out" class="mr-2 text-gray-400" style="width:14px;height:14px;"></i>
                  Logout
                </a>
              </div>
            </li>
          </ul>
        </nav>

        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4 no-print">
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">@yield('page_title', 'Dashboard')</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
              @yield('breadcrumb')
            </ol>
          </div>

          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show no-print d-flex align-items-center" role="alert">
              <i data-lucide="check-circle-2" class="mr-2" style="width:16px;height:16px;flex-shrink:0;"></i>
              <span>{{ session('success') }}</span>
              <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
          @endif

          @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show no-print" role="alert">
              <strong>Terjadi kesalahan:</strong>
              <ul class="mb-0 mt-1 pl-3">
                @foreach($errors->all() as $err)
                  <li>{{ $err }}</li>
                @endforeach
              </ul>
              <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
          @endif

          @yield('content')
        </div>
      </div>

      <footer class="ruang-footer no-print">
        <div class="container-fluid">
          <div class="row align-items-start">
            <div class="col-md-4 mb-3 mb-md-0">
              <div class="mb-2"><x-cinepolis-logo size="sm" /></div>
              <p class="mb-0 small" style="color:rgba(255,255,255,0.68);">
                Sistem Manajemen Tiket Bioskop Cin&eacute;polis &mdash; Kelola Studio Regular, Macro XE, VIP/Luxe, F&amp;B Concession, Promo, dan Laporan Penjualan.
              </p>
            </div>
            <div class="col-md-4 mb-3 mb-md-0">
              <div class="font-weight-bold text-white mb-2 small text-uppercase" style="letter-spacing:0.08em;">Akses Cepat</div>
              <div class="row small">
                <div class="col-6">
                  <div class="mb-1"><a href="{{ route('master.bioskop.index') }}">Bioskop</a></div>
                  <div class="mb-1"><a href="{{ route('master.studio.index') }}">Studio</a></div>
                  <div><a href="{{ route('master.film.index') }}">Film</a></div>
                </div>
                <div class="col-6">
                  <div class="mb-1"><a href="{{ route('transaksi.reguler') }}">Booking Reguler</a></div>
                  <div class="mb-1"><a href="{{ route('transaksi.vip') }}">Booking VIP</a></div>
                  <div><a href="{{ route('laporan.index') }}">Data Laporan</a></div>
                </div>
              </div>
            </div>
            <div class="col-md-4 text-md-right">
              <div class="font-weight-bold text-white mb-2 small text-uppercase" style="letter-spacing:0.08em;">Cin&eacute;polis Indonesia</div>
              <div class="small mb-1" style="color:rgba(255,255,255,0.7);">Cinema. More. Together. &bull; Reguler &amp; VIP</div>
              <div class="small" style="color:rgba(255,255,255,0.55);">&copy; {{ date('Y') }} Cin&eacute;polis Admin Portal. All rights reserved.</div>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </div>

  <a class="scroll-to-top rounded no-print" href="#page-top"><i class="fas fa-angle-up"></i></a>

  <!-- Logout Modal (langsung di bawah body agar tidak pernah tertutup backdrop) -->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLogout" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title font-weight-bold" id="exampleModalLabelLogout">Konfirmasi Logout</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <div class="modal-body">
          <p class="mb-0">Apakah Anda yakin ingin keluar dari sesi <strong>Cin&eacute;polis Admin</strong>?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Batal</button>
          <form method="POST" action="{{ route('logout') }}" class="d-inline" id="logoutConfirmForm">
            @csrf
            <button type="submit" class="btn btn-primary">Ya, Logout</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('ruangadmin/vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('ruangadmin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('ruangadmin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
  <script src="{{ asset('ruangadmin/js/ruang-admin.min.js') }}"></script>
  <script src="{{ asset('ruangadmin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('ruangadmin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
  <script src="{{ asset('ruangadmin/vendor/lucide/lucide.min.js') }}"></script>
  <script>
    function renderLucideIcons() {
      if (typeof lucide !== 'undefined') lucide.createIcons({ attrs: { 'stroke-width': 1.75 } });
    }
    $(document).on('show.bs.modal', '.modal', function () {
      if (!$(this).parent().is('body')) {
        $(this).appendTo('body');
      }
    });
    $(document).on('hidden.bs.modal', '.modal', function () {
      if (!$('.modal.show').length) {
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open').css('padding-right', '');
      }
    });
    $(document).on('submit', 'form[data-confirm]', function (e) {
      if (!window.confirm($(this).attr('data-confirm'))) {
        e.preventDefault();
      }
    });
    $(document).ready(function () {
      renderLucideIcons();
      if ($('#dataTable').length) {
        var dt = $('#dataTable').DataTable();
        dt.on('draw.dt', function () { renderLucideIcons(); });
      }
      $('a[data-toggle="pill"], a[data-toggle="tab"]').on('shown.bs.tab', function () {
        if ($.fn.dataTable) {
          $.fn.dataTable.tables({ visible: true, api: true }).columns.adjust();
        }
        renderLucideIcons();
      });
    });
  </script>
  @stack('scripts')
</body>

</html>