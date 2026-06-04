<?php

namespace App\Repositories;

use App\Models\Employee;
use App\Models\Contract;
use Illuminate\Support\Facades\DB;

class EloquentEmployeeRepository implements
    EmployeeRepositoryInterface,
    TrashableEmployeeRepositoryInterface,
    EmployeeReportingRepositoryInterface
{
    // Generar consulta base con los filtros del listado
    private function buildQuery(array $filters = [])
    {
        $query = Employee::with(['area', 'cargo', 'local', 'activeContract']);

        // Buscador general (DNI, nombres, apellidos, correo)
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nombres', 'like', "%{$search}%")
                  ->orWhere('apellidos', 'like', "%{$search}%")
                  ->orWhere('dni', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['area'])) {
            $query->where('area_id', $filters['area']);
        }

        if (!empty($filters['cargo'])) {
            $query->where('cargo_id', $filters['cargo']);
        }

        if (!empty($filters['local'])) {
            $query->where('local_id', $filters['local']);
        }

        // Filtro por rango de fecha de contratación (en base al contrato activo/actual)
        if (!empty($filters['start_date'])) {
            $query->whereHas('activeContract', function ($q) use ($filters) {
                $q->where('fecha_inicio', '>=', $filters['start_date']);
            });
        }
        if (!empty($filters['end_date'])) {
            $query->whereHas('activeContract', function ($q) use ($filters) {
                $q->where('fecha_inicio', '<=', $filters['end_date']);
            });
        }

        return $query;
    }

    public function all(array $filters = [], $perPage = 10)
    {
        return $this->buildQuery($filters)
            ->join('contracts', function($join) {
                $join->on('employees.id', '=', 'contracts.employee_id')
                     ->where('contracts.activo', '=', true);
            })
            ->select('employees.*')
            ->orderBy('contracts.fecha_inicio', 'desc')
            ->paginate($perPage);
    }

    public function export(array $filters = [])
    {
        return $this->buildQuery($filters)
            ->join('contracts', function($join) {
                $join->on('employees.id', '=', 'contracts.employee_id')
                     ->where('contracts.activo', '=', true);
            })
            ->select('employees.*')
            ->orderBy('contracts.fecha_inicio', 'desc')
            ->get();
    }

    public function find($id)
    {
        return Employee::withTrashed()->with(['area', 'cargo', 'local', 'contracts' => function($q) {
            $q->orderBy('fecha_inicio', 'desc');
        }, 'activeContract'])->find($id);
    }

    public function create(array $data)
    {
        return DB::transaction(function() use ($data) {
            $employee = Employee::create([
                'nombres' => $data['nombres'],
                'apellidos' => $data['apellidos'],
                'dni' => $data['dni'],
                'email' => $data['email'],
                'fecha_nacimiento' => $data['fecha_nacimiento'],
                'area_id' => $data['area_id'],
                'cargo_id' => $data['cargo_id'],
                'local_id' => $data['local_id'],
                'activo' => $data['activo'] ?? true
            ]);

            $employee->contracts()->create([
                'tipo_contrato' => $data['tipo_contrato'],
                'fecha_inicio' => $data['fecha_inicio'],
                'fecha_fin' => $data['fecha_fin'] ?? null,
                'activo' => true
            ]);

            return $employee;
        });
    }

    public function update($id, array $data)
    {
        return DB::transaction(function() use ($id, $data) {
            $employee = Employee::withTrashed()->find($id);

            if ($employee) {
                $employee->update([
                    'nombres' => $data['nombres'],
                    'apellidos' => $data['apellidos'],
                    'dni' => $data['dni'],
                    'email' => $data['email'],
                    'fecha_nacimiento' => $data['fecha_nacimiento'],
                    'area_id' => $data['area_id'],
                    'cargo_id' => $data['cargo_id'],
                    'local_id' => $data['local_id'],
                    'activo' => $data['activo'] ?? $employee->activo
                ]);

                // Modificar el contrato vigente si se pasan campos de contrato
                if (isset($data['tipo_contrato']) && isset($data['fecha_inicio'])) {
                    $activeContract = $employee->activeContract;
                    if ($activeContract) {
                        $activeContract->update([
                            'tipo_contrato' => $data['tipo_contrato'],
                            'fecha_inicio' => $data['fecha_inicio'],
                            'fecha_fin' => $data['fecha_fin'] ?? null,
                        ]);
                    }
                }

                return $employee;
            }

            return null;
        });
    }

    public function delete($id)
    {
        $employee = Employee::find($id);

        if ($employee) {
            return $employee->delete();
        }

        return false;
    }

    public function getTrashed()
    {
        return Employee::onlyTrashed()->with(['area', 'cargo', 'local', 'activeContract'])->orderBy('deleted_at', 'desc')->get();
    }

    public function restore($id)
    {
        $employee = Employee::onlyTrashed()->find($id);

        if ($employee) {
            return $employee->restore();
        }

        return false;
    }

    public function forceDelete($id)
    {
        $employee = Employee::onlyTrashed()->find($id);

        if ($employee) {
            return $employee->forceDelete();
        }

        return false;
    }

    public function changeStatus($id)
    {
        $employee = Employee::withTrashed()->find($id);

        if ($employee) {
            $employee->activo = !$employee->activo;
            $employee->save();
            return $employee;
        }

        return null;
    }

    public function renewContract($id, array $contractData)
    {
        return DB::transaction(function() use ($id, $contractData) {
            // Desactivar contrato vigente anterior
            Contract::where('employee_id', $id)->where('activo', true)->update(['activo' => false]);

            // Registrar nuevo contrato activo
            return Contract::create([
                'employee_id' => $id,
                'tipo_contrato' => $contractData['tipo_contrato'],
                'fecha_inicio' => $contractData['fecha_inicio'],
                'fecha_fin' => $contractData['fecha_fin'] ?? null,
                'activo' => true
            ]);
        });
    }

    public function getActiveCountSummaryByArea($cutOffDate)
    {
        // 1. Obtener la subconsulta de conteos de empleados activos por área usando inner joins
        $subquery = DB::table('employees')
            ->join('areas', 'employees.area_id', '=', 'areas.id')
            ->join('cargos', 'employees.cargo_id', '=', 'cargos.id')
            ->join('locales', 'employees.local_id', '=', 'locales.id')
            ->join('contracts', 'employees.id', '=', 'contracts.employee_id')
            ->whereNull('employees.deleted_at')
            ->where('employees.activo', true) // solo empleados con alta lógica
            ->where('areas.activo', true)
            ->where('cargos.activo', true)
            ->where('locales.activo', true)
            ->where('contracts.fecha_inicio', '<=', $cutOffDate)
            ->where(function($query) use ($cutOffDate) {
                $query->whereNull('contracts.fecha_fin')
                      ->orWhere('contracts.fecha_fin', '>=', $cutOffDate);
            })
            ->select('employees.area_id', DB::raw('count(distinct employees.id) as total'))
            ->groupBy('employees.area_id');

        // 2. Hacer LEFT JOIN de la tabla 'areas' con la subconsulta para incluir todas las áreas activas (incluso con 0 empleados)
        return DB::table('areas')
            ->leftJoinSub($subquery, 'totals', function ($join) {
                $join->on('areas.id', '=', 'totals.area_id');
            })
            ->where('areas.activo', true)
            ->select('areas.nombre as area_nombre', DB::raw('COALESCE(totals.total, 0) as total'))
            ->orderBy('areas.nombre')
            ->get();
    }
}
