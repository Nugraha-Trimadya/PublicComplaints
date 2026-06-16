<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Schema;
use App\Models\User;
use App\Models\Report;
use App\Models\StaffProvinces;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Guest User
        $guest = User::updateOrCreate([
            'email' => 'guest@example.com',
        ], [
            "name"=> "Agus",
            "password"=> bcrypt("password123"),
            "role"=> "GUEST",
        ]);

        // Head Staff User
        $headStaff = User::updateOrCreate([
            'email' => 'headstaff@example.com',
        ], [
            'name' => 'Head Staff',
            'password' => bcrypt('password123'),
            'role' => 'HEAD_STAFF',
        ]);
        
        // Berikan provinsi untuk Head Staff (opsional, untuk demo)
        StaffProvinces::updateOrCreate([
            'user_id' => $headStaff->id,
        ], [
            'province' => 'DKI JAKARTA', // Provinsi default untuk Head Staff
        ]);
        
        // Staff User Example (optional)
        $staff = User::updateOrCreate([
            'email' => 'staff@example.com',
        ], [
            'name' => 'Staff',
            'password' => bcrypt('password123'),
            'role' => 'STAFF',
        ]);
        
        StaffProvinces::updateOrCreate([
            'user_id' => $staff->id,
        ], [
            'province' => 'JAWA BARAT', // Provinsi untuk Staff
        ]);
    }
}
