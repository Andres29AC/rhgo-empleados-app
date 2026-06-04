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

class ContractTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $employee;
    protected $contract;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = factory(User::class)->create();
        $area = factory(Area::class)->create(['nombre' => 'TI']);
        $cargo = factory(Cargo::class)->create(['nombre' => 'Developer']);
        $local = factory(Local::class)->create(['nombre' => 'Lima']);
        
        $this->employee = factory(Employee::class)->create([
            'nombres' => 'Alberto',
            'apellidos' => 'Ruiz',
            'dni' => '12345678',
            'area_id' => $area->id,
            'cargo_id' => $cargo->id,
            'local_id' => $local->id
        ]);

        $this->contract = factory(Contract::class)->create([
            'employee_id' => $this->employee->id,
            'activo' => true,
            'tipo_contrato' => 'Indefinite',
            'fecha_inicio' => '2022-01-15'
        ]);
    }

    /**
     * Test displaying the contracts index page.
     */
    public function testContractsIndexPage()
    {
        $response = $this->actingAs($this->user)
            ->get('/contracts');

        $response->assertStatus(200);
        $response->assertViewIs('contracts.index');
    }

    /**
     * Test AJAX list of contracts.
     */
    public function testContractsIndexAjax()
    {
        $response = $this->actingAs($this->user)
            ->get('/contracts', ['HTTP_X-Requested-With' => 'XMLHttpRequest']);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'employee_name',
                    'employee_id',
                    'dni',
                    'tipo_contrato',
                    'fecha_inicio',
                    'fecha_fin',
                    'activo',
                    'status_badge'
                ]
            ]
        ]);

        $response->assertJsonFragment([
            'dni' => '12345678',
            'tipo_contrato' => 'Indefinido',
            'activo' => true
        ]);
    }

    /**
     * Test filtering contracts.
     */
    public function testContractsFiltering()
    {
        // Filter by correct type
        $response = $this->actingAs($this->user)
            ->get('/contracts?tipo_contrato=Indefinite', ['HTTP_X-Requested-With' => 'XMLHttpRequest']);
        
        $response->assertStatus(200);
        $this->assertCount(1, $response->json('data'));

        // Filter by wrong type (should return empty list)
        $responseEmpty = $this->actingAs($this->user)
            ->get('/contracts?tipo_contrato=Temporal', ['HTTP_X-Requested-With' => 'XMLHttpRequest']);
        
        $responseEmpty->assertStatus(200);
        $this->assertCount(0, $responseEmpty->json('data'));
    }
}
