<x-guest-layout>
    <!-- Header -->
    <div class="auth-header">
        <div class="auth-logo"><span>Glam</span> Aura</div>
        <div class="auth-subtitle">Acceso Administrativo</div>
    </div>

    <!-- Body -->
    <div class="auth-body">
        <!-- Session Status -->
        @if (session('status'))
            <div class="success-message">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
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
                        autocomplete="username"
                        placeholder="admin@floressen.com"
                    />
                </div>
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Password -->
            <div class="form-group">
                <label for="password" class="form-label">Contraseña</label>
                <div class="input-icon">
                    <i class="fas fa-lock"></i>
                    <input 
                        id="password" 
                        class="form-input" 
                        type="password" 
                        name="password" 
                        required 
                        autocomplete="current-password"
                        placeholder="••••••••"
                    />
                </div>
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="form-group" style="display: flex; justify-content: space-between; align-items: center;">
                <div class="checkbox-container">
                    <input id="remember_me" type="checkbox" class="checkbox-custom" name="remember">
                    <label for="remember_me" class="checkbox-label">Recordarme</label>
                </div>
                
                @if (Route::has('password.request'))
                    <a class="forgot-password" href="{{ route('password.request') }}">
                        ¿Olvidó su contraseña?
                    </a>
                @endif
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt mr-2"></i>Iniciar Sesión
            </button>
        </form>
    </div>

    <!-- Footer -->
    <div class="auth-footer">
        <a href="{{ route('home') }}" style="font-size: 14px;">
            <i class="fas fa-home mr-1"></i>Volver a la tienda
        </a>
    </div>
</x-guest-layout>
