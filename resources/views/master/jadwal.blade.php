@extends('layouts.admin')
@section('title', 'Jadwal Tayang')
@section('page_title', 'Jadwal Tayang')
@section('breadcrumb')
  <li class="breadcrumb-item">Kelola Data</li>
  <li class="breadcrumb-item active">Jadwal Tayang</li>
@endsection

@section('content')
<div class="card mb-4">
  <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
    <h6 class="m-0 font-weight-bold text-primary">Daftar Jadwal Tayang</h6>
    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah"><i data-lucide="plus"></i> Tambah Jadwal</button>
  </div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTable">
      <thead class="thead-light">
        <tr>
          <th>ID</th>
          <th>Film</th>
          <th>Bioskop &amp; Studio</th>
          <th>Tanggal</th>
          <th>Jam</th>
          <th>Tarif Harga</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($jadwals as $j)
          <tr>
            <td>{{ $j->id_jadwal }}</td>
            <td><strong>{{ $j->film->judul_film }}</strong></td>
            <td>
              {{ $j->studio->bioskop->nama_bioskop }}<br>
              <span class="badge {{ $j->studio->jenis_studio === 'VIP/Luxe' ? 'badge-warning' : 'badge-info' }}">{{ $j->studio->nama_studio }} ({{ $j->studio->jenis_studio }})</span>
            </td>
            <td>{{ $j->tanggal->format('d M Y') }}</td>
            <td><strong>{{ substr($j->jam_tayang, 0, 5) }}</strong></td>
            <td>Rp {{ number_format($j->hargaTiket->harga, 0, ',', '.') }} <small class="text-muted">({{ $j->hargaTiket->jenis_hari }})</small></td>
            <td class="text-nowrap"><div class="action-group">
              <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit{{ $j->id_jadwal }}"><i data-lucide="pencil"></i> Edit</button>
              <form method="POST" action="{{ route('master.jadwal.destroy', $j) }}" class="d-inline" data-confirm="Yakin hapus jadwal tayang ini?">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-danger"><i data-lucide="trash-2"></i> Hapus</button>
              </form></div></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@foreach($jadwals as $j)
  <div class="modal fade" id="modalEdit{{ $j->id_jadwal }}" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
              <form method="POST" action="{{ route('master.jadwal.update', $j) }}" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                  <h5 class="modal-title">Edit Jadwal Tayang</h5>
                  <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                  <div class="form-group">
                    <label>Film</label>
                    <select name="id_film" class="form-control" required>
                      @foreach($films as $f)
                        <option value="{{ $f->id_film }}" @selected($j->id_film == $f->id_film)>{{ $f->judul_film }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Bioskop &amp; Studio</label>
                    <select name="id_studio" class="form-control" required>
                      @foreach($studios as $s)
                        <option value="{{ $s->id_studio }}" @selected($j->id_studio == $s->id_studio)>{{ $s->bioskop->nama_bioskop }} — {{ $s->nama_studio }} ({{ $s->jenis_studio }})</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Tarif Harga Tiket</label>
                    <select name="id_harga" class="form-control" required>
                      @foreach($hargas as $h)
                        <option value="{{ $h->id_harga }}" @selected($j->id_harga == $h->id_harga)>{{ $h->jenis_studio }} ({{ $h->jenis_hari }}) — Rp {{ number_format($h->harga, 0, ',', '.') }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="form-row">
                    <div class="form-group col-md-6">
                      <label>Tanggal</label>
                      <input type="date" name="tanggal" value="{{ $j->tanggal->toDateString() }}" class="form-control" required>
                    </div>
                    <div class="form-group col-md-6">
                      <label>Jam Tayang</label>
                      <input type="time" name="jam_tayang" value="{{ substr($j->jam_tayang, 0, 5) }}" class="form-control" required>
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
    <form method="POST" action="{{ route('master.jadwal.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Tambah Jadwal Tayang</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Film</label>
          <select name="id_film" class="form-control" required>
            @foreach($films as $f)
              <option value="{{ $f->id_film }}">{{ $f->judul_film }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Bioskop &amp; Studio</label>
          <select name="id_studio" class="form-control" required>
            @foreach($studios as $s)
              <option value="{{ $s->id_studio }}">{{ $s->bioskop->nama_bioskop }} — {{ $s->nama_studio }} ({{ $s->jenis_studio }})</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Tarif Harga Tiket</label>
          <select name="id_harga" class="form-control" required>
            @foreach($hargas as $h)
              <option value="{{ $h->id_harga }}">{{ $h->jenis_studio }} ({{ $h->jenis_hari }}) — Rp {{ number_format($h->harga, 0, ',', '.') }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="{{ now()->toDateString() }}" class="form-control" required>
          </div>
          <div class="form-group col-md-6">
            <label>Jam Tayang</label>
            <input type="time" name="jam_tayang" value="19:00" class="form-control" required>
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