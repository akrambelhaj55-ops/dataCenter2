<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\Reservation::create([
        'user_id' => 3, // ID de l'utilisateur classique
        'resource_id' => 1, // ID du premier serveur Dell
        'start_date' => now()->addDays(1),
        'end_date' => now()->addDays(5),
        'status' => 'pending', // En attente pour que le manager puisse la voir
    ]);
}
}
