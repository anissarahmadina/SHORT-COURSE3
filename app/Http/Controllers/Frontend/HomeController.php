<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Material;

class HomeController extends Controller
{
    public function index()
    {
        return view('frontend.home', [
            'categories'     => Category::withCount('materials')->orderBy('name')->get(),
            'latestMaterials' => Material::with('category')->where('is_published', true)->latest()->take(6)->get(),
            'totalMaterials' => Material::where('is_published', true)->count(),
            'totalCategories' => Category::count(),
        ]);
    }
}