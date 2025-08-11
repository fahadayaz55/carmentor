<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExpertiseAreasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
 public function run()
{
    $areas = [
        'Engine Specialist', 
        'Transmission Expert',
        'Electrical Systems',
        'Bodywork & Paint',
        'Vintage Cars',
        'Performance Tuning',
        'Hybrid/Electric Vehicles'
    ];
    
    foreach ($areas as $area) {
        \App\Models\ExpertiseArea::create(['name' => $area]);
    }
}
}
