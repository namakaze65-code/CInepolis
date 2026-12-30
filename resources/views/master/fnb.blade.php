@extends('layouts.admin')
@section('title', 'F&B / Concession')
@section('page_title', 'Menu F&B / Concession')
@section('breadcrumb')
  <li class="breadcrumb-item">Kelola Data</li>
  <li class="breadcrumb-item active">F&amp;B / Concession</li>
@endsection

@section('content')
<div class="card mb-4">
  <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
    <h6 class="m-0 font-weight-bold text-primary">Daftar Menu Popcorn, Minuman &amp; Paket Combo</h6>
    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah"><i data-lucide="plus"></i> Tambah Menu F&amp;B</button>
  </div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTable">
      <thead class="thead-light">
        <tr>
          <th>ID</th>
          <th>Nama Item</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Deskripsi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($fnbs as $item)
          <tr>
            <td>{{ $item->id_fnb }}</td>
            <td><strong>{{ $item->nama_item }}</strong></td>
            <td><span class="badge badge-info">{{ $item->kategori }}</span></td>
            <td class="text-nowrap"><strong>Rp {{ number_format($item->harga, 0, ',', '.') }}</strong></td>
            <td><span class="badge {{ $item->stok > 10 ? 'badge-success' : 'badge-warning' }}">{{ $item->stok }}</span></td>
            <td><small class="text-muted">{{ $item->deskripsi ?: '-' }}</small></td>
            <td class="text-nowrap">
              <div class="action-group">
                <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit{{ $item->id_fnb }}"><i data-lucide="pencil"></i> Edit</button>
                <form method="POST" action="{{ route('master.fnb.destroy', $item) }}" class="d-inline" data-confirm="Yakin hapus {{ $item->nama_item }}?">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-danger"><i data-lucide="trash-2"></i> Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@foreach($fnbs as $item)
  <div class="modal fade" id="modalEdit{{ $item->id_fnb }}" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
      <form method="POST" action="{{ route('master.fnb.update', $item) }}" class="modal-content">
        @csrf @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title">Edit Menu F&amp;B</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nama Item</label>
            <input type="text" name="nama_item" value="{{ $item->nama_item }}" class="form-control" required>
          </div>
          <div class="form-row">
            <div class="form-group col-md-6">
              <label>Kategori</label>
              <select name="kategori" class="form-control" required>
                @foreach(['Paket Combo', 'Popcorn', 'Minuman', 'Snack'] as $kat)
                  <option value="{{ $kat }}" @selected($item->kategori === $kat)>{{ $kat }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group col-md-6">
              <label>Stok</label>
              <input type="number" name="stok" value="{{ $item->stok }}" min="0" class="form-control" required>
            </div>
          </div>
          <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" value="{{ $item->harga }}" min="1000" step="1000" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Deskripsi</label>
            <input type="text" name="deskripsi" value="{{ $item->deskripsi }}" class="form-control">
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
    <form method="POST" action="{{ route('master.fnb.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Tambah Menu F&amp;B / Concession</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Nama Item</label>
          <input type="text" name="nama_item" class="form-control" placeholder="Contoh: Combo Popcorn Cheese" required>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Kategori</label>
            <select name="kategori" class="form-control" required>
              <option value="Paket Combo">Paket Combo</option>
              <option value="Popcorn">Popcorn</option>
              <option value="Minuman">Minuman</option>
              <option value="Snack">Snack</option>
            </select>
          </div>
          <div class="form-group col-md-6">
            <label>Stok Awal</label>
            <input type="number" name="stok" value="50" min="0" class="form-control" required>
          </div>
        </div>
        <div class="form-group">
          <label>Harga (Rp)</label>
          <input type="number" name="harga" value="45000" min="1000" step="1000" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Deskripsi</label>
          <input type="text" name="deskripsi" class="form-control" placeholder="Isi paket / ukuran">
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