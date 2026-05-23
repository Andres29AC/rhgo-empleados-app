<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeCrudTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        // Crear usuario de autenticación
        $this->user = factory(User::class)->create();
    }

    /**
     * Test AJAX list of employees.
     *
     * @return void
     */
    public function testEmployeesIndexAjax()
    {
        factory(Employee::class, 3)->create();

        $response = $this->actingAs($this->user)
            ->get('/employees', ['HTTP_X-Requested-With' => 'XMLHttpRequest']);

        $response->assertStatus(200);
        $response->assertJsonCount(3);
        $response->assertJsonStructure([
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
            'area' => 'Sistemas',
            'cargo' => 'Desarrollador',
            'local' => 'Lima Centro',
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
    }

    /**
     * Test create employee duplicate DNI validation.
     *
     * @return void
     */
    public function testCreateEmployeeDuplicateDniValidation()
    {
        // Crear empleado existente
        factory(Employee::class)->create(['dni' => '77889900']);

        $data = [
            'nombres' => 'Pedro',
            'apellidos' => 'Gomez',
            'dni' => '77889900', // DNI duplicado
            'email' => 'pedro@gomez.com',
            'fecha_nacimiento' => '1985-08-20',
            'area' => 'Contabilidad',
            'cargo' => 'Asistente',
            'local' => 'San Isidro',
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
        $employee = factory(Employee::class)->create(['nombres' => 'Original']);

        $data = [
            'nombres' => 'Modificado',
            'apellidos' => $employee->apellidos,
            'dni' => $employee->dni,
            'email' => $employee->email,
            'fecha_nacimiento' => $employee->fecha_nacimiento->format('Y-m-d'),
            'area' => $employee->area,
            'cargo' => $employee->cargo,
            'local' => $employee->local,
            'fecha_inicio' => $employee->fecha_inicio->format('Y-m-d'),
            'tipo_contrato' => $employee->tipo_contrato,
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
        $employee = factory(Employee::class)->create();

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
        $employee = factory(Employee::class)->create();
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
        $employee = factory(Employee::class)->create();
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
        $employee = factory(Employee::class)->create(['activo' => true]);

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
            'area' => 'Sistemas',
            'cargo' => 'Sistemas Admin'
        ]);

        $response = $this->actingAs($this->user)
            ->get("/employees/{$employee->id}/duplicate");

        $response->assertStatus(200);
        $response->assertJson([
            'area' => 'Sistemas',
            'cargo' => 'Sistemas Admin',
            'activo' => true
        ]);
        // Verificar que los datos personales no se envían
        $response->assertJsonMissing([
            'nombres' => 'Juan'
        ]);
    }
}
