@extends('layouts.frontend')

@section('title', 'Checkout - Floressen')

@section('content')
<section class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-bold mb-8" style="font-family: 'Playfair Display', serif; color: var(--color-thamar-black);">
        Finalizar Compra
    </h1>

    <form action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Formulario -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Datos del Cliente -->
                <div class="product-card p-6">
                    <h2 class="text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Información de Contacto</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold mb-2">Nombre Completo *</label>
                            <input type="text" name="nombre" value="{{ old('nombre') }}" required
                                   class="form-input-floressen w-full">
                            @error('nombre')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Email *</label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   class="form-input-floressen w-full">
                            @error('email')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold mb-2">Teléfono / WhatsApp *</label>
                            <input type="tel" name="telefono" value="{{ old('telefono') }}" required
                                   class="form-input-floressen w-full" placeholder="8888-8888">
                            <p class="text-xs text-gray-600 mt-1">
                                <i class="fab fa-whatsapp text-green-600"></i> Te contactaremos por WhatsApp para coordinar la entrega
                            </p>
                            @error('telefono')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Método de Envío -->
                <div class="product-card p-6">
                    <h2 class="text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Método de Envío</h2>
                    
                    <div class="space-y-3">
                        <label class="flex items-start p-4 rounded-lg border cursor-pointer hover:border-gray-300 transition bg-white">
                            <input type="radio" name="metodo_envio" value="uber_flash" required class="mt-1 mr-3 accent-floressen-purple"
                                   onchange="toggleShippingFields('uber_flash')">
                            <div>
                                <p class="font-semibold">Uber Flash <span class="text-xs font-normal text-gray-500">(Solo GAM)</span></p>
                                <p class="text-sm text-gray-600">Entrega rápida el mismo día (pagado por el cliente)</p>
                                <p class="text-xs text-gray-500 mt-1">📍 Después de confirmar tu pedido te daremos la dirección para enviar el Uber Flash</p>
                                @php
                                    $hayEncargos = false;
                                    foreach($cart as $item) {
                                        if (isset($item['es_encargo']) && $item['es_encargo']) {
                                            $hayEncargos = true;
                                            break;
                                        }
                                    }
                                @endphp
                                @if($hayEncargos)
                                    <p class="text-xs text-orange-600 mt-2 font-semibold">
                                        <i class="fas fa-clock mr-1"></i>
                                        Tu pedido incluye encargos. Tiempo estimado: 15 días. Te notificaremos cuando esté listo para coordinar el envío.
                                    </p>
                                @endif
                            </div>
                        </label>

                        <label class="flex items-start p-4 rounded-lg border cursor-pointer hover:border-gray-300 transition bg-white">
                            <input type="radio" name="metodo_envio" value="correos" required class="mt-1 mr-3 accent-floressen-purple"
                                   onchange="toggleShippingFields('correos')">
                            <div>
                                <p class="font-semibold">Correos de Costa Rica <span class="text-xs font-normal text-gray-500">(+ ₡3,500)</span></p>
                                <p class="text-sm text-gray-600">Entrega en 2-5 días hábiles (solo Costa Rica)</p>
                                @if($hayEncargos)
                                    <p class="text-xs text-orange-600 mt-2 font-semibold">
                                        <i class="fas fa-clock mr-1"></i>
                                        Tu pedido incluye encargos. Tiempo estimado: 15 días. Te notificaremos cuando esté listo para proceder con el envío.
                                    </p>
                                @endif
                            </div>
                        </label>

                        <label class="flex items-start p-4 rounded-lg border cursor-pointer hover:border-gray-300 transition bg-white">
                            <input type="radio" name="metodo_envio" value="retiro_tienda" required class="mt-1 mr-3 accent-floressen-purple"
                                   onchange="toggleShippingFields('retiro_tienda')">
                            <div>
                                <p class="font-semibold">Retiro Directo</p>
                                <p class="text-sm text-gray-600">Coordinaremos contigo para que recojas tu pedido</p>
                                @if($hayEncargos)
                                    <p class="text-xs text-orange-600 mt-2 font-semibold">
                                        <i class="fas fa-clock mr-1"></i>
                                        Tu pedido incluye encargos. Tiempo estimado: 15 días. Te notificaremos cuando esté listo para coordinar el retiro.
                                    </p>
                                @endif
                            </div>
                        </label>
                    </div>
                    @error('metodo_envio')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror

                    <!-- Campos dinámicos según método de envío -->
                    <div id="shipping-fields" class="mt-6 space-y-4">
                        <!-- Uber Flash Fields -->
                        <div id="uber-fields" class="hidden">
                            <div class="p-4 rounded-lg" style="background-color: #FFF5F7;">
                                <p class="text-sm mb-3">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Para coordinar la entrega, te contactaremos por WhatsApp después de confirmar tu pedido.
                                </p>
                                <div>
                                    <label class="block text-sm font-semibold mb-2">Dirección de Entrega *</label>
                                    <textarea name="direccion_uber" rows="3"
                                              class="form-input-floressen w-full"
                                              placeholder="Dirección completa donde recibirás el Uber Flash">{{ old('direccion_uber') }}</textarea>
                                    @error('direccion_uber')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Correos Fields -->
                        <div id="correos-fields" class="hidden">
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold mb-2">Provincia *</label>
                                        <select name="provincia" class="form-input-floressen w-full">
                                            <option value="">Seleccione...</option>
                                            <option value="San José">San José</option>
                                            <option value="Alajuela">Alajuela</option>
                                            <option value="Cartago">Cartago</option>
                                            <option value="Heredia">Heredia</option>
                                            <option value="Guanacaste">Guanacaste</option>
                                            <option value="Puntarenas">Puntarenas</option>
                                            <option value="Limón">Limón</option>
                                        </select>
                                        @error('provincia')
                                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold mb-2">Cantón *</label>
                                        <input type="text" name="canton"
                                               class="form-input-floressen w-full"
                                               value="{{ old('canton') }}">
                                        @error('canton')
                                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold mb-2">Distrito *</label>
                                        <input type="text" name="distrito"
                                               class="form-input-floressen w-full"
                                               value="{{ old('distrito') }}">
                                        @error('distrito')
                                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-2">Dirección Completa *</label>
                                    <textarea name="direccion_correos" rows="3"
                                              class="form-input-floressen w-full"
                                              placeholder="Señas exactas de la dirección">{{ old('direccion_correos') }}</textarea>
                                    @error('direccion_correos')
                                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold mb-2">Referencia (Opcional)</label>
                                    <textarea name="referencia" rows="2"
                                              class="form-input-floressen w-full"
                                              placeholder="Puntos de referencia adicionales">{{ old('referencia') }}</textarea>
                                </div>

                                <div class="p-4 rounded-lg" style="background-color: #FFF5F7;">
                                    <label class="flex items-center mb-3">
                                        <input type="checkbox" id="retiro_sucursal" name="retiro_sucursal"
                                               class="mr-3"
                                               onchange="toggleSucursal()">
                                        <span class="font-semibold">Prefiero retirar en sucursal de Correos</span>
                                    </label>
                                    
                                    <div id="sucursal-field" class="hidden">
                                        <label class="block text-sm font-semibold mb-2">Número de Sucursal</label>
                                        <input type="text" name="numero_sucursal"
                                               class="form-input-floressen w-full"
                                               placeholder="Ej: 1234"
                                               value="{{ old('numero_sucursal') }}">
                                        <p class="text-xs text-gray-600 mt-1">Indica el número de la sucursal donde deseas retirar</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Retiro Directo Info -->
                        <div id="retiro-fields" class="hidden">
                            <div class="p-4 rounded-lg" style="background-color: #FFF5F7;">
                                <h3 class="font-bold mb-2">
                                    <i class="fas fa-handshake mr-2"></i>Retiro Directo
                                </h3>
                                <p class="text-sm mb-2">
                                    <i class="fab fa-whatsapp text-green-600 mr-1"></i>
                                    Te contactaremos por WhatsApp para coordinar el lugar y horario de entrega
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Método de Pago -->
                <div class="product-card p-6">
                    <h2 class="text-2xl font-bold mb-4" style="font-family: 'Playfair Display', serif;">Método de Pago</h2>
                    
                    <div class="space-y-3">
                        <label class="flex items-start p-4 rounded-lg border cursor-pointer hover:border-gray-300 transition bg-white">
                            <input type="radio" name="metodo_pago" value="simpe_movil" required class="mt-1 mr-3 accent-floressen-purple"
                                   onclick="document.getElementById('simpeInfo').classList.remove('hidden')">
                            <div>
                                <p class="font-semibold">SINPE Móvil / Transferencia</p>
                                <p class="text-sm text-gray-600">Realiza una transferencia y sube el comprobante</p>
                            </div>
                        </label>

                        <label id="efectivo-option" class="flex items-start p-4 rounded-lg border cursor-pointer hover:border-gray-300 transition hidden bg-white">
                            <input type="radio" name="metodo_pago" value="efectivo_contra_entrega" class="mt-1 mr-3 accent-floressen-purple"
                                   onclick="document.getElementById('simpeInfo').classList.add('hidden')">
                            <div>
                                <p class="font-semibold">Efectivo al Recoger</p>
                                <p class="text-sm text-gray-600">Paga en efectivo al momento de recoger tu pedido</p>
                            </div>
                        </label>
                    </div>

                    <!-- Información de SIMPE -->
                    <div id="simpeInfo" class="hidden mt-4 p-4 rounded-lg" style="background-color: #FFF5F7;">
                        <h3 class="font-bold mb-3">Datos para Transferencia</h3>
                        <div class="space-y-2 text-sm">
                            <p class="text-base"><strong>SINPE Móvil:</strong> <span class="text-lg font-bold" style="color: var(--color-thamar-black);">7174-5919</span></p>
                            <div class="border-t pt-2 mt-2">
                                <p class="text-xs text-gray-600 mb-2">O transferencia bancaria tradicional:</p>
                                <p><strong>Número de Cuenta:</strong> 958154189</p>
                                <p><strong>Banco:</strong> Banco de América Central Credomatic (BAC)</p>
                                <p><strong>Titular:</strong> Wendy Mariel Matarrita Moraga</p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-semibold mb-2">Comprobante de Pago</label>
                            
                            <div class="file-upload-wrapper">
                                <input type="file" 
                                       id="comprobante_pago_input" 
                                       name="comprobante_pago" 
                                       accept="image/*"
                                       class="file-upload-input"
                                       onchange="handleComprobanteSelect(event, 'comprobante-preview')">
                                <label for="comprobante_pago_input" class="file-upload-label">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" class="w-12 h-12 mb-2">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                    </svg>
                                    <span class="font-semibold">Haz clic o arrastra tu comprobante aquí</span>
                                    <span class="text-xs text-gray-500 mt-1">PNG, JPG hasta 10MB</span>
                                </label>
                            </div>
                            
                            <div id="comprobante-preview" class="image-preview-container mt-3"></div>
                            
                            <p class="text-xs text-gray-600 mt-2">Sube una foto del comprobante de pago (opcional)</p>
                        </div>
                    </div>

                    @error('metodo_pago')
                        <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Resumen del Pedido -->
            <div class="lg:col-span-1">
                <div class="p-6 rounded-lg shadow-lg sticky top-20" style="background-color: #FFF5F7;">
                    <h2 class="text-2xl font-bold mb-6" style="font-family: 'Playfair Display', serif;">Resumen</h2>
                    
                    <!-- Productos -->
                    <div class="space-y-3 mb-6 max-h-64 overflow-y-auto">
                        @foreach($cart as $item)
                        <div class="flex gap-3 pb-3 border-b">
                            <div class="w-16 h-16 flex-shrink-0">
                                @if($item['imagen'])
                                    <img src="{{ $item['imagen'] }}" alt="{{ $item['nombre'] }}" 
                                         class="w-full h-full object-cover rounded">
                                @endif
                            </div>
                            <div class="flex-grow">
                                <p class="font-semibold text-sm">{{ $item['nombre'] }}</p>
                                <p class="text-xs text-gray-600">Cantidad: {{ $item['cantidad'] }}</p>
                                <p class="text-sm font-bold">₡{{ number_format($item['precio'] * $item['cantidad'], 0) }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Total -->
                    <div class="border-t pt-4 mb-6">
                        <div class="flex justify-between mb-2">
                            <span class="text-sm">Subtotal</span>
                            <span class="text-sm font-semibold">₡{{ number_format($total, 0) }}</span>
                        </div>
                        <div id="shipping-cost-row" class="flex justify-between mb-2 hidden">
                            <span class="text-sm">Envío (Correos)</span>
                            <span class="text-sm font-semibold">₡3,500</span>
                        </div>
                        <div class="border-t pt-2 mt-2">
                            <div class="flex justify-between text-2xl font-bold">
                                <span>Total</span>
                                <span id="total-amount" style="color: var(--color-thamar-black);">₡{{ number_format($total, 0) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Botón de Pago -->
                    <button type="submit" class="btn-primary-floressen w-full py-3 text-lg">
                        <i class="fas fa-check-circle mr-2"></i>Confirmar Pedido
                    </button>

                    <p class="text-xs text-gray-600 text-center mt-4">
                        Al confirmar, aceptas nuestros términos y condiciones
                    </p>
                </div>
            </div>
        </div>
    </form>
</section>

@push('scripts')
<script>
const baseTotal = {{ $total }};
const shippingCost = 3500;

// Control de campos dinámicos según método de envío
function toggleShippingFields(method) {
    // Ocultar todos los campos
    document.getElementById('uber-fields').classList.add('hidden');
    document.getElementById('correos-fields').classList.add('hidden');
    document.getElementById('retiro-fields').classList.add('hidden');
    
    // Control del costo de envío
    const shippingCostRow = document.getElementById('shipping-cost-row');
    const totalAmountElement = document.getElementById('total-amount');
    
    // Control del método de pago en efectivo
    const efectivoOption = document.getElementById('efectivo-option');
    const efectivoRadio = document.querySelector('[name="metodo_pago"][value="efectivo_contra_entrega"]');
    const sinpeRadio = document.querySelector('[name="metodo_pago"][value="simpe_movil"]');
    
    // Mostrar el campo correspondiente
    if (method === 'uber_flash') {
        document.getElementById('uber-fields').classList.remove('hidden');
        // Hacer requerido el campo de dirección uber
        document.querySelector('[name="direccion_uber"]').required = true;
        // Quitar required de correos
        document.querySelector('[name="provincia"]').required = false;
        document.querySelector('[name="canton"]').required = false;
        document.querySelector('[name="distrito"]').required = false;
        document.querySelector('[name="direccion_correos"]').required = false;
        
        // Ocultar costo de envío
        shippingCostRow.classList.add('hidden');
        totalAmountElement.textContent = '₡' + baseTotal.toLocaleString('es-CR');
        
        // Ocultar opción de efectivo y auto-seleccionar SINPE
        efectivoOption.classList.add('hidden');
        efectivoRadio.required = false;
        if (efectivoRadio.checked) {
            sinpeRadio.checked = true;
            document.getElementById('simpeInfo').classList.remove('hidden');
        }
    } else if (method === 'correos') {
        document.getElementById('correos-fields').classList.remove('hidden');
        // Hacer requeridos los campos de correos
        document.querySelector('[name="provincia"]').required = true;
        document.querySelector('[name="canton"]').required = true;
        document.querySelector('[name="distrito"]').required = true;
        document.querySelector('[name="direccion_correos"]').required = true;
        // Quitar required de uber
        document.querySelector('[name="direccion_uber"]').required = false;
        
        // Mostrar costo de envío y actualizar total
        shippingCostRow.classList.remove('hidden');
        const newTotal = baseTotal + shippingCost;
        totalAmountElement.textContent = '₡' + newTotal.toLocaleString('es-CR');
        
        // Ocultar opción de efectivo y auto-seleccionar SINPE
        efectivoOption.classList.add('hidden');
        efectivoRadio.required = false;
        if (efectivoRadio.checked) {
            sinpeRadio.checked = true;
            document.getElementById('simpeInfo').classList.remove('hidden');
        }
    } else if (method === 'retiro_tienda') {
        document.getElementById('retiro-fields').classList.remove('hidden');
        // Quitar todos los required
        document.querySelector('[name="direccion_uber"]').required = false;
        document.querySelector('[name="provincia"]').required = false;
        document.querySelector('[name="canton"]').required = false;
        document.querySelector('[name="distrito"]').required = false;
        document.querySelector('[name="direccion_correos"]').required = false;
        
        // Ocultar costo de envío
        shippingCostRow.classList.add('hidden');
        totalAmountElement.textContent = '₡' + baseTotal.toLocaleString('es-CR');
        
        // Mostrar opción de efectivo para retiro directo
        efectivoOption.classList.remove('hidden');
    }
}

// Control del checkbox de retiro en sucursal
function toggleSucursal() {
    const checkbox = document.getElementById('retiro_sucursal');
    const sucursalField = document.getElementById('sucursal-field');
    
    if (checkbox.checked) {
        sucursalField.classList.remove('hidden');
        document.querySelector('[name="numero_sucursal"]').required = true;
    } else {
        sucursalField.classList.add('hidden');
        document.querySelector('[name="numero_sucursal"]').required = false;
        document.querySelector('[name="numero_sucursal"]').value = '';
    }
}

// Función para manejar la selección del comprobante de pago
function handleComprobanteSelect(event, containerId) {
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
            
            overlay.appendChild(fileName);
            previewItem.appendChild(img);
            previewItem.appendChild(overlay);
            container.appendChild(previewItem);
        }
        reader.readAsDataURL(file);
    }
}

// Drag & Drop para el comprobante
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('comprobante_pago_input');
    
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
</script>
@endpush

@endsection
