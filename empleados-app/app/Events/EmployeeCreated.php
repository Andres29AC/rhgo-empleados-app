<?php

namespace App\Events;

use App\Models\Employee;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class EmployeeCreated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * The employee instance.
     *
     * @var \App\Models\Employee
     */
    public $employee;

    /**
     * The user who triggered the event.
     *
     * @var \App\Models\User|null
     */
    public $user;

    /**
     * Create a new event instance.
     *
     * @param  \App\Models\Employee  $employee
     */
    public function __construct(Employee $employee)
    {
        $this->employee = $employee;
        $this->user = auth()->user();
    }
}
