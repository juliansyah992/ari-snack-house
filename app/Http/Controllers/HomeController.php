<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the public landing page.
     */
    public function index(): View
    {
        $featuredProducts = Product::with('category')
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::withCount('products')->get();

        return view('public.index', compact('featuredProducts', 'categories'));
    }

    /**
     * Display the About Us page.
     */
    public function about(): View
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();

        return view('public.about', compact('totalProducts', 'totalCategories'));
    }

    /**
     * Display the public product catalog with search and category filtering.
     */
    public function products(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $categoryId = $request->input('category');

        $products = Product::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::withCount('products')->orderBy('name')->get();

        return view('public.products', compact('products', 'categories', 'search', 'categoryId'));
    }

    /**
     * Display a single product's detail page.
     */
    public function show(Product $product): View
    {
        $product->load('category');

        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(3)
            ->get();

        return view('public.show', compact('product', 'relatedProducts'));
    }
}
