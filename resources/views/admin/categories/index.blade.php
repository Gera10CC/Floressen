@extends('layouts.admin')

@section('title', 'Categorías - Floressen')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-3">
    <h1 class="text-2xl md:text-3xl font-bold" style="color: var(--color-thamar-black);">Categorías</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn-primary-floressen text-sm md:text-base w-full md:w-auto text-center">
        <i class="fas fa-plus mr-2"></i>Nueva Categoría
    </a>
</div>

<div class="product-card p-3 md:p-6">
    <div class="overflow-x-auto">
        <table class="table-floressen min-w-full">
            <thead>
                <tr>
                    <th class="text-xs md:text-sm">ID</th>
                    <th class="text-xs md:text-sm hidden md:table-cell">Imagen</th>
                    <th class="text-xs md:text-sm">Nombre</th>
                    <th class="text-xs md:text-sm hidden lg:table-cell">Slug</th>
                    <th class="text-xs md:text-sm">Nº Productos</th>
                    <th class="text-xs md:text-sm">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td class="font-semibold text-xs md:text-sm">{{ $category->id }}</td>
                    <td class="hidden md:table-cell">
                        @if($category->imagen_cloudinary_url)
                            <img src="{{ $category->imagen_cloudinary_url }}" 
                                 alt="{{ $category->nombre }}" 
                                 class="w-12 h-12 object-cover rounded-lg border-2"
                                 style="border-color: #58355E;">
                        @else
                            <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center text-2xl">
                                ✨
                            </div>
                        @endif
                    </td>
                    <td>
                        <div class="font-semibold text-xs md:text-sm">{{ $category->nombre }}</div>
                        @if($category->descripcion)
                        <div class="text-xs text-gray-600 hidden md:block">{{ Str::limit($category->descripcion, 50) }}</div>
                        @endif
                    </td>
                    <td class="hidden lg:table-cell"><code class="text-xs bg-gray-100 px-2 py-1 rounded">{{ $category->slug }}</code></td>
                    <td>
                        <span class="px-2 md:px-3 py-1 rounded-full text-xs font-semibold" 
                              style="background-color: #E8F0DC;">
                            {{ $category->products_count }} productos
                        </span>
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.categories.edit', $category) }}" 
                               class="px-2 md:px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs md:text-sm">
                                <i class="fas fa-edit" style="color: white;"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" 
                                  method="POST" 
                                  id="delete-category-form-{{ $category->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDeleteCategory({{ $category->id }}, '{{ $category->nombre }}')"
                                        class="px-2 md:px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-xs md:text-sm">
                                    <i class="fas fa-trash" style="color: white;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-8 text-gray-500">
                        <i class="fas fa-folder-open text-4xl mb-3"></i>
                        <p class="text-sm md:text-base">No hay categorías registradas</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $categories->links() }}
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDeleteCategory(categoryId, categoryName) {
    confirmDelete(
        '¿Eliminar categoría?',
        `¿Deseas eliminar la categoría "${categoryName}"?`
    ).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-category-form-' + categoryId).submit();
        }
    });
}
</script>
@endpush
