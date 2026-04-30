<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderStatusUpdated;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('customer');

        if ($request->has('estado') && $request->estado != 'todos') {
            $query->where('estado', $request->estado);
        }

        $orders = $query->latest('fecha_pedido')->paginate(20);
        
        // Calcular totales para cada estado
        $totales = [
            'total' => Order::count(),
            'pendiente' => Order::where('estado', 'pendiente')->count(),
            'pagado' => Order::where('estado', 'pagado')->count(),
            'en_proceso' => Order::where('estado', 'en_proceso')->count(),
            'enviado' => Order::where('estado', 'enviado')->count(),
            'entregado' => Order::where('estado', 'entregado')->count(),
            'cancelado' => Order::where('estado', 'cancelado')->count(),
        ];
        
        return view('admin.orders.index', compact('orders', 'totales'));
    }

    public function show(Order $order)
    {
        $order->load('customer', 'items.product');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'estado' => 'required|in:pendiente,pagado,enviado,entregado,cancelado',
            'observaciones' => 'nullable|string',
        ]);

        $order->update($validated);

        // Enviar email de notificación al cliente
        // Mail::to($order->customer->email)->send(new OrderStatusUpdated($order));

        return back()->with('success', 'Estado del pedido actualizado exitosamente.');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Pedido eliminado exitosamente.');
    }
}
