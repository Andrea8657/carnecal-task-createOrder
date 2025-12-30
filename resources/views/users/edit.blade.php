@extends('layouts.dashboard')

@section('content')
<div class="max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold mb-6">✏️ Editar Empleado</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data"
          class="bg-white p-6 rounded shadow space-y-6">
        @csrf
        @method('PUT')

        <!-- Nombre -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre *</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500" required>
        </div>

        <!-- Documento y Teléfono -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Documento</label>
                <input type="text" name="documento" value="{{ old('documento', $user->documento) }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Teléfono</label>
                <input type="text" name="telefono" value="{{ old('telefono', $user->telefono) }}"
                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
            </div>
        </div>

        <!-- Cargo -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Cargo</label>
            <input type="text" name="cargo" value="{{ old('cargo', $user->cargo) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
        </div>

        <!-- Email -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Correo *</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500" required>
        </div>

        <!-- Contraseña (opcional al editar) -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña (dejar vacío si no desea cambiar)</label>
            <input type="password" name="password"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
        </div>

        <!-- Confirmar Contraseña -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Confirmar Contraseña</label>
            <input type="password" name="password_confirmation"
                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
        </div>

        <!-- Rol -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Rol *</label>
            <select name="rol_id" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500" required>
                <option value="">Seleccione un rol</option>
                @foreach($roles as $rol)
                    <option value="{{ $rol->id }}" @selected(old('rol_id', $user->rol_id) == $rol->id)>{{ $rol->nombre }}</option>
                @endforeach
            </select>
        </div>

        <!-- Avatar -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Avatar</label>
            <input type="file" name="avatar" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-red-500 focus:ring-red-500">
            
            @if($user->avatar)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar actual" class="h-16 w-16 rounded-full object-cover">
                </div>
            @endif
        </div>

        <!-- Botones -->
        <div class="flex flex-col sm:flex-row sm:justify-end sm:space-x-4 space-y-2 sm:space-y-0">
            <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 text-center">← Volver</a>
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Guardar cambios</button>
        </div>
    </form>
</div>
@endsection
