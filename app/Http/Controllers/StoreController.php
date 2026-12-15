<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class StoreController extends Controller
{
    /**
     * Mengambil gambar utama produk dari tabel product_images.
     * Jika tidak ada gambar utama, gunakan gambar dengan urutan paling awal.
     */
    private function productImageSubquery()
    {
        return DB::table('product_images')
            ->select('image')
            ->whereColumn('product_images.product_id', 'products.id')
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(1);
    }

    /**
     * Query dasar produk aktif.
     *
     * Alias "image" dipertahankan agar halaman beranda, detail produk,
     * dan kategori yang sudah menggunakannya tidak rusak.
     *
     * Alias "gallery_image" ditambahkan untuk halaman koleksi brand.
     * Keduanya mengambil gambar dari product_images yang sama.
     */
    private function activeProductsQuery()
    {
        return DB::table('products')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'products.*',
                'brands.name as brand_name',
                'categories.name as category_name'
            )
            // Jangan beri alias gambar product_images sebagai 'image' karena
            // products.* sudah memiliki kolom image. Gunakan gallery_image
            // agar kolom products.image tetap tersedia sebagai fallback.
            ->addSelect([
                'gallery_image' => $this->productImageSubquery(),
            ])
            ->where('products.is_active', 1);
    }

    /**
     * BERANDA CUSTOMER.
     * URL: /
     * View: resources/views/store/home.blade.php
     */
    public function index()
    {
        $banners = DB::table('banners')
            ->where('is_active', 1)
            ->where(function ($query) {
                $query->whereNull('start_date')
                    ->orWhereDate('start_date', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', now());
            })
            ->orderBy('sort_order')
            ->get();

        $categories = DB::table('categories')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        $featuredProducts = $this->activeProductsQuery()
            ->where('products.is_featured', 1)
            ->orderByDesc('products.created_at')
            ->limit(8)
            ->get();

        $newProducts = $this->activeProductsQuery()
            ->orderByDesc('products.created_at')
            ->limit(8)
            ->get();

        return view('store.home', compact(
            'banners',
            'categories',
            'featuredProducts',
            'newProducts'
        ));
    }

    /**
     * DETAIL PRODUK.
     * URL: /produk/{id}
     * View: resources/views/store/products/show.blade.php
     */
    public function show($id)
    {
        $product = $this->activeProductsQuery()
            ->where('products.id', $id)
            ->first();

        abort_if(!$product, 404);

        $variants = DB::table('product_variants')
            ->where('product_id', $product->id)
            ->where('is_active', 1)
            ->orderBy('price')
            ->get();

        $relatedProducts = $this->activeProductsQuery()
            ->where('products.id', '!=', $product->id)
            ->when($product->category_id, function ($query) use ($product) {
                $query->where('products.category_id', $product->category_id);
            })
            ->orderByDesc('products.is_featured')
            ->orderByDesc('products.created_at')
            ->limit(5)
            ->get();

        return view('store.products.show', compact(
            'product',
            'relatedProducts',
            'variants'
        ));
    }

    /**
     * HALAMAN KATEGORI.
     * URL: /kategori/{id}
     * View: resources/views/store/catalog/category.blade.php
     */
    public function category($id)
    {
        $category = DB::table('categories')
            ->where('id', $id)
            ->where('is_active', 1)
            ->first();

        abort_if(!$category, 404);

        $products = $this->activeProductsQuery()
            ->where('products.category_id', $category->id)
            ->orderByDesc('products.created_at')
            ->paginate(12)
            ->withQueryString();

        $categories = DB::table('categories')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        return view('store.catalog.category', compact(
            'category',
            'products',
            'categories'
        ));
    }

    /**
     * HALAMAN DAFTAR SEMUA BRAND.
     * URL: /brands
     * View: resources/views/store/brands/index.blade.php
     *
     * Brand dengan nama sama ditampilkan satu kali.
     * Jumlah produk dan kategori digabung dari semua record brand bernama sama.
     */
    public function brands()
    {
        $brandRows = DB::table('brands')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        $brands = $brandRows
            ->groupBy(function ($brand) {
                return mb_strtolower(trim($brand->name));
            })
            ->map(function ($items) {
                $brandIds = $items->pluck('id');

                // Pilih record brand yang memiliki produk aktif terbanyak.
                $mainBrand = $items->sortByDesc(function ($brand) {
                    return DB::table('products')
                        ->where('brand_id', $brand->id)
                        ->where('is_active', 1)
                        ->count();
                })->first();

                $mainBrand->product_count = DB::table('products')
                    ->whereIn('brand_id', $brandIds)
                    ->where('is_active', 1)
                    ->count();

                $mainBrand->category_names = DB::table('products')
                    ->join('categories', 'products.category_id', '=', 'categories.id')
                    ->whereIn('products.brand_id', $brandIds)
                    ->where('products.is_active', 1)
                    ->distinct()
                    ->orderBy('categories.name')
                    ->pluck('categories.name')
                    ->implode('|');

                return $mainBrand;
            })
            ->values();

        $categories = DB::table('categories')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        return view('store.brands.index', compact(
            'brands',
            'categories'
        ));
    }

    /**
     * HALAMAN PRODUK BERDASARKAN BRAND.
     * URL: /brands/{slug}
     * View: resources/views/store/brands/show.blade.php
     *
     * Semua produk dari record brand dengan nama sama digabung
     * dalam satu halaman koleksi.
     */
    public function brand($slug)
    {
        $brand = DB::table('brands')
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->first();

        abort_if(!$brand, 404);

        $brandIds = DB::table('brands')
            ->where('is_active', 1)
            ->whereRaw('LOWER(TRIM(name)) = ?', [
                mb_strtolower(trim($brand->name))
            ])
            ->pluck('id');

        $products = $this->activeProductsQuery()
            ->whereIn('products.brand_id', $brandIds)
            ->orderByDesc('products.created_at')
            ->paginate(12)
            ->withQueryString();

        return view('store.brands.show', compact(
            'brand',
            'products'
        ));
    }

    /**
 * HALAMAN BEST SELLERS.
 */
public function bestSellers()
{
    $products = $this->activeProductsQuery()
        ->where('products.is_featured', 1)
        ->orderByDesc('products.created_at')
        ->paginate(12)
        ->withQueryString();

    return view('store.catalog.bestsellers', compact('products'));
}
}
