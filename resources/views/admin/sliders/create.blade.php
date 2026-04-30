@extends('layouts.admin')

@section('title', 'Nuevo Slider - Floressen')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold" style="color: var(--color-thamar-black);">Nuevo Slider</h1>
        <a href="{{ route('admin.sliders.index') }}" class="btn-secondary-floressen">
            <i class="fas fa-arrow-left mr-2"></i>Volver
        </a>
    </div>

    <form action="{{ route('admin.sliders.store') }}" method="POST" enctype="multipart/form-data" class="product-card p-6">
        @csrf

        <div class="space-y-6">
            <!-- Imagen -->
            <div>
                <label class="block text-sm font-semibold mb-2">Imagen del Slider *</label>
                <input type="file" name="imagen" accept="image/*" required
                       id="slider_imagen" class="form-input-floressen w-full"
                       data-preview="previewSlider"
                       onchange="initImageCropper(this, 16/5)">
                <p class="text-xs text-gray-600 mt-1">Tamaño recomendado: 1920x600 px • Se abrirá editor para recortar</p>
                <img id="previewSlider" class="hidden mt-4 max-w-full rounded-lg shadow-lg">
                @error('imagen')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Título -->
            <div>
                <label class="block text-sm font-semibold mb-2">Título *</label>
                <input type="text" name="titulo" value="{{ old('titulo') }}" required
                       class="form-input-floressen w-full" placeholder="Texto principal del slider">
                @error('titulo')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Subtítulo -->
            <div>
                <label class="block text-sm font-semibold mb-2">Subtítulo</label>
                <input type="text" name="subtitulo" value="{{ old('subtitulo') }}"
                       class="form-input-floressen w-full" placeholder="Texto secundario (opcional)">
                @error('subtitulo')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Link -->
            <div>
                <label class="block text-sm font-semibold mb-2">Enlace (URL)</label>
                <input type="url" name="enlace" value="{{ old('enlace') }}"
                       class="form-input-floressen w-full" placeholder="https://ejemplo.com/productos">
                <p class="text-xs text-gray-600 mt-1">URL a la que llevará el botón del slider</p>
                @error('enlace')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Orden -->
            <div>
                <label class="block text-sm font-semibold mb-2">Orden de Visualización *</label>
                <input type="number" name="orden" value="{{ old('orden', 1) }}" min="1" required
                       class="form-input-floressen w-full">
                <p class="text-xs text-gray-600 mt-1">Los sliders se mostrarán según este número (menor primero)</p>
                @error('orden')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Activo -->
            <div>
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="activo" value="1" {{ old('activo', true) ? 'checked' : '' }}
                           class="mr-3 w-5 h-5">
                    <span class="font-semibold">Activar slider</span>
                </label>
                <p class="text-xs text-gray-600 mt-1 ml-8">Solo los sliders activos se mostrarán en la página principal</p>
            </div>
        </div>

        <!-- Botones -->
        <div class="flex gap-4 mt-8 pt-6 border-t">
            <button type="submit" class="btn-primary-floressen">
                <i class="fas fa-save mr-2"></i>Crear Slider
            </button>
            <a href="{{ route('admin.sliders.index') }}" class="btn-secondary-floressen">
                Cancelar
            </a>
        </div>
    </form>
</div>

@endsection
