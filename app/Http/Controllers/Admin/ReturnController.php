<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReturnController extends Controller
{
    /**
     * Menampilkan daftar retur dan statistik.
     */
    public function index(Request $request)
    {
        $query = DB::table('return_requests')
            ->join('orders', 'return_requests.order_id', '=', 'orders.id')
            ->leftJoin('users', 'return_requests.user_id', '=', 'users.id')
            ->select(
                'return_requests.*',
                'orders.order_number',
                'orders.recipient_name',
                'users.name as customer_name'
            );

        // Pencarian retur
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('orders.order_number', 'like', "%{$search}%")
                    ->orWhere('users.name', 'like', "%{$search}%")
                    ->orWhere('orders.recipient_name', 'like', "%{$search}%");
            });
        }

        // Filter status pengajuan
        if ($request->filled('status')) {
            $query->where(
                'return_requests.request_status',
                $request->status
            );
        }

        // Daftar pengajuan retur
        $returns = $query
            ->orderByDesc('return_requests.created_at')
            ->paginate(10)
            ->withQueryString();

        // Statistik seluruh pengajuan retur
        $totalReturns = DB::table('return_requests')->count();

        $pendingReturns = DB::table('return_requests')
            ->where('request_status', 'pending')
            ->count();

        $approvedReturns = DB::table('return_requests')
            ->where('request_status', 'approved')
            ->count();

        $rejectedReturns = DB::table('return_requests')
            ->where('request_status', 'rejected')
            ->count();

        return view('admin.returns.index', compact(
            'returns',
            'totalReturns',
            'pendingReturns',
            'approvedReturns',
            'rejectedReturns'
        ));
    }

    /**
     * Menampilkan detail pengajuan retur.
     */
    public function show($id)
    {
        $return = DB::table('return_requests')
            ->join('orders', 'return_requests.order_id', '=', 'orders.id')
            ->leftJoin('users', 'return_requests.user_id', '=', 'users.id')
            ->select(
                'return_requests.*',
                'orders.order_number',
                'orders.recipient_name',
                'orders.recipient_phone',
                'orders.shipping_address',
                'orders.total_amount',
                'users.name as customer_name',
                'users.email as customer_email'
            )
            ->where('return_requests.id', $id)
            ->first();

        abort_if(!$return, 404);

        return view('admin.returns.show', compact('return'));
    }

    /**
     * Memperbarui status pengajuan retur dan refund.
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'request_status' => [
                'required',
                Rule::in([
                    'pending',
                    'approved',
                    'rejected',
                    'completed',
                ]),
            ],

            'refund_status' => [
                'required',
                Rule::in([
                    'not_requested',
                    'pending',
                    'processed',
                    'refunded',
                    'failed',
                ]),
            ],

            'refund_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'admin_note' => [
                'nullable',
                'string',
            ],
        ]);

        $return = DB::table('return_requests')
            ->where('id', $id)
            ->first();

        abort_if(!$return, 404);

        DB::table('return_requests')
            ->where('id', $id)
            ->update([
                'request_status' => $validated['request_status'],
                'refund_status' => $validated['refund_status'],
                'refund_amount' => $validated['refund_amount'] ?? 0,
                'admin_note' => $validated['admin_note'] ?? null,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.returns.show', $id)
            ->with(
                'success',
                'Pengajuan retur berhasil diperbarui.'
            );
    }
}
