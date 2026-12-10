<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('notifications')
            ->leftJoin('users', 'notifications.user_id', '=', 'users.id')
            ->select(
                'notifications.*',
                'users.name as customer_name',
                'users.email as customer_email'
            )
            ->orderByDesc('notifications.created_at');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('notifications.title', 'like', "%{$search}%")
                  ->orWhere('notifications.message', 'like', "%{$search}%")
                  ->orWhere('users.name', 'like', "%{$search}%");
            });
        }

        $notifications = $query->paginate(15)->withQueryString();

        $totalNotifications = DB::table('notifications')->count();
        $unreadNotifications = DB::table('notifications')
            ->where('is_read', 0)
            ->count();

        return view('admin.notifications.index', compact(
            'notifications',
            'totalNotifications',
            'unreadNotifications'
        ));
    }

    public function create()
    {
        $customers = DB::table('users')
            ->join('roles', 'users.role_id', '=', 'roles.id')
            ->where('roles.name', 'customer')
            ->where('users.is_active', 1)
            ->select('users.id', 'users.name', 'users.email')
            ->orderBy('users.name')
            ->get();

        return view('admin.notifications.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient' => ['required', 'string'],
            'title' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
            'type' => ['required', 'in:info,promo,order'],
        ]);

        if ($validated['recipient'] === 'all') {
            $customerIds = DB::table('users')
                ->join('roles', 'users.role_id', '=', 'roles.id')
                ->where('roles.name', 'customer')
                ->where('users.is_active', 1)
                ->pluck('users.id');
        } else {
            $customerIds = DB::table('users')
                ->join('roles', 'users.role_id', '=', 'roles.id')
                ->where('roles.name', 'customer')
                ->where('users.is_active', 1)
                ->where('users.id', $validated['recipient'])
                ->pluck('users.id');
        }

        if ($customerIds->isEmpty()) {
            return back()
                ->withInput()
                ->withErrors([
                    'recipient' => 'Pelanggan aktif tidak ditemukan.',
                ]);
        }

        $now = now();

        $rows = $customerIds->map(fn ($customerId) => [
            'user_id' => $customerId,
            'title' => $validated['title'],
            'message' => $validated['message'],
            'type' => $validated['type'],
            'is_read' => 0,
            'read_at' => null,
            'created_at' => $now,
        ])->all();

        DB::table('notifications')->insert($rows);

        return redirect()
            ->route('admin.notifications.index')
            ->with(
                'success',
                'Notifikasi berhasil dikirim kepada ' . count($rows) . ' pelanggan.'
            );
    }

    public function markAsRead($id)
    {
        $notification = DB::table('notifications')
            ->where('id', $id)
            ->first();

        abort_if(!$notification, 404);

        DB::table('notifications')
            ->where('id', $id)
            ->update([
                'is_read' => 1,
                'read_at' => now(),
            ]);

        return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    public function destroy($id)
    {
        $deleted = DB::table('notifications')
            ->where('id', $id)
            ->delete();

        abort_if(!$deleted, 404);

        return redirect()
            ->route('admin.notifications.index')
            ->with('success', 'Notifikasi berhasil dihapus.');
    }
}