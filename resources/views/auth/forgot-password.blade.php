<x-guest-layout>
    <!-- Header -->
    <div class="auth-header">
        <div class="auth-logo"><span>Glam</span> Aura</div>
        <div class="auth-subtitle">Recuperar Contraseña</div>
    </div>

    <!-- Body -->
    <div class="auth-body">
        <p style="font-size: 14px; color: #666; margin-bottom: 24px; line-height: 1.6;">
            ¿Olvidó su contraseña? No hay problema. Ingrese su correo electrónico y le enviaremos un enlace para restablecer su contraseña.
        </p>

        <!-- Session Status -->
        @if (session('status'))
            <div class="success-message">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <!-- Email Address -->
            <div class="form-group">
                <label for="email" class="form-label">Correo Electrónico</label>
                <div class="input-icon">
                    <i class="fas fa-envelope"></i>
                    <input 
                        id="email" 
                        class="form-input" 
                        type="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus
                        placeholder="admin@floressen.com"
                    />
                </div>
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-login">
                <i class="fas fa-paper-plane mr-2"></i>Enviar Enlace
            </button>
        </form>
    </div>

    <!-- Footer -->
    <div class="auth-footer">
        <p style="font-size: 13px; color: #999; margin-bottom: 8px;">¿Recordó su contraseña?</p>
        <a href="{{ route('login') }}" style="font-size: 14px;">
            <i class="fas fa-arrow-left mr-1"></i>Volver al inicio de sesión
        </a>
    </div>
</x-guest-layout>
