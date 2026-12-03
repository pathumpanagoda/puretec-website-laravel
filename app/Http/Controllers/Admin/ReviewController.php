<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::with('product')->orderByDesc('createdAt')->get();

        return view('admin.reviews.index', compact('reviews'));
    }

    public function create(): View
    {
        $products = Product::orderBy('name')->get(['id', 'name']);

        return view('admin.reviews.create', compact('products'));
    }

    public function edit(string $id): View|RedirectResponse
    {
        $review = Review::find($id);

        if (! $review) {
            return redirect()->route('admin.reviews.index');
        }

        $products = Product::orderBy('name')->get(['id', 'name']);

        return view('admin.reviews.edit', compact('review', 'products'));
    }

    public function save(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'string'],
            'productId' => ['required', 'string', 'exists:products,id'],
            'customerName' => ['required', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string'],
        ]);

        if (empty($validated['id'])) {
            $review = Review::create($validated);
        } else {
            $review = Review::findOrFail($validated['id']);
            $review->update($validated);
        }

        return response()->json(['success' => true, 'id' => $review->id]);
    }

    public function destroy(string $id): JsonResponse
    {
        $review = Review::find($id);

        if (! $review) {
            return response()->json(['error' => 'Review not found'], 404);
        }

        $review->delete();

        return response()->json(['success' => true]);
    }
}
