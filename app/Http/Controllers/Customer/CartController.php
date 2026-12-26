<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
    // Menampilkan keranjang
    public function index()
    {
        $cart = auth()->user()->cart()
            ->with([
                'items.catalog.measurements',
                'items.color',
                'items.sizeChart'
            ])
            ->first();

        return view('cart.index', compact('cart'));
    }

    // Menambahkan produk ke keranjang
    public function store(Request $request)
    {
        $request->validate([
            'catalog_id' => ['required', 'exists:catalogs,id'],
            'catalog_color_id' => ['nullable', 'exists:catalog_colors,id'],
            'size_type' => ['required', 'in:standard,custom'],
            'catalog_size_chart_id' => [
                'nullable',
                'required_if:size_type,standard',
                'exists:catalog_size_charts,id',
            ],
            'custom_measurements' => [
                'nullable',
                'required_if:size_type,custom',
                'array',
                'min:1',
            ],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        // Ambil produk beserta pilihan warna dan ukuran
        $catalog = Catalog::with(['colors', 'sizeCharts', 'measurements'])
            ->where('is_active', true)
            ->findOrFail($request->catalog_id);

        // Hanya produk Ready Design yang bisa masuk keranjang
        abort_unless($catalog->service_type === 'ready_design', 403);

        // Validasi warna produk
        if ($request->filled('catalog_color_id')) {
            abort_unless(
                $catalog->colors->contains('id', $request->catalog_color_id),
                422
            );
        } elseif ($catalog->colors->isNotEmpty()) {
            return back()->withErrors([
                'catalog_color_id' => 'Silakan pilih warna produk.'
            ])->withInput();
        }

        $sizeChartId = null;
        $customMeasurements = null;

        // Validasi ukuran standar
        if ($request->size_type === 'standard') {
            if ($catalog->sizeCharts->isEmpty()) {
                return back()->withErrors([
                    'size_type' => 'Ukuran standar belum tersedia.'
                ])->withInput();
            }

            abort_unless(
                $catalog->sizeCharts->contains(
                    'id',
                    $request->catalog_size_chart_id
                ),
                422
            );

            $sizeChartId = $request->catalog_size_chart_id;
        }

        // Validasi ukuran sendiri berdasarkan data produk
        if ($request->size_type === 'custom') {

            $measurements = $catalog->measurements
                ->sortBy('sort_order');

            if ($measurements->isEmpty()) {
                return back()->withErrors([
                    'size_type' => 'Pengukuran khusus belum tersedia untuk produk ini.'
                ])->withInput();
            }

            $allowedNames = $measurements
                ->pluck('measurement_name')
                ->values()
                ->all();

            // Aturan hanya menerima nama pengukuran yang terdaftar
            $measurementRules = [
                'custom_measurements' => [
                    'required',
                    'array:' . implode(',', $allowedNames),
                    'min:1',
                ],
            ];

            // Buat validasi untuk setiap bagian tubuh
            foreach ($measurements as $measurement) {
                $field = 'custom_measurements.' . $measurement->measurement_name;

                $measurementRules[$field] = $measurement->is_required
                    ? ['required', 'numeric', 'min:1', 'max:500']
                    : ['nullable', 'numeric', 'min:1', 'max:500'];
            }

            $validated = Validator::make(
                $request->all(),
                $measurementRules,
                [
                    'custom_measurements.required' =>
                        'Silakan lengkapi ukuran tubuh.',
                    'custom_measurements.array' =>
                        'Format ukuran tubuh tidak valid.',
                    'custom_measurements.*.required' =>
                        'Bagian ukuran ini wajib diisi.',
                    'custom_measurements.*.numeric' =>
                        'Ukuran harus berupa angka.',
                    'custom_measurements.*.min' =>
                        'Ukuran minimal 1 cm.',
                    'custom_measurements.*.max' =>
                        'Ukuran maksimal 500 cm.',
                ]
            )->validate();

            $customMeasurements = $validated['custom_measurements'];
        }

        // Gunakan harga promo jika sedang berlaku
        $isPromoActive = $catalog->is_promo
            && $catalog->discount_price !== null
            && (!$catalog->promo_start || $catalog->promo_start->lte(now()->toDateString()))
            && (!$catalog->promo_end || $catalog->promo_end->gte(now()->toDateString()));

        $price = $isPromoActive
            ? $catalog->discount_price
            : $catalog->price;

        if ($price === null) {
            return back()->with('error', 'Harga produk belum tersedia.');
        }

        DB::transaction(function () use (
            $request,
            $price,
            $sizeChartId,
            $customMeasurements
        ) {
            $cart = $request->user()->cart()->firstOrCreate([]);

            // Ukuran sendiri dibuat sebagai item terpisah
            if ($request->size_type === 'custom') {
                $cart->items()->create([
                    'catalog_id' => $request->catalog_id,
                    'catalog_color_id' => $request->catalog_color_id,
                    'catalog_size_chart_id' => null,
                    'custom_measurements' => $customMeasurements,
                    'quantity' => $request->quantity,
                    'price' => $price,
                ]);

                return;
            }

            // Gabungkan item jika produk, warna, dan ukuran sama
            $query = $cart->items()
                ->where('catalog_id', $request->catalog_id)
                ->where('catalog_size_chart_id', $sizeChartId)
                ->whereNull('custom_measurements');

            $request->filled('catalog_color_id')
                ? $query->where('catalog_color_id', $request->catalog_color_id)
                : $query->whereNull('catalog_color_id');

            $item = $query->first();

            if ($item) {
                $item->increment('quantity', $request->quantity);
            } else {
                $cart->items()->create([
                    'catalog_id' => $request->catalog_id,
                    'catalog_color_id' => $request->catalog_color_id,
                    'catalog_size_chart_id' => $sizeChartId,
                    'custom_measurements' => null,
                    'quantity' => $request->quantity,
                    'price' => $price,
                ]);
            }
        });

        return redirect()->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah produk
    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        abort_unless($cartItem->cart->user_id === auth()->id(), 403);

        $cartItem->update([
            'quantity' => $request->quantity,
        ]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    // Menghapus produk dari keranjang
    public function destroy(CartItem $cartItem)
    {
        abort_unless($cartItem->cart->user_id === auth()->id(), 403);

        $cartItem->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}
