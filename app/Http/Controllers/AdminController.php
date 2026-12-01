<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Calificacion;
use App\Models\Carreras;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function revisionCalificaciones()
    {
        $calificacionesPendientes = Calificacion::where('status', 'pendiente')
        ->with(['student.carrera', 'materia', 'teacher'])
        ->latest()
        ->get();

        return view('admin.revision', compact('calificacionesPendientes'));
    }

    public function aprobarCalificacion($id)
    {
        $calificacion = Calificacion::findOrFail($id);
        $calificacion->update([
            'calificacion' => $calificacion->calificacion_propuesta,
            'status' => 'aprobado',
        ]);

        return redirect()->back()->with('success', 'Calificación aprobada exitosamente.');
    }

    public function rechazarCalificacion($id)
    {
        $calificacion = Calificacion::findOrFail($id);
        $calificacion->update([
            'status' => 'rechazado', // Set status back to 'rechazado' when rejecting a proposed grade
        ]);

        return redirect()->back()->with('info', 'Calificación rechazada exitosamente.');
    }

    public function storePersonal(Request $request)
    {
        if (Auth::user()?->role !== 'admin') {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }
        
        $validated = $request->validate([
        'name'     => ['required', 'string', 'max:255'],
        'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
        'role'     => ['required', Rule::in(['maestro', 'admin'])],
        'password' => ['nullable', 'string', 'min:8'],
        ]);

        $esTemporal = empty($validated['password']);
        $passwordPlano = $validated['password'] ?: Str::random(12);

        User::create([
            'name'     => trim($validated['name']),
            'email'    => strtolower(trim($validated['email'])),
            'role'     => $validated['role'],
            'password' => Hash::make($passwordPlano),
            'activo'   => true,
        ]);

        $mensaje = $esTemporal 
            ? "Usuario ({$validated['name']}) creado exitosamente. Se generó una contraseña temporal: {$passwordPlano}" 
            : "Usuario ({$validated['name']}) creado exitosamente.";

        return back()->with('success', $mensaje);
    }
}
