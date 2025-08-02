@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Peminjaman Alat</h3>

    <form action="{{ route('peminjaman.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Mahasiswa</label>
            <select name="mahasiswa_id" class="form-control" required>
                <option value="">-- Pilih Mahasiswa --</option>
                @foreach ($mahasiswa as $mhs)
                    <option value="{{ $mhs->id }}">{{ $mhs->nama }} ({{ $mhs->nim }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Alat</label>
            <select name="alat_id" class="form-control" required>
                <option value="">-- Pilih Alat --</option>
                @foreach ($alat as $a)
                    <option value="{{ $a->id }}">{{ $a->nama }} ({{ $a->jenis }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Kembali (opsional)</label>
            <input type="date" name="tanggal_kembali" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="dipinjam" selected>Dipinjam</option>
                <option value="dikembalikan">Dikembalikan</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Bukti Dokumen (PDF/JPG/PNG)</label>
            <input type="file" name="bukti_dokumen" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
