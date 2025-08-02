@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Data Alat</h3>

    <form action="{{ route('alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Alat</label>
            <input type="text" name="nama" value="{{ $alat->nama }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jenis Alat</label>
            <input type="text" name="jenis" value="{{ $alat->jenis }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" value="{{ $alat->jumlah }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3">{{ $alat->deskripsi }}</textarea>
        </div>

        <div class="mb-3">
            <label>Gambar Alat (jika ingin mengganti)</label>
            <input type="file" name="gambar" class="form-control">
            @if ($alat->gambar)
                <div class="mt-2">
                    <img src="{{ asset('storage/'.$alat->gambar) }}" width="80">
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('alat.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
