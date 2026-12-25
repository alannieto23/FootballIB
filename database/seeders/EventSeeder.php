<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Matchday;
use App\Models\Team;
use App\Models\Event;
use App\Models\Referee;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonData = file_get_contents(env('APP_TEMP') . 'events.json');
        $events = json_decode($jsonData, true);

        foreach ($events as $event) {
            try {
                $matchday = Matchday::firstOrCreate([
                    'day_of_reference' => $event['day_of_reference'],
                ]);

                $localTeam   = Team::where('name', $event['team_name_home'])->first();
                $visitorTeam = Team::where('name', $event['team_name_away'])->first();

                $newEvent = Event::create([
                    'matchday_id'  => $matchday->id,
                    'day'          => $event['day'],
                    'hour'         => $event['hour'],
                    'goals_home'   => $event['goals_home'],
                    'goals_away'   => $event['goals_away'],
                    'team_id_home' => $localTeam->id,
                    'team_id_away' => $visitorTeam->id,
                ]);

                $playerIds = $localTeam->players->pluck('id')
                    ->merge($visitorTeam->players->pluck('id'));
                $newEvent->players()->attach($playerIds);

                $newEvent->referees()->attach(Referee::inRandomOrder()->value('id'));
            } catch (\Exception $e) {
                $this->command->info("Error al processar el partit {$event['team_name_home']} - {$event['team_name_away']}: " . $e->getMessage());
            }
        }
    }
}
