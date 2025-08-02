<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;
use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with('user', 'alat')
            ->when($request->search, function ($query, $search) {
                $query->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhereHas('alat', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        return Inertia::render('Peminjaman/Index', [
            'peminjaman' => $peminjaman,
            'filters' => $request->only('search', 'status'),
        ]);
    }

    public function create($alat_id = null)
    {
        $alats = Alat::all();

        return Inertia::render('Peminjaman/Create', [
            'alats' => $alats,
            'selected_alat_id' => $alat_id
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required|exists:alats,id',
            'jumlah' => 'required|integer|min:1',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
            'keperluan' => 'required|string',
            'lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        $alat = Alat::findOrFail($request->alat_id);
        if ($alat->stok < $request->jumlah) {
            return redirect()->back()->with('error', 'Stok alat tidak mencukupi.');
        }

        $filePath = $request->hasFile('lampiran')
            ? $request->file('lampiran')->store('lampiran')
            : null;

        Peminjaman::create([
            'alat_id' => $request->alat_id,
            'jumlah' => $request->jumlah,
            'mahasiswa_id' => auth()->user()->id, // pakai mahasiswa_id sekarang
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'keperluan' => $request->keperluan,
            'lampiran' => $filePath,
            'status' => 'menunggu'
        ]);

        return redirect()->route('dashboard')->with('success', 'Peminjaman berhasil diajukan. Silahkan tunggu konfirmasi dari admin.');
    }

    public function edit(Peminjaman $peminjaman)
    {
        $users = User::where('role', 'mahasiswa')->get();
        $alat = Alat::all();

        return view('peminjaman.edit', compact('peminjaman', 'users', 'alat'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'mahasiswa_id' => $request->mahasiswa_id,
            'alat_id' => 'required',
            'tgl_pinjam' => 'required|date',
            'tgl_kembali' => 'required|date|after_or_equal:tgl_pinjam',
            'status' => 'required|in:menunggu,disetujui,ditolak,selesai',
            'lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('lampiran')) {
            if ($peminjaman->lampiran)
                Storage::disk('public')->delete($peminjaman->lampiran);

            $peminjaman->lampiran = $request->file('lampiran')->store('lampiran', 'public');
        }

        $peminjaman->update([
            'mahasiswa_id' => $request->mahasiswa_id,
            'alat_id' => $request->alat_id,
            'tgl_pinjam' => $request->tgl_pinjam,
            'tgl_kembali' => $request->tgl_kembali,
            'status' => $request->status,
            'lampiran' => $peminjaman->lampiran
        ]);

        return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        if ($peminjaman->lampiran)
            Storage::disk('public')->delete($peminjaman->lampiran);

        $peminjaman->delete();

        return redirect()->back()->with('success', 'Data peminjaman dihapus.');
    }

    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak'
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        if ($request->status == 'disetujui' && $peminjaman->status == 'menunggu') {
            $alat = Alat::findOrFail($peminjaman->alat_id);
            if ($alat->stok < $peminjaman->jumlah) {
                return redirect()->back()->with('error', 'Stok alat tidak mencukupi untuk menyetujui peminjaman ini.');
            }

            $alat->stok -= $peminjaman->jumlah; // pakai stok
            $alat->save();
        }

        $peminjaman->status = $request->status;
        $peminjaman->save();

        return redirect()->back()->with('success', 'Status peminjaman diperbarui.');
    }

    public function riwayat()
    {
        $peminjaman = Peminjaman::with('alat')
            ->where('mahasiswa_id', auth()->id()) // pakai mahasiswa_id
            ->latest()
            ->get();

        return Inertia::render('Mahasiswa/PeminjamanList', [
            'peminjaman' => $peminjaman
        ]);
    }
}
