<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PadronInstitucional;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;    

class ActivacionCuentaController extends Controller
{
    public function create()
    {
        return view('auth.activar-cuenta');
    }

    public function store(Request $request)
    {
        $request->merge([
            'matricula' => trim($request->matricula),
            'curp' => strtoupper(trim($request->curp)),
        ]);

        $request->validate([
            'matricula' => 'required|string|max:255',
            'curp'      => 'required|string|max:18',
            'password'  => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $registro = PadronInstitucional::where('matricula', $request->matricula)
            ->where('curp', $request->curp)
            ->first();

        if(!$registro){
            return back()
            ->withInput($request->only('matricula', 'curp'))
            ->withErrors(['matricula' => 'Las credenciales proporcionadas no son válidas.']);
        }

        if($registro->cuenta_activada || User::where('email', $registro->correo_institucional)->exists()){
            return back()
            ->withInput($request->only('matricula'))
            ->withErrors(['matricula' => 'La cuenta ya ha sido activada.']);
        }

        $user = DB::transaction(function () use ($registro, $request) {
            $nuevoUsuario = User::create([
                'matricula'  => $registro->matricula,
                'name'       => $registro->nombre_completo,
                'email'      => $registro->correo_institucional,
                'password'   => Hash::make($request->password),
                'role'       => 'alumno',
                'activo'     => true,
                'carrera_id' => $registro->carrera_id,
            ]);

            $registro->update(['cuenta_activada' => true]);

            return $nuevoUsuario;
        });

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('status', 'Cuenta institucional activada correctamente.');
    }
}
