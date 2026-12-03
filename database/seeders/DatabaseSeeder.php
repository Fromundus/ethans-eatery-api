<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
        ]);

        $user = User::updateOrCreate(
            ['username' => 'superadmin'],
            [
                'name' => 'Superadmin',
                'password' => Hash::make('1234'),
                'employeeid' => 1390,
                'status' => 'active',
            ]
        );

        $user->assignRole('Superadmin');

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            FeaturedProductSeeder::class,
        ]);
    }
}
