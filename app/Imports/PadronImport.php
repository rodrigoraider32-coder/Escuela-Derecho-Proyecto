<?php

namespace App\Imports;

use App\Models\PadronInstitucional;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;

class PadronImport implements ToModel, WithHeadingRow, WithUpserts, WithValidation
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    public function prepareForValidation($data, $index)
    {
        if(isset($data['matricula'])) {
            $data['matricula'] = trim((string)$data['matricula']);
        }

        return $data;
    }

    public function model(array $row)
    {
        return new PadronInstitucional([
            'matricula'            => trim((string)$row['matricula']),
            'curp'                 => strtoupper(trim($row['curp'])),
            'nombre_completo'      => trim($row['nombre_completo']),
            'correo_institucional' => strtolower(trim($row['correo_institucional'])),
            'carrera_id'           => $row['carrera_id'] ?? null,
            'cuenta_activada'      => false,
        ]);
    }

    public function uniqueBy()
    {
        return ['matricula'];
    }

    public function rules(): array
    {
        return [
            'matricula'            => 'required|string|max:15',
            'curp'                 => 'required|string|max:18',
            'nombre_completo'      => 'required|string|max:255',
            'correo_institucional' => 'required|email|max:255',
            'carrera_id'           => 'nullable|exists:carreras,id',
        ];
    }
}
