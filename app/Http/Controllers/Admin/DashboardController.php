<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with summary statistics.
     */
    public function index(): View
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $averagePrice = (float) Product::avg('price');
        $recentProducts = Product::with('category')->latest()->take(5)->get();
        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'averagePrice',
            'recentProducts',
            'categories'
        ));
    }
}
