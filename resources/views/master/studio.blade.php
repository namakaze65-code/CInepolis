@extends('layouts.admin')
@section('title', 'Studio')
@section('page_title', 'Studio')
@section('breadcrumb')
  <li class="breadcrumb-item">Kelola Data</li>
  <li class="breadcrumb-item active">Studio</li>
@endsection

@section('content')
<div class="card mb-4">
  <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
    <h6 class="m-0 font-weight-bold text-primary">Daftar Studio (Multi-Studio per Bioskop)</h6>
    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah"><i data-lucide="plus"></i> Tambah Studio</button>
  </div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTable">
      <thead class="thead-light">
        <tr>
          <th>ID</th>
          <th>Bioskop</th>
          <th>Nama Studio</th>
          <th>Jenis Studio</th>
          <th>Kapasitas</th>
          <th>Kursi Terdaftar</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($studios as $s)
          <tr>
            <td>{{ $s->id_studio }}</td>
            <td>{{ $s->bioskop->nama_bioskop }} <small class="text-muted">({{ $s->bioskop->kota }})</small></td>
            <td><strong>{{ $s->nama_studio }}</strong></td>
            <td>
              <span class="badge {{ $s->jenis_studio === 'VIP/Luxe' ? 'badge-warning' : ($s->jenis_studio === 'Macro XE' ? 'badge-info' : 'badge-primary') }}">
                {{ $s->jenis_studio }}
              </span>
            </td>
            <td>{{ $s->kapasitas }} Kursi</td>
            <td>
              <a href="{{ route('master.kursi.index', ['id_studio' => $s->id_studio]) }}" class="badge badge-success">{{ $s->kursis_count }} Kursi</a>
            </td>
            <td class="text-nowrap"><div class="action-group">
              <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit{{ $s->id_studio }}"><i data-lucide="pencil"></i> Edit</button>
              <form method="POST" action="{{ route('master.studio.destroy', $s) }}" class="d-inline" data-confirm="Yakin hapus {{ $s->nama_studio }}?">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger"><i data-lucide="trash-2"></i> Hapus</button>
              </form></div></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@foreach($studios as $s)
  <div class="modal fade" id="modalEdit{{ $s->id_studio }}" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
              <form method="POST" action="{{ route('master.studio.update', $s) }}" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                  <h5 class="modal-title">Edit Studio</h5>
                  <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                  <div class="form-group">
                    <label>Bioskop</label>
                    <select name="id_bioskop" class="form-control" required>
                      @foreach($bioskops as $b)
                        <option value="{{ $b->id_bioskop }}" @selected($s->id_bioskop == $b->id_bioskop)>{{ $b->nama_bioskop }} ({{ $b->kota }})</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Nama Studio</label>
                    <input type="text" name="nama_studio" value="{{ $s->nama_studio }}" class="form-control" required>
                  </div>
                  <div class="form-group">
                    <label>Jenis Studio</label>
                    <select name="jenis_studio" class="form-control" required>
                      @foreach(['Regular', 'Macro XE', 'VIP/Luxe'] as $js)
                        <option value="{{ $js }}" @selected($s->jenis_studio === $js)>{{ $js }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Kapasitas</label>
                    <input type="number" name="kapasitas" value="{{ $s->kapasitas }}" min="4" max="300" class="form-control" required>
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
    <form method="POST" action="{{ route('master.studio.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Tambah Studio</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Bioskop</label>
          <select name="id_bioskop" class="form-control" required>
            @foreach($bioskops as $b)
              <option value="{{ $b->id_bioskop }}">{{ $b->nama_bioskop }} ({{ $b->kota }})</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Nama Studio</label>
          <input type="text" name="nama_studio" class="form-control" placeholder="Contoh: Studio 6 (VIP)" required>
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
          <label>Kapasitas</label>
          <input type="number" name="kapasitas" value="40" min="4" max="300" class="form-control" required>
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