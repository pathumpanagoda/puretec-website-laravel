<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $partners = Partner::orderByDesc('createdAt')->get();

        return view('admin.partners.index', compact('partners'));
    }

    public function create(): View
    {
        return view('admin.partners.create');
    }

    public function edit(string $id): View|RedirectResponse
    {
        $partner = Partner::find($id);

        if (! $partner) {
            return redirect()->route('admin.partners.index');
        }

        return view('admin.partners.edit', compact('partner'));
    }

    public function save(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:'.config('puretec.uploads.max_size_kb')],
        ]);

        $imageUrl = null;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $imageUrl = $this->storeUploadedImage($request->file('image'), 'partners');
        }

        if (empty($validated['id'])) {
            if (! $imageUrl) {
                return response()->json(['error' => 'Image is required for new partner'], 400);
            }

            $partner = Partner::create([
                'name' => trim($validated['name']),
                'imageUrl' => $imageUrl,
            ]);
        } else {
            $partner = Partner::findOrFail($validated['id']);

            $updateData = ['name' => trim($validated['name'])];
            if ($imageUrl) {
                $this->deleteUploadedFile($partner->imageUrl);
                $updateData['imageUrl'] = $imageUrl;
            }

            $partner->update($updateData);
        }

        return response()->json(['success' => true, 'id' => $partner->id]);
    }

    public function destroy(string $id): JsonResponse
    {
        $partner = Partner::find($id);

        if (! $partner) {
            return response()->json(['error' => 'Partner not found'], 404);
        }

        $this->deleteUploadedFile($partner->imageUrl);
        $partner->delete();

        return response()->json(['success' => true]);
    }
}
