<?php

namespace App\Http\Controllers;

use App\Models\FreeService;
use App\Models\FreeServiceReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FreeServiceController extends Controller
{
    public function index(): View
    {
        $services = FreeService::orderByDesc('createdAt')->get();

        return view('pages.free-services', compact('services'));
    }

    public function show(string $id): View|RedirectResponse
    {
        $service = FreeService::with(['images', 'reviews'])->find($id);

        if (! $service) {
            return redirect()->route('free-services.index');
        }

        $allImages = collect();
        if ($service->imageUrl) {
            $allImages->push($service->imageUrl);
        }
        foreach ($service->images as $img) {
            $allImages->push($img->imageUrl);
        }

        return view('pages.free-service-detail', [
            'service' => $service,
            'allImages' => $allImages->all(),
            'reviews' => $service->reviews,
        ]);
    }

    public function storeReview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'freeServiceId' => ['required', 'string', 'exists:free_services,id'],
            'customerName' => ['required', 'string', 'max:255'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string'],
        ]);

        FreeServiceReview::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Review submitted successfully',
        ]);
    }
}
