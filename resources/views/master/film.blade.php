@extends('layouts.admin')
@section('title', 'Film')
@section('page_title', 'Film')
@section('breadcrumb')
  <li class="breadcrumb-item">Kelola Data</li>
  <li class="breadcrumb-item active">Film</li>
@endsection

@section('content')
<div class="card mb-4">
  <div class="card-header py-3 d-flex flex-wrap align-items-center justify-content-between">
    <div class="d-flex align-items-center">
      <h6 class="m-0 font-weight-bold text-primary mr-3">Daftar Film</h6>
      <ul class="nav nav-pills nav-pills-sm" id="filmViewTab" role="tablist">
        <li class="nav-item">
          <a class="nav-link active py-1 px-3 small" id="tab-galeri" data-toggle="pill" href="#pane-galeri" role="tab">
            <i data-lucide="layout-grid" style="width:13px;height:13px;" class="mr-1"></i> Galeri Poster
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link py-1 px-3 small" id="tab-tabel" data-toggle="pill" href="#pane-tabel" role="tab">
            <i data-lucide="table-2" style="width:13px;height:13px;" class="mr-1"></i> Tabel Data
          </a>
        </li>
      </ul>
    </div>
    <button type="button" class="btn btn-primary btn-sm mt-2 mt-sm-0" data-toggle="modal" data-target="#modalTambah">
      <i data-lucide="plus"></i> Tambah Film
    </button>
  </div>

  <div class="card-body">
    <div class="tab-content" id="filmViewTabContent">
      <!-- TAB 1: GALERI POSTER BESAR (Nyaman dilihat!) -->
      <div class="tab-pane fade show active" id="pane-galeri" role="tabpanel">
        <div class="row">
          @foreach($films as $f)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
              <div class="card h-100 shadow-sm film-gallery-card border">
                <div class="position-relative js-poster-preview" style="overflow:hidden; cursor:pointer;"
                     data-src="{{ $f->posterSrc() }}"
                     data-title="{{ $f->judul_film }}"
                     data-meta="{{ $f->genre->nama_genre }} • {{ $f->durasi }} Menit • Rating {{ $f->rating_usia }}"
                     data-synopsis="{{ $f->sinopsis }}">
                  @if($f->posterSrc())
                    <img src="{{ $f->posterSrc() }}" alt="{{ $f->judul_film }}" class="poster-card-img">
                  @else
                    <div class="d-flex align-items-center justify-content-center bg-light text-muted" style="aspect-ratio:2/3;">
                      <span>No Poster</span>
                    </div>
                  @endif
                  <span class="badge badge-primary position-absolute" style="top:10px; right:10px; font-size:0.75rem; padding:5px 8px;">{{ $f->rating_usia }}</span>
                  <span class="badge badge-dark position-absolute" style="bottom:10px; left:10px; opacity:0.85;">{{ $f->genre->nama_genre }}</span>
                </div>
                <div class="card-body d-flex flex-column p-3">
                  <h6 class="font-weight-bold text-gray-900 mb-1">{{ $f->judul_film }}</h6>
                  <small class="text-muted mb-2">{{ $f->durasi }} Menit &bull; ID #{{ $f->id_film }}</small>
                  <p class="small text-muted flex-grow-1 mb-3">{{ \Illuminate\Support\Str::limit($f->sinopsis, 90) }}</p>
                  <div class="action-group">
                    <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit{{ $f->id_film }}"><i data-lucide="pencil"></i> Edit</button>
                    <form method="POST" action="{{ route('master.film.destroy', $f) }}" class="d-inline" data-confirm="Yakin hapus film {{ $f->judul_film }}?">
                      @csrf @method('DELETE')
                      <button class="btn btn-sm btn-danger"><i data-lucide="trash-2"></i> Hapus</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <!-- TAB 2: TABEL DATATABLES (Poster Besar 96x138 + Klik Zoom) -->
      <div class="tab-pane fade" id="pane-tabel" role="tabpanel">
        <div class="table-responsive">
          <table class="table align-items-center table-flush table-hover" id="dataTable">
            <thead class="thead-light">
              <tr>
                <th>ID</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Genre</th>
                <th>Durasi</th>
                <th>Rating</th>
                <th>Sinopsis</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($films as $f)
                <tr>
                  <td>{{ $f->id_film }}</td>
                  <td>
                    @if($f->posterSrc())
                      <img src="{{ $f->posterSrc() }}" alt="{{ $f->judul_film }}" class="poster-thumb js-poster-preview" title="Klik untuk perbesar poster"
                           data-src="{{ $f->posterSrc() }}"
                           data-title="{{ $f->judul_film }}"
                           data-meta="{{ $f->genre->nama_genre }} • {{ $f->durasi }} Menit • Rating {{ $f->rating_usia }}"
                           data-synopsis="{{ $f->sinopsis }}">
                    @else
                      <span class="badge badge-secondary">No Poster</span>
                    @endif
                  </td>
                  <td><strong>{{ $f->judul_film }}</strong></td>
                  <td><span class="badge badge-info">{{ $f->genre->nama_genre }}</span></td>
                  <td class="text-nowrap">{{ $f->durasi }} Menit</td>
                  <td><span class="badge badge-primary">{{ $f->rating_usia }}</span></td>
                  <td style="max-width:240px;"><small>{{ \Illuminate\Support\Str::limit($f->sinopsis, 95) }}</small></td>
                  <td class="text-nowrap">
                    <div class="action-group">
                      <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit{{ $f->id_film }}"><i data-lucide="pencil"></i> Edit</button>
                      <form method="POST" action="{{ route('master.film.destroy', $f) }}" class="d-inline" data-confirm="Yakin hapus film {{ $f->judul_film }}?">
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
    </div>
  </div>
