<?php

use Illuminate\Database\Seeder;
use App\Models\Area;
use App\Models\Cargo;
use App\Models\Local;
use App\Models\Employee;
use App\Models\Contract;
use App\User;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create('es_PE');

        // 1. Crear usuario administrador
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@test.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password123'),
        ]);

        // 2. Crear Catálogos Maestros
        $areasList = ['Sistemas', 'Recursos Humanos', 'Contabilidad', 'Ventas', 'Marketing', 'Operaciones'];
        $cargosList = ['Desarrollador', 'Analista', 'Gerente', 'Asistente', 'Supervisor', 'Director'];
        $localesList = ['Lima Centro', 'Miraflores', 'San Isidro', 'Santiago de Surco', 'Los Olivos'];

        $areas = [];
        foreach ($areasList as $nombre) {
            $areas[] = Area::create(['nombre' => $nombre]);
        }

        $cargos = [];
        foreach ($cargosList as $nombre) {
            $cargos[] = Cargo::create(['nombre' => $nombre]);
        }

        $locales = [];
        foreach ($localesList as $nombre) {
            $locales[] = Local::create(['nombre' => $nombre]);
        }

        // 3. Crear 15 Empleados de prueba
        $contratos = ['Indefinite', 'Temporal', 'By Project', 'Part Time'];

        for ($i = 0; $i < 15; $i++) {
            $employee = Employee::create([
                'nombres' => $faker->firstName,
                'apellidos' => $faker->lastName,
                'dni' => $faker->unique()->numerify('########'),
                'email' => $faker->unique()->safeEmail,
                'fecha_nacimiento' => $faker->dateTimeBetween('-60 years', '-20 years')->format('Y-m-d'),
                'area_id' => $faker->randomElement($areas)->id,
                'cargo_id' => $faker->randomElement($cargos)->id,
                'local_id' => $faker->randomElement($locales)->id,
                'activo' => true
            ]);

            // Determinar fechas
            $startDate = $faker->dateTimeBetween('-5 years', '-1 year');
            $contractType = $faker->randomElement($contratos);
            
            // Simular si este empleado tiene un historial de contrato anterior (renovaciones)
            if ($faker->boolean(40)) {
                // Contrato antiguo (inactivo)
                $oldStartDate = $faker->dateTimeBetween('-5 years', '-3 years');
                $oldEndDate = $faker->dateTimeBetween('-3 years', '-1 year');
                Contract::create([
                    'employee_id' => $employee->id,
                    'tipo_contrato' => $faker->randomElement($contratos),
                    'fecha_inicio' => $oldStartDate->format('Y-m-d'),
                    'fecha_fin' => $oldEndDate->format('Y-m-d'),
                    'activo' => false
                ]);

                // Contrato actual renovado
                $startDate = $faker->dateTimeBetween('-1 year', 'now');
            }

            // Contrato actual (activo)
            $endDate = ($contractType !== 'Indefinite' && $faker->boolean(70))
                ? $faker->dateTimeBetween($startDate, '+2 years')
                : null;

            Contract::create([
                'employee_id' => $employee->id,
                'tipo_contrato' => $contractType,
                'fecha_inicio' => $startDate->format('Y-m-d'),
                'fecha_fin' => $endDate ? $endDate->format('Y-m-d') : null,
                'activo' => true
            ]);
        }
    }
}
