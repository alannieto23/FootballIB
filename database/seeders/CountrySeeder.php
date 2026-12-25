<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Country;
class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        

        // Des d'un arxiu JSON
        $jsonData = file_get_contents(env('APP_TEMP') . 'paises_europa.json');
        $countries = json_decode($jsonData, true);

        Country::create(['name' => 'España']);
        
        foreach ($countries as $country) {
            try {
                Country::firstOrCreate(['name' => $country['DESCRIPCION']]);
            } catch (\Exception $e) {
                $this->command->info("Error al processar el país {$country['DESCRIPCION']}: " . $e->getMessage());
            }
        }

    }
}
