<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Http\Request;

// Controlador para gestionar las operaciones CRUD de proyectos
class ProyectoController extends Controller
{
    // Listar todos los proyectos
    public function index()
    {
        $proyectos = Proyecto::all(); // Obtener todos los proyectos
        return view('proyectos.index', compact('proyectos')); // Retornar la vista con los proyectos
    }

    // Mostrar formulario para crear proyecto
    public function create()
    {
        return view('proyectos.create'); // Retornar la vista de creación
    }

    // Guardar nuevo proyecto
    public function store(Request $request)
    {
        // Crear el proyecto (sin validación formal según requerimientos)
        $data = $request->only([
            'name', 'descripcion', 'fecha_inicio', 'estado', 'responsable', 'monto'
        ]);
        $proyecto = Proyecto::create($data);
        // Redirigir al listado con mensaje de éxito
        return redirect()->route('proyectos.index')->with('success', 'Proyecto creado correctamente');
    }

    // Mostrar un proyecto por su id
    public function show($id)
    {
        $proyecto = Proyecto::find($id); // Buscar el proyecto
        if (!$proyecto) {
            abort(404); // Si no existe, mostrar error 404
        }
        return view('proyectos.show', compact('proyecto')); // Retornar la vista con el proyecto
    }

    // Mostrar formulario para editar proyecto
    public function edit($id)
    {
        $proyecto = Proyecto::find($id); // Buscar el proyecto
        if (!$proyecto) {
            abort(404); // Si no existe, mostrar error 404
        }
        return view('proyectos.edit', compact('proyecto')); // Retornar la vista de edición
    }

    // Actualizar proyecto por su id
    public function update(Request $request, $id)
    {
        $proyecto = Proyecto::find($id); // Buscar el proyecto
        if (!$proyecto) {
            abort(404); // Si no existe, mostrar error 404
        }
        // Actualizar sin validación formal
        $data = $request->only([
            'name', 'descripcion', 'fecha_inicio', 'estado', 'responsable', 'monto'
        ]);
        $proyecto->update($data);
        // Redirigir al listado con mensaje de éxito
        return redirect()->route('proyectos.index')->with('success', 'Proyecto actualizado correctamente');
    }

    // Eliminar proyecto por su id
    public function destroy($id)
    {
        $proyecto = Proyecto::find($id); // Buscar el proyecto
        if (!$proyecto) {
            abort(404); // Si no existe, mostrar error 404
        }
        // Eliminar el proyecto
        $proyecto->delete();
        // Redirigir al listado con mensaje de éxito
        return redirect()->route('proyectos.index')->with('success', 'Proyecto eliminado correctamente');
    }
}
