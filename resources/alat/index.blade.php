@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ route('alat.create') }}" class="btn btn-primary mb-3">+ Tambah Alat</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($alat as $a)
                <tr>
                    <td>{{ $a->nama }}</td>
                    <td>{{ $a->jenis }}</td>
                    <td>{{ $a->jumlah }}</td>
                    <td>
                        @if($a->gambar)
                            <img src="{{ asset('storage/'.$a->gambar) }}" width="50">
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('alat.edit', $a->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('alat.destroy', $a->id) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Yakin hapus?')" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
