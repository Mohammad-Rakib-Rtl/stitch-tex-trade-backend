<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function store(Request $r){
        return Category::create(['name'=>$r->name]);
    }

    public function index(){
        return Category::all();
    }
}
