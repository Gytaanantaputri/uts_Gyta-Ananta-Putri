@extends('layouts.app')
@section('title', 'Data Santri')

@section('content')
<div class="container">
    <h4 class="mb-3">Data Santri</h4>

    <a href="{{ route('santri.create') }}" class="btn btn-primary mb-3">Tambah Santri</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Tanggal Lahir</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th>Prodi Pesantri</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($santri as $s)
            <tr>
                <td>{{ $s->santri_id }}</td>
                <td>{{ $s->nama }}</td>
                <td>{{ $s->tanggal_lahir }}</td>
                <td>{{ $s->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                <td>{{ $s->alamat }}</td>
                <td>{{ $s->no_hp }}</td>
                <td>{{ $s->prodi_pesantri }}</td>
                <td>
                    <a href="{{ route('santri.edit', $s->santri_id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('santri.destroy', $s->santri_id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection