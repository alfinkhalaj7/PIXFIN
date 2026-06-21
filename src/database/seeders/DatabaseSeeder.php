<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role; // PENTING

class DatabaseSeeder extends Seeder
{
    public function run(): void
{
    // Pastikan guard_name eksplisit 'web'
    $role = Role::firstOrCreate([
        'name' => 'super_admin', 
        'guard_name' => 'web' // SANGAT PENTING
    ]);

    $user = User::where('email', 'admin@admin.com')->first();
    
    if (!$user) {
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
        ]);
    }

    $user->assignRole('super_admin');
}
}