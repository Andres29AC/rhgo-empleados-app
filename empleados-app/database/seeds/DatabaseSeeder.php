<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Administrador por defecto
        \App\User::create([
            'name' => 'Administrator',
            'email' => 'admin@test.com',
            'email_verified_at' => now(),
            'password' => bcrypt('password123'), 
        ]);

        // 15 empleados
        factory(\App\Models\Employee::class, 15)->create();
    }
}
