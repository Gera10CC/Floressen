@extends('layouts.frontend')

@section('title', 'Inicio - Floressen')

@section('content')
<style>
    /* Estilos minimalistas para Swiper */
    .miniSliderSwiper {
        width: 100%;
        padding: 0 20px;
    }
    
    @media (min-width: 768px) {
        .miniSliderSwiper {
            padding: 0 60px;
        }
    }
    
    .miniSliderSwiper .swiper-slide {
        height: auto;
    }
    
    .miniSliderSwiper .swiper-button-next,
    .miniSliderSwiper .swiper-button-prev {
        width: 40px !important;
        height: 40px !important;
        background: white !important;
        border: 1px solid #E5E5E5 !important;
        border-radius: 50% !important;
        color: #58355E !important;
        display: none;
    }
    
    @media (min-width: 768px) {
        .miniSliderSwiper .swiper-button-next,
        .miniSliderSwiper .swiper-button-prev {
            display: flex;
        }
    }
    
    .miniSliderSwiper .swiper-button-next:after,
    .miniSliderSwiper .swiper-button-prev:after {
        font-size: 16px !important;
        font-weight: 600 !important;
    }
    
    .miniSliderSwiper .swiper-button-next:hover,
    .miniSliderSwiper .swiper-button-prev:hover {
        background: #58355E !important;
        color: white !important;
    }
</style>

<!-- Hero Slider -->
@if($sliders->count() > 0)
<section class="mb-20">
    <div id="mainSlider" class="relative h-[70vh] overflow-hidden">
        @foreach($sliders as $index => $slider)
        <div class="slider-slide absolute inset-0 transition-opacity duration-1000 {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}">
            <img src="{{ $slider->cloudinary_url }}" alt="{{ $slider->titulo }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                <div class="text-center text-white px-6 max-w-3xl">
                    @if($slider->titulo)
                        <h1 class="text-floressen-title text-5xl md:text-7xl mb-6 font-light tracking-wide">{{ $slider->titulo }}</h1>
                    @endif
                    @if($slider->subtitulo)
                        <p class="text-base md:text-xl mb-8 font-light tracking-wide">{{ $slider->subtitulo }}</p>
                    @endif
                    @if($slider->enlace)
                        <a href="{{ $slider->enlace }}" class="btn-secondary-floressen inline-block bg-white !text-black hover:!bg-black hover:!text-white border-white">
                            Descubrir
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
        
        @if($sliders->count() > 1)
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex gap-2 z-10">
            @foreach($sliders as $index => $slider)
            <button class="slider-indicator w-2 h-2 rounded-full transition-all {{ $index === 0 ? 'bg-white w-6' : 'bg-white/50' }}" data-slide="{{ $index }}"></button>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endif

<!-- Categorías -->
<section class="container mx-auto px-6 mb-24">
    <div class="text-center mb-16">
        <h2 class="text-floressen-title text-4xl md:text-5xl mb-4 font-light tracking-wide">Nuestras Colecciones</h2>
        <div class="w-16 h-px bg-floressen-purple mx-auto"></div>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-8">
        @foreach($categories as $category)
        <a href="{{ route('products.index', ['categoria' => $category->id]) }}" 
           class="group text-center">
            @if($category->imagen_cloudinary_url)
                <div class="w-32 h-32 mx-auto mb-4 overflow-hidden rounded-sm">
                    <img src="{{ $category->imagen_cloudinary_url }}" 
                         alt="{{ $category->nombre }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </div>
            @else
                @php
                    $iconMap = [
                        'labios' => '💄',
                        'ojos' => '👁️',
                        'rostro' => '✨',
                        'floral' => '🌸',
                        'amaderado' => '🌳',
                        'cítrico' => '🍊',
                        'oriental' => '🌙',
                        'fresco' => '💧',
                    ];
                    
                    $categoryLower = strtolower($category->nombre);
                    $emoji = '🌺';
                    
                    foreach($iconMap as $key => $value) {
                        if (str_contains($categoryLower, $key)) {
                            $emoji = $value;
                            break;
                        }
                    }
                @endphp
                <div class="w-32 h-32 mx-auto mb-4 flex items-center justify-center bg-gray-50 rounded-sm text-5xl group-hover:bg-floressen-light transition-colors">
                    {{ $emoji }}
                </div>
            @endif
            <h3 class="text-xs uppercase tracking-widest font-medium text-black group-hover:text-floressen-purple transition-colors">
                {{ $category->nombre }}
            </h3>
        </a>
        @endforeach
    </div>
