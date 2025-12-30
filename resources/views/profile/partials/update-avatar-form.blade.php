<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Foto de Perfil') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            Sube una imagen para personalizar tu cuenta.
        </p>
    </header>

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('PATCH')

        <div>
            <label class="block text-sm font-medium text-gray-700">Seleccionar imagen</label>
            <input type="file" name="avatar" class="mt-1 block w-full text-sm text-gray-500 border rounded" accept="image/*">
        </div>

        @if(Auth::user()->avatar)
            <div class="mt-3">
                <img src="{{ asset('storage/' . Auth::user()->avatar) }}" 
                     alt="Avatar"
                     class="h-20 w-20 rounded-full object-cover border">
            </div>
        @endif

        <div class="flex items-center gap-4">
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                Guardar
            </button>

            @if (session('status') === 'profile-updated')
                <p class="text-sm text-gray-600">✅ Foto actualizada.</p>
            @endif
        </div>
    </form>
</section>
