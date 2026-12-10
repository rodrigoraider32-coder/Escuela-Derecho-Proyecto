<?php

namespace App\Exports;

use App\Models\Carreras;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PadronMachoteExport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            new PadronPlantillaSheet(),
            new CarrerasCatalogoSheet(),
        ];
    }
}

class PadronPlantillaSheet implements FromArray, WithHeadings, WithEvents, WithTitle
{
    public function title(): string
    {
        return 'Padron';
    }

    public function headings(): array
    {
        return ['matricula', 'curp', 'nombre_completo', 'correo_institucional', 'carrera_id'];
    }

    public function array(): array
    {
        $primeraCarrera = Carreras::first();
        $ejemploCarrera = $primeraCarrera ? "{$primeraCarrera->id} - {$primeraCarrera->nombre}" : '';

        return [
            ['319009999', 'ABCD010101HDFRRL01', 'Ejemplo Nombre Completo', '319009999@cuautitlan.unam.mx', $ejemploCarrera],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $totalCarreras = Carreras::count();

                foreach (['A' => 16, 'B' => 22, 'C' => 30, 'D' => 32, 'E' => 36] as $col => $width) {
                    $sheet->getColumnDimension($col)->setWidth($width);
                }

                $sheet->getStyle('A1:E1')->getFont()->setBold(true);

                if ($totalCarreras > 0) {
                    $ultimaFila = $totalCarreras + 1;

                    for ($row = 2; $row <= 500; $row++) {
                        $validation = $sheet->getCell("E{$row}")->getDataValidation();
                        $validation->setType(DataValidation::TYPE_LIST);
                        $validation->setErrorStyle(DataValidation::STYLE_STOP);
                        $validation->setAllowBlank(true);
                        $validation->setShowDropDown(true);
                        $validation->setShowErrorMessage(true);
                        $validation->setErrorTitle('Carrera no válida');
                        $validation->setError('Selecciona una carrera de la lista desplegable.');
                        $validation->setFormula1("=Catalogo_Carreras!\$A\$2:\$A\${$ultimaFila}");
                    }
                }
            },
        ];
    }
}

class CarrerasCatalogoSheet implements FromArray, WithHeadings, WithEvents, WithTitle
{
    public function title(): string
    {
        return 'Catalogo_Carreras';
    }

    public function headings(): array
    {
        return ['opcion_desplegable', 'id', 'nombre'];
    }

    public function array(): array
    {
        return Carreras::all()->map(function ($carrera) {
            return [
                "{$carrera->id} - {$carrera->nombre}",
                $carrera->id,
                $carrera->nombre,
            ];
        })->toArray();
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getDelegate()->setSheetState(Worksheet::SHEETSTATE_HIDDEN);
            },
        ];
    }
}