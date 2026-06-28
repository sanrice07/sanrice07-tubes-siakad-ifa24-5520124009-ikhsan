@extends('layouts.template')

@section('content')
  <div class="container mt-3">
    <h1>Halaman Dosen</h1>
    @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
    @endif
    <div class="card p-3">
        <div class="card-header d-flex justify-content-between align-items-center">
          <a href="{{ route('form-add-dosen') }}" class="btn btn-primary btn-sm">Tambah Data Dosen</a>

          <form class="d-flex align-items-center gap-2">
              <div class="input-group input-group-sm" width="250px">
                  <input name="keyword" type="text" class="form-control" placeholder="Cari data">
                  <button class="btn btn-sm btn-success" type="submit">Cari</button>
              </div>
          </form>

      </div>
    
    <table class="table table-hover table-bordered table-striped">
  <thead>
    <tr>
      <th scope="col" class="text-center">NO</th>
      <th scope="col" class="text-center">NIDN</th>
      <th scope="col" class="text-center">Nama Dosen</th>
      <th scope="col" class="text-center">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($dataDosen as $item)
        <tr>
            <td scope="row" class="text-center">{{ $loop->iteration }}</td>
            <td>{{ $item->nidn }}</td>
            <td>{{ $item->nama }}</td>
            <td class="text-center">
                <a href="{{ route('detail-dosen', ['id' => $item->nidn]) }}" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i>
                  Detail</a>
                <a href="{{ route('edit-dosen', ['id' => $item->nidn]) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i>
                  Edit</a>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#hapus{{ $item->nidn }}">
                  Hapus
                </button>
            </td>
        </tr>
        <div class="modal fade" id="hapus{{ $item->nidn }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog">
              <form action="{{ route('delete-dosen', ['id' => $item->nidn]) }}" method="POST">
                  @csrf
                  @method('delete')
                  <div class="modal-content">
                      <div class="modal-header">
                          <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus Data Dosen</h1>
                          <button type="button" class="btn-close" data-bs-dismiss="modal"
                              aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                          Dosen dengan nama <strong>{{ $item->nama }} akan dihapus</strong>, apakah
                          anda
                          yakin?
                      </div>
                      <div class="modal-footer">
                          <button type="button" class="btn btn-secondary"
                              data-bs-dismiss="modal">Batal</button>
                          <button type="submit" class="btn btn-primary">Hapus Dosen</button>
                      </div>
                  </div>
              </form>
          </div>
      </div>
    @endforeach
    

  </tbody>
</table>
    </div>
  </div>

@endsection

