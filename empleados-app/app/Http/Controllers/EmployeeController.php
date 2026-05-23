<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\EmployeeRepositoryInterface;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Events\EmployeeCreated;
use App\Events\EmployeeUpdated;
use App\Events\EmployeeDeleted;
use App\Models\Employee;

class EmployeeController extends Controller
{
    /**
     * The employee repository instance.
     *
     * @var \App\Repositories\EmployeeRepositoryInterface
     */
    protected $employeeRepository;

    /**
     * Create a new controller instance.
     *
     * @param  \App\Repositories\EmployeeRepositoryInterface  $employeeRepository
     */
    public function __construct(EmployeeRepositoryInterface $employeeRepository)
    {
        $this->middleware('auth');
        $this->employeeRepository = $employeeRepository;
    }

    /**
     * Display a listing of employees or return JSON for AJAX.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        $filters = $request->only(['search', 'area', 'cargo', 'local', 'start_date', 'end_date']);

        if ($request->ajax()) {
            $perPage = $request->input('per_page', 10);
            $employees = $this->employeeRepository->all($filters, $perPage);

            // Formatear salida
            $formatted = $employees->map(function ($employee) {
                return [
                    'id' => $employee->id,
                    'full_name' => $employee->present()->fullName,
                    'dni' => $employee->dni,
                    'email' => $employee->email,
                    'area' => $employee->area,
                    'cargo' => $employee->cargo,
                    'local' => $employee->local,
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

        // Datos para filtros
        $areas = Employee::distinct()->orderBy('area')->pluck('area')->filter()->values();
        $cargos = Employee::distinct()->orderBy('cargo')->pluck('cargo')->filter()->values();
        $locales = Employee::distinct()->orderBy('local')->pluck('local')->filter()->values();

        return view('employees.index', compact('areas', 'cargos', 'locales'));
    }

    /**
     * Export the filtered employees to a CSV file.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function exportCsv(Request $request)
    {
        $filters = $request->only(['search', 'area', 'cargo', 'local', 'start_date', 'end_date']);
        $employees = $this->employeeRepository->export($filters);

        $fileName = 'empleados_' . date('Ymd_His') . '.csv';

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($employees) {
            $file = fopen('php://output', 'w');
            
            // Add BOM to fix UTF-8 in Excel
            fputs($file, "\xEF\xBB\xBF");
            
            // Header row
            fputcsv($file, ['ID', 'Nombres', 'Apellidos', 'DNI', 'Email', 'Fecha Nacimiento', 'Área', 'Cargo', 'Local', 'Fecha Inicio', 'Fecha Fin', 'Tipo Contrato', 'Estado']);
            
            foreach ($employees as $emp) {
                fputcsv($file, [
                    $emp->id,
                    $emp->nombres,
                    $emp->apellidos,
                    $emp->dni,
                    $emp->email,
                    $emp->fecha_nacimiento ? $emp->fecha_nacimiento->format('d/m/Y') : '',
                    $emp->area,
                    $emp->cargo,
                    $emp->local,
                    $emp->fecha_inicio ? $emp->fecha_inicio->format('d/m/Y') : '',
                    $emp->fecha_fin ? $emp->fecha_fin->format('d/m/Y') : '',
                    $emp->tipo_contrato,
                    $emp->activo ? 'Activo' : 'Inactivo'
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Store a newly created employee in storage.
     *
     * @param  \App\Http\Requests\StoreEmployeeRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreEmployeeRequest $request)
    {
        $employee = $this->employeeRepository->create($request->validated());

        // Log de auditoría
        event(new EmployeeCreated($employee));

        return response()->json([
            'success' => true,
            'message' => __('Employee created successfully!'),
            'employee' => $employee
        ]);
    }

    /**
     * Display the specified employee.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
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
            'area' => $employee->area,
            'cargo' => $employee->cargo,
            'local' => $employee->local,
            'fecha_inicio' => $employee->fecha_inicio ? $employee->fecha_inicio->format('Y-m-d') : null,
            'fecha_fin' => $employee->fecha_fin ? $employee->fecha_fin->format('Y-m-d') : null,
            'tipo_contrato' => $employee->tipo_contrato,
            'activo' => $employee->activo
        ]);
    }

    /**
     * Show employee detail page (static view)
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function detail($id)
    {
        $employee = $this->employeeRepository->find($id);
        if (!$employee) {
            abort(404, __('Employee not found'));
        }
        return view('employees.detail', compact('employee'));
    }


    /**
     * Update the specified employee in storage.
     *
     * @param  \App\Http\Requests\UpdateEmployeeRequest  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(UpdateEmployeeRequest $request, $id)
    {
        $employee = $this->employeeRepository->update($id, $request->validated());

        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        // Log de auditoría
        event(new EmployeeUpdated($employee));

        return response()->json([
            'success' => true,
            'message' => __('Employee updated successfully!'),
            'employee' => $employee
        ]);
    }

    /**
     * Remove the specified employee from storage (Soft Delete).
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $employee = $this->employeeRepository->find($id);

        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        $this->employeeRepository->delete($id);

        // Log de auditoría
        event(new EmployeeDeleted($employee));

        return response()->json([
            'success' => true,
            'message' => __('Employee deleted successfully!')
        ]);
    }

    /**
     * Toggle the active status (baja lógica / estado) of an employee.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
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

    /**
     * Display a listing of trashed (soft-deleted) employees or return JSON.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\JsonResponse
     */
    public function trash(Request $request)
    {
        if ($request->ajax()) {
            $employees = $this->employeeRepository->getTrashed();

            $formatted = $employees->map(function ($employee) {
                return [
                    'id' => $employee->id,
                    'full_name' => $employee->present()->fullName,
                    'dni' => $employee->dni,
                    'area' => $employee->area,
                    'cargo' => $employee->cargo,
                    'deleted_at' => $employee->deleted_at->format('d/m/Y H:i')
                ];
            });

            return response()->json($formatted);
        }

        return view('employees.trash');
    }

    /**
     * Restore a soft-deleted employee.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function restore($id)
    {
        $restored = $this->employeeRepository->restore($id);

        if (!$restored) {
            return response()->json(['error' => 'Employee not found in trash'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => __('Employee restored successfully!')
        ]);
    }

    /**
     * Permanently delete an employee from database.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function forceDelete($id)
    {
        $deleted = $this->employeeRepository->forceDelete($id);

        if (!$deleted) {
            return response()->json(['error' => 'Employee not found in trash'], 404);
        }

        return response()->json([
            'success' => true,
            'message' => __('Employee permanently deleted!')
        ]);
    }

    /**
     * Clone an employee record (Patrón Prototype) and return corporate data for form prefilling.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function duplicate($id)
    {
        $employee = $this->employeeRepository->find($id);

        if (!$employee) {
            return response()->json(['error' => 'Employee not found'], 404);
        }

        // Clonar empleado
        $clone = $employee->replicate();

        // Retornar datos de contrato (limpiando los personales)
        return response()->json([
            'area' => $clone->area,
            'cargo' => $clone->cargo,
            'local' => $clone->local,
            'fecha_inicio' => $clone->fecha_inicio ? $clone->fecha_inicio->format('Y-m-d') : null,
            'fecha_fin' => $clone->fecha_fin ? $clone->fecha_fin->format('Y-m-d') : null,
            'tipo_contrato' => $clone->tipo_contrato,
            'activo' => true
        ]);
    }
}
