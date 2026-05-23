<?php

namespace App\Listeners;

class LogEmployeeActivity
{
    /**
     * Handle the employee lifecycle events.
     *
     * @param  object  $event
     * @return void
     */
    public function handle($event)
    {
        $className = class_basename($event);
        $action = 'REALIZÓ ACCIÓN SOBRE';
        
        switch ($className) {
            case 'EmployeeCreated':
                $action = 'REGISTRÓ';
                break;
            case 'EmployeeUpdated':
                $action = 'ACTUALIZÓ';
                break;
            case 'EmployeeDeleted':
                $action = 'ELIMINÓ (Soft Delete)';
                break;
        }

        $userEmail = $event->user ? $event->user->email : 'invitado/sistema';
        $userName = $event->user ? $event->user->name : 'Desconocido';
        $employeeName = $event->employee->nombres . ' ' . $event->employee->apellidos;
        $dni = $event->employee->dni;

        // Estructurar el mensaje del log
        $message = sprintf(
            "Usuario: %s (%s) %s al empleado: %s (DNI: %s)",
            $userName,
            $userEmail,
            $action,
            $employeeName,
            $dni
        );

        // Guardar directamente en storage/logs/audit.log
        $logPath = storage_path('logs/audit.log');
        $timestamp = date('Y-m-d H:i:s');
        $formattedLog = "[{$timestamp}] {$message}" . PHP_EOL;
        
        file_put_contents($logPath, $formattedLog, FILE_APPEND);
    }
}
