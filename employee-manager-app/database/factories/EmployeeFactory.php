<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Employee;
use App\Models\Area;
use App\Models\Cargo;
use App\Models\Local;
use Faker\Generator as Faker;

$factory->define(Employee::class, function (Faker $faker) {
    return [
        'nombres' => $faker->firstName,
        'apellidos' => $faker->lastName,
        'dni' => $faker->unique()->numerify('########'),
        'email' => $faker->unique()->safeEmail,
        'fecha_nacimiento' => $faker->dateTimeBetween('-60 years', '-18 years')->format('Y-m-d'),
        'area_id' => function () {
            return factory(Area::class)->create()->id;
        },
        'cargo_id' => function () {
            return factory(Cargo::class)->create()->id;
        },
        'local_id' => function () {
            return factory(Local::class)->create()->id;
        },
        'activo' => true,
    ];
});

// Factories para catálogos por si son requeridos en tests
$factory->define(Area::class, function (Faker $faker) {
    return ['nombre' => $faker->unique()->word];
});

$factory->define(Cargo::class, function (Faker $faker) {
    return ['nombre' => $faker->unique()->word];
});

$factory->define(Local::class, function (Faker $faker) {
    return ['nombre' => $faker->unique()->word];
});

$factory->define(\App\Models\Contract::class, function (Faker $faker) {
    return [
        'employee_id' => function() {
            return factory(Employee::class)->create()->id;
        },
        'tipo_contrato' => $faker->randomElement(['Indefinite', 'Temporal', 'By Project', 'Part Time']),
        'fecha_inicio' => today()->format('Y-m-d'),
        'fecha_fin' => null,
        'activo' => true
    ];
});
