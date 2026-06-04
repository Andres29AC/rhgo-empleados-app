<?php

namespace App\Services;

use Illuminate\Support\Facades\File;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Carbon\Carbon;

class FileAuditLogReader implements AuditLogServiceInterface
{
    public function getPaginatedLogs($perPage = 15)
    {
        $logPath = storage_path('logs/audit.log');
        $logs = [];

        if (File::exists($logPath)) {
            $fileLines = file($logPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $fileLines = array_reverse($fileLines);

            foreach ($fileLines as $line) {
                preg_match('/^\[(.*?)\] (.*)$/', $line, $matches);
                
                if (count($matches) === 3) {
                    $timestamp = $matches[1];
                    $content = $matches[2];
                    $parts = explode(' al empleado: ', $content);
                    $userAction = $parts[0] ?? '';
                    $target = $parts[1] ?? '';
                    
                    $actionParts = explode(') ', $userAction);
                    $user = $actionParts[0] . ')' ?? '';
                    $action = $actionParts[1] ?? '';

                    $badgeClass = 'secondary';
                    if (strpos($action, 'REGISTRÓ') !== false) $badgeClass = 'primary';
                    if (strpos($action, 'ACTUALIZÓ') !== false) $badgeClass = 'info';
                    if (strpos($action, 'ELIMINÓ') !== false) $badgeClass = 'danger';
                    if (strpos($action, 'ESTADO') !== false) $badgeClass = 'warning';

                    $logs[] = [
                        'timestamp' => Carbon::parse($timestamp)->format('d/m/Y H:i:s'),
                        'user' => str_replace('Usuario: ', '', $user),
                        'action' => $action,
                        'badge' => $badgeClass,
                        'target' => $target,
                        'raw' => $line
                    ];
                } else {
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

        $currentPage = Paginator::resolveCurrentPage() ?: 1;
        $currentItems = array_slice($logs, ($currentPage - 1) * $perPage, $perPage);
        
        return new LengthAwarePaginator($currentItems, count($logs), $perPage, $currentPage, [
            'path' => Paginator::resolveCurrentPath(),
        ]);
    }

    public function clearLogs()
    {
        $logPath = storage_path('logs/audit.log');
        if (File::exists($logPath)) {
            File::put($logPath, '');
        }
    }
}
