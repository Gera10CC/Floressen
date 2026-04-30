@extends('layouts.admin')

@section('title', 'Dashboard - Floressen')

@section('content')
<h1 class="text-2xl md:text-3xl font-bold mb-6" style="color: var(--color-thamar-black);">
    Dashboard - <span style="color: #58355E;">Floressen</span>
</h1>

            <!-- Grid de estadísticas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-8">
                <!-- Ventas del día -->
                <div class="p-4 md:p-6 rounded-lg" style="background-color: #E8F0DC;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs md:text-sm text-gray-600">Ventas Hoy</p>
                            <p class="text-xl md:text-2xl font-bold" style="color: var(--color-thamar-black);">
                                ₡{{ number_format($ventasHoy, 0) }}
                            </p>
                        </div>
                        <i class="fas fa-dollar-sign text-2xl md:text-3xl" style="color: white"></i>
                    </div>
                </div>

                <!-- Pedidos pendientes -->
                <div class="p-4 md:p-6 rounded-lg" style="background-color: #E8F0DC;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs md:text-sm text-gray-600">Pedidos Pendientes</p>
                            <p class="text-xl md:text-2xl font-bold" style="color: var(--color-thamar-black);">
                                {{ $pedidosPendientes }}
                            </p>
                        </div>
                        <i class="fas fa-clock text-2xl md:text-3xl" style="color: white"></i>
                    </div>
                </div>

                <!-- Productos Stock Bajo -->
                <div class="p-4 md:p-6 rounded-lg" style="background-color: #E8F0DC;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs md:text-sm text-gray-600">Stock Bajo</p>
                            <p class="text-xl md:text-2xl font-bold" style="color: var(--color-thamar-black);">
                                {{ $productosStockBajo->count() }}
                            </p>
                        </div>
                        <i class="fas fa-exclamation-triangle text-2xl md:text-3xl" style="color: white;"></i>
                    </div>
                </div>

                <!-- Acceso rápido -->
                <div class="p-4 md:p-6 rounded-lg" style="background-color: #E8F0DC;">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs md:text-sm text-gray-600">Acceso Rápido</p>
                            <a href="{{ route('admin.products.create') }}" class="text-xs md:text-sm btn-secondary-floressen inline-block mt-2">
                                Nuevo Producto
                            </a>
                        </div>
                        <i class="fas fa-plus-circle text-2xl md:text-3xl" style="color: white;"></i>
                    </div>
                </div>
            </div>

            <!-- Menú de navegación del admin -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4 mb-8">
                <a href="{{ route('admin.products.index') }}" class="p-4 md:p-6 text-center rounded-lg border-2 border-gray-200 hover:border-red-400 transition">
                    <i class="fas fa-box text-3xl md:text-4xl mb-2" style="color: #58355E;"></i>
                    <p class="font-semibold text-sm md:text-base">Productos</p>
                </a>

                <a href="{{ route('admin.categories.index') }}" class="p-4 md:p-6 text-center rounded-lg border-2 border-gray-200 hover:border-red-400 transition">
                    <i class="fas fa-tags text-3xl md:text-4xl mb-2" style="color: #58355E;"></i>
                    <p class="font-semibold text-sm md:text-base">Categorías</p>
                </a>

                <a href="{{ route('admin.sliders.index') }}" class="p-4 md:p-6 text-center rounded-lg border-2 border-gray-200 hover:border-red-400 transition">
                    <i class="fas fa-images text-3xl md:text-4xl mb-2" style="color: #58355E;"></i>
                    <p class="font-semibold text-sm md:text-base">Sliders</p>
                </a>

                <a href="{{ route('admin.orders.index') }}" class="p-4 md:p-6 text-center rounded-lg border-2 border-gray-200 hover:border-red-400 transition">
                    <i class="fas fa-shopping-bag text-3xl md:text-4xl mb-2" style="color: #58355E;"></i>
                    <p class="font-semibold text-sm md:text-base">Pedidos</p>
                </a>
            </div>

            <!-- Productos con stock bajo -->
            @if($productosStockBajo->count() > 0)
            <div class="mb-8">
                <h2 class="text-lg md:text-xl font-bold mb-4">Productos con Stock Bajo</h2>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 md:p-4 overflow-x-auto">
                    <table class="table-floressen min-w-full">
                        <thead>
                            <tr>
                                <th class="text-xs md:text-sm">Producto</th>
                                <th class="text-xs md:text-sm">Stock Actual</th>
                                <th class="text-xs md:text-sm">Categoría</th>
                                <th class="text-xs md:text-sm">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($productosStockBajo as $producto)
                            <tr>
                                <td class="text-xs md:text-sm">{{ $producto->nombre }}</td>
                                <td class="text-xs md:text-sm"><span class="font-bold text-red-600">{{ $producto->stock }}</span></td>
                                <td class="text-xs md:text-sm">{{ $producto->category->nombre }}</td>
                                <td class="text-xs md:text-sm">
                                    <a href="{{ route('admin.products.edit', $producto) }}" class="text-xs btn-secondary-floressen">
                                        Editar
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Pedidos recientes -->
            <div>
                <h2 class="text-lg md:text-xl font-bold mb-4">Pedidos Recientes</h2>
                @if($pedidosRecientes->count() > 0)
                <div class="overflow-x-auto rounded-lg">
                    <table class="table-floressen min-w-full">
                        <thead>
                            <tr>
                                <th class="text-xs md:text-sm">Código</th>
                                <th class="text-xs md:text-sm">Cliente</th>
                                <th class="text-xs md:text-sm hidden md:table-cell">Fecha</th>
                                <th class="text-xs md:text-sm">Total</th>
                                <th class="text-xs md:text-sm">Estado</th>
                                <th class="text-xs md:text-sm">Acción</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pedidosRecientes as $pedido)
                            <tr>
                                <td class="text-xs md:text-sm font-mono">{{ $pedido->codigo_pedido }}</td>
                                <td class="text-xs md:text-sm">{{ Str::limit($pedido->customer->nombre, 20) }}</td>
                                <td class="text-xs md:text-sm hidden md:table-cell">{{ $pedido->fecha_pedido->format('d/m/Y H:i') }}</td>
                                <td class="text-xs md:text-sm font-bold">₡{{ number_format($pedido->total, 0) }}</td>
                                <td class="text-xs md:text-sm">
                                    <span class="px-2 py-1 rounded text-xs font-semibold whitespace-nowrap
                                        @if($pedido->estado == 'pendiente') bg-yellow-100 text-yellow-800
                                        @elseif($pedido->estado == 'pagado') bg-blue-100 text-blue-800
                                        @elseif($pedido->estado == 'enviado') bg-purple-100 text-purple-800
                                        @elseif($pedido->estado == 'entregado') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800
                                        @endif">
                                        {{ ucfirst($pedido->estado) }}
                                    </span>
                                </td>
                                <td class="text-xs md:text-sm">
                                    <a href="{{ route('admin.orders.show', $pedido) }}" class="text-xs btn-secondary-floressen whitespace-nowrap">
                                        Ver
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-gray-500 text-center py-8 text-sm md:text-base">No hay pedidos recientes</p>
                @endif
            </div>
        </div>
@endsection
