@extends('layouts.frontend')

@section('title', $product->nombre . ' - Floressen')

@section('content')
<section class="container mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="mb-6 text-sm">
        <a href="{{ route('home') }}" class="hover:underline">Inicio</a>
        <span class="mx-2">/</span>
        <a href="{{ route('products.index') }}" class="hover:underline">Productos</a>
        <span class="mx-2">/</span>
        <a href="{{ route('products.index', ['categoria' => $product->category_id]) }}" class="hover:underline">
            {{ $product->category->nombre }}
        </a>
        <span class="mx-2">/</span>
        <span class="text-gray-500">{{ $product->nombre }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-16">
        <!-- Galería de Imágenes -->
        <div>
            <div class="mb-4 rounded-lg overflow-hidden shadow-lg">
                @if($product->imagen_principal_cloudinary_url)
                    <img id="mainImage" src="{{ $product->imagen_principal_cloudinary_url }}" 
                         alt="{{ $product->nombre }}" 
                         class="w-full h-96 object-cover">
                @else
                    <div class="w-full h-96 flex items-center justify-center" style="background-color: #E8F0DC;">
                        <i class="fas fa-image text-6xl text-gray-400"></i>
                    </div>
                @endif
            </div>

            <!-- Miniaturas -->
            @if($product->images->count() > 0)
            <div class="grid grid-cols-4 gap-2">
                @if($product->imagen_principal_cloudinary_url)
                <img src="{{ $product->imagen_principal_cloudinary_url }}" 
                     alt="{{ $product->nombre }}" 
                     class="w-full h-24 object-cover rounded cursor-pointer hover:opacity-75 transition"
                     onclick="document.getElementById('mainImage').src='{{ $product->imagen_principal_cloudinary_url }}'">
                @endif
                @foreach($product->images as $image)
                <img src="{{ $image->cloudinary_url }}" 
                     alt="{{ $product->nombre }}" 
                     class="w-full h-24 object-cover rounded cursor-pointer hover:opacity-75 transition"
                     onclick="document.getElementById('mainImage').src='{{ $image->cloudinary_url }}'">
                @endforeach
            </div>
            @endif
        </div>

        <!-- Información del Producto -->
        <div>
            <div class="mb-4">
                @if($product->en_oferta)
                    <span class="badge-oferta mr-2">OFERTA</span>
                @endif
                @if($product->stock <= 0)
                    <span class="badge-agotado">AGOTADO</span>
                @endif
            </div>

            <h1 class="text-4xl font-bold mb-3" style="font-family: 'Playfair Display', serif; color: var(--color-thamar-black);">
                {{ $product->nombre }}
            </h1>

            <p class="text-lg text-gray-600 mb-6">{{ $product->category->nombre }}</p>

            <!-- Precio -->
            <div class="mb-6">
                @if($product->en_oferta && $product->precio_oferta)
                    <!-- Precio de oferta -->
                    <div class="flex items-baseline gap-3 mb-2">
                        <p class="text-3xl font-bold" style="color: #58355E;">
                            ₡{{ number_format($product->precio_oferta, 0) }}
                        </p>
                        <p class="text-lg text-gray-400 line-through">
                            ₡{{ number_format($product->precio_venta, 0) }}
                        </p>
                    </div>
                    <p class="text-sm font-semibold mb-2" style="color: #58355E;">
                        <i class="fas fa-tag mr-1"></i>
                        ¡Ahorrás ₡{{ number_format($product->precio_venta - $product->precio_oferta, 0) }}!
                    </p>
                @else
                    <!-- Precio normal -->
                    <p class="text-3xl font-bold mb-2" style="color: var(--color-thamar-black);">
                        ₡{{ number_format($product->precio_venta, 0) }}
                    </p>
                @endif
                
                @if($product->stock > 0)
                    <p class="text-sm text-gray-500 mt-1">
                        <i class="fas fa-check-circle text-green-600 mr-1"></i>
                        Stock disponible: {{ $product->stock }} unidades
                    </p>
                @else
                    <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mt-3">
                        <p class="text-sm font-semibold text-orange-800 mb-2">
                            <i class="fas fa-exclamation-circle mr-1"></i>
                            Producto agotado - Disponible por encargo
                        </p>
                        @if($product->precio_encargo && $product->precio_encargo > 0)
                            <p class="text-sm text-gray-700">
                                <i class="fas fa-hand-holding-usd mr-1"></i>
                                <strong>Anticipo requerido:</strong> ₡{{ number_format($product->precio_encargo, 0) }}
                            </p>
                            <p class="text-xs text-gray-600 mt-1">
                                Pagas ₡{{ number_format($product->precio_encargo, 0) }} ahora y el resto al notificarte cuando el pedido esté en Costa Rica.
                            </p>
                        @else
                            <p class="text-sm text-gray-600">
                                <i class="fas fa-info-circle mr-1"></i>
                                Pago completo al hacer el encargo
                            </p>
                        @endif
                    </div>
                @endif
            </div>


            <!-- Botón de Compra -->
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-8">
                @csrf
                @if($product->stock > 0)
                    <button type="submit" class="btn-primary-floressen w-full py-4 text-lg">
                        <i class="fas fa-shopping-cart mr-2"></i>Agregar al Carrito
                    </button>
                @else
                    <button type="submit" class="btn-encargar w-full py-4 text-lg">
                        <i class="fas fa-box mr-2"></i>
                        Encargar
                    </button>
                    @if($product->precio_encargo && $product->precio_encargo > 0)
                        <p class="text-xs text-center text-gray-600 mt-2">
                            <i class="fas fa-info-circle mr-1"></i>
                            Anticipo: ₡{{ number_format($product->precio_encargo, 0) }}. Resto cuando te notifiquemos que el pedido está en Costa Rica.
                        </p>
                    @endif
                @endif
            </form>
            
              <!-- Descripción -->
            @if($product->descripcion)
            <div class="mb-8">
                <h2 class="text-xl font-bold mb-3" style="font-family: 'Playfair Display', serif;">Descripción</h2>
                <p class="text-gray-700 leading-relaxed">{{ $product->descripcion }}</p>
            </div>
            @endif


            <!-- Información Adicional -->
            <div class="p-4 rounded-lg" style="background-color: #E8F0DC;">
                <h3 class="font-bold mb-3" style="font-family: 'Playfair Display', serif;">Información de Compra</h3>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-600 mr-2 mt-1"></i>
                        <span>Pago seguro con SINPE Móvil o efectivo al recoger</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-truck text-green-600 mr-2 mt-1"></i>
                        <span>Envío a todo Costa Rica (Uber Flash solo GAM o Correos)</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-handshake text-green-600 mr-2 mt-1"></i>
                        <span>Opción de retiro directo disponible</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Productos Relacionados -->
    @if($productosRelacionados->count() > 0)
    <section class="mt-16">
        <h2 class="text-3xl font-bold mb-8 text-center" style="font-family: 'Playfair Display', serif;">Productos Relacionados</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($productosRelacionados as $related)
            <div class="product-card">
                <a href="{{ route('products.show', $related->slug) }}">
                    <div class="relative">
                        @if($related->imagen_principal_cloudinary_url)
                            <img src="{{ $related->imagen_principal_cloudinary_url }}" 
                                 alt="{{ $related->nombre }}" 
                                 class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 flex items-center justify-center" style="background-color: #E8F0DC;">
                                <i class="fas fa-image text-3xl text-gray-400"></i>
                            </div>
                        @endif
                        
                        @if($related->en_oferta)
                            <span class="badge-oferta absolute top-2 left-2">OFERTA</span>
                        @endif
                    </div>
                    
                    <div class="p-4">
                        <h3 class="font-semibold mb-2" style="font-family: 'Playfair Display', serif;">{{ $related->nombre }}</h3>
                        @if($related->en_oferta && $related->precio_oferta)
                            <div class="flex items-baseline gap-2">
                                <p class="precio-venta" style="color: #58355E;">
                                    ₡{{ number_format($related->precio_oferta, 0) }}
                                </p>
                                <p class="text-sm text-gray-400 line-through">
                                    ₡{{ number_format($related->precio_venta, 0) }}
                                </p>
                            </div>
                        @else
                            <p class="precio-venta">₡{{ number_format($related->precio_venta, 0) }}</p>
                        @endif
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </section>
    @endif
</section>
@endsection
