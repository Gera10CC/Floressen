@extends('layouts.admin')

@section('title', 'Nuevo Producto - Floressen')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold" style="color: var(--color-thamar-black);">Crear Nuevo Producto</h1>
        <a href="{{ route('admin.products.index') }}" class="btn-secondary-floressen">
            <i class="fas fa-arrow-left mr-2"></i>Volver
        </a>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="product-card p-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nombre -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-2">Nombre del Producto *</label>
                <input type="text" name="nombre" value="{{ old('nombre') }}" required
                       class="form-input-floressen w-full" placeholder="Ej: Sérum Hidratante de Vitamina C">
                @error('nombre')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Categoría -->
            <div>
                <label class="block text-sm font-semibold mb-2">Categoría *</label>
                <select name="category_id" required class="form-input-floressen w-full">
                    <option value="">Seleccionar categoría</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->nombre }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Stock -->
            <div>
                <label class="block text-sm font-semibold mb-2">Stock Disponible *</label>
                <input type="number" name="stock" value="{{ old('stock', 0) }}" min="0" required
                       class="form-input-floressen w-full">
                @error('stock')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Precio Venta -->
            <div>
                <label class="block text-sm font-semibold mb-2">Precio de Venta (₡) *</label>
                <input type="number" name="precio_venta" value="{{ old('precio_venta') }}" min="0" step="0.01" required
                       class="form-input-floressen w-full" placeholder="15000">
                @error('precio_venta')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Precio Encargo -->
            <div>
                <label class="block text-sm font-semibold mb-2">Precio de Encargo (₡)</label>
                <input type="number" name="precio_encargo" value="{{ old('precio_encargo') }}" min="0" step="0.01"
                       class="form-input-floressen w-full" placeholder="14000">
                <p class="text-xs text-gray-600 mt-1">Precio especial cuando el producto está agotado</p>
                @error('precio_encargo')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- En Oferta -->
            <div class="md:col-span-2">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="en_oferta" value="1" {{ old('en_oferta') ? 'checked' : '' }}
                           id="en_oferta_check" onchange="togglePrecioOferta()"
                           class="mr-3 w-5 h-5">
                    <span class="font-semibold">Marcar como oferta</span>
                </label>
                <p class="text-xs text-gray-600 mt-1 ml-8">Los productos en oferta aparecen con badge especial y precio rebajado</p>
            </div>

            <!-- Destacado -->
            <div class="md:col-span-2">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="destacado" value="1" {{ old('destacado') ? 'checked' : '' }}
                           class="mr-3 w-5 h-5">
                    <span class="font-semibold">Marcar como destacado</span>
                </label>
             <p class="text-xs text-gray-600 mt-1 ml-8">Máximo recomendado: 6 productos</p>
            </div>
            <!-- Precio Oferta (se muestra solo si está en oferta) -->
            <div id="precio_oferta_container" class="md:col-span-2" style="display: {{ old('en_oferta') ? 'block' : 'none' }};">
                <label class="block text-sm font-semibold mb-2">Precio de Oferta (₡) *</label>
                <input type="number" name="precio_oferta" value="{{ old('precio_oferta') }}" min="0" step="0.01"
                       id="precio_oferta_input"
                       class="form-input-floressen w-full" placeholder="12000">
                <p class="text-xs text-gray-600 mt-1">Este es el precio rebajado que verán los clientes. El precio de venta aparecerá tachado.</p>
                @error('precio_oferta')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Descripción -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-2">Descripción *</label>
                <textarea name="descripcion" rows="5" required
                          class="form-input-floressen w-full" placeholder="Describe el producto, sus beneficios y características...">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Imagen Principal -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-3">Imagen Principal *</label>
                <div class="file-upload-wrapper">
                    <input type="file" name="imagen_principal" accept="image/*" required
                           id="imagen_principal" class="file-upload-input" 
                           data-preview="previewPrincipal"
                           onchange="initImageCropper(this, 1)">
                    <label for="imagen_principal" class="file-upload-label" id="label-imagen_principal">
                        <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
                        <div class="file-upload-text">Arrastra tu imagen aquí o haz clic para seleccionar</div>
                        <div class="file-upload-hint">Formato: JPG, PNG • Tamaño máximo: 2MB • Se abrirá editor para recortar</div>
                    </label>
                </div>
                <img id="previewPrincipal" class="hidden mt-4 max-w-xs rounded-lg shadow-lg">
                @error('imagen_principal')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Imágenes Adicionales -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-3">Imágenes Adicionales</label>
                <div class="file-upload-wrapper">
                    <input type="file" name="imagenes[]" accept="image/*" multiple
                           id="imagenes_adicionales" class="file-upload-input"
                           onchange="handleMultipleFiles(event, 'previewGallery')">
                    <label for="imagenes_adicionales" class="file-upload-label" id="label-imagenes_adicionales">
                        <i class="fas fa-images file-upload-icon"></i>
                        <div class="file-upload-text">Arrastra tus imágenes aquí o haz clic para seleccionar</div>
                        <div class="file-upload-hint">Puedes subir hasta 5 imágenes • JPG, PNG • Máx 2MB cada una</div>
                    </label>
                </div>
                <div id="previewGallery" class="image-preview-container"></div>
                @error('imagenes.*')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Botones -->
        <div class="flex gap-4 mt-8 pt-6 border-t">
            <button type="submit" class="btn-primary-floressen">
                <i class="fas fa-save mr-2"></i>Crear Producto
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn-secondary-floressen">
                Cancelar
            </a>
        </div>
    </form>
</div>

<script>
// Función para manejar imágenes múltiples (sin cropper)
function handleMultipleFiles(event, containerId) {
    const files = event.target.files;
    const container = document.getElementById(containerId);
    container.innerHTML = '';
    
    const filesToProcess = Array.from(files).slice(0, 5);
    
    filesToProcess.forEach((file, index) => {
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
                
                overlay.appendChild(fileName);
                previewItem.appendChild(img);
                previewItem.appendChild(overlay);
                container.appendChild(previewItem);
            }
            reader.readAsDataURL(file);
        }
    });
}

// Drag & Drop functionality
document.addEventListener('DOMContentLoaded', function() {
    const fileInputs = document.querySelectorAll('.file-upload-input');
    
    fileInputs.forEach(input => {
        const label = input.nextElementSibling;
        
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
            input.files = files;
            
            const event = new Event('change', { bubbles: true });
            input.dispatchEvent(event);
        }, false);
    });
});

function togglePrecioOferta() {
    const checkbox = document.getElementById('en_oferta_check');
    const container = document.getElementById('precio_oferta_container');
    const input = document.getElementById('precio_oferta_input');
    
    if (checkbox.checked) {
        container.style.display = 'block';
        input.required = true;
    } else {
        container.style.display = 'none';
        input.required = false;
        input.value = '';
    }
}
</script>
@endsection
