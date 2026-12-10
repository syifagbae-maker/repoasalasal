<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('users')
            ->leftJoin('roles', 'users.role_id', '=', 'roles.id')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'users.phone',
                'users.profile_image',
                'users.is_active',
                'users.created_at',
                'roles.name as role_name'
            )
            ->where('roles.name', 'customer');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%")
                    ->orWhere('users.phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('users.is_active', $request->status);
        }

        $customers = $query
            ->orderByDesc('users.created_at')
            ->paginate(10)
            ->withQueryString();

        $totalCustomers = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->where('roles.name', 'customer')
            ->count();

        $activeCustomers = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->where('roles.name', 'customer')
            ->where('users.is_active', 1)
            ->count();

        $inactiveCustomers = $totalCustomers - $activeCustomers;

        return view('admin.customers.index', compact(
            'customers',
            'totalCustomers',
            'activeCustomers',
            'inactiveCustomers'
        ));
    }

    public function show($id)
    {
        $customer = DB::table('users')
            ->leftJoin('roles', 'users.role_id', '=', 'roles.id')
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'users.phone',
                'users.profile_image',
                'users.is_active',
                'users.email_verified_at',
                'users.created_at',
                'roles.name as role_name'
            )
            ->where('users.id', $id)
            ->where('roles.name', 'customer')
            ->first();

        abort_if(!$customer, 404);

        $orderCount = DB::table('orders')
            ->where('user_id', $id)
            ->count();

        $totalSpent = DB::table('orders')
            ->where('user_id', $id)
            ->whereNotIn('order_status', ['cancelled', 'canceled'])
            ->sum('total_amount');

        return view('admin.customers.show', compact(
            'customer',
            'orderCount',
            'totalSpent'
        ));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'is_active' => ['required', 'boolean'],
        ]);

        $customer = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->where('users.id', $id)
            ->where('roles.name', 'customer')
            ->select('users.id')
            ->first();

        abort_if(!$customer, 404);

        DB::table('users')
            ->where('id', $id)
            ->update([
                'is_active' => $request->boolean('is_active'),
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.customers.show', $id)
            ->with('success', 'Status pelanggan berhasil diperbarui.');
    }
}
