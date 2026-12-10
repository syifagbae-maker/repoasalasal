<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('coupons');

        if ($request->filled('search')) {
            $query->where('code', 'like', '%' . $request->search . '%');
        }

        if ($request->status === 'active') {
            $query->where('is_active', 1);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', 0);
        }

        $coupons = $query->orderByDesc('created_at')
            ->paginate(10)->withQueryString();

        $totalCoupons = DB::table('coupons')->count();
        $activeCoupons = DB::table('coupons')->where('is_active', 1)->count();

        return view('admin.promotions.index', compact(
            'coupons', 'totalCoupons', 'activeCoupons'
        ));
    }

    public function create()
    {
        return view('admin.promotions.coupon-form', ['coupon' => null]);
    }

    public function store(Request $request)
    {
        $data = $this->validateCoupon($request);

        $data['code'] = strtoupper($data['code']);
        $data['usage_count'] = 0;
        $data['is_active'] = $request->boolean('is_active');
        $data['created_at'] = now();
        $data['updated_at'] = now();

        DB::table('coupons')->insert($data);

        $this->log('create_coupon', 'Menambahkan kupon ' . $data['code']);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Kupon berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $coupon = DB::table('coupons')->find($id);
        abort_if(!$coupon, 404);

        return view('admin.promotions.coupon-form', compact('coupon'));
    }

    public function update(Request $request, $id)
    {
        $coupon = DB::table('coupons')->find($id);
        abort_if(!$coupon, 404);

        $data = $this->validateCoupon($request, $id);
        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = $request->boolean('is_active');
        $data['updated_at'] = now();

        DB::table('coupons')->where('id', $id)->update($data);

        $this->log('update_coupon', 'Mengubah kupon ' . $data['code']);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Kupon berhasil diperbarui.');
    }

    public function toggle($id)
    {
        $coupon = DB::table('coupons')->find($id);
        abort_if(!$coupon, 404);

        DB::table('coupons')->where('id', $id)->update([
            'is_active' => !$coupon->is_active,
            'updated_at' => now()
        ]);

        $this->log('toggle_coupon', 'Mengubah status kupon ' . $coupon->code);

        return back()->with('success', 'Status kupon berhasil diubah.');
    }

    public function destroy($id)
    {
        $coupon = DB::table('coupons')->find($id);
        abort_if(!$coupon, 404);

        DB::table('coupons')->where('id', $id)->delete();

        $this->log('delete_coupon', 'Menghapus kupon ' . $coupon->code);

        return back()->with('success', 'Kupon berhasil dihapus.');
    }

    private function validateCoupon(Request $request, $id = null)
    {
        return $request->validate([
            'code' => [
                'required', 'string', 'max:50',
                Rule::unique('coupons', 'code')->ignore($id)
            ],
            'description' => 'nullable|string|max:255',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0.01',
            'minimum_purchase' => 'nullable|numeric|min:0',
            'maximum_discount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'is_active' => 'nullable|boolean',
        ]);
    }

    private function log($action, $description)
    {
        DB::table('admin_activity_logs')->insert([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'ip_address' => request()->ip(),
            'created_at' => now(),
        ]);
    }
}
