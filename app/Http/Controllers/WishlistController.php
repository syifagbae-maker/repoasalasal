<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Menampilkan Wishlist pengguna.
     */
    public function index()
    {
        $wishlistItems = Wishlist::with([
            'product.brand',
            'product.category',
            'product.images',
            'product.variants',
        ])
            ->where('user_id', Auth::id())
            ->whereHas('product', function ($query) {
                $query->where('is_active', true);
            })
            ->latest()
            ->get();

        return view('store.wishlist', compact('wishlistItems'));
    }

    /**
     * Menambahkan atau menghapus produk dari Wishlist.
     */
    public function toggle($productId)
    {
        $product = Product::where('is_active', true)
            ->findOrFail($productId);

        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();

            return back()->with(
                'success',
                'Produk berhasil dihapus dari Wishlist.'
            );
        }

        Wishlist::firstOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
        ]);

        return back()->with(
            'success',
            'Produk berhasil ditambahkan ke Wishlist.'
        );
    }

    /**
     * Menghapus produk dari Wishlist.
     */
    public function destroy($id)
    {
        $wishlist = Wishlist::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $wishlist->delete();

        return back()->with(
            'success',
            'Produk berhasil dihapus dari Wishlist.'
        );
    }
}
