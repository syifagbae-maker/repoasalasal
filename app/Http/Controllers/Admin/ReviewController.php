<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('reviews')
            ->join('users', 'reviews.user_id', '=', 'users.id')
            ->join('products', 'reviews.product_id', '=', 'products.id')
            ->select(
                'reviews.*',
                'users.name as user_name',
                'products.name as product_name'
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                    ->orWhere('products.name', 'like', "%{$search}%")
                    ->orWhere('reviews.comment', 'like', "%{$search}%");
            });
        }

        if ($request->status === 'pending') {
            $query->where('reviews.is_approved', 0);
        } elseif ($request->status === 'approved') {
            $query->where('reviews.is_approved', 1);
        }

        $reviews = $query
            ->orderByDesc('reviews.created_at')
            ->paginate(12)
            ->withQueryString();

        $totalReviews = DB::table('reviews')->count();

        $pendingReviews = DB::table('reviews')
            ->where('is_approved', 0)
            ->count();

        $approvedReviews = DB::table('reviews')
            ->where('is_approved', 1)
            ->count();

        return view('admin.reviews.index', compact(
            'reviews',
            'totalReviews',
            'pendingReviews',
            'approvedReviews'
        ));
    }

    public function show($id)
    {
        $review = DB::table('reviews')
            ->join('users', 'reviews.user_id', '=', 'users.id')
            ->join('products', 'reviews.product_id', '=', 'products.id')
            ->select(
                'reviews.*',
                'users.name as user_name',
                'users.email as user_email',
                'products.name as product_name'
            )
            ->where('reviews.id', $id)
            ->first();

        abort_if(!$review, 404);

        return view('admin.reviews.show', compact('review'));
    }

    public function updateApproval(Request $request, $id)
    {
        $validated = $request->validate([
            'is_approved' => ['required', 'boolean'],
        ]);

        $review = DB::table('reviews')
            ->where('id', $id)
            ->first();

        abort_if(!$review, 404);

        DB::table('reviews')
            ->where('id', $id)
            ->update([
                'is_approved' => $validated['is_approved'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Status ulasan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $review = DB::table('reviews')
            ->where('id', $id)
            ->first();

        abort_if(!$review, 404);

        DB::table('reviews')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}
