@extends('layouts.admin')

@section('title', 'Editar Usuario')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('admin.users.index') }}" class="text-gray-600 hover:text-gray-900 inline-flex items-center mb-4">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Volver a Usuarios
        </a>
        <h1 class="text-3xl font-bold text-gray-900">Editar Usuario</h1>
        <p class="text-gray-600 mt-1">Modifica la información del usuario</p>
    </div>

    <!-- Formulario -->
    <div class="bg-white rounded-2xl shadow-sm p-8">
        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Nombre -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    Nombre Completo <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name', $user->name) }}"
                       class="form-input-floressen w-full @error('name') border-red-500 @enderror"
                       required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-6">
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                    Correo Electrónico <span class="text-red-500">*</span>
                </label>
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email', $user->email) }}"
                       class="form-input-floressen w-full @error('email') border-red-500 @enderror"
                       required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Separador -->
            <div class="border-t border-gray-200 my-8"></div>
            
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                <p class="text-sm text-yellow-800">
                    <strong>Nota:</strong> Deja los campos de contraseña vacíos si no deseas cambiarla.
                </p>
            </div>

            <!-- Nueva Contraseña -->
            <div class="mb-6">
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                    Nueva Contraseña
                </label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       class="form-input-floressen w-full @error('password') border-red-500 @enderror">
                <p class="text-gray-500 text-sm mt-1">Mínimo 8 caracteres (opcional)</p>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Confirmar Nueva Contraseña -->
            <div class="mb-8">
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2">
                    Confirmar Nueva Contraseña
                </label>
                <input type="password" 
                       id="password_confirmation" 
                       name="password_confirmation" 
                       class="form-input-floressen w-full">
            </div>

            <!-- Botones -->
            <div class="flex gap-4">
                <button type="submit" class="btn-primary-floressen flex-1">
                    Actualizar Usuario
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn-secondary-floressen flex-1 text-center">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

    <!-- Información adicional -->
    @if($user->id === auth()->id())
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
            <p class="text-sm text-blue-800">
                <strong>Información:</strong> Estás editando tu propia cuenta. Los cambios se aplicarán inmediatamente.
            </p>
        </div>
    @endif
</div>
@endsection
