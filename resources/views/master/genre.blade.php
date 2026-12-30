@extends('layouts.admin')
@section('title', 'Genre')
@section('page_title', 'Genre')
@section('breadcrumb')
  <li class="breadcrumb-item">Kelola Data</li>
  <li class="breadcrumb-item active">Genre</li>
@endsection

@section('content')
<div class="card mb-4">
  <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
    <h6 class="m-0 font-weight-bold text-primary">Daftar Genre</h6>
    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah"><i data-lucide="plus"></i> Tambah Genre</button>
  </div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTable">
      <thead class="thead-light">
        <tr>
          <th>ID Genre</th>
          <th>Nama Genre</th>
          <th>Jumlah Film</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($genres as $g)
          <tr>
            <td>{{ $g->id_genre }}</td>
            <td><strong>{{ $g->nama_genre }}</strong></td>
            <td><span class="badge badge-primary">{{ $g->films_count }} Film</span></td>
            <td class="text-nowrap"><div class="action-group">
              <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit{{ $g->id_genre }}"><i data-lucide="pencil"></i> Edit</button>
              <form method="POST" action="{{ route('master.genre.destroy', $g) }}" class="d-inline" data-confirm="Yakin hapus genre {{ $g->nama_genre }}?">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger"><i data-lucide="trash-2"></i> Hapus</button>
              </form></div></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@foreach($genres as $g)
  <div class="modal fade" id="modalEdit{{ $g->id_genre }}" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
              <form method="POST" action="{{ route('master.genre.update', $g) }}" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                  <h5 class="modal-title">Edit Genre</h5>
                  <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                  <div class="form-group">
                    <label>Nama Genre</label>
                    <input type="text" name="nama_genre" value="{{ $g->nama_genre }}" class="form-control" required>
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
    <form method="POST" action="{{ route('master.genre.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Tambah Genre</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Nama Genre</label>
          <input type="text" name="nama_genre" class="form-control" placeholder="Contoh: Comedy" required>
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