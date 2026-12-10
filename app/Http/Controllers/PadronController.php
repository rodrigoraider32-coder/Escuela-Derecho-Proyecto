<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PadronInstitucional;
use App\Imports\PadronImport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;
use App\Models\Carreras;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Exports\PadronMachoteExport;

class PadronController extends Controller
{
    public function index()
    {
        $padron = PadronInstitucional::with('carrera')->latest()->paginate(15);
        $carreras = Carreras::all();

        return view('admin.padron.index', compact('padron', 'carreras'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'archivo_excel' => ['required','file','mimes:xlsx,csv', 'max:5120'],
            'carrera_id' => ['required', 'exists:carreras,id'],
        ]);

        try {
            Excel::import(new PadronImport($request->carrera_id), $request->file('archivo_excel'));

            return back()->with('success', 'El padrón institucional se ha importado correctamente.');
        } catch (ValidationException $e) {
            $fallos = $e->failures();
            $primerError = $fallos[0]->errors()[0] ?? 'Error de formato en el archivo Excel.';
            $fila = $fallos[0]->row() ?? 'desconocida';

            return back()->withErrors([
                'archivo_excel' => "Error en la fila {$fila}: {$primerError}"
            ]); 
        }
    }

    public function update(Request $request, $id)
    {
        $registro = PadronInstitucional::findOrFail($id);

        if($registro->cuenta_activada) {
            return back()->withErrors(['error' => 'No se puede actualizar el registro porque la cuenta ya ha sido activada.']);
        }

        $validated = $request->validate([
            'matricula'            => 'required|string|max:15|unique:padron_institucional,matricula,' . $registro->id,
            'curp'                 => 'required|string|size:18|unique:padron_institucional,curp,' . $registro->id,
            'nombre_completo'      => 'required|string|max:255',
            'correo_institucional' => 'required|email|max:255|unique:padron_institucional,correo_institucional,' . $registro->id,
            'carrera_id'           => 'nullable|exists:carreras,id',
        ]);

        $registro->update([
            'matricula'            => trim($validated['matricula']),
            'curp'                 => strtoupper(trim($validated['curp'])),
            'nombre_completo'      => trim($validated['nombre_completo']),
            'correo_institucional' => strtolower(trim($validated['correo_institucional'])),
            'carrera_id'           => $validated['carrera_id'] ?? null,
        ]);

        return back()->with('success', 'Registro actualizado correctamente.');
    }

    public function descargarMachote(){

        return Excel::download(new PadronMachoteExport, 'machote_padron_institucional.xlsx');

    }

    public function resetPassword(Request $request, $id)
    {
        $registro = PadronInstitucional::findOrFail($id);

        if (!$registro->cuenta_activada) {
            return back()->withErrors(['error' => 'No se puede restablecer la contraseña porque la cuenta no ha sido activada.']);
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $usuario = User::where('matricula', $registro->matricula)
            ->orWhere('email', $registro->correo_institucional)        
            ->first();

        if (!$usuario) {
            return back()->withErrors(['error' => 'No se encontró un usuario asociado a este registro.']);
        }

        $usuario->update([
            'password' => Hash::make($validated['password'])
        ]);

        return back()->with('success', 'La contraseña del usuario ha sido restablecida correctamente.');
    }
}
