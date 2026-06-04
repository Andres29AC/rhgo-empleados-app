<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployeeCsvExporter
{
    /**
     * Export the collection of employees as a streamed response.
     *
     * @param  \Illuminate\Support\Collection|\Illuminate\Database\Eloquent\Collection  $employees
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function export($employees)
    {
        $fileName = 'empleados_' . date('Ymd_His') . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($employees) {
            $file = fopen('php://output', 'w');
            
            // Add BOM to fix UTF-8 in Excel
            fputs($file, "\xEF\xBB\xBF");
            
            // Header row
            fputcsv($file, [
                'ID', 'Nombres', 'Apellidos', 'DNI', 'Email', 
                'Fecha Nacimiento', 'Área', 'Cargo', 'Local', 
                'Fecha Inicio', 'Fecha Fin', 'Tipo Contrato', 'Estado'
            ]);
            
            foreach ($employees as $emp) {
                fputcsv($file, [
                    $emp->id,
                    $emp->nombres,
                    $emp->apellidos,
                    $emp->dni,
                    $emp->email,
                    $emp->fecha_nacimiento ? $emp->fecha_nacimiento->format('d/m/Y') : '',
                    $emp->area ? $emp->area->nombre : '-',
                    $emp->cargo ? $emp->cargo->nombre : '-',
                    $emp->local ? $emp->local->nombre : '-',
                    $emp->activeContract ? $emp->activeContract->fecha_inicio->format('d/m/Y') : '-',
                    ($emp->activeContract && $emp->activeContract->fecha_fin) ? $emp->activeContract->fecha_fin->format('d/m/Y') : 'Vigente',
                    $emp->activeContract ? $emp->activeContract->tipo_contrato : '-',
                    $emp->activo ? 'Activo' : 'Inactivo'
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
