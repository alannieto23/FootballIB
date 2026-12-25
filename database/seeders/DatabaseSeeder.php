<?php

namespace Database\Seeders;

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

        $this->call([
            RoleSeeder::class,
            CountrySeeder::class,
            ProvinceSeeder::class,
            LocationSeeder::class,
            UserSeeder::class,
            RefereeSeeder::class,
            PlayerSeeder::class,
            EventSeeder::class,
            CommentSeeder::class,
            imageSeeder::class,

        ]);
    }
}
