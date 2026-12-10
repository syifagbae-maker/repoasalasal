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
            ->leftJoin('users', 'reviews.user_id', '=', 'users.id')
            ->leftJoin('products', 'reviews.product_id', '=', 'products.id')
            ->select(
                'reviews.*',
                'users.name as customer_name',
                'products.name as product_name'
            )
            ->orderByDesc('reviews.created_at');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('users.name', 'like', "%{$search}%")
                  ->orWhere('products.name', 'like', "%{$search}%")
                  ->orWhere('reviews.comment', 'like', "%{$search}%");
            });
        }

        if ($request->status === 'approved') {
            $query->where('reviews.is_approved', 1);
        } elseif ($request->status === 'pending') {
            $query->where('reviews.is_approved', 0);
        }

        $reviews = $query->paginate(12)->withQueryString();

        $totalReviews = DB::table('reviews')->count();
        $pendingReviews = DB::table('reviews')->where('is_approved', 0)->count();
        $approvedReviews = DB::table('reviews')->where('is_approved', 1)->count();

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
            ->leftJoin('users', 'reviews.user_id', '=', 'users.id')
            ->leftJoin('products', 'reviews.product_id', '=', 'products.id')
            ->select(
                'reviews.*',
                'users.name as customer_name',
                'users.email as customer_email',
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

        $exists = DB::table('reviews')->where('id', $id)->exists();
        abort_if(!$exists, 404);

        DB::table('reviews')->where('id', $id)->update([
            'is_approved' => $validated['is_approved'],
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.reviews.show', $id)
            ->with(
                'success',
                $validated['is_approved']
                    ? 'Ulasan berhasil disetujui.'
                    : 'Ulasan ditandai belum disetujui.'
            );
    }

    public function destroy($id)
    {
        $deleted = DB::table('reviews')->where('id', $id)->delete();

        abort_if(!$deleted, 404);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Ulasan berhasil dihapus.');
    }
}