</div>

<!-- Modals Edit (di luar tab agar selalu bisa dibuka dari Galeri maupun Tabel) -->
@foreach($films as $f)
  <div class="modal fade" id="modalEdit{{ $f->id_film }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
      <form method="POST" action="{{ route('master.film.update', $f) }}" enctype="multipart/form-data" class="modal-content">
        @csrf @method('PUT')
        <div class="modal-header">
          <h5 class="modal-title">Edit Film</h5>
          <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
        </div>
        <div class="modal-body">
          <div class="form-row">
            <div class="form-group col-md-8">
              <label>Judul Film</label>
              <input type="text" name="judul_film" value="{{ $f->judul_film }}" class="form-control" required>
            </div>
            <div class="form-group col-md-4">
              <label>Genre</label>
              <select name="id_genre" class="form-control" required>
                @foreach($genres as $g)
                  <option value="{{ $g->id_genre }}" @selected($f->id_genre == $g->id_genre)>{{ $g->nama_genre }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-4">
              <label>Durasi (Menit)</label>
              <input type="number" name="durasi" value="{{ $f->durasi }}" min="30" max="360" class="form-control" required>
            </div>
            <div class="form-group col-md-4">
              <label>Rating Usia</label>
              <select name="rating_usia" class="form-control" required>
                @foreach(['SU', 'R13+', 'D17+', '21+'] as $r)
                  <option value="{{ $r }}" @selected($f->rating_usia === $r)>{{ $r }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group col-md-4">
              <label>Upload Poster Baru (Opsional)</label>
              <input type="file" name="poster_file" accept="image/*" class="form-control-file">
            </div>
          </div>
          <div class="form-group">
            <label>Atau URL Poster (Opsional)</label>
            <input type="url" name="poster_url" value="{{ str_starts_with((string)$f->poster, 'http') ? $f->poster : '' }}" class="form-control">
          </div>
          <div class="form-group">
            <label>Sinopsis</label>
            <textarea name="sinopsis" class="form-control" rows="3" required>{{ $f->sinopsis }}</textarea>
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

<!-- Modal Tambah Film -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <form method="POST" action="{{ route('master.film.store') }}" enctype="multipart/form-data" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Tambah Film</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-row">
          <div class="form-group col-md-8">
            <label>Judul Film</label>
            <input type="text" name="judul_film" class="form-control" required>
          </div>
          <div class="form-group col-md-4">
            <label>Genre</label>
            <select name="id_genre" class="form-control" required>
              @foreach($genres as $g)
                <option value="{{ $g->id_genre }}">{{ $g->nama_genre }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group col-md-4">
            <label>Durasi (Menit)</label>
            <input type="number" name="durasi" value="120" min="30" max="360" class="form-control" required>
          </div>
          <div class="form-group col-md-4">
            <label>Rating Usia</label>
            <select name="rating_usia" class="form-control" required>
              <option value="SU">SU</option>
              <option value="R13+" selected>R13+</option>
              <option value="D17+">D17+</option>
              <option value="21+">21+</option>
            </select>
          </div>
          <div class="form-group col-md-4">
            <label>Upload Poster (Opsional)</label>
            <input type="file" name="poster_file" accept="image/*" class="form-control-file">
          </div>
        </div>
        <div class="form-group">
          <label>Atau URL Poster (Opsional)</label>
          <input type="url" name="poster_url" class="form-control" placeholder="https://...">
        </div>
        <div class="form-group">
          <label>Sinopsis</label>
          <textarea name="sinopsis" class="form-control" rows="3" required></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
    </form>
  </div>
</div>

<!-- Lightbox Modal Preview Poster Besar -->
<div class="modal fade" id="modalPosterPreview" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold" id="previewFilmTitle">Detail Film</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="row align-items-center">
          <div class="col-md-5 text-center mb-3 mb-md-0">
            <img id="previewFilmPoster" src="" alt="Poster" class="img-fluid rounded shadow" style="max-height:420px; width:100%; object-fit:cover;">
          </div>
          <div class="col-md-7">
            <p class="badge badge-info mb-2" id="previewFilmMeta"></p>
            <h4 class="font-weight-bold text-gray-900" id="previewFilmHeading"></h4>
            <p class="text-muted mt-3" id="previewFilmSynopsis" style="line-height:1.65;"></p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  function openPosterPreview(src, title, meta, synopsis) {
    var img = document.getElementById('previewFilmPoster');
    if (src) {
      img.src = src;
      img.classList.remove('d-none');
    } else {
      img.classList.add('d-none');
    }
    document.getElementById('previewFilmTitle').textContent = title || 'Detail Film';
    document.getElementById('previewFilmHeading').textContent = title || '-';
    document.getElementById('previewFilmMeta').textContent = meta || '';
    document.getElementById('previewFilmSynopsis').textContent = synopsis || '';
    $('#modalPosterPreview').modal('show');
  }
  $(document).on('click', '.js-poster-preview', function () {
    var el = this;
    openPosterPreview(el.dataset.src || '', el.dataset.title || '', el.dataset.meta || '', el.dataset.synopsis || '');
  });
</script>
@endpush