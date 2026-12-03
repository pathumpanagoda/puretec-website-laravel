<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\FreeService;
use App\Models\FreeServiceImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FreeServiceController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $services = FreeService::orderByDesc('createdAt')->get();

        return view('admin.free-services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.free-services.create');
    }

    public function edit(string $id): View|RedirectResponse
    {
        $service = FreeService::with('images')->find($id);

        if (! $service) {
            return redirect()->route('admin.free-services.index');
        }

        return view('admin.free-services.edit', compact('service'));
    }

    public function save(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'string'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:10'],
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
        $icon = trim($validated['icon'] ?? '') ?: '⚡';

        if (empty($validated['id'])) {
            $service = FreeService::create([
                'title' => trim($validated['title']),
                'description' => trim($validated['description']),
                'icon' => $icon,
                'imageUrl' => $mainImage,
            ]);

            foreach (array_slice($uploadedUrls, 1) as $url) {
                FreeServiceImage::create([
                    'freeServiceId' => $service->id,
                    'imageUrl' => $url,
                ]);
            }
        } else {
            $service = FreeService::findOrFail($validated['id']);

            $updateData = [
                'title' => trim($validated['title']),
                'description' => trim($validated['description']),
                'icon' => $icon,
            ];

            if ($mainImage) {
                $updateData['imageUrl'] = $mainImage;
            }

            $service->update($updateData);

            foreach (array_slice($uploadedUrls, 1) as $url) {
                FreeServiceImage::create([
                    'freeServiceId' => $service->id,
                    'imageUrl' => $url,
                ]);
            }
        }

        return response()->json(['success' => true]);
    }

    public function destroy(string $id): JsonResponse
    {
        $service = FreeService::with('images')->find($id);

        if (! $service) {
            return response()->json(['error' => 'Service not found'], 404);
        }

        $this->deleteUploadedFile($service->imageUrl);
        foreach ($service->images as $img) {
            $this->deleteUploadedFile($img->imageUrl);
        }

        $service->delete();

        return response()->json(['success' => true]);
    }
}
