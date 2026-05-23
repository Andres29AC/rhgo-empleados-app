<?php

namespace App\Repositories;

use App\Models\Employee;

class EloquentEmployeeRepository implements EmployeeRepositoryInterface
{
    /**
     * Get all active (non-trashed) employees matching the given filters.
     *
     * @param  array  $filters
     * @return \Illuminate\Database\Eloquent\Collection
     */
    /**
     * Build the base query with filters.
     *
     * @param array $filters
     * @return \Illuminate\Database\Eloquent\Builder
     */
    private function buildQuery(array $filters = [])
    {
        $query = Employee::query();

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

        // Filtro por Área
        if (!empty($filters['area'])) {
            $query->where('area', $filters['area']);
        }

        // Filtro por Cargo
        if (!empty($filters['cargo'])) {
            $query->where('cargo', $filters['cargo']);
        }

        // Filtro por Local
        if (!empty($filters['local'])) {
            $query->where('local', $filters['local']);
        }

        // Filtro por rango de fecha de contratación (Fecha Inicio)
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->whereBetween('fecha_inicio', [$filters['start_date'], $filters['end_date']]);
        }

        return $query;
    }

    public function all(array $filters = [], $perPage = 10)
    {
        return $this->buildQuery($filters)->orderBy('fecha_inicio', 'desc')->paginate($perPage);
    }

    public function export(array $filters = [])
    {
        return $this->buildQuery($filters)->orderBy('fecha_inicio', 'desc')->get();
    }

    /**
     * Find a specific employee by ID (includes trashed so we can restore).
     *
     * @param  int  $id
     * @return \App\Models\Employee|null
     */
    public function find($id)
    {
        return Employee::withTrashed()->find($id);
    }

    /**
     * Create a new employee record.
     *
     * @param  array  $data
     * @return \App\Models\Employee
     */
    public function create(array $data)
    {
        return Employee::create($data);
    }

    /**
     * Update an existing employee record.
     *
     * @param  int  $id
     * @param  array  $data
     * @return \App\Models\Employee|null
     */
    public function update($id, array $data)
    {
        $employee = $this->find($id);

        if ($employee) {
            $employee->update($data);
            return $employee;
        }

        return null;
    }

    /**
     * Soft delete an employee record.
     *
     * @param  int  $id
     * @return bool
     */
    public function delete($id)
    {
        $employee = $this->find($id);

        if ($employee) {
            return $employee->delete();
        }

        return false;
    }

    /**
     * Get all soft-deleted (trashed) employees.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getTrashed()
    {
        return Employee::onlyTrashed()->orderBy('deleted_at', 'desc')->get();
    }

    /**
     * Restore a soft-deleted employee.
     *
     * @param  int  $id
     * @return bool
     */
    public function restore($id)
    {
        $employee = Employee::onlyTrashed()->find($id);

        if ($employee) {
            return $employee->restore();
        }

        return false;
    }

    /**
     * Permanently delete an employee record from the database.
     *
     * @param  int  $id
     * @return bool
     */
    public function forceDelete($id)
    {
        $employee = Employee::onlyTrashed()->find($id);

        if ($employee) {
            return $employee->forceDelete();
        }

        return false;
    }

    /**
     * Toggle the active status (baja lógica / estado) of an employee.
     *
     * @param  int  $id
     * @return \App\Models\Employee|null
     */
    public function changeStatus($id)
    {
        $employee = $this->find($id);

        if ($employee) {
            $employee->activo = !$employee->activo;
            $employee->save();
            return $employee;
        }

        return null;
    }
}
