<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;

class ProjectController extends Controller
{
    // Mostrar la lista
    public function index()
    {
        // Magia pura: filtramos para que solo salgan los del usuario logueado
        $projects = Project::where('user_id', auth()->id())->get();
        return view('projects.index', compact('projects'));
    }

    // Mostrar el formulario en blanco
    public function create()
    {
        return view('projects.create');
    }

    // Guardar los datos en la base de datos
    public function store(Request $request)
    {
        // 1. Validamos que el nombre no venga vacío
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // 2. Creamos el proyecto inyectando el ID del usuario de forma segura
        Project::create([
            'name' => $request->name,
            'description' => $request->description,
            'user_id' => auth()->id(),
        ]);

        // 3. Redirigimos a la lista
        return redirect()->route('projects.index')->with('success', 'Proyecto creado correctamente.');
    }
    // Mostrar el formulario de edición
    public function edit(Project $project)
    {
        // Seguridad: Si el proyecto no es tuyo, patada a la calle (Error 403)
        if ($project->user_id !== auth()->id()) abort(403);

        return view('projects.edit', compact('project'));
    }

    // Guardar los cambios editados
    public function update(Request $request, Project $project)
    {
        if ($project->user_id !== auth()->id()) abort(403);

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $project->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('projects.index')->with('success', 'Proyecto actualizado con éxito.');
    }

    // Borrar el proyecto
    public function destroy(Project $project)
    {
        if ($project->user_id !== auth()->id()) abort(403);

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Proyecto eliminado para siempre.');
    }
}
