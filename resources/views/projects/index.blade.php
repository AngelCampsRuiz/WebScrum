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
                
                <ul class="list-disc pl-5 mb-4">
                    @foreach ($projects as $project)
                        <li>{{ $project->name }} - {{ $project->description }}</li>
                    @endforeach
                </ul>

                <a href="{{ route('projects.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Crear Proyecto
                </a>

            </div>
        </div>
    </div>
</x-app-layout>