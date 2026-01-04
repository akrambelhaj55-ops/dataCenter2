<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Category::insert([
            ['name' => 'Serveurs', 'description' => 'Serveurs physiques Rack/Lame'],
            ['name' => 'Stockage', 'description' => 'Baies SAN/NAS'],
            ['name' => 'Réseau', 'description' => 'Switchs et Routeurs'],
        ]);
    }
}
