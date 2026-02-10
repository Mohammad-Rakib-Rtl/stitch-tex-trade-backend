<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;




class ProductController extends Controller
{
    public function store(Request $r){

        $path=$r->file('image')->store('products','public');

        return Product::create([
            'category_id'=>$r->category_id,
            'image'=>$path
        ]);
    }

    public function index(Request $r){

        return Product::with('category')
        ->when($r->category,function($q)use($r){
            $q->whereHas('category',fn($c)=>$c->where('name',$r->category));
        })->get();
    }
}
