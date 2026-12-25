<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Referee;
use App\Models\Country;
use App\Models\Person;

class RefereeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $spainId = Country::where('name', 'España')->value('id');

        $jsonData = file_get_contents(env('APP_TEMP') . 'referees.json');
        $referees = json_decode($jsonData, true);

        foreach ($referees as $referee) {
            try {
                $person = Person::create([
                    'first_name' => $referee['first_name'],
                    'last_name'  => $referee['last_name'],
                    'country_id' => $spainId,
                ]);

                Referee::create([
                    'shirt_number' => $referee['shirt_number'],
                    'person_id'    => $person->id,
                ]);
            } catch (\Exception $e) {
                $this->command->info("Error al processar l'àrbitre '{$referee['first_name']} {$referee['last_name']}': " . $e->getMessage());
            }
        }
    }
}