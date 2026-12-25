<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Player;
use App\Models\Country;
use App\Models\Location;
use App\Models\Stadium;
use App\Models\Person;

class PlayerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $spainId = Country::where('name', 'España')->value('id');

        $jsonData = file_get_contents(env('APP_TEMP') . 'players.json');
        $data = json_decode($jsonData, true);

        foreach ($data['stadiums'] as $stadiumData) {
            try {
                $stadium = Stadium::create([
                    'name'        => $stadiumData['name'],
                    'address'     => $stadiumData['address'],
                    'location_id' => Location::where('name', $stadiumData['location'])->value('id'),
                ]);

                foreach ($stadiumData['teams'] as $teamData) {
                    $team = $stadium->teams()->create([
                        'name'        => $teamData['name'],
                        'stadium_id'  => $stadium->id,
                    ]);

                    foreach ($teamData['players'] as $playerData) {
                        $person = Person::create([
                            'first_name' => $playerData['first_name'],
                            'last_name'  => $playerData['last_name'],
                            'country_id' => $spainId,
                        ]);

                        Player::create([
                            'shirt_number' => $playerData['shirt_number'],
                            'person_id'    => $person->id,
                            'team_id'      => $team->id,
                        ]);
                    }
                }
            } catch (\Exception $e) {
                $this->command->info("Error al processar l'estadi '{$stadiumData['name']}': " . $e->getMessage());
            }
        }
    }
}