@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Mahasiswa</h3>
    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ $mahasiswa->nama }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>NIM</label>
            <input type="text" name="nim" value="{{ $mahasiswa->nim }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kelas</label>
            <input type="text" name="kelas" value="{{ $mahasiswa->kelas }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Ganti Foto (jika perlu)</label>
            <input type="file" name="foto" class="form-control">
            @if ($mahasiswa->foto)
                <div class="mt-2">
                    <img src="{{ asset('storage/'.$mahasiswa->foto) }}" width="80">
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
