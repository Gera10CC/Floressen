@extends('layouts.admin')

@section('title', 'Editar Categoría - Floressen')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold" style="color: var(--color-thamar-black);">Editar Categoría</h1>
        <a href="{{ route('admin.categories.index') }}" class="btn-secondary-floressen">
            <i class="fas fa-arrow-left mr-2"></i>Volver
        </a>
    </div>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="product-card p-6">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <!-- Nombre -->
            <div>
                <label class="block text-sm font-semibold mb-2">Nombre de la Categoría *</label>
                <input type="text" name="nombre" value="{{ old('nombre', $category->nombre) }}" required
                       class="form-input-floressen w-full">
                @error('nombre')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Slug (solo lectura) -->
            <div>
                <label class="block text-sm font-semibold mb-2">Slug</label>
                <input type="text" value="{{ $category->slug }}" disabled
                       class="form-input-floressen w-full bg-gray-100">
                <p class="text-xs text-gray-600 mt-1">El slug no se puede modificar</p>
            </div>

            <!-- Descripción -->
            <div>
                <label class="block text-sm font-semibold mb-2">Descripción</label>
                <textarea name="descripcion" rows="4"
                          class="form-input-floressen w-full">{{ old('descripcion', $category->descripcion) }}</textarea>
                @error('descripcion')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Imagen de Categoría -->
            <div>
                <label class="block text-sm font-semibold mb-2">Imagen de Categoría</label>
                <p class="text-xs text-gray-600 mb-3">Sube una imagen o ícono para representar esta categoría (opcional)</p>
                
                @if($category->imagen_cloudinary_url)
                <div class="mb-3">
                    <p class="text-xs font-semibold mb-2">Imagen Actual:</p>
                    <div class="image-preview-container">
                        <div class="image-preview-item">
                            <img src="{{ $category->imagen_cloudinary_url }}" alt="{{ $category->nombre }}">
                            <div class="image-preview-overlay">
                                <div class="image-preview-name">Imagen actual</div>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                <div class="file-upload-wrapper">
                    <input type="file" 
                           id="imagen_input" 
                           name="imagen" 
                           accept="image/*"
                           class="file-upload-input"
                           onchange="handleImageSelect(event, 'imagen-preview')">
                    <label for="imagen_input" class="file-upload-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-12 h-12 mb-2">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                        </svg>
                        <span class="font-semibold">{{ $category->imagen_cloudinary_url ? 'Cambiar imagen' : 'Haz clic o arrastra la imagen aquí' }}</span>
                        <span class="text-xs text-gray-500 mt-1">PNG, JPG, SVG hasta 10MB</span>
                    </label>
                </div>
                
                <div id="imagen-preview" class="image-preview-container mt-3"></div>
                
                @error('imagen')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Info de Productos -->
            <div class="p-4 rounded-lg" style="background-color: #E8F0DC;">
                <p class="text-sm">
                    <i class="fas fa-info-circle mr-2"></i>
                    Esta categoría tiene <strong>{{ $category->products_count }}</strong> producto(s) asociado(s)
                </p>
            </div>
        </div>

        <!-- Botones -->
        <div class="flex gap-4 mt-8 pt-6 border-t">
            <button type="submit" class="btn-primary-floressen">
                <i class="fas fa-save mr-2"></i>Guardar Cambios
            </button>
            <a href="{{ route('admin.categories.index') }}" class="btn-secondary-floressen">
                Cancelar
            </a>
            <button type="button" onclick="confirmDeleteCategory()" 
                    class="ml-auto px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700"
                    {{ $category->products_count > 0 ? 'disabled title="No se puede eliminar una categoría con productos"' : '' }}>
                <i class="fas fa-trash mr-2"></i>Eliminar Categoría
            </button>
        </div>
    </form>

    <form id="deleteForm" action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>
</div>

@push('scripts')
<script>
function handleImageSelect(event, containerId) {
    const file = event.target.files[0];
    const container = document.getElementById(containerId);
    container.innerHTML = '';
    
    if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const previewItem = document.createElement('div');
            previewItem.className = 'image-preview-item';
            
            const img = document.createElement('img');
            img.src = e.target.result;
            
            const overlay = document.createElement('div');
            overlay.className = 'image-preview-overlay';
            
            const fileName = document.createElement('div');
            fileName.className = 'image-preview-name';
            fileName.textContent = file.name;
            
            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'image-preview-remove';
            removeBtn.innerHTML = '<i class="fas fa-times"></i>';
            removeBtn.onclick = function() {
                container.innerHTML = '';
                event.target.value = '';
            };
            
            overlay.appendChild(fileName);
            overlay.appendChild(removeBtn);
            previewItem.appendChild(img);
            previewItem.appendChild(overlay);
            container.appendChild(previewItem);
        }
        reader.readAsDataURL(file);
    }
}

// Drag & Drop
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('imagen_input');
    
    if (fileInput) {
        const label = fileInput.nextElementSibling;
        
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            label.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            label.addEventListener(eventName, () => label.classList.add('drag-over'), false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            label.addEventListener(eventName, () => label.classList.remove('drag-over'), false);
        });
        
        label.addEventListener('drop', function(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files;
            
            const event = new Event('change', { bubbles: true });
            fileInput.dispatchEvent(event);
        }, false);
    }
});

function confirmDeleteCategory() {
    confirmDelete(
        '¿Eliminar categoría?',
        '¿Estás seguro de eliminar esta categoría?'
    ).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteForm').submit();
        }
    });
}
</script>
@endpush
@endsection
