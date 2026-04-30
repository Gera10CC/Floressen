@extends('layouts.admin')

@section('title', 'Editar Slider - Floressen')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold" style="color: var(--color-thamar-black);">Editar Slider</h1>
        <a href="{{ route('admin.sliders.index') }}" class="btn-secondary-floressen">
            <i class="fas fa-arrow-left mr-2"></i>Volver
        </a>
    </div>

    <form action="{{ route('admin.sliders.update', $slider) }}" method="POST" enctype="multipart/form-data" class="product-card p-6">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <!-- Imagen Actual -->
            <div>
                <label class="block text-sm font-semibold mb-2">Imagen Actual</label>
                @if($slider->cloudinary_url)
                <div class="mb-3">
                    <img src="{{ $slider->cloudinary_url }}" alt="{{ $slider->titulo }}"
                         class="w-full h-48 object-cover rounded-lg shadow">
                </div>
                @endif
                <label class="block text-sm font-semibold mb-2">Cambiar Imagen</label>
                <input type="file" name="imagen" accept="image/*"
                       id="slider_imagen" class="form-input-floressen w-full"
                       data-preview="previewSlider"
                       onchange="initImageCropper(this, 16/5)">
                <p class="text-xs text-gray-600 mt-1">Deja vacío si no deseas cambiar • Se abrirá editor para recortar</p>
                <img id="previewSlider" class="hidden mt-4 max-w-full rounded-lg shadow-lg">
                @error('imagen')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Título -->
            <div>
                <label class="block text-sm font-semibold mb-2">Título *</label>
                <input type="text" name="titulo" value="{{ old('titulo', $slider->titulo) }}" required
                       class="form-input-floressen w-full">
                @error('titulo')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Subtítulo -->
            <div>
                <label class="block text-sm font-semibold mb-2">Subtítulo</label>
                <input type="text" name="subtitulo" value="{{ old('subtitulo', $slider->subtitulo) }}"
                       class="form-input-floressen w-full">
                @error('subtitulo')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Link -->
            <div>
                <label class="block text-sm font-semibold mb-2">Enlace (URL)</label>
                <input type="url" name="enlace" value="{{ old('enlace', $slider->enlace) }}"
                       class="form-input-floressen w-full">
                @error('enlace')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Orden -->
            <div>
                <label class="block text-sm font-semibold mb-2">Orden de Visualización *</label>
                <input type="number" name="orden" value="{{ old('orden', $slider->orden) }}" min="1" required
                       class="form-input-floressen w-full">
                @error('orden')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Activo -->
            <div>
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="activo" value="1" 
                           {{ old('activo', $slider->activo) ? 'checked' : '' }}
                           class="mr-3 w-5 h-5">
                    <span class="font-semibold">Activar slider</span>
                </label>
            </div>
        </div>

        <!-- Botones -->
        <div class="flex gap-4 mt-8 pt-6 border-t">
            <button type="submit" class="btn-primary-floressen">
                <i class="fas fa-save mr-2"></i>Guardar Cambios
            </button>
            <a href="{{ route('admin.sliders.index') }}" class="btn-secondary-floressen">
                Cancelar
            </a>
            <button type="button" onclick="confirmDeleteSlider()" class="ml-auto px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                <i class="fas fa-trash mr-2"></i>Eliminar Slider
            </button>
        </div>
    </form>

    <form id="deleteForm" action="{{ route('admin.sliders.destroy', $slider) }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
</div>

<script>
function confirmDeleteSlider() {
    confirmDelete(
        '¿Eliminar slider?',
        '¿Estás seguro de eliminar este slider?'
    ).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteForm').submit();
        }
    });
}
</script>
@endsection
