<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\EmployeeRepositoryInterface;
use App\Repositories\TrashableEmployeeRepositoryInterface;
use App\Repositories\EmployeeReportingRepositoryInterface;
use App\Repositories\CatalogRepositoryInterface;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Services\EmployeeCsvExporter;

class EmployeeController extends Controller
{
    protected $employeeRepository;
    protected $trashableRepository;
    protected $reportingRepository;
    protected $catalogRepository;
    protected $csvExporter;

    public function __construct(
        EmployeeRepositoryInterface $employeeRepository,
        TrashableEmployeeRepositoryInterface $trashableRepository,
        EmployeeReportingRepositoryInterface $reportingRepository,
        CatalogRepositoryInterface $catalogRepository,
        EmployeeCsvExporter $csvExporter
    ) {
        $this->middleware('auth');
        $this->employeeRepository = $employeeRepository;
        $this->trashableRepository = $trashableRepository;
        $this->reportingRepository = $reportingRepository;
        $this->catalogRepository = $catalogRepository;
        $this->csvExporter = $csvExporter;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['search', 'area', 'cargo', 'local', 'start_date', 'end_date']);

        if ($request->ajax()) {
            $perPage = $request->input('per_page', 10);
            $employees = $this->employeeRepository->all($filters, $perPage);

            $formatted = $employees->map(function ($employee) {
                return [
                    'id' => $employee->id,
                    'full_name' => $employee->present()->fullName,
                    'dni' => $employee->dni,
                    'email' => $employee->email,
                    'area' => $employee->area ? $employee->area->nombre : '-',
                    'cargo' => $employee->cargo ? $employee->cargo->nombre : '-',
                    'local' => $employee->local ? $employee->local->nombre : '-',
                    'formatted_start_date' => $employee->present()->formattedStartDate,
                    'contract_type' => $employee->present()->contractType,
                    'status_badge' => $employee->present()->statusBadge,
                    'activo' => $employee->activo,
                ];
            });

            return response()->json([
                'data' => $formatted,
                'current_page' => $employees->currentPage(),
                'last_page' => $employees->lastPage(),
                'per_page' => $employees->perPage(),
                'total' => $employees->total(),
                'from' => $employees->firstItem(),
                'to' => $employees->lastItem(),
            ]);
        }

        $areas = $this->catalogRepository->getAllAreas();
        $cargos = $this->catalogRepository->getAllCargos();
        $locales = $this->catalogRepository->getAllLocales();

        $activeAreas = $this->catalogRepository->getActiveAreas();
        $activeCargos = $this->catalogRepository->getActiveCargos();
        $activeLocales = $this->catalogRepository->getActiveLocales();

