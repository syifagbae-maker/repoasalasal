<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    private function ensureCustomer(): void
    {
        abort_unless(
            Auth::check()
            && Auth::user()->role
            && Auth::user()->role->name === 'customer',
            403,
            'Keranjang hanya dapat diakses oleh akun Customer.'
        );
    }

    /**
     * Menampilkan keranjang beserta gambar produk utama.
     */
    public function index()
    {
        $this->ensureCustomer();

        $cart = DB::table('carts')
            ->where('user_id', Auth::id())
            ->first();

        $cartItems = collect();
        $subtotal = 0;

        if ($cart) {
            $cartItems = DB::table('cart_items as ci')
                ->join('product_variants as pv', 'pv.id', '=', 'ci.product_variant_id')
                ->join('products as p', 'p.id', '=', 'pv.product_id')
                ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
                ->where('ci.cart_id', $cart->id)
                ->select([
                    'ci.id as cart_item_id',
                    'ci.product_variant_id',
                    'ci.quantity',
                    'pv.variant_name',
                    'pv.sku as variant_sku',
                    'pv.price as unit_price',
                    'pv.stock',
                    'p.id as product_id',
                    'p.name',
                    'p.slug',
                    'p.sku as product_sku',
                    'b.name as brand_name',
                ])
                ->addSelect([
                    'image' => DB::table('product_images as pi')
                        ->select('pi.image')
                        ->whereColumn('pi.product_id', 'p.id')
                        ->orderByDesc('pi.is_primary')
                        ->orderBy('pi.sort_order')
                        ->orderBy('pi.id')
                        ->limit(1),
                ])
                ->orderBy('ci.id')
                ->get();

            $subtotal = $cartItems->sum(function ($item) {
                return (float) $item->unit_price
                    * (int) $item->quantity;
            });
        }

        return view('store.cart', compact(
            'cartItems',
            'subtotal'
        ));
    }

    /**
     * Menambahkan produk ke keranjang.
     */
    public function store(Request $request)
    {
        $this->ensureCustomer();

        $validated = $request->validate([
            'product_variant_id' => [
                'required',
                'integer',
                'exists:product_variants,id',
            ],
            'quantity' => [
                'nullable',
                'integer',
                'min:1',
                'max:99',
            ],
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);

        $result = DB::transaction(function () use (
            $validated,
            $quantity
        ) {
            $variant = DB::table('product_variants as pv')
                ->join('products as p', 'p.id', '=', 'pv.product_id')
                ->where('pv.id', $validated['product_variant_id'])
                ->where('pv.is_active', 1)
                ->where('p.is_active', 1)
                ->select([
                    'pv.id',
                    'pv.stock',
                    'pv.variant_name',
                    'p.name as product_name',
                ])
                ->lockForUpdate()
                ->first();

            if (!$variant) {
                return [
                    'success' => false,
                    'message' => 'Produk atau varian tidak tersedia.',
                ];
            }

            if ((int) $variant->stock < 1) {
                return [
                    'success' => false,
                    'message' => 'Maaf, stok produk sedang habis.',
                ];
            }

            $cart = DB::table('carts')
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                $cartId = DB::table('carts')->insertGetId([
                    'user_id' => Auth::id(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $cartId = $cart->id;
            }

            $item = DB::table('cart_items')
                ->where('cart_id', $cartId)
                ->where('product_variant_id', $variant->id)
                ->lockForUpdate()
                ->first();

            $newQuantity = $quantity
                + ($item ? (int) $item->quantity : 0);

            if ($newQuantity > (int) $variant->stock) {
                return [
                    'success' => false,
                    'message' => 'Jumlah melebihi stok yang tersedia.',
                ];
            }

            if ($item) {
                DB::table('cart_items')
                    ->where('id', $item->id)
                    ->update([
                        'quantity' => $newQuantity,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('cart_items')->insert([
                    'cart_id' => $cartId,
                    'product_variant_id' => $variant->id,
                    'quantity' => $quantity,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('notifications')->insert([
                'user_id' => Auth::id(),
                'title' => 'Produk ditambahkan ke keranjang',
                'message' => $variant->product_name
                    . ' berhasil ditambahkan ke keranjang kamu.',
                'type' => 'cart',
                'is_read' => 0,
                'read_at' => null,
                'created_at' => now(),
            ]);

            return [
                'success' => true,
                'message' => $variant->product_name
                    . ' berhasil ditambahkan ke keranjang!',
            ];
        });

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', $result['message']);
    }

    /**
     * Mengubah jumlah produk.
     */
    public function update(Request $request, $id)
    {
        $this->ensureCustomer();

        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
                'max:99',
            ],
        ]);

        $item = DB::table('cart_items as ci')
            ->join('carts as c', 'c.id', '=', 'ci.cart_id')
            ->join('product_variants as pv', 'pv.id', '=', 'ci.product_variant_id')
            ->where('ci.id', $id)
            ->where('c.user_id', Auth::id())
            ->select([
                'ci.id',
                'pv.stock',
                'pv.is_active',
            ])
            ->first();

        abort_unless($item, 404);

        if (!$item->is_active) {
            return back()->with(
                'error',
                'Varian produk sudah tidak tersedia.'
            );
        }

        if ((int) $validated['quantity'] > (int) $item->stock) {
            return back()->with(
                'error',
                'Jumlah melebihi stok yang tersedia.'
            );
        }

        DB::table('cart_items')
            ->where('id', $id)
            ->update([
                'quantity' => $validated['quantity'],
                'updated_at' => now(),
            ]);

        return back()->with(
            'success',
            'Jumlah produk berhasil diperbarui.'
        );
    }

    /**
     * Menghapus produk dari keranjang.
     */
    public function remove($id)
    {
        $this->ensureCustomer();

        $item = DB::table('cart_items as ci')
            ->join('carts as c', 'c.id', '=', 'ci.cart_id')
            ->where('ci.id', $id)
            ->where('c.user_id', Auth::id())
            ->select('ci.id')
            ->first();

        abort_unless($item, 404);

        DB::table('cart_items')
            ->where('id', $item->id)
            ->delete();

        return back()->with(
            'success',
            'Produk berhasil dihapus dari keranjang.'
        );
    }
}
