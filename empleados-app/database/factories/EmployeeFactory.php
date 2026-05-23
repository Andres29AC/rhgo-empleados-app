<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Employee;
use Faker\Generator as Faker;

$factory->define(Employee::class, function (Faker $faker) {
    $areas = ['Sistemas', 'Recursos Humanos', 'Contabilidad', 'Ventas', 'Marketing', 'Operaciones'];
    $cargos = ['Desarrollador', 'Analista', 'Gerente', 'Asistente', 'Supervisor', 'Director'];
    $locales = ['Lima Centro', 'Miraflores', 'San Isidro', 'Santiago de Surco', 'Los Olivos'];
    $contratos = ['Indefinite', 'Temporal', 'By Project', 'Part Time'];

    $startDate = $faker->dateTimeBetween('-5 years', 'now');
    $contractType = $faker->randomElement($contratos);
    
    // Si no es indefinido, a veces tendrá fecha de fin
    $endDate = ($contractType !== 'Indefinite' && $faker->boolean(70))
        ? $faker->dateTimeBetween($startDate, '+2 years')
        : null;

    return [
        'nombres' => $faker->firstName,
        'apellidos' => $faker->lastName,
        'dni' => $faker->unique()->numerify('########'),
        'email' => $faker->safeEmail,
        'fecha_nacimiento' => $faker->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
        'area' => $faker->randomElement($areas),
        'cargo' => $faker->randomElement($cargos),
        'local' => $faker->randomElement($locales),
        'fecha_inicio' => $startDate->format('Y-m-d'),
        'fecha_fin' => $endDate ? $endDate->format('Y-m-d') : null,
        'tipo_contrato' => $contractType,
        'activo' => $faker->boolean(90),
    ];
});
