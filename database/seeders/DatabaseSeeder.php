<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            ResourceSeeder::class,
            AdminSeeder::class,       // Crée les IDs 1, 2, 3
            ReservationSeeder::class, // Utilise l'ID 3
        ]);
    }
    
}
