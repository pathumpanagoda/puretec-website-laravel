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
            'download_type' => ['nullable', 'in:none,file,url'],
            'downloadUrl' => ['nullable', 'url', 'max:2048', 'required_if:download_type,url'],
            'app_file' => ['nullable', 'file', 'extensions:exe,msi,zip', 'max:'.config('puretec.uploads.app_max_size_kb')],
            'files.*' => ['nullable', 'image', 'max:'.config('puretec.uploads.max_size_kb')],
        ], [
            'downloadUrl.required_if' => 'Please enter a download link URL.',
            'downloadUrl.url' => 'Please enter a valid download link URL (starting with http:// or https://).',
            'app_file.extensions' => 'Only .exe, .msi, or .zip application files are allowed.',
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
        $icon = filled(trim($validated['icon'] ?? '')) ? trim($validated['icon']) : null;
        $downloadType = $validated['download_type'] ?? 'none';

        $isNew = empty($validated['id']);
        $service = $isNew ? null : FreeService::findOrFail($validated['id']);

        $downloadPayload = $this->resolveDownloadPayload($request, $validated, $downloadType, $service);
        if ($downloadPayload instanceof JsonResponse) {
            return $downloadPayload;
        }

        if ($isNew) {
            $service = FreeService::create(array_merge([
                'title' => trim($validated['title']),
                'description' => trim($validated['description']),
                'icon' => $icon,
                'imageUrl' => $mainImage,
            ], $downloadPayload));

            foreach (array_slice($uploadedUrls, 1) as $url) {
                FreeServiceImage::create([
                    'freeServiceId' => $service->id,
                    'imageUrl' => $url,
                ]);
            }
        } else {
            $updateData = array_merge([
                'title' => trim($validated['title']),
                'description' => trim($validated['description']),
                'icon' => $icon,
            ], $downloadPayload);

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

    /**
     * Resolve downloadUrl / downloadFile / downloadFileName fields and clean up replaced files.
     *
     * @return array<string, string|null>|JsonResponse
     */
    private function resolveDownloadPayload(
        Request $request,
        array $validated,
        string $downloadType,
        ?FreeService $existingService
    ): array|JsonResponse {
        if ($downloadType === 'file') {
            if ($request->hasFile('app_file') && $request->file('app_file')->isValid()) {
                $appFile = $request->file('app_file');
                $storedPath = $this->storeUploadedFile($appFile, 'apps');
                $originalName = basename($appFile->getClientOriginalName());

                if ($existingService && $existingService->downloadFile) {
                    $this->deleteUploadedFile($existingService->downloadFile);
                }

                return [
                    'downloadUrl' => null,
                    'downloadFile' => $storedPath,
                    'downloadFileName' => $originalName,
                ];
            }

            if ($existingService && $existingService->downloadFile) {
                return [
                    'downloadUrl' => null,
                    'downloadFile' => $existingService->downloadFile,
                    'downloadFileName' => $existingService->downloadFileName,
                ];
            }

            return response()->json([
                'message' => 'Please select an application file (.exe, .msi, or .zip) to upload.',
                'errors' => ['app_file' => ['Please select an application file to upload.']],
            ], 422);
        }

        if ($existingService && $existingService->downloadFile) {
            $this->deleteUploadedFile($existingService->downloadFile);
        }

        if ($downloadType === 'url') {
            return [
                'downloadUrl' => trim($validated['downloadUrl']),
                'downloadFile' => null,
                'downloadFileName' => null,
            ];
        }

        return [
            'downloadUrl' => null,
            'downloadFile' => null,
            'downloadFileName' => null,
        ];
    }

    public function destroy(string $id): JsonResponse
    {
        $service = FreeService::with('images')->find($id);

        if (! $service) {
            return response()->json(['error' => 'Service not found'], 404);
        }

        $this->deleteUploadedFile($service->imageUrl);
        $this->deleteUploadedFile($service->downloadFile);
        foreach ($service->images as $img) {
            $this->deleteUploadedFile($img->imageUrl);
        }

        $service->delete();

        return response()->json(['success' => true]);
    }
}
