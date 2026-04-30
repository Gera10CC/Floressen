@extends('layouts.admin')

@section('title', 'Sliders - Floressen')

@section('content')
<div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-3">
    <h1 class="text-xl md:text-3xl font-bold" style="color: var(--color-thamar-black);">Sliders de la Página Principal</h1>
    <a href="{{ route('admin.sliders.create') }}" class="btn-primary-floressen text-sm md:text-base w-full md:w-auto text-center">
        <i class="fas fa-plus mr-2"></i>Nuevo Slider
    </a>
</div>

<div class="product-card p-3 md:p-6">
    <p class="text-xs md:text-sm text-gray-600 mb-6">
        <i class="fas fa-info-circle mr-1"></i>
        Arrastra las filas para cambiar el orden de los sliders
    </p>

    <div class="overflow-x-auto">
        <table class="table-floressen min-w-full">
            <thead>
                <tr>
                    <th class="text-xs md:text-sm">Orden</th>
                    <th class="text-xs md:text-sm">Imagen</th>
                    <th class="text-xs md:text-sm">Título</th>
                    <th class="text-xs md:text-sm hidden md:table-cell">Estado</th>
                    <th class="text-xs md:text-sm">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sliders as $slider)
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-grip-vertical text-gray-400 text-xs md:text-base"></i>
                            <span class="font-bold text-base md:text-lg">{{ $slider->orden }}</span>
                        </div>
                    </td>
                    <td>
                        @if($slider->cloudinary_url)
                        <img src="{{ $slider->cloudinary_url }}" alt="{{ $slider->titulo }}"
                             class="w-20 h-12 md:w-32 md:h-20 object-cover rounded shadow">
                        @endif
                    </td>
                    <td>
                        <div>
                            <p class="font-semibold text-xs md:text-sm">{{ Str::limit($slider->titulo, 30) }}</p>
                            @if($slider->subtitulo)
                            <p class="text-xs text-gray-600 hidden lg:block">{{ Str::limit($slider->subtitulo, 40) }}</p>
                            @endif
                            @if($slider->enlace)
                            <a href="{{ $slider->enlace }}" target="_blank" class="text-xs text-blue-600 hover:underline hidden xl:block">
                                <i class="fas fa-external-link-alt mr-1"></i>{{ Str::limit($slider->enlace, 30) }}
                            </a>
                            @endif
                        </div>
                    </td>
                    <td class="hidden md:table-cell">
                        @if($slider->activo)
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
                            <a href="{{ route('admin.sliders.edit', $slider) }}" 
                               class="px-2 md:px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700 text-xs md:text-sm">
                                <i class="fas fa-edit" style="color: white;"></i>
                            </a>
                            <form action="{{ route('admin.sliders.destroy', $slider) }}" 
                                  method="POST" 
                                  id="delete-slider-form-{{ $slider->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDeleteSlider({{ $slider->id }}, '{{ $slider->titulo }}')"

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
                        <i class="fas fa-images text-4xl mb-3"></i>
                        <p>No hay sliders registrados</p>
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
function confirmDeleteSlider(sliderId, sliderTitle) {
    confirmDelete(
        '¿Eliminar slider?',
        `¿Deseas eliminar "${sliderTitle}"?`
    ).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-slider-form-' + sliderId).submit();
        }
    });
}
</script>
@endpush
