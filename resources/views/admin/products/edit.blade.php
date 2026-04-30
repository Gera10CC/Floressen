@extends('layouts.admin')

@section('title', 'Editar Producto - Floressen')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold" style="color: var(--color-thamar-black);">Editar Producto</h1>
        <a href="{{ route('admin.products.index') }}" class="btn-secondary-floressen">
            <i class="fas fa-arrow-left mr-2"></i>Volver
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="product-card p-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Nombre -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-2">Nombre del Producto *</label>
                <input type="text" name="nombre" value="{{ old('nombre', $product->nombre) }}" required
                       class="form-input-floressen w-full">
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
                        <option value="{{ $category->id }}" 
                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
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
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required
                       class="form-input-floressen w-full">
                @error('stock')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Precio Venta -->
            <div>
                <label class="block text-sm font-semibold mb-2">Precio de Venta (₡) *</label>
                <input type="number" name="precio_venta" value="{{ old('precio_venta', $product->precio_venta) }}" 
                       min="0" step="0.01" required class="form-input-floressen w-full">
                @error('precio_venta')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Precio Encargo -->
            <div>
                <label class="block text-sm font-semibold mb-2">Precio de Encargo (₡)</label>
                <input type="number" name="precio_encargo" value="{{ old('precio_encargo', $product->precio_encargo) }}" 
                       min="0" step="0.01" class="form-input-floressen w-full">
                <p class="text-xs text-gray-600 mt-1">Precio especial cuando el producto está agotado</p>
                @error('precio_encargo')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- En Oferta -->
            <div class="md:col-span-2">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="en_oferta" value="1" 
                           {{ old('en_oferta', $product->en_oferta) ? 'checked' : '' }}
                           id="en_oferta_check" onchange="togglePrecioOferta()"
                           class="mr-3 w-5 h-5">
                    <span class="font-semibold">Marcar como oferta</span>
                </label>
                <p class="text-xs text-gray-600 mt-1 ml-8">Los productos en oferta aparecen con badge especial y precio rebajado</p>
            </div>

            <!-- Destacado -->
            <div class="md:col-span-2">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="destacado" value="1" 
                           {{ old('destacado', $product->destacado) ? 'checked' : '' }}
                           class="mr-3 w-5 h-5">
                    <span class="font-semibold">Marcar como destacado</span>
                </label>
                <p class="text-xs text-gray-600 mt-1 ml-8">Máximo recomendado: 6 productos</p>
            </div>

            <!-- Precio Oferta (se muestra solo si está en oferta) -->
            <div id="precio_oferta_container" class="md:col-span-2" style="display: {{ old('en_oferta', $product->en_oferta) ? 'block' : 'none' }};">
                <label class="block text-sm font-semibold mb-2">Precio de Oferta (₡) *</label>
                <input type="number" name="precio_oferta" value="{{ old('precio_oferta', $product->precio_oferta) }}" min="0" step="0.01"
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
                          class="form-input-floressen w-full">{{ old('descripcion', $product->descripcion) }}</textarea>
                @error('descripcion')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Imagen Principal Actual -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-2">Imagen Principal Actual</label>
                @if($product->imagen_principal_cloudinary_url)
                <div class="mb-3">
                    <img src="{{ $product->imagen_principal_cloudinary_url }}" 
                         alt="{{ $product->nombre }}" 
                         class="w-48 h-48 object-cover rounded-lg shadow">
                </div>
                @endif
                <label class="block text-sm font-semibold mb-3">Cambiar Imagen Principal</label>
                <div class="file-upload-wrapper">
                    <input type="file" name="imagen_principal" accept="image/*"
                           id="imagen_principal" class="file-upload-input"
                           data-preview="previewPrincipal"
                           onchange="initImageCropper(this, 1)">
                    <label for="imagen_principal" class="file-upload-label">
                        <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
                        <div class="file-upload-text">Arrastra una nueva imagen o haz clic para seleccionar</div>
                        <div class="file-upload-hint">Deja vacío si no deseas cambiar • Se abrirá editor para recortar</div>
                    </label>
                </div>
                <img id="previewPrincipal" class="hidden mt-4 max-w-xs rounded-lg shadow-lg">
                @error('imagen_principal')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Galería de Imágenes Actual -->
            @if($product->images->count() > 0)
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-3">Imágenes de la Galería</label>
                <div class="grid grid-cols-3 gap-3 mb-4">
                    @foreach($product->images as $image)
                    <div class="relative">
                        <img src="{{ $image->cloudinary_url }}" alt="Imagen" 
                             class="w-full h-32 object-cover rounded-lg shadow">
                        <button type="button" 
                                onclick="deleteImage({{ $image->id }})"
                                class="absolute top-2 right-2 bg-red-600 text-white w-8 h-8 rounded-full hover:bg-red-700">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Agregar Nuevas Imágenes -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-3">Agregar Imágenes Adicionales</label>
                <div class="file-upload-wrapper">
                    <input type="file" name="imagenes[]" accept="image/*" multiple
                           id="imagenes_adicionales" class="file-upload-input"
                           onchange="handleMultipleFiles(event, 'previewGallery')">
                    <label for="imagenes_adicionales" class="file-upload-label">
                        <i class="fas fa-images file-upload-icon"></i>
                        <div class="file-upload-text">Arrastra imágenes adicionales o haz clic para seleccionar</div>
                        <div class="file-upload-hint">Puedes agregar más imágenes a la galería</div>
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
                <i class="fas fa-save mr-2"></i>Guardar Cambios
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn-secondary-floressen">
                Cancelar
            </a>
            <button type="button" onclick="confirmDeleteProduct()" class="ml-auto px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                <i class="fas fa-trash mr-2"></i>Eliminar Producto
            </button>
        </div>
    </form>

    <!-- Form de eliminación oculto -->
    <form id="deleteForm" action="{{ route('admin.products.destroy', $product) }}" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <!-- Form para eliminar imágenes de galería -->
    <form id="deleteImageForm" method="POST" class="hidden">
        @csrf
        @method('DELETE')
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

function confirmDeleteProduct() {
    confirmDelete(
        '¿Eliminar producto?',
        '¿Estás seguro de eliminar este producto? Esta acción no se puede deshacer.'
    ).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('deleteForm').submit();
        }
    });
}

function deleteImage(imageId) {
    confirmDelete(
        '¿Eliminar imagen?',
        '¿Deseas eliminar esta imagen de la galería?'
    ).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('deleteImageForm');
            form.action = `/admin/products/${imageId}/delete-image`;
            form.submit();
        }
    });
}
</script>
@endsection
