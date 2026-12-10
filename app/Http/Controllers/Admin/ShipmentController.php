<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ShipmentController extends Controller
{
    /**
     * Menampilkan daftar pengiriman dan statistik.
     */
    public function index(Request $request)
    {
        $query = DB::table('shipments')
            ->join('orders', 'shipments.order_id', '=', 'orders.id')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'shipments.*',
                'orders.order_number',
                'orders.recipient_name',
                'users.name as customer_name'
            );

        // Pencarian pengiriman
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('orders.order_number', 'like', "%{$search}%")
                    ->orWhere('shipments.tracking_number', 'like', "%{$search}%")
                    ->orWhere('orders.recipient_name', 'like', "%{$search}%")
                    ->orWhere('users.name', 'like', "%{$search}%");
            });
        }

        // Filter status pengiriman
        if ($request->filled('status')) {
            $query->where(
                'shipments.shipping_status',
                $request->status
            );
        }

        // Daftar pengiriman
        $shipments = $query
            ->orderByDesc('shipments.created_at')
            ->paginate(10)
            ->withQueryString();

        // Statistik seluruh pengiriman
        $totalShipments = DB::table('shipments')->count();

        $waitingShipments = DB::table('shipments')
            ->whereIn('shipping_status', ['waiting', 'pending'])
            ->count();

        $activeShipments = DB::table('shipments')
            ->whereIn('shipping_status', [
                'processing',
                'shipped',
                'in_transit',
            ])
            ->count();

        $deliveredShipments = DB::table('shipments')
            ->where('shipping_status', 'delivered')
            ->count();

        return view('admin.shipments.index', compact(
            'shipments',
            'totalShipments',
            'waitingShipments',
            'activeShipments',
            'deliveredShipments'
        ));
    }

    /**
     * Menampilkan detail pengiriman.
     */
    public function show($id)
    {
        $shipment = DB::table('shipments')
            ->join('orders', 'shipments.order_id', '=', 'orders.id')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'shipments.*',
                'orders.order_number',
                'orders.recipient_name',
                'orders.recipient_phone',
                'orders.shipping_address',
                'orders.order_status',
                'orders.total_amount',
                'users.name as customer_name',
                'users.email as customer_email'
            )
            ->where('shipments.id', $id)
            ->first();

        abort_if(!$shipment, 404);

        return view('admin.shipments.show', compact('shipment'));
    }

    /**
     * Memperbarui informasi dan status pengiriman.
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'courier' => [
                'required',
                'string',
                'max:100',
            ],

            'service' => [
                'nullable',
                'string',
                'max:100',
            ],

            'tracking_number' => [
                'nullable',
                'string',
                'max:150',
            ],

            'shipping_status' => [
                'required',
                Rule::in([
                    'waiting',
                    'processing',
                    'shipped',
                    'in_transit',
                    'delivered',
                    'failed',
                ]),
            ],
        ]);

        $shipment = DB::table('shipments')
            ->where('id', $id)
            ->first();

        abort_if(!$shipment, 404);

        $now = now();

        DB::transaction(function () use (
            $shipment,
            $validated,
            $now
        ) {
            $data = [
                'courier' => $validated['courier'],
                'service' => $validated['service'] ?: null,
                'tracking_number' => $validated['tracking_number'] ?: null,
                'shipping_status' => $validated['shipping_status'],
                'updated_at' => $now,
            ];

            // Waktu paket dikirim
            if (
                $validated['shipping_status'] === 'shipped'
                && !$shipment->shipped_at
            ) {
                $data['shipped_at'] = $now;
            }

            // Waktu paket diterima
            if (
                $validated['shipping_status'] === 'delivered'
                && !$shipment->delivered_at
            ) {
                $data['delivered_at'] = $now;
            }

            // Simpan data pengiriman
            DB::table('shipments')
                ->where('id', $shipment->id)
                ->update($data);

            // Sinkronisasi status pesanan
            if (
                in_array(
                    $validated['shipping_status'],
                    ['shipped', 'in_transit']
                )
            ) {
                DB::table('orders')
                    ->where('id', $shipment->order_id)
                    ->update([
                        'order_status' => 'shipped',
                        'updated_at' => $now,
                    ]);
            } elseif (
                $validated['shipping_status'] === 'delivered'
            ) {
                DB::table('orders')
                    ->where('id', $shipment->order_id)
                    ->update([
                        'order_status' => 'delivered',
                        'updated_at' => $now,
                    ]);
            }
        });

        return redirect()
            ->route('admin.shipments.show', $id)
            ->with(
                'success',
                'Data pengiriman berhasil diperbarui.'
            );
    }
}
