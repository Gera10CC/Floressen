<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Floressen - Perfumería')</title>
    
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
</head>
<body class="min-h-screen flex flex-col bg-white">
    <!-- Header -->
    <header class="header-floressen sticky top-0 z-50">
        <div class="container mx-auto px-6">
            <div class="flex items-center justify-between py-6">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-light tracking-wider text-floressen-purple" style="font-family: 'Playfair Display', serif; letter-spacing: 2px;">
                        FLORESSEN
                    </a>
                </div>
                
                <!-- Navigation -->
                <nav class="hidden md:flex space-x-12">
                    <a href="{{ route('home') }}" class="text-xs font-medium text-black hover:text-floressen-purple transition-colors uppercase tracking-widest">Inicio</a>
                    <a href="{{ route('products.index') }}" class="text-xs font-medium text-black hover:text-floressen-purple transition-colors uppercase tracking-widest">Productos</a>
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="text-xs font-medium text-black hover:text-floressen-purple transition-colors uppercase tracking-widest">Admin</a>
                    @endauth
                </nav>
                
                <!-- Cart -->
                <div class="flex items-center">
                    <a href="{{ route('cart.index') }}" class="relative group">
                        <i class="fas fa-shopping-bag text-xl text-black hover:text-floressen-purple transition-colors"></i>
                        @if(session('cart') && count(session('cart')) > 0)
                            <span class="cart-badge absolute -top-2 -right-2 rounded-full w-5 h-5 flex items-center justify-center">
                                {{ count(session('cart')) }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>
            
            <!-- Search Bar - Mobile & Desktop -->
            <div class="pb-4">
                <form method="GET" action="{{ route('products.index') }}" class="relative max-w-2xl mx-auto">
                    <input type="text" name="buscar" placeholder="Buscar fragancias..." 
                           class="w-full px-6 py-3 text-sm border border-gray-200 focus:outline-none focus:border-floressen-purple transition-all"
                           style="border-radius: 2px;">
                    <button type="submit" class="absolute right-4 top-3 text-gray-400 hover:text-floressen-purple transition-colors">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-floressen mt-auto">
        <div class="container mx-auto px-6 py-16">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-12">
                <!-- Brand -->
                <div>
                    <h3 class="text-xl font-light mb-4 tracking-wider" style="font-family: 'Playfair Display', serif; letter-spacing: 2px;">
                        FLORESSEN
                    </h3>
                    <p class="text-gray-600 text-sm leading-relaxed">Perfumería de autor. Fragancias únicas para momentos especiales.</p>
                </div>
                
                <!-- Enlaces -->
                <div>
                    <h4 class="font-medium mb-4 text-black text-xs uppercase tracking-widest">Navegación</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-600 hover:text-floressen-purple transition-colors text-sm">Inicio</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-gray-600 hover:text-floressen-purple transition-colors text-sm">Productos</a></li>
                        <li><a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-floressen-purple transition-colors text-sm">Mi Carrito</a></li>
                    </ul>
                </div>
                
                <!-- Contacto -->
                <div>
                    <h4 class="font-medium mb-4 text-black text-xs uppercase tracking-widest">Contacto</h4>
                    <ul class="space-y-2 text-gray-600 text-sm">
                        <li class="flex items-start">
                            <i class="fas fa-envelope mr-3 mt-1 text-floressen-purple w-4"></i>
                            <span class="break-all">wmmatarritamoraga@gmail.com</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone mr-3 text-floressen-purple w-4"></i>
                            <span>+506 7174-5919</span>
                        </li>
                        <li>
                            <a href="https://wa.me/50671745919?text=Hola!%20Me%20gustaría%20información%20sobre%20sus%20fragancias" 
                               target="_blank" 
                               class="flex items-center hover:text-floressen-purple transition-colors">
                                <i class="fab fa-whatsapp mr-3 text-floressen-green w-4"></i>
                                <span>WhatsApp</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-200 pt-8 text-center">
                <p class="text-gray-500 text-xs">&copy; {{ date('Y') }} Floressen. Todos los derechos reservados.</p>
                <p class="text-gray-400 text-xs mt-2">
                    Desarrollado por <a href="https://geraldcalderon.site" target="_blank" rel="noopener noreferrer" class="text-gray-500 hover:text-floressen-purple transition-colors">Gerald Calderón</a>
                </p>
            </div>
        </div>
    </footer>

    <!-- SweetAlert2 Configuration & Helpers -->
    <script>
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
                icon: 'warning',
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

    @stack('scripts')
</body>
</html>
