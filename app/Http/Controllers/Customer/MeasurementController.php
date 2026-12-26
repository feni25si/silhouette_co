<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MeasurementController extends Controller
{
    // Menampilkan profil ukuran milik pelanggan yang login
    public function index()
    {
        $profiles = auth()->user()
            ->measurementProfiles()
            ->latest()
            ->get();

        return view('customer.ukuran.index', compact('profiles'));
    }

    // Form tambah profil ukuran
    public function create()
    {
        return view('customer.ukuran.create');
    }

    // Menyimpan profil ukuran
    public function store(Request $request)
    {
        $validated = $request->validate([
            'profile_name' => 'required|string|max:255',
            'owner' => 'required|string|max:255',

            'lingkar_dada' => 'nullable|numeric|min:0',
            'lingkar_pinggang' => 'nullable|numeric|min:0',
            'lingkar_pinggul' => 'nullable|numeric|min:0',
            'tinggi_pinggul' => 'nullable|numeric|min:0',
            'lebar_bahu' => 'nullable|numeric|min:0',
            'panjang_badan' => 'nullable|numeric|min:0',
            'panjang_muka' => 'nullable|numeric|min:0',
            'panjang_punggung' => 'nullable|numeric|min:0',
            'panjang_dress' => 'nullable|numeric|min:0',
            'panjang_bawahan' => 'nullable|numeric|min:0',
            'lingkar_pisak' => 'nullable|numeric|min:0',
            'lingkar_paha' => 'nullable|numeric|min:0',
            'lingkar_bawah_celana' => 'nullable|numeric|min:0',
            'lingkar_ketiak' => 'nullable|numeric|min:0',
            'panjang_lengan' => 'nullable|numeric|min:0',
            'lingkar_lengan_atas' => 'nullable|numeric|min:0',
            'lingkar_pergelangan_tangan' => 'nullable|numeric|min:0',
            'tinggi_puncak_dada' => 'nullable|numeric|min:0',
            'jarak_puncak_dada' => 'nullable|numeric|min:0',
            'lingkar_leher' => 'nullable|numeric|min:0',
        ]);

        auth()->user()
            ->measurementProfiles()
            ->create($validated);

        return redirect()
            ->route('customer.ukuran.index')
            ->with('success', 'Profil ukuran berhasil disimpan!');
    }

    // Menampilkan detail profil ukuran
    public function show($id)
    {
        $profile = auth()->user()
            ->measurementProfiles()
            ->findOrFail($id);

        return view('customer.ukuran.show', compact('profile'));
    }

    // Menampilkan form edit profil ukuran
    public function edit($id)
    {
        $profile = auth()->user()
            ->measurementProfiles()
            ->findOrFail($id);

        return view('customer.ukuran.edit', compact('profile'));
    }

    // Memperbarui profil ukuran
    public function update(Request $request, $id)
    {
        $profile = auth()->user()
            ->measurementProfiles()
            ->findOrFail($id);

        $validated = $request->validate([
            'profile_name' => 'required|string|max:255',
            'owner' => 'required|string|max:255',

            'lingkar_dada' => 'nullable|numeric|min:0',
            'lingkar_pinggang' => 'nullable|numeric|min:0',
            'lingkar_pinggul' => 'nullable|numeric|min:0',
            'tinggi_pinggul' => 'nullable|numeric|min:0',
            'lebar_bahu' => 'nullable|numeric|min:0',
            'panjang_badan' => 'nullable|numeric|min:0',
            'panjang_muka' => 'nullable|numeric|min:0',
            'panjang_punggung' => 'nullable|numeric|min:0',
            'panjang_dress' => 'nullable|numeric|min:0',
            'panjang_bawahan' => 'nullable|numeric|min:0',
            'lingkar_pisak' => 'nullable|numeric|min:0',
            'lingkar_paha' => 'nullable|numeric|min:0',
            'lingkar_bawah_celana' => 'nullable|numeric|min:0',
            'lingkar_ketiak' => 'nullable|numeric|min:0',
            'panjang_lengan' => 'nullable|numeric|min:0',
            'lingkar_lengan_atas' => 'nullable|numeric|min:0',
            'lingkar_pergelangan_tangan' => 'nullable|numeric|min:0',
            'tinggi_puncak_dada' => 'nullable|numeric|min:0',
            'jarak_puncak_dada' => 'nullable|numeric|min:0',
            'lingkar_leher' => 'nullable|numeric|min:0',
        ]);

        $profile->update($validated);

        return redirect()
            ->route('customer.ukuran.show', $profile->id)
            ->with('success', 'Profil ukuran berhasil diperbarui!');
    }
}
