<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

use Inertia\Inertia;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa = User::where('role', 'mahasiswa')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%")
                    ->orWhere('kelas', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return Inertia::render('Mahasiswa/Index', [
            'mahasiswa' => $mahasiswa,
            'filters' => $request->only('search'),
        ]);
    }

    public function create()
    {
        return Inertia::render('Mahasiswa/Form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'nim' => 'required|string|unique:users',
            'kelas' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto-mahasiswa', 'public');
        }

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'mahasiswa',
            'nim' => $validated['nim'],
            'kelas' => $validated['kelas'],
            'foto' => $validated['foto'] ?? null,
        ]);

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa ditambahkan.');
    }

    public function edit(User $mahasiswa)
    {
        return Inertia::render('Mahasiswa/Form', [
            'mahasiswa' => $mahasiswa,
        ]);
    }

    public function update(Request $request, User $mahasiswa)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$mahasiswa->id,
            'nim' => 'required|string|unique:users,nim,'.$mahasiswa->id,
            'kelas' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'string|min:8';
        }

        $validated = $request->validate($rules);

        if ($request->hasFile('foto')) {
            if ($mahasiswa->foto) {
                Storage::disk('public')->delete($mahasiswa->foto);
            }
            $validated['foto'] = $request->file('foto')->store('foto-mahasiswa', 'public');
        } else {
            unset($validated['foto']);
        }

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.index')->with('success', 'Data diperbarui.');
    }

    public function destroy(User $mahasiswa)
    {
        if ($mahasiswa->foto) {
            Storage::disk('public')->delete($mahasiswa->foto);
        }
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data dihapus.');
    }

    
}

