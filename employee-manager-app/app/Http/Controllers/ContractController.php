<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\ContractRepositoryInterface;

class ContractController extends Controller
{
    protected $contractRepository;

    public function __construct(ContractRepositoryInterface $contractRepository)
    {
        $this->middleware('auth');
        $this->contractRepository = $contractRepository;
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $filters = $request->only(['search', 'tipo_contrato', 'status', 'start_date', 'end_date']);
            $perPage = $request->input('per_page', 10);
            
            $contracts = $this->contractRepository->all($filters, $perPage);

            $formatted = $contracts->map(function ($contract) {
                return [
                    'id' => $contract->id,
                    'employee_name' => $contract->present()->employeeDisplayName,
                    'employee_id' => $contract->employee ? $contract->employee->id : null,
                    'dni' => $contract->employee ? $contract->employee->dni : '-',
                    'tipo_contrato' => $contract->present()->contractTypeDisplayName,
                    'fecha_inicio' => $contract->present()->formattedStartDate,
                    'fecha_fin' => $contract->present()->formattedEndDate,
                    'activo' => $contract->activo,
                    'status_badge' => $contract->present()->statusBadge,
                ];
            });

            return response()->json([
                'data' => $formatted,
                'current_page' => $contracts->currentPage(),
                'last_page' => $contracts->lastPage(),
                'from' => $contracts->firstItem(),
                'to' => $contracts->lastItem(),
                'total' => $contracts->total(),
            ]);
        }

        return view('contracts.index');
    }
}
