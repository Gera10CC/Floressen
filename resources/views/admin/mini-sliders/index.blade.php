@extends('layouts.admin')

@section('title', 'Carrusel - Floressen')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-3">
    <div>
        <h1 class="text-xl md:text-3xl font-bold" style="color: var(--color-thamar-black);">Carrusel (Mini Sliders)</h1>
        <p class="text-sm text-gray-600 mt-1">Slider pequeño tipo carrusel con imágenes y enlaces personalizados</p>
    </div>
    <a href="{{ route('admin.mini-sliders.create') }}" class="btn-primary-floressen text-sm md:text-base w-full md:w-auto text-center">
        <i class="fas fa-plus mr-2"></i>Nuevo Slide
    </a>
</div>

<div class="product-card p-3 md:p-6">
    <p class="text-xs md:text-sm text-gray-600 mb-6">
        <i class="fas fa-info-circle mr-1"></i>
        Este carrusel aparece en la página de inicio. Los slides rotan automáticamente cada 4 segundos.
    </p>

    <div class="overflow-x-auto">
        <table class="table-floressen min-w-full">
            <thead>
                <tr>
                    <th class="text-xs md:text-sm">Orden</th>
                    <th class="text-xs md:text-sm">Imagen</th>
                    <th class="text-xs md:text-sm">Información</th>
                    <th class="text-xs md:text-sm hidden md:table-cell">Estado</th>
                    <th class="text-xs md:text-sm">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($miniSliders as $slide)
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-grip-vertical text-gray-400 text-xs md:text-base"></i>
                            <span class="font-bold text-base md:text-lg">{{ $slide->orden }}</span>
                        </div>
                    </td>
                    <td>
                        @if($slide->cloudinary_url)
                        <img src="{{ $slide->cloudinary_url }}" alt="{{ $slide->titulo }}"
                             class="w-20 h-12 md:w-32 md:h-20 object-cover rounded shadow">
                        @endif
                    </td>
                    <td>
                        <div>
                            @if($slide->titulo)
                            <p class="font-semibold text-xs md:text-sm">{{ Str::limit($slide->titulo, 30) }}</p>
                            @endif
                            @if($slide->subtitulo)
                            <p class="text-xs text-gray-600 hidden lg:block">{{ Str::limit($slide->subtitulo, 40) }}</p>
                            @endif
                            @if($slide->enlace)
                            <a href="{{ $slide->enlace }}" target="_blank" class="text-xs text-blue-600 hover:underline hidden xl:block">
                                <i class="fas fa-external-link-alt mr-1"></i>{{ Str::limit($slide->enlace, 30) }}
                            </a>
                            @else
                            <p class="text-xs text-gray-400 italic">Sin enlace</p>
                            @endif
                        </div>
                    </td>
                    <td class="hidden md:table-cell">
                        @if($slide->activo)
                        <span class="px-2 md:px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold whitespace-nowrap">
                            <i class="fas fa-check-circle mr-1"></i>Activo
                        </span>
                        @else
                        <span class="px-2 md:px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-semibold whitespace-nowrap">
                            <i class="fas fa-times-circle mr-1"></i>Inactivo
                        </span>
                        @endif
                    </td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.mini-sliders.edit', $slide) }}" 
                               class="px-2 md:px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs md:text-sm">
                                <i class="fas fa-edit" style="color: white;"></i>
                            </a>
                            <form action="{{ route('admin.mini-sliders.destroy', $slide) }}" 
                                  method="POST" 
                                  id="delete-slide-form-{{ $slide->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDeleteSlide({{ $slide->id }}, '{{ $slide->titulo ?? 'este slide' }}')"
                                        class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">
                                    <i class="fas fa-trash" style="color: white;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-8 text-gray-500">
                        <i class="fas fa-sliders-h text-4xl mb-3"></i>
                        <p>No hay slides en el carrusel</p>
                        <a href="{{ route('admin.mini-sliders.create') }}" class="btn-primary-floressen mt-4 inline-block">
                            <i class="fas fa-plus mr-2"></i>Crear Primer Slide
                        </a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
function confirmDeleteSlide(slideId, slideTitle) {
    confirmDelete(
        '¿Eliminar slide?',
        `¿Deseas eliminar "${slideTitle}"?`
    ).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-slide-form-' + slideId).submit();
        }
    });
}
</script>
@endpush