</section>

<!-- Productos Destacados -->
<section class="py-20 bg-gray-50">
    <div class="container mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-floressen-title text-4xl md:text-5xl mb-4 font-light tracking-wide">Fragancias Destacadas</h2>
            <div class="w-16 h-px bg-floressen-purple mx-auto mb-3"></div>
            <p class="text-sm text-gray-500 tracking-wide">Nuestras esencias más exclusivas</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($productosDestacados as $product)
            <div class="product-card group">
                <a href="{{ route('products.show', $product->slug) }}" class="block">
                    <div class="relative overflow-hidden">
                        @if($product->imagen_principal_cloudinary_url)
                            <img src="{{ $product->imagen_principal_cloudinary_url }}" 
                                 alt="{{ $product->nombre }}" 
                                 class="w-full h-80 object-cover">
                        @else
                            <div class="w-full h-80 flex items-center justify-center bg-gray-100">
                                <i class="fas fa-image text-5xl text-gray-300"></i>
                            </div>
                        @endif
                        
                        <div class="absolute top-4 right-4 flex flex-col gap-2 items-end">
                            @if($product->en_oferta)
                                <span class="badge-oferta">OFERTA</span>
                            @endif
                            @if($product->stock <= 0)
                                <span class="badge-agotado">AGOTADO</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="p-6 bg-white">
                        <p class="text-xs uppercase tracking-widest mb-2 text-floressen-purple font-medium">
                            {{ $product->category->nombre }}
                        </p>
                        <h3 class="text-floressen-title text-lg mb-3 line-clamp-2 min-h-[3.5rem]">
                            {{ $product->nombre }}
                        </h3>
                        
                        <div class="pt-4 border-t border-gray-100">
                            <div class="flex items-baseline gap-2">
                                @if($product->en_oferta && $product->precio_oferta)
                                    <p class="text-xl font-medium text-floressen-purple">
                                        ₡{{ number_format($product->precio_oferta, 0) }}
                                    </p>
                                    <p class="text-sm text-gray-400 line-through">
                                        ₡{{ number_format($product->precio_venta, 0) }}
                                    </p>
                                @else
                                    <p class="text-xl font-medium text-black">
                                        ₡{{ number_format($product->precio_venta, 0) }}
                                    </p>
                                @endif
                            </div>
                            @if($product->stock <= 0 && $product->precio_encargo && $product->precio_encargo > 0)
                                <p class="text-xs text-gray-500 mt-2">
                                    Anticipo: ₡{{ number_format($product->precio_encargo, 0) }}
                                </p>
                            @endif
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('products.index') }}" class="btn-primary-floressen inline-block">
                Ver Todas las Fragancias
            </a>
        </div>
    </div>
</section>

<!-- Carrusel de Mini Sliders -->
@if(isset($miniSliders) && $miniSliders->count() > 0)
<section class="mb-24 py-12">
    <div class="container mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-floressen-title text-3xl md:text-4xl mb-4 font-light tracking-wide">Inspiración</h2>
            <div class="w-12 h-px bg-floressen-purple mx-auto"></div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6">
        <div class="swiper miniSliderSwiper">
            <div class="swiper-wrapper">
                @foreach($miniSliders as $index => $slide)
                <div class="swiper-slide">
                    <div class="relative h-[300px] overflow-hidden bg-gray-100">
                        <img src="{{ $slide->cloudinary_url }}" 
                             alt="{{ $slide->titulo ?? 'Slide ' . ($index + 1) }}" 
                             class="w-full h-full object-cover">
                        
                        @if($slide->titulo || $slide->subtitulo || $slide->enlace)
                        <div class="absolute inset-0 p-6 flex flex-col justify-between bg-gradient-to-t from-black/60 to-transparent">
                            <div>
                                @if($slide->titulo)
                                    <h3 class="text-2xl font-light mb-2 text-white tracking-wide" style="font-family: 'Playfair Display', serif;">
                                        {{ $slide->titulo }}
                                    </h3>
                                @endif
                                @if($slide->subtitulo)
                                    <p class="text-sm text-white/90 font-light">
                                        {{ $slide->subtitulo }}
                                    </p>
                                @endif
                            </div>
                            @if($slide->enlace)
                                <div>
                                    <a href="{{ $slide->enlace }}" 
                                       class="inline-block px-4 py-2 bg-white text-black text-xs font-medium uppercase tracking-widest hover:bg-floressen-purple hover:text-white transition-all duration-300">
                                        Ver más
                                    </a>
                                </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>
