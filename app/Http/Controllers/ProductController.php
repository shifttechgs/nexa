<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::all();
        $categories = $products->countBy('category');

        // ?category= deep-links from the home page; unknown values fall back to "All"
        $activeCategory = $categories->has($request->query('category')) ? $request->query('category') : 'All';

        return view('products.index', compact('products', 'categories', 'activeCategory'));
    }

    /**
     * The catalogue as JSON for AI agents and other software (listed in llms.txt and the
     * ARD manifest). Prices aren't published; every item is quoted on request.
     */
    public function json(): JsonResponse
    {
        return response()->json([
            'publisher' => 'Nexa Mining and Engineering Services',
            'url' => route('products.index'),
            'quote' => [
                'url' => route('contact').'#quote-form',
                'email' => 'info@nexaminingservices.com',
                'note' => 'Prices are quoted on request. Send product names, SKUs and quantities.',
            ],
            'products' => Product::all()->map(fn (Product $product) => array_filter([
                'sku' => $product->sku,
                'name' => $product->name,
                'category' => $product->category,
                'summary' => $product->summary,
                'specs' => $product->specs ?: null,
                'url' => route('products.show', $product),
                'image' => $product->imageUrl(),
            ]))->values(),
        ], options: JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
            ->header('Cache-Control', 'public, max-age=3600');
    }

    public function show(string $product)
    {
        $product = Product::findBySlug($product);

        abort_unless($product, 404);

        $related = Product::all()
            ->where('category', $product->category)
            ->reject(fn (Product $item) => $item->slug === $product->slug)
            ->take(4);

        return view('products.show', compact('product', 'related'));
    }
}
