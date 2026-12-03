<?php

namespace App\Http\Controllers;

use App\Models\Partner;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $products = Product::orderByDesc('createdAt')->limit(3)->get();
        $partners = Partner::orderByDesc('createdAt')->get();

        return view('pages.home', compact('products', 'partners'));
    }
}
