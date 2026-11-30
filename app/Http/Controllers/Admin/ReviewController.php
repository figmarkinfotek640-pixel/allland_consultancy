<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Review::query();

            if ($request->filled('status')) {
                if ($request->status === 'active') {
                    $query->where('is_active', true);
                } elseif ($request->status === 'inactive') {
                    $query->where('is_active', false);
                }
            }

            if ($request->filled('rating')) {
                $query->where('rating', (int) $request->rating);
            }

            if ($request->filled('search')) {
                $term = '%' . $request->search . '%';
                $query->where(function ($q) use ($term) {
                    $q->where('author_name', 'like', $term)
                      ->orWhere('review_text', 'like', $term)
                      ->orWhere('badge', 'like', $term)
                      ->orWhere('location_tag', 'like', $term);
                });
            }

            $totalCount = Review::count();
            $activeCount = Review::where('is_active', true)->count();
            $fiveStarCount = Review::where('rating', 5)->count();

            $reviews = $query->orderBy('display_order', 'asc')->latest('id')->paginate(10);
        } catch (\Throwable $e) {
            $reviews = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10);
            $totalCount = 0;
            $activeCount = 0;
            $fiveStarCount = 0;
            session()->flash('error', 'The reviews database table has not been created yet. Please run: php artisan migrate --force');
        }

        return view('admin.reviews.index', compact('reviews', 'totalCount', 'activeCount', 'fiveStarCount'));
    }

    public function create()
    {
        return view('admin.reviews.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'author_name' => 'required|string|max:150',
            'rating' => 'required|integer|min:1|max:5',
            'badge' => 'nullable|string|max:100',
            'location_tag' => 'nullable|string|max:150',
            'review_date' => 'nullable|string|max:80',
            'google_review_url' => 'nullable|url|max:1000',
            'review_text' => 'required|string',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['display_order'] = $validated['display_order'] ?? 0;

        Review::create($validated);

        return redirect()->route('admin.reviews.index')->with('success', 'Google review added successfully.');
    }

    public function edit(Review $review)
    {
        return view('admin.reviews.edit', compact('review'));
    }

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'author_name' => 'required|string|max:150',
            'rating' => 'required|integer|min:1|max:5',
            'badge' => 'nullable|string|max:100',
            'location_tag' => 'nullable|string|max:150',
            'review_date' => 'nullable|string|max:80',
            'google_review_url' => 'nullable|url|max:1000',
            'review_text' => 'required|string',
            'display_order' => 'nullable|integer',
            'is_active' => 'nullable',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['display_order'] = $validated['display_order'] ?? 0;

        $review->update($validated);

        return redirect()->route('admin.reviews.index')->with('success', 'Google review updated successfully.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()->route('admin.reviews.index')->with('success', 'Review deleted successfully.');
    }

    public function toggleActive(Review $review)
    {
        $review->update(['is_active' => !$review->is_active]);

        return redirect()->back()->with('success', 'Review visibility updated.');
    }

    public function syncGoogle(\App\Services\GooglePlacesService $service)
    {
        $result = $service->sync();

        if ($result['success']) {
            return redirect()->route('admin.reviews.index')->with('success', $result['message']);
        }

        return redirect()->route('admin.reviews.index')->with('error', $result['message']);
    }
}
