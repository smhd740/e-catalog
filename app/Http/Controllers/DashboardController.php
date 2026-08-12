<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Tags;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products' => Product::count(),
            'categories' => Category::count(),
            'brands' => Brand::count(),
            'tags' => Tags::count(),
            'out_of_stock' => Product::where('stock_status', 'outofstock')->count(),
        ];

        $recentProducts = Product::latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentProducts'));
    }
}
