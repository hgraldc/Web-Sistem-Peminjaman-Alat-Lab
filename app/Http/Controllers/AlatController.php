<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Inertia\Inertia;

class AlatController extends Controller
{
    public function index(Request $request)
    {
        $alat = Alat::query()
            ->when($request->search, function ($query, $search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('jenis', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return Inertia::render('Alat/Index', [
            'alat' => $alat,
            'filters' => $request->only('search'),
        ]);
    }

    public function create()
    {
        return Inertia::render('Alat/Form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'jenis' => 'required',
            'jumlah' => 'required|integer',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('gambar-alat', 'public');
        }

        Alat::create($validated);

        return redirect()->route('alat.index')->with('success', 'Alat berhasil ditambahkan.');
    }

    public function edit(Alat $alat)
    {
        return Inertia::render('Alat/Form', [
            'alat' => $alat,
        ]);
    }

    public function update(Request $request, Alat $alat)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'jenis' => 'required',
            'jumlah' => 'required|integer',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('gambar')) {
            if ($alat->gambar) {
                Storage::disk('public')->delete($alat->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('gambar-alat', 'public');
        } else {
            unset($validated['gambar']); // Don't update gambar if no new file is uploaded
        }

        $alat->update($validated);

        return redirect()->route('alat.index')->with('success', 'Data alat diperbarui.');
    }

    public function destroy(Alat $alat)
    {
        if ($alat->gambar) {
            Storage::disk('public')->delete($alat->gambar);
        }
        $alat->delete();
        return redirect()->route('alat.index')->with('success', 'Alat dihapus.');
    }
}