<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ResourceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Resource::create([
            'name' => 'Dell PowerEdge R740',
            'category_id' => 1, // Serveurs
            'status' => 'available',
            'location' => 'Salle A - Rangée 2',
            'specifications' => '64GB RAM, 2TB SSD',
        ]);
    
        \App\Models\Resource::create([
            'name' => 'Cisco Nexus 9000',
            'category_id' => 3, // Réseau
            'status' => 'available',
            'location' => 'Salle B - Rack 1',
            'specifications' => '48 ports 10GbE',
        ]);
    }
}
