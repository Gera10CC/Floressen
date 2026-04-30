@extends('layouts.frontend')

@section('title', 'Pedido Confirmado - Floressen')

@section('content')
<section class="container mx-auto px-4 py-8">
    <div class="max-w-3xl mx-auto">
        <!-- Mensaje de Éxito -->
        <div class="text-center mb-8">
            <div class="w-24 h-24 mx-auto mb-6 rounded-full flex items-center justify-center" 
                 style="background-color: #d1fae5;">
                <i class="fas fa-check-circle text-6xl text-green-600"></i>
            </div>
            <h1 class="text-4xl font-bold mb-3" style="color: var(--color-thamar-black);">
                ¡Pedido Confirmado!
            </h1>
            <p class="text-xl text-gray-600">Gracias por tu compra en Floressen</p>
        </div>

        <!-- Información del Pedido -->
        <div class="product-card p-6 mb-6">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <h2 class="text-2xl font-bold mb-2">{{ $order->codigo_pedido }}</h2>
                    <p class="text-gray-600">Fecha: {{ $order->fecha_pedido->format('d/m/Y H:i') }}</p>
                </div>
                <div class="text-right">
                    <span class="px-4 py-2 rounded-lg font-semibold
                        @if($order->estado == 'pendiente') bg-yellow-100 text-yellow-800
                        @elseif($order->estado == 'pagado') bg-blue-100 text-blue-800
                        @else bg-gray-100 text-gray-800
                        @endif">
                        {{ ucfirst($order->estado) }}
                    </span>
                </div>
            </div>

            <!-- Datos del Cliente -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6 pb-6 border-b">
                <div>
                    <h3 class="font-bold mb-3">Información de Contacto</h3>
                    <p class="text-sm mb-1"><strong>Nombre:</strong> {{ $order->customer->nombre }}</p>
                    <p class="text-sm mb-1"><strong>Email:</strong> {{ $order->customer->email }}</p>
                    <p class="text-sm mb-1">
                        <strong>Teléfono / WhatsApp:</strong> 
                        <a href="https://wa.me/506{{ preg_replace('/[^0-9]/', '', $order->customer->telefono) }}" 
                           target="_blank" 
                           class="text-green-600 hover:text-green-700">
                            <i class="fab fa-whatsapp"></i> {{ $order->customer->telefono }}
                        </a>
                    </p>
                </div>

                <div>
                    <h3 class="font-bold mb-3">Información de Envío</h3>
                    <p class="text-sm mb-2"><strong>Método:</strong> 
                        @if($order->metodo_envio == 'uber_flash') Uber Flash
                        @elseif($order->metodo_envio == 'correos') Correos de Costa Rica
                        @else Retiro Directo
                        @endif
                    </p>
                    
                    @if($order->metodo_envio == 'uber_flash')
                        <p class="text-sm mb-1"><strong>Dirección de entrega:</strong></p>
                        <p class="text-sm text-gray-700">{{ $order->customer->direccion }}</p>
                    @elseif($order->metodo_envio == 'correos')
                        @if($order->numero_sucursal)
                            <p class="text-sm mb-1"><strong>Retiro en Sucursal:</strong> #{{ $order->numero_sucursal }}</p>
                        @else
                            <p class="text-sm mb-1"><strong>Dirección:</strong></p>
                            <p class="text-sm text-gray-700">
                                {{ $order->customer->provincia }}, {{ $order->customer->canton }}, {{ $order->customer->distrito }}<br>
                                {{ $order->customer->direccion }}
                                @if($order->customer->referencia)
                                    <br><em class="text-gray-600">Ref: {{ $order->customer->referencia }}</em>
                                @endif
                            </p>
                        @endif
                    @else
                        <p class="text-sm text-gray-700">Retiro en nuestra tienda física</p>
                    @endif
                </div>
            </div>

            <!-- Productos -->
            <h3 class="font-bold mb-4">Productos</h3>
            <div class="space-y-3 mb-6">
                @foreach($order->items as $item)
                <div class="flex justify-between items-center p-3 rounded" style="background-color: #E8F0DC;">
                    <div class="flex gap-3">
                        @if($item->product->imagen_principal_cloudinary_url)
                        <img src="{{ $item->product->imagen_principal_cloudinary_url }}" 
                             alt="{{ $item->product->nombre }}" 
                             class="w-16 h-16 object-cover rounded">
                        @endif
                        <div>
                            <p class="font-semibold">{{ $item->product->nombre }}</p>
                            <p class="text-sm text-gray-600">Cantidad: {{ $item->cantidad }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold">₡{{ number_format($item->subtotal, 0) }}</p>
                        <p class="text-xs text-gray-600">₡{{ number_format($item->precio_unitario, 0) }} c/u</p>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Total -->
            <div class="border-t pt-4">
                <div class="flex justify-between items-center text-2xl font-bold">
                    <span>Total Pagado</span>
                    <span style="color: #58355E;">₡{{ number_format($order->total, 0) }}</span>
                </div>
                <p class="text-sm text-gray-600 mt-2">
                    <strong>Método de Pago:</strong> 
                    @if($order->metodo_pago == 'simpe_movil') SIMPE Móvil / Transferencia
                    @else Efectivo Contra Entrega
                    @endif
                </p>
            </div>
        </div>

        <!-- Instrucciones Uber Flash -->
        @if($order->metodo_envio == 'uber_flash')
        <div class="p-6 rounded-lg mb-6" style="background-color: #d1fae5; border-left: 4px solid #10b981;">
            <h3 class="font-bold mb-3 text-lg flex items-center">
                <i class="fas fa-shipping-fast mr-2 text-green-600"></i>
                Instrucciones para Uber Flash
            </h3>
            <div class="space-y-3 text-sm">
                <p class="font-semibold text-gray-800">
                    El envío por Uber Flash es pagado directamente por ti. Aquí están los pasos a seguir:
                </p>
                <ol class="list-decimal list-inside space-y-2 text-gray-700">
                    <li>Abre la app de Uber y selecciona "Uber Flash"</li>
                    <li>Ingresa la siguiente dirección de recogida:</li>
                </ol>
                <div class="p-4 bg-white rounded-lg border-2 border-green-500 my-3">
                    <p class="font-bold text-lg mb-2">📍 Dirección de Recogida (Floressen)</p>
                    <p class="text-gray-800">[Tu dirección de tienda aquí - Actualizar en el código]</p>
                    <p class="text-xs text-gray-600 mt-2">Provincia, Cantón, Distrito, Señas exactas</p>
                </div>
                <ol start="3" class="list-decimal list-inside space-y-2 text-gray-700">
                    <li>La dirección de entrega ya la tienes arriba (tu dirección)</li>
                    <li>Completa el envío en la app de Uber</li>
                    <li>Te contactaremos por WhatsApp para coordinar la entrega</li>
                </ol>
                <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded">
                    <p class="text-sm">
                        <i class="fas fa-info-circle text-yellow-600 mr-2"></i>
                        <strong>Importante:</strong> Nos contactaremos contigo por WhatsApp lo antes posible para coordinar el horario de entrega.
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Información Adicional -->
        <div class="p-6 rounded-lg mb-6" style="background-color: #E8F0DC;">
            <h3 class="font-bold mb-3 text-lg">¿Qué sigue?</h3>
            <ul class="space-y-2 text-sm">
                <li class="flex items-start">
                    <i class="fas fa-envelope text-red-600 mr-3 mt-1"></i>
                    <span>Recibirás un email de confirmación con los detalles de tu pedido</span>
                </li>
                
                @if($order->metodo_envio == 'uber_flash')
                <li class="flex items-start">
                    <i class="fab fa-whatsapp text-green-600 mr-3 mt-1"></i>
                    <span>Te contactaremos por WhatsApp para coordinar el horario de entrega del Uber Flash</span>
                </li>
                <li class="flex items-start">
                    <i class="fas fa-shipping-fast text-red-600 mr-3 mt-1"></i>
                    <span>Recuerda que el costo del Uber Flash lo pagas directamente en la app de Uber</span>
                </li>
                @elseif($order->metodo_envio == 'correos')
                <li class="flex items-start">
                    <i class="fas fa-box text-red-600 mr-3 mt-1"></i>
                    <span>Procesaremos tu pedido y lo enviaremos por Correos de Costa Rica (2-5 días hábiles)</span>
                </li>
                @if($order->numero_sucursal)
                <li class="flex items-start">
                    <i class="fas fa-building text-red-600 mr-3 mt-1"></i>
                    <span>Tu pedido llegará a la sucursal #{{ $order->numero_sucursal }}. Te avisaremos cuando esté listo para retirar</span>
                </li>
                @endif
                @elseif($order->metodo_envio == 'retiro_tienda')
                <li class="flex items-start">
                    <i class="fas fa-store text-red-600 mr-3 mt-1"></i>
                    <span>Te notificaremos cuando tu pedido esté listo para recoger en nuestra tienda</span>
                </li>
                @endif
                
                @if($order->metodo_pago == 'simpe_movil')
                <li class="flex items-start">
                    <i class="fas fa-credit-card text-red-600 mr-3 mt-1"></i>
                    <span>Verificaremos tu comprobante de pago y te confirmaremos por WhatsApp</span>
                </li>
                @endif
                
                <li class="flex items-start">
                    <i class="fas fa-phone text-red-600 mr-3 mt-1"></i>
                    <span>Si tienes dudas, contáctanos por WhatsApp o email</span>
                </li>
            </ul>
        </div>

        <!-- Botones de Acción -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('home') }}" class="btn-primary-floressen text-center py-3">
                <i class="fas fa-home mr-2"></i>Volver al Inicio
            </a>
            <a href="{{ route('products.index') }}" class="btn-secondary-floressen text-center py-3">
                <i class="fas fa-shopping-bag mr-2"></i>Seguir Comprando
            </a>
        </div>
    </div>
</section>
@endsection
