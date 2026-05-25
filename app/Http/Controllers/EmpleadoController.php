<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;

class EmpleadoController extends Controller
{
    /**
     * READ - Listar todos los empleados
     */
    public function index()
    {
        $empleados = Empleado::orderBy('id', 'asc')->paginate(10);
        return view('empleados.index', compact('empleados'));
    }

    /**
     * CREATE - Mostrar formulario para crear
     */
    public function create()
    {
        return view('empleados.create');
    }

    /**
     * Guardar nuevo empleado en la base de datos
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'             => 'required|string|max:255',
            'cargo'              => 'required|string|max:255',
            'salario'            => 'required|numeric|min:0',
            'fecha_contratacion' => 'required|date',
        ]);

        Empleado::create($request->all());

        return redirect()->route('empleados.index')->with('success', 'Empleado registrado correctamente.');
    }

    /**
     * Ver detalle de un empleado
     */
    public function show(Empleado $empleado)
    {
        return view('empleados.show', compact('empleado'));
    }

    /**
     * EDIT - Mostrar formulario de edición
     */
    public function edit(Empleado $empleado)
    {
        return view('empleados.edit', compact('empleado'));
    }

    /**
     * UPDATE - Actualizar empleado en la base de datos
     */
    public function update(Request $request, Empleado $empleado)
    {
        $request->validate([
            'nombre'             => 'required|string|max:255',
            'cargo'              => 'required|string|max:255',
            'salario'            => 'required|numeric|min:0',
            'fecha_contratacion' => 'required|date',
        ]);

        $empleado->update($request->all());

        return redirect()->route('empleados.index')->with('success', 'Empleado actualizado correctamente.');
    }

    /**
     * DELETE - Eliminar empleado
     */
    public function destroy(Empleado $empleado)
    {
        $empleado->delete();

        return redirect()->route('empleados.index')->with('success', 'Empleado eliminado correctamente.');
    }
}
