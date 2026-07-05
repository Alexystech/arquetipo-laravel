<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //Crear usuario de prueba si no existe
        $existingUser = User::where('login', env('LOGIN_TEST'))->first();

        if (!$existingUser) {
            User::factory()->create([
                'name' => env('NAME_USER_TEST'),
                'login' => env('LOGIN_TEST'),
                'password' => Hash::make(env('PASSWORD_TEST')),
            ]);
        }
    }
}
