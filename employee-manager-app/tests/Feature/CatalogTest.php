<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\Cargo;
use App\Models\Local;
use App\Models\Employee;
use App\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = factory(User::class)->create();
    }

    /**
     * Test catalog index page.
     */
    public function testCatalogIndex()
    {
        $response = $this->actingAs($this->user)
            ->get('/catalogs');

        $response->assertStatus(200);
        $response->assertViewIs('catalogs.index');
    }

    /**
     * Test area creation.
     */
    public function testCreateArea()
    {
        $response = $this->actingAs($this->user)
            ->post('/catalogs/areas', ['nombre' => 'Recursos Humanos']);

        $response->assertStatus(302); // Redirect back
        $this->assertDatabaseHas('areas', [
            'nombre' => 'Recursos Humanos',
            'activo' => true
        ]);
    }

    /**
     * Test toggle area status.
     */
    public function testToggleAreaStatus()
    {
        $area = factory(Area::class)->create(['activo' => true]);

        $response = $this->actingAs($this->user)
            ->patch("/catalogs/areas/{$area->id}/status");

        $response->assertStatus(302);
        $this->assertDatabaseHas('areas', [
            'id' => $area->id,
            'activo' => false
        ]);
    }

    /**
     * Test destroy area.
     */
    public function testDestroyUnusedArea()
    {
        $area = factory(Area::class)->create();

        $response = $this->actingAs($this->user)
            ->delete("/catalogs/areas/{$area->id}");

        $response->assertStatus(302);
        $this->assertDatabaseMissing('areas', ['id' => $area->id]);
    }

    /**
     * Test destroy area fails if used by employee.
     */
    public function testDestroyAreaUsedByEmployeeFails()
    {
        $area = factory(Area::class)->create();
        $cargo = factory(Cargo::class)->create();
        $local = factory(Local::class)->create();

        $employee = factory(Employee::class)->create([
            'area_id' => $area->id,
            'cargo_id' => $cargo->id,
            'local_id' => $local->id
        ]);

        $response = $this->actingAs($this->user)
            ->delete("/catalogs/areas/{$area->id}");

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['error']);
        $this->assertDatabaseHas('areas', ['id' => $area->id]);
    }
}
