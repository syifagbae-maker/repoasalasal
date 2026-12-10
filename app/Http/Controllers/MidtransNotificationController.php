<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransNotificationController extends Controller
{
    public function handle(Request $request)
    {
        try {
            Config::$serverKey = config('services.midtrans.server_key');
            Config::$isProduction = (bool) config('services.midtrans.is_production');

            if (empty(Config::$serverKey)) {
                throw new \RuntimeException('Midtrans Server Key belum dikonfigurasi.');
            }

            // SDK Midtrans memverifikasi signature notifikasi.
            $notification = new Notification();

            $orderNumber = $notification->order_id ?? null;
            $transactionStatus = $notification->transaction_status ?? null;
            $fraudStatus = $notification->fraud_status ?? null;
            $grossAmount = $notification->gross_amount ?? null;

            if (!$orderNumber || !$transactionStatus || $grossAmount === null) {
                throw new \RuntimeException('Data notifikasi Midtrans tidak lengkap.');
            }

            DB::transaction(function () use (
                $notification,
                $orderNumber,
                $transactionStatus,
                $fraudStatus,
                $grossAmount
            ) {
                /*
                |--------------------------------------------------------------------------
                | Cari dan kunci pesanan
                |--------------------------------------------------------------------------
                */

                $order = DB::table('orders')
                    ->where('order_number', $orderNumber)
                    ->lockForUpdate()
                    ->first();

                if (!$order) {
                    throw new \RuntimeException('Pesanan tidak ditemukan: ' . $orderNumber);
                }

                $payment = DB::table('payments')
                    ->where('order_id', $order->id)
                    ->lockForUpdate()
                    ->first();

                if (!$payment) {
                    throw new \RuntimeException('Data pembayaran tidak ditemukan.');
                }

                /*
                |--------------------------------------------------------------------------
                | Validasi nominal pembayaran
                |--------------------------------------------------------------------------
                */

                $expectedAmount = round((float) $payment->amount, 2);
                $receivedAmount = round((float) $grossAmount, 2);

                if (abs($expectedAmount - $receivedAmount) > 0.01) {
                    throw new \RuntimeException(
                        'Nominal notifikasi tidak cocok dengan nominal pesanan.'
                    );
                }

                $gatewayResponse = json_encode(
                    $notification,
                    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                );

                /*
                |--------------------------------------------------------------------------
                | Status pembayaran berhasil
                |--------------------------------------------------------------------------
                */

                $isPaid = $transactionStatus === 'settlement'
                    || (
                        $transactionStatus === 'capture'
                        && $fraudStatus === 'accept'
                    );

                if ($isPaid) {

                    // Jika sudah paid, jangan memotong stok lagi.
                    if ($payment->payment_status === 'paid') {
                        return;
                    }

                    $items = DB::table('order_items')
                        ->where('order_id', $order->id)
                        ->get();

                    if ($items->isEmpty()) {
                        throw new \RuntimeException('Detail produk pesanan tidak ditemukan.');
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Gabungkan jumlah berdasarkan variant
                    |--------------------------------------------------------------------------
                    */

                    $quantities = $items
                        ->whereNotNull('product_variant_id')
                        ->groupBy('product_variant_id')
                        ->map(fn ($rows) => $rows->sum('quantity'));

                    /*
                    |--------------------------------------------------------------------------
                    | Periksa stok seluruh produk terlebih dahulu
                    |--------------------------------------------------------------------------
                    */

                    foreach ($quantities as $variantId => $quantity) {
                        $variant = DB::table('product_variants')
                            ->where('id', $variantId)
                            ->lockForUpdate()
                            ->first();

                        if (!$variant) {
                            throw new \RuntimeException(
                                'Varian produk tidak ditemukan: ' . $variantId
                            );
                        }

                        if ((int) $variant->stock < (int) $quantity) {
                            throw new \RuntimeException(
                                'Stok tidak mencukupi untuk variant ID ' . $variantId
                            );
                        }
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Kurangi stok dan catat pergerakan inventaris
                    |--------------------------------------------------------------------------
                    */

                    foreach ($quantities as $variantId => $quantity) {
                        DB::table('product_variants')
                            ->where('id', $variantId)
                            ->decrement('stock', (int) $quantity);

                        DB::table('inventory_movements')->insert([
                            'product_variant_id' => $variantId,
                            'user_id' => null,
                            'movement_type' => 'out',
                            'quantity' => (int) $quantity,
                            'description' => 'Penjualan pesanan ' . $order->order_number,
                            'created_at' => now(),
                        ]);
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Kurangi item keranjang sesuai jumlah yang dibeli
                    |--------------------------------------------------------------------------
                    |
                    | Tidak langsung menghapus seluruh variant.
                    | Jika customer menambah jumlah setelah checkout,
                    | sisa jumlah tetap berada di keranjang.
                    |
                    */

                    $cart = DB::table('carts')
                        ->where('user_id', $order->user_id)
                        ->lockForUpdate()
                        ->first();

                    if ($cart) {
                        foreach ($quantities as $variantId => $quantity) {
                            $cartItem = DB::table('cart_items')
                                ->where('cart_id', $cart->id)
                                ->where('product_variant_id', $variantId)
                                ->lockForUpdate()
                                ->first();

                            if (!$cartItem) {
                                continue;
                            }

                            $remaining = (int) $cartItem->quantity - (int) $quantity;

                            if ($remaining > 0) {
                                DB::table('cart_items')
                                    ->where('id', $cartItem->id)
                                    ->update([
                                        'quantity' => $remaining,
                                    ]);
                            } else {
                                DB::table('cart_items')
                                    ->where('id', $cartItem->id)
                                    ->delete();
                            }
                        }
                    }

                    /*
                    |--------------------------------------------------------------------------
                    | Update pembayaran dan pesanan
                    |--------------------------------------------------------------------------
                    */

                    DB::table('payments')
                        ->where('id', $payment->id)
                        ->update([
                            'payment_status' => 'paid',
                            'transaction_id' => $notification->transaction_id
                                ?? $payment->transaction_id,
                            'paid_at' => now(),
                            'gateway_response' => $gatewayResponse,
                            'updated_at' => now(),
                        ]);

                    DB::table('orders')
                        ->where('id', $order->id)
                        ->update([
                            'payment_status' => 'paid',
                            'order_status' => 'processing',
                            'updated_at' => now(),
                        ]);

                    DB::table('order_status_histories')->insert([
                        'order_id' => $order->id,
                        'user_id' => null,
                        'status' => 'processing',
                        'note' => 'Pembayaran Midtrans berhasil.',
                        'created_at' => now(),
                    ]);

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | Pembayaran gagal, dibatalkan, atau kedaluwarsa
                |--------------------------------------------------------------------------
                */

                if (in_array($transactionStatus, ['deny', 'cancel', 'expire'], true)) {

                    // Jangan pernah mengubah pembayaran yang sudah berhasil.
                    if ($payment->payment_status === 'paid') {
                        return;
                    }

                    $status = $transactionStatus === 'expire'
                        ? 'expired'
                        : 'failed';

                    // Hindari membuat riwayat berulang untuk status yang sama.
                    if (
                        $payment->payment_status === $status
                        && $order->order_status === 'cancelled'
                    ) {
                        return;
                    }

                    DB::table('payments')
                        ->where('id', $payment->id)
                        ->update([
                            'payment_status' => $status,
                            'transaction_id' => $notification->transaction_id
                                ?? $payment->transaction_id,
                            'gateway_response' => $gatewayResponse,
                            'updated_at' => now(),
                        ]);

                    DB::table('orders')
                        ->where('id', $order->id)
                        ->update([
                            'payment_status' => $status,
                            'order_status' => 'cancelled',
                            'updated_at' => now(),
                        ]);

                    DB::table('order_status_histories')->insert([
                        'order_id' => $order->id,
                        'user_id' => null,
                        'status' => 'cancelled',
                        'note' => 'Pembayaran gagal, dibatalkan, atau kedaluwarsa.',
                        'created_at' => now(),
                    ]);

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | Status pending atau challenge
                |--------------------------------------------------------------------------
                */

                if ($payment->payment_status !== 'paid') {
                    DB::table('payments')
                        ->where('id', $payment->id)
                        ->update([
                            'payment_status' => 'pending',
                            'gateway_response' => $gatewayResponse,
                            'updated_at' => now(),
                        ]);

                    DB::table('orders')
                        ->where('id', $order->id)
                        ->update([
                            'payment_status' => 'pending',
                            'updated_at' => now(),
                        ]);
                }
            });

            return response()->json([
                'message' => 'Notification processed successfully',
            ], 200);

        } catch (\Throwable $e) {

            Log::error('VELORA Midtrans notification error', [
                'message' => $e->getMessage(),
                'order_id' => $request->input('order_id'),
            ]);

            return response()->json([
                'message' => 'Notification processing failed',
            ], 500);
        }
    }
}