</section>
@endif

<!-- Características -->
<section class="container mx-auto px-6 py-20 mb-16">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
        <div class="text-center">
            <div class="w-14 h-14 mx-auto mb-6 flex items-center justify-center border border-floressen-purple">
                <i class="fas fa-shipping-fast text-xl text-floressen-purple"></i>
            </div>
            <h3 class="text-sm uppercase tracking-widest mb-3 font-medium">Envío Rápido</h3>
            <p class="text-gray-500 text-sm">Uber Flash (GAM) y Correos</p>
        </div>
        
        <div class="text-center">
            <div class="w-14 h-14 mx-auto mb-6 flex items-center justify-center border border-floressen-purple">
                <i class="fas fa-credit-card text-xl text-floressen-purple"></i>
            </div>
            <h3 class="text-sm uppercase tracking-widest mb-3 font-medium">Pago Seguro</h3>
            <p class="text-gray-500 text-sm">SINPE Móvil o Efectivo</p>
        </div>
        
        <div class="text-center">
            <div class="w-14 h-14 mx-auto mb-6 flex items-center justify-center border border-floressen-purple">
                <i class="fas fa-box text-xl text-floressen-purple"></i>
            </div>
            <h3 class="text-sm uppercase tracking-widest mb-3 font-medium">Pedidos Especiales</h3>
            <p class="text-gray-500 text-sm">Encargos disponibles</p>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Main Slider
    const slides = document.querySelectorAll('.slider-slide');
    const indicators = document.querySelectorAll('.slider-indicator');
    let currentSlide = 0;
    let autoplayInterval;

    if (slides.length > 1) {
        function showSlide(index) {
            slides.forEach(slide => {
                slide.classList.remove('opacity-100');
                slide.classList.add('opacity-0');
            });
            indicators.forEach(indicator => {
                indicator.classList.remove('bg-white', 'w-6');
                indicator.classList.add('bg-white/50');
            });

            slides[index].classList.remove('opacity-0');
            slides[index].classList.add('opacity-100');
            indicators[index].classList.remove('bg-white/50');
            indicators[index].classList.add('bg-white', 'w-6');
            
            currentSlide = index;
        }

        function nextSlide() {
            let next = (currentSlide + 1) % slides.length;
            showSlide(next);
        }

        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => showSlide(index));
        });

        function startAutoplay() {
            autoplayInterval = setInterval(nextSlide, 5000);
        }

        function stopAutoplay() {
            clearInterval(autoplayInterval);
        }

        startAutoplay();

        const sliderContainer = document.getElementById('mainSlider');
        if (sliderContainer) {
            sliderContainer.addEventListener('mouseenter', stopAutoplay);
            sliderContainer.addEventListener('mouseleave', startAutoplay);
        }
    }

    // Mini Slider con Swiper
    if (document.querySelector('.miniSliderSwiper')) {
        const miniSwiper = new Swiper('.miniSliderSwiper', {
            slidesPerView: 1,
            spaceBetween: 16,
            loop: false,
            
            navigation: {
                nextEl: '.miniSliderSwiper .swiper-button-next',
                prevEl: '.miniSliderSwiper .swiper-button-prev',
            },
            
            breakpoints: {
                640: {
                    slidesPerView: 1,
                    spaceBetween: 16,
                },
                768: {
                    slidesPerView: 2,
                    spaceBetween: 20,
                },
                1024: {
                    slidesPerView: 3,
                    spaceBetween: 24,
                },
            },
        });
    }
});
</script>
@endpush
