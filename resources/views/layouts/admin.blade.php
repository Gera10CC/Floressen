<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Floressen')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Cropper.js para recorte de imágenes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
    <style>
        /* Mobile menu styles */
        #mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-in-out;
        }
        #mobile-menu.active {
            max-height: 500px;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col" style="background-color: #f5f5f5;">
    <!-- Header -->
    <header style="background-color: #58355E;" class="shadow-md">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="{{ route('admin.dashboard') }}" class="text-xl md:text-2xl font-bold" style="color: #ffffff;">
                    Floressen Admin
                </a>
                
                <!-- Hamburger Button (visible on mobile) -->
                <button id="mobile-menu-button" class="lg:hidden text-white text-2xl focus:outline-none">
                    <i class="fas fa-bars"></i>
                </button>

                <!-- Desktop Navigation (hidden on mobile) -->
                <nav class="hidden lg:flex items-center gap-4 xl:gap-6">
    
                    <a href="{{ route('admin.products.index') }}" class="text-white text-sm xl:text-base">
                        <i class="fas fa-box mr-1"></i>Productos
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="text-white  text-sm xl:text-base">
                        <i class="fas fa-tags mr-1"></i>Categorías
                    </a>
                    <a href="{{ route('admin.sliders.index') }}" class="text-white text-sm xl:text-base">
                        <i class="fas fa-images mr-1"></i>Banner Principal
                    </a>
                    <a href="{{ route('admin.mini-sliders.index') }}" class="text-white text-sm xl:text-base">
                        <i class="fas fa-sliders-h mr-1"></i>Carrusel
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="text-white text-sm xl:text-base">
                        <i class="fas fa-shopping-cart mr-1"></i>Pedidos
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="text-white text-sm xl:text-base">
                        <i class="fas fa-users mr-1"></i>Usuarios
                    </a>
                    <a href="{{ route('home') }}" class="text-white text-sm xl:text-base" target="_blank">
                        <i class="fas fa-external-link-alt mr-1"></i>Ver Sitio
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-white text-sm xl:text-base">
                            <i class="fas fa-sign-out-alt mr-1"></i>Salir
                        </button>
                    </form>
                </nav>
            </div>

            <!-- Mobile Navigation (hidden by default) -->
            <nav id="mobile-menu" class="lg:hidden mt-4">
                <div class="flex flex-col gap-3 py-4 border-t border-gray-700">
                    <a href="{{ route('admin.dashboard') }}" class="text-white py-2">
                        <i class="fas fa-chart-line mr-2"></i>Dashboard
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="text-white py-2">
                        <i class="fas fa-box mr-2"></i>Productos
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="text-white py-2">
                        <i class="fas fa-tags mr-2"></i>Categorías
                    </a>
                    <a href="{{ route('admin.sliders.index') }}" class="text-white py-2">
                        <i class="fas fa-images mr-2"></i>Banner Principal
                    </a>
                    <a href="{{ route('admin.mini-sliders.index') }}" class="text-white py-2">
                        <i class="fas fa-sliders-h mr-2"></i>Carrusel
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="text-white py-2">
                        <i class="fas fa-shopping-cart mr-2"></i>Pedidos
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="text-white py-2">
                        <i class="fas fa-users mr-2"></i>Usuarios
                    </a>
                    <a href="{{ route('home') }}" class="text-white py-2" target="_blank">
                        <i class="fas fa-external-link-alt mr-2"></i>Ver Sitio
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-white py-2 w-full text-left">
                            <i class="fas fa-sign-out-alt mr-2"></i>Salir
                        </button>
                    </form>
                </div>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer style="background-color: var(--color-thamar-black);" class="mt-auto py-6">
        <div class="container mx-auto px-4 text-center text-white">
            <p>&copy; {{ date('Y') }} Floressen - Panel de Administración</p>
        </div>
    </footer>

    <!-- SweetAlert2 Configuration & Helpers -->
    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('active');
                    const icon = this.querySelector('i');
                    if (mobileMenu.classList.contains('active')) {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                    } else {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });
            }
        });

        // Configuración global de SweetAlert2
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // Helper para confirmaciones de eliminación
        function confirmDelete(title = 'Confirmar eliminación', message = '¿Estás seguro de eliminar este elemento?') {
            return Swal.fire({
                title: title,
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            });
        }

        // Helper para confirmaciones generales
        function confirmAction(message, title = '¿Estás seguro?', confirmButtonText = 'Sí, continuar') {
            return Swal.fire({
                title: title,
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#58355E',
                cancelButtonColor: '#6B7280',
                confirmButtonText: confirmButtonText,
                cancelButtonText: 'Cancelar',
                reverseButtons: true
            });
        }

        // Helper para mensajes de éxito
        function showSuccess(message) {
            Toast.fire({
                icon: 'success',
                title: message
            });
        }

        // Helper para mensajes de error
        function showError(message) {
            Toast.fire({
                icon: 'error',
                title: message
            });
        }

        // Mostrar mensajes flash de Laravel
        @if(session('success'))
            showSuccess("{{ session('success') }}");
        @endif

        @if(session('error'))
            showError("{{ session('error') }}");
        @endif
    </script>

    <!-- Image Cropper Modal y Funcionalidad -->
    <div id="cropperModal" class="hidden fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-4xl w-full max-h-[90vh] overflow-hidden">
            <div class="p-4 border-b flex justify-between items-center">
                <h3 class="text-lg font-bold">Recortar y Ajustar Imagen</h3>
                <button onclick="closeCropper()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="p-4 max-h-[60vh] overflow-hidden">
                <img id="cropperImage" class="max-w-full" style="max-height: 50vh;">
            </div>
            <div class="p-4 border-t bg-gray-50 flex flex-wrap gap-2 justify-between items-center">
                <div class="flex gap-2 flex-wrap">
                    <button onclick="cropperInstance.zoom(0.1)" class="px-3 py-2 bg-gray-200 hover:bg-gray-300 rounded text-sm">
                        <i class="fas fa-search-plus"></i> Acercar
                    </button>
                    <button onclick="cropperInstance.zoom(-0.1)" class="px-3 py-2 bg-gray-200 hover:bg-gray-300 rounded text-sm">
                        <i class="fas fa-search-minus"></i> Alejar
                    </button>
                    <button onclick="cropperInstance.rotate(90)" class="px-3 py-2 bg-gray-200 hover:bg-gray-300 rounded text-sm">
                        <i class="fas fa-redo"></i> Rotar
                    </button>
                    <button onclick="cropperInstance.reset()" class="px-3 py-2 bg-gray-200 hover:bg-gray-300 rounded text-sm">
                        <i class="fas fa-undo"></i> Resetear
                    </button>
                </div>
                <div class="flex gap-2">
                    <button onclick="closeCropper()" class="px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded">
                        Cancelar
                    </button>
                    <button onclick="applyCrop()" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded">
                        <i class="fas fa-check"></i> Aplicar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let cropperInstance = null;
        let currentInput = null;
        let currentAspectRatio = null;

        // Inicializar cropper cuando se selecciona una imagen
        function initImageCropper(input, aspectRatio = NaN) {
            currentInput = input;
            currentAspectRatio = aspectRatio;
            
            const file = input.files[0];
            if (!file) return;

            // Validar tipo de archivo
            if (!file.type.match('image.*')) {
                showError('Por favor selecciona un archivo de imagen válido');
                input.value = '';
                return;
            }

            // Leer el archivo
            const reader = new FileReader();
            reader.onload = function(e) {
                const modal = document.getElementById('cropperModal');
                const image = document.getElementById('cropperImage');
                
                image.src = e.target.result;
                modal.classList.remove('hidden');

                // Destruir cropper anterior si existe
                if (cropperInstance) {
                    cropperInstance.destroy();
                }

                // Crear nuevo cropper
                cropperInstance = new Cropper(image, {
                    aspectRatio: aspectRatio,
                    viewMode: 2,
                    dragMode: 'move',
                    autoCropArea: 1,
                    restore: false,
                    guides: true,
                    center: true,
                    highlight: false,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                    toggleDragModeOnDblclick: false,
                });
            };
            reader.readAsDataURL(file);
        }

        // Cerrar el modal del cropper
        function closeCropper() {
            const modal = document.getElementById('cropperModal');
            modal.classList.add('hidden');
            
            if (cropperInstance) {
                cropperInstance.destroy();
                cropperInstance = null;
            }
            
            if (currentInput) {
                currentInput.value = '';
                currentInput = null;
            }
        }

        // Aplicar el recorte
        function applyCrop() {
            if (!cropperInstance || !currentInput) return;

            // Obtener canvas con la imagen recortada
            const canvas = cropperInstance.getCroppedCanvas({
                maxWidth: 4096,
                maxHeight: 4096,
                imageSmoothingEnabled: true,
                imageSmoothingQuality: 'high',
            });

            // Convertir a blob
            canvas.toBlob(function(blob) {
                // Crear un nuevo archivo
                const fileName = currentInput.files[0].name;
                const newFile = new File([blob], fileName, { type: 'image/jpeg' });
                
                // Crear un DataTransfer para actualizar el input
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(newFile);
                currentInput.files = dataTransfer.files;

                // Mostrar vista previa si existe un elemento preview
                const previewId = currentInput.getAttribute('data-preview');
                if (previewId) {
                    const preview = document.getElementById(previewId);
                    if (preview) {
                        preview.src = canvas.toDataURL('image/jpeg');
                        preview.classList.remove('hidden');
                    }
                }

                // Cerrar modal
                const modal = document.getElementById('cropperModal');
                modal.classList.add('hidden');
                
                cropperInstance.destroy();
                cropperInstance = null;
                currentInput = null;

                showSuccess('Imagen recortada correctamente');
            }, 'image/jpeg', 0.95);
        }

        // Prevenir cierre accidental del modal al hacer clic dentro
        document.getElementById('cropperModal')?.querySelector('.bg-white')?.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    </script>

    @stack('scripts')
</body>
</html>
