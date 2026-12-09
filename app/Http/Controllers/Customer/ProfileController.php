<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // Menampilkan profil pelanggan
    public function index(Request $request)
    {
        $user = $request->user();

        return view('customer.profile', compact('user'));
    }

    // Menyimpan perubahan profil
    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:1000',
        ]);

        $user->update($validated);

        return redirect()
            ->route('customer.profile')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
