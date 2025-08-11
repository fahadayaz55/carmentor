<?php

namespace Database\Seeders;

use App\Models\CarMake;
use App\Models\CarModel;
use Illuminate\Database\Seeder;

class CarModelsSeeder extends Seeder
{
    public function run(): void
    {
        $modelsData = [
            'Toyota' => ['Camry', 'Corolla', 'RAV4', 'Prius', 'Highlander'],
            'Honda' => ['Accord', 'Civic', 'CR-V', 'Pilot', 'Odyssey'],
            'Ford' => ['F-150', 'Mustang', 'Explorer', 'Escape', 'Focus'],
            'Chevrolet' => ['Silverado', 'Malibu', 'Equinox', 'Tahoe', 'Camaro'],
            'BMW' => ['3 Series', '5 Series', 'X5', 'X3', '7 Series'],
            'Mercedes' => ['C-Class', 'E-Class', 'S-Class', 'GLC', 'GLE'],
            'Audi' => ['A4', 'A6', 'Q5', 'Q7', 'Q3'],
            'Tesla' => ['Model 3', 'Model S', 'Model X', 'Model Y', 'Cybertruck'],
        ];

        foreach ($modelsData as $makeName => $models) {
            $make = CarMake::where('name', $makeName)->first();
            
            if ($make) {
                foreach ($models as $modelName) {
                    CarModel::create([
                        'make_id' => $make->id,
                        'name' => $modelName
                    ]);
                }
            }
        }
    }
}