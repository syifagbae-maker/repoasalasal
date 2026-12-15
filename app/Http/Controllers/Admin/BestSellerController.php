<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BestSellerController extends Controller
{
    // Menampilkan semua produk dan status Best Seller
    public function index(Request $request)
    {
        $query = DB::table('products')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'products.id',
                'products.name',
                'products.sku',
                'products.price',
                'products.discount_price',
                'products.is_active',
                'products.is_featured',
                'brands.name as brand_name',
                'categories.name as category_name'
            )
            ->addSelect([
                'image' => DB::table('product_images')
                    ->select('image')
                    ->whereColumn(
                        'product_images.product_id',
                        'products.id'
                    )
                    ->orderByDesc('is_primary')
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->limit(1),
            ]);

        // Pencarian produk
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                    ->orWhere('products.sku', 'like', "%{$search}%")
                    ->orWhere('brands.name', 'like', "%{$search}%");
            });
        }

        // Filter status Best Seller
        if (in_array($request->status, ['featured', 'regular'], true)) {
            $query->where(
                'products.is_featured',
                $request->status === 'featured' ? 1 : 0
            );
        }

        $products = $query
            ->orderByDesc('products.is_featured')
            ->orderByDesc('products.updated_at')
            ->paginate(12)
            ->withQueryString();

        $featuredCount = DB::table('products')
            ->where('is_featured', 1)
            ->count();

        $activeFeaturedCount = DB::table('products')
            ->where('is_featured', 1)
            ->where('is_active', 1)
            ->count();

        return view('admin.best-sellers.index', compact(
            'products',
            'featuredCount',
            'activeFeaturedCount'
        ));
    }

    // Menambahkan atau menghapus produk dari Best Seller
    public function toggle($id)
    {
        $product = DB::table('products')
            ->where('id', $id)
            ->first();

        abort_if(!$product, 404);

        $newStatus = $product->is_featured ? 0 : 1;

        DB::table('products')
            ->where('id', $id)
            ->update([
                'is_featured' => $newStatus,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.best-sellers.index')
            ->with(
                'success',
                $newStatus
                    ? 'Produk berhasil ditambahkan ke Best Seller.'
                    : 'Produk berhasil dihapus dari Best Seller.'
            );
    }
}
