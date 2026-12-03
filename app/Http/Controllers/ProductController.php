<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::orderByDesc('createdAt')->get();

        $categories = $products->pluck('category')
            ->filter()
            ->unique()
            ->values()
            ->prepend('All');

        $currentCategory = $request->query('category', 'All');

        $filteredProducts = $currentCategory === 'All'
            ? $products
            : $products->where('category', $currentCategory)->values();

        return view('pages.products', compact('products', 'categories', 'currentCategory', 'filteredProducts'));
    }

    public function show(string $id): View|RedirectResponse
    {
        $product = Product::with(['images', 'reviews'])->find($id);

        if (! $product) {
            return redirect()->route('products.index');
        }

        $allImages = collect();
        if ($product->imageUrl) {
            $allImages->push($product->imageUrl);
        }
        foreach ($product->images as $img) {
            $allImages->push($img->imageUrl);
        }

        return view('pages.product-detail', [
            'product' => $product,
            'allImages' => $allImages->all(),
            'reviews' => $product->reviews,
        ]);
    }

    public function storeReview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'productId' => ['required', 'string', 'exists:products,id'],
            'customerName' => ['required', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string'],
        ]);

        Review::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully',
        ]);
    }
}
