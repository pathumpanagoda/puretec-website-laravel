<?php

namespace App\Http\Controllers;

use App\Models\CustomerFeedback;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function index(): View
    {
        $feedbacks = CustomerFeedback::orderByDesc('createdAt')->get();

        return view('pages.feedbacks', compact('feedbacks'));
    }
}
