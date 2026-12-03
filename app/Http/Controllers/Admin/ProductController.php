<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $products = Product::orderByDesc('createdAt')->get();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        return view('admin.products.create');
    }

    public function edit(string $id): View|RedirectResponse
    {
        $product = Product::with('images')->find($id);

        if (! $product) {
            return redirect()->route('admin.products.index');
        }

        return view('admin.products.edit', compact('product'));
    }

    public function save(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'price' => ['nullable', 'string', 'max:100'],
            'files.*' => ['nullable', 'image', 'max:'.config('puretec.uploads.max_size_kb')],
        ]);

        $uploadedUrls = [];
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                if ($file->isValid()) {
                    $uploadedUrls[] = $this->storeUploadedImage($file);
                }
            }
        }

        $mainImage = $uploadedUrls[0] ?? null;
        $category = trim($validated['category'] ?? '') ?: 'General';
        $price = trim($validated['price'] ?? '');

        if (empty($validated['id'])) {
            $product = Product::create([
                'name' => trim($validated['name']),
                'description' => trim($validated['description']),
                'category' => $category,
                'price' => $price,
                'imageUrl' => $mainImage,
            ]);

            foreach (array_slice($uploadedUrls, 1) as $url) {
                ProductImage::create([
                    'productId' => $product->id,
                    'imageUrl' => $url,
                ]);
            }
        } else {
            $product = Product::findOrFail($validated['id']);

            $updateData = [
                'name' => trim($validated['name']),
                'description' => trim($validated['description']),
                'category' => $category,
                'price' => $price,
            ];

            if ($mainImage) {
                $updateData['imageUrl'] = $mainImage;
            }

            $product->update($updateData);

            foreach (array_slice($uploadedUrls, 1) as $url) {
                ProductImage::create([
                    'productId' => $product->id,
                    'imageUrl' => $url,
                ]);
            }
        }

        return response()->json(['success' => true]);
    }

    public function destroy(string $id): JsonResponse
    {
        $product = Product::with('images')->find($id);

        if (! $product) {
            return response()->json(['error' => 'Product not found'], 404);
        }

        $this->deleteUploadedFile($product->imageUrl);
        foreach ($product->images as $img) {
            $this->deleteUploadedFile($img->imageUrl);
        }

        $product->delete();

        return response()->json(['success' => true]);
    }
}
