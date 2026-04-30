@extends('layouts.admin')

@section('title', 'Pedidos - Floressen')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl md:text-3xl font-bold mb-4" style="color: var(--color-thamar-black);">Gestión de Pedidos</h1>
    
    <!-- Filtros -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:flex gap-2 md:gap-4">
        <a href="{{ route('admin.orders.index') }}" 
           class="px-3 md:px-4 py-2 rounded-lg text-xs md:text-sm text-center {{ !request('estado') ? 'bg-red-600 text-white' : 'bg-white text-gray-700' }}">
            Todos ({{ $totales['total'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['estado' => 'pendiente']) }}" 
           class="px-3 md:px-4 py-2 rounded-lg text-xs md:text-sm text-center {{ request('estado') == 'pendiente' ? 'bg-yellow-600 text-white' : 'bg-white text-gray-700' }}">
            Pendientes ({{ $totales['pendiente'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['estado' => 'pagado']) }}" 
           class="px-3 md:px-4 py-2 rounded-lg text-xs md:text-sm text-center {{ request('estado') == 'pagado' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700' }}">
            Pagados ({{ $totales['pagado'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['estado' => 'en_proceso']) }}" 
           class="px-3 md:px-4 py-2 rounded-lg text-xs md:text-sm text-center {{ request('estado') == 'en_proceso' ? 'bg-purple-600 text-white' : 'bg-white text-gray-700' }}">
            En Proceso ({{ $totales['en_proceso'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['estado' => 'enviado']) }}" 
           class="px-3 md:px-4 py-2 rounded-lg text-xs md:text-sm text-center {{ request('estado') == 'enviado' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700' }}">
            Enviados ({{ $totales['enviado'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['estado' => 'entregado']) }}" 
           class="px-3 md:px-4 py-2 rounded-lg text-xs md:text-sm text-center {{ request('estado') == 'entregado' ? 'bg-green-600 text-white' : 'bg-white text-gray-700' }}">
            Entregados ({{ $totales['entregado'] }})
        </a>
        <a href="{{ route('admin.orders.index', ['estado' => 'cancelado']) }}" 
           class="px-3 md:px-4 py-2 rounded-lg text-xs md:text-sm text-center {{ request('estado') == 'cancelado' ? 'bg-red-600 text-white' : 'bg-white text-gray-700' }}">
            Cancelados ({{ $totales['cancelado'] }})
        </a>
    </div>
</div>

<div class="product-card p-3 md:p-6">
    <div class="overflow-x-auto">
        <table class="table-floressen min-w-full">
            <thead>
                <tr>
                    <th class="text-xs md:text-sm">Pedido #</th>
                    <th class="text-xs md:text-sm">Cliente</th>
                    <th class="text-xs md:text-sm hidden lg:table-cell">Fecha</th>
                    <th class="text-xs md:text-sm">Total</th>
                    <th class="text-xs md:text-sm hidden xl:table-cell">Pago</th>
                    <th class="text-xs md:text-sm hidden xl:table-cell">Envío</th>
                    <th class="text-xs md:text-sm">Estado</th>
                    <th class="text-xs md:text-sm">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="font-bold text-sm md:text-lg font-mono">{{ $order->codigo_pedido }}</td>
                    <td>
                        <div>
                            <p class="font-semibold text-xs md:text-sm">{{ Str::limit($order->customer->nombre, 20) }}</p>
                            <p class="text-xs text-gray-600 hidden md:block">{{ $order->customer->email }}</p>
                            <p class="text-xs text-gray-600">{{ $order->customer->telefono }}</p>
                        </div>
                    </td>
                    <td class="hidden lg:table-cell">
                        <div class="text-xs md:text-sm">
                            <p>{{ $order->fecha_pedido->format('d/m/Y') }}</p>
                            <p class="text-gray-600">{{ $order->fecha_pedido->format('H:i') }}</p>
                        </div>
                    </td>
                    <td class="font-bold text-xs md:text-sm whitespace-nowrap" style="color: #58355E;">
                        ₡{{ number_format($order->total, 0) }}
                    </td>
                    <td class="hidden xl:table-cell">
                        <span class="text-xs px-2 py-1 rounded whitespace-nowrap" style="background-color: #E8F0DC;">
                            @if($order->metodo_pago == 'simpe_movil') SINPE Móvil
                            @else Efectivo
                            @endif
                        </span>
                    </td>
                    <td>
                        <span class="text-sm px-2 py-1 rounded" style="background-color: #E8F0DC;">
                            @if($order->metodo_envio == 'uber_flash') Uber
                            @elseif($order->metodo_envio == 'correos') Correos
                            @else Retiro
                            @endif
                        </span>
                    </td>
                    <td>
                        <span class="px-3 py-1 rounded-full text-sm font-semibold
                            @if($order->estado == 'pendiente') bg-yellow-100 text-yellow-800
                            @elseif($order->estado == 'pagado') bg-blue-100 text-blue-800
                            @elseif($order->estado == 'en_proceso') bg-purple-100 text-purple-800
                            @elseif($order->estado == 'enviado') bg-indigo-100 text-indigo-800
                            @elseif($order->estado == 'entregado') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">
                            {{ ucfirst(str_replace('_', ' ', $order->estado)) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" 
                           class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                            <i class="fas fa-eye"></i> Ver
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-8 text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-3"></i>
                        <p>No hay pedidos con este estado</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>
@endsection
