<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('stock', '>=', 0);

        // Búsqueda por nombre o descripción
        if ($request->filled('buscar')) {
            $searchTerm = $request->buscar;
            $query->where(function($q) use ($searchTerm) {
                $q->where('nombre', 'like', '%' . $searchTerm . '%')
                  ->orWhere('descripcion', 'like', '%' . $searchTerm . '%');
            });
        }

        // Filtrar por categoría
        if ($request->filled('categoria')) {
            $query->where('category_id', $request->categoria);
        }

        // Filtrar por productos en oferta
        if ($request->filled('oferta') && $request->oferta == '1') {
            $query->where('en_oferta', true);
        }

        // Ordenar por precio
        if ($request->filled('orden')) {
            if ($request->orden == 'precio_asc') {
                $query->orderBy('precio_venta', 'asc');
            } elseif ($request->orden == 'precio_desc') {
                $query->orderBy('precio_venta', 'desc');
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        $products = $query->paginate(12);
        $categories = Category::all();

        return view('products.index', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->with(['category', 'images'])
            ->firstOrFail();

        $productosRelacionados = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('stock', '>', 0)
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'productosRelacionados'));
    }
}
