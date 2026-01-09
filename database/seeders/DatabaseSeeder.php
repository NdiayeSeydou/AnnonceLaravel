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
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Moussa',
            'email' => 'moussa@gmail.com',
            'password' => Hash::make('moussa123'),
            'role' => 'client',
        ]);


        User::create([
            'name' => 'Agence',
            'email' => 'agence@gmail.com',
            'password' => Hash::make('agence123'),
            'role' => 'agence',
        ]);
    }
}
