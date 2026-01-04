<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    { 
        // Création de l'Administrateur
        \App\Models\User::create([
            'name' => 'Admin DataCenter',
            'email' => 'admin@datacenter.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);
          // Création du Manager (Responsable)
            \App\Models\User::create([
        'name' => 'Responsable Infra',
        'email' => 'manager@datacenter.com',
        'password' => bcrypt('password'),
        'role' => 'manager',
        'is_active' => true,
    ]);
    // Création d'un Utilisateur classique (Interne)
    \App\Models\User::create([
        'name' => 'Utilisateur Test',
        'email' => 'user@datacenter.com',
        'password' => bcrypt('password'),
        'role' => 'user',
        'is_active' => true,
    ]);
    }
  
}
