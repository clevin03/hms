<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MedicineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        foreach(['Paracetamol 500mg', 'Amoxicillin 250mg', 'Cetirizine 10mg'] as $name)
            {
                \App\Models\Medicine::firstOrCreate(['name'=>$name], ['stock' => 100, 'price' => 10, 'expiry_date' => '2028-12-31']);
            }
    }
}
