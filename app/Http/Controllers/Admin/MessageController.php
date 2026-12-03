<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(): View
    {
        $messages = ContactMessage::orderByDesc('createdAt')->get();

        return view('admin.messages.index', compact('messages'));
    }

    public function action(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:read,delete'],
            'id' => ['required', 'string'],
        ]);

        $message = ContactMessage::find($validated['id']);

        if (! $message) {
            return response()->json(['error' => 'Message not found'], 404);
        }

        if ($validated['action'] === 'read') {
            $message->update(['isRead' => true]);
        } else {
            $message->delete();
        }

        return response()->json(['success' => true]);
    }
}
