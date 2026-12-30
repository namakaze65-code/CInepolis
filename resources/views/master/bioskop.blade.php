@extends('layouts.admin')
@section('title', 'Bioskop')
@section('page_title', 'Bioskop')
@section('breadcrumb')
  <li class="breadcrumb-item">Kelola Data</li>
  <li class="breadcrumb-item active">Bioskop</li>
@endsection

@section('content')
<div class="card mb-4">
  <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
    <h6 class="m-0 font-weight-bold text-primary">Daftar Bioskop</h6>
    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah"><i data-lucide="plus"></i> Tambah Bioskop</button>
  </div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTable">
      <thead class="thead-light">
        <tr>
          <th>ID</th>
          <th>Nama Bioskop</th>
          <th>Kota</th>
          <th>Alamat</th>
          <th>Jumlah Studio</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($bioskops as $b)
          <tr>
            <td>{{ $b->id_bioskop }}</td>
            <td><strong>{{ $b->nama_bioskop }}</strong></td>
            <td>{{ $b->kota }}</td>
            <td>{{ $b->alamat }}</td>
            <td><span class="badge badge-info">{{ $b->studios_count }} Studio</span></td>
            <td class="text-nowrap"><div class="action-group">
              <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit{{ $b->id_bioskop }}"><i data-lucide="pencil"></i> Edit</button>
              <form method="POST" action="{{ route('master.bioskop.destroy', $b) }}" class="d-inline" data-confirm="Yakin hapus bioskop {{ $b->nama_bioskop }}?">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger"><i data-lucide="trash-2"></i> Hapus</button>
              </form></div></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@foreach($bioskops as $b)
  <!-- Modal Edit -->
          <div class="modal fade" id="modalEdit{{ $b->id_bioskop }}" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
              <form method="POST" action="{{ route('master.bioskop.update', $b) }}" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                  <h5 class="modal-title">Edit Bioskop</h5>
                  <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                  <div class="form-group">
                    <label>Nama Bioskop</label>
                    <input type="text" name="nama_bioskop" value="{{ $b->nama_bioskop }}" class="form-control" required>
                  </div>
                  <div class="form-group">
                    <label>Kota</label>
                    <input type="text" name="kota" value="{{ $b->kota }}" class="form-control" required>
                  </div>
                  <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required>{{ $b->alamat }}</textarea>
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

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="POST" action="{{ route('master.bioskop.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Tambah Bioskop</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Nama Bioskop</label>
          <input type="text" name="nama_bioskop" class="form-control" placeholder="Contoh: CinePlex Central Park" required>
        </div>
        <div class="form-group">
          <label>Kota</label>
          <input type="text" name="kota" class="form-control" placeholder="Contoh: Jakarta" required>
        </div>
        <div class="form-group">
          <label>Alamat</label>
          <textarea name="alamat" class="form-control" rows="2" placeholder="Alamat lengkap bioskop" required></textarea>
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