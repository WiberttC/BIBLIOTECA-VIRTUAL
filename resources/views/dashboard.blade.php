<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-blue-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-500 mr-4">
                            <i class="fas fa-book text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Total Libros</p>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $totalLibros }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-green-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Usuarios</p>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $totalUsuarios }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-yellow-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-500 mr-4">
                            <i class="fas fa-hand-holding text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Préstamos Activos</p>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $prestamosActivos }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 border-l-4 border-red-500">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-red-100 text-red-500 mr-4">
                            <i class="fas fa-exclamation-circle text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Retrasados</p>
                            <p class="text-2xl font-bold text-gray-800 dark:text-white">{{ $prestamosRetrasados }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Accesos Rápidos -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Tarjeta Libros -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border-l-4 border-indigo-500">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="p-3 bg-indigo-100 text-indigo-600 rounded-full">
                            <i class="fas fa-book text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 dark:text-white">Libros</h3>
                            <p class="text-sm text-gray-500">Catálogo y Stock</p>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('libros.index') }}" class="flex-1 bg-gray-200 dark:bg-gray-100 hover:bg-gray-300 dark:hover:bg-gray-200 text-gray-800 text-center py-2 rounded text-sm font-medium transition">
                            Ver Lista
                        </a>
                        @can('create', App\Models\Libro::class)
                            <a href="{{ route('libros.create') }}" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-center py-2 rounded text-sm font-medium transition">
                                <i class="fas fa-plus mr-1"></i> Agregar
                            </a>
                        @endcan
                    </div>
                </div>

                <!-- Tarjeta Préstamos -->
                <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border-l-4 border-purple-500">
                    <div class="flex items-center space-x-4 mb-4">
                        <div class="p-3 bg-purple-100 text-purple-600 rounded-full">
                            <i class="fas fa-hand-holding text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 dark:text-white">Préstamos</h3>
                            <p class="text-sm text-gray-500">Registro y Devolución</p>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('prestamos.index') }}" class="flex-1 bg-gray-200 dark:bg-gray-100 hover:bg-gray-300 dark:hover:bg-gray-200 text-gray-800 text-center py-2 rounded text-sm font-medium transition">
                            Ver Lista
                        </a>
                        @can('create', App\Models\Prestamo::class)
                            <a href="{{ route('prestamos.create') }}" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white text-center py-2 rounded text-sm font-medium transition">
                                <i class="fas fa-plus mr-1"></i> Nuevo
                            </a>
                        @endcan
                    </div>
                </div>

                <!-- Tarjeta Usuarios -->
                @if(auth()->user()->role?->nombre === 'ADMIN')
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-sm border-l-4 border-pink-500">
                        <div class="flex items-center space-x-4 mb-4">
                            <div class="p-3 bg-pink-100 text-pink-600 rounded-full">
                                <i class="fas fa-users text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 dark:text-white">Usuarios</h3>
                                <p class="text-sm text-gray-500">Administración</p>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('usuarios.index') }}" class="flex-1 bg-gray-200 dark:bg-gray-100 hover:bg-gray-300 dark:hover:bg-gray-200 text-gray-800 text-center py-2 rounded text-sm font-medium transition">
                                Ver Lista
                            </a>
                            <a href="{{ route('usuarios.create') }}" class="flex-1 bg-pink-600 hover:bg-pink-700 text-white text-center py-2 rounded text-sm font-medium transition">
                                <i class="fas fa-plus mr-1"></i> Crear
                            </a>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Role Specific Content -->
            @if(isset($misPrestamos))
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-8">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold mb-4">Mis Préstamos Recientes</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Libro</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Fecha Préstamo</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Devolución</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Estado</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse($misPrestamos as $prestamo)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $prestamo->libro->titulo }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $prestamo->fecha_prestamo->format('d/m/Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">{{ $prestamo->fecha_devolucion->format('d/m/Y') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                                                    {{ $prestamo->estado === 'prestado' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                    {{ $prestamo->estado === 'devuelto' ? 'bg-green-100 text-green-800' : '' }}
                                                    {{ $prestamo->estado === 'retrasado' ? 'bg-red-100 text-red-800' : '' }}">
                                                    {{ ucfirst($prestamo->estado) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">No tienes préstamos recientes.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Bienvenido al Sistema de Biblioteca</h3>
                    <p>Has iniciado sesión como <strong>{{ Auth::user()->role?->nombre }}</strong>.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
