@extends('layouts.admin')

@section('title', 'Gestión de Usuarios')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Usuarios del Sistema</h1>
            <p class="text-sm md:text-base text-gray-600 mt-1">Gestiona los usuarios con acceso al panel de administración</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn-primary-floressen inline-flex items-center text-sm md:text-base w-full md:w-auto justify-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Nuevo Usuario
        </a>
    </div>

    <!-- Mensajes de éxito/error -->
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    <!-- Tabla de usuarios -->
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table-floressen min-w-full">
                <thead>
                    <tr>
                        <th class="text-xs md:text-sm">ID</th>
                        <th class="text-xs md:text-sm">Nombre</th>
                        <th class="text-xs md:text-sm hidden md:table-cell">Email</th>
                        <th class="text-xs md:text-sm hidden lg:table-cell">Fecha de Registro</th>
                        <th class="text-center text-xs md:text-sm">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="font-semibold text-xs md:text-sm">#{{ $user->id }}</td>
                            <td>
                                <div class="flex items-center">
                                    <div class="w-8 h-8 md:w-10 md:h-10 rounded-full bg-gradient-to-br from-red-sparrows to-first-date flex items-center justify-center text-white font-semibold mr-2 md:mr-3 text-xs md:text-base">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="font-medium text-xs md:text-sm">{{ Str::limit($user->name, 20) }}</span>
                                        @if($user->id === auth()->id())
                                            <span class="ml-1 md:ml-2 px-1 md:px-2 py-0.5 md:py-1 bg-blue-100 text-blue-700 text-xs rounded-full">Tú</span>
                                        @endif
                                        <p class="text-xs text-gray-600 md:hidden">{{ Str::limit($user->email, 25) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-gray-600 text-xs md:text-sm hidden md:table-cell">{{ $user->email }}</td>
                            <td class="text-gray-600 text-xs md:text-sm hidden lg:table-cell">{{ $user->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="flex justify-center gap-1 md:gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}" 
                                       class="inline-flex items-center px-2 md:px-3 py-1 md:py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs md:text-sm font-medium rounded-lg transition">
                                        <svg class="w-3 h-3 md:w-4 md:h-4 md:mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color: white">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                        <span class="hidden md:inline" style="color: white;">Editar</span>
                                    </a>
                                    
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" 
                                              id="delete-user-form-{{ $user->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" onclick="confirmDeleteUser({{ $user->id }}, '{{ $user->name }}')"
                                                    class="inline-flex items-center px-2 md:px-3 py-1 md:py-2 bg-red-600 hover:bg-red-700 text-white text-xs md:text-sm font-medium rounded-lg transition">
                                                <svg class="w-3 h-3 md:w-4 md:h-4 md:mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                <span class="hidden md:inline">Eliminar</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-12 text-gray-500 text-xs md:text-base">
                                No hay usuarios registrados
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Paginación -->
    @if($users->hasPages())
        <div class="mt-6">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function confirmDeleteUser(userId, userName) {
    confirmDelete(
        '¿Eliminar usuario?',
        `¿Estás seguro de eliminar a "${userName}"?`
    ).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-user-form-' + userId).submit();
        }
    });
}
</script>
@endpush
