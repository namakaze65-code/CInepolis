@extends('layouts.admin')
@section('title', 'Promo')
@section('page_title', 'Promo (Diskon Persen)')
@section('breadcrumb')
  <li class="breadcrumb-item">Kelola Data</li>
  <li class="breadcrumb-item active">Promo</li>
@endsection

@section('content')
<div class="card mb-4">
  <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
    <h6 class="m-0 font-weight-bold text-primary">Daftar Promo</h6>
    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah"><i data-lucide="plus"></i> Tambah Promo</button>
  </div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTable">
      <thead class="thead-light">
        <tr>
          <th>ID Promo</th>
          <th>Kode Promo</th>
          <th>Diskon (%)</th>
          <th>Periode Promo</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($promos as $p)
          <tr>
            <td>{{ $p->id_promo }}</td>
            <td><span class="badge badge-primary p-2">{{ $p->kode_promo }}</span></td>
            <td><strong>{{ $p->diskon }}%</strong></td>
            <td>{{ $p->periode_mulai->format('d M Y') }} s/d {{ $p->periode_selesai->format('d M Y') }}</td>
            <td>
              @if($p->isAktif())
                <span class="badge badge-success">Aktif</span>
              @else
                <span class="badge badge-secondary">Tidak Aktif</span>
              @endif
            </td>
            <td class="text-nowrap"><div class="action-group">
              <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit{{ $p->id_promo }}"><i data-lucide="pencil"></i> Edit</button>
              <form method="POST" action="{{ route('master.promo.destroy', $p) }}" class="d-inline" data-confirm="Yakin hapus promo {{ $p->kode_promo }}?">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger"><i data-lucide="trash-2"></i> Hapus</button>
              </form></div></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@foreach($promos as $p)
  <div class="modal fade" id="modalEdit{{ $p->id_promo }}" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
              <form method="POST" action="{{ route('master.promo.update', $p) }}" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                  <h5 class="modal-title">Edit Promo</h5>
                  <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                  <div class="form-group">
                    <label>Kode Promo</label>
                    <input type="text" name="kode_promo" value="{{ $p->kode_promo }}" class="form-control" required>
                  </div>
                  <div class="form-group">
                    <label>Diskon (%)</label>
                    <input type="number" name="diskon" value="{{ $p->diskon }}" min="1" max="100" class="form-control" required>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label>Periode Mulai</label>
                      <input type="date" name="periode_mulai" value="{{ $p->periode_mulai->toDateString() }}" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label>Periode Selesai</label>
                      <input type="date" name="periode_selesai" value="{{ $p->periode_selesai->toDateString() }}" class="form-control" required>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Batal</button>
                  <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
              </form>
            </div>
          </div>
@endforeach

<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="POST" action="{{ route('master.promo.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Tambah Promo</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Kode Promo</label>
          <input type="text" name="kode_promo" class="form-control" placeholder="Contoh: NOBAR25" required>
        </div>
        <div class="form-group">
          <label>Diskon (%)</label>
          <input type="number" name="diskon" value="15" min="1" max="100" class="form-control" required>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Periode Mulai</label>
            <input type="date" name="periode_mulai" value="{{ now()->toDateString() }}" class="form-control" required>
          </div>
          <div class="form-group col-md-6">
            <label>Periode Selesai</label>
            <input type="date" name="periode_selesai" value="{{ now()->addMonth()->toDateString() }}" class="form-control" required>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection