<?php
namespace App\Http\Controllers;
use App\Models\Product;

class StoreController extends Controller
{
    public function index()
    {
        $products = Product::all();
        $grouped = $products->groupBy('name')->map(function ($items, $name) {
            $first = $items->first();
            return [
                'name' => $name,
                'slug' => $first->slug,
                'image' => $first->image,
                'description' => $first->description,
                'min_price' => $items->min('price'),
                'out_of_stock' => $items->every(fn($p) => $p->isOutOfStock()),
                'variants' => $items,
                'badge' => $name === 'ChipsBrow' ? 'Best Seller' : 'New',
            ];
        });
        return view('store.index', compact('grouped'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $variants = Product::where('name', $product->name)->get();
        return view('store.show', compact('product', 'variants'));
    }
}
