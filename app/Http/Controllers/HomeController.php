<?php

namespace App\Http\Controllers;

use App\Models\CustomerFeedback;
use App\Models\Partner;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $products = Product::orderByDesc('createdAt')->limit(3)->get();
        $partners = Partner::orderByDesc('createdAt')->get();
        $feedbacks = CustomerFeedback::orderByDesc('createdAt')->limit(3)->get();

        return view('pages.home', compact('products', 'partners', 'feedbacks'));
    }
}
