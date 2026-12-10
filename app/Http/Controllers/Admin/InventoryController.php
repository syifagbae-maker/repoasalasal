<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('product_variants')
            ->join('products', 'product_variants.product_id', '=', 'products.id')
            ->select(
                'product_variants.*',
                'products.name as product_name',
                'products.sku as product_sku'
            )
            ->orderBy('products.name')
            ->orderBy('product_variants.variant_name');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                  ->orWhere('product_variants.variant_name', 'like', "%{$search}%")
                  ->orWhere('product_variants.sku', 'like', "%{$search}%");
            });
        }

        if ($request->status === 'low') {
            $query->where('product_variants.stock', '<=', 5);
        } elseif ($request->status === 'empty') {
            $query->where('product_variants.stock', 0);
        }

        $variants = $query->paginate(12)->withQueryString();

        $totalVariants = DB::table('product_variants')->count();
        $totalStock = DB::table('product_variants')->sum('stock');
        $lowStock = DB::table('product_variants')->where('stock', '<=', 5)->count();

        return view('admin.inventory.index', compact(
            'variants',
            'totalVariants',
            'totalStock',
            'lowStock'
        ));
    }

    public function history()
    {
        $movements = DB::table('inventory_movements')
            ->leftJoin(
                'product_variants',
                'inventory_movements.product_variant_id',
                '=',
                'product_variants.id'
            )
            ->leftJoin(
                'products',
                'product_variants.product_id',
                '=',
                'products.id'
            )
            ->leftJoin(
                'users',
                'inventory_movements.user_id',
                '=',
                'users.id'
            )
            ->select(
                'inventory_movements.*',
                'product_variants.variant_name',
                'product_variants.sku as variant_sku',
                'products.name as product_name',
                'users.name as admin_name'
            )
            ->orderByDesc('inventory_movements.created_at')
            ->paginate(15);

        return view('admin.inventory.history', compact('movements'));
    }

    public function edit($id)
    {
        $variant = DB::table('product_variants')
            ->join(
                'products',
                'product_variants.product_id',
                '=',
                'products.id'
            )
            ->select(
                'product_variants.*',
                'products.name as product_name'
            )
            ->where('product_variants.id', $id)
            ->first();

        abort_if(!$variant, 404);

        return view('admin.inventory.edit', compact('variant'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($validated, $id) {
            $variant = DB::table('product_variants')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            abort_if(!$variant, 404);

            $oldStock = (int) $variant->stock;
            $newStock = (int) $validated['stock'];
            $difference = $newStock - $oldStock;

            DB::table('product_variants')
                ->where('id', $id)
                ->update([
                    'stock' => $newStock,
                    'updated_at' => now(),
                ]);

            if ($difference !== 0) {
                DB::table('inventory_movements')->insert([
                    'product_variant_id' => $id,
                    'user_id' => auth()->id(),
                    'movement_type' => $difference > 0 ? 'in' : 'out',
                    'quantity' => abs($difference),
                    'description' => $validated['description']
                        ?: (
                            $difference > 0
                                ? 'Penambahan stok oleh admin.'
                                : 'Pengurangan stok oleh admin.'
                        ),
                    'created_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('admin.inventory.index')
            ->with('success', 'Stok berhasil diperbarui dan riwayat perubahan disimpan.');
    }
}