<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Area;
use App\Models\Cargo;
use App\Models\Local;
use App\Models\Contract;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeCrudTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $area;
    protected $cargo;
    protected $local;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = factory(User::class)->create();
        $this->area = factory(Area::class)->create(['nombre' => 'Sistemas']);
        $this->cargo = factory(Cargo::class)->create(['nombre' => 'Desarrollador']);
        $this->local = factory(Local::class)->create(['nombre' => 'Lima Centro']);
    }

    /**
     * Test AJAX list of employees.
     *
     * @return void
     */
    public function testEmployeesIndexAjax()
    {
        $employee = factory(Employee::class)->create([
            'area_id' => $this->area->id,
            'cargo_id' => $this->cargo->id,
            'local_id' => $this->local->id
        ]);
        factory(Contract::class)->create([
            'employee_id' => $employee->id,
            'activo' => true,
            'tipo_contrato' => 'Indefinite',
            'fecha_inicio' => '2020-01-10'
        ]);

        $response = $this->actingAs($this->user)
            ->get('/employees', ['HTTP_X-Requested-With' => 'XMLHttpRequest']);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'full_name',
                    'dni',
                    'email',
                    'area',
                    'cargo',
                    'local',
                    'formatted_start_date',
                    'contract_type',
                    'status_badge',
                    'activo'
                ]
            ]
        ]);
    }

    /**
     * Test create employee.
     *
     * @return void
     */
    public function testCreateEmployee()
    {
        $data = [
            'nombres' => 'Juan',
            'apellidos' => 'Perez',
            'dni' => '44556677',
            'email' => 'juan@perez.com',
            'fecha_nacimiento' => '1990-05-15',
            'area_id' => $this->area->id,
            'cargo_id' => $this->cargo->id,
            'local_id' => $this->local->id,
            'fecha_inicio' => '2020-01-10',
            'tipo_contrato' => 'Indefinite',
            'activo' => 1
        ];

        $response = $this->actingAs($this->user)
            ->post('/employees', $data);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);
        $this->assertDatabaseHas('employees', [
            'dni' => '44556677',
            'nombres' => 'Juan'
        ]);
        $this->assertDatabaseHas('contracts', [
            'tipo_contrato' => 'Indefinite',
            'activo' => true
        ]);
    }

    /**
     * Test create employee duplicate DNI validation.
     *
     * @return void
     */
    public function testCreateEmployeeDuplicateDniValidation()
    {
        // Crear empleado existente
        $emp = factory(Employee::class)->create([
            'dni' => '77889900',
            'area_id' => $this->area->id,
            'cargo_id' => $this->cargo->id,
            'local_id' => $this->local->id
        ]);
        factory(Contract::class)->create([
            'employee_id' => $emp->id,
            'activo' => true
        ]);

        $data = [
            'nombres' => 'Pedro',
            'apellidos' => 'Gomez',
            'dni' => '77889900', // DNI duplicado
            'email' => 'pedro@gomez.com',
            'fecha_nacimiento' => '1985-08-20',
            'area_id' => $this->area->id,
            'cargo_id' => $this->cargo->id,
            'local_id' => $this->local->id,
            'fecha_inicio' => '2021-03-01',
            'tipo_contrato' => 'Temporal',
        ];

        $response = $this->actingAs($this->user)
            ->post('/employees', $data);

        $response->assertStatus(302); // Laravel redirige de vuelta por defecto en peticiones no AJAX
        
        // Petición AJAX (debe retornar 422 JSON)
        $responseAjax = $this->actingAs($this->user)
            ->postJson('/employees', $data);
            
        $responseAjax->assertStatus(422);
        $responseAjax->assertJsonValidationErrors(['dni']);
    }

    /**
     * Test update employee.
     *
     * @return void
     */
    public function testUpdateEmployee()
    {
        $employee = factory(Employee::class)->create([
            'nombres' => 'Original',
            'area_id' => $this->area->id,
            'cargo_id' => $this->cargo->id,
            'local_id' => $this->local->id
        ]);
        factory(Contract::class)->create([
            'employee_id' => $employee->id,
            'activo' => true,
            'tipo_contrato' => 'Temporal',
            'fecha_inicio' => '2020-01-10'
        ]);

        $data = [
            'nombres' => 'Modificado',
            'apellidos' => $employee->apellidos,
            'dni' => $employee->dni,
            'email' => $employee->email,
            'fecha_nacimiento' => $employee->fecha_nacimiento->format('Y-m-d'),
            'area_id' => $employee->area_id,
            'cargo_id' => $employee->cargo_id,
            'local_id' => $employee->local_id,
            'fecha_inicio' => '2020-01-10',
            'tipo_contrato' => 'Temporal',
        ];

        $response = $this->actingAs($this->user)
            ->put("/employees/{$employee->id}", $data);

        $response->assertStatus(200);
        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'nombres' => 'Modificado'
        ]);
    }

    /**
     * Test soft delete employee.
     *
     * @return void
     */
    public function testSoftDeleteEmployee()
    {
        $employee = factory(Employee::class)->create([
            'area_id' => $this->area->id,
            'cargo_id' => $this->cargo->id,
            'local_id' => $this->local->id
        ]);

        $response = $this->actingAs($this->user)
            ->delete("/employees/{$employee->id}");

        $response->assertStatus(200);
        $this->assertSoftDeleted('employees', [
            'id' => $employee->id
        ]);
    }

    /**
     * Test restore employee.
     *
     * @return void
     */
    public function testRestoreEmployee()
    {
        $employee = factory(Employee::class)->create([
            'area_id' => $this->area->id,
            'cargo_id' => $this->cargo->id,
            'local_id' => $this->local->id
        ]);
        $employee->delete();

        $response = $this->actingAs($this->user)
            ->post("/employees/{$employee->id}/restore");

        $response->assertStatus(200);
        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'deleted_at' => null
        ]);
    }

    /**
     * Test force delete employee.
     *
     * @return void
     */
    public function testForceDeleteEmployee()
    {
        $employee = factory(Employee::class)->create([
            'area_id' => $this->area->id,
            'cargo_id' => $this->cargo->id,
            'local_id' => $this->local->id
        ]);
        $employee->delete();

        $response = $this->actingAs($this->user)
            ->delete("/employees/{$employee->id}/force");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('employees', [
            'id' => $employee->id
        ]);
    }

    /**
     * Test toggle active status.
     *
     * @return void
     */
    public function testChangeStatus()
    {
        $employee = factory(Employee::class)->create([
            'activo' => true,
            'area_id' => $this->area->id,
            'cargo_id' => $this->cargo->id,
            'local_id' => $this->local->id
        ]);

        $response = $this->actingAs($this->user)
            ->patch("/employees/{$employee->id}/status");

        $response->assertStatus(200);
        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'activo' => false
        ]);
    }

    /**
     * Test duplicate employee (Prototype Pattern).
     *
     * @return void
     */
    public function testDuplicateEmployeePrototype()
    {
        $employee = factory(Employee::class)->create([
            'nombres' => 'Juan',
            'area_id' => $this->area->id,
            'cargo_id' => $this->cargo->id,
            'local_id' => $this->local->id
        ]);
        factory(Contract::class)->create([
            'employee_id' => $employee->id,
            'activo' => true,
            'tipo_contrato' => 'Temporal',
            'fecha_inicio' => '2020-01-10'
        ]);

        $response = $this->actingAs($this->user)
            ->get("/employees/{$employee->id}/duplicate");

        $response->assertStatus(200);
        $response->assertJson([
            'area_id' => $this->area->id,
            'cargo_id' => $this->cargo->id,
            'local_id' => $this->local->id,
            'tipo_contrato' => 'Temporal',
            'activo' => true
        ]);
        $response->assertJsonMissing([
            'nombres' => 'Juan'
        ]);
    }

    /**
     * Test AJAX list of employees filtered by contract start date range.
     *
     * @return void
     */
    public function testEmployeesFilterByDateRange()
    {
        // Employee 1: Contract starts 2020-05-10
        $employee1 = factory(Employee::class)->create([
            'area_id' => $this->area->id,
            'cargo_id' => $this->cargo->id,
            'local_id' => $this->local->id,
            'dni' => '11111111',
            'email' => 'emp1@test.com'
        ]);
        factory(Contract::class)->create([
            'employee_id' => $employee1->id,
            'activo' => true,
            'fecha_inicio' => '2020-05-10'
        ]);

        // Employee 2: Contract starts 2021-05-10
        $employee2 = factory(Employee::class)->create([
            'area_id' => $this->area->id,
            'cargo_id' => $this->cargo->id,
            'local_id' => $this->local->id,
            'dni' => '22222222',
            'email' => 'emp2@test.com'
        ]);
        factory(Contract::class)->create([
            'employee_id' => $employee2->id,
            'activo' => true,
            'fecha_inicio' => '2021-05-10'
        ]);

        // Filter: 2020-01-01 to 2020-12-31 (should only return employee1)
        $response = $this->actingAs($this->user)
            ->get('/employees?start_date=2020-01-01&end_date=2020-12-31', ['HTTP_X-Requested-With' => 'XMLHttpRequest']);

        $response->assertStatus(200);
        $data = $response->json('data');
        $this->assertCount(1, $data);
        $this->assertEquals('11111111', $data[0]['dni']);

        // Filter: start_date only 2021-01-01 (should only return employee2)
        $responseStart = $this->actingAs($this->user)
            ->get('/employees?start_date=2021-01-01', ['HTTP_X-Requested-With' => 'XMLHttpRequest']);

        $responseStart->assertStatus(200);
        $dataStart = $responseStart->json('data');
        $this->assertCount(1, $dataStart);
        $this->assertEquals('22222222', $dataStart[0]['dni']);

        // Filter: end_date only 2020-12-31 (should only return employee1)
        $responseEnd = $this->actingAs($this->user)
            ->get('/employees?end_date=2020-12-31', ['HTTP_X-Requested-With' => 'XMLHttpRequest']);

        $responseEnd->assertStatus(200);
        $dataEnd = $responseEnd->json('data');
        $this->assertCount(1, $dataEnd);
        $this->assertEquals('11111111', $dataEnd[0]['dni']);
    }
}
