@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Data Peminjaman</h3>

    <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Mahasiswa</label>
            <select name="mahasiswa_id" class="form-control" required>
                <option value="">-- Pilih Mahasiswa --</option>
                @foreach ($mahasiswa as $mhs)
                    <option value="{{ $mhs->id }}" {{ $mhs->id == $peminjaman->mahasiswa_id ? 'selected' : '' }}>
                        {{ $mhs->nama }} ({{ $mhs->nim }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Alat</label>
            <select name="alat_id" class="form-control" required>
                <option value="">-- Pilih Alat --</option>
                @foreach ($alat as $a)
                    <option value="{{ $a->id }}" {{ $a->id == $peminjaman->alat_id ? 'selected' : '' }}>
                        {{ $a->nama }} ({{ $a->jenis }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="{{ $peminjaman->tanggal_pinjam }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" value="{{ $peminjaman->tanggal_kembali }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="dipinjam" {{ $peminjaman->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="dikembalikan" {{ $peminjaman->status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Ganti Bukti Dokumen (PDF/JPG/PNG)</label>
            <input type="file" name="bukti_dokumen" class="form-control">
            @if ($peminjaman->bukti_dokumen)
                <div class="mt-2">
                    <a href="{{ asset('storage/'.$peminjaman->bukti_dokumen) }}" target="_blank">Lihat Dokumen Sebelumnya</a>
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
