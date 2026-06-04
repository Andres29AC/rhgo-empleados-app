<?php

namespace App\Events;

use App\Models\Employee;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class EmployeeDeleted
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $employee;
    public $user;

    public function __construct(Employee $employee)
    {
        $this->employee = $employee;
        $this->user = auth()->user();
    }
}
