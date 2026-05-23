<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class LogController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the audit logs.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $logPath = storage_path('logs/audit.log');
        $logs = [];

        if (File::exists($logPath)) {
            $fileLines = file($logPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            
            // Ordenar descendente
            $fileLines = array_reverse($fileLines);

            foreach ($fileLines as $line) {
                // Extraer datos (ej: [2026-05-23 15:30:00] Usuario: Admin (admin@test.com) REGISTRÓ al empleado: Juan)
                preg_match('/^\[(.*?)\] (.*)$/', $line, $matches);
                
                if (count($matches) === 3) {
                    $timestamp = $matches[1];
                    $content = $matches[2];
                    
                    // Parsear contenido
                    $parts = explode(' al empleado: ', $content);
                    $userAction = $parts[0] ?? '';
                    $target = $parts[1] ?? '';
                    
                    $actionParts = explode(') ', $userAction);
                    $user = $actionParts[0] . ')' ?? '';
                    $action = $actionParts[1] ?? '';

                    // Asignar colores
                    $badgeClass = 'secondary';
                    if (strpos($action, 'REGISTRÓ') !== false) $badgeClass = 'primary';
                    if (strpos($action, 'ACTUALIZÓ') !== false) $badgeClass = 'info';
                    if (strpos($action, 'ELIMINÓ') !== false) $badgeClass = 'danger';
                    if (strpos($action, 'ESTADO') !== false) $badgeClass = 'warning';

                    $logs[] = [
                        'timestamp' => \Carbon\Carbon::parse($timestamp)->format('d/m/Y H:i:s'),
                        'user' => str_replace('Usuario: ', '', $user),
                        'action' => $action,
                        'badge' => $badgeClass,
                        'target' => $target,
                        'raw' => $line // Original
                    ];
                } else {
                    // Fallback
                    $logs[] = [
                        'timestamp' => '-',
                        'user' => '-',
                        'action' => '-',
                        'badge' => 'secondary',
                        'target' => $line,
                        'raw' => $line
                    ];
                }
            }
        }

        // Paginar
        $perPage = 15;
        $currentPage = Paginator::resolveCurrentPage() ?: 1;
        $currentItems = array_slice($logs, ($currentPage - 1) * $perPage, $perPage);
        $paginatedLogs = new LengthAwarePaginator($currentItems, count($logs), $perPage, $currentPage, [
            'path' => Paginator::resolveCurrentPath(),
        ]);

        return view('logs.index', ['logs' => $paginatedLogs]);
    }
    
    /**
     * Clear the audit log.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function clear()
    {
        $logPath = storage_path('logs/audit.log');
        if (File::exists($logPath)) {
            File::put($logPath, '');
        }
        
        return redirect()->back()->with('success', __('Logs cleared successfully.'));
    }
}
