<?php

namespace Tests\Unit;

use App\Models\Employee;
use App\Presenters\EmployeePresenter;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    /**
     * Test that Employee model returns its presenter.
     *
     * @return void
     */
    public function testEmployeePresenterInstantiation()
    {
        $employee = new Employee([
            'nombres' => 'Juan',
            'apellidos' => 'Perez',
            'activo' => true
        ]);

        $presenter = $employee->present();

        $this->assertInstanceOf(EmployeePresenter::class, $presenter);
        $this->assertEquals('Juan Perez', $presenter->fullName);
    }

    /**
     * Test that active status attribute is cast to boolean.
     *
     * @return void
     */
    public function testActiveCast()
    {
        $employee = new Employee([
            'activo' => 1
        ]);

        $this->assertTrue($employee->activo);

        $employee2 = new Employee([
            'activo' => 0
        ]);

        $this->assertFalse($employee2->activo);
    }
}
