<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Region;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();

        return view('services.index', compact('services'));
    }

    public function show(string $service)
    {
        $services = Service::all();
        $service = $services->firstWhere('slug', $service);

        abort_unless($service, 404);

        $products = match ($service->productCategory) {
            null => collect(),
            'All' => Product::featured(),
            default => Product::all()->where('category', $service->productCategory),
        };

        return view('services.show', [
            'service' => $service,
            'products' => $products->take(4)->values(),
            'regions' => Region::all(),
            'others' => $services->reject(fn (Service $item) => $item->slug === $service->slug)->values(),
        ]);
    }
}
