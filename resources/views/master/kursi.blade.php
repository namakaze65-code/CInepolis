@extends('layouts.admin')
@section('title', 'Kursi')
@section('page_title', 'Kursi')
@section('breadcrumb')
  <li class="breadcrumb-item">Kelola Data</li>
  <li class="breadcrumb-item active">Kursi</li>
@endsection

@section('content')
<div class="card mb-4">
  <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between">
    <h6 class="m-0 font-weight-bold text-primary">Daftar Kursi per Studio</h6>
    <div class="d-flex flex-wrap align-items-center">
      <form method="GET" action="{{ route('master.kursi.index') }}" class="mr-2 mb-1 mb-sm-0">
        <select name="id_studio" onchange="this.form.submit()" class="form-control form-control-sm">
          <option value="">-- Semua Studio --</option>
          @foreach($studios as $s)
            <option value="{{ $s->id_studio }}" @selected($selectedStudio == $s->id_studio)>
              {{ $s->bioskop->nama_bioskop }} — {{ $s->nama_studio }} ({{ $s->jenis_studio }})
            </option>
          @endforeach
        </select>
      </form>
      <button type="button" class="btn btn-success btn-sm mr-2" data-toggle="modal" data-target="#modalGenerate"><i data-lucide="grid-3x3"></i> Generate Otomatis</button>
      <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah"><i data-lucide="plus"></i> Tambah Kursi</button>
    </div>
  </div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTable">
      <thead class="thead-light">
        <tr>
          <th>ID Kursi</th>
          <th>Bioskop &amp; Studio</th>
          <th>Jenis</th>
          <th>Baris</th>
          <th>Nomor Kursi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($kursis as $k)
          <tr>
            <td>{{ $k->id_kursi }}</td>
            <td>{{ $k->studio->bioskop->nama_bioskop }} — <strong>{{ $k->studio->nama_studio }}</strong></td>
            <td><span class="badge {{ $k->studio->jenis_studio === 'VIP/Luxe' ? 'badge-warning' : 'badge-info' }}">{{ $k->studio->jenis_studio }}</span></td>
            <td>{{ $k->baris }}</td>
            <td><strong>{{ $k->nomor_kursi }}</strong></td>
            <td class="text-nowrap"><div class="action-group">
              <button type="button" class="btn btn-sm btn-warning btn-edit-kursi"
                      data-action="{{ route('master.kursi.update', $k) }}"
                      data-studio="{{ $k->id_studio }}"
                      data-baris="{{ $k->baris }}"
                      data-nomor="{{ $k->nomor_kursi }}">
                <i data-lucide="pencil"></i> Edit
              </button>
              <form method="POST" action="{{ route('master.kursi.destroy', $k) }}" class="d-inline" data-confirm="Yakin hapus kursi {{ $k->nomor_kursi }}?">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger"><i data-lucide="trash-2"></i> Hapus</button>
              </form></div></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<!-- Single Reusable Modal Edit Kursi -->
<div class="modal fade" id="modalEditKursi" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="POST" action="" id="formEditKursi" class="modal-content">
      @csrf @method('PUT')
      <div class="modal-header">
        <h5 class="modal-title">Edit Kursi</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Studio</label>
          <select name="id_studio" id="editKursiStudio" class="form-control" required>
            @foreach($studios as $s)
              <option value="{{ $s->id_studio }}">{{ $s->bioskop->nama_bioskop }} — {{ $s->nama_studio }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Baris</label>
          <input type="text" name="baris" id="editKursiBaris" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Nomor Kursi</label>
          <input type="text" name="nomor_kursi" id="editKursiNomor" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Tambah Manual -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="POST" action="{{ route('master.kursi.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Tambah Kursi</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Studio</label>
          <select name="id_studio" class="form-control" required>
            @foreach($studios as $s)
              <option value="{{ $s->id_studio }}" @selected($selectedStudio == $s->id_studio)>{{ $s->bioskop->nama_bioskop }} — {{ $s->nama_studio }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label>Baris (Contoh: A, B, C)</label>
          <input type="text" name="baris" class="form-control" placeholder="F" required>
        </div>
        <div class="form-group">
          <label>Nomor Kursi (Contoh: F1)</label>
          <input type="text" name="nomor_kursi" class="form-control" placeholder="F1" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal Generate Otomatis -->
<div class="modal fade" id="modalGenerate" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <form method="POST" action="{{ route('master.kursi.generate') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Generate Kursi Otomatis</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Pilih Studio</label>
          <select name="id_studio" class="form-control" required>
            @foreach($studios as $s)
              <option value="{{ $s->id_studio }}">{{ $s->bioskop->nama_bioskop }} — {{ $s->nama_studio }} ({{ $s->jenis_studio }})</option>
            @endforeach
          </select>
        </div>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label>Jumlah Baris (A..Z)</label>
            <input type="number" name="jumlah_baris" value="5" min="1" max="12" class="form-control" required>
          </div>
          <div class="form-group col-md-6">
            <label>Kursi per Baris</label>
            <input type="number" name="kursi_per_baris" value="8" min="1" max="16" class="form-control" required>
          </div>
        </div>
        <small class="text-muted">Kursi yang sudah ada tidak akan diduplikasi, dan kapasitas studio otomatis disinkronkan.</small>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-success">Generate Kursi</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  $(document).on('click', '.btn-edit-kursi', function () {
    var btn = $(this);
    $('#formEditKursi').attr('action', btn.data('action'));
    $('#editKursiStudio').val(btn.data('studio'));
    $('#editKursiBaris').val(btn.data('baris'));
    $('#editKursiNomor').val(btn.data('nomor'));
    $('#modalEditKursi').modal('show');
  });
</script>
@endpush