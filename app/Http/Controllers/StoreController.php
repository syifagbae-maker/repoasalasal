<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class StoreController extends Controller
{
    /**
     * Subquery gambar utama produk.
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
     */
    private function activeProductsQuery()
    {
        return DB::table('products')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->select(
                'products.*',
                'brands.name as brand_name'
            )
            ->addSelect([
                'image' => $this->productImageSubquery()
            ])
            ->where('products.is_active', 1);
    }

    /**
     * HALAMAN UTAMA CUSTOMER.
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
     * HALAMAN DETAIL PRODUK.
     */
    public function show($id)
    {
        $product = DB::table('products')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'products.*',
                'brands.name as brand_name',
                'categories.name as category_name'
            )
            ->addSelect([
                'image' => $this->productImageSubquery()
            ])
            ->where('products.id', $id)
            ->where('products.is_active', 1)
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
                $query->where(
                    'products.category_id',
                    $product->category_id
                );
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
     * HALAMAN KATEGORI: MAKEUP / SKINCARE.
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
     * Halaman kategori induk Hair Care dan Body Care.
     * Produk dari seluruh subkategori aktif digabung otomatis.
     */
    public function haircare()
    {
        return $this->parentCategoryPage('Hair Care', 'Haircare');
    }

    public function bodycare()
    {
        return $this->parentCategoryPage('Body Care', 'Bodycare');
    }

    private function parentCategoryPage($categoryName, $pageTitle)
    {
        $category = DB::table('categories')
            ->whereNull('parent_id')
            ->where('is_active', 1)
            ->whereRaw('LOWER(name) = ?', [strtolower($categoryName)])
            ->first();

        if (!$category) {
            $slugs = $categoryName === 'Hair Care'
                ? ['hair-care', 'haircare']
                : ['body-care', 'bodycare'];

            $category = DB::table('categories')
                ->whereNull('parent_id')
                ->where('is_active', 1)
                ->whereIn('slug', $slugs)
                ->first();
        }

        abort_if(!$category, 404, 'Kategori ' . $pageTitle . ' belum tersedia.');

        $subcategories = DB::table('categories')
            ->where('parent_id', $category->id)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        $categoryIds = $subcategories->pluck('id')->push($category->id)->all();

        $products = $this->activeProductsQuery()
            ->whereIn('products.category_id', $categoryIds)
            ->orderByDesc('products.created_at')
            ->paginate(12)
            ->withQueryString();

        return view('store.catalog.parent-category', compact(
            'category', 'pageTitle', 'subcategories', 'products'
        ));
    }

    /**
     * DAFTAR SEMUA BRAND.
     */
    public function brands()
    {
        $brands = DB::table('brands')
            ->where('is_active', 1)
            ->orderBy('name')
            ->orderBy('id')
            ->get()
            ->map(function ($brand) {
                $brand->product_count = DB::table('products')
                    ->where('brand_id', $brand->id)
                    ->where('is_active', 1)
                    ->count();

                return $brand;
            });

        return view('store.brands.index', compact('brands'));
    }

    /**
     * HALAMAN PRODUK BERDASARKAN BRAND.
     */
    public function brand($slug)
    {
        $brand = DB::table('brands')
            ->where('slug', $slug)
            ->where('is_active', 1)
            ->first();

        abort_if(!$brand, 404);

        $products = $this->activeProductsQuery()
            ->where('products.brand_id', $brand->id)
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
