<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmation;
use App\Mail\AdminOrderNotification;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        return view('checkout.index', compact('cart', 'total'));
    }

    public function process(Request $request)
    {
        // Validación base
        $rules = [
            'nombre' => 'required|string|max:255',
            'email' => 'required|email',
            'telefono' => 'required|string|max:20',
            'metodo_pago' => 'required|in:simpe_movil,efectivo_contra_entrega',
            'metodo_envio' => 'required|in:uber_flash,correos,retiro_tienda',
            'comprobante_pago' => 'nullable|image|max:10240',
        ];

        // Validación dinámica según método de envío
        if ($request->metodo_envio === 'uber_flash') {
            $rules['direccion_uber'] = 'required|string';
        } elseif ($request->metodo_envio === 'correos') {
            $rules['provincia'] = 'required|string';
            $rules['canton'] = 'required|string';
            $rules['distrito'] = 'required|string';
            $rules['direccion_correos'] = 'required|string';
            $rules['referencia'] = 'nullable|string';
            if ($request->has('retiro_sucursal')) {
                $rules['numero_sucursal'] = 'required|string';
            }
        }

        $validated = $request->validate($rules);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Tu carrito está vacío.');
        }

        // Preparar datos del customer según método de envío
        $customerData = [
            'nombre' => $validated['nombre'],
            'telefono' => $validated['telefono'],
        ];

        // Agregar dirección y datos según método de envío
        if ($request->metodo_envio === 'uber_flash') {
            $customerData['direccion'] = $validated['direccion_uber'];
        } elseif ($request->metodo_envio === 'correos') {
            $customerData['direccion'] = $validated['direccion_correos'];
            $customerData['provincia'] = $validated['provincia'];
            $customerData['canton'] = $validated['canton'];
            $customerData['distrito'] = $validated['distrito'];
            $customerData['referencia'] = $validated['referencia'] ?? null;
        }

        // Crear o actualizar cliente
        $customer = Customer::updateOrCreate(
            ['email' => $validated['email']],
            $customerData
        );

        // Calcular total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        // Agregar costo de envío para Correos
        if ($request->metodo_envio === 'correos') {
            $total += 3500; // Costo fijo de envío por Correos
        }

        // Subir comprobante de pago si existe
        $comprobantePago = null;
        $comprobantePublicId = null;
        if ($request->hasFile('comprobante_pago')) {
            $uploadedFileUrl = Cloudinary::uploadApi()->upload($request->file('comprobante_pago')->getRealPath(), [
                'folder' => 'glamaura/comprobantes'
            ]);
            $comprobantePublicId = $uploadedFileUrl['public_id'];
            $comprobantePago = $uploadedFileUrl['secure_url'];
        }

        // Preparar datos de la orden
        $orderData = [
            'customer_id' => $customer->id,
            'total' => $total,
            'metodo_pago' => $validated['metodo_pago'],
            'metodo_envio' => $validated['metodo_envio'],
            'estado' => 'pendiente',
            'comprobante_pago_cloudinary_id' => $comprobantePublicId,
            'comprobante_pago_cloudinary_url' => $comprobantePago,
        ];

        // Agregar número de sucursal si aplica
        if ($request->metodo_envio === 'correos' && $request->has('retiro_sucursal')) {
            $orderData['numero_sucursal'] = $validated['numero_sucursal'];
        }

        // Agregar instrucciones específicas del envío
        if ($request->metodo_envio === 'uber_flash') {
            $orderData['instrucciones_envio'] = 'El cliente pagará el Uber Flash. Coordinar entrega por WhatsApp.';
        }

        // Crear orden
        $order = Order::create($orderData);

        // Crear items de la orden y actualizar stock
        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $item['precio'],
            ]);

            // Actualizar stock solo si no es encargo
            if (!$item['es_encargo']) {
                $product = Product::find($productId);
                if ($product) {
                    $product->decrement('stock', $item['cantidad']);
                }
            }
        }

        // Limpiar carrito
        session()->forget('cart');

        // Enviar emails
        // 1. Email de confirmación al cliente
        Mail::to($customer->email)->send(new OrderConfirmation($order));
        
        // 2. Notificación al admin
        $adminEmail = env('ADMIN_EMAIL', 'fromnowhereanyone@gmail.com');
        Mail::to($adminEmail)->send(new AdminOrderNotification($order));

        return redirect()->route('checkout.success', ['order' => $order->id]);
    }

    public function success($orderId)
    {
        $order = Order::with('customer', 'items.product')->findOrFail($orderId);
        return view('checkout.success', compact('order'));
    }
}
