<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

/**
 * Halaman depan toko.
 */
class HomeController extends Controller
{
    public function __invoke()
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->limit(8)
            ->get();

        $products = Product::query()
            ->active()
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->with(['category', 'primaryImage'])
            ->latest()
            ->take(8)
            ->get();

        return view('shop.home', compact('categories', 'products'));
    }
}
