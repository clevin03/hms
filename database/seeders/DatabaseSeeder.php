<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        foreach (['Admin', 'Receptionist', 'Doctor', 'Nurse','Lab','Pharmacist','Accountant'] as $name){
            Role::firstOrCreate(['name' =>$name]);
        }

        User::factory()->create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => 'admin123',
            'role_id' => Role::where('name', 'Admin')->value('id'),
        ]);
    }
}
