<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\MiniSlider;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $sliders = Slider::activo()->ordenado()->get();
        $miniSliders = MiniSlider::activo()->ordenados()->get();
        $productosDestacados = Product::where('destacado', true)
            ->with('category')
            ->latest()
            ->take(8)
            ->get();
        $categories = Category::withCount('products')->get();

        return view('home', compact('sliders', 'miniSliders', 'productosDestacados', 'categories'));
    }
}