        return view('employees.index', compact(
            'areas', 'cargos', 'locales',
            'activeAreas', 'activeCargos', 'activeLocales'
        ));
    }

    public function exportCsv(Request $request)
    {
        $filters = $request->only(['search', 'area', 'cargo', 'local', 'start_date', 'end_date']);
        $employees = $this->employeeRepository->export($filters);

        return $this->csvExporter->export($employees);
    }

    public function store(StoreEmployeeRequest $request)
    {
        $employee = $this->employeeRepository->create($request->validated());

        event(new \App\Events\EmployeeCreated($employee));

        return response()->json([
            'success' => true,
            'message' => __('Employee created successfully!'),
            'employee' => $employee
        ]);
    }

    public function show($id)
    {
        $employee = $this->employeeRepository->find($id);

        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        return response()->json([
            'id' => $employee->id,
            'nombres' => $employee->nombres,
            'apellidos' => $employee->apellidos,
            'dni' => $employee->dni,
            'email' => $employee->email,
            'fecha_nacimiento' => $employee->fecha_nacimiento ? $employee->fecha_nacimiento->format('Y-m-d') : null,
            'area_id' => $employee->area_id,
            'cargo_id' => $employee->cargo_id,
            'local_id' => $employee->local_id,
            'area' => $employee->area ? $employee->area->nombre : '-',
            'cargo' => $employee->cargo ? $employee->cargo->nombre : '-',
            'local' => $employee->local ? $employee->local->nombre : '-',
            'fecha_inicio' => $employee->activeContract ? $employee->activeContract->fecha_inicio->format('Y-m-d') : null,
            'fecha_fin' => ($employee->activeContract && $employee->activeContract->fecha_fin) ? $employee->activeContract->fecha_fin->format('Y-m-d') : null,
            'tipo_contrato' => $employee->activeContract ? $employee->activeContract->tipo_contrato : null,
            'activo' => $employee->activo,
            'contracts' => $employee->contracts->map(function($c) {
                return [
                    'tipo_contrato' => __($c->tipo_contrato),
                    'fecha_inicio' => $c->fecha_inicio->format('d/m/Y'),
                    'fecha_fin' => $c->fecha_fin ? $c->fecha_fin->format('d/m/Y') : 'Vigente',
                    'activo' => $c->activo
                ];
            })
        ]);
    }

    public function detail($id)
    {
        $employee = $this->employeeRepository->find($id);
        if (!$employee) {
            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['error' => __('Employee not found')], 404);
            }
            abort(404, __('Employee not found'));
        }

        if (request()->ajax() || request()->wantsJson()) {
            $activeContract = $employee->activeContract;
            $elapsedStr = $employee->present()->activeContractElapsedString;
            $details = $employee->present()->activeContractExpirationDetails;

            return response()->json([
                'id' => $employee->id,
                'full_name' => $employee->nombres . ' ' . $employee->apellidos,
                'initials' => strtoupper(substr($employee->nombres ?? '', 0, 1) . substr($employee->apellidos ?? '', 0, 1)),
                'activo' => $employee->activo,
                'activo_text' => $employee->activo ? 'Empleado Activo (Alta)' : 'Empleado Inactivo (Baja)',
                'area' => $employee->area ? $employee->area->nombre : '-',
                'cargo' => $employee->cargo ? $employee->cargo->nombre : '-',
                'local' => $employee->local ? $employee->local->nombre : '-',
                'dni' => $employee->dni,
                'email' => $employee->email,
                'fecha_nacimiento' => $employee->fecha_nacimiento ? \Carbon\Carbon::parse($employee->fecha_nacimiento)->format('d/m/Y') : '-',
                'active_contract' => $activeContract ? [
                    'tipo_contrato' => $employee->present()->contractType,
                    'fecha_inicio' => $activeContract->fecha_inicio ? \Carbon\Carbon::parse($activeContract->fecha_inicio)->format('d/m/Y') : '-',
                    'fecha_fin' => $activeContract->fecha_fin ? \Carbon\Carbon::parse($activeContract->fecha_fin)->format('d/m/Y') : 'Indefinido (Permanente)',
                    'antiguedad' => $elapsedStr,
                    'remaining_str' => $details ? $details['label'] : null,
                    'percentage' => $details ? $details['percentage'] : null,
                    'is_near_expiration' => $details ? $details['is_near_expiration'] : false
                ] : null
            ]);
        }

        return view('employees.detail', compact('employee'));
    }

    public function update(UpdateEmployeeRequest $request, $id)
    {
        $employee = $this->employeeRepository->update($id, $request->validated());

        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        event(new \App\Events\EmployeeUpdated($employee));

        return response()->json([
            'success' => true,
            'message' => __('Employee updated successfully!'),
            'employee' => $employee
        ]);
    }

    public function destroy($id)
    {
        $employee = $this->employeeRepository->find($id);

        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        $this->employeeRepository->delete($id);

        event(new \App\Events\EmployeeDeleted($employee));

        return response()->json([
            'success' => true,
            'message' => __('Employee deleted successfully!')
        ]);
    }

    public function changeStatus($id)
    {
        $employee = $this->employeeRepository->changeStatus($id);

        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => __('Employee status changed!'),
            'employee' => $employee
        ]);
    }

    public function trash(Request $request)
    {
        if ($request->ajax()) {
            $employees = $this->trashableRepository->getTrashed();

            $formatted = $employees->map(function ($employee) {
                return [
                    'id' => $employee->id,
                    'full_name' => $employee->present()->fullName,
                    'dni' => $employee->dni,
                    'area' => $employee->area ? $employee->area->nombre : '-',
                    'cargo' => $employee->cargo ? $employee->cargo->nombre : '-',
                    'deleted_at' => $employee->deleted_at->format('d/m/Y H:i')
                ];
            });

            return response()->json($formatted);
        }

        return view('employees.trash');
    }

    public function restore($id)
    {
        $restored = $this->trashableRepository->restore($id);

        if (!$restored) {
            return response()->json(['error' => 'Employee not found in trash'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => __('Employee restored successfully!')
        ]);
    }

    public function forceDelete($id)
    {
        $deleted = $this->trashableRepository->forceDelete($id);

        if (!$deleted) {
            return response()->json(['error' => 'Employee not found in trash'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => __('Employee permanently deleted!')
        ]);
    }

    public function duplicate($id)
    {
        $employee = $this->employeeRepository->find($id);

        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        $clone = $employee->replicate();

        return response()->json([
            'area_id' => $clone->area_id,
            'cargo_id' => $clone->cargo_id,
            'local_id' => $clone->local_id,
            'fecha_inicio' => $clone->activeContract ? $clone->activeContract->fecha_inicio->format('Y-m-d') : null,
            'fecha_fin' => ($clone->activeContract && $clone->activeContract->fecha_fin) ? $clone->activeContract->fecha_fin->format('Y-m-d') : null,
            'tipo_contrato' => $clone->activeContract ? $clone->activeContract->tipo_contrato : null,
            'activo' => true
        ]);
    }

    public function renew(Request $request, $id)
    {
        $validated = $request->validate([
            'tipo_contrato' => 'required|string|max:50',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        $contract = $this->employeeRepository->renewContract($id, $validated);

        return response()->json([
            'success' => true,
            'message' => __('Contract renewed successfully.'),
            'contract' => $contract
        ]);
    }

    public function activeSummary(Request $request)
    {
        $request->validate([
            'date' => 'required|date'
        ]);

        $summary = $this->reportingRepository->getActiveCountSummaryByArea($request->input('date'));

        return response()->json($summary);
    }
}
