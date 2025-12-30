<nav x-data="{ open: false, adminOpen: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <a href="{{ url('/') }}" class="flex items-center space-x-2">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="h-16 w-16">
                    <span class="text-xl font-bold text-red-600">Carnecal</span>
                </a>
            </div>

            <!-- Links desktop -->
            <div class="hidden sm:flex space-x-8">
                <x-nav-link :href="url('/')" :active="request()->is('/')">🏠 Inicio</x-nav-link>
                <x-nav-link :href="route('orders.create')" :active="request()->routeIs('orders.create')">📝 Crear Pedido</x-nav-link>
                <x-nav-link :href="route('orders.index')" :active="request()->routeIs('orders.index')">📦 Pedidos</x-nav-link>

                @auth
                <!-- Submenú administración -->
                <div x-data="{ adminOpen: false }" class="relative">
                    <button @click="adminOpen = !adminOpen"
                            class="flex items-center space-x-1 text-gray-700 hover:text-red-600 focus:outline-none">
                        <span>⚙️ Administración</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                    <div x-show="adminOpen" @click.outside="adminOpen = false"
                         x-transition
                         class="absolute mt-2 w-48 bg-white border rounded shadow-lg z-50">
                        <a href="{{ route('users.index') }}" class="block px-4 py-2 hover:bg-gray-100">👨‍💼 Empleados</a>
                        <a href="{{ route('clients.index') }}" class="block px-4 py-2 hover:bg-gray-100">👥 Clientes</a>
                        <a href="{{ route('products.index') }}" class="block px-4 py-2 hover:bg-gray-100">🥩 Productos</a>
                        <a href="{{ route('categories.index') }}" class="block px-4 py-2 hover:bg-gray-100">📂 Categorías</a>
                        <a href="{{ route('locations.index') }}" class="block px-4 py-2 hover:bg-gray-100">📍 Ubicaciones</a>
                        <a href="{{ route('subcategories.index') }}" class="block px-4 py-2 hover:bg-gray-100">📑 Subcategorías</a>
                        <a href="{{ route('banners.index') }}" class="block px-4 py-2 hover:bg-gray-100">🖼️ Banners</a>
                    </div>
                </div>

                <x-nav-link :href="route('inventory.index')" :active="request()->routeIs('inventory.index')">📊 Inventario</x-nav-link>
                @endauth
            </div>

            <!-- Usuario desktop -->
            <div class="hidden sm:flex sm:items-center">
                @auth
                    <div class="flex items-center space-x-3">
                        @if(Auth::user()->avatar)
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="h-10 w-10 rounded-full object-cover">
                        @else
                            <div class="h-10 w-10 rounded-full bg-red-600 text-white flex items-center justify-center font-bold">
                                {{ strtoupper(substr(Auth::user()->name,0,1)) }}
                            </div>
                        @endif
                        <div>
                            <p class="font-bold">{{ Auth::user()->name }}</p>
                            <p class="text-sm text-gray-500">{{ Auth::user()->rol->nombre ?? 'Sin rol' }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700">Salir</button>
                        </form>
                    </div>
                @else
                    <x-nav-link :href="route('login')">Login</x-nav-link>
                @endauth
            </div>

            <!-- Botón hamburguesa móvil -->
            <div class="sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-gray-100">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden"
                              stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menú móvil -->
    <div :class="{'block': open, 'hidden': !open}" class="sm:hidden hidden">
        <div class="px-4 pt-2 pb-3 space-y-2 flex flex-col">
            <x-responsive-nav-link :href="url('/')">🏠 Inicio</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('orders.create')">📝 Crear Pedido</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('orders.index')">📦 Pedidos</x-responsive-nav-link>

            @auth
            <!-- Submenú móvil administración -->
            <details class="px-2">
                <summary class="cursor-pointer py-2 text-gray-700">⚙️ Administración</summary>
                <div class="pl-4 space-y-1">
                    <x-responsive-nav-link :href="route('users.index')">👨‍💼 Empleados</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('clients.index')">👥 Clientes</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('products.index')">🥩 Productos</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('categories.index')">📂 Categorías</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('locations.index')">📍 Ubicaciones</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('subcategories.index')">📑 Subcategorías</x-responsive-nav-link>
                </div>
            </details>

            <x-responsive-nav-link :href="route('inventory.index')">📊 Inventario</x-responsive-nav-link>
@endauth

            @auth
                <div class="border-t pt-3 flex items-center space-x-3">
                    @if(Auth::user()->avatar)
                        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" class="h-10 w-10 rounded-full object-cover">
                    @else
                        <div class="h-10 w-10 rounded-full bg-red-600 text-white flex items-center justify-center font-bold">
                            {{ strtoupper(substr(Auth::user()->name,0,1)) }}
                        </div>
                    @endif
                    <div>
                        <p class="font-bold">{{ Auth::user()->name }}</p>
                        <p class="text-sm text-gray-500">{{ Auth::user()->rol->nombre ?? 'Sin rol' }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="pt-2">
                    @csrf
                    <button type="submit" class="w-full text-left text-red-600 hover:underline">Cerrar sesión</button>
                </form>
            @else
                <x-responsive-nav-link :href="route('login')">Login</x-responsive-nav-link>
            @endauth
        </div>
    </div>
</nav>
