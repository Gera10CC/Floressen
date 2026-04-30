<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $ventasHoy = Order::whereDate('fecha_pedido', today())->sum('total');
        $productosStockBajo = Product::where('stock', '<=', 5)->where('stock', '>', 0)->get();
        $pedidosRecientes = Order::with('customer')->latest('fecha_pedido')->take(10)->get();
        $pedidosPendientes = Order::where('estado', 'pendiente')->count();

        return view('admin.dashboard', compact('ventasHoy', 'productosStockBajo', 'pedidosRecientes', 'pedidosPendientes'));
    }
}
