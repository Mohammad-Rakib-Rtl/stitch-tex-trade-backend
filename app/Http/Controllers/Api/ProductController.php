<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function store(Request $r){
        $path = $r->file('image')->store('products','public');

        return Product::create([
            'image'=>$path,
            'category_id'=>$r->category_id
        ]);
    }

    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->category, function ($q) use ($request) {
                $q->whereHas('category', function ($c) use ($request) {
                    $c->where('name', $request->category);
                });
            })
            ->get();

        return response()->json($products);
    }
}
