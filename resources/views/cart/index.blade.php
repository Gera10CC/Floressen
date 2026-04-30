@extends('layouts.frontend')

@section('title', 'Carrito de Compras - Floressen')

@section('content')
<section class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8" style="font-family: 'Playfair Display', serif; color: var(--color-thamar-black);">
        Carrito de Compras
    </h1>

    @if(!empty($cart) && count($cart) > 0)
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Items del Carrito -->
        <div class="lg:col-span-2">
            @foreach($cart as $productId => $item)
            <div class="product-card mb-4 p-4">
                <div class="flex gap-4">
                    <!-- Imagen -->
                    <div class="w-24 h-24 flex-shrink-0">
                        @if($item['imagen'])
                            <img src="{{ $item['imagen'] }}" alt="{{ $item['nombre'] }}" 
                                 class="w-full h-full object-cover rounded">
                        @else
                            <div class="w-full h-full flex items-center justify-center rounded" 
                                 style="background-color: #E8F0DC;">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Información -->
                    <div class="flex-grow">
                        <h3 class="font-bold text-lg mb-1" style="font-family: 'Playfair Display', serif;">{{ $item['nombre'] }}</h3>
                        
                        @if(isset($item['es_encargo']) && $item['es_encargo'])
                            <div class="bg-orange-50 border border-orange-200 rounded px-2 py-1 mb-2 inline-block">
                                <p class="text-xs font-semibold text-orange-800">
                                    <i class="fas fa-box mr-1"></i>Encargo
                                </p>
                            </div>
                        @else
                            @if(isset($item['stock_actual']))
                                @if($item['stock_actual'] <= 5)
                                    <p class="text-xs mb-2 text-orange-600">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        Solo quedan {{ $item['stock_actual'] }} unidades disponibles
                                    </p>
                                @else
                                    <p class="text-xs mb-2 text-gray-500">
                                        <i class="fas fa-check-circle mr-1 text-green-600"></i>
                                        {{ $item['stock_actual'] }} unidades disponibles
                                    </p>
                                @endif
                            @endif
                        @endif
                        
                        <p class="text-lg font-semibold mb-2">
                            ₡{{ number_format($item['precio'], 0) }}
                        </p>
                        
                        <!-- Cantidad -->
                        <form action="{{ route('cart.update', $productId) }}" method="POST" class="flex items-center gap-2 mb-2">
                            @csrf
                            @method('PATCH')
                            <label class="text-sm font-medium">Cantidad:</label>
                            @if(isset($item['es_encargo']) && $item['es_encargo'])
                                <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" 
                                       min="1" max="99" 
                                       class="w-20 px-2 py-1 border rounded text-center"
                                       onchange="this.form.submit()">
                            @else
                                <input type="number" name="cantidad" value="{{ $item['cantidad'] }}" 
                                       min="1" max="{{ $item['stock_actual'] ?? 99 }}" 
                                       class="w-20 px-2 py-1 border rounded text-center"
                                       onchange="this.form.submit()"
                                       title="Máximo {{ $item['stock_actual'] ?? 99 }} unidades">
                                <span class="text-xs text-gray-400">Máx: {{ $item['stock_actual'] ?? 99 }}</span>
                            @endif
                        </form>
                        
                        <p class="text-sm text-gray-600">
                            Subtotal: <span class="font-semibold">₡{{ number_format($item['precio'] * $item['cantidad'], 0) }}</span>
                        </p>
                    </div>

                    <!-- Botón Eliminar -->
                    <div>
                        <form action="{{ route('cart.remove', $productId) }}" method="POST" 
                              id="remove-form-{{ $productId }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="confirmRemoveItem({{ $productId }}, '{{ $item['nombre'] }}')"
                                    class="text-red-600 hover:text-red-800 transition-colors">
                                <i class="fas fa-trash text-xl"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach

            <!-- Botón Vaciar Carrito -->
            <form action="{{ route('cart.clear') }}" method="POST" class="mt-4" id="clear-cart-form">
                @csrf
                @method('DELETE')
                <button type="button" onclick="confirmClearCart()" class="btn-secondary-floressen">
                    <i class="fas fa-trash-alt mr-2"></i>Vaciar Carrito
                </button>
            </form>
        </div>

        <!-- Resumen del Pedido -->
        <div class="lg:col-span-1">
            <div class="p-6 rounded-lg shadow-lg" style="background-color: #E8F0DC;">
                <h2 class="text-2xl font-bold mb-6" style="font-family: 'Playfair Display', serif;">Resumen del Pedido</h2>
                
                <div class="space-y-3 mb-6">
                    @php
                        $itemCount = 0;
                        $hayEncargos = false;
                        foreach($cart as $item) {
                            $itemCount += $item['cantidad'];
                            if (isset($item['es_encargo']) && $item['es_encargo']) {
                                $hayEncargos = true;
                            }
                        }
                    @endphp
                    <div class="flex justify-between">
                        <span>Productos ({{ $itemCount }})</span>
                        <span class="font-semibold">₡{{ number_format($total, 0) }}</span>
                    </div>
                    
                    <div class="border-t pt-3">
                        <div class="flex justify-between text-xl font-bold">
                            <span>Total</span>
                            <span style="color: var(--color-thamar-black);">₡{{ number_format($total, 0) }}</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('checkout.index') }}" class="btn-primary-floressen w-full text-center block py-3">
                    <i class="fas fa-credit-card mr-2"></i>Proceder al Pago
                </a>

                <a href="{{ route('products.index') }}" class="btn-secondary-floressen w-full text-center block mt-3 py-3">
                    <i class="fas fa-shopping-bag mr-2"></i>Seguir Comprando
                </a>

                <!-- Información de Seguridad -->
                <div class="mt-6 p-4 bg-white rounded text-sm">
                    <p class="font-semibold mb-2">
                        <i class="fas fa-shield-alt mr-1" style="color: #58355E;"></i>
                        Compra Segura
                    </p>
                    <ul class="text-xs space-y-1 text-gray-600">
                        <li>✓ Pago seguro con SINPE Móvil</li>
                        <li>✓ Opción de pago contra entrega</li>
                        <li>✓ Múltiples opciones de envío</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    @else
    <!-- Carrito Vacío -->
    <div class="text-center py-16">
        <div class="w-32 h-32 mx-auto mb-6 rounded-full flex items-center justify-center" 
             style="background-color: #E8F0DC;">
            <i class="fas fa-shopping-cart text-6xl text-black"></i>
        </div>
        <h2 class="text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Tu carrito está vacío</h2>
        <p class="text-gray-600 mb-8">Agrega productos para comenzar tu compra</p>
        <a href="{{ route('products.index') }}" class="btn-primary-floressen inline-block">
            <i class="fas fa-store mr-2"></i>Ir a la Tienda
        </a>
    </div>
    @endif
</section>
@endsection

@push('scripts')
<script>
function confirmRemoveItem(productId, productName) {
    confirmDelete(
        '¿Eliminar producto?',
        `¿Deseas eliminar "${productName}" del carrito?`
    ).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('remove-form-' + productId).submit();
        }
    });
}

function confirmClearCart() {
    confirmDelete(
        '¿Vaciar carrito?',
        '¿Estás seguro de eliminar todos los productos del carrito?'
    ).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('clear-cart-form').submit();
        }
    });
}
</script>
@endpush
