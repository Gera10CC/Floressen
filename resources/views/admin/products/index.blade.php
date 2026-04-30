@extends('layouts.admin')

@section('title', 'Productos - Floressen')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-3">
    <h1 class="text-2xl md:text-3xl font-bold" style="color: var(--color-thamar-black);">
        Gestión de Productos
    </h1>
    <a href="{{ route('admin.products.create') }}" class="btn-primary-floressen text-sm md:text-base w-full md:w-auto text-center">
        <i class="fas fa-plus mr-2"></i>Nuevo Producto
    </a>
</div>

<div class="product-card p-3 md:p-6">

            @if($products->count() > 0)
            <div class="overflow-x-auto">
                <table class="table-floressen min-w-full">
                    <thead>
                        <tr>
                            <th class="text-xs md:text-sm">Imagen</th>
                            <th class="text-xs md:text-sm">Nombre</th>
                            <th class="text-xs md:text-sm hidden lg:table-cell">Categoría</th>
                            <th class="text-xs md:text-sm">Precio Venta</th>
                            <th class="text-xs md:text-sm hidden xl:table-cell">Precio Encargo</th>
                            <th class="text-xs md:text-sm">Stock</th>
                            <th class="text-xs md:text-sm hidden md:table-cell">Estado</th>
                            <th class="text-xs md:text-sm">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>
                                @if($product->imagen_principal_cloudinary_url)
                                    <img src="{{ $product->imagen_principal_cloudinary_url }}" 
                                         alt="{{ $product->nombre }}" 
                                         class="w-12 h-12 md:w-16 md:h-16 object-cover rounded">
                                @else
                                    <div class="w-12 h-12 md:w-16 md:h-16 flex items-center justify-center rounded" style="background-color: #E8F0DC;">
                                        <i class="fas fa-image text-gray-400 text-xs md:text-base"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="font-semibold text-xs md:text-sm">{{ Str::limit($product->nombre, 30) }}</td>
                            <td class="text-xs md:text-sm hidden lg:table-cell">{{ $product->category->nombre }}</td>
                            <td class="text-xs md:text-sm whitespace-nowrap">₡{{ number_format($product->precio_venta, 0) }}</td>
                            <td class="text-xs md:text-sm whitespace-nowrap hidden xl:table-cell">
                                @if($product->precio_encargo)
                                    ₡{{ number_format($product->precio_encargo, 0) }}
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="text-xs md:text-sm">
                                <span class="font-bold {{ $product->stock <= 5 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td class="text-xs md:text-sm hidden md:table-cell">
                                @if($product->stock > 0)
                                    <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-semibold whitespace-nowrap">
                                        Disponible
                                    </span>
                                @else
                                    <span class="badge-agotado">AGOTADO</span>
                                @endif
                                @if($product->en_oferta)
                                    <span class="badge-oferta ml-1">OFERTA</span>
                                @endif
                                @if($product->destacado)
                                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 border border-yellow-400 rounded text-xs font-semibold whitespace-nowrap ml-1">
                                        <i class="fas fa-star mr-1"></i>DESTACADO
                                    </span>
                                @endif
                            </td>
                            <td class="text-xs md:text-sm">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.products.edit', $product) }}"                               
                                    class="px-2 md:px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs md:text-sm">
                                   <i class="fas fa-edit" style="color: white;"></i>
                                        
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" 
                                          id="delete-product-form-{{ $product->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDeleteProduct({{ $product->id }}, '{{ $product->nombre }}')"      
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                    <i class="fas fa-trash" style="color: white;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $products->links() }}
            </div>
            @else
            <div class="text-center py-12">
                <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg mb-4">No hay productos registrados</p>
            <a href="{{ route('admin.products.create') }}" class="btn-primary-floressen">
                Crear Primer Producto
            </a>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDeleteProduct(productId, productName) {
    confirmDelete(
        '¿Eliminar producto?',
        `¿Estás seguro de eliminar "${productName}"? Esta acción no se puede deshacer.`
    ).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-product-form-' + productId).submit();
        }
    });
}
</script>
@endpush
