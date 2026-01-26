<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Resource;
use App\Models\Category;

class ResourceSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure categories exist
        $serverCat = Category::firstOrCreate(['name' => 'Serveur']);
        $vmCat = Category::firstOrCreate(['name' => 'Machine Virtuelle']);
        $storageCat = Category::firstOrCreate(['name' => 'Stockage']);

        $resources = [
            [
                'name' => 'Dell PowerEdge R750',
                'category_id' => $serverCat->id,
                'location' => 'Salle A - Baie 12 - U04',
                'specifications' => "Processeur: 2x Intel Xeon Gold 6330\nRAM: 128 Go DDR4 ECC\nDisque: 4x 1.92 To SSD NVMe\nRéseau: 2x 10GbE SFP+",
                'status' => 'available',
                'image_path' => 'images/resources/server_rack.png',
                'ip_address' => '192.168.10.101',
                'rack_number' => 12,
                'unit_position' => 4
            ],
            [
                'name' => 'HP ProLiant DL380 Gen10 Plus',
                'category_id' => $serverCat->id,
                'location' => 'Salle A - Baie 12 - U08',
                'specifications' => "Processeur: 2x Intel Xeon Platinum 8358\nRAM: 256 Go DDR4\nDisque: 8x 3.84 To SSD SAS\nRéseau: 4x 25GbE",
                'status' => 'occupied',
                'image_path' => 'images/resources/server_rack.png',
                'ip_address' => '192.168.10.102',
                'rack_number' => 12,
                'unit_position' => 8
            ],
            [
                'name' => 'Instance AWS EC2 c6i.24xlarge',
                'category_id' => $vmCat->id,
                'location' => 'AWS eu-west-3 (Paris)',
                'specifications' => "vCPU: 96\nRAM: 192 Go\nBande passante: 25 Gbps\nStockage EBS optimisé",
                'status' => 'available',
                'image_path' => 'images/resources/cloud_vm.png',
                'ip_address' => null,
                'rack_number' => null,
                'unit_position' => null
            ],
            [
                'name' => 'Synology RS4021xs+',
                'category_id' => $storageCat->id,
                'location' => 'Salle B - Baie 05 - U20',
                'specifications' => "Capacité Brute: 120 To (12x 10To HDD)\nRAID: RAID 6\nCache: 2 To SSD NVMe\nConnexion: iSCSI",
                'status' => 'maintenance',
                'image_path' => 'images/resources/storage_nas.png',
                'ip_address' => '192.168.20.50',
                'rack_number' => 5,
                'unit_position' => 20
            ],
            [
                'name' => 'Cisco UCS C240 M6',
                'category_id' => $serverCat->id,
                'location' => 'Salle A - Baie 14 - U02',
                'specifications' => "Processeur: 2x AMD EPYC 7763\nRAM: 512 Go DDR4\nGPU: 2x NVIDIA A100 80Go\nUtilisation: AI/ML Training",
                'status' => 'available',
                'image_path' => 'images/resources/server_rack.png',
                'ip_address' => '192.168.10.110',
                'rack_number' => 14,
                'unit_position' => 2
            ],
            [
                'name' => 'VM Azure Standard_D64s_v5',
                'category_id' => $vmCat->id,
                'location' => 'Azure France Central',
                'specifications' => "vCPU: 64\nRAM: 256 Go\nOS: Windows Server 2022 Datacenter\nDisque Temp: 1024 Go SSD",
                'status' => 'offline',
                'image_path' => 'images/resources/cloud_vm.png',
                'ip_address' => null,
                'rack_number' => null,
                'unit_position' => null
            ],
            [
                'name' => 'NetApp AFF A400',
                'category_id' => $storageCat->id,
                'location' => 'Salle B - Baie 02 - U10',
                'specifications' => "Capacité: 300 To All-Flash\nProtocole: NVMe/TCP, FC, NFS\nPerformance: 500k IOPS\nDéduplication activée",
                'status' => 'available',
                'image_path' => 'images/resources/storage_nas.png',
                'ip_address' => '192.168.20.60',
                'rack_number' => 2,
                'unit_position' => 10
            ],
            [
                'name' => 'Lenovo ThinkSystem SR670 V2',
                'category_id' => $serverCat->id,
                'location' => 'Salle A - Baie 10 - U30',
                'specifications' => "Processeur: 2x Intel Xeon Gold 6326\nRAM: 64 Go\nChâssis haute densité\nRefroidissement liquide",
                'status' => 'occupied',
                'image_path' => 'images/resources/server_rack.png',
                'ip_address' => '192.168.10.120',
                'rack_number' => 10,
                'unit_position' => 30
            ],
            [
                'name' => 'Google Cloud N2D-Highmem-32',
                'category_id' => $vmCat->id,
                'location' => 'GCP europe-west9 (Paris)',
                'specifications' => "vCPU: 32 (AMD EPYC Milan)\nRAM: 256 Go\nDisque: 500 Go pd-balanced\nOS: Debian 11 Bullseye",
                'status' => 'maintenance',
                'image_path' => 'images/resources/cloud_vm.png',
                'ip_address' => null,
                'rack_number' => null,
                'unit_position' => null
            ],
            [
                'name' => 'Dell PowerVault ME5024',
                'category_id' => $storageCat->id,
                'location' => 'Salle B - Baie 03 - U15',
                'specifications' => "Capacité: 50 To Hybride\nconnectivité: 16Gb FC\nExtension: Jusqu'à 9 boîtiers\nSnapshots illimités",
                'status' => 'available',
                'image_path' => 'images/resources/storage_nas.png',
                'ip_address' => '192.168.20.70',
                'rack_number' => 3,
                'unit_position' => 15
            ],
        ];

        foreach ($resources as $resource) {
            Resource::create($resource);
        }
    }
}
