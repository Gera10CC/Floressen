@extends('layouts.frontend')

@section('title', 'Catálogo de Productos - Floressen')

@section('content')
<section class="container mx-auto px-4 py-12">
    <div class="mb-16 text-center">
        <h1 class="text-6xl font-bold mb-6" style="font-family: 'Playfair Display', serif; color: var(--color-thamar-black); letter-spacing: -2px; line-height: 1.1;">
            Nuestros Productos
        </h1>
        <p class="text-lg text-gray-500 max-w-2xl mx-auto font-light">
            Descubre nuestra colección premium de fragancias facial seleccionados especialmente para ti
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">
        <!-- Filtros Sidebar -->
        <aside class="lg:col-span-1">
            <div class="lg:sticky lg:top-24">
                <div class="mb-6">
                    <h2 class="text-sm uppercase tracking-widest font-semibold mb-1" style="color: #58355E;">
                        Filtros
                    </h2>
                    <div class="h-0.5 w-12" style="background: #58355E;"></div>
                </div>

                <form method="GET" action="{{ route('products.index') }}" class="space-y-6">
                    <!-- Buscador -->
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                        <h3 class="font-semibold mb-4 text-base" style="font-family: 'Playfair Display', serif; color: var(--color-thamar-black);">Buscar Producto</h3>
                        <div class="relative">
                            <input type="text" name="buscar" placeholder="Nombre del producto..." 
                                   value="{{ request('buscar') }}" 
                                   class="form-input-floressen w-full pl-11 text-sm">
                            <i class="fas fa-search absolute left-4 top-4 text-gray-400 text-sm"></i>
                        </div>
                    </div>

                    <!-- Filtro por Categoría -->
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                        <h3 class="font-semibold mb-4 text-base" style="font-family: 'Playfair Display', serif; color: var(--color-thamar-black);">Categorías</h3>
                        <div class="space-y-3">
                            <label class="flex items-center cursor-pointer group">
                                <input type="radio" name="categoria" value="" {{ request('categoria') == '' ? 'checked' : '' }} 
                                       class="w-4 h-4 text-floressen-purple focus:ring-floressen-purple focus:ring-2" style="color: #58355E;">
                                <span class="ml-3 text-sm group-hover:text-floressen-purple transition-colors" style="color: var(--color-thamar-black);">Todas las categorías</span>
                            </label>
                            @foreach($categories as $category)
                            <label class="flex items-center cursor-pointer group">
                                <input type="radio" name="categoria" value="{{ $category->id }}" 
                                       {{ request('categoria') == $category->id ? 'checked' : '' }} 
                                       class="w-4 h-4 text-floressen-purple focus:ring-floressen-purple focus:ring-2">
                                <span class="ml-3 text-sm group-hover:text-floressen-purple transition-colors" style="color: var(--color-thamar-black);">{{ $category->nombre }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Ordenar por Precio -->
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                        <h3 class="font-semibold mb-4 text-base" style="font-family: 'Playfair Display', serif; color: var(--color-thamar-black);">Ordenar por Precio</h3>
                        <div class="space-y-3">
                            <label class="flex items-center cursor-pointer group">
                                <input type="radio" name="orden" value="" {{ request('orden') == '' ? 'checked' : '' }} 
                                       class="w-4 h-4 text-floressen-purple focus:ring-floressen-purple focus:ring-2">
                                <span class="ml-3 text-sm group-hover:text-floressen-purple transition-colors" style="color: var(--color-thamar-black);">Más recientes</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="radio" name="orden" value="precio_asc" {{ request('orden') == 'precio_asc' ? 'checked' : '' }} 
                                       class="w-4 h-4 text-floressen-purple focus:ring-floressen-purple focus:ring-2">
                                <span class="ml-3 text-sm group-hover:text-floressen-purple transition-colors" style="color: var(--color-thamar-black);">Precio: menor a mayor</span>
                            </label>
                            <label class="flex items-center cursor-pointer group">
                                <input type="radio" name="orden" value="precio_desc" {{ request('orden') == 'precio_desc' ? 'checked' : '' }} 
                                       class="w-4 h-4 text-floressen-purple focus:ring-floressen-purple focus:ring-2">
                                <span class="ml-3 text-sm group-hover:text-floressen-purple transition-colors" style="color: var(--color-thamar-black);">Precio: mayor a menor</span>
                            </label>
                        </div>
                    </div>

                    <!-- Filtro por Oferta -->
                    <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition-shadow duration-300">
                        <label class="flex items-center cursor-pointer group">
                            <input type="checkbox" name="oferta" value="1" {{ request('oferta') ? 'checked' : '' }} 
                                   class="w-5 h-5 rounded text-floressen-purple focus:ring-floressen-purple focus:ring-2">
                            <div class="ml-3">
                                <span class="font-semibold text-sm block" style="color: var(--color-thamar-black);">Solo Ofertas</span>
                                <span class="text-xs text-gray-400">Productos con descuento</span>
                            </div>
                        </label>
                    </div>

                    <button type="submit" class="btn-primary-floressen w-full text-sm py-3.5">
                        <i class="fas fa-filter mr-2"></i>Aplicar Filtros
                    </button>

                    @if(request()->hasAny(['buscar', 'categoria', 'orden', 'oferta']))
                    <a href="{{ route('products.index') }}" class="btn-secondary-floressen w-full text-center block text-sm py-3.5">
                        <i class="fas fa-times mr-2"></i>Limpiar Filtros
                    </a>
                    @endif
                </form>
            </div>
        </aside>

        <!-- Grid de Productos -->
        <div class="lg:col-span-3">
            <!-- Header de resultados -->
            <div class="flex items-center justify-between mb-8 pb-6 border-b border-gray-100">
                <div>
                    <h2 class="text-2xl font-bold" style="font-family: 'Playfair Display', serif; color: var(--color-thamar-black); letter-spacing: -0.5px;">
                        @if(request()->hasAny(['buscar', 'categoria', 'precio_min', 'precio_max', 'oferta']))
                            Resultados Filtrados
                        @else
                            Todos los Productos
                        @endif
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">{{ $products->total() }} producto{{ $products->total() != 1 ? 's' : '' }} disponible{{ $products->total() != 1 ? 's' : '' }}</p>
                </div>
                @if(request()->hasAny(['buscar', 'categoria', 'precio_min', 'precio_max', 'oferta']))
                <a href="{{ route('products.index') }}" class="text-sm font-medium hover:underline" style="color: #58355E;">
                    <i class="fas fa-times-circle mr-1"></i>Limpiar filtros
                </a>
                @endif
            </div>

            @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 justify-items-center lg:justify-items-stretch">
                @foreach($products as $product)
                <div class="product-card fade-in-up group">
                    <a href="{{ route('products.show', $product->slug) }}" class="block">
                        <div class="relative overflow-hidden rounded-t-2xl">
                            @if($product->imagen_principal_cloudinary_url)
                                <img src="{{ $product->imagen_principal_cloudinary_url }}" 
                                     alt="{{ $product->nombre }}" 
                                     class="w-full h-80 object-cover">
                            @else
                                <div class="w-full h-80 flex items-center justify-center bg-gray-50">
                                    <i class="fas fa-image text-6xl text-gray-200"></i>
                                </div>
                            @endif
                            
                            <!-- Badges -->
                            <div class="absolute top-5 right-5 flex flex-col gap-2 items-end">
                                @if($product->en_oferta)
                                    <span class="badge-oferta">OFERTA</span>
                                @endif
                                @if($product->stock <= 0)
                                    <span class="badge-agotado">AGOTADO</span>
                                @endif
                            </div>

                            <!-- Overlay en hover -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/0 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        
                        <div class="p-6 bg-white">
                            <div class="flex items-center justify-between mb-2">
                                <p class="text-xs font-semibold uppercase tracking-widest" style="color: #58355E;">
                                    {{ $product->category->nombre }}
                                </p>
                                @if($product->stock > 0 && $product->stock <= 5)
                                    <span class="text-xs text-orange-600 font-medium">
                                        <i class="fas fa-exclamation-circle mr-1"></i>Últimas {{ $product->stock }} unidades
                                    </span>
                                @endif
                            </div>
                            
                            <h3 class="font-bold text-lg mb-3 line-clamp-2 min-h-[3.5rem]" style="font-family: 'Playfair Display', serif; color: var(--color-thamar-black); letter-spacing: -0.3px;">
                                {{ $product->nombre }}
                            </h3>
                            
                            @if($product->descripcion)
                                <p class="text-sm text-gray-500 mb-4 line-clamp-2 min-h-[2.5rem]">
                                    {{ Str::limit($product->descripcion, 80) }}
                                </p>
                            @else
                                <div class="mb-4 min-h-[2.5rem]"></div>
                            @endif

                            <div class="pt-4 border-t border-gray-100">
                                <div class="flex items-baseline gap-2">
                                    @if($product->en_oferta && $product->precio_oferta)
                                        <!-- Precio de oferta -->
                                        <p class="text-2xl font-bold" style="color: #58355E;">
                                            ₡{{ number_format($product->precio_oferta, 0) }}
                                        </p>
                                        <!-- Precio original tachado -->
                                        <p class="text-sm text-gray-400 line-through">
                                            ₡{{ number_format($product->precio_venta, 0) }}
                                        </p>
                                    @else
                                        <!-- Precio normal -->
                                        <p class="text-2xl font-bold" style="color: var(--color-thamar-black);">
                                            ₡{{ number_format($product->precio_venta, 0) }}
                                        </p>
                                    @endif
                                </div>
                                @if($product->stock <= 0 && $product->precio_encargo && $product->precio_encargo > 0)
                                    <p class="text-xs text-gray-600 mt-1">
                                        <i class="fas fa-hand-holding-usd mr-1"></i>
                                        Anticipo: ₡{{ number_format($product->precio_encargo, 0) }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </a>
                    
                    <div class="px-6 pb-6 bg-white rounded-b-2xl">
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            @if($product->stock > 0)
                                <button type="submit" class="btn-primary-floressen w-full text-sm py-3.5">
                                    <i class="fas fa-shopping-cart mr-2"></i>Agregar al Carrito
                                </button>
                            @else
                                <button type="submit" class="btn-encargar w-full text-sm py-3.5">
                                    <i class="fas fa-box mr-2"></i>
                                    Encargar
                                </button>
                            @endif
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Paginación -->
            <div class="mt-12">
                {{ $products->appends(request()->query())->links() }}
            </div>
            @else
            <div class="text-center py-20 bg-white rounded-2xl border border-gray-100">
                <div class="max-w-md mx-auto">
                    <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-gray-50 flex items-center justify-center">
                        <i class="fas fa-search text-4xl text-gray-300"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-3" style="font-family: 'Playfair Display', serif; color: var(--color-thamar-black);">
                        No se encontraron productos
                    </h3>
                    <p class="text-gray-500 mb-6">
                        Intenta ajustar tus filtros o busca con otros términos
                    </p>
                    <a href="{{ route('products.index') }}" class="btn-secondary-floressen inline-block">
                        <i class="fas fa-arrow-left mr-2"></i>Ver Todos los Productos
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>
@endsection
