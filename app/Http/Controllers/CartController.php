<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        // Actualizar el carrito con información actual de stock
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $cart[$productId]['stock_actual'] = $product->stock;
                // Verificar si la cantidad en carrito excede el stock actual
                if (!$item['es_encargo'] && $item['cantidad'] > $product->stock) {
                    $cart[$productId]['cantidad'] = $product->stock;
                }
            }
            $total += $item['precio'] * $cart[$productId]['cantidad'];
        }
        
        // Guardar el carrito actualizado
        session()->put('cart', $cart);

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $cart = session()->get('cart', []);

        // Determinar si es encargo y qué precio cobrar
        $esEncargo = $product->stock <= 0;
        
        // Determinar el precio base (considerar precio de oferta si existe)
        $precioBase = ($product->en_oferta && $product->precio_oferta) 
            ? $product->precio_oferta 
            : $product->precio_venta;
        
        if ($esEncargo) {
            // Es un encargo: cobrar el anticipo (o precio completo si no hay anticipo definido)
            $precioACobrar = ($product->precio_encargo && $product->precio_encargo > 0) 
                ? $product->precio_encargo 
                : $precioBase;
        } else {
            // Producto en stock: cobrar precio base (oferta o venta)
            $precioACobrar = $precioBase;
        }

        // Si es un producto con stock (no es encargo), validar disponibilidad
        if (!$esEncargo) {
            // Cantidad actual en el carrito
            $cantidadEnCarrito = isset($cart[$productId]) ? $cart[$productId]['cantidad'] : 0;
            
            // Verificar si al agregar una unidad más se excede el stock
            if ($cantidadEnCarrito >= $product->stock) {
                return redirect()->back()->with('error', 'No puedes agregar más unidades. Solo hay ' . $product->stock . ' disponible(s) y ya tienes ' . $cantidadEnCarrito . ' en tu carrito.');
            }
        }

        if (isset($cart[$productId])) {
            $cart[$productId]['cantidad']++;
        } else {
            $cart[$productId] = [
                'nombre' => $product->nombre,
                'imagen' => $product->imagen_principal_cloudinary_url,
                'precio' => $precioACobrar,
                'precio_total_producto' => $precioBase, // Precio total del producto (con oferta si aplica)
                'cantidad' => 1,
                'es_encargo' => $esEncargo,
                'stock_actual' => $product->stock,
            ];
        }

        session()->put('cart', $cart);

        if ($esEncargo && $product->precio_encargo && $product->precio_encargo > 0) {
            $resto = $precioBase - $product->precio_encargo;
            $mensaje = 'Producto agregado como encargo. Anticipo: ₡' . number_format($precioACobrar, 0) . 
                       ' (Resto al recibir: ₡' . number_format($resto, 0) . ')';
        } else if ($esEncargo) {
            $mensaje = 'Producto agregado como encargo.';
        } else {
            $mensaje = 'Producto añadido al carrito.';
        }

        return redirect()->back()->with('success', $mensaje);
    }

    public function update(Request $request, $productId)
    {
        $request->validate([
            'cantidad' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($productId);
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            // Si el producto NO es un encargo, validar stock
            if (!$cart[$productId]['es_encargo']) {
                if ($request->cantidad > $product->stock) {
                    return redirect()->route('cart.index')->with('error', 'No puedes agregar ' . $request->cantidad . ' unidades. Solo hay ' . $product->stock . ' disponible(s).');
                }
            }

            $cart[$productId]['cantidad'] = $request->cantidad;
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Carrito actualizado.');
    }

    public function remove($productId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Producto eliminado del carrito.');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Carrito vaciado.');
    }
}
