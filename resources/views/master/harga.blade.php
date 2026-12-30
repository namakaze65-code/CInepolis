@extends('layouts.admin')
@section('title', 'Harga Tiket')
@section('page_title', 'Harga Tiket')
@section('breadcrumb')
  <li class="breadcrumb-item">Kelola Data</li>
  <li class="breadcrumb-item active">Harga Tiket</li>
@endsection

@section('content')
<div class="card mb-4">
  <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
    <h6 class="m-0 font-weight-bold text-primary">Daftar Harga Tiket</h6>
    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah"><i data-lucide="plus"></i> Tambah Harga</button>
  </div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTable">
      <thead class="thead-light">
        <tr>
          <th>ID Harga</th>
          <th>Jenis Hari</th>
          <th>Jenis Studio</th>
          <th>Harga Tiket</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($hargas as $h)
          <tr>
            <td>{{ $h->id_harga }}</td>
            <td>{{ $h->jenis_hari }}</td>
            <td>
              <span class="badge {{ $h->jenis_studio === 'VIP/Luxe' ? 'badge-warning' : ($h->jenis_studio === 'Macro XE' ? 'badge-info' : 'badge-primary') }}">{{ $h->jenis_studio }}</span>
            </td>
            <td><strong>Rp {{ number_format($h->harga, 0, ',', '.') }}</strong></td>
            <td class="text-nowrap"><div class="action-group">
              <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit{{ $h->id_harga }}"><i data-lucide="pencil"></i> Edit</button>
              <form method="POST" action="{{ route('master.harga.destroy', $h) }}" class="d-inline" data-confirm="Yakin hapus tarif ini?">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger"><i data-lucide="trash-2"></i> Hapus</button>
              </form></div></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@foreach($hargas as $h)
  <div class="modal fade" id="modalEdit{{ $h->id_harga }}" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
              <form method="POST" action="{{ route('master.harga.update', $h) }}" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                  <h5 class="modal-title">Edit Harga Tiket</h5>
                  <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                  <div class="form-group">
                    <label>Jenis Hari</label>
                    <select name="jenis_hari" class="form-control" required>
                      @foreach(['Weekday', 'Weekend', 'Holiday'] as $jh)
                        <option value="{{ $jh }}" @selected($h->jenis_hari === $jh)>{{ $jh }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Jenis Studio</label>
                    <select name="jenis_studio" class="form-control" required>
                      @foreach(['Regular', 'Macro XE', 'VIP/Luxe'] as $js)
                        <option value="{{ $js }}" @selected($h->jenis_studio === $js)>{{ $js }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ $h->harga }}" min="10000" step="1000" class="form-control" required>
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
    <form method="POST" action="{{ route('master.harga.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Tambah Harga Tiket</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Jenis Hari</label>
          <select name="jenis_hari" class="form-control" required>
            <option value="Weekday">Weekday</option>
            <option value="Weekend">Weekend</option>
            <option value="Holiday">Holiday</option>
          </select>
        </div>
        <div class="form-group">
          <label>Jenis Studio</label>
          <select name="jenis_studio" class="form-control" required>
            <option value="Regular">Regular</option>
            <option value="Macro XE">Macro XE</option>
            <option value="VIP/Luxe">VIP/Luxe</option>
          </select>
        </div>
        <div class="form-group">
          <label>Harga (Rp)</label>
          <input type="number" name="harga" value="45000" min="10000" step="1000" class="form-control" required>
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