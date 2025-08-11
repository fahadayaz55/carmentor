<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarMakesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    $makes = ['Toyota', 'Honda', 'Ford', 'Chevrolet', 'BMW', 'Mercedes', 'Audi', 'Tesla'];
    
    foreach ($makes as $make) {
        \App\Models\CarMake::create(['name' => $make]);
    }
}
}
