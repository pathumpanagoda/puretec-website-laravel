<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\CustomerFeedback;
use App\Models\FreeService;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products' => Product::count(),
            'services' => FreeService::count(),
            'feedbacks' => CustomerFeedback::count(),
            'messages' => ContactMessage::where('isRead', 0)->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
