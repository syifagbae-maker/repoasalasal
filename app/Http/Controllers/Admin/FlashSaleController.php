<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class FlashSaleController extends Controller
{
    public function index()
    {
        $flashSales = DB::table('flash_sales')
            ->orderByDesc('created_at')
            ->paginate(10);

        $products = DB::table('products')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        $activeCount = DB::table('flash_sales')
            ->where('is_active', 1)
            ->where('starts_at', '<=', now())
            ->where('ends_at', '>=', now())
            ->count();

        return view('admin.promotions.flash-sales', compact(
            'flashSales', 'products', 'activeCount'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'banner' => 'nullable|string|max:255',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after:starts_at',
            'product_id' => 'required|array|min:1',
            'product_id.*' => 'required|exists:products,id',
            'sale_price' => 'required|array',
            'sale_price.*' => 'required|numeric|min:0.01',
            'stock_limit' => 'nullable|array',
            'stock_limit.*' => 'nullable|integer|min:1',
        ]);

        $products = DB::table('products')
            ->whereIn('id', $data['product_id'])
            ->get()
            ->keyBy('id');

        foreach ($data['product_id'] as $productId) {
            $price = (float) $data['sale_price'][$productId];

            if (!isset($products[$productId]) || $price >= (float) $products[$productId]->price) {
                return back()->withInput()->withErrors([
                    'sale_price' => 'Harga Flash Sale harus lebih rendah dari harga produk normal.'
                ]);
            }
        }

        DB::transaction(function () use ($data) {
            $saleId = DB::table('flash_sales')->insertGetId([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'banner' => $data['banner'] ?? null,
                'starts_at' => $data['starts_at'],
                'ends_at' => $data['ends_at'],
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($data['product_id'] as $productId) {
                DB::table('flash_sale_items')->insert([
                    'flash_sale_id' => $saleId,
                    'product_id' => $productId,
                    'sale_price' => $data['sale_price'][$productId],
                    'stock_limit' => $data['stock_limit'][$productId] ?? null,
                    'sold_count' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('admin_activity_logs')->insert([
                'user_id' => auth()->id(),
                'action' => 'create_flash_sale',
                'description' => 'Membuat Flash Sale ' . $data['name'],
                'ip_address' => request()->ip(),
                'created_at' => now(),
            ]);
        });

        return redirect()->route('admin.flash-sales.index')
            ->with('success', 'Flash Sale berhasil dibuat.');
    }

    public function show($id)
    {
        $sale = DB::table('flash_sales')->find($id);
        abort_if(!$sale, 404);

        $items = DB::table('flash_sale_items')
            ->join('products', 'flash_sale_items.product_id', '=', 'products.id')
            ->where('flash_sale_items.flash_sale_id', $id)
            ->select('flash_sale_items.*', 'products.name', 'products.price')
            ->get();

        return view('admin.promotions.flash-sale-detail', compact('sale', 'items'));
    }

    public function toggle($id)
    {
        $sale = DB::table('flash_sales')->find($id);
        abort_if(!$sale, 404);

        DB::table('flash_sales')->where('id', $id)->update([
            'is_active' => !$sale->is_active,
            'updated_at' => now(),
        ]);

        DB::table('admin_activity_logs')->insert([
            'user_id' => auth()->id(),
            'action' => 'toggle_flash_sale',
            'description' => 'Mengubah status Flash Sale ' . $sale->name,
            'ip_address' => request()->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Status Flash Sale berhasil diubah.');
    }

    public function destroy($id)
    {
        $sale = DB::table('flash_sales')->find($id);
        abort_if(!$sale, 404);

        DB::table('flash_sales')->where('id', $id)->delete();

        DB::table('admin_activity_logs')->insert([
            'user_id' => auth()->id(),
            'action' => 'delete_flash_sale',
            'description' => 'Menghapus Flash Sale ' . $sale->name,
            'ip_address' => request()->ip(),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Flash Sale berhasil dihapus.');
    }
}
