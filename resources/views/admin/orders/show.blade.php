@extends('layouts.admin')

@section('title', 'Detalle del Pedido - Floressen')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-3">
        <h1 class="text-2xl md:text-3xl font-bold" style="color: var(--color-thamar-black);">
            Pedido {{ $order->codigo_pedido }}
        </h1>
        <a href="{{ route('admin.orders.index') }}" class="btn-secondary-floressen text-sm md:text-base w-full md:w-auto text-center">
            <i class="fas fa-arrow-left mr-2"></i>Volver
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Información del Pedido -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Datos Generales -->
            <div class="product-card p-4 md:p-6">
                <h2 class="text-lg md:text-xl font-bold mb-4">Información General</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs md:text-sm font-semibold text-gray-600">Fecha del Pedido</p>
                        <p class="text-base md:text-lg">{{ $order->fecha_pedido->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-xs md:text-sm font-semibold text-gray-600">Estado</p>
                        <p>
                            <span class="px-2 md:px-3 py-1 rounded-full text-xs md:text-sm font-semibold
                                @if($order->estado == 'pendiente') bg-yellow-100 text-yellow-800
                                @elseif($order->estado == 'pagado') bg-blue-100 text-blue-800
                                @elseif($order->estado == 'en_proceso') bg-purple-100 text-purple-800
                                @elseif($order->estado == 'enviado') bg-indigo-100 text-indigo-800
                                @elseif($order->estado == 'entregado') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst(str_replace('_', ' ', $order->estado)) }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <p class="text-xs md:text-sm font-semibold text-gray-600">Método de Pago</p>
                        <p class="text-sm md:text-lg">
                            @if($order->metodo_pago == 'simpe_movil')
                                <i class="fas fa-mobile-alt mr-1"></i>SINPE Móvil
                            @else
                                <i class="fas fa-money-bill mr-1"></i>Efectivo Contra Entrega
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-xs md:text-sm font-semibold text-gray-600">Método de Envío</p>
                        <p class="text-sm md:text-lg">
                            @if($order->metodo_envio == 'uber_flash')
                                <i class="fas fa-shipping-fast mr-1"></i>Uber Flash
                            @elseif($order->metodo_envio == 'correos')
                                <i class="fas fa-mail-bulk mr-1"></i>Correos de CR
                            @else
                                <i class="fas fa-handshake mr-1"></i>Retiro Directo
                            @endif
                        </p>
                    </div>
                </div>

                @if($order->comprobante_pago_cloudinary_url)
                <div class="mt-4 pt-4 border-t">
                    <p class="text-xs md:text-sm font-semibold text-gray-600 mb-2">Comprobante de Pago</p>
                    <a href="{{ $order->comprobante_pago_cloudinary_url }}" target="_blank">
                        <img src="{{ $order->comprobante_pago_cloudinary_url }}" 
                             alt="Comprobante" 
                             class="w-32 md:w-48 h-auto rounded shadow cursor-pointer hover:opacity-80">
                    </a>
                </div>
                @endif
            </div>

            <!-- Información del Cliente -->
            <div class="product-card p-4 md:p-6">
                <h2 class="text-lg md:text-xl font-bold mb-4">Datos del Cliente</h2>
                <div class="space-y-3">
                    <div>
                        <p class="text-xs md:text-sm font-semibold text-gray-600">Nombre Completo</p>
                        <p class="text-base md:text-lg">{{ $order->customer->nombre }}</p>
                    </div>
                    <div>
                        <p class="text-xs md:text-sm font-semibold text-gray-600">Email</p>
                        <p class="text-sm md:text-base break-all">{{ $order->customer->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs md:text-sm font-semibold text-gray-600">Teléfono / WhatsApp</p>
                        <p>
                            <a href="https://wa.me/506{{ preg_replace('/[^0-9]/', '', $order->customer->telefono) }}" 
                               target="_blank" 
                               class="text-green-600 hover:text-green-700 font-semibold text-sm md:text-base">
                                <i class="fab fa-whatsapp"></i> {{ $order->customer->telefono }}
                            </a>
                        </p>
                    </div>
                    
                    <!-- Información de Envío Detallada -->
                    <div class="mt-4 pt-4 border-t">
                        <p class="text-sm font-semibold text-gray-600 mb-2">
                            <i class="fas fa-shipping-fast mr-1"></i>
                            Método de Envío: 
                            <span class="text-black">
                                @if($order->metodo_envio == 'uber_flash') Uber Flash
                                @elseif($order->metodo_envio == 'correos') Correos de Costa Rica
                                @else Retiro Directo
                                @endif
                            </span>
                        </p>

                        @if($order->metodo_envio == 'uber_flash')
                            <div class="p-3 rounded bg-green-50 border border-green-200">
                                <p class="text-sm font-semibold text-gray-700 mb-1">Dirección de Entrega:</p>
                                <p class="text-gray-800">{{ $order->customer->direccion }}</p>
                                @if($order->instrucciones_envio)
                                    <p class="text-xs text-gray-600 mt-2">
                                        <i class="fas fa-info-circle"></i> {{ $order->instrucciones_envio }}
                                    </p>
                                @endif
                            </div>
                        
                        @elseif($order->metodo_envio == 'correos')
                            @if($order->numero_sucursal)
                                <!-- Retiro en Sucursal -->
                                <div class="p-3 rounded bg-blue-50 border border-blue-200">
                                    <p class="text-sm font-semibold text-gray-700">
                                        <i class="fas fa-building"></i> Retiro en Sucursal de Correos
                                    </p>
                                    <p class="text-lg font-bold text-blue-700 mt-1">
                                        Sucursal #{{ $order->numero_sucursal }}
                                    </p>
                                    @if($order->customer->provincia)
                                        <p class="text-sm text-gray-600 mt-2">
                                            {{ $order->customer->provincia }}, {{ $order->customer->canton }}, {{ $order->customer->distrito }}
                                        </p>
                                    @endif
                                </div>
                            @else
                                <!-- Envío a Domicilio -->
                                <div class="p-3 rounded bg-blue-50 border border-blue-200">
                                    <p class="text-sm font-semibold text-gray-700 mb-2">Dirección de Envío Completa:</p>
                                    
                                    @if($order->customer->provincia)
                                        <div class="grid grid-cols-3 gap-2 mb-2">
                                            <div>
                                                <p class="text-xs text-gray-600">Provincia</p>
                                                <p class="font-semibold">{{ $order->customer->provincia }}</p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-600">Cantón</p>
                                                <p class="font-semibold">{{ $order->customer->canton }}</p>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-600">Distrito</p>
                                                <p class="font-semibold">{{ $order->customer->distrito }}</p>
                                            </div>
                                        </div>
                                    @endif
                                    
                                    <div class="mb-2">
                                        <p class="text-xs text-gray-600">Dirección Exacta</p>
                                        <p class="text-gray-800">{{ $order->customer->direccion }}</p>
                                    </div>
                                    
                                    @if($order->customer->referencia)
                                        <div>
                                            <p class="text-xs text-gray-600">Referencia</p>
                                            <p class="text-gray-700 italic">{{ $order->customer->referencia }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        
                        @else
                            <!-- Retiro Directo -->
                            <div class="p-3 rounded bg-yellow-50 border border-yellow-200">
                                <p class="text-sm text-gray-700">
                                    <i class="fas fa-handshake"></i> El cliente retirará el pedido coordinando la entrega
                                </p>
                                <p class="text-xs text-gray-600 mt-1">
                                    <i class="fab fa-whatsapp text-green-600"></i> Contactar por WhatsApp para coordinar lugar y horario
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Productos -->
            <div class="product-card p-6">
                <h2 class="text-xl font-bold mb-4">Productos del Pedido</h2>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                    <div class="flex gap-4 p-3 rounded" style="background-color: #E8F0DC;">
                        @if($item->product->imagen_principal_cloudinary_url)
                        <img src="{{ $item->product->imagen_principal_cloudinary_url }}" 
                             alt="{{ $item->product->nombre }}"
                             class="w-20 h-20 object-cover rounded">
                        @endif
                        <div class="flex-grow">
                            <p class="font-semibold">{{ $item->product->nombre }}</p>
                            <p class="text-sm text-gray-600">Cantidad: {{ $item->cantidad }}</p>
                            <p class="text-sm text-gray-600">Precio unitario: ₡{{ number_format($item->precio_unitario, 0) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold" style="color:black;">
                                ₡{{ number_format($item->subtotal, 0) }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-6 pt-6 border-t">
                    <div class="flex justify-between items-center text-2xl font-bold">
                        <span>Total</span>
                        <span style="color: black;">₡{{ number_format($order->total, 0) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel de Acciones -->
        <div class="lg:col-span-1">
            <div class="product-card p-6 sticky top-6">
                <h2 class="text-xl font-bold mb-4">Actualizar Estado</h2>
                
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold mb-2">Cambiar Estado</label>
                            <select name="estado" class="form-input-floressen w-full" required>
                                <option value="pendiente" {{ $order->estado == 'pendiente' ? 'selected' : '' }}>
                                    Pendiente
                                </option>
                                <option value="pagado" {{ $order->estado == 'pagado' ? 'selected' : '' }}>
                                    Pagado
                                </option>
                                <option value="en_proceso" {{ $order->estado == 'en_proceso' ? 'selected' : '' }}>
                                    En Proceso
                                </option>
                                <option value="enviado" {{ $order->estado == 'enviado' ? 'selected' : '' }}>
                                    Enviado
                                </option>
                                <option value="entregado" {{ $order->estado == 'entregado' ? 'selected' : '' }}>
                                    Entregado
                                </option>
                                <option value="cancelado" {{ $order->estado == 'cancelado' ? 'selected' : '' }}>
                                    Cancelado
                                </option>
                            </select>
                        </div>

                        <button type="submit" class="btn-primary-floressen w-full">
                            <i class="fas fa-sync-alt mr-2"></i>Actualizar Estado
                        </button>
                    </div>
                </form>

                <div class="mt-6 pt-6 border-t">
                    <h3 class="font-bold mb-3">Acciones Rápidas</h3>
                    <div class="space-y-2">
                        <a href="mailto:{{ $order->customer->email }}" 
                           class="block px-4 py-2 bg-blue-600 text-white text-center rounded hover:bg-blue-700">
                            <i class="fas fa-envelope mr-2"></i>Enviar Email
                        </a>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $order->customer->telefono) }}" 
                           target="_blank"
                           class="block px-4 py-2 bg-green-600 text-white text-center rounded hover:bg-green-700">
                            <i class="fab fa-whatsapp mr-2"></i>WhatsApp
                        </a>
                        <button onclick="window.print()" 
                                class="w-full px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                            <i class="fas fa-print mr-2"></i>Imprimir
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
