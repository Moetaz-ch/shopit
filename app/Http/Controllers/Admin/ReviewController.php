<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with('product')->latest()->paginate(25);
        $view = view('admin.reviews', compact('reviews'))->render();
        Review::whereIn('id', $reviews->pluck('id'))->whereNull('seen_at')->update(['seen_at' => now()]);

        return response($view);
    }

    public function toggle(Review $review)
    {
        $review->update(['is_approved' => ! $review->is_approved]);

        return back()->with('success', __('ui.saved'));
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', __('ui.deleted'));
    }
}
