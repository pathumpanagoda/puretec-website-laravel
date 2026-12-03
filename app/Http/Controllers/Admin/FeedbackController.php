<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\CustomerFeedback;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    use HandlesUploads;

    public function index(): View
    {
        $feedbacks = CustomerFeedback::orderByDesc('createdAt')->get();

        return view('admin.feedbacks.index', compact('feedbacks'));
    }

    public function create(): View
    {
        return view('admin.feedbacks.create');
    }

    public function edit(string $id): View|RedirectResponse
    {
        $feedback = CustomerFeedback::find($id);

        if (! $feedback) {
            return redirect()->route('admin.feedbacks.index');
        }

        return view('admin.feedbacks.edit', compact('feedback'));
    }

    public function save(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'string'],
            'customerName' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'feedback' => ['required', 'string'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'file' => ['nullable', 'image', 'max:'.config('puretec.uploads.max_size_kb')],
        ]);

        $avatarUrl = null;
        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $avatarUrl = $this->storeUploadedImage($request->file('file'));
        }

        if (empty($validated['id'])) {
            CustomerFeedback::create([
                'customerName' => trim($validated['customerName']),
                'company' => trim($validated['company'] ?? ''),
                'feedback' => trim($validated['feedback']),
                'rating' => (int) $validated['rating'],
                'imageUrl' => $avatarUrl,
            ]);
        } else {
            $feedback = CustomerFeedback::findOrFail($validated['id']);

            $updateData = [
                'customerName' => trim($validated['customerName']),
                'company' => trim($validated['company'] ?? ''),
                'feedback' => trim($validated['feedback']),
                'rating' => (int) $validated['rating'],
            ];

            if ($avatarUrl) {
                $this->deleteUploadedFile($feedback->imageUrl);
                $updateData['imageUrl'] = $avatarUrl;
            }

            $feedback->update($updateData);
        }

        return response()->json(['success' => true]);
    }

    public function destroy(string $id): JsonResponse
    {
        $feedback = CustomerFeedback::find($id);

        if (! $feedback) {
            return response()->json(['error' => 'Feedback not found'], 404);
        }

        $this->deleteUploadedFile($feedback->imageUrl);
        $feedback->delete();

        return response()->json(['success' => true]);
    }
}
