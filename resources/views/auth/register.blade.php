<x-guest-layout>
    <!-- Header -->
    <div class="auth-header">
        <div class="auth-logo"><span>Glam</span> Aura</div>
        <div class="auth-subtitle">Crear Cuenta</div>
    </div>

    <!-- Body -->
    <div class="auth-body">
        <form method="POST" action="{{ route('register') }}">
            @csrf

            <!-- Name -->
            <div class="form-group">
                <label for="name" class="form-label">Nombre Completo</label>
                <div class="input-icon">
                    <i class="fas fa-user"></i>
                    <input 
                        id="name" 
                        class="form-input" 
                        type="text" 
                        name="name" 
                        value="{{ old('name') }}" 
                        required 
                        autofocus 
                        autocomplete="name"
                        placeholder="Juan Pérez"
                    />
                </div>
                @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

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
                        autocomplete="username"
                        placeholder="correo@ejemplo.com"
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
                        autocomplete="new-password"
                        placeholder="••••••••"
                    />
                </div>
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="form-group">
                <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
                <div class="input-icon">
                    <i class="fas fa-lock"></i>
                    <input 
                        id="password_confirmation" 
                        class="form-input" 
                        type="password" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password"
                        placeholder="••••••••"
                    />
                </div>
                @error('password_confirmation')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn-login">
                <i class="fas fa-user-plus mr-2"></i>Crear Cuenta
            </button>
        </form>
    </div>

    <!-- Footer -->
    <div class="auth-footer">
        <p style="font-size: 13px; color: #999; margin-bottom: 8px;">¿Ya tienes cuenta?</p>
        <a href="{{ route('login') }}" style="font-size: 14px;">
            <i class="fas fa-sign-in-alt mr-1"></i>Iniciar Sesión
        </a>
    </div>
</x-guest-layout>
