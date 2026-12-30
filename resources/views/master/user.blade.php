@extends('layouts.admin')
@section('title', 'User')
@section('page_title', 'User')
@section('breadcrumb')
  <li class="breadcrumb-item">Kelola Data</li>
  <li class="breadcrumb-item active">User</li>
@endsection

@section('content')
<div class="card mb-4">
  <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
    <h6 class="m-0 font-weight-bold text-primary">Daftar User</h6>
    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modalTambah"><i data-lucide="plus"></i> Tambah User</button>
  </div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTable">
      <thead class="thead-light">
        <tr>
          <th>ID User</th>
          <th>Nama</th>
          <th>Username</th>
          <th>Role</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $u)
          <tr>
            <td>{{ $u->id_user }}</td>
            <td><strong>{{ $u->nama }}</strong></td>
            <td><code>{{ $u->username }}</code></td>
            <td><span class="badge {{ $u->role === 'Admin' ? 'badge-primary' : 'badge-info' }}">{{ $u->role }}</span></td>
            <td class="text-nowrap"><div class="action-group">
              <button type="button" class="btn btn-sm btn-warning" data-toggle="modal" data-target="#modalEdit{{ $u->id_user }}"><i data-lucide="pencil"></i> Edit</button>
              @if(auth()->user()->id_user !== $u->id_user)
                <form method="POST" action="{{ route('master.user.destroy', $u) }}" class="d-inline" data-confirm="Yakin hapus user {{ $u->username }}?">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-danger"><i data-lucide="trash-2"></i> Hapus</button>
                </form>
              @endif</div></td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

@foreach($users as $u)
  <div class="modal fade" id="modalEdit{{ $u->id_user }}" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
              <form method="POST" action="{{ route('master.user.update', $u) }}" class="modal-content">
                @csrf @method('PUT')
                <div class="modal-header">
                  <h5 class="modal-title">Edit User</h5>
                  <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                  <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ $u->nama }}" class="form-control" required>
                  </div>
                  <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" value="{{ $u->username }}" class="form-control" required>
                  </div>
                  <div class="form-group">
                    <label>Password Baru (Kosongkan jika tidak ingin ganti)</label>
                    <input type="password" name="password" class="form-control" minlength="6" placeholder="Min. 6 karakter">
                  </div>
                  <div class="form-group">
                    <label>Role</label>
                    <select name="role" class="form-control" required>
                      <option value="Admin" @selected($u->role === 'Admin')>Admin</option>
                      <option value="Operator" @selected($u->role === 'Operator')>Operator</option>
                    </select>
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
    <form method="POST" action="{{ route('master.user.store') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Tambah User</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="form-group">
          <label>Nama Lengkap</label>
          <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" class="form-control" minlength="6" required>
        </div>
        <div class="form-group">
          <label>Role</label>
          <select name="role" class="form-control" required>
            <option value="Admin">Admin</option>
            <option value="Operator">Operator</option>
          </select>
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