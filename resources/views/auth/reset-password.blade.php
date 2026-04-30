<x-guest-layout>
    <!-- Header -->
    <div class="auth-header">
        <div class="auth-logo"><span>Glam</span> Aura</div>
        <div class="auth-subtitle">Nueva Contraseña</div>
    </div>

    <!-- Body -->
    <div class="auth-body">
        <p style="font-size: 14px; color: #666; margin-bottom: 24px; line-height: 1.6;">
            Ingrese su nueva contraseña. Asegúrese de que sea segura y fácil de recordar.
        </p>

        <form method="POST" action="{{ route('password.store') }}">
            @csrf

            <!-- Password Reset Token -->
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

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
                        value="{{ old('email', $request->email) }}" 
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
                <label for="password" class="form-label">Nueva Contraseña</label>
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
                <i class="fas fa-key mr-2"></i>Restablecer Contraseña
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
