@extends('layouts.app')
@section('title', 'Jadwal Perkuliahan')
@section('content')
<div class="card">
    <div class="card-header"><h5>Jadwal Perkuliahan</h5></div>
    <div class="card-body">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr><th>No</th><th>Mata Kuliah</th><th>Dosen</th><th>Kelas</th><th>Hari</th><th>Jam</th></tr>
            </thead>
            <tbody>
                @foreach($jadwal as $i => $j)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $j->matakuliah->nama_matakuliah }}</td>
                    <td>{{ $j->dosen->nama }}</td>
                    <td>{{ $j->kelas }}</td>
                    <td>{{ $j->hari }}</td>
                    <td>{{ $j->jam }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection