<?php

namespace App\Repositories;

use App\Models\Contract;

class EloquentContractRepository implements ContractRepositoryInterface
{
    public function all(array $filters = [], $perPage = 10)
    {
        $query = Contract::with(['employee' => function($q) {
            $q->withTrashed();
        }]);

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('nombres', 'like', "%{$search}%")
                  ->orWhere('apellidos', 'like', "%{$search}%")
                  ->orWhere('dni', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['tipo_contrato'])) {
            $query->where('tipo_contrato', $filters['tipo_contrato']);
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $query->where('activo', $filters['status'] === 'active');
        }

        if (!empty($filters['start_date'])) {
            $query->where('fecha_inicio', '>=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $query->where('fecha_inicio', '<=', $filters['end_date']);
        }

        $query->orderBy('fecha_inicio', 'desc');

        return $query->paginate($perPage);
    }
}
