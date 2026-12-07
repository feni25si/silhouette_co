
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CatalogController extends Controller
{
    // Menampilkan semua katalog
    public function index()
    {
        $catalogs = Catalog::latest()->get();

        return view('Admin.catalogs.index', compact('catalogs'));
    }

    // Menampilkan form tambah katalog
    public function create()
    {
        return view('Admin.catalogs.create');
    }

    // Menyimpan katalog baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'service_type' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('catalogs', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        Catalog::create($validated);

        return redirect()
            ->route('admin.catalogs.index')
            ->with('success', 'Katalog berhasil ditambahkan!');
    }

    // Menampilkan detail katalog
    public function show(Catalog $catalog)
    {
        return view('Admin.catalogs.show', compact('catalog'));
    }

    // Menampilkan form edit katalog
    public function edit(Catalog $catalog)
    {
        return view('Admin.catalogs.edit', compact('catalog'));
    }

    // Memperbarui katalog
    public function update(Request $request, Catalog $catalog)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'service_type' => 'nullable|string|max:100',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($catalog->image) {
                Storage::disk('public')->delete($catalog->image);
            }

            $validated['image'] = $request->file('image')
                ->store('catalogs', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $catalog->update($validated);

        return redirect()
            ->route('admin.catalogs.index')
            ->with('success', 'Katalog berhasil diperbarui!');
    }

    // Menghapus katalog
    public function destroy(Catalog $catalog)
    {
        if ($catalog->image) {
            Storage::disk('public')->delete($catalog->image);
        }

        $catalog->delete();

        return redirect()
            ->route('admin.catalogs.index')
            ->with('success', 'Katalog berhasil dihapus!');
    }
}
