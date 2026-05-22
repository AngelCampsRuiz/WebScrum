<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mis Proyectos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-bold mb-4">Lista de Proyectos</h3>
                @if (session('success'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition.duration.500ms class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 shadow-sm rounded-r" role="alert">
                    <p class="font-bold">¡Hecho!</p>
                    <p>{{ session('success') }}</p>
                </div>
                @endif
                <div class="mb-6 border-t border-gray-200">
                    @foreach ($projects as $project)
                    <div x-data="{ openModal: false }" class="py-4 border-b border-gray-200 flex justify-between items-center relative">

                        <div>
                            <h4 class="text-lg font-semibold text-gray-800">{{ $project->name }}</h4>
                            <p class="text-sm text-gray-600">{{ $project->description }}</p>
                        </div>

                        <div class="flex items-center space-x-4">
                            <a href="{{ route('projects.edit', $project) }}" class="text-sm text-yellow-600 hover:text-yellow-900 font-bold">
                                Editar
                            </a>

                            <button @click="openModal = true" type="button" class="text-sm text-red-600 hover:text-red-900 font-bold">
                                Eliminar
                            </button>
                        </div>

                        <div x-show="openModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 backdrop-blur-sm">
                            <div @click.away="openModal = false" class="bg-white rounded-lg p-6 max-w-sm w-full shadow-xl">
                                <h3 class="text-lg font-bold text-gray-900 mb-2">¿Borrar proyecto?</h3>
                                <p class="text-sm text-gray-500 mb-6">Esta acción es irreversible. Se eliminará el proyecto <strong>"{{ $project->name }}"</strong> y todo lo que haya dentro.</p>

                                <div class="flex justify-end space-x-3">
                                    <button @click="openModal = false" type="button" class="px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300 font-bold text-sm">
                                        Cancelar
                                    </button>

                                    <form action="{{ route('projects.destroy', $project) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 font-bold text-sm">
                                            Sí, eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                    @endforeach
                </div>

                <a href="{{ route('projects.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Crear Proyecto
                </a>

            </div>
        </div>
    </div>
</x-app-layout>