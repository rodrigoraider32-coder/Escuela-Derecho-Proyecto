<?php

namespace App\Imports;

use App\Models\PadronInstitucional;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\WithValidation;

class PadronImport implements ToModel, WithHeadingRow, WithUpserts, WithValidation, WithMultipleSheets
{
    protected ?int $carrerasPorDefecto;

    public function __construct(?int $carrerasPorDefecto = null)
    {
        $this->carrerasPorDefecto = $carrerasPorDefecto;
    }

    public function sheets(): array
    {
        return [
            0 => $this,
        ];
    }

    public function prepareForValidation(array $data, int $index): array
    {
        if (isset($data['matricula'])) {
            $data['matricula'] = trim((string) $data['matricula']);
        }

        if (!empty($data['carrera_id'])) {
            $idExtraido = (int) trim(explode('-', (string) $data['carrera_id'])[0]);
            $data['carrera_id'] = $idExtraido > 0 ? $idExtraido : null;
        } elseif ($this->carrerasPorDefecto) {
            $data['carrera_id'] = $this->carrerasPorDefecto;
        } else {
            $data['carrera_id'] = null;
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $row
     */
    public function model(array $row): PadronInstitucional
    {
        return new PadronInstitucional([
            'matricula'            => trim((string) $row['matricula']),
            'curp'                 => strtoupper(trim((string) $row['curp'])),
            'nombre_completo'      => trim((string) $row['nombre_completo']),
            'correo_institucional' => strtolower(trim((string) $row['correo_institucional'])),
            'carrera_id'           => $row['carrera_id'] ?? null,
            'cuenta_activada'      => false,
        ]);
    }

    public function uniqueBy(): array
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
