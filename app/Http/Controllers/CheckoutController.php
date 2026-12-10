<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    /**
     * Konfigurasi Midtrans.
     *
     * Sertifikat SSL menggunakan pengaturan PHP php.ini:
     * curl.cainfo dan openssl.cafile.
     *
     * Jangan mengatur Config::$curlOptions secara manual
     * karena dapat menghilangkan opsi bawaan SDK Midtrans.
     */
    private function configureMidtrans(): void
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized');
        Config::$is3ds = (bool) config('services.midtrans.is_3ds');

        if (empty(Config::$serverKey)) {
            throw new \RuntimeException(
                'Midtrans Server Key belum diatur di file .env.'
            );
        }

        if (empty(config('services.midtrans.client_key'))) {
            throw new \RuntimeException(
                'Midtrans Client Key belum diatur di file .env.'
            );
        }
    }

    /**
     * Halaman checkout customer.
     */
    public function index()
    {
        $user = Auth::user();

        $cart = DB::table('carts')
            ->where('user_id', $user->id)
            ->first();

        if (!$cart) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        $cartItems = DB::table('cart_items as ci')
            ->join('product_variants as pv', 'pv.id', '=', 'ci.product_variant_id')
            ->join('products as p', 'p.id', '=', 'pv.product_id')
            ->where('ci.cart_id', $cart->id)
            ->where('pv.is_active', 1)
            ->where('p.is_active', 1)
            ->select(
                'ci.id as cart_item_id',
                'ci.product_variant_id',
                'ci.quantity',
                'pv.product_id',
                'pv.variant_name',
                'pv.sku',
                'pv.price as unit_price',
                'pv.stock',
                'p.name'
            )
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kamu masih kosong.');
        }

        foreach ($cartItems as $item) {
            if ($item->quantity > $item->stock) {
                return redirect()->route('cart.index')
                    ->with('error', 'Stok ' . $item->name . ' tidak mencukupi.');
            }
        }

        $subtotal = $cartItems->sum(
            fn ($item) => (float) $item->unit_price * (int) $item->quantity
        );

        $addresses = DB::table('user_addresses')
            ->where('user_id', $user->id)
            ->orderByDesc('is_default')
            ->orderByDesc('id')
            ->get();

        return view('store.checkout', compact(
            'cartItems',
            'subtotal',
            'addresses'
        ));
    }

    /**
     * Proses pembuatan pesanan dan transaksi Midtrans.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'address_id' => ['nullable', 'integer'],

            'new_recipient_name' => [
                'required_without:address_id',
                'nullable',
                'string',
                'max:150',
            ],

            'new_phone' => [
                'required_without:address_id',
                'nullable',
                'string',
                'max:25',
            ],

            'new_province' => [
                'required_without:address_id',
                'nullable',
                'string',
                'max:100',
            ],

            'new_city' => [
                'required_without:address_id',
                'nullable',
                'string',
                'max:100',
            ],

            'new_district' => [
                'required_without:address_id',
                'nullable',
                'string',
                'max:100',
            ],

            'new_postal_code' => [
                'required_without:address_id',
                'nullable',
                'string',
                'max:10',
            ],

            'new_full_address' => [
                'required_without:address_id',
                'nullable',
                'string',
            ],

            'courier' => ['required', 'string', 'max:100'],
            'service' => ['required', 'string', 'max:100'],
            'payment_method' => ['required', 'in:midtrans'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $orderId = null;

        try {
            /*
             * Konfigurasi Midtrans.
             */
            $this->configureMidtrans();

            /*
             * Buat pesanan dan simpan detail.
             * Stok dan keranjang belum diubah.
             */
            $order = DB::transaction(function () use ($user, $validated) {

                $cart = DB::table('carts')
                    ->where('user_id', $user->id)
                    ->lockForUpdate()
                    ->first();

                if (!$cart) {
                    throw ValidationException::withMessages([
                        'cart' => 'Keranjang kamu kosong.',
                    ]);
                }

                /*
                 * Alamat pengiriman.
                 */
                if (!empty($validated['address_id'])) {

                    $address = DB::table('user_addresses')
                        ->where('id', $validated['address_id'])
                        ->where('user_id', $user->id)
                        ->first();

                    if (!$address) {
                        throw ValidationException::withMessages([
                            'address_id' => 'Alamat tidak valid.',
                        ]);
                    }

                } else {

                    $addressId = DB::table('user_addresses')->insertGetId([
                        'user_id' => $user->id,
                        'recipient_name' => $validated['new_recipient_name'],
                        'phone' => $validated['new_phone'],
                        'province' => $validated['new_province'],
                        'city' => $validated['new_city'],
                        'district' => $validated['new_district'],
                        'postal_code' => $validated['new_postal_code'],
                        'full_address' => $validated['new_full_address'],
                        'is_default' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $address = DB::table('user_addresses')
                        ->where('id', $addressId)
                        ->first();
                }

                /*
                 * Ambil produk dari keranjang.
                 */
                $items = DB::table('cart_items as ci')
                    ->join('product_variants as pv', 'pv.id', '=', 'ci.product_variant_id')
                    ->join('products as p', 'p.id', '=', 'pv.product_id')
                    ->where('ci.cart_id', $cart->id)
                    ->where('pv.is_active', 1)
                    ->where('p.is_active', 1)
                    ->select(
                        'ci.product_variant_id',
                        'ci.quantity',
                        'pv.product_id',
                        'pv.variant_name',
                        'pv.sku',
                        'pv.price',
                        'pv.stock',
                        'p.name'
                    )
                    ->lockForUpdate()
                    ->get();

                if ($items->isEmpty()) {
                    throw ValidationException::withMessages([
                        'cart' => 'Keranjang kamu kosong.',
                    ]);
                }

                /*
                 * Validasi stok dan hitung total.
                 */
                $subtotal = 0;
                $snapItems = [];

                foreach ($items as $item) {

                    if (
                        $item->quantity < 1 ||
                        $item->quantity > $item->stock
                    ) {
                        throw ValidationException::withMessages([
                            'cart' => 'Stok ' . $item->name . ' tidak mencukupi.',
                        ]);
                    }

                    $price = (int) round((float) $item->price);
                    $qty = (int) $item->quantity;

                    $subtotal += $price * $qty;

                    $snapItems[] = [
                        'id' => (string) $item->product_variant_id,
                        'price' => $price,
                        'quantity' => $qty,
                        'name' => Str::limit(
                            $item->name . ' ' . ($item->variant_name ?? ''),
                            50,
                            ''
                        ),
                    ];
                }

                /*
                 * Ongkir sementara Rp10.000.
                 */
                $shippingCost = 10000;
                $total = $subtotal + $shippingCost;

                if ($total < 1 || $total > 500000000) {
                    throw ValidationException::withMessages([
                        'payment_method' => 'Total pembayaran tidak valid.',
                    ]);
                }

                /*
                 * Nomor pesanan.
                 */
                $orderNumber = 'VLR-' . now()->format('YmdHis')
                    . '-' . Str::upper(Str::random(5));

                $shippingAddress = implode(', ', array_filter([
                    $address->full_address,
                    $address->district,
                    $address->city,
                    $address->province,
                    $address->postal_code,
                ]));

                /*
                 * Simpan pesanan.
                 */
                $newOrderId = DB::table('orders')->insertGetId([
                    'user_id' => $user->id,
                    'coupon_id' => null,
                    'order_number' => $orderNumber,
                    'recipient_name' => $address->recipient_name,
                    'recipient_phone' => $address->phone,
                    'shipping_address' => $shippingAddress,
                    'subtotal' => $subtotal,
                    'discount_amount' => 0,
                    'shipping_cost' => $shippingCost,
                    'total_amount' => $total,
                    'order_status' => 'pending',
                    'payment_status' => 'pending',
                    'notes' => $validated['notes'] ?? null,
                    'ordered_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                /*
                 * Simpan detail produk pesanan.
                 */
                foreach ($items as $item) {

                    DB::table('order_items')->insert([
                        'order_id' => $newOrderId,
                        'product_id' => $item->product_id,
                        'product_variant_id' => $item->product_variant_id,
                        'product_name' => $item->name,
                        'variant_name' => $item->variant_name,
                        'sku' => $item->sku,
                        'price' => $item->price,
                        'quantity' => $item->quantity,
                        'subtotal' => (float) $item->price * (int) $item->quantity,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                /*
                 * Simpan data pembayaran.
                 */
                DB::table('payments')->insert([
                    'order_id' => $newOrderId,
                    'payment_gateway' => 'midtrans',
                    'payment_method' => 'midtrans',
                    'transaction_id' => $orderNumber,
                    'amount' => $total,
                    'payment_status' => 'pending',
                    'payment_url' => null,
                    'paid_at' => null,
                    'gateway_response' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                /*
                 * Simpan data pengiriman.
                 */
                DB::table('shipments')->insert([
                    'order_id' => $newOrderId,
                    'courier' => $validated['courier'],
                    'service' => $validated['service'],
                    'tracking_number' => null,
                    'shipping_status' => 'waiting',
                    'shipped_at' => null,
                    'delivered_at' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                /*
                 * Riwayat pesanan.
                 */
                DB::table('order_status_histories')->insert([
                    'order_id' => $newOrderId,
                    'user_id' => $user->id,
                    'status' => 'pending',
                    'note' => 'Menunggu pembayaran Midtrans.',
                    'created_at' => now(),
                ]);

                return [
                    'id' => $newOrderId,
                    'number' => $orderNumber,
                    'total' => $total,
                    'items' => $snapItems,
                    'recipient' => $address->recipient_name,
                    'phone' => $address->phone,
                    'email' => $user->email,
                ];
            });

            $orderId = $order['id'];

            /*
             * Buat transaksi Midtrans Snap.
             */
            $params = [
                'transaction_details' => [
                    'order_id' => $order['number'],
                    'gross_amount' => (int) $order['total'],
                ],

                'item_details' => array_merge(
                    $order['items'],
                    [[
                        'id' => 'SHIPPING',
                        'price' => 10000,
                        'quantity' => 1,
                        'name' => 'Ongkos Kirim',
                    ]]
                ),

                'customer_details' => [
                    'first_name' => $order['recipient'],
                    'email' => $order['email'],
                    'phone' => $order['phone'],
                ],

                'callbacks' => [
                    'finish' => route('customer.orders.index'),
                    'pending' => route('customer.orders.index'),
                    'error' => route('customer.orders.index'),
                ],
            ];

            $snap = Snap::createTransaction($params);

            if (empty($snap->redirect_url)) {
                throw new \RuntimeException(
                    'Midtrans tidak mengembalikan URL pembayaran.'
                );
            }

            /*
             * Simpan URL pembayaran.
             */
            DB::table('payments')
                ->where('order_id', $orderId)
                ->update([
                    'payment_url' => $snap->redirect_url,
                    'gateway_response' => json_encode([
                        'token' => $snap->token,
                        'redirect_url' => $snap->redirect_url,
                    ]),
                    'updated_at' => now(),
                ]);

            /*
             * Arahkan customer ke Midtrans Snap.
             */
            return redirect()->away($snap->redirect_url);

        } catch (ValidationException $e) {

            throw $e;

        } catch (\Throwable $e) {

            Log::error('VELORA checkout Midtrans error', [
                'user_id' => $user->id,
                'order_id' => $orderId,
                'message' => $e->getMessage(),
            ]);

            /*
             * Jika pembuatan transaksi gagal,
             * tandai pesanan dan pembayaran sebagai gagal.
             * Stok dan keranjang tidak dikurangi.
             */
            if ($orderId) {

                DB::transaction(function () use ($orderId) {

                    DB::table('payments')
                        ->where('order_id', $orderId)
                        ->where('payment_status', 'pending')
                        ->update([
                            'payment_status' => 'failed',
                            'updated_at' => now(),
                        ]);

                    DB::table('orders')
                        ->where('id', $orderId)
                        ->where('payment_status', 'pending')
                        ->update([
                            'payment_status' => 'failed',
                            'order_status' => 'cancelled',
                            'updated_at' => now(),
                        ]);
                });
            }

            return redirect()->route('checkout.index')
                ->withInput()
                ->with(
                    'error',
                    'Pembayaran belum dapat dibuat. Periksa konfigurasi Midtrans dan coba kembali.'
                );
        }
    }
}
